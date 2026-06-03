<?php
/**
 * Template part for displaying pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */


?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content pt-[66px] lg:pt-[140px] xl:pt-[164px]">
		<?php
		the_content();		
		?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->
