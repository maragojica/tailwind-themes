<?php
/**
 * Template part for displaying the header content
 * File: template-parts/layout/header-content.php
 * @package ROS_Custom_Theme
 */

$header_layout       = get_field( 'header_layout', 'option' ) ?: 'logo-left-menu-right';
$header_layout_class = 'header-layout-' . $header_layout;
global $logo_size_attrs;

if ( theme_header_is_sticky() ) {
    $header_layout_class .= ' fixed left-0';
    if ( get_field( 'hide_sticky_down', 'option' ) ) {
        $header_layout_class .= ' hide-on-scroll-down';
    } else {
        $header_layout_class .= ' always-visible';
    }
    if ( get_field( 'add_sticky_header_shadow', 'option' ) ) {
        $header_layout_class .= ' with-shadow';
    }
}

$header_container_class = 'mx-auto ' . ( get_field( 'header_container_type', 'option' ) ?: 'container' );
$header_menu_align_class = 'header-menu-align-' . ( get_field( 'header_menu_position', 'option' ) ?: 'right' );
$show_search = get_field( 'header_show_search', 'option' );
$show_cta    = get_field( 'header_show_cta', 'option' );

// ── Top Bar settings
$show_top_bar   = get_field( 'header_show_top', 'option' );
$top_bar_layout = get_field( 'top_bar_content', 'option' ) ?: 'menu-only';
$top_bar_bg     = get_field( 'top_header_bg', 'option' ) ?: 'secondary-dark';
$top_bar_menu   = get_field( 'header_top_menu', 'option' ); 
$top_bar_hide_mob = get_field( 'hide_top_header_mobile',    'option' );

$top_bar_has_menu = $show_top_bar && in_array( $top_bar_layout, [
    'menu-only', 'menu-left-cta-right', 'cta-left-menu-right', 'menu-center'
] );
$top_bar_has_cta = $show_top_bar && $show_cta && in_array( $top_bar_layout, [
    'cta-only', 'menu-left-cta-right', 'cta-left-menu-right'
] );


$show_cta_main = $show_cta && ! $top_bar_has_cta;

$header_classes = [
    'site-header',
    'z-[100]',
    'w-full',
    'max-w-full',
    $header_layout_class,
    $header_menu_align_class,
];
?>

