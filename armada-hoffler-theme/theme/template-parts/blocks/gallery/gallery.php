<?php
$content_block = get_field('content_gallery');
if ($content_block) {
    
    $mansory = $content_block['gallery']; 
 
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

<section class="gallery-section bg-ah-light-blue-tint max-w-full <?php echo esc_attr($className); ?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>"  <?php echo $anchor_attr; ?> data-aos="fade-in">  
    <div class="full overflow-hidden lg:pt-0 pt-[21px] pb-[21px]">
    <?php if ($mansory): ?>            
       <div class="block">
       <div class="slider-gallery slider-fluid-full owl-carousel owl-theme relative overflow-hidden">
       <?php foreach ($mansory as $image): ?>
        <div class="item relative group gallery-slide item h-[20em] lg:h-[254px] overflow-hidden">
            <a class="w-full h-full relative overflow-hidden" tab-index="0" href="<?php echo esc_url($image['url']); ?>" data-fancybox="gallery" aria-label="<?php echo esc_attr($image['alt']); ?>" title="<?php echo esc_attr($image['alt']); ?>">
               <img class="h-full w-full object-cover object-top group-hover:scale-110 transition-transform duration-300" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />               
            </a>
       </div>    
       <?php endforeach; ?>   
       </div>
       </div>
    <?php endif; ?>               
    </div>
</section>

<?php }
?>

