<?php
/**
 * Template part for displaying post archives and search results
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armada_Hoffler_Theme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class("post-item post-card w-full md:w-1/2 lg:w-1/3 md:px-5 mt-4 shape-post"); ?>>
  <div class="w-full h-full flex flex-col group relative">                                 
		<div class="overflow-hidden post-image flex w-full relative z-[1] h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]">
			<a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0" class="w-full block h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]"><?php the_post_thumbnail('full'); ?> </a>
		</div>                                                   
	<div class="post-content bg-ah-light-blue-tint flex-grow p-[40px] flex flex-col">                               
		<h4 class="post-title text-ah-midnight group-hover:text-ah-dark-blue"><a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0"><?php the_title(); ?></a></h4>
	</div>  
</div>  
</article><!-- #post-${ID} -->
