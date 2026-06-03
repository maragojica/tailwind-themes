<?php
/**
 * Template part for displaying single properties
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armada_Hoffler_Theme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="info-header-post max-w-full relative pt-[99px] lg:pt-[157px]"></div>
	<section class="content-section bg-ah-light-blue-tint max-w-full relative  mt-[100px] lg:mt-[200px] pb-[100px]">
		<div class="container mx-auto">
			<div class="flex flex-col justify-center">
				<div class="w-full lg:max-w-[75%] xl:max-w-[949px] mx-auto">
					<div class="custom-p-info px-[2rem] lg:px-0">
							
						<?php if( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail mb-4 lg:mb-8 mt-[-88px] lg:mt-[-131px]" >
								<div class="flex flex-wrap gap-3 lg:gap-8 mb-6 lg:mb-8 justify-start" data-aos="fade-up">
                             <div class="relative group">
                            <a href="/portfolio/" tabindex="0" aria-label="Back to Portfolio " title="Back to Portfolio " class="btn w-fit btn_outline_light">                                 
							   <span class="external-link-icon pr-[10px]" aria-hidden="true">								
								<svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">								
								<g mask="url(#mask0_4186_2032)">
									<path d="M4.25765 7.69269C4.51256 7.96446 4.76747 8.23623 5.02238 8.508C5.58178 9.1092 6.14386 9.70752 6.69829 10.3141C6.83742 10.4583 6.93792 10.6401 6.98924 10.8406C7.04057 11.0411 7.04082 11.2527 6.98996 11.4533C6.93911 11.6539 6.83904 11.8361 6.70025 11.9807C6.56146 12.1252 6.38908 12.2269 6.20121 12.275C6.01706 12.3281 5.82289 12.3259 5.63985 12.2685C5.4568 12.211 5.29189 12.1006 5.16309 11.9492C3.82991 10.5154 2.49775 9.08065 1.1666 7.64491C1.07139 7.54238 0.97542 7.43903 0.879829 7.33773C0.774572 7.22925 0.690845 7.09889 0.633716 6.95456C0.576586 6.81022 0.547241 6.6549 0.547456 6.498C0.54767 6.34109 0.577439 6.18587 0.634963 6.04171C0.692487 5.89756 0.77657 5.76747 0.882123 5.65932C2.30962 4.12202 3.73776 2.58471 5.16653 1.0474C5.29874 0.897488 5.46582 0.788445 5.65041 0.731608C5.835 0.674772 6.03036 0.672215 6.21617 0.724207C6.40199 0.776199 6.57148 0.88084 6.70703 1.02725C6.84258 1.17367 6.93925 1.35651 6.98697 1.55677C7.04061 1.75597 7.04158 1.96733 6.98977 2.16709C6.93796 2.36685 6.83542 2.54708 6.6937 2.68751C5.92183 3.52205 5.14856 4.35508 4.37389 5.1866C4.33565 5.22777 4.29129 5.26896 4.25 5.30808L4.26071 5.34101C4.31398 5.34101 4.36713 5.34101 4.42015 5.34101C6.49563 5.34101 8.57124 5.34101 10.647 5.34101C11.2353 5.34101 11.8235 5.34101 12.4116 5.34101C12.6762 5.33793 12.9327 5.43991 13.1319 5.62749C13.3312 5.81507 13.4593 6.07511 13.4918 6.35796C13.5244 6.64081 13.459 6.92666 13.3083 7.16094C13.1576 7.39521 12.932 7.56148 12.6747 7.62803C12.5763 7.65287 12.4755 7.6649 12.3745 7.66386C9.71808 7.66578 7.06179 7.66578 4.40562 7.66386L4.27218 7.66386L4.25726 7.69186" fill="#002B48"/>
								</g>
								</svg>								 
								</span>
								Back to Portfolio 
                            </a> 
                       </div>            
                         </div>
								<?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover object-center h-[20em] md:h-[30em] lg:h-[365px] xl:h-[430px]' ) ); ?>
							</div>
						<?php endif; ?>
						<div class="property-content mb-[40px mt-[40px]">
							<?php
							$subheading = '';
							$state_terms = get_the_terms(get_the_ID(), 'property-state');
							$city = get_field('city');
							if ($state_terms && !is_wp_error($state_terms)) {
								// Exclude "All States" but include all other selected states
								$filtered_states = array_filter($state_terms, function($term) {
									return strtolower($term->name) !== 'all states';
								});

								if (!empty($filtered_states)) {
									$state_names = array_map(function($term) {
										return strtolower($term->name);
									}, $filtered_states);

									if ($city) {
										$subheading = strtolower($city) . ', ' . implode(', ', $state_names);
									} else {
										$subheading = implode(', ', $state_names);
									}
								}
							}
							$assets = '';
							$assets_terms = get_the_terms(get_the_ID(), 'property-asset-class');
							if ($assets_terms && !is_wp_error($assets_terms)) {
								$assets = array_map(function($term) {
									return strtolower($term->name);
								}, $assets_terms);
								$assets = implode(', ', $assets);
							}
							?>
							  <?php if($subheading): ?>
								<div class="eyebrow text-ah-dark-blue mb-[5px]"  >
									<?php echo $subheading; ?><?php if($assets): ?>&nbsp;&nbsp;|&nbsp;&nbsp;<span class="capitalize"><?php echo $assets; ?></span><?php endif; ?>
								</div>   
							<?php endif; ?> 
						     <h1 class="text-ah-midnight" data-aos="fade-up"><?php the_title(); ?></h1>
						</div>
						<?php if (  get_field('info')  ) : ?>
							<div class="text-ah-midnight text-large style-disc mt-5 lg:mt-8 mx-auto" data-aos="fade-up">
								<?php echo get_field('info'); ?>
							</div>
						<?php endif; ?>	
						<?php $buttons = get_field('buttons'); ?>
						<?php if ($buttons) : ?>
                <div class="flex flex-wrap flex-col justify-center gap-3 lg:gap-8 mt-6 lg:mt-8 <?php echo $btn_align;?>" data-aos="fade-up">
                    <?php foreach ($buttons as $button) : ?>
                        <?php 
                        $button_link = $button['button'];
                        $button_style = $button['button_style'];
                        $is_external = $button['is_external'];
                         $is_download = $button['is_download'];
                        if ($button_link) :
                            $url = $button_link['url'];
                            $title = $button_link['title'];
                            $target = $button_link['target'] ? $button_link['target'] : '_self';  ?>
							<div class="relative group">
									<a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn w-fit <?php if($button_style): echo $button_style; endif;?>">
										<?php echo esc_html($title); ?>
										<?php if ($is_external){ ?>
											<span class="external-link-icon pl-[10px]" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
												<path d="M0 12.375V2.52772H7.24007V3.89124H1.45052V11.0123H9.64416V6.86738H11.0955V12.375H0ZM5.06166 6.94598L10.8929 1.98774H7.81566V0.625H13.5577L13.4999 0.711167V6.03783H12.0496V2.8152L6.03525 7.95648L5.06166 6.94598Z" fill="white"/>
												</svg>
											</span>
										<?php }else{ ?>
											<svg class="external-link-icon ml-[10px]" xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none">
											<mask id="mask0_2556_824" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="15" height="14">
												<path d="M14.5 0.5H0.5V13.5H14.5V0.5Z" fill="white"/>
											</mask>
											<g mask="url(#mask0_2556_824)">
												<path d="M2.258 11.866H12.7938V11.7655C12.7938 10.9842 12.7938 10.2029 12.7938 9.42175C12.7955 9.21662 12.8807 9.01969 13.0323 8.87046C13.1839 8.72122 13.3906 8.6307 13.611 8.61707C13.8315 8.60344 14.0493 8.66769 14.2208 8.79695C14.3924 8.9262 14.505 9.11089 14.536 9.31399C14.5429 9.35298 14.547 9.39236 14.5481 9.43186C14.5481 10.5104 14.5481 11.5889 14.5481 12.6674C14.5526 12.8517 14.4893 13.0319 14.3688 13.1783C14.2482 13.3247 14.0775 13.4286 13.8848 13.4728C13.8081 13.4909 13.7291 13.4998 13.65 13.4994C9.56196 13.5008 5.47396 13.5008 1.38596 13.4994C1.26987 13.5013 1.15455 13.4816 1.04678 13.4414C0.93901 13.4013 0.840969 13.3416 0.758419 13.2657C0.675869 13.1899 0.610475 13.0995 0.566082 12.9999C0.521688 12.9003 0.499191 12.7934 0.499914 12.6856C0.497425 11.5878 0.497425 10.4896 0.499914 9.39084C0.507374 9.18868 0.595706 8.99635 0.747665 8.85141C0.899624 8.70648 1.1043 8.61933 1.32174 8.60699C1.53917 8.59464 1.75375 8.65799 1.9236 8.78466C2.09344 8.91133 2.20634 9.09223 2.24027 9.29204C2.24992 9.35908 2.25491 9.42663 2.2552 9.49426C2.25624 10.2529 2.25624 11.0115 2.2552 11.7701V11.8646" fill="#002B48"/>
												<path d="M8.42484 7.43698C8.63017 7.24439 8.8355 7.0518 9.04083 6.8592C9.49506 6.43656 9.9471 6.01189 10.4054 5.593C10.5143 5.48789 10.6517 5.41195 10.8032 5.37318C10.9546 5.3344 11.1146 5.33421 11.2661 5.37263C11.4177 5.41105 11.5553 5.48666 11.6645 5.59152C11.7738 5.69638 11.8506 5.82662 11.8869 5.96856C11.9271 6.10769 11.9254 6.25439 11.882 6.39269C11.8386 6.53098 11.7552 6.65557 11.6408 6.75289C10.5575 7.76015 9.47348 8.76664 8.38874 9.77236C8.31128 9.84429 8.23319 9.9168 8.15666 9.98902C8.07469 10.0685 7.97621 10.1318 7.86716 10.175C7.75811 10.2181 7.64076 10.2403 7.52221 10.2401C7.40367 10.24 7.28639 10.2175 7.17748 10.174C7.06856 10.1306 6.97028 10.067 6.88857 9.98729C5.72709 8.90877 4.56561 7.82977 3.40412 6.75029C3.29086 6.6504 3.20847 6.52417 3.16553 6.3847C3.12259 6.24524 3.12066 6.09765 3.15994 5.95726C3.19922 5.81687 3.27828 5.68881 3.3889 5.5864C3.49952 5.48398 3.63766 5.41095 3.78897 5.37489C3.93947 5.33437 4.09916 5.33363 4.25008 5.37278C4.401 5.41192 4.53717 5.48939 4.64328 5.59647C5.27379 6.17964 5.90317 6.76387 6.53141 7.34916C6.56252 7.37805 6.59364 7.41156 6.62319 7.44276L6.64808 7.43467C6.64808 7.39442 6.64808 7.35426 6.64808 7.3142C6.64808 5.74611 6.64808 4.17793 6.64808 2.60965C6.64808 2.16514 6.64808 1.72074 6.64808 1.27643C6.64574 1.07648 6.7228 0.882745 6.86452 0.732202C7.00624 0.581659 7.20271 0.484856 7.41641 0.460274C7.63011 0.435693 7.84608 0.485055 8.02308 0.598937C8.20008 0.712819 8.32571 0.883242 8.37599 1.07767C8.39475 1.15198 8.40384 1.22812 8.40306 1.30445C8.40451 3.31146 8.40451 5.31837 8.40306 7.32518V7.426L8.42421 7.43727" fill="#002B48"/>
											</g>
											</svg>
										<?php } ?>   
									</a> 
							</div>            
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>  			
					</div>
				</div>
			</div>
		</div>
	</section>	
	<?php the_content(); ?>
</article><!-- #post-${ID} -->
