<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep Dashify’s admin navigation visible on Microsoft Clarity’s embed screen.
 *
 * Clarity prints a self-closing <iframe ... />. Iframe is not a void element, so
 * the browser treats everything after that tag (including #dashify-navigation and
 * its relocator script) as iframe fallback content and removes it when the embed
 * loads.
 *
 * We buffer the Clarity admin page and rewrite the iframe to a properly closed tag.
 */
class Dashify_Pro_Clarity_Compat {
	public function __construct() {
		add_action( 'current_screen', array( $this, 'maybe_start_buffer' ) );
	}

	/**
	 * Start buffering on the Clarity admin screen so we can fix the iframe markup.
	 */
	public function maybe_start_buffer() {
		if ( ! $this->is_clarity_screen() ) {
			return;
		}

		if ( 'no' === get_option( 'dashify_navigation_enabled', 'yes' ) ) {
			return;
		}

		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		ob_start( array( $this, 'fix_clarity_iframe_markup' ) );
	}

	/**
	 * Rewrite Clarity’s self-closing iframe to a properly closed one.
	 *
	 * @param string $html Full admin page HTML.
	 * @return string
	 */
	public function fix_clarity_iframe_markup( $html ) {
		if ( ! is_string( $html ) || $html === '' ) {
			return $html;
		}

		// Self-closing Microsoft Clarity iframe → properly closed iframe.
		$html = preg_replace(
			'#<iframe(\s[^>]*\btitle=(["\'])Microsoft Clarity\2[^>]*)/\s*>#i',
			'<iframe$1></iframe>',
			$html,
			1
		);

		// Open Clarity iframe with no closing tag before the next sibling markup.
		$html = preg_replace(
			'#(<iframe\s[^>]*\btitle=(["\'])Microsoft Clarity\2[^>]*)>(?!\s*</iframe>)#i',
			'$1></iframe>',
			$html,
			1
		);

		return $html;
	}

	/**
	 * @return bool
	 */
	private function is_clarity_screen() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && 'toplevel_page_microsoft-clarity' === $screen->id;
	}
}
