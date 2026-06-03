<?php
/**
 * The template for displaying all single team members
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package eventage
 */

get_header();
?>

	<section id="primary">
		<main id="main">

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', 'leadership' );

				// End the loop.
			endwhile;
			?>
		<?php $add_footer_cta = get_field('add_footer_cta');  
		if($add_footer_cta): 
		get_template_part('template-parts/sections/section-leadership-cta'); 
		endif; ?>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