<header id="masthead" class="<?php echo esc_attr( implode( ' ', $header_classes ) ); ?>">

    <?php // ── TOP BAR (inside header for correct ADA landmark)
    if ( $show_top_bar ) :
        $buttons = get_field( 'header_buttons_desktop', 'option' );
        ob_start(); ?>
        <div class="header-top-bar header-top-bar--<?php echo esc_attr( $top_bar_layout ); ?><?php echo $top_bar_hide_mob ? ' hide-top' : ''; ?>"
			style="background-color: var(--wp--preset--color--<?php echo esc_attr( $top_bar_bg ); ?>);">
			<div class="header-top-bar__inner">

                <?php
                // Build menu
                $menu_html = '';
                if ( $top_bar_has_menu && $top_bar_menu ) :
                    ob_start(); ?>
                    <nav class="top-bar-nav" aria-label="<?php esc_attr_e( 'Top Bar Navigation', 'ros-custom-theme' ); ?>">
                        <?php wp_nav_menu( [
                            'menu'        => $top_bar_menu,
                            'container'   => false,
                            'menu_class'  => 'top-bar-nav__list flex flex-wrap items-center',
                            'fallback_cb' => false,
                            'items_wrap'  => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        ] ); ?>
                    </nav>
                    <?php $menu_html = ob_get_clean();
                endif;

                // Build CTA — reuses same buttons and full icon logic as main header
                $cta_html = '';
                if ( $top_bar_has_cta && $buttons ) :
                    ob_start(); ?>
                    <div class="top-bar-cta flex flex-wrap items-center gap-x-3">
                        <?php foreach ( $buttons as $button ) :
                            $button_link   = $button['button'];
                            $button_size   = $button['button_size'];
                            $button_style  = $button['button_style'];
                            $button_action = $button['button_action'];
                            $icon_svg      = $button['icon_svg'];
                            $icon_align    = $button['icon_align'];
                            if ( ! $button_link ) continue;
                            $url    = $button_link['url'];
                            $title  = $button_link['title'];
                            $target = $button_link['target'] ?: '_self';
                            $btn_align_class = ( $icon_align === 'left' ) ? ' flex-row-reverse' : '';
                            ?>
                            <div class="position-relative flex">
                                <a href="<?php echo esc_url( $url ); ?>"
                                   role="button"
                                   tabindex="0"
                                   target="<?php echo esc_attr( $target ); ?>"
                                   aria-label="<?php echo esc_attr( $title ); ?>"
                                   title="<?php echo esc_attr( $title ); ?>"
                                   class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center<?php echo esc_attr( $btn_align_class ); ?>">
                                    <?php echo esc_html( $title ); ?>
                                    <?php if ( $button_action === 'is_external' ) : ?>
                                        <span class="external-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_download' ) : ?>
                                        <span class="download-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364"/><path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_email' ) : ?>
                                        <span class="email-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_user' ) : ?>
                                        <span class="user-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" role="img" aria-label="User"><path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'custom' && $icon_svg ) :
                                        $svg_path = get_attached_file( $icon_svg['ID'] );
                                        if ( file_exists( $svg_path ) ) :
                                            $svg_content = file_get_contents( $svg_path );
                                            $svg_content = str_replace( '<svg', '<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"', $svg_content );
                                            echo $svg_content;
                                        endif;
                                    endif; ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php $cta_html = ob_get_clean();
                endif;

                // Render order based on layout
                switch ( $top_bar_layout ) {
                    case 'menu-only':
                    case 'menu-center':
                        echo $menu_html;
                        break;
                    case 'cta-only':
                        echo $cta_html;
                        break;
                    case 'cta-left-menu-right':
                        echo $cta_html;
                        echo $menu_html;
                        break;
                    case 'menu-left-cta-right':
                    default:
                        echo $menu_html;
                        echo $cta_html;
                        break;
                }
                ?>

            </div>
        </div>
        <?php ob_end_flush();
    endif; ?>

   
    <div class="header-wrap <?php echo esc_attr( $header_container_class ); ?>">
        <div class="main-header flex items-center">
            <?php
            $layout_templates = [
                'logo-left-menu-right'   => 'header-logo-left-menu-right',
                'logo-center-menu-below' => 'header-logo-center-menu-below',
                'logo-right-menu-left'   => 'header-logo-right-menu-left',
            ];
            $template_slug = $layout_templates[ $header_layout ] ?? 'header-logo-left-menu-right';
            $template_path = get_template_directory() . '/template-parts/layout/headers-parts/' . $template_slug . '.php';

            if ( file_exists( $template_path ) ) {
                get_template_part( 'template-parts/layout/headers-parts/' . $template_slug );
            } else {
                echo '<!-- Header template not found: ' . esc_html( $template_slug ) . '.php -->';
                get_template_part( 'template-parts/layout/headers-parts/header-logo-left-menu-right' );
            }
            ?>
        </div>
    </div>    
    <div id="mobile-menu"
         class="mobile-menu fixed inset-0 bg-white text-foreground h-screen transform translate-x-full transition-transform duration-300 lg:hidden w-full z-[110]"
         aria-hidden="true"
         role="dialog"
         aria-modal="true"
         aria-label="Mobile navigation">

        <div class="flex justify-between items-center mobile-wrap">
            <div class="flex items-center site-logo">
                <?php
                $logo = get_field( 'branding', 'option' )['desktop_colored_logo'] ?? null;
                if ( $logo ) :
                    $logo_url = $logo['url'] ?? '';
                    $logo_alt = $logo['alt'] ?? get_bloginfo( 'name' ) . ' Logo';
                    ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
                       rel="home"
                       aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' Homepage' ); ?>"
                       <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
                        <img src="<?php echo esc_url( $logo_url ); ?>"
                             alt="<?php echo esc_attr( $logo_alt ); ?>"
                             <?php if ( ! empty( $logo_size_attrs['mobile_width'] ) )  echo 'width="'  . $logo_size_attrs['mobile_width']  . '"'; ?>
                             <?php if ( ! empty( $logo_size_attrs['mobile_height'] ) ) echo 'height="' . $logo_size_attrs['mobile_height'] . '"'; ?>
                             class="skip-lazy"
                             loading="eager" />
                    </a>
                <?php endif; ?>
            </div>

            <button id="mobile-menu-close"
                    class="text-foreground focus:outline-none focus-visible:outline-2 focus-visible:outline-primary"
                    type="button">
                <span class="sr-only">Close mobile menu</span>
                <svg class="h-7 w-10" xmlns="http://www.w3.org/2000/svg" width="33" height="33" viewBox="0 0 33 33" fill="none" aria-hidden="true">
                    <path d="M32.8248 3.12635L3.12635 32.8248L0 29.6985L29.6985 0L32.8248 3.12635Z" fill="currentColor"/>
                    <path d="M0.175165 3.12635L29.8736 32.8248L33 29.6985L3.30152 0L0.175165 3.12635Z" fill="currentColor"/>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col site-navigation py-[2rem]" aria-label="Mobile Navigation">
            <?php if ( get_field( 'header_mobile_menu', 'option' ) ) :
                wp_nav_menu( [
                    'menu'        => get_field( 'header_mobile_menu', 'option' ),
                    'theme_location' => 'menu-mobile',
                    'container'   => false,
                    'menu_class'  => 'flex flex-col space-y-4 w-full',
                ] );
            endif; ?>
        </nav>

        <?php // Mobile CTA
        if ( $show_cta ) :
            $add_mobile_buttons = get_field( 'add_mobile_buttons', 'option' );
            if ( $add_mobile_buttons ) :
                $buttons = get_field( 'use_different_mobile_buttons', 'option' )
                    ? get_field( 'header_buttons_mobile', 'option' )
                    : get_field( 'header_buttons_desktop', 'option' );
                if ( $buttons ) : ?>
                    <div class="wrap-btn flex flex-col flex-wrap gap-3 px-[49px] mb-6">
                        <?php foreach ( $buttons as $button ) :
                            $button_link   = $button['button'];
                            $button_size   = $button['button_size'];
                            $button_style  = $button['button_style'];
                            $button_action = $button['button_action'];
                            $icon_svg      = $button['icon_svg'];
                            $icon_align    = $button['icon_align'];
                            $btn_align_class = ( $icon_align === 'left' ) ? ' flex-row-reverse' : '';
                            if ( ! $button_link ) continue;
                            $url    = $button_link['url'];
                            $title  = $button_link['title'];
                            $target = $button_link['target'] ?: '_self';
                            ?>
                            <div class="position-relative flex">
                                <a href="<?php echo esc_url( $url ); ?>"
                                   role="button"
                                   tabindex="0"
                                   target="<?php echo esc_attr( $target ); ?>"
                                   aria-label="<?php echo esc_attr( $title ); ?>"
                                   title="<?php echo esc_attr( $title ); ?>"
                                   class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center<?php echo esc_attr( $btn_align_class ); ?>">
                                    <?php echo esc_html( $title ); ?>
                                    <?php if ( $button_action === 'is_external' ) : ?>
                                        <span class="external-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_download' ) : ?>
                                        <span class="download-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364"/><path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_email' ) : ?>
                                        <span class="email-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'is_user' ) : ?>
                                        <span class="user-link-icon link-icon ms-2" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" role="img" aria-label="User"><path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </span>
                                    <?php elseif ( $button_action === 'custom' && $icon_svg ) :
                                        $svg_path = get_attached_file( $icon_svg['ID'] );
                                        if ( file_exists( $svg_path ) ) :
                                            $svg_content = file_get_contents( $svg_path );
                                            $svg_content = str_replace( '<svg', '<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"', $svg_content );
                                            echo $svg_content;
                                        endif;
                                    endif; ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif;
            endif;
        endif; ?>

        <?php // Mobile Search
        if ( $show_search ) : ?>
            <div class="px-[49px] mb-6">
                <form role="search" method="get" class="search-form-mobile" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label for="search-field-mobile" class="sr-only">Search</label>
                    <input type="search"
                           id="search-field-mobile"
                           class="search-field-mobile"
                           placeholder="Search"
                           value="<?php echo get_search_query(); ?>"
                           name="s"
                           autocomplete="off">
                    <button type="submit" class="search-submit" aria-label="Submit search">
                        <span class="sr-only">Search</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none" aria-hidden="true">
                            <path d="M9.10767 0.75C13.4883 0.750241 17.0393 4.30195 17.0393 8.68262C17.0391 13.0631 13.4881 16.614 9.10767 16.6143C4.727 16.6143 1.17529 13.0632 1.17505 8.68262C1.17505 4.3018 4.72685 0.75 9.10767 0.75Z" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M9.10714 16.1242C13.2172 16.1242 16.549 12.7924 16.549 8.68234C16.549 4.57231 13.2172 1.24048 9.10714 1.24048C4.99712 1.24048 1.66528 4.57231 1.66528 8.68234C1.66528 12.7924 4.99712 16.1242 9.10714 16.1242Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"/>
                            <path d="M14.3164 13.8916L22 20.7663" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        <?php endif; ?>

    </div><!-- #mobile-menu -->

