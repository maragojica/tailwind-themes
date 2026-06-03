<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Armada_Hoffler_Theme
 */

get_header();
?>

	<section id="primary" class="pt-[99px] lg:pt-[82px]">
		<main id="main" class="search-results-section max-w-full relative  mt-[25px] lg:mt-[56px]  padding-small  lg:pt-0 pt-0-important">
        <div class="container mx-auto">
		<?php if ( have_posts() ) : ?>
			<div class="flex flex-col ">
				<div class="w-full mb-[20px] text-left" data-aos="fade-up">      
				  
				<?php
				printf(
					/* translators: 1: search result title. 2: search term. */
					'<h1 class="text-ah-midnight mb-0">%1$s <span>%2$s</span></h1>',
					esc_html__( 'Search results for:', 'armada-hoffler-theme' ),
					get_search_query()
				);
				?>
				</div>
             </div>		
			<div class="w-full">
              <div id="posts-container" class="post-content relative z-[2] flex flex-col flex-wrap md:flex-row md:-mx-4 gap-y-[32px]" data-aos="fade-up"> 	
			<?php
			// Start the Loop.
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', 'search' );

				// End the loop.
			endwhile; ?>
			<div class="w-full">
					 <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-6 lg:mt-8" data-aos="fade-up">
                           <div class="relative group">
                            <a href="" tabindex="0" target="_self" aria-label="Load More" title="Load More" class="load-more-post btn w-fit btn_outline_light">
                                Load More                                                          
                             </a> 
                           </div> 
                      </div>
				</div>
			</div>   
           </div>
			

	<?php else :

			// If no content is found, get the `content-none` template part.
			get_template_part( 'template-parts/content/content', 'none' );

		endif;
		?>
		</div>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
