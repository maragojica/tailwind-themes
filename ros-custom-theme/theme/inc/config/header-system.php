<?php
/**
 * Header System - Conditional Asset Loading
 * File: inc/header-system.php
 * 
 * Loads only the CSS/JS needed for the selected header layout
 * Generates dynamic CSS variables from ACF settings
 */

/**
 * Enqueue header assets conditionally
 */
function theme_header_system_assets() {
    $header_layout = get_field('header_layout', 'option') ?: 'logo-left-menu-right';
    $search_enabled = get_field('header_show_search', 'option');
    $header_sticky = get_field('header_sticky', 'option');

    // Inline header-base.css directly — eliminates a render-blocking request
    $base_css_path = get_template_directory() . '/css/headers/header-base.css';
    if (file_exists($base_css_path)) {
        wp_register_style('header-base-inline', false);
        wp_enqueue_style('header-base-inline');
        wp_add_inline_style('header-base-inline', file_get_contents($base_css_path));
    }

    // Layout CSS — load async (non-render-blocking)
    $layout_css_map = array(
        'logo-left-menu-right'   => 'header-logo-left-menu-right.css',
        'logo-center-menu-below' => 'header-logo-center-menu-below.css',
        'logo-center-menu-split'   => 'header-logo-center-menu-split.css',
    );

    if (isset($layout_css_map[$header_layout])) {
        $layout_css_path = get_template_directory() . '/css/headers/' . $layout_css_map[$header_layout];
        if (file_exists($layout_css_path)) {
            wp_register_style('header-layout-inline', false);
            wp_enqueue_style('header-layout-inline');
            wp_add_inline_style('header-layout-inline', file_get_contents($layout_css_path));
        }
    }

    if ($search_enabled) {
        $search_css_url = get_template_directory_uri() . '/css/headers/header-search.css';
        add_action('wp_head', function() use ($search_css_url) {
            echo '<link rel="preload" href="' . esc_url($search_css_url) . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
            echo '<noscript><link rel="stylesheet" href="' . esc_url($search_css_url) . '"></noscript>';
        }, 3);
    }

    // JS — always defer, never blocking
    wp_enqueue_script(
        'header-mobile-menu',
        get_template_directory_uri() . '/js/headers/mobile-menu.js',
        array(),
        '1.0.0',
        true  // Load in footer
    );

    if ($header_sticky) {
        wp_enqueue_script(
            'header-sticky',
            get_template_directory_uri() . '/js/headers/sticky-header.js',
            array(),
            '1.0.0',
            true
        );
    }

    if ($search_enabled) {
        wp_enqueue_script(
            'header-search',
            get_template_directory_uri() . '/js/headers/search.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'theme_header_system_assets');

/**
 * Generate dynamic header CSS variables from ACF
 */
function theme_header_dynamic_styles() {
    // Get spacing settings
    $padding_top_desktop = get_field('header_padding_top_desktop', 'option') ?: '24px';
    $padding_bottom_desktop = get_field('header_padding_bottom_desktop', 'option') ?: '24px';
    $padding_left_desktop = get_field('header_padding_left_desktop', 'option') ?: '39px';
    $padding_right_desktop = get_field('header_padding_right_desktop', 'option') ?: '39px';
    
    $padding_top_mobile = get_field('header_padding_top_mobile', 'option') ?: '22px';
    $padding_bottom_mobile = get_field('header_padding_bottom_mobile', 'option') ?: '22px';
    $padding_left_mobile = get_field('header_padding_left_mobile', 'option') ?: '22px';
    $padding_right_mobile = get_field('header_padding_right_mobile', 'option') ?: '22px';

    $navigations_paddings = get_field('navigations_paddings', 'option') ?: '46px';
    $navigation_menu_item = get_field('navigation_menu_item', 'option') ?: '35px';
    $submenu_vertical_padding = get_field('submenu_vertical_padding', 'option') ?: '34px';
    $submenu_horizontal_padding = get_field('submenu_horizontal_padding', 'option') ?: '29px';
    $submenu_items_gap = get_field('submenu_items_gap', 'option') ?: '20px';
    $submenu_items_gap_mobile = get_field('submenu_items_gap_mobile', 'option') ?: '2px';

    $search_left_gap = get_field('search_left_gap', 'option') ?: '1.2rem';
    $search_cta_gap = get_field('search_cta_gap', 'option') ?: '50px';
    
    // Get search color settings
    $search_popup_bg = get_field('search_popup_bg', 'option') ?: 'tertiary-light';
    $search_field_border = get_field('search_field_border', 'option') ?: 'primary-light';
    $search_text_color = get_field('search_text_color', 'option') ?: 'primary';
    $search_text_color_hover = get_field('search_text_color_hover', 'option') ?: 'primary';
    $input_text_color = get_field('input_text_color', 'option') ?: 'primary';
    $search_button_color = get_field('search_button_color', 'option') ?: 'action';
    $search_button_color_hover = get_field('search_button_color_hover', 'option') ?: 'primary-dark';
    $search_button_bg = get_field('search_button_bg', 'option') ?: 'action';
    $search_button_bg_hover = get_field('search_button_bg_hover', 'option') ?: 'action';
    $search_button_color_mobile = get_field('search_button_color_mobile', 'option') ?: 'primary';
    $search_divider_color = get_field('search_divider_color', 'option') ?: 'primary';
    
   $search_popup_color = 'var(--wp--preset--color--' . $search_popup_bg . ')';
   $search_border_color = 'var(--wp--preset--color--' . $search_field_border . ')';
   $input_text = 'var(--wp--preset--color--' . $input_text_color . ')';
   $search_button_color = 'var(--wp--preset--color--' . $search_button_color . ')';
   $search_button_color_hover = 'var(--wp--preset--color--' . $search_button_color_hover . ')';
   $search_button_bg = 'var(--wp--preset--color--' . $search_button_bg . ')';
   $search_button_bg_hover = 'var(--wp--preset--color--' . $search_button_bg_hover . ')';
   $search_text = 'var(--wp--preset--color--' . $search_text_color . ')';
   $search_text_hover = 'var(--wp--preset--color--' . $search_text_color_hover . ')';
   $search_button_color_mobile = 'var(--wp--preset--color--' . $search_button_color_mobile . ')';
   $search_divider_color = 'var(--wp--preset--color--' . $search_divider_color . ')';
   $search_divider_margin = get_field('search_divider_margin', 'option') ?: '32px';

   // Top Bar Spacing
    $top_bar_pt     = get_field( 'top_bar_padding_top',    'option' ) ?: '8px';
    $top_bar_pb     = get_field( 'top_bar_padding_bottom', 'option' ) ?: '8px';
    $top_bar_pl     = get_field( 'top_bar_padding_left',   'option' ) ?: '39px';
    $top_bar_pr     = get_field( 'top_bar_padding_right',  'option' ) ?: '39px';
    
    $top_bar_pt_mob = get_field( 'top_bar_mobile_padding_top',    'option' ) ?: '6px';
    $top_bar_pb_mob = get_field( 'top_bar_mobile_padding_bottom', 'option' ) ?: '6px';
    $top_bar_pl_mob = get_field( 'top_bar_mobile_padding_left',   'option' ) ?: '22px';
    $top_bar_pr_mob = get_field( 'top_bar_mobile_padding_right',  'option' ) ?: '22px';

    $top_bar_gap    = get_field( 'top_bar_gap', 'option' ) ?: '40px';

    // Top Bar Colors
    $use_info_styles   = get_field( 'top_bar_use_info_styles', 'option' );
    $top_bar_text      = $use_info_styles
        ? ( get_field( 'menu_text_color',  'option' ) ?: 'primary' )
        : ( get_field( 'top_bar_text_color',  'option' ) ?: 'primary' );
    $top_bar_hover     = $use_info_styles
        ? ( get_field( 'menu_hover_color', 'option' ) ?: 'primary' )
        : ( get_field( 'top_bar_hover_color', 'option' ) ?: 'primary' );
    $top_bar_item_gap  = get_field( 'top_bar_item_gap', 'option' ) ?: '24px';
 
    // Top Bar Alignment
    $top_bar_align     = get_field( 'top_bar_align', 'option' ) ?: 'right';
    $top_bar_align_css = $top_bar_align === 'left' ? 'flex-start' : ( $top_bar_align === 'center' ? 'center' : 'flex-end' );
    
    ?>
    <style id="header-dynamic-styles">
        :root {
            /* Header Padding - Desktop */
            --header-padding-top-desktop: <?php echo esc_attr($padding_top_desktop); ?>;
            --header-padding-bottom-desktop: <?php echo esc_attr($padding_bottom_desktop); ?>;
            --header-padding-left-desktop: <?php echo esc_attr($padding_left_desktop); ?>;
            --header-padding-right-desktop: <?php echo esc_attr($padding_right_desktop); ?>;
            
            /* Header Padding - Mobile */
            --header-padding-top-mobile: <?php echo esc_attr($padding_top_mobile); ?>;
            --header-padding-bottom-mobile: <?php echo esc_attr($padding_bottom_mobile); ?>;
            --header-padding-left-mobile: <?php echo esc_attr($padding_left_mobile); ?>;
            --header-padding-right-mobile: <?php echo esc_attr($padding_right_mobile); ?>;

            /* Navigation Spacing */
            --navigation-padding: <?php echo esc_attr($navigations_paddings); ?>;
            --navigation-menu-item-gap: <?php echo esc_attr($navigation_menu_item); ?>;
            --submenu-vertical-padding: <?php echo esc_attr($submenu_vertical_padding); ?>;
            --submenu-horizontal-padding: <?php echo esc_attr($submenu_horizontal_padding); ?>;
            --submenu-items-gap: <?php echo esc_attr($submenu_items_gap); ?>;
            --submenu-items-gap-mobile: <?php echo esc_attr($submenu_items_gap_mobile); ?>;

            /* Search Spacing */
            --search-left-gap: <?php echo esc_attr($search_left_gap); ?>;
            --search-cta-gap: <?php echo esc_attr($search_cta_gap); ?>;
            
            /* Search Colors */
            --search-popup-bg: <?php echo $search_popup_color; ?>;
            --search-border-color: <?php echo $search_border_color; ?>;
            --search-text-color: <?php echo $search_text; ?>;
            --search-text-hover-color: <?php echo $search_text_hover; ?>;
            --search-input-color: <?php echo $input_text; ?>;
            --search-button-color: <?php echo $search_button_color; ?>;
            --search-button-color-hover: <?php echo $search_button_color_hover; ?>;
            --search-button-bg: <?php echo $search_button_bg; ?>;
            --search-button-bg-hover: <?php echo $search_button_bg_hover; ?>;
            --search-button-color-mobile: <?php echo $search_button_color_mobile; ?>;    
            --search-divider-color: <?php echo $search_divider_color; ?>;     
            --search-divider-margin: <?php echo esc_attr($search_divider_margin); ?>;

            /* Top Bar */
            --top-bar-pt: <?php echo esc_attr( $top_bar_pt ); ?>;
            --top-bar-pb: <?php echo esc_attr( $top_bar_pb ); ?>;
            --top-bar-pl: <?php echo esc_attr( $top_bar_pl ); ?>;
            --top-bar-pr: <?php echo esc_attr( $top_bar_pr ); ?>;
            --top-bar-pt-mob: <?php echo esc_attr( $top_bar_pt_mob ); ?>;
            --top-bar-pb-mob: <?php echo esc_attr( $top_bar_pb_mob ); ?>;
            --top-bar-pl-mob: <?php echo esc_attr( $top_bar_pl_mob ); ?>;
            --top-bar-pr-mob: <?php echo esc_attr( $top_bar_pr_mob ); ?>;
            --top-bar-gap: <?php echo esc_attr( $top_bar_gap ); ?>;
            --top-bar-text: var(--wp--preset--color--<?php echo esc_attr( $top_bar_text ); ?>);
            --top-bar-hover: var(--wp--preset--color--<?php echo esc_attr( $top_bar_hover ); ?>);
            --top-bar-item-gap: <?php echo esc_attr( $top_bar_item_gap ); ?>;
            --top-bar-align: <?php echo esc_attr( $top_bar_align_css ); ?>;
            }
    </style>
    <?php
}
add_action('wp_head', 'theme_header_dynamic_styles', 9);



/**
 * Populate $logo_size_attrs early so header templates can use it.
 */
function theme_init_logo_size_attrs() {
    global $logo_size_attrs;

    if ( ! empty( $logo_size_attrs ) ) return;

    $desktop_width  = get_field( 'logo_desktop_width',  'option' ) ?: 'auto';
    $desktop_height = get_field( 'logo_desktop_height', 'option' ) ?: 51;

    $mobile_same   = get_field( 'logo_mobile_same_as_desktop', 'option' );
    $mobile_width  = $mobile_same ? $desktop_width  : ( get_field( 'logo_mobile_width',  'option' ) ?: 'auto' );
    $mobile_height = $mobile_same ? $desktop_height : ( get_field( 'logo_mobile_height', 'option' ) ?: 38 );

    $logo_size_attrs = array(
        'desktop_width'  => ( $desktop_width  !== 'auto' ) ? (int) $desktop_width  : null,
        'desktop_height' => ( $desktop_height !== 'auto' ) ? (int) $desktop_height : null,
        'mobile_width'   => ( $mobile_width   !== 'auto' ) ? (int) $mobile_width   : null,
        'mobile_height'  => ( $mobile_height  !== 'auto' ) ? (int) $mobile_height  : null,
    );
}
add_action( 'wp', 'theme_init_logo_size_attrs' );

/**
 * Logo size variables
 */
function theme_logo_size_variables() {
    // Desktop Logo Size
    $desktop_height = get_field('logo_desktop_height', 'option') ?: 51;
    $desktop_width = get_field('logo_desktop_width', 'option') ?: 'auto';
    
    // Scrolled Logo Size
    $scrolled_same = get_field('logo_scrolled_same_as_desktop', 'option');
    if ($scrolled_same) {
        $scrolled_height = $desktop_height;
        $scrolled_width = $desktop_width;
    } else {
        $scrolled_height = get_field('logo_scrolled_height', 'option') ?: 40;
        $scrolled_width = get_field('logo_scrolled_width', 'option') ?: 'auto';
    }
    
    // Mobile Logo Size
    $mobile_same = get_field('logo_mobile_same_as_desktop', 'option');
    if ($mobile_same) {
        $mobile_height = $desktop_height;
        $mobile_width = $desktop_width;
    } else {
        $mobile_height = get_field('logo_mobile_height', 'option') ?: 38;
        $mobile_width = get_field('logo_mobile_width', 'option') ?: 'auto';
    }
    
    // Animation Settings
    $transition_speed = get_field('logo_transition_speed', 'option') ?: '0.3';
    $object_fit = get_field('logo_object_fit', 'option') ?: 'contain';
    
    // Convert to proper CSS values
    $desktop_width_css = ($desktop_width && $desktop_width !== 'auto') ? $desktop_width . 'px' : 'auto';
    $desktop_height_css = ($desktop_height && $desktop_height !== 'auto') ? $desktop_height . 'px' : 'auto';
    $scrolled_width_css = ($scrolled_width && $scrolled_width !== 'auto') ? $scrolled_width . 'px' : 'auto';
    $scrolled_height_css = ($scrolled_height && $scrolled_height !== 'auto') ? $scrolled_height . 'px' : 'auto';
    $mobile_width_css = ($mobile_width && $mobile_width !== 'auto') ? $mobile_width . 'px' : 'auto';
    $mobile_height_css = ($mobile_height && $mobile_height !== 'auto') ? $mobile_height . 'px' : 'auto';

   
    ?>
    <style id="logo-size-variables">
        :root {
            /* Desktop Logo Size */
            --logo-desktop-height: <?php echo esc_attr($desktop_height_css); ?>;
            --logo-desktop-width: <?php echo esc_attr($desktop_width_css); ?>;
            
            /* Scrolled Logo Size */
            --logo-scrolled-height: <?php echo esc_attr($scrolled_height_css); ?>;
            --logo-scrolled-width: <?php echo esc_attr($scrolled_width_css); ?>;
            
            /* Mobile Logo Size */
            --logo-mobile-height: <?php echo esc_attr($mobile_height_css); ?>;
            --logo-mobile-width: <?php echo esc_attr($mobile_width_css); ?>;
            
            /* Animation */
            --logo-transition: all <?php echo esc_attr($transition_speed); ?>s ease-in-out;
            --logo-object-fit: <?php echo esc_attr($object_fit); ?>;
        }        
        
    </style>
    <?php
}
add_action('wp_head', 'theme_logo_size_variables', 7);

/**
 * Generate Header Color CSS Variables * 
 */

function theme_header_color_variables() {
    // Desktop Header Background
    $header_bg = get_field('header_background_color', 'option') ?: 'transparent';
   
   if ($header_bg === 'transparent') {
        $header_bg_color = 'transparent';
    } else {
        $header_bg_color = 'var(--wp--preset--color--' . $header_bg . ')';
    }
    
    // Scrolled Header Background
    $scrolled_bg = get_field('header_scrolled_bg_color', 'option') ?: 'primary-light';
    
    if ($scrolled_bg === 'same-as-main') {
        $scrolled_bg_color = $header_bg_color;    
    } else {
        $scrolled_bg_color = 'var(--wp--preset--color--' . $scrolled_bg . ')';
    }
    
    // Desktop Menu Colors
    $menu_text = get_field('menu_text_color', 'option') ?: 'primary';
    $menu_text_color = 'var(--wp--preset--color--' . $menu_text . ')'; 
    
    $menu_hover = get_field('menu_hover_color', 'option') ?: 'primary';
    $menu_hover_color = 'var(--wp--preset--color--' . $menu_hover . ')';
    
    $menu_active = get_field('menu_active_color', 'option') ?: 'same-as-hover';
    $menu_active_color = ($menu_active === 'same-as-hover') 
        ? $menu_hover_color 
        : 'var(--wp--preset--color--' . $menu_active . ')';
    
    $menu_focus = get_field('menu_focus_color', 'option') ?: 'same-as-hover';
    $menu_focus_color = ($menu_focus === 'same-as-hover') 
        ? $menu_hover_color 
        : 'var(--wp--preset--color--' . $menu_focus . ')';
    
    $menu_underline = get_field('menu_underline_color', 'option') ?: 'same-as-hover';
    $menu_underline_color = ($menu_underline === 'same-as-hover') 
        ? $menu_hover_color 
        : 'var(--wp--preset--color--' . $menu_underline . ')';
    
    // Submenu Colors
    $submenu_bg = get_field('submenu_bg_color', 'option') ?: 'primary-light';
    $submenu_bg_color =  'var(--wp--preset--color--' . $submenu_bg . ')';

    $submenu_line_color = get_field('submenu_line_color', 'option') ?: 'same-as-main-underline';
    $submenu_line_color = ($submenu_line_color === 'same-as-main-underline') 
        ? $menu_underline_color 
        : 'var(--wp--preset--color--' . $submenu_line_color . ')';    
    
    $submenu_text = get_field('submenu_text_color', 'option') ?: 'same-as-main-menu';
    $submenu_text_color = ($submenu_text === 'same-as-main-menu') 
        ? $menu_text_color 
        : 'var(--wp--preset--color--' . $submenu_text . ')';
    
    $submenu_hover_text = get_field('submenu_hover_text', 'option') ?: 'same-as-main-hover';
    $submenu_hover_text_color = ($submenu_hover_text === 'same-as-main-hover') 
        ? $menu_hover_color 
        : 'var(--wp--preset--color--' . $submenu_hover_text . ')';
    
    $submenu_hover_bg = get_field('submenu_hover_bg', 'option') ?: 'primary-light';
    $submenu_hover_bg_color =  'var(--wp--preset--color--' . $submenu_hover_bg . ')';
    
    // Mobile Menu Colors
    $use_desktop_colors = get_field('mobile_use_desktop_colors', 'option');
    
    if ($use_desktop_colors) {
        // Use desktop colors for mobile
        $mobile_bg_color = $header_bg_color;
         $mobile_submenu_bg_color = $submenu_bg_color;
        $mobile_text_color = $menu_text_color;
        $mobile_active_color = $menu_active_color;
        $mobile_border_color = 'var(--wp--preset--color--primary-light)';
        $mobile_icon_color = $menu_text_color;
    } else {
        // Mobile-specific colors
        $mobile_bg = get_field('mobile_menu_bg', 'option') ?: 'primary-light';
        $mobile_bg_color =  'var(--wp--preset--color--' . $mobile_bg . ')';
        
        $mobile_bg_submenu = get_field('mobile_submenu_bg', 'option') ?: 'primary-light';
        $mobile_submenu_bg_color =  'var(--wp--preset--color--' . $mobile_bg_submenu . ')';

        $mobile_text = get_field('mobile_menu_text', 'option') ?: 'primary';
        $mobile_text_color =  'var(--wp--preset--color--' . $mobile_text . ')';
        
        $mobile_active = get_field('mobile_menu_active', 'option') ?: 'primary';
        $mobile_active_color = 'var(--wp--preset--color--' . $mobile_active . ')';
        
        $mobile_border = get_field('mobile_menu_border', 'option') ?: 'primary-light';
        $mobile_border_color = 'var(--wp--preset--color--' . $mobile_border . ')';
        
        $mobile_icon = get_field('mobile_icon_color', 'option') ?: 'primary';
        $mobile_icon_color = 'var(--wp--preset--color--' . $mobile_icon . ')';
    }
    
    ?>
    <style id="header-color-variables">
        :root {
            /* Header Background Colors */
            --header-bg: <?php echo $header_bg_color; ?>;
            --header-scrolled-bg: <?php echo $scrolled_bg_color; ?>;
            
            /* Desktop Menu Colors */
            --menu-text-color: <?php echo $menu_text_color; ?>;
            --menu-hover-color: <?php echo $menu_hover_color; ?>;
            --menu-active-color: <?php echo $menu_active_color; ?>;
            --menu-focus-color: <?php echo $menu_focus_color; ?>;
            --menu-underline-color: <?php echo $menu_underline_color; ?>;
            
            /* Submenu Colors */
            --submenu-bg: <?php echo $submenu_bg_color; ?>;
            --submenu-text-color: <?php echo $submenu_text_color; ?>;
            --submenu-hover-text: <?php echo $submenu_hover_text_color; ?>;
            --submenu-hover-bg: <?php echo $submenu_hover_bg_color; ?>;
            --submenu-line-color: <?php echo $submenu_line_color; ?>;
            
            /* Mobile Menu Colors */
            --mobile-menu-bg: <?php echo $mobile_bg_color; ?>;
            --mobile-menu-submenu-bg: <?php echo $mobile_submenu_bg_color; ?>;
            --mobile-menu-text: <?php echo $mobile_text_color; ?>;
            --mobile-menu-active: <?php echo $mobile_active_color; ?>;
            --mobile-menu-border: <?php echo $mobile_border_color; ?>;
            --mobile-icon-color: <?php echo $mobile_icon_color; ?>;
        }       
        
    </style>
    <?php
}
add_action('wp_head', 'theme_header_color_variables', 8);
/**
 * Get header layout class
 */
function theme_get_header_layout_class() {
    $header_layout = get_field('header_layout', 'option') ?: 'logo-left-menu-right';
    return 'header-layout-' . $header_layout;
}

/**
 * Get header container class
 */
function theme_get_header_container_class() {
    $container_type = get_field('header_container_type', 'option') ?: 'container';
    return 'header-container-type-' . $container_type;
}

/**
 * Get header menu alignment class
 */
function theme_get_header_menu_align_class() {
    $menu_position = get_field('header_menu_position', 'option') ?: 'right';
    return 'header-menu-align-' . $menu_position;
}

/**
 * Helper: Should search be displayed
 */
function theme_header_show_search() {
    return get_field('header_show_search', 'option');
}

/**
 * Helper: Should Info Menu be displayed
 */
function theme_header_show_info_menu() {
    return get_field('show_info_menu', 'option');
}

/**
 * Helper: Should CTA be displayed
 */
function theme_header_show_cta() {
    return get_field('header_show_cta', 'option');
}

/**
 * Helper: Should Search text be displayed
 */
function theme_header_show_search_text() {
    return get_field('show_search_text', 'option');
}

/**
 * Helper: Should Search divider be displayed
 */
function theme_header_show_search_divider() {
    return get_field('show_search_divider', 'option');
}

/**
 * Helper: Get search position relative to CTA
 */
function theme_header_search_position() {
    return get_field('search_position', 'option') ?: 'before-cta';
}

/**
 * Helper: Is sticky header enabled
 */
function theme_header_is_sticky() {
    return get_field('header_sticky', 'option');
}

/**
 * Helper: Is sticky header enabled: Hide Header on Scroll Down
 */
function theme_header_hide_down() {
    return get_field('hide_sticky_down', 'option');
}

/**
 * Cache theme_header_dynamic_styles output
 */
function theme_header_dynamic_styles_cached() {
    $cache_key = 'ros_header_dynamic_styles';
    $cached    = get_transient( $cache_key );

    if ( false !== $cached ) {
        echo $cached;
        return;
    }

    ob_start();
    theme_header_dynamic_styles();
    $output = ob_get_clean();

    set_transient( $cache_key, $output, 12 * HOUR_IN_SECONDS );
    echo $output;
}

/**
 * Cache theme_header_color_variables output
 */
function theme_header_color_variables_cached() {
    $cache_key = 'ros_header_color_variables';
    $cached    = get_transient( $cache_key );

    if ( false !== $cached ) {
        echo $cached;
        return;
    }

    ob_start();
    theme_header_color_variables();
    $output = ob_get_clean();

    set_transient( $cache_key, $output, 12 * HOUR_IN_SECONDS );
    echo $output;
}

/**
 * Cache theme_logo_size_variables output
 */
function theme_logo_size_variables_cached() {
    $cache_key = 'ros_logo_size_variables';
    $cached    = get_transient( $cache_key );

    if ( false !== $cached ) {
        echo $cached;
        return;
    }

    ob_start();
    theme_logo_size_variables();
    $output = ob_get_clean();

    set_transient( $cache_key, $output, 12 * HOUR_IN_SECONDS );
    echo $output;
}

/**
 * Swap the original hooks for the cached versions
 */
remove_action( 'wp_head', 'theme_header_dynamic_styles',  9 );
remove_action( 'wp_head', 'theme_header_color_variables', 8 );
remove_action( 'wp_head', 'theme_logo_size_variables',    7 );

add_action( 'wp_head', 'theme_header_dynamic_styles_cached',  9 );
add_action( 'wp_head', 'theme_header_color_variables_cached', 8 );
add_action( 'wp_head', 'theme_logo_size_variables_cached',    7 );

/**
 * Clear all 3 caches when Theme Options are saved in admin.
 * ACF fires 'acf/save_post' with post_id = 'options' for option pages.
 */
add_action( 'acf/save_post', function( $post_id ) {
    if ( 'options' === $post_id ) {
        delete_transient( 'ros_header_dynamic_styles' );
        delete_transient( 'ros_header_color_variables' );
        delete_transient( 'ros_logo_size_variables' );
    }
}, 20 );