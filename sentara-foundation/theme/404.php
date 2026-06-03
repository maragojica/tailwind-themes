<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Sentara_Foundation
 */

get_header();
$subheading = get_field('404_subheadline', 'option');
$heading = get_field('404_headline', 'option');
$description = get_field('404_text', 'option');
$button = get_field('404_cta', 'option');
?>

	<section id="primary" class="pt-[66px] lg:pt-[140px] xl:pt-[164px]">
		<main id="main">

			<section class="hero-internal-section max-w-full relative overflow-hidden  padding-small">   
    
				<div class="w-full lg:container lg:px-[1.5rem] px-0 mx-auto lg:px-[40px] relative z-2">  
				<div class="flex flex-col items-center lg:gap-y-0 gap-y-[1.5em] lg:rounded-[16px] overflow-hidden py-[38px] bg-tertiary lg:pl-[72px]">               
					<div class="w-full lg:px-[1.5rem] px-[3rem] custom-p-info">
						<?php if($subheading): ?>
							<div class="eyebrow text-primary mb-[12px]"  >
								<?php echo $subheading; ?>
							</div>   
						<?php endif; ?> 
							<?php if ($heading) : ?>								
							<h1 class="text-foreground mb-0 font-normal large" >
									<?php echo $heading; ?>
							</h1> 
						<?php endif; ?>                     
							<?php if($description): ?>
							<div class="text-foreground text-large style-disc mt-[20px]" >                 
								<?php echo $description; ?>                   
							</div>
						<?php endif; ?>  
							<?php if ($button) :
							$url = $button['url'];
							$title = $button['title'];
							$target = $button['target'] ? $button['target'] : '_self';  ?>
							<div class="w-full">
								<div class="flex flex-wrap gap-2 lg:gap-[16px] mt-[24px] justify-start">
									<div class="relative group">
									<a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn large w-fit btn_outline_primary ">
										<?php echo esc_html($title); ?>                                                         
									</a> 
									</div> 
								</div>
							</div>  
						<?php endif; ?>	 
					</div>   
			</div> 
		</section>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
