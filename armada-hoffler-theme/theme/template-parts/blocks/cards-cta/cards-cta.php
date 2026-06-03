<?php
$content_block = get_field('content_block_cards_cta');
if ($content_block) {
    
    $heading = $content_block['heading'];      
    $subheading = $content_block['subheading']; 
    $description = $content_block['description']; 
    $info_list = $content_block['info_list'];           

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

    $container_classes = 'flex flex-col h-full w-full text-center lg:mx-[-80px]';
    $btn_align = 'justify-center';

    //Info Container Settings

     $info_ontainer_classes = 'w-full grid grid-cols-1 lg:grid-cols-3 gap-y-[25px] lg:gap-x-[82px] lg:gap-y-[82px] justify-items-center ';
?>

<section class="cards-cta-section max-w-full h-auto relative  <?php echo esc_attr($className); ?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?>" <?php echo $anchor_attr; ?>>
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
          <?php if( $info_list ): ?> 
            <div class="max-w-full mx-auto">
                <div class="<?php echo esc_attr($info_ontainer_classes); ?> <?php echo ($subheading || $heading || $description) ? ' mt-[30px]' : ''; ?>">
                 <?php $i = 0; foreach ($info_list as $column): 
                   
                    $title = $column['title']; 
                     $text = $column['text'];                      
                    $buttons = $column['buttons'];   ?>
                    <div class="w-full" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">  
                         <div class="cards-info flex flex-col justify-between w-full h-full items-left text-left px-[25px] py-[25px] lg:px-[50px] lg:py-[45px] bg-ah-dark-blue hover:-translate-y-1 transition-transform duration-300">                      
                            <?php if($title): ?>
                                <h3 class="text-white mb-0"><?php echo $title;?></h3>
                            <?php endif; ?> 
                             <?php if($text): ?>
                                <div class="text-white text-large <?php if($title): ?> mt-2 <?php endif;?>" data-aos="fade-up" >                 
                                    <?php echo $text; ?>                   
                                </div>
                            <?php endif; ?> 
                            <?php if ($buttons) : ?>
                            <div class="flex flex-wrap flex-col gap-3 lg:gap-8 mt-6 lg:mt-[30px] w-full <?php echo $btn_align;?>" data-aos="fade-up">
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
                                        <a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_html($title); ?>" title="<?php echo esc_html($title); ?>" class="btn w-full <?php if($button_style): echo $button_style; endif;?>">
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
                  <?php $i++; endforeach; ?> 
             </div>     
         </div>   
         <?php endif; ?>     
    </div>
</section>  
<?php }
?>

