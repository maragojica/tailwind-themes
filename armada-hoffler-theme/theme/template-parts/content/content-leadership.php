<?php
/**
 * Template part for displaying single team members
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package eventage
 */

?>
<?php $position = get_field('position'); 
$bio = get_the_content();?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
   
	<div class="entry-content ">
		<section class="bio-team-title overflow-hidden z-[1] max-w-full relative pt-[3em] lg:pt-[90px] pb-[40px] bg-white">
		  <div class="container mx-auto pt-[25px] lg:pt-[56px]">
			<div class="max-w-full lg:max-w-[80%] mx-auto">
		    <div class="h-full flex flex-col lg:flex-row items-start justify-start lg:justify-end gap-y-[2em] lg:gap-y-0 lg:gap-x-[60px]">
			<div class="w-full lg:w-1/4"></div>
		     	<div class="w-full lg:w-3/4">						
						<h1 class="text-ah-midnight mb-0 lg:mt-[12px]"><?php the_title();?></h1>
						<?php if($position): ?>
							<div class="text-ah-midnight text-large mb-0 mt-[10px]" ><p class="mb-0"><?php echo $position; ?></p></div>
						<?php endif; ?>	
				</div>
				</div>
			</div>
		  </div>
		</section>
		<section class="bio-team-section bg-ah-light-blue-tint h-fit max-w-full relative pt-[40px] lg:pb-[90px] pb-[3em]">
			<div class="container mx-auto">
				<div class="max-w-full lg:max-w-[80%] mx-auto">
				<div class="h-full flex flex-col lg:flex-row items-start gap-y-[2em] lg:gap-y-0 lg:gap-x-[60px]">
					<div class="w-full lg:w-1/4">
					<div class="team-box lg:mt-[-163px] relative z-[2] h-fit lg:h-[280px] 2xl:h-[22em] mb-4 shape-team overflow-hidden" ><?php echo get_the_post_thumbnail( get_the_id(), 'full', array( 'class'  => 'w-full h-full object-cover object-top transition-opacity duration-300' ) ); ?></div>
				</div>
					<div class="w-full lg:w-3/4">						
						<?php if($bio): ?>
							<div class="text-ah-midnight style-disc" data-aos="fade-up"><?php echo $bio; ?></div>
							<?php endif; ?>		
							<div class="flex flex-wrap gap-3 lg:gap-8 mt-6 lg:mt-8 justify-start" data-aos="fade-up">
                             <div class="relative group">
                            <a href="/leadership" tabindex="0" aria-label="Back to Team " title="Back to Team " class="btn w-fit btn_outline_light">                                 
							   <span class="external-link-icon pr-[10px]" aria-hidden="true">								
								<svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">								
								<g mask="url(#mask0_4186_2032)">
									<path d="M4.25765 7.69269C4.51256 7.96446 4.76747 8.23623 5.02238 8.508C5.58178 9.1092 6.14386 9.70752 6.69829 10.3141C6.83742 10.4583 6.93792 10.6401 6.98924 10.8406C7.04057 11.0411 7.04082 11.2527 6.98996 11.4533C6.93911 11.6539 6.83904 11.8361 6.70025 11.9807C6.56146 12.1252 6.38908 12.2269 6.20121 12.275C6.01706 12.3281 5.82289 12.3259 5.63985 12.2685C5.4568 12.211 5.29189 12.1006 5.16309 11.9492C3.82991 10.5154 2.49775 9.08065 1.1666 7.64491C1.07139 7.54238 0.97542 7.43903 0.879829 7.33773C0.774572 7.22925 0.690845 7.09889 0.633716 6.95456C0.576586 6.81022 0.547241 6.6549 0.547456 6.498C0.54767 6.34109 0.577439 6.18587 0.634963 6.04171C0.692487 5.89756 0.77657 5.76747 0.882123 5.65932C2.30962 4.12202 3.73776 2.58471 5.16653 1.0474C5.29874 0.897488 5.46582 0.788445 5.65041 0.731608C5.835 0.674772 6.03036 0.672215 6.21617 0.724207C6.40199 0.776199 6.57148 0.88084 6.70703 1.02725C6.84258 1.17367 6.93925 1.35651 6.98697 1.55677C7.04061 1.75597 7.04158 1.96733 6.98977 2.16709C6.93796 2.36685 6.83542 2.54708 6.6937 2.68751C5.92183 3.52205 5.14856 4.35508 4.37389 5.1866C4.33565 5.22777 4.29129 5.26896 4.25 5.30808L4.26071 5.34101C4.31398 5.34101 4.36713 5.34101 4.42015 5.34101C6.49563 5.34101 8.57124 5.34101 10.647 5.34101C11.2353 5.34101 11.8235 5.34101 12.4116 5.34101C12.6762 5.33793 12.9327 5.43991 13.1319 5.62749C13.3312 5.81507 13.4593 6.07511 13.4918 6.35796C13.5244 6.64081 13.459 6.92666 13.3083 7.16094C13.1576 7.39521 12.932 7.56148 12.6747 7.62803C12.5763 7.65287 12.4755 7.6649 12.3745 7.66386C9.71808 7.66578 7.06179 7.66578 4.40562 7.66386L4.27218 7.66386L4.25726 7.69186" fill="#002B48"/>
								</g>
								</svg>								 
								</span>
								Back to Team 
                            </a> 
                       </div>            
                         </div>					
					</div>
				</div>
				</div>
			</div>
		</section>		
	</div><!-- .entry-content -->

</article><!-- #post-${ID} -->
