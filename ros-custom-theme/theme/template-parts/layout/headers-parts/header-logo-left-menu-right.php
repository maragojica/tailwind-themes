<?php
/**
 * Header Layout: Logo Left - Menu Right
 * File: template-parts/layout/headers-parts/header-logo-left-menu-right.php
 * 
 * This template only loads when "logo-left-menu-right" is selected in ACF
 */

// Get settings
$show_search = get_field('header_show_search', 'option');
$show_cta = get_field('header_show_cta', 'option');
$search_position = get_field('search_position', 'option') ?: 'before-cta';
$use_custom_search_icon = get_field('use_custom_search_icon', 'option');
$search_icon_svg = get_field('search_icon_svg', 'option');
$show_search_text = theme_header_show_search_text();
$show_search_divider = theme_header_show_search_divider();
$show_info_menu = theme_header_show_info_menu();
$header_info_menu = get_field('header_info_menu', 'option');

$top_bar_active = get_field( 'header_show_top', 'option' );
$top_bar_layout = get_field( 'top_bar_content', 'option' ) ?: 'menu-only';
$cta_in_top_bar = $top_bar_active && in_array( $top_bar_layout, [
    'cta-only', 'menu-left-cta-right'
] );

global $logo_size_attrs;
$info_menu_html = '';
if ($show_info_menu && $header_info_menu) :
    ob_start(); ?>
    <nav id="header-info-navigation" class="header-info-menu desktop-navigation site-navigation" aria-label="Info Navigation">
        <?php
        wp_nav_menu(array(
            'menu'       => $header_info_menu,
			'theme_location' => 'menu-info',
            'container'  => false,
            'menu_class' => 'menu',
        ));
        ?>
    </nav>
    <?php $info_menu_html = ob_get_clean();
