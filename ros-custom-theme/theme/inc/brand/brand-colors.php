<?php
/**
 * Dynamic Brand Colors System
 * 
 * This file handles the generation of CSS variables from ACF color options.
 * These override the defaults in theme.json
 */

/**
 * Generate dynamic CSS variables from ACF color options
 */
function theme_dynamic_brand_colors() {
    // Define color mapping with fallbacks to theme.json defaults
    $color_map = array(
        // Primary colors
        'primary' => get_field('primary_color', 'option') ?: '#999999',
        'primary-light' => get_field('primary_light_color', 'option') ?: '#afafaf',
        'primary-dark' => get_field('primary_dark_color', 'option') ?: '#7f7f7f',
        
        // Secondary & Tertiary
        'secondary' => get_field('secondary_color', 'option') ?: '#767676',
        'tertiary' => get_field('tertiary_color', 'option') ?: '#545454',
        
        // Quaternary colors
        'quaternary' => get_field('quaternary_color', 'option') ?: '#d51920',
        'quaternary-light' => get_field('quaternary_light_color', 'option') ?: '#e01a5c',
        'quaternary-medium' => get_field('quaternary_medium_color', 'option') ?: '#a8143b',
        'quaternary-dark' => get_field('quaternary_dark_color', 'option') ?: '#720925',
        
        // Quinternary colors
        'quinternary' => get_field('quinternary_color', 'option') ?: '#f89928',
        'quinternary-light' => get_field('quinternary_light_color', 'option') ?: '#f9e127',
        'quinternary-medium' => get_field('quinternary_medium_color', 'option') ?: '#db8e23',
        'quinternary-dark' => get_field('quinternary_dark_color', 'option') ?: '#a57418',
        
        // Neutral colors
        'background' => get_field('background_color', 'option') ?: '#ffffff',
        'foreground' => get_field('foreground_color', 'option') ?: '#000000',
        'foreground-light' => get_field('foreground_light_color', 'option') ?: '#3f3f3f',
        'foreground-dark' => get_field('foreground_dark_color', 'option') ?: '#0a0a0a',
        'accent' => get_field('accent_color', 'option') ?: '#F5F0EE',

        // Actions colors
        'action' => get_field('action_color', 'option') ?: '#545454',       
        'action-ada' => get_field('action_ada_color', 'option') ?: '#333333',
    );
    
    // Start output with !important on EVERY color variable
    ?>
    <style id="theme-dynamic-brand-colors">
        :root {
            <?php foreach ($color_map as $slug => $color): ?>
            --wp--preset--color--<?php echo esc_attr($slug); ?>: <?php echo esc_attr($color); ?> !important;
            <?php endforeach; ?>
        }
    </style>
    <?php
}
add_action('wp_head', 'theme_dynamic_brand_colors', 5);

/**
 * Add the same CSS variables to the admin editor
 * This ensures the block editor shows the correct brand colors
 */
function theme_dynamic_brand_colors_admin() {
    // Same color map as frontend
    $color_map = array(
        'primary' => get_field('primary_color', 'option') ?: '#999999',
        'primary-light' => get_field('primary_light_color', 'option') ?: '#afafaf',
        'primary-dark' => get_field('primary_dark_color', 'option') ?: '#7f7f7f',
        'secondary' => get_field('secondary_color', 'option') ?: '#767676',
        'tertiary' => get_field('tertiary_color', 'option') ?: '#545454',
        'quaternary' => get_field('quaternary_color', 'option') ?: '#d51920',
        'quaternary-light' => get_field('quaternary_light_color', 'option') ?: '#e01a5c',
        'quaternary-medium' => get_field('quaternary_medium_color', 'option') ?: '#a8143b',
        'quaternary-dark' => get_field('quaternary_dark_color', 'option') ?: '#720925',
        'quinternary' => get_field('quinternary_color', 'option') ?: '#f89928',
        'quinternary-light' => get_field('quinternary_light_color', 'option') ?: '#f9e127',
        'quinternary-medium' => get_field('quinternary_medium_color', 'option') ?: '#db8e23',
        'quinternary-dark' => get_field('quinternary_dark_color', 'option') ?: '#a57418',
        'background' => get_field('background_color', 'option') ?: '#ffffff',
        'foreground' => get_field('foreground_color', 'option') ?: '#000000',
        'foreground-light' => get_field('foreground_light_color', 'option') ?: '#3f3f3f',
        'foreground-dark' => get_field('foreground_dark_color', 'option') ?: '#0a0a0a',
        'accent' => get_field('accent_color', 'option') ?: '#F5F0EE',
        'action' => get_field('action_color', 'option') ?: '#545454',
        'action-ada' => get_field('action_ada_color', 'option') ?: '#333333',
    );
    
    ?>
    <style id="theme-dynamic-brand-colors-admin">
        :root {
            <?php foreach ($color_map as $slug => $color): ?>
            --wp--preset--color--<?php echo esc_attr($slug); ?>: <?php echo esc_attr($color); ?> !important;
            <?php endforeach; ?>
        }
    </style>
    <?php
}
add_action('admin_head', 'theme_dynamic_brand_colors_admin', 5);

