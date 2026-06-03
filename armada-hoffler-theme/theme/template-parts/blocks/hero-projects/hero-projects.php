<?php
$content_block = get_field('content_block_inner_hero_projects');
if ($content_block) {

    $main_heading = $content_block['main_heading'];
    $description = $content_block['description']; 
    $heading = $content_block['heading'];
    $subheading = $content_block['subheading'];    
    $description_project = $content_block['description_project']; 
    $buttons = $content_block['buttons'];        
    $add_media_shape = $content_block['add_media_shape']; 
    $add_margin_top = $content_block['add_margin_top']; 
    $media_list = $content_block['media_list'];  
    
    
    $reverse_desktop = in_array('yes', $content_block['reverse_order_desktop']);
    $reverse_mobile = in_array('yes', $content_block['reverse_order_mobile']);

    // Block Settings
    $className = isset($block['className']) ? $block['className'] : '';
    $anchor = isset($block['anchor']) ? $block['anchor'] : '';
    $anchor_attr = $anchor ? 'id="' . esc_attr($anchor) . '"' : '';

    //Spacing Settings
    $spacing = $content_block['spacing'];
    $spacing_top_desktop = $content_block['spacing_top_desktop'];
    $spacing_bottom_desktop = $content_block['spacing_bottom_desktop'];
    $spacing_top_mobile = $content_block['spacing_top_mobile'];
    $spacing_bottom_mobile = $content_block['spacing_bottom_mobile'];

    $spacing_class = '';
    switch ($spacing) {
        case 'small':
            $spacing_class = 'padding-small';
            break;
        case 'medium':
            $spacing_class = 'padding-medium';
            break;
        case 'large':
            $spacing_class = 'padding-large';
            break;
    }

    $spacing_responsive_class = '';
    if(!$spacing_top_desktop): $spacing_responsive_class .= ' lg:pt-0'; endif;
    if(!$spacing_bottom_desktop): $spacing_responsive_class .= ' lg:pb-0'; endif;
    if(!$spacing_top_mobile): $spacing_responsive_class .= ' pt-0-important'; endif;
    if(!$spacing_bottom_mobile): $spacing_responsive_class .= ' pb-0-important'; endif;    
       
 
    $container_classes = 'flex flex-col lg:flex-row flex-wrap lg:flex-nowrap items-stretch ' . ($reverse_desktop ? 'lg:flex-row-reverse ' : '') . ($reverse_mobile ? 'flex-col-reverse ' : '');
    $heading_width = 'w-full lg:w-1/2 xl:w-[55%] flex flex-col'; 
    $content_width = 'w-full lg:w-1/2 xl:w-[45%] flex items-stretch';      
    $btn_align = 'justify-start';
   
?>

<section class="hero-projects-internal-section max-w-full relative bg-ah-light-blue-tint <?php if($add_margin_top): ?> mt-[25px] lg:mt-[56px] <?php endif;?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>> 
    <div class="w-full mx-auto">     
       <div class="<?php echo esc_attr($container_classes); ?> gap-y-0">
          <div class="<?php echo esc_attr($heading_width); ?> ">
              <div class="h-full w-full">
                 <div class="bg-white pb-[4em] lg:pb-[50px] <?php if($reverse_desktop){ echo " pr-contain not-rp";}else{ echo " pl-contain not-lp";} ?>">
                <div class="custom-p-info px-[4rem] <?php if($reverse_desktop){ ?> lg:pl-[60px] lg:pr-0 <?php }else{ ?> lg:pr-[60px] lg:pl-0 <?php } ?>">
                    <?php if($subheading): ?>
                    <div class="eyebrow text-ah-dark-blue mb-[10px]"  >
                        <?php echo $subheading; ?>
                    </div>   
                <?php endif; ?> 
                <?php if($main_heading): ?>
                    <h1 class="text-ah-midnight mb-0"  >
                        <?php echo $main_heading; ?>
                    </h1>
                <?php endif; ?>
                </div>
               </div>
                <div class="bg-ah-light-blue-tint pt-[4em] pb-[4em] lg:pt-[70px] lg:pb-0 <?php if($reverse_desktop){ echo " pr-contain not-rp";}else{ echo " pl-contain not-lp";} ?>">
                    <div class="custom-p-info px-[4rem] <?php if($reverse_desktop){ ?> lg:pl-[60px] lg:pr-0 <?php }else{ ?> lg:pr-[60px] lg:pl-0 <?php } ?>">
                      <?php if($description): ?>
                        <div class="text-large text-ah-midnight style-disc <?php if ($heading) : ?>mb-6 lg:mb-12<?php endif; ?> " data-aos="fade-up" >                 
                            <?php echo $description; ?>                   
                        </div>
                    <?php endif; ?>     
                    <?php if ($heading) : ?>
                    <h2 class="text-ah-midnight mb-0" data-aos="fade-up" >
                        <?php echo $heading; ?>
                    </h2> 
                <?php endif; ?>    
                 <?php if($description_project): ?>
                        <div class="text-black style-disc <?php if ($heading) : ?>mt-5 lg:mt-8<?php endif; ?> " data-aos="fade-up" >                 
                            <?php echo $description_project; ?>                   
                        </div>
                    <?php endif; ?>         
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
            <div class="<?php echo esc_attr($content_width); ?>"  >  
                <div class="box-media-internal w-full lg:h-full" data-aos="fade-in">
                    <?php if($media_list): ?>
                        <div class="w-full h-full flex gap-y-[25px] lg:gap-y-[30px] flex-col justify-between">
                             <?php foreach ($media_list as $column):   
                             $media_type = $column['media_type']; 
                             $image = $column['image'];        
                            $video_type = $column['video_type'];  
                            $videomp4 = $column['video_mp4'];   
                            $video_webm = $column['video_webm'];
                            $youtube_id = $column['youtube_id'];
                            $vimeo_id = $column['vimeo_id'];
                            $poster = $column['poster'];   ?>
                             <div class="w-full lg:[height:calc(50%-30px)] <?php if($add_media_shape): if($reverse_desktop){ echo ' shape-media-bottom-r'; }else{ echo ' shape-media-bottom-l';} endif; ?> md:h-[40em] h-[30em] relative flex items-stretch bg-cover bg-no-repeat bg-top" <?php if($media_type['value'] == "image"){ if($image): ?>style="background-image: url('<?php echo esc_url($image['url']); ?>');" <?php endif; } ?>>
                                <?php if($media_type['value'] == "video"){   ?>   
                             
                             <?php if($video_type['value'] == "file"){  ?>   

                                <video class="player" playsinline controls <?php if( !empty($poster) ): ?> data-poster="<?php echo esc_url($poster); ?>" <?php endif; ?>>  
                                    <?php if($videomp4): ?>
                                        <source src="<?php echo $videomp4; ?>" type="video/mp4">
                                    <?php endif; ?>  
                                    <?php if($video_webm): ?>
                                        <source src="<?php echo $video_webm; ?>" type="video/webm">
                                    <?php endif; ?>                              
                                    Your browser does not support the video tag.
                                </video>  

                                <?php }elseif($video_type['value'] == "youtube"){   ?>   
                                    <div class="player" data-plyr-provider="youtube" data-plyr-embed-id="<?php echo $youtube_id;?>" <?php if( !empty($poster) ): ?> data-poster="<?php echo esc_url($poster); ?>" <?php endif; ?>></div>

                                    <?php }elseif($video_type['value'] == "vimeo"){   ?>   
                                        <div class="player" data-plyr-provider="vimeo" data-plyr-embed-id="<?php echo $vimeo_id;?>" <?php if( !empty($poster) ): ?> data-poster="<?php echo esc_url($poster); ?>" <?php endif; ?>></div>
                                <?php } ?>  
                        <?php } ?>  
                            </div>
                            <?php endforeach; ?> 
                           
                        </div>
                    <?php endif; ?>                      
                 </div>
            </div>           
        </div>  
    </div>
   
</section>

<?php }
?>
