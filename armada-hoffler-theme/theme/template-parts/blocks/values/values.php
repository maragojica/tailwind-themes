<?php
$content_block = get_field('content_block_values');
if ($content_block) {
    
    $heading = $content_block['heading'];
    $subheading = $content_block['subheading'];    
    $description = $content_block['description']; 
    $content_list = $content_block['content_list'];
    $buttons = $content_block['buttons'];   
    $media_type = $content_block['media_type'];   
    $add_media_shape = $content_block['add_media_shape']; 
     $media_caption = $content_block['media_caption']; 
    $image = $content_block['image'];   
    $videomp4 = $content_block['video_mp4'];  
    $poster = $content_block['poster'];
    
    
    $reverse_desktop = in_array('yes', $content_block['reverse_order_desktop']);
    $reverse_mobile = in_array('yes', $content_block['reverse_order_mobile']);
    $alignment = $content_block['vertical_alignment'];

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
       
 
    $container_classes = 'flex flex-col lg:flex-row ' . ($reverse_desktop ? 'lg:flex-row-reverse ' : '') . ($reverse_mobile ? 'flex-col-reverse ' : '') . ($alignment === 'middle' ? 'items-center' : ($alignment === 'bottom' ? 'items-end' : ($alignment === 'top' ? 'items-start' : 'items-stretch')));
    $heading_width = 'w-full lg:w-1/2 xl:w-[65%] flex flex-col'; 
    $content_width = 'w-full lg:w-1/2 xl:w-[35%] flex flex-col';      
    $btn_align = 'justify-start';
   
?>

<section class="back-foth-values-full-section bg-ah-silver-tint max-w-full <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>>   

<div class="relative">     
    <div class="w-full mx-auto <?php if($reverse_desktop){ echo " pr-contain not-rp";}else{ echo " pl-contain not-lp";} ?>">             
       <div class="<?php echo esc_attr($container_classes); ?> lg:gap-y-0 gap-y-[4em]">
          <div class="<?php echo esc_attr($heading_width); ?> lg:pb-[100px] custom-p-info px-[4rem] <?php if($reverse_desktop){ ?> xl:pl-[100px] lg:pl-[60px] lg:pr-0 <?php }else{ ?> xl:pl-[100px] lg:pr-[60px] lg:pl-0 <?php } ?> justify-center">
                <?php if($subheading): ?>
                    <div class="eyebrow text-ah-dark-blue mb-[10px]" data-aos="fade-up" >
                        <?php echo $subheading; ?>
                    </div>   
                <?php endif; ?>  
                <?php if ($heading) : ?>
                    <h2 class="text-ah-midnight mb-0" data-aos="fade-up" >
                        <?php echo $heading; ?>
                    </h2> 
                <?php endif; ?> 
                <?php if($description): ?>
                    <div class="text-ah-midnight text-large style-disc mt-5 lg:mt-8" data-aos="fade-up" >                 
                        <?php echo $description; ?>                   
                    </div>
                 <?php endif; ?> 
                  <?php if( $content_list ): ?> 
                <div class="flex flex-col gap-y-[30px] lg:gap-y-[40px] <?php if($subheading || $heading || $description): ?>mt-5 lg:mt-8 <?php endif;?>">
                <?php $i=1; foreach ($content_list as $column): 
                        $title = $column['title']; 
                        $text = $column['text']; ?>
                        <div class="w-full flex flex-col xl:flex-row items-start gap-y-2.5 xl:gap-x-[90px] <?php if($i!=1):?>pt-[30px] lg:pt-[40px] border-t-2 border-ah-silver<?php endif;?>" data-aos="fade-up" >                           
                           <?php if ($title) : ?>
                            <h2 class="text-ah-midnight mb-0 w-fit xl:min-w-[120px]" data-aos="fade-up" >
                                <?php echo $title; ?>
                            </h2> 
                        <?php endif; ?>     
                            <?php if($text): ?>
                                <div class="text-ah-midnight text-large custom-list mt-2 sm:mt-0" data-aos="fade-up" >                 
                                    <?php echo $text; ?>                   
                                </div>
                            <?php endif; ?>                              
                       </div>
                <?php $i++; endforeach; ?> 
                </div>     
            <?php endif; ?>
               
               <?php if ($buttons) : ?>
                <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-8 <?php echo $btn_align;?>" data-aos="fade-up">
                    <?php foreach ($buttons as $button) : ?>
                        <?php 
                        $button_link = $button['button'];
                        $button_style = $button['button_style'];
                         $is_external = $button['is_external'];
                        if ($button_link) :
                            $url = $button_link['url'];
                            $title = $button_link['title'];
                            $target = $button_link['target'] ? $button_link['target'] : '_self';  ?>
                            <div class="relative group">
                            <a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn w-fit <?php if($button_style): echo $button_style; endif;?>">
                                <?php echo esc_html($title); ?>
                                <?php if ($is_external): ?>
                                    <span class="external-link-icon pl-[10px]" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewBox="0 0 14 13" fill="none">
                                        <path d="M0 12.375V2.52772H7.24007V3.89124H1.45052V11.0123H9.64416V6.86738H11.0955V12.375H0ZM5.06166 6.94598L10.8929 1.98774H7.81566V0.625H13.5577L13.4999 0.711167V6.03783H12.0496V2.8152L6.03525 7.95648L5.06166 6.94598Z" fill="white"/>
                                        </svg>
                                    </span>
                                <?php endif; ?>
                            </a> 
                       </div>            
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>  
            </div>            
            <div class="<?php echo esc_attr($content_width); ?>" <?php if($reverse_desktop){ ?> data-aos="fade-left" <?php }else{ ?> data-aos="fade-right" <?php } ?>  >  
                <div class="lg:mb-[-44px]  box-media-internal <?php if($add_media_shape): if($reverse_desktop){ echo ' shape-media-bottom-r'; }else{ echo ' shape-media-bottom-l';} endif; ?> w-full lg:h-[calc(100%+44px)] md:h-[40em] h-[30em] relative flex items-stretch bg-cover bg-no-repeat bg-top" <?php if($media_type['value'] == "image"){ if($image): ?>style="background-image: url('<?php echo esc_url($image['url']); ?>');" <?php endif; } ?>>
                    <?php if($media_type['value'] == "video"){   ?>   
                             
                             <video class="absolute top-0 left-0 h-full w-full object-cover object-center z-[1]" autoplay loop muted preload playsinline style="pointer-events: none;" <?php if( $poster_video ): ?> poster="<?php echo esc_url($poster_video['url']); ?>" <?php endif; ?>>
                                <?php if($videomp4): ?>
                                <source src="<?php echo $videomp4; ?>" type="video/mp4">
                                <?php endif; ?>
                            </video> 
                        <?php } ?>    
                 </div>
                 <?php if($media_caption): ?>
                    <div class="text-small text-black lg:max-w-[70%] max-w-[85%] mt-4 mx-auto" data-aos="fade-up">
                        <?php echo $media_caption; ?>
                    </div>
                 <?php endif; ?>
            </div>           
        </div>  
    </div>
</div> 
</section>

<?php }
?>
