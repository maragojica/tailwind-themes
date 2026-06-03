<?php
/**
 * Template part for displaying single stories posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */

 $add_breadcrumbs = get_field('add_breadcrumbs');  
$breadcrumbs = get_field('breadcrumbs'); 
$caption_featured_image = get_field('caption_featured_image'); 
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	<div class="entry-content pt-[66px] lg:pt-[140px] xl:pt-[164px]">
		<section class="content-post-section max-w-full relative overflow-hidden">
			<div class="w-full padding-xsmall pt-0-important">
				 <div class="container mx-auto custom-p-info px-[3rem] lg:px-[40px]">
					 <?php if($add_breadcrumbs && $breadcrumbs): ?>
                    <div class="breadcrumbs mb-[15px]">
                        <?php 
                        $breadcrumb_count = count($breadcrumbs);
                        $current_index = 0;
                        foreach($breadcrumbs as $breadcrumb):
                            $current_index++;
                            $title = $breadcrumb['title'];
                            $link = $breadcrumb['link'];                             
                             if($link):
                                $url = $link['url'];
                                $target = $link['target'] ? $link['target'] : '_self'; 
                             endif;
                        ?>
                            <span class="breadcrumb-item">
                                <?php if($link): ?>
                                    <a tabindex="0" aria-label="<?php echo $title; ?>" title="<?php echo $title; ?>" href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>"><?php echo esc_html($title); ?></a>
                                <?php else: ?>
                                    <?php echo esc_html($title); ?>
                                <?php endif; ?>
                            </span>
                            <?php if($current_index < $breadcrumb_count): ?>
                                <span class="breadcrumb-separator"></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
				<div class="w-full mt-[40px] mx-auto lg:max-w-[75%] xl:max-w-[60%]">
					 <?php 
					// Get the publish date
					$publish_date = get_the_date('F d, Y');
					?>
					<div class="news-date text-black text-large mb-[10px]">
						<?php echo esc_html($publish_date); ?>
					</div>
					<?php the_title( '<h1 class="mb-[40px]">', '</h1>' ); ?>
								<?php  $featured_image = has_post_thumbnail() ? [
						'url' => get_the_post_thumbnail_url(get_the_ID(), 'full'),
						'alt' => get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true)
					] : null; ?>
					<?php if ($featured_image) : ?>
                        <div class="single-featured-img relative rounded-[20px] lg:h-[367px] h-fit overflow-hidden">                           
							<img class="w-full h-full object-cover object-top rounded-[20px]" src="<?php echo esc_url($featured_image['url']); ?>" 
								alt="<?php echo esc_attr($featured_image['alt']); ?>">                           
                        </div>
						<?php if($caption_featured_image): ?>
							<div class="caption-featured-image text-xsmall text-black italic mt-[20px]">
								<?php echo esc_html($caption_featured_image); ?>
							</div>
						  <?php endif; ?>	
                    <?php endif; ?>
					<div class="text-foreground style-disc mt-[40px]">
						<?php
						the_content();		
						?>
					</div>
				</div>
				 </div>
			</div>
		</section>		
	</div><!-- .entry-content -->
</article><!-- #post-${ID} -->
