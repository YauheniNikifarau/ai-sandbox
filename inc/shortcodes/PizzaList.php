<?php
/**
 * Theme shortcodes.
 *
 * @package theme_ai_sandbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and renders the pizza list shortcode.
 */
class PizzaList {
	/**
	 * Registers shortcode callbacks.
	 *
	 * @return void
	 */
	public function register() {
		add_shortcode( 'pizza-list', [ $this, 'render_pizza_list_shortcode' ] );
	}

	/**
	 * Renders pizza list shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render_pizza_list_shortcode( $atts ) {
		$atts = shortcode_atts(
			[
				'price_range' => '',
			],
			$atts,
			'pizza-list'
		);

		$price_range = strtolower( trim( $atts['price_range'] ) );

		$query_args = [
			'post_type'      => 'pizza',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		];

		if ( 'low' === $price_range ) {
			$query_args['meta_query'] = [
				[
					'key'     => 'price',
					'value'   => 10,
					'compare' => '<',
					'type'    => 'NUMERIC',
				],
			];
		} elseif ( 'mid' === $price_range ) {
			$query_args['meta_query'] = [
				'relation' => 'AND',
				[
					'key'     => 'price',
					'value'   => 10,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				],
				[
					'key'     => 'price',
					'value'   => 20,
					'compare' => '<=',
					'type'    => 'NUMERIC',
				],
			];
		} elseif ( 'high' === $price_range ) {
			$query_args['meta_query'] = [
				[
					'key'     => 'price',
					'value'   => 20,
					'compare' => '>',
					'type'    => 'NUMERIC',
				],
			];
		}

		$pizza_query = new WP_Query( $query_args );

		ob_start();
		?>
		<div class="pizza-shortcode-list">
			<?php
			if ( $pizza_query->have_posts() ) {
				?>
				<ul class="pizza-shortcode-list__items">
					<?php
					while ( $pizza_query->have_posts() ) {
						$pizza_query->the_post();
						$pizza_price = get_post_meta( get_the_ID(), 'price', true );
						?>
						<li class="pizza-shortcode-list__item">
							<span class="pizza-shortcode-list__title"><?php the_title(); ?></span>
							<?php
							if ( '' !== $pizza_price ) {
								?>
								<span class="pizza-shortcode-list__price"><?php echo esc_html( $pizza_price ); ?></span>
								<?php
							}
							?>
						</li>
						<?php
					}
					?>
				</ul>
				<?php
			} else {
				?>
				<p class="pizza-shortcode-list__empty">
					<?php esc_html_e( 'No pizzas found.', 'theme_ai_sandbox' ); ?>
				</p>
				<?php
			}
			?>
		</div>
		<?php

		wp_reset_postdata();

		return trim( ob_get_clean() );
	}
}
