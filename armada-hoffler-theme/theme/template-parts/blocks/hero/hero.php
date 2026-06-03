<?php
$hero = get_field('main_hero_slider');
if ($hero) {
    
    $heading = $hero['heading'];     
    $buttons = $hero['buttons'];  
    $corner_shape = $hero['corner_shape']; 
    $section_shape = $hero['section_shape']; 
    $properties_source = $hero['properties_source']; 
    $featured_properties = $hero['featured_properties']; 
    $most_recent_number = $hero['most_recent_number'];

    // Block Settings
    $className = isset($block['className']) ? $block['className'] : '';
    $anchor = isset($block['anchor']) ? $block['anchor'] : '';
    $anchor_attr = $anchor ? 'id="' . esc_attr($anchor) . '"' : '';


    //Spacing Settings
    $spacing = $hero['spacing'];
    $spacing_top_desktop = $hero['spacing_top_desktop'];
    $spacing_bottom_desktop = $hero['spacing_bottom_desktop'];
    $spacing_top_mobile = $hero['spacing_top_mobile'];
    $spacing_bottom_mobile = $hero['spacing_bottom_mobile'];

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
<section class="hero-slider-section max-w-full relative overflow-x-hidden <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>" <?php echo esc_attr($className); ?> <?php echo $anchor_attr; ?> >
   <?php if ($corner_shape): ?>
            <img fetchpriority="high"  loading="eager" src="<?php echo esc_url($corner_shape['url']); ?>" alt="<?php echo esc_attr($corner_shape['alt']); ?>" class="absolute top-0 z-[2] right-0 object-contain max-w-fit h-fit lg:h-[538px] lg:block hidden" />
     <?php endif; ?>
<section class="top-hero-headline pb-[27px] lg:pb-[70px] relative">   
     <?php if ($corner_shape): ?>
            <img fetchpriority="high"  loading="eager" src="<?php echo esc_url($corner_shape['url']); ?>" alt="<?php echo esc_attr($corner_shape['alt']); ?>" class="absolute top-0 z-0 right-[-22px] object-contain max-w-fit h-full lg:hidden block" />
     <?php endif; ?>
     <div class="w-full relative z-[2]">
    <div class="container mx-auto">
        <?php if($heading): ?>
            <h1 class="text-ah-midnight pt-[120px] lg:pt-[169px] mb-0 no-hide-br lg:px-0 px-[30px] custom-p"><?php echo $heading; ?></h1>    
        <?php endif; ?>       
    </div>
  </div>
  </section>
  <section class="slide-hero-content" >  
      <div class="bg-ah-midnight w-full h-full relative">
         <div class="bg-white w-full h-[187px] absolute top-0 left-0 lg:block hidden z-[1]"></div> 
            <div class="pb-[50px] bg-cover bg-no-repeat bg-center" <?php if($section_shape): ?>style="background-image: url('<?php echo esc_url($section_shape['url']); ?>');" <?php endif; ?>>
                <div class="w-ful lg:container mx-auto lg:px-[1.5rem] px-0">
            <?php
            // Determine properties to display
            $properties = [];

            if ($properties_source === 'most-recent') {
                // Query most recent properties
                $args = [
                    'post_type'      => 'properties',
                    'posts_per_page' => intval($most_recent_number),
                    'post_status'    => 'publish',
                ];
                $query = new WP_Query($args);
                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        $properties[] = get_post();
                    }
                    wp_reset_postdata();
                }
            } elseif ($properties_source === 'select-featured' && !empty($featured_properties)) {
                // Use selected featured properties (ACF Post Object)
                foreach ($featured_properties as $property_post) {
                    if ($property_post instanceof WP_Post) {
                        $properties[] = $property_post;
                    } elseif (is_numeric($property_post)) {
                        $properties[] = get_post($property_post);
                    }
                }
            }

            if (!empty($properties)): ?>
                <div class="owl-carousel  owl-theme hero-properties-slider relative z-[3] lg:h-[542px] 2xl:h-[650px]">
                    <?php foreach ($properties as $property): 
                        $property_id = $property->ID;
                        $title = get_the_title($property_id);
                        $permalink = get_permalink($property_id);
                        $image_url = get_the_post_thumbnail_url($property_id, 'full');                       
                        $subheading = '';
                        $state_terms = get_the_terms($property_id, 'property-state');
                        $city = get_field('city', $property_id);
                        if ($state_terms && !is_wp_error($state_terms)) {
                            // Exclude "All States" but include all other selected states
                            $filtered_states = array_filter($state_terms, function($term) {
                                return strtolower($term->name) !== 'all states';
                            });

                            if (!empty($filtered_states)) {
                                $state_labels = array_map(function($term) {
                                    // Use description if available, otherwise use name
                                    $desc = trim($term->description);
                                    return $desc ? $desc : $term->name;
                                }, $filtered_states);

                                if ($city) {
                                    $subheading = $city . ', ' . implode(', ', $state_labels);
                                } else {
                                    $subheading = implode(', ', $state_labels);
                                }
                            }
                        }
                    ?>
                        <div class="item hero-property-slide">
                            <div class="relative h-[177px] sm:h-[20em] md:h-[30em] lg:h-[542px] 2xl:h-[650px] bg-hero-property-slide" style="background-image: url('<?php echo esc_url($image_url); ?>'); background-size:cover; background-position:center;">
                                <div class="absolute inset-0 w-full h-full bg-custom-gradient mix-blend-multiply pointer-events-none z-0"></div>
                                <div class="relative w-full h-full lg:flex hidden justify-between items-end py-[38px] px-[58px] z-10">
                                    <div>
                                    <h4 class="text-white mb-1" ><?php echo esc_html($title); ?></h4>
                                    <?php if ($subheading): ?>
                                        <div class="text-large text-white" ><?php echo esc_html($subheading); ?></div>
                                    <?php endif; ?>
                                    </div>
                                    <a  href="<?php echo esc_url($permalink); ?>" tabindex="0" class="btn btn_outline_dark flex items-center justify-center gap-x-[12px]" aria-label="View Property" title="View Property">View Property</a>                          
                                </div>
                            </div>     
                            <div class="relative w-full h-full lg:hidden block text-center pt-[40px] px-[2em]">
                                <div class="mb-[20px]">
                                <h4 class="text-white mb-1"><?php echo esc_html($title); ?></h4>
                                 <?php if ($subheading): ?>
                                        <div class="text-large text-white" ><?php echo esc_html($subheading); ?></div>
                                    <?php endif; ?>
                                 </div>    
                                <a href="<?php echo esc_url($permalink); ?>" tabindex="0" class="btn btn_outline_dark w-fit mx-auto flex items-center justify-center gap-x-[12px]" aria-label="View Property" title="View Property">View Property</a>                          
                            </div>                   
                        </div>
                    <?php endforeach; ?>
                </div>          
            <?php endif; ?>
            <?php if ($buttons) : ?>
                <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-11 btn-portfolio" >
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
                            <a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn md:min-w-[361px] <?php if($button_style): echo $button_style; endif;?>">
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
        </div> 
      </div>
             
    </section>
</section> 
<?php }
?>
