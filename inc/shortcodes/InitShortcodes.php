<?php
/**
 * Shortcodes bootstrap registry.
 *
 * @package theme_ai_sandbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/shortcodes/PizzaList.php';

/**
 * Initializes and registers all shortcode classes.
 */
class InitShortcodes {
	/**
	 * Shortcode class instances.
	 *
	 * @var array
	 */
	private $shortcodes = [];

	/**
	 * Sets up shortcode classes and registration hook.
	 */
	public function __construct() {
		$this->shortcodes = [
			new PizzaList(),
		];

		add_action( 'init', [ $this, 'registerShortcodes' ] );
		add_action( 'wp_loaded', [ $this, 'logShortcodeStatus' ], 99 );
	}

	/**
	 * Registers all shortcodes from configured classes.
	 *
	 * @return void
	 */
	public function registerShortcodes() {
		foreach ( $this->shortcodes as $shortcode ) {
			if ( is_object( $shortcode ) && method_exists( $shortcode, 'register' ) ) {
				$shortcode->register();
			}
		}
	}

	/**
	 * Logs shortcode registration status in debug mode.
	 *
	 * @return void
	 */
	public function logShortcodeStatus() {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		error_log( 'theme_ai_sandbox: pizza-list shortcode registered = ' . ( shortcode_exists( 'pizza-list' ) ? 'yes' : 'no' ) );
	}
}