endif;
?>
<!-- Desktop Header -->
<div class="desktop-header hidden lg:flex w-full items-center">
	<!-- Logo Section -->
	<div class="header-logo-section">
		<?php
		$branding = get_field('branding', 'option');
		$use_svg_logo = $branding['use_svg_logo'] ?? false;
		
		if ($use_svg_logo) {
			$svg_logo = $branding['svg_logo'] ?? '';
			if ($svg_logo) { ?>
				<a class="site-logo flex items-center transition-all ease-in-out duration-300"
				   href="<?php echo esc_url(home_url('/')); ?>"
				   rel="home"
				   aria-label="<?php echo esc_attr(get_bloginfo('name') . ' Homepage'); ?>"
				   <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
					<?php echo $svg_logo; ?>
				</a>
			<?php }
		} else {
			$logo = $branding['desktop_colored_logo'] ?? null;
			if ($logo) {
				$logo_url = $logo['url'] ?? '';
				$logo_alt = $logo['alt'] ?? get_bloginfo('name') . ' Logo';
				?>
				<a class="site-logo flex items-center transition-all ease-in-out duration-300"
				   href="<?php echo esc_url(home_url('/')); ?>"
				   rel="home"
				   aria-label="<?php echo esc_attr(get_bloginfo('name') . ' Homepage'); ?>"
				   <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
					<img src="<?php echo esc_url($logo_url); ?>"
					alt="<?php echo esc_attr($logo_alt); ?>"
					width="<?php echo !empty($logo_size_attrs['desktop_width']) ? (int) $logo_size_attrs['desktop_width'] : 194; ?>"
					height="<?php echo !empty($logo_size_attrs['desktop_height']) ? (int) $logo_size_attrs['desktop_height'] : 50; ?>"
					class="skip-lazy"
					loading="eager" />
				</a>
			<?php }
		}
		?>
	</div>

	<!-- Navigation Section -->
	<div class="header-nav-section flex-1 flex items-center">
		<?php if (get_field('header_desktop_menu', 'option')): ?>
			<nav id="primary-navigation" class="desktop-navigation site-navigation" aria-label="Primary Navigation">
				<?php
				wp_nav_menu(array(
					'menu' => get_field('header_desktop_menu', 'option'),
					'theme_location' => 'menu-primary',
					'container' => false,
					'menu_class' => 'menu',
				));
				?>
			</nav>
		<?php endif; ?>
	</div>

	<!-- Actions Section (Search + CTA) -->
	<div class="header-actions-section flex items-center gap-x-5">
		<?php
		// Output search and CTA based on position setting
		if ($search_position === 'before-cta') {
			// Search first, then CTA
			if ($show_search) : ?>
				<button id="header-search-btn"
						class="header-search-btn <?php echo $search_position; ?>"
						type="button"
						aria-label="Open search">
						<?php if ($show_search_text) : ?>
							<span>Search</span>
						<?php endif; ?>
						<?php if($use_custom_search_icon && $search_icon_svg): ?>
							<?php echo $search_icon_svg; ?>
						<?php else: ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none" aria-hidden="true" focusable="false">
								<path d="M6 1.75C8.34721 1.75 10.25 3.65279 10.25 6C10.25 8.34721 8.34721 10.25 6 10.25C3.65279 10.25 1.75 8.34721 1.75 6C1.75 3.65279 3.65279 1.75 6 1.75Z" stroke="currentColor" stroke-width="1.5"/>
								<path d="M5.99995 10.2858C8.36688 10.2858 10.2857 8.367 10.2857 6.00007C10.2857 3.63313 8.36688 1.71436 5.99995 1.71436C3.63301 1.71436 1.71423 3.63313 1.71423 6.00007C1.71423 8.367 3.63301 10.2858 5.99995 10.2858Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"/>
								<path d="M9 9L13.4249 12.9591" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
							</svg>					
						<?php endif; ?>		
						<?php if ($show_search_divider) : ?>
							<span class="search-divider" aria-hidden="true"></span>
						<?php endif; ?>	
				</button>
			<?php endif;
			echo $info_menu_html; 
			if ($show_cta && ! $cta_in_top_bar) :
				$buttons = get_field('header_buttons_desktop', 'option');
				if ($buttons) :	?>
					<div class="wrap-btn flex flex-wrap gap-3">
						<?php foreach ($buttons as $button): ?>
							<?php 
							$button_link = $button['button'];
							$button_size = $button['button_size'];
							$button_style = $button['button_style'];
							$button_action = $button['button_action'];
							$icon_svg = $button['icon_svg'];
							$icon_align = $button['icon_align'];
														
							$btn_align_class = "";
							if($icon_align == 'left'){
								$btn_align_class .= ' flex-row-reverse';
							}
							
							if ($button_link):
								$url = $button_link['url'];
								$title = $button_link['title'];
								$target = $button_link['target'] ? $button_link['target'] : '_self';
							?>
								<div class="position-relative flex">
									<a href="<?php echo esc_url($url); ?>" 
									    role="button"
										tabindex="0" 
										target="<?php echo esc_attr($target); ?>" 
										aria-label="<?php echo esc_attr($title); ?>" 
										title="<?php echo esc_attr($title); ?>" 
										class="btn <?php echo esc_attr($button_size); ?> <?php echo esc_attr($button_style); ?> d-inline-flex align-items-center <?php echo esc_attr($btn_align_class); ?>">
										
										<?php echo esc_html($title); ?>
										
										<?php if ($button_action == "is_external"): ?>
											<span class="external-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z" fill="currentColor"/>
												</svg>
											</span>
										<?php elseif($button_action == "is_download"): ?>
											<span class="download-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364" fill="currentColor"/>
												<path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709" fill="currentColor"/>
												</svg>
											</span>
										<?php elseif($button_action == "is_email"): ?>   
											<span class="email-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z" fill="currentColor"/>
												</svg>
											</span>											
										<?php elseif($button_action == "is_user"): ?>
											<span class="user-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" role="img" aria-label="User">
													<path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
													<path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</span>
										<?php elseif($button_action == "custom" && $icon_svg): ?>
											<span class="custom-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<?php 
												// Get the SVG file path
												$svg_path = get_attached_file($icon_svg['ID']);
												
												// Read and output the SVG content
												if (file_exists($svg_path)) {
													$svg_content = file_get_contents($svg_path);
													
													// Add ADA compliance attributes
													$svg_content = str_replace(
														'<svg',
														'<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"',
														$svg_content
													);
													
													echo $svg_content;
												}
												?>
											</span>
										<?php endif; ?>
										
									</a> 
								</div>            
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif;
			endif;
		} else {
			// CTA first, then search
			if ($show_cta && ! $cta_in_top_bar) :
				$buttons = get_field('header_buttons_desktop', 'option');
				if ($buttons) :	?>
					<div class="wrap-btn flex flex-wrap gap-3">
						<?php foreach ($buttons as $button): ?>
							<?php 
							$button_link = $button['button'];
							$button_size = $button['button_size'];
							$button_style = $button['button_style'];
							$button_action = $button['button_action'];
							$icon_svg = $button['icon_svg'];
							$icon_align = $button['icon_align'];
														
							$btn_align_class = "";
							if($icon_align == 'left'){
								$btn_align_class .= ' flex-row-reverse';
							}
							
							if ($button_link):
								$url = $button_link['url'];
								$title = $button_link['title'];
								$target = $button_link['target'] ? $button_link['target'] : '_self';
							?>
								<div class="position-relative flex">
									<a href="<?php echo esc_url($url); ?>" 
									    role="button"
										tabindex="0" 
										target="<?php echo esc_attr($target); ?>" 
										aria-label="<?php echo esc_attr($title); ?>" 
										title="<?php echo esc_attr($title); ?>" 
										class="btn <?php echo esc_attr($button_size); ?> <?php echo esc_attr($button_style); ?> d-inline-flex align-items-center <?php echo esc_attr($btn_align_class); ?>">
										
										<?php echo esc_html($title); ?>
										
										<?php if ($button_action == "is_external"): ?>
											<span class="external-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z" fill="currentColor"/>
												</svg>
											</span>
										<?php elseif($button_action == "is_download"): ?>
											<span class="download-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364" fill="currentColor"/>
												<path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709" fill="currentColor"/>
												</svg>
											</span>
										<?php elseif($button_action == "is_email"): ?>   
											<span class="email-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false">
												<path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z" fill="currentColor"/>
												</svg>
											</span>											
										<?php elseif($button_action == "is_user"): ?>
											<span class="user-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" role="img" aria-label="User">
													<path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
													<path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
												</svg>
											</span>
										<?php elseif($button_action == "custom" && $icon_svg): ?>
											<span class="custom-link-icon link-icon <?php echo ($icon_align == 'left') ? 'me-2' : 'ms-2'; ?>" aria-hidden="true">
												<?php 
												// Get the SVG file path
												$svg_path = get_attached_file($icon_svg['ID']);
												
												// Read and output the SVG content
												if (file_exists($svg_path)) {
													$svg_content = file_get_contents($svg_path);
													
													// Add ADA compliance attributes
													$svg_content = str_replace(
														'<svg',
														'<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"',
														$svg_content
													);
													
													echo $svg_content;
												}
												?>
											</span>
										<?php endif; ?>
										
									</a> 
								</div>            
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif;
			endif;
			echo $info_menu_html;
			if ($show_search) : ?>
				<button id="header-search-btn"
						class="header-search-btn <?php echo $search_position; ?>"
						type="button"
						aria-label="Open search">
						<?php if ($show_search_divider) : ?>
							<span class="search-divider" aria-hidden="true"></span>
						<?php endif; ?>	
						<?php if ($show_search_text) : ?>
							<span>Search</span>
						<?php endif; ?>
						<?php if( $use_custom_search_icon && $search_icon_svg): ?>
							<?php echo $search_icon_svg; ?>
						<?php else: ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" fill="none" aria-hidden="true" focusable="false">
								<path d="M6 1.75C8.34721 1.75 10.25 3.65279 10.25 6C10.25 8.34721 8.34721 10.25 6 10.25C3.65279 10.25 1.75 8.34721 1.75 6C1.75 3.65279 3.65279 1.75 6 1.75Z" stroke="currentColor" stroke-width="1.5"/>
								<path d="M5.99995 10.2858C8.36688 10.2858 10.2857 8.367 10.2857 6.00007C10.2857 3.63313 8.36688 1.71436 5.99995 1.71436C3.63301 1.71436 1.71423 3.63313 1.71423 6.00007C1.71423 8.367 3.63301 10.2858 5.99995 10.2858Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"/>
								<path d="M9 9L13.4249 12.9591" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
							</svg>					
						<?php endif; ?>		
						
				</button>
			<?php endif;
		}
		?>
	</div>
