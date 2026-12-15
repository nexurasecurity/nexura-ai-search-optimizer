<?php
/**
 * AI Crawler Policy & Virtual Robots.txt Handler
 *
 * @package NexuraAISearch
 */

namespace NexuraAISearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generates custom crawler directives and meta tags separating Search Bots from Training Scrapers.
 */
class Crawler_Policy {

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 */
	public function register_hooks() {
		if ( Settings::get( 'crawler_policy_enabled', 1 ) ) {
			// Late priority so rules added by WordPress, WooCommerce and SEO plugins are already present.
			add_filter( 'robots_txt', array( $this, 'filter_robots_txt' ), 9999, 2 );
		}
		add_action( 'wp_head', array( $this, 'output_meta_snippet_controls' ), 1 );
	}

	/**
	 * Filter virtual robots.txt content with AI crawler directives.
	 *
	 * Robots Exclusion Protocol (RFC 9309): a crawler obeys only the most specific group
	 * that names it and ignores the "User-agent: *" group. A bare "User-agent: Googlebot /
	 * Allow: /" group would therefore silently re-open /wp-admin/, WooCommerce log folders
	 * and every other site-wide Disallow for that bot. Allowed AI bots are emitted as one
	 * shared group that repeats the site-wide rules, so allowing a bot never opens more
	 * than "User-agent: *" already allows.
	 *
	 * @param string $output Default robots.txt content.
	 * @param bool   $public Whether the site is public.
	 * @return string Modified robots.txt.
	 */
	public function filter_robots_txt( $output, $public ) {
		$output = (string) $output;

		// "Discourage search engines" is on: never add Allow rules that could override it.
		if ( ! $public ) {
			return $output;
		}

		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = '/' . ltrim( trailingslashit( $home_path ), '/' );

		// Site-wide rules that every allowed AI bot must still respect.
		$shared_rules = self::extract_wildcard_rules( $output );
		foreach ( self::get_utility_disallow_paths( $home_path ) as $path ) {
			$shared_rules[] = 'Disallow: ' . $path;
		}
		$shared_rules = array_values( array_unique( $shared_rules ) );

		$allowed_agents = array();
		if ( Settings::get( 'allow_oai_searchbot', 1 ) ) {
			$allowed_agents[] = 'OAI-SearchBot';
		}
		if ( Settings::get( 'allow_claude_searchbot', 1 ) ) {
			$allowed_agents[] = 'Claude-SearchBot';
		}
		if ( Settings::get( 'allow_perplexity', 1 ) ) {
			$allowed_agents[] = 'PerplexityBot';
		}
		if ( Settings::get( 'allow_googlebot', 1 ) ) {
			$allowed_agents[] = 'Googlebot';
		}
		if ( Settings::get( 'allow_applebot', 1 ) ) {
			$allowed_agents[] = 'Applebot';
		}
		if ( Settings::get( 'allow_chatgpt_user', 1 ) ) {
			$allowed_agents[] = 'ChatGPT-User';
			$allowed_agents[] = 'Claude-User';
			$allowed_agents[] = 'Perplexity-User';
		}
		if ( Settings::get( 'allow_duckassist', 1 ) ) {
			$allowed_agents[] = 'DuckAssistBot';
			$allowed_agents[] = 'Amazonbot';
			$allowed_agents[] = 'YouBot';
		}

		$blocked_agents = array();
		if ( Settings::get( 'block_gptbot', 0 ) ) {
			$blocked_agents[] = 'GPTBot';
		}
		if ( Settings::get( 'block_claudebot', 0 ) ) {
			$blocked_agents[] = 'ClaudeBot';
		}
		if ( Settings::get( 'block_google_extended', 0 ) ) {
			// Blocks Gemini model training only; Google Search and AI Overviews are unaffected.
			$blocked_agents[] = 'Google-Extended';
		}
		if ( Settings::get( 'block_applebot_extended', 0 ) ) {
			$blocked_agents[] = 'Applebot-Extended';
		}
		if ( Settings::get( 'block_meta_external', 0 ) ) {
			$blocked_agents[] = 'Meta-ExternalAgent';
		}
		if ( Settings::get( 'block_bytespider', 1 ) ) {
			$blocked_agents[] = 'Bytespider';
			$blocked_agents[] = 'CCBot';
			$blocked_agents[] = 'cohere-training-data-crawler';
		}

		/**
		 * Filter the AI crawler user agents that get an explicit allow group.
		 *
		 * @param string[] $allowed_agents User-agent tokens.
		 */
		$allowed_agents = array_values( array_unique( (array) apply_filters( 'naso_robots_allowed_agents', $allowed_agents ) ) );

		/**
		 * Filter the AI training crawlers that are fully disallowed.
		 *
		 * @param string[] $blocked_agents User-agent tokens.
		 */
		$blocked_agents = array_values( array_unique( (array) apply_filters( 'naso_robots_blocked_agents', $blocked_agents ) ) );

		$directives  = "\n# -----------------------------------------------------\n";
		$directives .= "# Nexura AI Search Optimizer - AI crawler policy\n";
		$directives .= "# -----------------------------------------------------\n";

		if ( ! empty( $allowed_agents ) ) {
			$directives .= "\n# AI search and live answer bots (same site-wide rules as all crawlers)\n";
			foreach ( $allowed_agents as $agent ) {
				$directives .= 'User-agent: ' . $agent . "\n";
			}
			if ( empty( $shared_rules ) ) {
				$directives .= "Allow: /\n";
			} else {
				$directives .= implode( "\n", $shared_rules ) . "\n";
			}
		}

		if ( ! empty( $blocked_agents ) ) {
			$directives .= "\n# AI model training crawlers\n";
			foreach ( $blocked_agents as $agent ) {
				$directives .= 'User-agent: ' . $agent . "\n";
			}
			$directives .= "Disallow: /\n";
		}

		$utility_paths = self::get_utility_disallow_paths( $home_path );
		if ( ! empty( $utility_paths ) ) {
			$directives .= "\n# Transactional pages\nUser-agent: *\n";
			foreach ( $utility_paths as $path ) {
				$directives .= 'Disallow: ' . $path . "\n";
			}
		}

		if ( Settings::get( 'llms_enabled', 1 ) ) {
			$directives .= "\n# LLMs.txt AI index: " . esc_url_raw( home_url( '/llms.txt' ) ) . "\n";
		}

		return $output . $directives;
	}

