<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Sentara_Foundation
 */

get_header();
?>

	<section id="primary">
		<main id="main" class="pt-[66px] lg:pt-[140px] xl:pt-[164px]">

		<?php if ( have_posts() ) : ?>

		<section class="hero-internal-section max-w-full relative overflow-hidden padding-xsmall lg:pb-0 pt-0-important pb-0-important">  
        <div class="w-full lg:container lg:px-[1.5rem] px-0 mx-auto lg:px-[40px] relative z-2">                              
                    
          <div class=" flex flex-col items-center  lg:gap-y-0 gap-y-[1.5em] lg:rounded-[16px] overflow-hidden py-[38px] bg-tertiary lg:pl-[72px]">               
              <div class="w-full lg:px-[1.5rem] px-[3rem] custom-p-info">
				<?php
				printf(
					/* translators: 1: search result title. 2: search term. */
					'<h1 class="text-foreground mb-0 font-normal regular">%1$s <span>%2$s</span></h1>',
					esc_html__( 'Search results for:', 'sentara-foundation' ),
					get_search_query()
				);
				?>                     
                      
                </div>   
            </div> 
         </div>
        </section>
        <section class="content-info-section max-w-full relative overflow-hidden bg-white">        
           <div class="w-full padding-small ">  
              <div class="container mx-auto custom-p-info px-[3rem]  lg:px-[40px]">
                <div class="mx-auto lg:max-w-[85%] xl:max-w-[70%]">  
					<div class="flex flex-col gap-y-[30px]">
				<?php
				// Start the Loop.
				while ( have_posts() ) :
					the_post(); ?>
					<?php get_template_part( 'template-parts/content/content', 'excerpt' ); ?>

				<?php	// End the loop.
				endwhile; ?>

				<?php // Previous/next page navigation.
				sentara_foundation_the_posts_navigation(); ?>

			<?php else :

				// If no content is found, get the `content-none` template part.
				get_template_part( 'template-parts/content/content', 'none' );

			endif;
			?>
			</div>
				</div>
			  </div>
		   </div>
		</section>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
