<?php
$content_block = get_field('content_block_focus_areas');
if ($content_block) {
    
    $heading = $content_block['heading'];
    $subheading = $content_block['subheading'];    
    $description = $content_block['description']; 
    $add_top_corner_shape = $content_block['add_top_corner_shape'];
    $areas_list = $content_block['areas_list'];
    $text_align = $content_block['text_align'];
    $bg_content = $content_block['bg_content'];
    $title_color = $content_block['title_color'];
    $text_color = $content_block['text_color'];
    $heading_color = $content_block['heading_color'];    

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
       
    if($text_align === 'left'){
        $text_align_class = 'text-left';
    } elseif($text_align === 'center'){
        $text_align_class = 'text-center';
    } 
      if($title_color === 'midnight'){
        $title_class = 'text-ah-midnight';
    } elseif($title_class === 'dark'){
        $text_class = 'text-black';
    } 
    if($text_color === 'midnight'){
        $text_class = 'text-ah-midnight';
    } elseif($text_color === 'dark'){
        $text_class = 'text-black';
    } 
     if($heading_color === 'midnight'){
        $headline_class = 'text-ah-midnight';
    } elseif($heading_color === 'dark'){
        $headline_class = 'text-black';
    } 
    $container_classes = 'flex flex-col lg:flex-row ';
    $heading_width = 'w-full xl:w-[70%] flex flex-col '; 
?>

<section class="focus-areas-section relative max-w-full <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>>   
   <?php if($add_top_corner_shape){ ?>
        <div class="absolute right-0 top-0 z-1 shape-top-corner-large" data-aos="fade-in"></div>
    <?php } ?>    
    <div class="container mx-auto">             
       <div class="<?php echo esc_attr($container_classes); ?> <?php if($text_align === 'left'){?> justify-start <?php } else { ?> justify-center <?php } ?>">
          <div class="<?php echo esc_attr($heading_width); echo $text_align_class; ?> custom-p-info px-[2.5rem] md:px-0 flex flex-col" data-aos="fade-up" >
                <?php if($subheading): ?>
                    <div class="eyebrow text-ah-dark-blue mb-[10px]" data-aos="fade-up" >
                        <?php echo $subheading; ?>
                    </div>   
                <?php endif; ?>  
                <?php if ($heading) : ?>
                    <h2 class="<?php echo $headline_class;?> mb-0" data-aos="fade-up" >
                        <?php echo $heading; ?>
                    </h2> 
                <?php endif; ?> 
                <?php if($description): ?>
                    <div class="text-ah-midnight text-large style-disc mt-5 lg:mt-8" data-aos="fade-up" >                 
                        <?php echo $description; ?>                   
                    </div>
                 <?php endif; ?> 
            </div>          
        </div>  
         <?php if( $areas_list ): ?> 
                <div class="w-full">
                <?php foreach ($areas_list as $column): 
                        $title = $column['title']; 
                        $text = $column['text'];
                        $image = $column['image']; ?>
                        <div class="w-full flex flex-col-reverse lg:flex-row items-stretch mt-[40px]" data-aos="fade-up" >                           
                            <?php  if(!empty($image)): ?>
                                <div class="w-full lg:w-[29%]" data-aos="fade-up">
                                    <div class="w-full lg:h-full md:h-[30em] h-[20em] bg-cover bg-no-repeat bg-top" <?php if(!empty($image)): ?> style="background-image: url('<?php echo esc_url($image['url']); ?>');" <?php endif; ?>>
                                    
                                     </div>
                                </div>
                            <?php endif;  ?>
                          
                            <?php if($title || $text): ?>
                                <div class="w-full h-full lg:w-[70%] p-[2.5rem] lg:pl-[77px] lg:py-[67px] lg:pr-[63px] flex flex-col justify-center" data-aos="fade-up" <?php if($bg_content): ?> style="background-color: <?php echo esc_attr($bg_content); ?>;" <?php endif; ?>>    
                                  <?php if ($title) : ?>
                                    <h3 class="<?php echo $title_class; ?> mb-0" data-aos="fade-up" >
                                        <?php echo $title; ?>
                                    </h3> 
                                <?php endif; ?>
                                <?php if($text): ?>
                                    <div class="<?php echo $text_class;?> style-disc mt-5" data-aos="fade-up" >                 
                                        <?php echo $text; ?>                   
                                    </div>
                                <?php endif; ?>               
                                </div>
                            <?php endif; ?>                              
                       </div>
                <?php endforeach; ?> 
                </div>     
            <?php endif; ?>
    </div>
</section>

<?php }
?>
