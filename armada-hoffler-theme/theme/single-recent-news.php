<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Armada_Hoffler_Theme
 */

get_header();
?>

	<section id="primary">
		<main id="main">

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', 'recent-news' );			

				// End the loop.
			endwhile;
			?>
			<?php echo get_template_part('template-parts/sections/section-related-recent-news'); ; ?>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
