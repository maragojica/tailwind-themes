<?php
$content_block = get_field('content_block_team');
if ($content_block) {
    
    $heading = $content_block['heading'];      
    $subheading = $content_block['subheading']; 
    $description = $content_block['description']; 
     $alignment = $content_block['alignment']; 
    $team_list = $content_block['team_list'];   
    $bg_content = $content_block['bg_content'];        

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

    $container_classes = 'flex flex-col h-full w-full text-center';
    $btn_align = 'justify-center';

     if($bg_content === 'white'){
        $bg_class = 'bg-white';
    } elseif($bg_content === 'light-blue-tint'){
        $bg_class = 'bg-ah-light-blue-tint';
    } 
 $alignment_classes = '';
    switch($alignment){
        case 'left':
            $alignment_classes = ' justify-start';
            break;
        case 'center':
            $alignment_classes = ' justify-center';
            break;
        case 'right':
            $alignment_classes = ' justify-end';
            break;
        default:
            $alignment_classes = ' justify-start';
            break;
    }
    //Info Container Settings

     $info_ontainer_classes = 'w-full flex flex-wrap gap-y-[25px] md:gap-x-[50px] md:gap-y-[50px] lg:gap-x-[100px] lg:gap-y-[100px] '. $alignment_classes
?>

<section class="teams-section max-w-full h-auto relative <?php if($bg_content): echo $bg_class; endif; ?> <?php echo esc_attr($className); ?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>" <?php echo $anchor_attr; ?>>
      <div class="container mx-auto"> 
          <div class="<?php echo esc_attr($container_classes); ?>">
              <div class="w-full mx-auto text-center">
                    <?php if($subheading): ?>
                    <div class="eyebrow text-ah-light-blue mb-[20px]" data-aos="fade-up" >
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
          <?php if( $team_list ): ?> 
            <div class="max-w-full lg:max-w-[80%] mx-auto">
                <div class="<?php echo esc_attr($info_ontainer_classes); ?> <?php echo ($subheading || $heading || $description) ? ' mt-5 lg:mt-[44px]' : ''; ?>">
                 <?php foreach ($team_list as $post): 
                   
                     setup_postdata($post); 
                    $title = get_the_title($post->ID); 
                    $position = get_field('position', $post->ID); 
                    $add_single_page = get_field('add_single_page', $post->ID); ?>
                    <div class="w-full md:w-[calc(50%-25px)] lg:w-[calc(33.333%-66.667px)]" data-aos="fade-up" >  
                       <?php if( $add_single_page): ?>
                        <a class="w-full h-full block" href="<?php the_permalink($post->ID); ?>" tabindex="0" aria-label="<?php echo $title; ?>" title="<?php echo $title; ?>">
                         <?php endif; ?>   
                         <div class="team-info flex flex-col justify-start w-full h-full text-left group hover:-translate-y-1 transition-transform duration-300">                      
                           <?php 
                                if ( has_post_thumbnail( $post->ID ) ): ?>
                                <div class="w-full h-[27em] md:h-[23em] lg:h-[280px] 2xl:h-[23em] relative mb-4 shape-team overflow-hidden">
                                  <?php  echo get_the_post_thumbnail( 
                                        $post->ID,
                                        'full', 
                                        array( 
                                            'class' => 'w-full h-full object-cover object-top transition-opacity duration-300'
                                        ) 
                                    ); ?>                                   
                                    </div>
                                <?php
                                endif; 
                                ?>
                            <?php if($title): ?>
                                <h4 class="text-ah-midnight mb-0 transition-all duration-400 ease-in-out"><?php echo $title;?></h4>
                            <?php endif; ?> 
                             <?php if($position): ?>
                                <div class="text-ah-midnight <?php if($title): ?> mt-2 <?php endif;?>" data-aos="fade-up" >                 
                                    <?php echo $position; ?>                   
                                </div>
                            <?php endif; ?>                            
                       </div>
                       <?php if( $add_single_page): ?>
                        </a>
                          <?php endif; ?>
                    </div>
                  <?php endforeach; ?> 
             </div>     
         </div>   
         <?php endif; ?>     
    </div>
</section>  
<?php }
?>