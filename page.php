<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package theme_ai_sandbox
 */

get_header();
?>

<main id="primary" class="site-main page-title-only">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>
			<header class="entry-header page-title-only__header">
				<h1 class="entry-title page-title-only__title"><?php the_title(); ?></h1>
			</header>
			<div class="entry-content page-title-only__content">
				<?php
				the_content();
				?>
			</div>
			<?php
		}
	}
	?>
</main>

<?php
get_footer();
