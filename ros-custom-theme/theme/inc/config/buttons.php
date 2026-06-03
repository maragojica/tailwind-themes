<?php
/**
 * Button Styles - Dynamic CSS Variables from ACF
 * 
 * Generates CSS variables for button sizing, spacing, colors, and border radius.
 * Colors are selected from Brand Colors ACF fields.
 * Typography for buttons is handled in inc/typography.php
 * 
 * Includes Primary, Secondary, and Tertiary button styles
 * with fill and outline variants plus border options for fill buttons
 */

// Only run if ACF is active
if (!function_exists('get_field')) {
    return;
}

function theme_dynamic_button_styles() {
    
    // ========== BORDER RADIUS MAP ==========
    $radius_map = array(
        'none' => '0px',
        'small' => '8px',
        'medium' => '12px',
        'large' => '16px',
        'xl' => '20px',
        '2xl' => '24px',
        'full' => '9999px'
    );
    
    // ========== LARGE BUTTONS ==========
    $btn_large_padding_y = get_field('btn_large_padding_y', 'option');
    $btn_large_padding_y = $btn_large_padding_y ? $btn_large_padding_y : '12px';
    
    $btn_large_padding_x = get_field('btn_large_padding_x', 'option');
    $btn_large_padding_x = $btn_large_padding_x ? $btn_large_padding_x : '20px';
    
    $btn_large_radius_style = get_field('btn_large_radius_style', 'option');
    $btn_large_radius_style = $btn_large_radius_style ? $btn_large_radius_style : '2xl';
    $btn_large_radius = isset($radius_map[$btn_large_radius_style]) ? $radius_map[$btn_large_radius_style] : '24px';
    
    // ========== MEDIUM BUTTONS ==========
    $btn_medium_padding_y = get_field('btn_medium_padding_y', 'option');
    $btn_medium_padding_y = $btn_medium_padding_y ? $btn_medium_padding_y : '8px';
    
    $btn_medium_padding_x = get_field('btn_medium_padding_x', 'option');
    $btn_medium_padding_x = $btn_medium_padding_x ? $btn_medium_padding_x : '16px';
    
    $btn_medium_radius_style = get_field('btn_medium_radius_style', 'option');
    $btn_medium_radius_style = $btn_medium_radius_style ? $btn_medium_radius_style : 'xl';
    $btn_medium_radius = isset($radius_map[$btn_medium_radius_style]) ? $radius_map[$btn_medium_radius_style] : '20px';
    
    // ========== SMALL BUTTONS ==========
    $btn_small_padding_y = get_field('btn_small_padding_y', 'option');
    $btn_small_padding_y = $btn_small_padding_y ? $btn_small_padding_y : '6px';
    
    $btn_small_padding_x = get_field('btn_small_padding_x', 'option');
    $btn_small_padding_x = $btn_small_padding_x ? $btn_small_padding_x : '12px';
    
    $btn_small_radius_style = get_field('btn_small_radius_style', 'option');
    $btn_small_radius_style = $btn_small_radius_style ? $btn_small_radius_style : 'large';
    $btn_small_radius = isset($radius_map[$btn_small_radius_style]) ? $radius_map[$btn_small_radius_style] : '16px';
    
    // ========== BORDER (Global outline border width) ==========
    $btn_outline_border_width = get_field('btn_outline_border_width', 'option');
    $btn_outline_border_width = $btn_outline_border_width ? $btn_outline_border_width : '2px';
    
    // ========== PRIMARY FILL BUTTON ==========
    $btn_primary_bg_color = get_field('btn_primary_bg_color', 'option');
    $btn_primary_bg_color = $btn_primary_bg_color ? $btn_primary_bg_color : 'primary';
    
    $btn_primary_bg_hover = get_field('btn_primary_bg_hover', 'option');
    $btn_primary_bg_hover = $btn_primary_bg_hover ? $btn_primary_bg_hover : 'primary-dark';
    
    $btn_primary_bg_active = get_field('btn_primary_bg_active', 'option');
    if($btn_primary_bg_active == "same-as-hover") {
        $btn_primary_bg_active = $btn_primary_bg_hover;
    }
    
    $btn_primary_text_color = get_field('btn_primary_text_color', 'option');
    $btn_primary_text_color = $btn_primary_text_color ? $btn_primary_text_color : 'quaternary-light';
    
    $btn_primary_text_hover = get_field('btn_primary_text_color_hover', 'option');
    $btn_primary_text_hover = $btn_primary_text_hover ? $btn_primary_text_hover : 'foreground-light';
    
    
    // Primary Fill Border Options
    $btn_primary_border_width = get_field('btn_primary_border_width', 'option');
    $btn_primary_border_color = get_field('btn_primary_border_color', 'option');
    $btn_primary_border_hover = get_field('btn_primary_border_hover', 'option');
    
    // ========== PRIMARY OUTLINE BUTTON ==========
    $btn_primary_outline_border_color = get_field('btn_primary_outline_border_color', 'option');
    $btn_primary_outline_border_color = $btn_primary_outline_border_color ? $btn_primary_outline_border_color : 'primary';
    
    $btn_primary_outline_border_hover = get_field('btn_primary_outline_border_hover', 'option');
    $btn_primary_outline_border_hover = $btn_primary_outline_border_hover ? $btn_primary_outline_border_hover : 'primary-dark';
    
    $btn_primary_outline_text_color = get_field('btn_primary_outline_text_color', 'option');
    $btn_primary_outline_text_color = $btn_primary_outline_text_color ? $btn_primary_outline_text_color : 'primary';
    
    $btn_primary_outline_text_hover = get_field('btn_primary_outline_text_color_hover', 'option');
    $btn_primary_outline_text_hover = $btn_primary_outline_text_hover ? $btn_primary_outline_text_hover : 'foreground-light';
    
    
    // Primary Outline Background Options
    $btn_primary_outline_bg_color = get_field('btn_primary_outline_bg_color', 'option');
    $btn_primary_outline_bg_hover = get_field('btn_primary_outline_bg_hover', 'option');
    $btn_primary_outline_bg_active = get_field('btn_primary_outline_bg_active', 'option');
    if($btn_primary_outline_bg_active == "same-as-hover") {
        $btn_primary_outline_bg_active = $btn_primary_outline_bg_hover;
    }
    
    // ========== SECONDARY FILL BUTTON ==========
    $btn_secondary_bg_color = get_field('btn_secondary_bg_color', 'option');
    $btn_secondary_bg_color = $btn_secondary_bg_color ? $btn_secondary_bg_color : 'quaternary';
    
    $btn_secondary_bg_hover = get_field('btn_secondary_bg_hover', 'option');
    $btn_secondary_bg_hover = $btn_secondary_bg_hover ? $btn_secondary_bg_hover : 'quaternary-dark';
    
    $btn_secondary_bg_active = get_field('btn_secondary_bg_active', 'option');
    
    if($btn_secondary_bg_active == "same-as-hover") {
        $btn_secondary_bg_active = $btn_secondary_bg_hover;
    }
    
    $btn_secondary_text_color = get_field('btn_secondary_text_color', 'option');
    $btn_secondary_text_color = $btn_secondary_text_color ? $btn_secondary_text_color : 'background';
    
    $btn_secondary_text_hover = get_field('btn_secondary_text_color_hover', 'option');
    $btn_secondary_text_hover = $btn_secondary_text_hover ? $btn_secondary_text_hover : 'background';
    
    
    // Secondary Fill Border Options
    $btn_secondary_border_width = get_field('btn_secondary_border_width', 'option');
    $btn_secondary_border_color = get_field('btn_secondary_border_color', 'option');
    $btn_secondary_border_hover = get_field('btn_secondary_border_hover', 'option');
    
    // ========== SECONDARY OUTLINE BUTTON ==========
    $btn_secondary_outline_border_color = get_field('btn_secondary_outline_border_color', 'option');
    $btn_secondary_outline_border_color = $btn_secondary_outline_border_color ? $btn_secondary_outline_border_color : 'quaternary';
    
    $btn_secondary_outline_border_hover = get_field('btn_secondary_outline_border_hover', 'option');
    $btn_secondary_outline_border_hover = $btn_secondary_outline_border_hover ? $btn_secondary_outline_border_hover : 'quaternary-dark';
    
    $btn_secondary_outline_text_color = get_field('btn_secondary_outline_text_color', 'option');
    $btn_secondary_outline_text_color = $btn_secondary_outline_text_color ? $btn_secondary_outline_text_color : 'quaternary';
    
    $btn_secondary_outline_text_hover = get_field('btn_secondary_outline_text_hover', 'option');
    $btn_secondary_outline_text_hover = $btn_secondary_outline_text_hover ? $btn_secondary_outline_text_hover : 'quaternary-light';    
    
    // Secondary Outline Background Options
    $btn_secondary_outline_bg_color = get_field('btn_secondary_outline_bg_color', 'option');
    $btn_secondary_outline_bg_hover = get_field('btn_secondary_outline_bg_hover', 'option');
    $btn_secondary_outline_bg_active = get_field('btn_secondary_outline_bg_active', 'option');  
    if($btn_secondary_outline_bg_active == "same-as-hover") {
        $btn_secondary_outline_bg_active = $btn_secondary_outline_bg_hover;
    }
    
    ?>
    <style id="theme-dynamic-button-styles">
        :root {
            /* ========== BUTTON SIZES ========== */
            --btn-large-padding-y: <?php echo esc_attr($btn_large_padding_y); ?>;
            --btn-large-padding-x: <?php echo esc_attr($btn_large_padding_x); ?>;
            --btn-large-radius: <?php echo esc_attr($btn_large_radius); ?>;
            
            --btn-medium-padding-y: <?php echo esc_attr($btn_medium_padding_y); ?>;
            --btn-medium-padding-x: <?php echo esc_attr($btn_medium_padding_x); ?>;
            --btn-medium-radius: <?php echo esc_attr($btn_medium_radius); ?>;
            
            --btn-small-padding-y: <?php echo esc_attr($btn_small_padding_y); ?>;
            --btn-small-padding-x: <?php echo esc_attr($btn_small_padding_x); ?>;
            --btn-small-radius: <?php echo esc_attr($btn_small_radius); ?>;
            
            /* ========== GLOBAL BORDER WIDTH ========== */
            --btn-outline-border-width: <?php echo esc_attr($btn_outline_border_width); ?>;
            
            /* ========== PRIMARY FILL BUTTON ========== */
            --btn-primary-bg: var(--wp--preset--color--<?php echo esc_attr($btn_primary_bg_color); ?>);
            <?php if ($btn_primary_bg_color): ?>
                --btn-primary-bg: <?php echo ($btn_primary_bg_color === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_bg_color) . ')'; ?>;
            <?php endif; ?>

            --btn-primary-bg-hover: var(--wp--preset--color--<?php echo esc_attr($btn_primary_bg_hover); ?>);
            <?php if ($btn_primary_bg_hover): ?>
                --btn-primary-bg-hover: <?php echo ($btn_primary_bg_hover === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_bg_hover) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_primary_bg_active): ?>
                --btn-primary-bg-active: <?php echo ($btn_primary_bg_active === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_bg_active) . ')'; ?>;
            <?php endif; ?>
            --btn-primary-text: var(--wp--preset--color--<?php echo esc_attr($btn_primary_text_color); ?>);
            --btn-primary-text-hover: var(--wp--preset--color--<?php echo esc_attr($btn_primary_text_hover); ?>);
            --btn-primary-border-width: <?php echo $btn_primary_border_width ? esc_attr($btn_primary_border_width) : 'none'; ?>;            
            --btn-primary-border-color: <?php echo $btn_primary_border_color ? 'var(--wp--preset--color--' . esc_attr($btn_primary_border_color) . ')' : 'transparent'; ?>;
            
            /* ========== PRIMARY OUTLINE BUTTON ========== */
            --btn-primary-outline-border: var(--wp--preset--color--<?php echo esc_attr($btn_primary_outline_border_color); ?>);
            --btn-primary-outline-border-hover: var(--wp--preset--color--<?php echo esc_attr($btn_primary_outline_border_hover); ?>);
            --btn-primary-outline-text: var(--wp--preset--color--<?php echo esc_attr($btn_primary_outline_text_color); ?>);
            --btn-primary-outline-text-hover: var(--wp--preset--color--<?php echo esc_attr($btn_primary_outline_text_hover); ?>);
            <?php if ($btn_primary_outline_bg_color): ?>
            --btn-primary-outline-bg: <?php echo ($btn_primary_outline_bg_color === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_outline_bg_color) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_primary_outline_bg_hover): ?>
            --btn-primary-outline-bg-hover: <?php echo ($btn_primary_outline_bg_hover === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_outline_bg_hover) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_primary_outline_bg_active): ?>
            --btn-primary-outline-bg-active: <?php echo ($btn_primary_outline_bg_active === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_primary_outline_bg_active) . ')'; ?>;
            <?php endif; ?>
            
            /* ========== SECONDARY FILL BUTTON ========== */
            --btn-secondary-bg: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_bg_color); ?>);
            <?php if ($btn_secondary_bg_color): ?>
                --btn-secondary-bg: <?php echo ($btn_secondary_bg_color === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_bg_color) . ')'; ?>;
            <?php endif; ?>
            --btn-secondary-bg-hover: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_bg_hover); ?>);
            <?php if ($btn_secondary_bg_hover): ?>
                --btn-secondary-bg-hover: <?php echo ($btn_secondary_bg_hover === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_bg_hover) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_secondary_bg_active): ?>
                --btn-secondary-bg-active: <?php echo ($btn_secondary_bg_active === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_bg_active) . ')'; ?>;
            <?php endif; ?>
            --btn-secondary-text: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_text_color); ?>);
            --btn-secondary-text-hover: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_text_hover); ?>);
           --btn-secondary-border-width: <?php echo $btn_secondary_border_width ? esc_attr($btn_secondary_border_width) : 'none'; ?>;
            --btn-secondary-border-color: <?php echo $btn_secondary_border_color ? 'var(--wp--preset--color--' . esc_attr($btn_secondary_border_color) . ')' : 'transparent'; ?>;
            <?php if ($btn_secondary_border_hover): ?>
            --btn-secondary-border-hover: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_border_hover); ?>);
            <?php endif; ?>
            
            /* ========== SECONDARY OUTLINE BUTTON ========== */
            --btn-secondary-outline-border: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_outline_border_color); ?>);
            --btn-secondary-outline-border-hover: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_outline_border_hover); ?>);
            --btn-secondary-outline-text: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_outline_text_color); ?>);
            --btn-secondary-outline-text-hover: var(--wp--preset--color--<?php echo esc_attr($btn_secondary_outline_text_hover); ?>);
            <?php if ($btn_secondary_outline_bg_color): ?>
            --btn-secondary-outline-bg: <?php echo ($btn_secondary_outline_bg_color === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_outline_bg_color) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_secondary_outline_bg_hover): ?>
            --btn-secondary-outline-bg-hover: <?php echo ($btn_secondary_outline_bg_hover === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_outline_bg_hover) . ')'; ?>;
            <?php endif; ?>
            <?php if ($btn_secondary_outline_bg_active): ?>
            --btn-secondary-outline-bg-active: <?php echo ($btn_secondary_outline_bg_active === 'transparent') ? 'transparent' : 'var(--wp--preset--color--' . esc_attr($btn_secondary_outline_bg_active) . ')'; ?>;
            <?php endif; ?> 
          
        }
    </style>
    <?php
}
// CRITICAL: Load AFTER brand colors (priority 5) - using priority 10
add_action('wp_head', 'theme_dynamic_button_styles', 10);

/**
 * Button Styles - Block Editor (Gutenberg)
 * Same variables for the WordPress editor
 */
function theme_dynamic_button_styles_admin() {
    // Only run if ACF is active
    if (!function_exists('get_field')) {
        return;
    }
    
    // Same code as above but for admin
    theme_dynamic_button_styles();
}
add_action('admin_head', 'theme_dynamic_button_styles_admin', 10);