/**
 * Helper function to get a brand color
 * Usage: theme_get_brand_color('primary')
 */
function theme_get_brand_color($color_slug) {
    $color_map = array(
        'primary' => get_field('primary_color', 'option') ?: '#999999',
        'primary-light' => get_field('primary_light_color', 'option') ?: '#d9d8d8',
        'primary-dark' => get_field('primary_dark_color', 'option') ?: '#3a3a3a',
        'secondary' => get_field('secondary_color', 'option') ?: '#767676',
        'secondary-light' => get_field('secondary_light_color', 'option') ?: '#9b9b9b',
        'secondary-dark' => get_field('secondary_dark_color', 'option') ?: '#545454',
        'tertiary' => get_field('tertiary_color', 'option') ?: '#545454',
        'tertiary-light' => get_field('tertiary_light_color', 'option') ?: '#ffffff',
        'tertiary-dark' => get_field('tertiary_dark_color', 'option') ?: '#000000',
        'quaternary' => get_field('quaternary_color', 'option') ?: '#d51920',
        'quaternary-light' => get_field('quaternary_light_color', 'option') ?: '#e01a5c',
        'quaternary-dark' => get_field('quaternary_dark_color', 'option') ?: '#720925',
        'quinternary' => get_field('quinternary_color', 'option') ?: '#f89928',
        'quinternary-light' => get_field('quinternary_light_color', 'option') ?: '#f9e127',
        'quinternary-dark' => get_field('quinternary_dark_color', 'option') ?: '#a57418',       
    );
    
    return $color_map[$color_slug] ?? null;
}

/**
 * Add admin notice when colors are updated
 */
