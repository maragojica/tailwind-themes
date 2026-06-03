<?php
/**
 * The template for displaying all single properties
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
				get_template_part( 'template-parts/content/content', 'single-properties' );			

				// End the loop.
			endwhile;
			?>			
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
