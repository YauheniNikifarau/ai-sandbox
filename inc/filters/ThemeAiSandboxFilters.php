<?php
/**
 * Theme filters bootstrap.
 *
 * @package theme_ai_sandbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme filters in one place.
 */
class ThemeAiSandboxFilters {
	/**
	 * Initializes filter hooks.
	 */
	public function __construct() {
		add_filter( 'use_block_editor_for_post', [ $this, 'disable_gutenberg' ], 10, 2 );
		add_filter( 'use_block_editor_for_post_type', [ $this, 'disable_gutenberg_for_post_type' ], 10, 2 );
		add_action( 'init', [ $this, 'ensure_shortcode_content_filter' ], 20 );
	}

	/**
	 * Ensures shortcode parsing is enabled for post content.
	 *
	 * @return void
	 */
	public function ensure_shortcode_content_filter() {
		if ( false === has_filter( 'the_content', 'do_shortcode' ) ) {
			add_filter( 'the_content', 'do_shortcode', 11 );
		}
	}

	/**
	 * Disables Gutenberg editor for pizza posts.
	 *
	 * @param bool    $use_block_editor Whether the block editor should be used.
	 * @param WP_Post $post Current post object.
	 * @return bool
	 */
	public function disable_gutenberg( $use_block_editor, $post ) {
		if ( $post instanceof WP_Post && 'pizza' === $post->post_type ) {
			return false;
		}

		return $use_block_editor;
	}

	/**
	 * Disables Gutenberg editor for pizza post type.
	 *
	 * @param bool   $use_block_editor Whether the block editor should be used.
	 * @param string $post_type Current post type.
	 * @return bool
	 */
	public function disable_gutenberg_for_post_type( $use_block_editor, $post_type ) {
		if ( 'pizza' === $post_type ) {
			return false;
		}

		return $use_block_editor;
	}
}

new ThemeAiSandboxFilters();
