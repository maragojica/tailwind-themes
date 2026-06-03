<?php
/**
 * Template part for displaying single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ROS_Custom_Theme
 */
$top_space = get_field('add_top_body_padding');
?>

<div class="single-content <?php if($top_space): ?> body-top-padding <?php endif; ?>">
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<section class="content-section max-w-full relative padding-large"> 
		<div class="container mx-auto">     
		<div class="w-full  mx-auto lg:max-w-[70%]"> 
		<div class="flex flex-col ">
			<div class="w-full"> 
				<?php if( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail mb-4 lg:mb-8">
						<?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover object-center h-[20em] md:h-[30em] lg:h-[280px] 2xl:h-[365px] rounded-[10px]' ) ); ?>
					</div>
				<?php endif; ?>
				<?php
				$display_date = strtoupper( get_the_date( 'F j, Y' ) );
				
				$categories = get_the_category( get_the_ID() );
				$term_label = '';

				if ( ! empty( $categories ) ) {
					foreach ( $categories as $cat ) {
						if ( strtolower( $cat->slug ) === 'all' || strtolower( $cat->name ) === 'all' ) {
							continue;
						}
						$term_label = $cat->name;
						break;
					}
				}
				?>
				<div class="eyebrow mb-[20px]">
					<?php if ( $display_date ) : ?>
						<?php echo esc_html( $display_date ); ?>
					<?php endif; ?>

					<?php if ( $display_date && $term_label ) : ?>  |  <?php endif; ?>

					<?php if ( $term_label ) : ?>
						<?php echo esc_html( $term_label ); ?>
					<?php endif; ?>
				</div>
				<h1 class="mb-0" >
					<?php the_title(); ?>
				</h1> 
				<div class="content-info style-disc mt-[15px]">                 
					<?php the_content(); ?>                   
				</div> 
			</div>    
			</div>  
			</div> 
		</div>   
</section>

</article><!-- #post-${ID} -->
</div> 
