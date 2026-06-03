<?php
/**
 * Template part for displaying a message when posts are not found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */

?>

<section>
	
	<section class="hero-internal-section max-w-full relative overflow-hidden padding-xsmall lg:pb-0 pt-0-important pb-0-important">  
        <div class="w-full lg:container lg:px-[1.5rem] px-0 mx-auto lg:px-[40px] relative z-2">                              
                    
          <div class=" flex flex-col items-center  lg:gap-y-0 gap-y-[1.5em] lg:rounded-[16px] overflow-hidden py-[38px] bg-tertiary lg:pl-[72px]">               
              <div class="w-full lg:px-[1.5rem] px-[3rem] custom-p-info">				                    
                 <?php if ( is_search() ) : ?>

			
				<?php
				printf(
					/* translators: 1: search result title. 2: search term. */
					'<h1 class="text-foreground mb-0 font-normal regular">%1$s <span>%2$s</span></h1>',
					esc_html__( 'Search results for:', 'sentara-foundation' ),
					get_search_query()
				);
				?>
			

		<?php else : ?>

			<h1 class="text-foreground mb-0 font-normal regular"><?php esc_html_e( 'Nothing Found', 'sentara-foundation' ); ?></h1>

		<?php endif; ?>     
                </div>   
            </div> 
         </div>
        </section>
		  <section class="content-info-section max-w-full relative overflow-hidden bg-white">        
           <div class="w-full padding-small ">  
              <div class="container mx-auto custom-p-info px-[3rem]  lg:px-[40px]">
                <div class="mx-auto lg:max-w-[85%] xl:max-w-[70%]"> 

	<div <?php sentara_foundation_content_class( 'page-content' ); ?>>
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :
			?>

			<p>
				<?php esc_html_e( 'Your site is set to show the most recent posts on your homepage, but you haven&rsquo;t published any posts.', 'sentara-foundation' ); ?>
			</p>

			<p>
				<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
					<?php
					/* translators: 1: link to WP admin new post page. */
					esc_html_e( 'Add or publish posts', 'sentara-foundation' );
					?>
				</a>
			</p>

			<?php
		elseif ( is_search() ) :
			?>

			<p>
				<?php esc_html_e( 'Your search generated no results. Please try a different search.', 'sentara-foundation' ); ?>
			</p>

			<?php
			get_search_form();
		else :
			?>

			<p>
				<?php esc_html_e( 'No content matched your request.', 'sentara-foundation' ); ?>
			</p>

			<?php
			get_search_form();
		endif;
		?>
		</div>
			  </div>
		   </div>
		</section>
	</div><!-- .page-content -->

</section>
