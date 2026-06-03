<?php
$content_block = get_field('content_block_hotspot');
if ($content_block) {

    
    $hotspot_shortcode = $content_block['hotspot_shortcode']; 
    $hotspot_image_mobile = $content_block['hotspot_image_mobile']; 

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
   
?>

<section class="hotspot-section max-w-full relative z-[2] <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>> 
    <div class="w-full mx-auto">     
        <?php if($hotspot_shortcode): ?>
        <div class="hotspot-content lg:block hidden" data-aos="fade-in" >                 
            <?php echo $hotspot_shortcode; ?>                   
        </div>
        <?php endif; ?>   
        <?php if($hotspot_image_mobile): ?>
        <div class="hotspot-content-mobile lg:hidden block" data-aos="fade-in" >
            <img src="<?php echo esc_url($hotspot_image_mobile['url']); ?>" alt="<?php echo esc_attr($hotspot_image_mobile['alt']); ?>" class="w-full h-auto object-cover object-top">
        </div>
        <?php endif; ?>
    </div>   
</section>
<?php }
?>