function theme_brand_colors_update_notice() {
    // Check if we're on the brand colors page and colors were just updated
    if (isset($_GET['page']) && $_GET['page'] === 'brand-colors' && isset($_GET['message']) && $_GET['message'] === 'updated') {
        ?>
        <div class="notice notice-info is-dismissible">
            <p><strong>Important:</strong> Brand colors updated! If you're using a caching plugin, please clear your cache to see the changes. If running Tailwind locally, run <code>npm run build</code> to regenerate CSS.</p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'theme_brand_colors_update_notice');


/**
 * Generate global typography & UI color assignments
 * Reads the color slug selected in admin and maps it to the existing CSS variable
 */
function theme_dynamic_color_assignments() {

    // Helper: converts a slug to the CSS variable reference
    $var = fn( $slug ) => 'var(--wp--preset--color--' . esc_attr( $slug ) . ')';

    //---Body BG---    
    $body_bg = get_field( 'body_bg_color', 'option' ) ?: 'quaternary-light';

    // --- Headings ---
    $h1 = get_field( 'h1_heading_color', 'option' ) ?: 'primary';
    $h2 = get_field( 'h2_heading_color', 'option' ) ?: 'primary';
    $h3 = get_field( 'h3_heading_color', 'option' ) ?: 'primary';
    $h4 = get_field( 'h4_heading_color', 'option' ) ?: 'primary';
    $h5 = get_field( 'h5_heading_color', 'option' ) ?: 'primary';
    $h6 = get_field( 'h6_heading_color', 'option' ) ?: 'primary';

    // --- Body text ---
    $body_text = get_field( 'text_color', 'option' ) ?: 'primary';
    $action_color = get_field( 'action_color', 'option' ) ?: 'tertiary';
    $action_ada_color = get_field( 'action_ada_color', 'option' ) ?: 'tertiary-dark';

    // --- Eyebrow / Subheadline ---
    $eyebrow = get_field( 'eyebrow_color', 'option' ) ?: 'primary';

    // --- Breadcrumbs ---
    $breadcrumb_default = get_field( 'text_color_breadcrumbs', 'option' ) ?: 'foreground';
    $breadcrumb_hover   = get_field( 'text_color_breadcrumbs_hover',   'option' ) ?: 'primary';
    $breadcrumb_active  = get_field( 'text_color_breadcrumbs_active',  'option' ) ?: 'primary';
    if($breadcrumb_active == "same-as-hover") {
        $breadcrumb_active = $breadcrumb_hover;
    }

    // --- Divider lines ---
    $top_line    = get_field( 'top_line_color',    'option' ) ?: 'primary';
    $bottom_line = get_field( 'bottom_line_color', 'option' ) ?: 'primary';

    // -- Media - Custom Videos ----
    $videos_color = get_field( 'videos_color', 'option' ) ?: 'quaternary';

    // --Cards - Custom block ----
    $card_title_color = get_field( 'card_title_color', 'option' ) ?: 'primary';
    $card_subtitle_color = get_field( 'card_subtitle_color', 'option' ) ?: 'primary';
    $card_text_color = get_field( 'card_text_color', 'option' ) ?: 'primary';
    $card_bg_color = get_field( 'card_bg_color', 'option' ) ?: 'primary-light';
    $card_bg_color_alternate = get_field( 'card_bg_color_alternate', 'option' ) ?: 'primary-dark';

     // --Single - Global Template ----
      $single_bg_color = get_field( 'single_bg_color', 'option' ) ?: 'same-as-body';
      if($single_bg_color == "same-as-body") {
          $single_bg_color = $body_bg;
      }
      $single_title_color = get_field( 'single_title_color', 'option' ) ?: 'same-as-mainh';
      if($single_title_color == "same-as-mainh") {
          $single_title_color = $h1;
      }
      $single_meta_color = get_field( 'single_meta_color', 'option' ) ?: 'quaternary';
      $single_content_color = get_field( 'single_content_color', 'option' ) ?: 'same-as-body';
      if($single_content_color == "same-as-body") {
          $single_content_color = $body_text;
      }

    ?>
    <style id="theme-dynamic-color-assignments">
        :root {
            /* Body colors tokens */
            --theme-color-body-bg: <?php echo $var( $body_bg ); ?>;
            --theme-color-body-text: <?php echo $var( $body_text ); ?>;
            --theme-color-action: <?php echo $var( $action_color ); ?>;
            --theme-color-action-ada: <?php echo $var( $action_ada_color ); ?>;


            /* Heading color tokens */
            --theme-color-h1: <?php echo $var( $h1 ); ?>;
            --theme-color-h2: <?php echo $var( $h2 ); ?>;
            --theme-color-h3: <?php echo $var( $h3 ); ?>;
            --theme-color-h4: <?php echo $var( $h4 ); ?>;
            --theme-color-h5: <?php echo $var( $h5 ); ?>;
            --theme-color-h6: <?php echo $var( $h6 ); ?>;

            /* Eyebrow / subheadline token */
            --theme-color-eyebrow: <?php echo $var( $eyebrow ); ?>;

            /* Breadcrumb tokens */
            --theme-color-breadcrumb:        <?php echo $var( $breadcrumb_default ); ?>;
            --theme-color-breadcrumb-hover:  <?php echo $var( $breadcrumb_hover ); ?>;
            --theme-color-breadcrumb-active: <?php echo $var( $breadcrumb_active ); ?>;

            /* Divider line tokens */
            --theme-color-top-line:    <?php echo $var( $top_line ); ?>;
            --theme-color-bottom-line: <?php echo $var( $bottom_line ); ?>;

            /* Videos - Custom block */
            --theme-color-videos: <?php echo $var( $videos_color ); ?>;

            /* Cards - Custom block */
            --theme-color-card-title: <?php echo $var( $card_title_color ); ?>;
            --theme-color-card-subtitle: <?php echo $var( $card_subtitle_color ); ?>;
            --theme-color-card-text: <?php echo $var( $card_text_color ); ?>;
            --theme-color-card-bg: <?php echo $var( $card_bg_color ); ?>;
            --theme-color-card-bg-alternate: <?php echo $var( $card_bg_color_alternate ); ?>;

            /* Single - Global Template */
            --theme-color-single-bg: <?php echo $var( $single_bg_color ); ?>;
            --theme-color-single-title: <?php echo $var( $single_title_color ); ?>;
            --theme-color-single-meta: <?php echo $var( $single_meta_color ); ?>;
            --theme-color-single-content: <?php echo $var( $single_content_color ); ?>;
        }
       
    </style>
    <?php
}
add_action( 'wp_head', 'theme_dynamic_color_assignments', 6 ); 

