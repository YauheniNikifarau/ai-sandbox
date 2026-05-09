<?php
/**
 * Template Name: Pizza List
 * Template Post Type: page
 *
 * Displays a page with a list of Pizza posts.
 *
 * @package theme_ai_sandbox
 */

get_header();
?>
<main id="primary" class="site-main">
	<div class="pizza-archive">
		<header class="page-header">
			<h1 class="page-title"><?php the_title(); ?></h1>
		</header>
		<?php
		$pizza_query = new WP_Query(
			[
				'post_type'      => 'pizza',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			]
		);

		if ( $pizza_query->have_posts() ) {
			?>
			<ul class="pizza-archive__list">
				<?php
				while ( $pizza_query->have_posts() ) {
					$pizza_query->the_post();
					$pizza_price = get_post_meta( get_the_ID(), 'price', true );
					?>
					<li class="pizza-archive__item">
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<a href="<?php the_permalink(); ?>">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'medium_large' );
								}
								?>
								<h2><?php the_title(); ?></h2>
								<?php
								if ( '' !== $pizza_price ) {
									?>
									<p class="pizza-price"><?php echo esc_html( $pizza_price ); ?></p>
									<?php
								}
								?>
								<div class="entry-summary"><?php the_excerpt(); ?></div>
							</a>
						</article>
					</li>
					<?php
				}
				?>
			</ul>
			<?php
		} else {
			get_template_part( 'template-parts/content', 'none' );
		}

		wp_reset_postdata();
		?>
	</div>
</main>
<?php
get_footer();