	/**
	 * Collect the Allow/Disallow lines from every "User-agent: *" group in robots.txt.
	 *
	 * @param string $robots Robots.txt content.
	 * @return string[]
	 */
	public static function extract_wildcard_rules( $robots ) {
		$rules         = array();
		$in_wildcard   = false;
		$previous_ua   = false;
		$lines         = preg_split( '/\r\n|\r|\n/', (string) $robots );

		foreach ( $lines as $line ) {
			$line = trim( preg_replace( '/#.*$/', '', $line ) );
			if ( '' === $line || false === strpos( $line, ':' ) ) {
				continue;
			}
			list( $field, $value ) = array_map( 'trim', explode( ':', $line, 2 ) );
			$field = strtolower( $field );

			if ( 'user-agent' === $field ) {
				// Consecutive user-agent lines belong to one group.
				$in_wildcard = $previous_ua ? ( $in_wildcard || '*' === $value ) : ( '*' === $value );
				$previous_ua = true;
				continue;
			}
			$previous_ua = false;

			if ( $in_wildcard && ( 'allow' === $field || 'disallow' === $field ) && '' !== $value ) {
				$rules[] = ucfirst( $field ) . ': ' . $value;
			}
		}

		return $rules;
	}

	/**
	 * WooCommerce cart/checkout/account paths that crawlers should skip.
	 *
	 * Only real WooCommerce pages are listed, so a regular page that happens to be
	 * called "cart" on a non-shop site is never blocked.
	 *
	 * @param string $home_path Home URL path with trailing slash.
	 * @return string[]
	 */
	private static function get_utility_disallow_paths( $home_path ) {
		if ( ! function_exists( 'wc_get_page_id' ) ) {
			return array();
		}

		$paths = array();
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
			$page_id = (int) wc_get_page_id( $page );
			if ( $page_id <= 0 || $page_id === (int) get_option( 'page_on_front' ) ) {
				continue;
			}
			$path = (string) wp_parse_url( (string) get_permalink( $page_id ), PHP_URL_PATH );
			if ( '' !== $path && '/' !== $path && trailingslashit( $path ) !== $home_path ) {
				$paths[] = trailingslashit( $path );
			}
		}

		return array_values( array_unique( $paths ) );
	}

	/**
	 * Output snippet control meta tags for Google AI Overviews.
	 *
	 * @return void
	 */
	public function output_meta_snippet_controls() {
		if ( ! Settings::get( 'geo_snippet_controls', 0 ) ) {
			return;
		}

		$max_length = intval( Settings::get( 'max_snippet_length', -1 ) );
		if ( -1 === $max_length ) {
			echo '<meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />' . "\n";
		} elseif ( $max_length > 0 ) {
			echo '<meta name="robots" content="max-snippet:' . esc_attr( $max_length ) . ', max-image-preview:large" />' . "\n";
		}
	}
}
