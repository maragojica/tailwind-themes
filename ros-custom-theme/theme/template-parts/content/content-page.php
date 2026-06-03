<?php
/**
 * Template part for displaying pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ROS_Custom_Theme
 */
$top_space = get_field('add_top_body_padding');
?>

<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content <?php if($top_space): ?> body-top-padding <?php endif; ?>">
		<?php
		the_content();		
		?>
	</div><!-- .entry-content -->

	</div><!-- #post-<?php the_ID(); ?> -->
