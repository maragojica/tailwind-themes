<?php
$content_block = get_field('content_block_gallery_grid');
if ($content_block) {
    
    $heading = $content_block['heading'];      
    $subheading = $content_block['subheading']; 
    $description = $content_block['description']; 
    $buttons = $content_block['buttons'];   
    $bg_color_section = $content_block['bg_color_section'];
    $gallery_grid_list = $content_block['gallery_grid_list'];       
    $add_top_separator = $content_block['add_top_separator'];       
    $add_bottom_separator = $content_block['add_bottom_separator'];  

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

    //Container Settings

    $container_classes = 'flex flex-col h-full w-full text-center ';
    $btn_align = 'justify-center';

    //Info Container Settings

     $info_ontainer_classes = 'w-full grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-[20px]';
?>

<section class="gallery-grid-section <?php if($bg_color_section === "light-blue-tint"): ?> bg-ah-light-blue-tint<?php endif;?> max-w-full h-auto relative  <?php echo esc_attr($className); ?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>" <?php echo $anchor_attr; ?> >
    <?php if($add_top_separator): ?>
        <div class="top-separator w-full lg:mb-[80px] mb-[30px]">
            <div class="container mx-auto"><div class="w-full h-[2px] bg-ah-silver"></div></div>
        </div>
    <?php endif; ?>
    <div class="overlay bg-cover bg-center bg-no-repeat h-full w-full justify-center " >
         <div class="container mx-auto"> 
             <div class="<?php echo esc_attr($container_classes); ?>">
               <div class="w-full mx-auto text-center">
                    <?php if($subheading): ?>
                    <div class="eyebrow text-ah-dark-blue mb-[20px]" data-aos="fade-up" >
                        <?php echo $subheading; ?>
                    </div>   
                <?php endif; ?>  
                <?php if ($heading) : ?>
                    <h2 class="text-ah-midnight mb-0" data-aos="fade-up" >
                        <?php echo $heading; ?>
                    </h2> 
                <?php endif; ?> 
                <?php if($description): ?>
                    <div class="text-ah-midnight style-disc text-large mx-auto lg:max-w-[60%] mt-5" data-aos="fade-up" >                 
                        <?php echo $description; ?>                   
                    </div>
                 <?php endif; ?>  
               </div> 
             </div>            
         </div>
                 
          <?php if( $gallery_grid_list ): ?> 
            <div class="container mx-auto hidden lg:block">               
                <div class="<?php echo esc_attr($info_ontainer_classes); ?> lg:mt-[30px]">
                 <?php foreach ($gallery_grid_list as $image):  ?>
                    <div class="item relative group item h-[20em] xl:h-[249px] 2xl:h-[20em] overflow-hidden">
                        <a class="w-full h-full relative overflow-hidden" tab-index="0" href="<?php echo esc_url($image['url']); ?>" data-fancybox="gallery" aria-label="<?php echo esc_attr($image['alt']); ?>" title="<?php echo esc_attr($image['alt']); ?>">
                        <img class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-300" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />               
                     </a>
                </div>
                <?php endforeach; ?> 
               </div>  
            </div>
        <?php endif; ?>    
        <div class="block lg:hidden mt-[30px] pb-[21px]">
            <div class="slider-gallery slider-fluid-full owl-carousel owl-theme relative overflow-hidden">
            <?php foreach ($gallery_grid_list as $image): ?>
                <div class="item relative group gallery-slide item h-[20em] lg:h-[254px] overflow-hidden">
                    <a class="w-full h-full relative overflow-hidden" tab-index="0" href="<?php echo esc_url($image['url']); ?>" data-fancybox="gallery" aria-label="<?php echo esc_attr($image['alt']); ?>" title="<?php echo esc_attr($image['alt']); ?>">
                    <img class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-300" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />               
                    </a>
            </div>    
            <?php endforeach; ?>   
            </div>
        </div> 
         <?php if ($buttons) : ?>
                <div class="flex flex-wrap gap-3 md:gap-8 mt-8 lg:mt-10 lg:px-[80px] <?php echo $btn_align;?>" data-aos="fade-up">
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
   <?php if($add_bottom_separator): ?>
        <div class="top-separator w-full lg:mt-[80px] mt-[30px]">
            <div class="container mx-auto"><div class="w-full h-[2px] bg-ah-silver"></div></div>
        </div>
    <?php endif; ?> 
</section>  
<?php }
?>

