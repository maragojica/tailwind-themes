<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */

?>

<footer id="colophon" class="bg-tertiary relative py-[32px]">
	<div class="container mx-auto ">
		<div class="w-full">
			<?php if (get_field('footer_menu_2', 'option')): ?>
                 <div class="flex flex-col grow justify-center gap-[4px] text-center items-center">  
                    <nav id="footer-secondary" class="footer-nav footer-navigation w-full space-y-3 flex flex-col items-center" aria-label="Footer Secondary Navigation">	
                            <?php
                            wp_nav_menu(array(
                                'menu' => get_field('footer_menu_2', 'option'),
								'theme_location' => 'menu-footer-secondary',
								'container'      => false,
								'menu_class'     => 'flex flex-col md:flex-row justify-center items-center gap-x-[8px] gap-y-[12px] text-center',
								'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
								'walker' => new Tailwind_Walker_Nav_Menu(),		
                            ));
                            ?>
                        </nav>	
                     </div>          
                <?php endif; ?>   
		     <!-- Footer Primary - Navigation -->
            <div class="text-center pt-[32px] max-w-[1200px] mx-auto">
				<?php $title_menu_1 = get_field('footer_title_menu_2', 'option');
				if($title_menu_1): ?>
                <div class="title-menu-footer text-foreground mb-[12px] font-bold text-[14px]"><?php echo esc_html($title_menu_1); ?></div>
				<?php endif; ?>
				<?php if (get_field('footer_menu_1', 'option')): ?>
                 <div class="flex flex-col grow justify-center gap-[4px] text-center items-center">   
                         
                    <!-- Primary Footer Navigation -->
                    <nav id="footer-primary" class="footer-nav footer-navigation w-full space-y-3 flex flex-col items-center" aria-label="Footer Primary Navigation">	
                            <?php
                            wp_nav_menu(array(
                               'menu' => get_field('footer_menu_1', 'option'),
								'theme_location' => 'menu-footer-primary',
								'container'      => false,
								'menu_class'     => 'flex flex-row flex-wrap justify-center items-center gap-x-[4px] gap-y-[12px] text-center',
								'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
								'walker' => new Tailwind_Walker_Nav_Menu(),		
                            ));
                            ?>
                        </nav>	
                     </div>          
                <?php endif; ?>                
            </div>	
			  <!-- Copyright -->
                <div class="text-[#5B5857] text-[14px] font-normal link-underline text-center tracking-[0.28px] pt-[32px]">
					&#169; <?php echo date_i18n( 'Y' ) . ' ' . get_bloginfo('name'); ?> <?php if (get_field('footer_copy', 'option')): ?> | <?php echo get_field('footer_copy', 'option'); ?><?php endif; ?>
                </div>	
		</div>
	</div>
</footer><!-- #colophon -->
