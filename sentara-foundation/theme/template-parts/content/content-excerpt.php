<?php
/**
 * Template part for displaying post archives and search results
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class("news-list-card flex flex-col md:flex-row h-full md:gap-x-[32px] md:items-center  news-item"); ?>>
	
	<div class="news-list-content group p-[24px] md:p-0 flex flex-col"> 
		<?php the_title( sprintf( '<h4 class="news-title text-primary font-semibold mb-[8px]"><a href="%s" class="group-hover:text-foreground transition-colors" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h4>' ); ?>
		<div class="news-description text-foreground leading-relaxed">
		<?php the_excerpt(); ?>
		<div class="flex flex-wrap gap-2 gap-2 lg:gap-[16px] mt-[24px] justify-start">
          <div class="relative group sm:w-fit w-full">
				<a href="<?php echo esc_url( get_permalink() ); ?>" tabindex="0" target="_blank" aria-label="Read More" title="Read More" class="btn large sm:w-fit w-full btn_outline_primary ">
					Read More                                                                           
				</a> 
			</div>                    
         </div>
		</div>
	</div>
</article><!-- #post-${ID} -->
