<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Armada_Hoffler_Theme
 */

?>

<footer id="colophon" class="site-footer bg-ah-dark-blue lg:pt-[58px] lg:pb-[25px] pt-[4em] pb-[4em] relative">
	 <?php
            $footer_shape = get_field('footer_shape', 'option');
            if ($footer_shape) { ?>
            <a tabindex="0" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php echo get_bloginfo('name'); ?> Logo" title="<?php echo get_bloginfo('name'); ?> Logo">
            <img src="<?php echo esc_url($footer_shape['url']); ?>" alt="<?php echo esc_attr($footer_shape['alt']); ?>" class="absolute bottom-0 z-[1] lg:left-[20px] right-0 object-contain max-w-[156px] lg:max-w-fit lg:h-[calc(80%-21px)] xl:h-[calc(100%-21px)]" />
                </a>
            <?php } ?>
	<div class="container mx-auto">
    <div class="flex items-center lg:items-start flex-col lg:flex-row gap-[40px] lg:gap-[30px] xl:gap-[90px] justify-between">
      <div class="footer-l lg:w-[30%] w-full lg:block hidden">
       
      </div>
      <div class="flex flex-col lg:flex-row justify-between footer-r lg:w-[70%] w-full">
        <div class="flex lg:items-start items-center flex-col lg:flex-row gap-[20px] lg:gap-[90px]">
            <?php if (get_field('footer_menu_1', 'option')): ?>
                 <div class="flex flex-col grow justify-center gap-[4px] lg:text-left text-center w-full lg:w-fit items-center lg:items-start">  
                         
                    <!-- Primary Footer Navigation -->
                    <nav id="footer-primary" class="footer-nav footer-navigation w-full">	
                            <?php
                            wp_nav_menu(array(
                                'menu' => get_field('footer_menu_1', 'option'),
                                'theme_location' => 'menu-footer-1',
                                'container'      => false,
                                'menu_class'     => 'flex flex-col justify-center lg:items-start items-center gap-[20px] text-center lg:text-left',		
                                'walker' => new Tailwind_Walker_Nav_Menu(),				
                                
                            ));
                            ?>
                        </nav>	
                     </div>          
                <?php endif; ?>  
                <?php if (get_field('footer_menu_2', 'option')): ?>
                   <div class="flex flex-col grow justify-center gap-[4px] lg:text-left text-center w-full lg:w-fit items-center lg:items-start">  
                        
                    <!-- Secondary Footer Navigation -->
                    <nav id="footer-secondary" class="footer-nav footer-navigation w-full">	
                            <?php
                            wp_nav_menu(array(
                                'menu' => get_field('footer_menu_2', 'option'),
                                'theme_location' => 'menu-footer-2',
                                'container'      => false,
                                'menu_class'     => 'flex flex-col justify-center gap-[20px] lg:items-start items-center text-center lg:text-left',		
                                'walker' => new Tailwind_Walker_Nav_Menu(),				
                                
                            ));
                            ?>
                        </nav>	
                        </div>             
                <?php endif; ?>  				
        </div>
		 <div class="col-contact-footer">
			<div class="flex flex-col grow justify-center gap-[4px] lg:text-left text-center w-full lg:w-fit items-center lg:items-start">  
				<?php $title_footer_contact =  get_field('title_footer_contact', 'option'); 
                            if($title_footer_contact):?>
                            <div class="lg:mt-0 mt-[40px] mb-[10px] text-white title-footer"><?php echo $title_footer_contact;?></div>
                            <?php endif; ?>
					   <?php $footer_contact_text =  get_field('footer_contact', 'option'); 
						if($footer_contact_text):?>
						<div class="mb-[26px] text-white text-small flex flex-col text-info-footer"><?php echo $footer_contact_text;?></div>
						<?php endif; ?>
                        <?php if (have_rows('social_networks', 'option')) : ?>
               			 <div class="flex gap-[15px] flex-row items-center xl:justify-start justify-center ">
              			  <?php while (have_rows('social_networks', 'option')) : the_row();  
							$icon = get_sub_field('svg_code_social');
							$link = get_sub_field('url'); ?>
								<?php 
								if( $link ):
									$link_url = $link['url'];
									$link_title = $link['title'];
									$link_target = $link['target'] ? $link['target'] : '_self'; ?>
									<a tabindex="0" class="social transition-all ease-in-out duration-300 translate-y-0 hover:-translate-y-1" href="<?php echo esc_url( $link_url ); ?>" aria-label="<?php echo esc_html( $link_title ); ?>" title="<?php echo esc_html( $link_title ); ?>" target="<?php echo esc_attr( $link_target ); ?>" rel="noopener noreferrer">
									<?php if($icon): echo $icon; endif; ?>      
									</a>
								<?php endif; ?>
								<?php endwhile; ?>	
							</div>          
						<?php endif; ?> 	
                  </div> 				
				<div class="w-full lg:pt-[113px] pt-[40px] text-center lg:text-left text-small"><p class="text-white text-small copyright info-copyright">&#169; <?php echo date_i18n( 'Y' ).' Copyright | All Rights Reserved' ?></p></div>
			
		 </div>
      </div>
    </div>	
</div>
</footer><!-- #colophon -->