</div>

<!-- Mobile Header -->
<div class="w-full flex lg:hidden justify-between items-center">
	<!-- Mobile Logo -->
	<div class="header-logo-section">
		<?php
		$branding = get_field('branding', 'option');
		$use_svg_logo = $branding['use_svg_logo'] ?? false;
		
		if ($use_svg_logo) {
			$svg_logo = $branding['svg_logo'] ?? '';
			if ($svg_logo) { ?>
				<a class="site-logo flex items-center"
				   href="<?php echo esc_url(home_url('/')); ?>"
				   rel="home"
				   aria-label="<?php echo esc_attr(get_bloginfo('name') . ' Homepage'); ?>"
				   <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
					<?php echo $svg_logo; ?>
				</a>
			<?php }
		} else {
			$logo = $branding['mobile_colored_logo'] ?? null;
			if ($logo) {
				$logo_url = $logo['url'] ?? '';
				$logo_alt = $logo['alt'] ?? get_bloginfo('name') . ' Logo';
				?>
				<a class="site-logo flex items-center"
				   href="<?php echo esc_url(home_url('/')); ?>"
				   rel="home"
				   aria-label="<?php echo esc_attr(get_bloginfo('name') . ' Homepage'); ?>"
				   <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
					<img src="<?php echo esc_url($logo_url); ?>"
						alt="<?php echo esc_attr($logo_alt); ?>"
						 width="<?php echo !empty($logo_size_attrs['mobile_width'])  ? (int) $logo_size_attrs['mobile_width']  : 117; ?>"
                         height="<?php echo !empty($logo_size_attrs['mobile_height']) ? (int) $logo_size_attrs['mobile_height'] : 30;  ?>"
						class="skip-lazy"
						loading="eager" />
				</a>
			<?php }
		}
		?>
	</div>

	<!-- Mobile Menu Toggle -->
	<div class="header-mobile-controls flex items-center gap-x-[10px]">
		<button id="mobile-menu-toggle"
				class="text-foreground focus:outline-none focus-visible:outline-2 focus-visible:outline-primary"
				type="button">
			<span class="sr-only">Open mobile menu</span>
			<svg class="h-7 w-10" xmlns="http://www.w3.org/2000/svg" width="42" height="28" viewBox="0 0 42 28" fill="none" aria-hidden="true">
				<g clip-path="url(#clip0_mobile_menu)">
					<path d="M42 4.42133H0V0H42V4.42133Z" fill="currentColor"/>
					<path d="M42 27.9999H0V23.5786H42V27.9999Z" fill="currentColor"/>
					<path d="M42 16.2111H0V11.7898H42V16.2111Z" fill="currentColor"/>
				</g>
				<defs>
					<clipPath id="clip0_mobile_menu">
						<rect width="42" height="28" fill="white"/>
					</clipPath>
				</defs>
			</svg>
		</button>
	</div>
</div>
