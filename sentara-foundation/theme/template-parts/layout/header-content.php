<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Sentara_Foundation
 */
$show_search = get_field('show_search', 'option');
?>

<header id="masthead" class="site-header fixed left-0 z-[100] w-full max-w-full">	
	<div class="top-header bg-white w-full py-[20px] xl:py-[32px] hidden lg:block">
		<div class="container mx-auto lg:px-[40px]">
			<div class="flex justify-between flex items-center">
				<?php
					$branding = get_field('branding', 'option');
					$use_svg_logo = $branding['use_svg_logo'];					
					if ($use_svg_logo) {
						$desktop_svg_code_logo = $branding['svg_logo'];
						if ($desktop_svg_code_logo) { ?>
							<a class="logo flex align-items-center logo-header transition-all ease-in-out duration-300"
								tabindex="0"
								href="<?php echo esc_url(home_url('/')); ?>"
								rel="home"
								aria-label="<?php echo get_bloginfo('name'); ?> Logo"
								title="<?php echo get_bloginfo('name'); ?> Logo">
								<?php echo $desktop_svg_code_logo; ?>
							</a>
						<?php }
					} else {
						$logo = $branding['desktop_colored_logo'];
						if ($logo) {
							$logo_url = $logo['url'];
							?>
							<a class="logo flex align-items-center transition-all ease-in-out duration-300"
								tabindex="0"
								href="<?php echo esc_url(home_url('/')); ?>"
								rel="home"
								aria-label="<?php echo get_bloginfo('name'); ?> Logo"
								title="<?php echo get_bloginfo('name'); ?> Logo">
								<?php if ($logo_url) { ?>
									<img src="<?php echo esc_url($logo_url); ?>"
											alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo"
											class="logo-header object-contain object-center transition-all ease-in-out duration-300 skip-lazy" width="193" height="35"/>
								<?php } ?>
							</a>
						<?php }
					}
					?>
					 <!-- Popup Search -->
					  <div class="content-search-header relative">
						<?php if ($show_search): ?>
						<div class="popup" id="searchPopup">
							<div class="popup-content">		             
								<div class="search-container w-full">			 
									<form role="search" method="get" id="search-form" class="search-form w-full" action="<?php echo esc_url(home_url('/')); ?>">
										<label for="search-field" class="sr-only">Search for:</label>
										<input type="search" class="search-field" id="search-field" autofocus placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
										<button type="submit" class="search-submit flex items-center justify-center gap-x-[1.5px] font-[16px] font-bold px-[1rem] h-[40px] py-[0.5rem] rounded-[20px] transition-all duration-400 ease-in-out">
											<span class="sr-only">Search</span>
											<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
											<path d="M17 17L12.3333 12.3333M13.8889 8.44444C13.8889 11.4513 11.4513 13.8889 8.44444 13.8889C5.43756 13.8889 3 11.4513 3 8.44444C3 5.43756 5.43756 3 8.44444 3C11.4513 3 13.8889 5.43756 13.8889 8.44444Z" stroke="#ffffff" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
											Search
										</button>
									</form>
								</div>	
								<button aria-label="Close search bar" id="close-search-btn"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" class="stroke-current text-foreground hover:text-primary"><path fill-rule="evenodd" clip-rule="evenodd" d="M 3 3 L 17 17 M 10 10 L 3 17 M 10 10 L 17 3" stroke-width="2"></path></svg></button>		
							</div>
						</div>
						<?php endif; ?>
						<div class="right flex items-center justify-end gap-x-[24px] content-top-header opacity-100 transition-opacity duration-300">					
							<?php if ($show_search): ?>
							<!-- Search Button -->
						   <button id="header-search-btn" class="search-icon focus:outline-none flex items-center justify-center gap-x-[8px] cursor-pointer transition-all duration-400 ease-in-out" aria-label="Search" type="button">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
							<path d="M17 17L12.3333 12.3333M13.8889 8.44444C13.8889 11.4513 11.4513 13.8889 8.44444 13.8889C5.43756 13.8889 3 11.4513 3 8.44444C3 5.43756 5.43756 3 8.44444 3C11.4513 3 13.8889 5.43756 13.8889 8.44444Z" stroke="#333131" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<span >Search</span>	
							</button>
							<?php endif; ?>
						   <?php if (get_field('top_header', 'option')): ?>
							<!-- Main Left Navigation -->
							<nav id="primary-top-navigation" class="site-navigation" aria-label="Top Navigation">
								<?php
								wp_nav_menu(array(
									 'menu' => get_field('top_header', 'option'),
									'theme_location' => 'menu-primary',
									'container' => false,
									'menu_class' => 'flex',
									'items_wrap' => '<ul id="%1$s" class="%2$s" role="menubar">%3$s</ul>',
									'walker' => new Tailwind_Walker_Nav_Menu(),
								));
								?>
							</nav>
							<?php endif; ?>
								<?php $header_cta = get_field('header_cta_desktop', 'option'); 		
								if ($header_cta) :
									$url = $header_cta['url'];
									$title = $header_cta['title'];
									$target = $header_cta['target'] ? $header_cta['target'] : '_self'; ?>
									<a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>" tabindex="0" class="btn btn_fill_primary small"
										aria-label="<?php echo esc_attr($title); ?>"
										title="<?php echo esc_attr($title); ?>">
									<?php echo esc_html( $title ); ?>
									</a>
								<?php endif; ?> 
						</div>
					</div>
			</div>
		</div>
	</div>

	<div class="main-header justify-between lg:justify-center flex items-end w-full lg:flex-row flex-col border-b-[2px] lg:border-b-0 border-accent">
		<!-- Desktop Header -->
		<div class="hidden lg:flex justify-between items-center gap-[20px] xl:gap-[30px] container mx-auto lg:px-[40px] border-t-[2px] border-b-[2px] border-accent">
			
			<div class="right flex items-center justify-center">
			<?php if (get_field('header_desktop_menu', 'option')): ?>
					<!-- Main Left Navigation -->
					<nav id="primary-navigation" class="site-navigation" aria-label="Primary Navigation">
						<?php
						wp_nav_menu(array(
							'theme_location' => 'menu-primary',
							'container' => false,
							'menu_class' => 'flex',
							'items_wrap' => '<ul id="%1$s" class="%2$s" role="menubar">%3$s</ul>',
							'walker' => new Tailwind_Walker_Nav_Menu(),
						));
						?>
					</nav>
				<?php endif; ?>
				
				</div>				
		</div>		
		
		<!-- Mobile Header -->
		<div class="w-full flex lg:hidden justify-between items-center px-[22px]">
			<div class="flex items-center">
				<?php
				$use_svg_logo = $branding['use_svg_logo'];
					if ($use_svg_logo) {
						$desktop_svg_code_logo = $branding['svg_logo'];
						if ($desktop_svg_code_logo) { ?>
							<a class="logo flex align-items-center logo-header transition-all ease-in-out duration-300"
							   tabindex="0"
							   href="<?php echo esc_url(home_url('/')); ?>"
							   rel="home"
							   aria-label="<?php echo get_bloginfo('name'); ?> Logo"
							   title="<?php echo get_bloginfo('name'); ?> Logo">
								<?php echo $desktop_svg_code_logo; ?>
							</a>
						<?php }
					} else {
				$logo = get_field('branding', 'option')['desktop_colored_logo'];
				if ($logo) {
					$logo_url = $logo['url'];
					?>
					<a tabindex="0"
					   href="<?php echo esc_url(home_url('/')); ?>"
					   rel="home"
					   aria-label="<?php echo get_bloginfo('name'); ?> Logo"
					   title="<?php echo get_bloginfo('name'); ?> Logo">
						<?php if ($logo_url) { ?>
							<img src="<?php echo esc_url($logo_url); ?>"
								 alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo"
								 class="logo-header object-contain object-center skip-lazy" width="152" height="40"/>
						<?php } ?>
					</a>
				<?php } }?>
			</div>
			<div class="flex items-center gap-x-[10px]">
				<button id="mobile-menu-toggle"
						class="text-foreground focus:outline-none"
						aria-label="Open mobile menu"
						aria-controls="mobile-menu"
						aria-expanded="false">					
						<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 4.75H17M3 10H17M3 15.25H17" stroke="#333131" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path></svg>
				</button>
			</div>
		</div>
		<!-- Mobile Off-Canvas Menu -->
		<div id="mobile-menu"
			 class="fixed z-[100] inset-0 right-0 bg-transparent text-foreground h-screen transform translate-x-full transition-transform duration-300 lg:hidden w-fill">
			<div class="max-w-[304px] rounded-tl-[1rem] rounded-bl-[1rem] bg-white h-full ml-auto">
				<div class="flex justify-start items-center px-4 py-[1rem] border-b-[2px] border-accent">				
				<div class="flex items-center">
					<button id="mobile-menu-close"
							class="text-foreground focus:outline-none flex items-center justify-start gap-x-[8px]"
							aria-label="Close mobile menu">
						<svg width="20" height="20" viewBox="0 0 20 20" stroke="#333131" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M 3 3 L 17 17 M 10 10 L 3 17 M 10 10 L 17 3" stroke-width="2"></path></svg>
						<p class="mb-0 font-bold">Close main navigation</p>
					</button>
				</div>
			</div>
			<?php $mobile_cta_primary = get_field('mobile_cta_primary', 'option');
				if ($mobile_cta_primary) :
					$url = $mobile_cta_primary['url'];
					$title = $mobile_cta_primary['title'];
					$target = $mobile_cta_primary['target'] ? $mobile_cta_primary['target'] : '_self'; ?>
					<div class="mt-[2rem] px-[1rem]">
					<a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>"  class="btn large w-full btn_outline_foreground flex items-center justify-center py-[8px]"
						aria-label="<?php echo esc_attr($title); ?>"
						title="<?php echo esc_attr($title); ?>">
					<?php echo esc_html( $title ); ?>					
					</a>
				</div>
				<?php endif; ?>  
				<?php $mobile_cta_secondary = get_field('mobile_cta_secondary', 'option');
				if ($mobile_cta_secondary) :
					$url = $mobile_cta_secondary['url'];
					$title = $mobile_cta_secondary['title'];
					$target = $mobile_cta_secondary['target'] ? $mobile_cta_secondary['target'] : '_self'; ?>
					<div class="mt-[1rem] px-[1rem]">
					<a href="<?php echo esc_url($url); ?>" tabindex="0" target="<?php echo esc_attr($target); ?>"  class="btn large w-full btn_outline_foreground flex items-center justify-center"
						aria-label="<?php echo esc_attr($title); ?> (opens in new tab/window)"
						title="<?php echo esc_attr($title); ?>">
					<?php echo esc_html( $title ); ?>	
					 <span class="external-link-icon link-icon" aria-hidden="true">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
						<path d="M10.0933 2.5C14.2288 2.5 17.5933 5.86448 17.5933 10C17.5933 14.1355 14.2288 17.5 10.0933 17.5C5.95774 17.5 2.59326 14.1355 2.59326 10C2.59326 5.86448 5.95774 2.5 10.0933 2.5ZM10.0933 16.386C13.6145 16.386 16.4792 13.5212 16.4792 10C16.4792 6.47877 13.6145 3.61404 10.0933 3.61404C6.57203 3.61404 3.7073 6.47877 3.7073 10C3.7073 13.5212 6.57203 16.386 10.0933 16.386Z" fill="#3B3BA8"/>
						<path d="M13.6444 6.39688L11.3363 14.1468L10.4513 13.8832L12.0121 8.6419L5.07411 15.4404L4.42786 14.7808L11.3651 7.98309L6.09442 9.43648L5.84897 8.54628L13.6444 6.39688Z" fill="#3B3BA8"/>
						</svg>
						</span>				
					</a>
				</div>
				<?php endif; ?> 
			<nav class="flex flex-col pt-[33px] pb-[28px] px-[0.5rem] mt-[2rem] border-t-[2px] border-accent site-navigation site-mobile-navigation justify-between items-center" aria-label="Mobile Navigation">
				<?php if (get_field('header_mobile_menu', 'option')): ?>
					<?php
					wp_nav_menu(array(
						'menu' => get_field('header_mobile_menu', 'option'),
						'theme_location' => 'menu-mobile',
						'container' => false,
						'menu_class' => 'flex flex-col text-[16px] font-bold text-foreground capitalize tracking-[0.32px] leading-[1.5] transition-all ease-in-out duration-300 space-y-[8px] w-full',
					));
					?>
				<?php endif; ?>
			</nav>
			<?php if ($show_search): ?>
			<div class="px-[1rem] flex items-center gap-x-[10px]">
				<label for="search-field" class="sr-only">Search for:</label>
				<input type="search" class="search-field" id="search-field" autofocus placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
				<button type="submit" class="search-submit flex items-center justify-center gap-x-[1.5px] font-[16px] font-bold px-[1rem] h-[40px] py-[0.5rem] rounded-[20px] transition-all duration-400 ease-in-out">
					<span class="sr-only">Search</span>
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
					<path d="M17 17L12.3333 12.3333M13.8889 8.44444C13.8889 11.4513 11.4513 13.8889 8.44444 13.8889C5.43756 13.8889 3 11.4513 3 8.44444C3 5.43756 5.43756 3 8.44444 3C11.4513 3 13.8889 5.43756 13.8889 8.44444Z" stroke="#ffffff" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>					
				</button>
			</div>		
			<?php endif; ?>	
			</div>
		</div>
	</div>	
</header><!-- #masthead -->

