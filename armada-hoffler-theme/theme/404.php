<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Armada_Hoffler_Theme
 */

get_header();

$subheading = get_field('404_subheadline', 'option');
$heading = get_field('404_headline', 'option');
$description = get_field('404_text', 'option');
$button = get_field('404_cta', 'option');
?>

	<section id="primary" class="pt-[99px] lg:pt-[82px]">
		<main id="main">
			<section class="info-text-section max-w-full relative  mt-[25px] lg:mt-[56px]  padding-small  lg:pt-0 pt-0-important  "> 
        <div class="container mx-auto">     
          <div class="flex flex-col ">
          <div class="w-full text-center">
			   <?php if($subheading): ?>
			    <div class="eyebrow text-ah-dark-blue mb-[10px]" data-aos="fade-up"><?php echo $subheading; ?></div>   
				<?php endif; ?>	
				<?php if($heading): ?>
                  <h1 class="text-ah-midnight mb-0" data-aos="fade-up"><?php echo $heading; ?></h1>  
				  <?php endif; ?>
				  <?php if($description): ?>
				  <div class="text-large text-ah-midnight style-disc mt-5 lg:mt-8 mx-auto lg:max-w-[70%]" data-aos="fade-up" >                 
                        <?php echo $description; ?>
                    </div>
			     <?php endif; ?>		
            </div>
          </div>  
		  <?php if ($button) :
				$url = $button['url'];
				$title = $button['title'];
				$target = $button['target'] ? $button['target'] : '_self';  ?>
		  <div class="w-full">
			<div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-6 lg:mt-8" data-aos="fade-up">
				<div class="relative group">
				<a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn w-fit btn_outline_light">
					<?php echo esc_html($title); ?>                                                         
				</a> 
				</div> 
			</div>
	</div>  
		<?php endif; ?>	
        </div>  
    </section>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