</header><!-- #masthead -->

<?php 
if ( $show_search ) : ?>
    <div class="search-popup" id="searchPopup" role="dialog" aria-label="Search" aria-hidden="true">
        <div class="search-popup-content container mx-auto">
            <div class="search-container w-full">
                <form role="search" method="get" class="search-form w-full" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label for="search-field" class="sr-only">Search for:</label>
                    <input type="search"
                           class="search-field"
                           id="search-field"
                           placeholder="Search"
                           value="<?php echo get_search_query(); ?>"
                           name="s"
                           autocomplete="off">
                    <button type="submit" class="search-submit" aria-label="Submit search">
                        <span class="sr-only">Search</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="33" height="35" viewBox="0 0 33 35" fill="none" aria-hidden="true">
                            <rect width="33" height="35" fill="var(--search-button-color)"/>
                            <path d="M10 17.2124H22.8571M22.8571 17.2124L16.8571 12M22.8571 17.2124L16.8571 22.2857" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php  ?>
<button class="scrollToTopBtn" title="Back To Top" aria-label="Scroll to top">
    <svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53" fill="none" aria-hidden="true">
        <g filter="url(#filter0_d_scroll)">
            <circle cx="29.5" cy="23.5" r="22.5" transform="rotate(-90 29.5 23.5)" fill="white"/>
            <path d="M30.2124 29.2858V16.4286M30.2124 16.4286L25 22.4286M30.2124 16.4286L35.2857 22.4286" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </g>
        <defs>
            <filter id="filter0_d_scroll" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                <feOffset dx="-3" dy="3"/>
                <feGaussianBlur stdDeviation="2"/>
                <feComposite in2="hardAlpha" operator="out"/>
                <feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
            </filter>
        </defs>
    </svg>
</button>