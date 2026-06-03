<?php
$content_block = get_field('content_contact');
if ($content_block) {

    $main_heading = $content_block['main_heading'];
    $heading = $content_block['heading'];
    $subheading = $content_block['subheading'];    
    $description = $content_block['description']; 
    $content = $content_block['content']; 
    $buttons = $content_block['buttons'];    
    $add_margin_top = $content_block['add_margin_top']; 
    $image = $content_block['image'];   
     $ninja_form_id = $content_block['ninja_form'];  
    $social_links = $content_block['social_links']; 
    
    $reverse_desktop = in_array('yes', $content_block['reverse_order_desktop']);
    $reverse_mobile = in_array('yes', $content_block['reverse_order_mobile']);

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
       
 
    $container_classes = 'flex flex-col gap-y-[4em] lg:gap-y-0 lg:gap-x-[60px] lg:flex-row flex-wrap lg:flex-nowrap items-stretch ' . ($reverse_desktop ? 'lg:flex-row-reverse ' : '') . ($reverse_mobile ? 'flex-col-reverse ' : '');
    $heading_width = 'w-full lg:w-1/2 xl:w-[55%] flex flex-col justify-center'; 
    $content_width = 'w-full lg:w-1/2 xl:w-[45%] flex items-stretch';      
    $btn_align = 'justify-start';
   
?>

<section class="contact-section max-w-full relative bg-custom-blue-tint-gradient lg:h-fit <?php if($add_margin_top): ?> mt-[25px] lg:mt-[56px] <?php endif;?> <?php echo esc_attr($spacing_class); ?> <?php echo esc_attr($spacing_responsive_class); ?> <?php echo esc_attr($className); ?> " <?php echo $anchor_attr; ?>> 
    <div class="container mx-auto lg:px-[1.5rem] px-0">     
       <div class="<?php echo esc_attr($container_classes); ?> gap-y-0">
          <div class="<?php echo esc_attr($heading_width); ?> ">               
                <div class="custom-p-info px-[2rem] lg:px-0">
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
                </div>  
                <?php if(!empty($image)): ?>
                    <div class="contact-image w-full mx-auto h-[20em] md:h-[30em] lg:h-[300px] mt-[40px] mb-[50px]" data-aos="fade-up">
                        <?php echo wp_get_attachment_image($image['ID'], 'full', false, array('class' => 'w-full h-full object-cover object-top')); ?>
                    </div>
                <?php endif; ?>
                
                 <div class="custom-p-info px-[2rem] lg:px-0">
                   
                 <?php if($description): ?>
                    <div class="text-large text-ah-midnight style-disc" data-aos="fade-up" >                 
                        <?php echo $description; ?>                   
                    </div>
                 <?php endif; ?>     
                 <?php if($social_links): ?>
                    <div class="flex items-center gap-4 lg:gap-6 mt-[40px]" data-aos="fade-up">
                        <?php foreach ($social_links as $social_link) : ?>
                            <?php 
                            $icon = $social_link['svg_code_social'];
                             $link = $social_link['url'];
                            if ($link) :
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self'; ?>
                               <a tabindex="0" class="social transition-all ease-in-out duration-300 translate-y-0 hover:-translate-y-1" href="<?php echo esc_url( $link_url ); ?>" aria-label="<?php echo esc_html( $link_title ); ?>" title="<?php echo esc_html( $link_title ); ?>" target="<?php echo esc_attr( $link_target ); ?>" rel="noopener noreferrer">
									<?php if($icon): echo $icon; endif; ?>      
								</a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                 <?php endif; ?>
                  <?php if($content): ?>
                    <div class="text-large text-ah-midnight style-disc mt-[40px]" data-aos="fade-up" >                 
                        <?php echo $content; ?>                   
                    </div>
                 <?php endif; ?>            
               <?php if ($buttons) : ?>
                <div class="flex flex-wrap justify-center gap-3 lg:gap-8 mt-6 lg:mt-8 <?php echo $btn_align;?>" data-aos="fade-up">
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
            
            </div>            
            <div class="<?php echo esc_attr($content_width); ?>" data-aos="fade-in" >  
                <?php if($ninja_form_id): ?>
                    <div class="contact-form bg-ah-midnight w-full h-full flex justify-center flex-col px-[2em] py-[2em] lg:py-[60px] lg:px-[66px]">
                         <?php if ($heading) : ?>
                            <h3 class="text-white mb-[40px]" data-aos="fade-up" >
                                <?php echo $heading; ?>
                            </h3> 
                        <?php endif; ?> 
                        <?php echo do_shortcode('[ninja_form id="' . $ninja_form_id . '"]'); ?>
                    </div>
               <?php endif; ?>
            </div>           
        </div>  
    </div>
   
</section>

<?php }
?>
