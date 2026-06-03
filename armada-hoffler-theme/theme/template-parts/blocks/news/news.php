<?php
$content_block = get_field('content_block_news');
if ($content_block) {

    $main_heading = $content_block['main_heading'];
    $subheading = $content_block['subheading'];    
    $description = $content_block['description']; 
    $add_margin_top = $content_block['add_margin_top'];
    $text_align = $content_block['text_align']; 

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
       
 
    $container_classes = 'flex flex-col ';
    $heading_width = 'w-full mb-[20px]';    
    $btn_align = 'justify-center';

    if($text_align === 'left') {
        $class_text = ' text-left';
        $btn_align = 'justify-start';
    } elseif ($text_align === 'center') {
        $class_text = ' text-center';
         $btn_align = 'justify-center';
    } 
   
?>

<section class="blog-section max-w-full relative <?php if($add_margin_top): ?> mt-[25px] lg:mt-[56px] <?php endif;?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>> 
    <div class="container mx-auto">     
       <div class="<?php echo esc_attr($container_classes); ?>">
          <div class="<?php echo esc_attr($heading_width); echo $class_text; ?>">
                    <?php if($subheading): ?>
                    <div class="eyebrow text-ah-dark-blue mb-[10px]" data-aos="fade-up" >
                        <?php echo $subheading; ?>
                    </div>   
                <?php endif; ?> 
                    <?php if($main_heading): ?>
                    <h1 class="text-ah-midnight mb-0" data-aos="fade-up" >
                        <?php echo $main_heading; ?>
                    </h1>
                <?php endif; ?>
                 <?php if($description): ?>
                    <div class="text-large text-ah-midnight style-disc mt-5 lg:mt-8 mx-auto lg:max-w-[70%]" data-aos="fade-up" >                 
                        <?php echo $description; ?>                   
                    </div>
                 <?php endif; ?>               
               
            </div>
          </div>   
        <?php        
        $query = array(
            'post_type' => 'recent-news',     // All News
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'desc',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'company-news',
                    'field'    => 'slug',
                    'terms'    => array('featured-news'),
                    'operator' => 'NOT IN',
                ),
            ),
        ); 
        $allpost = new WP_Query($query); 
        $count_allpost = $allpost->post_count;         
        ?>
         
        <?php if ( $allpost->have_posts() ) {  ?>
             <div class="w-full">
                <div id="posts-container" class="post-content relative z-[2] flex flex-col flex-wrap md:flex-row gap-y-[32px] md:-mx-4" data-aos="fade-up"> 
                        <?php while($allpost->have_posts()) : $allpost->the_post();  ?>            
                            <div class="post-item news-card w-full md:w-1/2 lg:w-1/3 md:px-5 mb-4 shape-post">
                                    <div class="w-full h-full flex flex-col group relative">                                 
                                            <div class="overflow-hidden post-image flex w-full relative z-[1] h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]">
                                                <a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0" class="w-full block h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]"><?php the_post_thumbnail('full'); ?> </a>
                                            </div>                                                   
                                        <div class="post-content bg-ah-light-blue-tint flex-grow p-[40px] flex flex-col">                               
                                            <h4 class="post-title text-ah-midnight group-hover:text-ah-dark-blue"><a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0"><?php the_title(); ?></a></h4>
                                        </div>  
                                    </div>   
                                </div>
                            <?php endwhile; ?>      
                        </div>        
                    <?php if( $count_allpost > 9): ?>
                        <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-6 lg:mt-8" data-aos="fade-up">
                           <div class="relative group">
                            <a href="" tabindex="0" target="_self" aria-label="Load More Articles" title="Load More Articles" class="load-more-news btn w-fit btn_outline_light">
                                Load More Articles                                                          
                             </a> 
                           </div> 
                           </div>
                     <?php endif; ?>   
                    </div>  
            <?php  wp_reset_postdata(); } ?> 
    </div>   
</section>
<?php }
?>
