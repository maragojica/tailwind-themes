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
	<div class="post-content bg-ah-light-blue-tint flex-grow p-[40px] flex flex-col justify-between gap-y-[20px]">                               
		<h4 class="post-title text-ah-midnight group-hover:text-ah-dark-blue"><a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0"><?php the_title(); ?></a></h4>
	    <a href="<?php the_permalink(); ?>" class="svg-link transition-colors duration-200" aria-label="<?php echo esc_attr($title); ?>">
			<svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" class="inline-block align-middle svg-arrow transition-colors duration-200">
				<rect x="1" y="1" width="43" height="43" stroke="#78BDDD" stroke-width="2"/>
				<path d="M24.5858 22.9999L19.2929 28.5448C19.1052 28.7425 19 29.0085 19 29.2856C19 29.5627 19.1052 29.8287 19.2929 30.0264C19.3852 30.1236 19.4952 30.2008 19.6166 30.2534C19.738 30.3061 19.8683 30.3333 20 30.3333C20.1316 30.3333 20.2619 30.3061 20.3833 30.2534C20.5047 30.2008 20.6148 30.1236 20.707 30.0264L26.7071 23.7407C26.8948 23.543 27 23.277 27 22.9999C27 22.7228 26.8948 22.4568 26.7071 22.2591L20.7073 15.9734C20.6151 15.8763 20.505 15.7991 20.3836 15.7464C20.2623 15.6937 20.1319 15.6666 20.0003 15.6666C19.8686 15.6666 19.7383 15.6937 19.6169 15.7464C19.4955 15.7991 19.3855 15.8763 19.2932 15.9734C19.1055 16.1711 19.0003 16.4371 19.0003 16.7142C19.0003 16.9913 19.1055 17.2573 19.2932 17.455L24.5858 22.9999Z" fill="#002B48"/>
			</svg>
		</a>
	</div>  	
</div>  
</article><!-- #post-${ID} -->
