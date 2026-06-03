<?php
$content_block = get_field('content_block_featured_property');
if ($content_block) {
    
    $heading = $content_block['heading'];
    $subheading = $content_block['subheading'];    
    $featured_property = $content_block['featured_property']; 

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
   
    $container_classes = 'flex flex-col lg:flex-row ';
    $heading_width = 'w-full flex flex-col '; 
?>

<section class="featured-property-section relative max-w-full <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>>   
    <div class="container mx-auto">  
         <?php if( $featured_property ): ?> 
                <div class="w-full">
                <?php 
                        $title = $featured_property->post_title; 
                        $image_id = get_post_thumbnail_id($featured_property->ID);
                        $image = $image_id ? wp_get_attachment_url($image_id) : null;
                        $permalink = get_permalink($featured_property->ID);?>
                        <div class="w-full flex flex-col-reverse lg:flex-row items-stretch post-featured group" data-aos="fade-in" >                           
                            <?php  if(!empty($image)): ?>
                                <div class="w-full lg:w-[60%]" data-aos="fade-in">
                                    <div class="w-full lg:h-full md:h-[30em] h-[20em] bg-cover bg-no-repeat bg-center lg:min-h-[373px]" <?php if(!empty($image)): ?> style="background-image: url('<?php echo esc_url($image); ?>');" <?php endif; ?>>
                                        <a href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>" title="<?php echo esc_attr($title); ?>" tabindex="0" class="w-full h-full block"></a>
                                     </div>
                                </div>
                            <?php endif;  ?>
                          
                            <?php if($title || $text): ?>
                                <div class="w-full h-full lg:min-h-[373px] lg:w-[40%] p-[2.5rem] lg:py-[67px] lg:px-[58px] flex flex-col justify-center bg-ah-light-blue-tint" data-aos="fade-in" >    
                                   <?php if($subheading): ?>
                                    <div class="eyebrow subtitle text-ah-dark-blue mb-[5px]" data-aos="fade-up" >
                                        <?php echo $subheading; ?>
                                    </div>   
                                <?php endif; ?>
                                    <?php if ($title) : ?>
                                    <h3 class="text-ah-midnight  group-hover:text-ah-dark-blue mb-0" data-aos="fade-up" >
                                        <a href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>" title="<?php echo esc_attr($title); ?>" tabindex="0"><?php echo $title; ?></a>
                                    </h3> 
                                <?php endif; ?>    
                                <div class="flex flex-wrap gap-3 lg:gap-8 mt-6 lg:mt-8 justify-start" data-aos="fade-up">
                                     <div class="relative group">
                                            <a rel="noopener noreferrer" href="<?php the_permalink($featured_property->ID); ?>" tabindex="0" aria-label="VIEW PROPERTY" title="VIEW PROPERTY" class="btn w-fit btn_outline_light">
                                                VIEW PROPERTY                                                                  
                                            </a> 
                                    </div>            
                                 </div>                                        
                                </div>
                            <?php endif; ?>                              
                       </div>
                </div>     
            <?php endif; ?>
    </div>
</section>

<?php }
?>
