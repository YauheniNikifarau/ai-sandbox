<?php
/**
 * Pizza custom post type and related features.
 *
 * @package theme_ai_sandbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles Pizza post type registration and rendering helpers.
 */
class ThemeAiSandboxPizza {
	/**
	 * Initializes hooks.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_post_type' ] );
		add_action( 'init', [ $this, 'register_meta' ] );
		add_action( 'add_meta_boxes', [ $this, 'register_meta_boxes' ] );
		add_action( 'save_post_pizza', [ $this, 'save_price_meta' ] );
	}

	/**
	 * Registers post type `pizza`.
	 *
	 * @return void
	 */
	public function register_post_type() {
		$labels = [
			'name'               => _x( 'Pizzas', 'post type general name', 'theme_ai_sandbox' ),
			'singular_name'      => _x( 'Pizza', 'post type singular name', 'theme_ai_sandbox' ),
			'menu_name'          => _x( 'Pizza', 'admin menu', 'theme_ai_sandbox' ),
			'add_new'            => _x( 'Add New', 'pizza', 'theme_ai_sandbox' ),
			'add_new_item'       => __( 'Add New Pizza', 'theme_ai_sandbox' ),
			'edit_item'          => __( 'Edit Pizza', 'theme_ai_sandbox' ),
			'new_item'           => __( 'New Pizza', 'theme_ai_sandbox' ),
			'view_item'          => __( 'View Pizza', 'theme_ai_sandbox' ),
			'search_items'       => __( 'Search Pizzas', 'theme_ai_sandbox' ),
			'not_found'          => __( 'No pizzas found.', 'theme_ai_sandbox' ),
			'not_found_in_trash' => __( 'No pizzas found in Trash.', 'theme_ai_sandbox' ),
			'all_items'          => __( 'All Pizzas', 'theme_ai_sandbox' ),
		];

		register_post_type(
			'pizza',
			[
				'labels'       => $labels,
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => [ 'slug' => 'pizza' ],
				'supports'     => [ 'title', 'editor', 'thumbnail' ],
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-food',
			]
		);
	}

	/**
	 * Registers `price` post meta for pizza.
	 *
	 * @return void
	 */
	public function register_meta() {
		register_post_meta(
			'pizza',
			'price',
			[
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => [ $this, 'sanitize_price_value' ],
				'auth_callback'     => static function() {
					return current_user_can( 'edit_posts' );
				},
			]
		);
	}

	/**
	 * Registers meta boxes for pizza.
	 *
	 * @return void
	 */
	public function register_meta_boxes() {
		add_meta_box(
			'theme-ai-sandbox-pizza-price',
			__( 'Pizza Price', 'theme_ai_sandbox' ),
			[ $this, 'render_price_meta_box' ],
			'pizza',
			'side',
			'default'
		);
	}

	/**
	 * Renders the price meta box.
	 *
	 * @param WP_Post $post Current post object.
	 * @return void
	 */
	public function render_price_meta_box( $post ) {
		wp_nonce_field( 'theme_ai_sandbox_save_pizza_price', 'theme_ai_sandbox_pizza_price_nonce' );
		$current_price = get_post_meta( $post->ID, 'price', true );
		?>
		<p>
			<label for="theme_ai_sandbox_pizza_price"><?php esc_html_e( 'Price', 'theme_ai_sandbox' ); ?></label>
		</p>
		<input
			type="text"
			id="theme_ai_sandbox_pizza_price"
			name="theme_ai_sandbox_pizza_price"
			value="<?php echo esc_attr( $current_price ); ?>"
			class="widefat"
			placeholder="<?php esc_attr_e( 'e.g. 12.99', 'theme_ai_sandbox' ); ?>"
		/>
		<?php
	}

	/**
	 * Saves pizza price meta value.
	 *
	 * @param int $post_id Current post ID.
	 * @return void
	 */
	public function save_price_meta( $post_id ) {
		if ( ! isset( $_POST['theme_ai_sandbox_pizza_price_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['theme_ai_sandbox_pizza_price_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'theme_ai_sandbox_save_pizza_price' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( ! isset( $_POST['theme_ai_sandbox_pizza_price'] ) ) {
			delete_post_meta( $post_id, 'price' );
			return;
		}

		$price = $this->sanitize_price_value( wp_unslash( $_POST['theme_ai_sandbox_pizza_price'] ) );
		if ( '' === $price ) {
			delete_post_meta( $post_id, 'price' );
			return;
		}

		update_post_meta( $post_id, 'price', $price );
	}

	/**
	 * Sanitizes pizza price value and keeps numeric-only format.
	 *
	 * @param mixed $price Raw price value.
	 * @return string
	 */
	public function sanitize_price_value( $price ) {
		if ( ! is_scalar( $price ) ) {
			return '';
		}

		$price_value = str_replace( ',', '.', trim( (string) $price ) );
		if ( '' === $price_value || ! is_numeric( $price_value ) ) {
			return '';
		}

		$normalized_price = (string) (float) $price_value;
		if ( (float) $normalized_price < 0 ) {
			return '';
		}

		return $normalized_price;
	}
}
