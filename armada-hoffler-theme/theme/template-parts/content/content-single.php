<?php
/**
 * Template part for displaying single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armada_Hoffler_Theme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="info-header-post max-w-full relative pt-[99px] lg:pt-[82px]"></div>
	<section class="content-section bg-ah-light-blue-tint max-w-full relative  mt-[100px] lg:mt-[200px] pb-[100px]">
		<div class="container mx-auto">
			<div class="flex flex-col justify-center">
				<div class="w-full lg:max-w-[70%] xl:max-w-[50%] mx-auto">
					<div class="custom-p-info px-[2rem] lg:px-0">
						<?php if( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail mb-4 lg:mb-8 mt-[-50px] lg:mt-[-100px]" data-aos="fade-in">
								<?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover object-center h-[20em] md:h-[30em] lg:h-[280px] 2xl:h-[365px]' ) ); ?>
							</div>
						<?php endif; ?>
						<h1 class="text-ah-midnight mb-[40px] mt-[40px]"><?php the_title(); ?></h1>
						<?php if ( !empty( get_the_content() ) ) : ?>
							<div class="text-ah-midnight style-disc mt-5 lg:mt-8 mx-auto" data-aos="fade-up">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>
						<div class="meta-post text-ah-midnight mt-[20px]" data-aos="fade-up"><?php echo get_the_date('F j, Y'); ?></div>
					</div>
				</div>
			</div>
		</div>
	</section>	
</article><!-- #post-${ID} -->
