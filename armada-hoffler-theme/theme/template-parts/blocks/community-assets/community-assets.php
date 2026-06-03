<?php
$content_block = get_field('content_block_assets');
if ($content_block) {
    
    $heading = $content_block['heading'];      
    $subheading = $content_block['subheading']; 
    $description = $content_block['description'];   
    $bg_color_section = $content_block['bg_color_section'];
    $assets_list = $content_block['assets_list'];       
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

     $info_ontainer_classes = 'post-content relative z-[2] flex flex-col flex-wrap md:flex-row gap-y-[32px] md:-mx-4';
?>

<section class="community-assets-section <?php if($bg_color_section === "light-blue-tint"): ?> bg-ah-light-blue-tint<?php endif;?> max-w-full h-auto relative  <?php echo esc_attr($className); ?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>" <?php echo $anchor_attr; ?> >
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
                    <?php if (!empty($assets_list) && is_array($assets_list)) : $count_allpost = count($assets_list); ?>
                        <div id="community-assets" class="<?php echo esc_attr($info_ontainer_classes); ?> mt-10" data-aos="fade-up">
                            <?php foreach ($assets_list as $post_obj) : 
                                if (is_array($post_obj) && isset($post_obj['asset_post'])) {
                                    $post_id = $post_obj['asset_post'];
                                } else {
                                    $post_id = $post_obj;
                                }
                                $post = get_post($post_id);
                                if (!$post) continue;
                                setup_postdata($post);
                            ?>
                            <div class="post-item assets-card w-full md:w-1/2 lg:w-1/3 md:px-5 mb-4 shape-post">
                                <div class="w-full h-full flex flex-col group relative">
                                    <div class="overflow-hidden post-image flex w-full relative z-[1] h-[15em] sm:h-[20em] md:h-[232px] 2xl:h-[257px]">
                                       <?php  $assets = '';
                                        $assets_terms = get_the_terms($post, 'property-asset-class');
                                        if ($assets_terms && !is_wp_error($assets_terms)) {
                                            $assets = array_map(function($term) {
                                                return strtolower($term->name);
                                            }, $assets_terms);
                                            $assets = implode(', ', $assets);
                                        } ?>                                       
                                        <a href="<?php echo get_permalink($post); ?>" aria-label="<?php echo esc_attr(get_the_title($post)); ?>" title="<?php echo esc_attr(get_the_title($post)); ?>" tabindex="0" class="w-full block h-[15em] sm:h-[20em] md:h-[232px] 2xl:h-[257px]">
                                            <?php echo get_the_post_thumbnail($post, 'full'); ?>
                                        </a>
                                    </div>
                                    <div class="post-content bg-ah-light-blue-tint flex-grow p-[24px] md:p-[40px] flex flex-col">
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <?php
                                                $terms = get_the_terms($post, 'property-state');
                                                if ($terms && !is_wp_error($terms)) :
                                                    // Exclude terms with slug 'all'
                                                    $filtered_terms = array_filter($terms, function($term) {
                                                        return $term->slug !== 'all';
                                                    });
                                                    $states = wp_list_pluck($filtered_terms, 'name');
                                                    $states_list = implode(', ', $states);
                                                ?>
                                                    <div class="eyebrow subtitle text-ah-dark-blue mb-[5px]" data-aos="fade-in">
                                                        <?php echo esc_html($states_list); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <h4 class="post-title text-ah-midnight group-hover:text-ah-dark-blue mb-0" data-aos="fade-in">
                                                    <a href="<?php echo get_permalink($post); ?>" aria-label="<?php echo esc_attr(get_the_title($post)); ?>" title="<?php echo esc_attr(get_the_title($post)); ?>" tabindex="0">
                                                        <?php echo get_the_title($post); ?>
                                                    </a>
                                                </h4>
                                                 <?php if($assets): ?>
                                                    <div class="assets text-ah-midnight pt-1 w-full">
                                                        <?php echo esc_html($assets); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <a href="<?php echo get_permalink($post); ?>" class="svg-link transition-colors duration-200" aria-label="<?php echo esc_attr(get_the_title($post)); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none" class="inline-block align-middle svg-arrow transition-colors duration-200">
                                                    <rect x="1" y="1" width="43" height="43" stroke="#78BDDD" stroke-width="2"/>
                                                    <path d="M24.5858 22.9999L19.2929 28.5448C19.1052 28.7425 19 29.0085 19 29.2856C19 29.5627 19.1052 29.8287 19.2929 30.0264C19.3852 30.1236 19.4952 30.2008 19.6166 30.2534C19.738 30.3061 19.8683 30.3333 20 30.3333C20.1316 30.3333 20.2619 30.3061 20.3833 30.2534C20.5047 30.2008 20.6148 30.1236 20.707 30.0264L26.7071 23.7407C26.8948 23.543 27 23.277 27 22.9999C27 22.7228 26.8948 22.4568 26.7071 22.2591L20.7073 15.9734C20.6151 15.8763 20.505 15.7991 20.3836 15.7464C20.2623 15.6937 20.1319 15.6666 20.0003 15.6666C19.8686 15.6666 19.7383 15.6937 19.6169 15.7464C19.4955 15.7991 19.3855 15.8763 19.2932 15.9734C19.1055 16.1711 19.0003 16.4371 19.0003 16.7142C19.0003 16.9913 19.1055 17.2573 19.2932 17.455L24.5858 22.9999Z" fill="#002B48"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>                                    
                                </div>
                             </div>
                            <?php endforeach; wp_reset_postdata(); ?>
                        </div>
                         <?php if( $count_allpost > 6): ?>
                        <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-6 lg:mt-8" data-aos="fade-up">
                           <div class="relative group">
                            <a href="" tabindex="0" target="_self" aria-label=" View More Assets" title=" View More Assets" class="load-more-assets btn w-fit btn_outline_light">
                                View More Assets                                                  
                             </a> 
                           </div> 
                           </div>
                     <?php endif; ?> 
                    <?php endif; ?>
         </div>      
   </div>  
   <?php if($add_bottom_separator): ?>
        <div class="top-separator w-full lg:mt-[80px] mt-[30px]">
            <div class="container mx-auto"><div class="w-full h-[2px] bg-ah-silver"></div></div>
        </div>
    <?php endif; ?> 
</section>  
<?php }
?>

