<?php
/**
 * Theme hooks bootstrap.
 *
 * @package theme_ai_sandbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme actions in one place.
 */
class ThemeAiSandboxHooks {
	/**
	 * Initializes action hooks.
	 */
	public function __construct() {
		add_action( 'after_setup_theme', [ $this, 'register_theme_hooks' ] );
	}

	/**
	 * Registers custom theme hooks.
	 *
	 * @return void
	 */
	public function register_theme_hooks() {
		// Reserved for project-wide action hooks.
	}
}

new ThemeAiSandboxHooks();
