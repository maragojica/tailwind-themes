<?php
/**
 * Typography - Dynamic CSS Variables from ACF
 * 
 * Generates CSS variables for all typography including:
 * - Button text styling
 * - Headings (H1-H6)
 * - Body text and paragraphs
 * - Lists (UL/OL)
 * - Eyebrow
 * - Menu
 */

function theme_dynamic_typography() {
    
    // ========== BUTTON TYPOGRAPHY ==========
    $btn_font_weight = get_field('btn_font_weight', 'option') ?: '700';
    $btn_text_transform = get_field('btn_text_transform', 'option') ?: 'capitalize';
    $btn_line_height = get_field('btn_line_height', 'option') ?: '1.4';
    $btn_hover_decoration = get_field('btn_hover_decoration', 'option') ?: 'underline';
    $btn_font_size_desktop = get_field('btn_font_size_desktop', 'option') ?: '16px';
    $btn_font_size_mobile = get_field('btn_font_size_mobile', 'option') ?: '14px';
    $btn_tracking_desktop = get_field('btn_tracking_desktop', 'option') ?: '0.32px';
    $btn_tracking_mobile = get_field('btn_tracking_mobile', 'option') ?: '0.28px';
    
    // ========== H1 HEADING ==========
    $h1_font_size_mobile = get_field('h1_font_size_mobile', 'option') ?: '36px';
    $h1_font_size_desktop = get_field('h1_font_size_desktop', 'option') ?: '40px';
    $h1_font_weight = get_field('h1_font_weight', 'option') ?: '500';
    $h1_line_height = get_field('h1_line_height', 'option') ?: '1.2';
    $h1_tracking_mobile = get_field('h1_tracking_mobile', 'option') ?: '0.72px';
    $h1_tracking_desktop = get_field('h1_tracking_desktop', 'option') ?: '0.8px';
    
    // ========== H2 HEADING ==========
    $h2_font_size_mobile = get_field('h2_font_size_mobile', 'option') ?: '28px';
    $h2_font_size_desktop = get_field('h2_font_size_desktop', 'option') ?: '32px';
    $h2_font_weight = get_field('h2_font_weight', 'option') ?: '500';
    $h2_line_height = get_field('h2_line_height', 'option') ?: '1.2';
    $h2_tracking_mobile = get_field('h2_tracking_mobile', 'option') ?: '0.56px';
    $h2_tracking_desktop = get_field('h2_tracking_desktop', 'option') ?: '0.64px';
    
    // ========== H3 HEADING ==========
    $h3_font_size_mobile = get_field('h3_font_size_mobile', 'option') ?: '24px';
    $h3_font_size_desktop = get_field('h3_font_size_desktop', 'option') ?: '28px';
    $h3_font_weight = get_field('h3_font_weight', 'option') ?: '500';
    $h3_line_height = get_field('h3_line_height', 'option') ?: '1.3';
    $h3_tracking_mobile = get_field('h3_tracking_mobile', 'option') ?: '0.48px';
    $h3_tracking_desktop = get_field('h3_tracking_desktop', 'option') ?: '0.56px';
    
    // ========== H4 HEADING ==========
    $h4_font_size_mobile = get_field('h4_font_size_mobile', 'option') ?: '20px';
    $h4_font_size_desktop = get_field('h4_font_size_desktop', 'option') ?: '24px';
    $h4_font_weight = get_field('h4_font_weight', 'option') ?: '500';
    $h4_line_height = get_field('h4_line_height', 'option') ?: '1.4';
    $h4_tracking_mobile = get_field('h4_tracking_mobile', 'option') ?: '0.4px';
    $h4_tracking_desktop = get_field('h4_tracking_desktop', 'option') ?: '0.48px';
    
    // ========== H5 HEADING ==========
    $h5_font_size_mobile = get_field('h5_font_size_mobile', 'option') ?: '18px';
    $h5_font_size_desktop = get_field('h5_font_size_desktop', 'option') ?: '20px';
    $h5_font_weight = get_field('h5_font_weight', 'option') ?: '500';
    $h5_line_height = get_field('h5_line_height', 'option') ?: '1.4';
    $h5_tracking_mobile = get_field('h5_tracking_mobile', 'option') ?: '0.36px';
    $h5_tracking_desktop = get_field('h5_tracking_desktop', 'option') ?: '0.4px';
    
    // ========== H6 HEADING ==========
    $h6_font_size_mobile = get_field('h6_font_size_mobile', 'option') ?: '16px';
    $h6_font_size_desktop = get_field('h6_font_size_desktop', 'option') ?: '18px';
    $h6_font_weight = get_field('h6_font_weight', 'option') ?: '500';
    $h6_line_height = get_field('h6_line_height', 'option') ?: '1.5';
    $h6_tracking_mobile = get_field('h6_tracking_mobile', 'option') ?: '0.32px';
    $h6_tracking_desktop = get_field('h6_tracking_desktop', 'option') ?: '0.36px';
    
    // ========== BODY TEXT ==========
    $body_font_size = get_field('body_font_size', 'option') ?: '16px';
    $body_font_size_mobile = get_field('body_font_size_mobile', 'option') ?: '14px';
    $body_font_weight = get_field('body_font_weight', 'option') ?: '400';
    $body_line_height = get_field('body_line_height', 'option') ?: '1.6';
    $body_line_height_mobile = get_field('body_line_height_mobile', 'option') ?: '1.5';
    $body_tracking = get_field('body_tracking', 'option') ?: '0.32px';
    $body_tracking_mobile = get_field('body_tracking_mobile', 'option') ?: '0.28px';
    
    // ========== TEXT SIZES ==========
    $text_small_size = get_field('text_small_size', 'option') ?: '14px';
    $text_small_size_mobile = get_field('text_small_size_mobile', 'option') ?: '12px';
    $text_small_font_weight = get_field('text_small_font_weight', 'option') ?: '400';
    $text_small_line_height = get_field('text_small_line_height', 'option') ?: '1.4';
    $text_small_line_height_mobile = get_field('text_small_line_height_mobile', 'option') ?: '1.2';
    $text_small_tracking = get_field('text_small_tracking', 'option') ?: '0.28px';
    $text_small_tracking_mobile = get_field('text_small_tracking_mobile', 'option') ?: '0.22px';

    $text_large_size = get_field('text_large_size', 'option') ?: '22px';
    $text_large_size_mobile = get_field('text_large_size_mobile', 'option') ?: '20px';
    $text_large_font_weight = get_field('text_large_font_weight', 'option') ?: '400';
    $text_large_line_height = get_field('text_large_line_height', 'option') ?: '1.5';
    $text_large_line_height_mobile = get_field('text_large_line_height_mobile', 'option') ?: '1.3';
    $text_large_tracking = get_field('text_large_tracking', 'option') ?: '0.36px';
    $text_large_tracking_mobile = get_field('text_large_tracking_mobile', 'option') ?: '0.32px';
    
    // ========== LISTS ==========    
    $list_item_spacing = get_field('list_item_spacing', 'option') ?: '0.5rem';
    $list_indent = get_field('list_indent', 'option') ?: '1.5rem';

    // ===========EYEBROW ==========
    $eyebrow_font_size_mobile = get_field('eyebrow_font_size_mobile', 'option') ?: '12px';
    $eyebrow_font_size_desktop = get_field('eyebrow_font_size_desktop', 'option') ?: '14px';
    $eyebrow_font_weight = get_field('eyebrow_font_weight', 'option') ?: '700';
    $eyebrow_line_height = get_field('eyebrow_line_height', 'option') ?: '1.6';
    $eyebrow_line_height_mobile = get_field('eyebrow_line_height_mobile', 'option') ?: '1';
    $eyebrow_tracking_mobile = get_field('eyebrow_tracking_mobile', 'option') ?: '0.76px';
    $eyebrow_tracking_desktop = get_field('eyebrow_tracking_desktop', 'option') ?: '0.96px';
    $eyebrow_text_transform = get_field('eyebrow_text_transform', 'option') ?: 'uppercase';

    //=========== BREADCRUMBS ==========
    $breadcrumbs_font_size_mobile = get_field('breadcrumbs_font_size_mobile', 'option') ?: '12px';
    $breadcrumbs_font_size_desktop = get_field('breadcrumbs_font_size_desktop', 'option') ?: '16px';
    $breadcrumbs_font_weight = get_field('breadcrumbs_font_weight', 'option') ?: '700';
    $breadcrumbs_line_height = get_field('breadcrumbs_line_height', 'option') ?: '1.6';
    $breadcrumbs_line_height_mobile = get_field('breadcrumbs_line_height_mobile', 'option') ?: '1';
    $breadcrumbs_tracking_mobile = get_field('breadcrumbs_tracking_mobile', 'option') ?: '0.20px';
    $breadcrumbs_tracking_desktop = get_field('breadcrumbs_tracking_desktop', 'option') ?: '0.24px';
    $breadcrumbs_text_transform = get_field('breadcrumbs_text_transform', 'option') ?: 'capitalize';
    $breadcrumbs_text_color = get_field('text_color_breadcrumbs', 'option') ?: 'foreground';
    $breadcrumbs_text_color_hover = get_field('text_color_breadcrumbs_hover', 'option') ?: 'action-ada';

        // Button Typography
    $btn_font_weight = get_field('btn_font_weight', 'option') ?: '700';
    $btn_text_transform = get_field('btn_text_transform', 'option') ?: 'capitalize';
    $btn_line_height = get_field('btn_line_height', 'option') ?: '1.4';
    $btn_hover_decoration = get_field('btn_hover_decoration', 'option') ?: 'underline';
    $btn_font_size_desktop = get_field('btn_font_size_desktop', 'option') ?: '16px';
    $btn_font_size_mobile = get_field('btn_font_size_mobile', 'option') ?: '14px';
    $btn_tracking_desktop = get_field('btn_tracking_desktop', 'option') ?: '0.32px';
    $btn_tracking_mobile = get_field('btn_tracking_mobile', 'option') ?: '0.28px';   

    //MENU
   //-- Desktop Main Menu Typography
    $desktop_font_size = get_field('desktop_menu_font_size', 'option') ?: 16;
    $desktop_font_weight = get_field('desktop_menu_font_weight', 'option') ?: '400';
    $desktop_text_transform = get_field('desktop_menu_text_transform', 'option') ?: 'none';
    $desktop_letter_spacing = get_field('desktop_menu_letter_spacing', 'option') ?: '0';
    $desktop_submenu_arrow_width = get_field('desktop_submenu_arrow_width', 'option') ?: 10;
    $desktop_submenu_arrow_height = get_field('desktop_submenu_arrow_height', 'option') ?: 6;
    $desktop_add_submenu_shadow = get_field('desktop_add_submenu_shadow', 'option');
    
    //-- Desktop Submenu Typography
    $submenu_same = get_field('submenu_use_same_as_main', 'option');
    if ($submenu_same) {
        $submenu_font_size = $desktop_font_size;
        $submenu_font_weight = $desktop_font_weight;
        $submenu_text_transform = $desktop_text_transform;
        $submenu_letter_spacing = $desktop_letter_spacing;
    } else {
        $submenu_font_size = get_field('submenu_font_size', 'option') ?: 14;
        $submenu_font_weight = get_field('submenu_font_weight', 'option') ?: '400';
        $submenu_text_transform = get_field('submenu_text_transform', 'option') ?: 'none';
        $submenu_letter_spacing = get_field('submenu_letter_spacing', 'option') ?: '0';
    }
    
    //-- Top Header Menu Typography
    $top_menu_same = get_field('top_menu_use_same_as_main', 'option');
    if ($top_menu_same) {
        $top_font_size = $desktop_font_size;
        $top_font_weight = $desktop_font_weight;
        $top_text_transform = $desktop_text_transform;
        $top_letter_spacing = $desktop_letter_spacing;
    } else {
        $top_font_size = get_field('top_menu_font_size', 'option') ?: 14;
        $top_font_weight = get_field('top_menu_font_weight', 'option') ?: '400';
        $top_text_transform = get_field('top_menu_text_transform', 'option') ?: 'none';
        $top_letter_spacing = get_field('top_menu_letter_spacing', 'option') ?: '0';
    }
    
    //-- Mobile Menu Typography
    $mobile_same = get_field('mobile_menu_use_same_as_desktop', 'option');
    if ($mobile_same) {
        $mobile_font_size = $desktop_font_size;
        $mobile_submenu_font_size = $submenu_font_size;
        $mobile_font_weight = $desktop_font_weight;
        $mobile_text_transform = $desktop_text_transform;
        $mobile_letter_spacing = $desktop_letter_spacing;
    } else {
        $mobile_font_size = get_field('mobile_menu_font_size', 'option') ?: 16;
        $mobile_submenu_font_size = get_field('mobile_submenu_font_size', 'option') ?: 14;
        $mobile_font_weight = get_field('mobile_menu_font_weight', 'option') ?: '400';
        $mobile_text_transform = get_field('mobile_menu_text_transform', 'option') ?: 'none';
        $mobile_letter_spacing = get_field('mobile_menu_letter_spacing', 'option') ?: '0';
    }
    $mobile_submenu_arrow_width = get_field('mobile_submenu_arrow_width', 'option') ?: 16;
    $mobile_submenu_arrow_height = get_field('mobile_submenu_arrow_height', 'option') ?: 9;
    $mobile_add_submenu_shadow = get_field('mobile_add_submenu_shadow', 'option');

    //-- Footer Menu Typography
    $footer_same = get_field('footer_menu_use_same_as_desktop', 'option');
    if ($footer_same) {
        $footer_font_size = $desktop_font_size;
        $footer_font_weight = $desktop_font_weight;
        $footer_text_transform = $desktop_text_transform;
        $footer_letter_spacing = $desktop_letter_spacing;
    } else {
        $footer_font_size = get_field('footer_menu_font_size', 'option') ?: 14;
        $footer_font_weight = get_field('footer_menu_font_weight', 'option') ?: '400';
        $footer_text_transform = get_field('footer_menu_text_transform', 'option') ?: 'none';
        $footer_letter_spacing = get_field('footer_menu_letter_spacing', 'option') ?: '0';
    }
    $footer_menu_title_font_size = get_field('footer_menu_title_font_size', 'option') ?: 16;
    $footer_menu_title_font_weight = get_field('footer_menu_title_font_weight', 'option') ?: '600';
    $footer_menu_title_text_transform = get_field('footer_menu_title_text_transform', 'option') ?: 'none';
    $footer_menu_title_letter_spacing = get_field('footer_menu_title_letter_spacing', 'option') ?: '0';

     //-- Footer Contact Typography
      $footer_contact_label_font_size = get_field('footer_contact_label_font_size', 'option') ?: 16;
      $footer_contact_label_font_weight = get_field('footer_contact_label_font_weight', 'option') ?: '700';
      $footer_contact_label_text_transform = get_field('footer_contact_label_text_transform', 'option') ?: 'uppercase';
      $footer_contact_label_letter_spacing = get_field('footer_contact_label_letter_spacing', 'option') ?: '0.96';

      $footer_contact_text_font_size = get_field('footer_contact_text_font_size', 'option') ?: 16;
      $footer_contact_text_font_weight = get_field('footer_contact_text_font_weight', 'option') ?: '400';
      $footer_contact_text_line_height = get_field('footer_contact_text_line_height', 'option') ?: '1.6';
      $footer_contact_text_transform = get_field('footer_contact_text_transform', 'option') ?: 'capitalize';
      $footer_contact_text_letter_spacing = get_field('footer_contact_text_letter_spacing', 'option') ?: '0.32';

       $contact_same_mobile = get_field('footer_menu_use_same_as_desktop_footer', 'option');
       if($contact_same_mobile) {
         $footer_font_size_mobile = $footer_font_size;
         $footer_letter_spacing_mobile = $footer_letter_spacing;
        $footer_menu_title_font_size_mobile = $footer_menu_title_font_size;
        $footer_menu_title_letter_spacing_mobile = $footer_menu_title_letter_spacing;

        $footer_contact_label_font_size_mobile = $footer_contact_label_font_size;
        $footer_contact_label_letter_spacing_mobile = $footer_contact_label_letter_spacing;

        $footer_contact_text_font_size_mobile = $footer_contact_text_font_size;
        $footer_contact_text_line_height_mobile = $footer_contact_text_line_height;
        $footer_contact_text_letter_spacing_mobile = $footer_contact_text_letter_spacing;
       } else {
        $footer_font_size_mobile = get_field('footer_menu_font_size_mobile', 'option') ?: 14;
        $footer_letter_spacing_mobile = get_field('footer_menu_letter_spacing_mobile', 'option') ?: '0';
        $footer_menu_title_font_size_mobile = get_field('footer_menu_title_font_size_mobile', 'option') ?: 18;
        $footer_menu_title_letter_spacing_mobile = get_field('footer_menu_title_letter_spacing_mobile', 'option') ?: '0';

        $footer_contact_label_font_size_mobile = get_field('footer_menu_font_size_mobile', 'option') ?: 14;
        $footer_contact_label_letter_spacing_mobile = get_field('footer_contact_label_letter_spacing_mobile', 'option') ?: '0.96';

        $footer_contact_text_font_size_mobile = get_field('footer_contact_text_font_size_mobile', 'option') ?: 16;
        $footer_contact_text_line_height_mobile = get_field('footer_contact_text_line_height_mobile', 'option') ?: '1.5';
        $footer_contact_text_letter_spacing_mobile = get_field('footer_contact_text_letter_spacing_mobile', 'option') ?: '0.32';
       }
    
    ?>
    <style id="theme-dynamic-typography">
        :root {        
            
            /* ========== H1 HEADING ========== */
            --h1-font-size-mobile: <?php echo esc_attr($h1_font_size_mobile); ?>;
            --h1-font-size-desktop: <?php echo esc_attr($h1_font_size_desktop); ?>;
            --h1-font-weight: <?php echo esc_attr($h1_font_weight); ?>;
            --h1-line-height: <?php echo esc_attr($h1_line_height); ?>;
            --h1-tracking-mobile: <?php echo esc_attr($h1_tracking_mobile); ?>;
            --h1-tracking-desktop: <?php echo esc_attr($h1_tracking_desktop); ?>;
            
            /* ========== H2 HEADING ========== */
            --h2-font-size-mobile: <?php echo esc_attr($h2_font_size_mobile); ?>;
            --h2-font-size-desktop: <?php echo esc_attr($h2_font_size_desktop); ?>;
            --h2-font-weight: <?php echo esc_attr($h2_font_weight); ?>;
            --h2-line-height: <?php echo esc_attr($h2_line_height); ?>;
            --h2-tracking-mobile: <?php echo esc_attr($h2_tracking_mobile); ?>;
            --h2-tracking-desktop: <?php echo esc_attr($h2_tracking_desktop); ?>;
            
            /* ========== H3 HEADING ========== */
            --h3-font-size-mobile: <?php echo esc_attr($h3_font_size_mobile); ?>;
            --h3-font-size-desktop: <?php echo esc_attr($h3_font_size_desktop); ?>;
            --h3-font-weight: <?php echo esc_attr($h3_font_weight); ?>;
            --h3-line-height: <?php echo esc_attr($h3_line_height); ?>;
            --h3-tracking-mobile: <?php echo esc_attr($h3_tracking_mobile); ?>;
            --h3-tracking-desktop: <?php echo esc_attr($h3_tracking_desktop); ?>;
            
            /* ========== H4 HEADING ========== */
            --h4-font-size-mobile: <?php echo esc_attr($h4_font_size_mobile); ?>;
            --h4-font-size-desktop: <?php echo esc_attr($h4_font_size_desktop); ?>;
            --h4-font-weight: <?php echo esc_attr($h4_font_weight); ?>;
            --h4-line-height: <?php echo esc_attr($h4_line_height); ?>;
            --h4-tracking-mobile: <?php echo esc_attr($h4_tracking_mobile); ?>;
            --h4-tracking-desktop: <?php echo esc_attr($h4_tracking_desktop); ?>;
            
            /* ========== H5 HEADING ========== */
            --h5-font-size-mobile: <?php echo esc_attr($h5_font_size_mobile); ?>;
            --h5-font-size-desktop: <?php echo esc_attr($h5_font_size_desktop); ?>;
            --h5-font-weight: <?php echo esc_attr($h5_font_weight); ?>;
            --h5-line-height: <?php echo esc_attr($h5_line_height); ?>;
            --h5-tracking-mobile: <?php echo esc_attr($h5_tracking_mobile); ?>;
            --h5-tracking-desktop: <?php echo esc_attr($h5_tracking_desktop); ?>;
            
            /* ========== H6 HEADING ========== */
            --h6-font-size-mobile: <?php echo esc_attr($h6_font_size_mobile); ?>;
            --h6-font-size-desktop: <?php echo esc_attr($h6_font_size_desktop); ?>;
            --h6-font-weight: <?php echo esc_attr($h6_font_weight); ?>;
            --h6-line-height: <?php echo esc_attr($h6_line_height); ?>;
            --h6-tracking-mobile: <?php echo esc_attr($h6_tracking_mobile); ?>;
            --h6-tracking-desktop: <?php echo esc_attr($h6_tracking_desktop); ?>;
            
            /* ========== BODY TEXT ========== */
            --body-font-size: <?php echo esc_attr($body_font_size); ?>;
            --body-font-size-mobile: <?php echo esc_attr($body_font_size_mobile); ?>;
            --body-font-weight: <?php echo esc_attr($body_font_weight); ?>;
            --body-line-height: <?php echo esc_attr($body_line_height); ?>;
            --body-line-height-mobile: <?php echo esc_attr($body_line_height_mobile); ?>;
            --body-tracking: <?php echo esc_attr($body_tracking); ?>;
            --body-tracking-mobile: <?php echo esc_attr($body_tracking_mobile); ?>;
            
            /* ========== TEXT SIZES ========== */
            --text-small-size: <?php echo esc_attr($text_small_size); ?>;
            --text-small-size-mobile: <?php echo esc_attr($text_small_size_mobile); ?>;
            --text-small-font-weight: <?php echo esc_attr($text_small_font_weight); ?>;
            --text-small-line-height: <?php echo esc_attr($text_small_line_height); ?>;
            --text-small-line-height-mobile: <?php echo esc_attr($text_small_line_height_mobile); ?>;
            --text-small-tracking: <?php echo esc_attr($text_small_tracking); ?>;
            --text-small-tracking-mobile: <?php echo esc_attr($text_small_tracking_mobile); ?>;

            --text-large-size: <?php echo esc_attr($text_large_size); ?>;            
            --text-large-size-mobile: <?php echo esc_attr($text_large_size_mobile); ?>;
            --text-large-font-weight: <?php echo esc_attr($text_large_font_weight); ?>;
            --text-large-line-height: <?php echo esc_attr($text_large_line_height); ?>;
            --text-large-line-height-mobile: <?php echo esc_attr($text_large_line_height_mobile); ?>;
            --text-large-tracking: <?php echo esc_attr($text_large_tracking); ?>;
            --text-large-tracking-mobile: <?php echo esc_attr($text_large_tracking_mobile); ?>;
            
            /* ========== LISTS ========== */           
            --list-item-spacing: <?php echo esc_attr($list_item_spacing); ?>;
            --list-indent: <?php echo esc_attr($list_indent); ?>;

            /* ========== EYEBROW ========== */
            --eyebrow-font-size-mobile: <?php echo esc_attr($eyebrow_font_size_mobile); ?>;
            --eyebrow-font-size-desktop: <?php echo esc_attr($eyebrow_font_size_desktop); ?>;
            --eyebrow-font-weight: <?php echo esc_attr($eyebrow_font_weight); ?>;
            --eyebrow-line-height: <?php echo esc_attr($eyebrow_line_height); ?>;
            --eyebrow-line-height-mobile: <?php echo esc_attr($eyebrow_line_height_mobile); ?>;
            --eyebrow-tracking-mobile: <?php echo esc_attr($eyebrow_tracking_mobile); ?>;
            --eyebrow-tracking-desktop: <?php echo esc_attr($eyebrow_tracking_desktop); ?>;
            --eyebrow-text-transform: <?php echo esc_attr($eyebrow_text_transform); ?>;

            /* ========== BREADCRUMBS ========== */
            --breadcrumbs-font-size-mobile: <?php echo esc_attr($breadcrumbs_font_size_mobile); ?>;
            --breadcrumbs-font-size-desktop: <?php echo esc_attr($breadcrumbs_font_size_desktop); ?>;
            --breadcrumbs-font-weight: <?php echo esc_attr($breadcrumbs_font_weight); ?>;
            --breadcrumbs-line-height: <?php echo esc_attr($breadcrumbs_line_height); ?>;
            --breadcrumbs-line-height-mobile: <?php echo esc_attr($breadcrumbs_line_height_mobile); ?>;
            --breadcrumbs-tracking-mobile: <?php echo esc_attr($breadcrumbs_tracking_mobile); ?>;
            --breadcrumbs-tracking-desktop: <?php echo esc_attr($breadcrumbs_tracking_desktop); ?>;
            --breadcrumbs-text-transform: <?php echo esc_attr($breadcrumbs_text_transform); ?>;
            --breadcrumbs-text-color: var(--wp--preset--color--<?php echo esc_attr($breadcrumbs_text_color); ?>);
            --breadcrumbs-text-color-hover: var(--wp--preset--color--<?php echo esc_attr($breadcrumbs_text_color_hover); ?>);           

            /** ============== BUTTONS =========*/
            --btn-font-weight: <?php echo esc_attr($btn_font_weight); ?>;
            --btn-text-transform: <?php echo esc_attr($btn_text_transform); ?>;
            --btn-line-height: <?php echo esc_attr($btn_line_height); ?>;
            --btn-hover-decoration: <?php echo $btn_hover_decoration === 'underline' ? 'underline' : 'none'; ?>;
            --btn-font-size-desktop: <?php echo esc_attr($btn_font_size_desktop); ?>;
            --btn-font-size-mobile: <?php echo esc_attr($btn_font_size_mobile); ?>;
            --btn-tracking-desktop: <?php echo esc_attr($btn_tracking_desktop); ?>;
            --btn-tracking-mobile: <?php echo esc_attr($btn_tracking_mobile); ?>;
            
           /*===================MENU ====================*/                     
             /* Desktop Main Menu Typography */
            --menu-desktop-font-size: <?php echo esc_attr($desktop_font_size); ?>px;
            --menu-desktop-font-weight: <?php echo esc_attr($desktop_font_weight); ?>;
            --menu-desktop-text-transform: <?php echo esc_attr($desktop_text_transform); ?>;
            --menu-desktop-letter-spacing: <?php echo esc_attr($desktop_letter_spacing); ?>px;
            --menu-desktop-arrow-width: <?php echo esc_attr($desktop_submenu_arrow_width); ?>px;
            --menu-desktop-arrow-height: <?php echo esc_attr($desktop_submenu_arrow_height); ?>px;
            --menu-desktop-add-submenu-shadow: <?php echo $desktop_add_submenu_shadow ? '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)' : 'none'; ?>;
            
            /* Desktop Submenu Typography */
            --menu-submenu-font-size: <?php echo esc_attr($submenu_font_size); ?>px;
            --menu-submenu-font-weight: <?php echo esc_attr($submenu_font_weight); ?>;
            --menu-submenu-text-transform: <?php echo esc_attr($submenu_text_transform); ?>;
            --menu-submenu-letter-spacing: <?php echo esc_attr($submenu_letter_spacing); ?>px;
            
            /* Top Header Menu Typography */
            --menu-top-font-size: <?php echo esc_attr($top_font_size); ?>px;
            --menu-top-font-weight: <?php echo esc_attr($top_font_weight); ?>;
            --menu-top-text-transform: <?php echo esc_attr($top_text_transform); ?>;
            --menu-top-letter-spacing: <?php echo esc_attr($top_letter_spacing); ?>px;
            
            /* Mobile Menu Typography */
            --menu-mobile-font-size: <?php echo esc_attr($mobile_font_size); ?>px;
            --menu-mobile-submenu-font-size: <?php echo esc_attr($mobile_submenu_font_size); ?>px;
            --menu-mobile-font-weight: <?php echo esc_attr($mobile_font_weight); ?>;
            --menu-mobile-text-transform: <?php echo esc_attr($mobile_text_transform); ?>;
            --menu-mobile-letter-spacing: <?php echo esc_attr($mobile_letter_spacing); ?>px;
            --menu-mobile-arrow-width: <?php echo esc_attr($mobile_submenu_arrow_width); ?>px;
            --menu-mobile-arrow-height: <?php echo esc_attr($mobile_submenu_arrow_height); ?>px;
            --menu-mobile-add-submenu-shadow: <?php echo $mobile_add_submenu_shadow ? '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)' : 'none'; ?>;
            
            /* Footer Menu Typography */
            --menu-footer-font-size: <?php echo esc_attr($footer_font_size); ?>px;
            --menu-footer-font-weight: <?php echo esc_attr($footer_font_weight); ?>;
            --menu-footer-text-transform: <?php echo esc_attr($footer_text_transform); ?>;
            --menu-footer-letter-spacing: <?php echo esc_attr($footer_letter_spacing); ?>px;

            --menu-footer-font-size-mobile: <?php echo esc_attr($footer_font_size_mobile); ?>px;
            --menu-footer-letter-spacing-mobile: <?php echo esc_attr($footer_letter_spacing_mobile); ?>px;

             /* Footer Menu Title Typography */
            --menu-footer-title-font-size: <?php echo esc_attr($footer_menu_title_font_size); ?>px;
            --menu-footer-title-font-weight: <?php echo esc_attr($footer_menu_title_font_weight); ?>;
            --menu-footer-title-text-transform: <?php echo esc_attr($footer_menu_title_text_transform); ?>;
            --menu-footer-title-letter-spacing: <?php echo esc_attr($footer_menu_title_letter_spacing); ?>px;

            --menu-footer-title-font-size-mobile: <?php echo esc_attr($footer_menu_title_font_size_mobile); ?>px;
            --menu-footer-title-letter-spacing-mobile: <?php echo esc_attr($footer_menu_title_letter_spacing_mobile); ?>px;

             /*===================FOOTER CONTACT ====================*/  
             --footer-contact-label-font-size: <?php echo esc_attr($footer_contact_label_font_size); ?>px;
             --footer-contact-label-font-weight: <?php echo esc_attr($footer_contact_label_font_weight); ?>;
             --footer-contact-label-text-transform: <?php echo esc_attr($footer_contact_label_text_transform); ?>;
             --footer-contact-label-letter-spacing: <?php echo esc_attr($footer_contact_label_letter_spacing); ?>px;

            --footer-contact-text-font-size: <?php echo esc_attr($footer_contact_text_font_size); ?>px;
            --footer-contact-text-font-weight: <?php echo esc_attr($footer_contact_text_font_weight); ?>;
            --footer-contact-text-line-height: <?php echo esc_attr($footer_contact_text_line_height); ?>;
            --footer-contact-text-transform: <?php echo esc_attr($footer_contact_text_transform); ?>;
            --footer-contact-text-letter-spacing: <?php echo esc_attr($footer_contact_text_letter_spacing); ?>px;

            --footer-contact-label-font-size-mobile: <?php echo esc_attr($footer_contact_label_font_size_mobile); ?>px;
            --footer-contact-label-letter-spacing-mobile: <?php echo esc_attr($footer_contact_label_letter_spacing_mobile); ?>px;

            --footer-contact-text-font-size-mobile: <?php echo esc_attr($footer_contact_text_font_size_mobile); ?>px;
            --footer-contact-text-line-height-mobile: <?php echo esc_attr($footer_contact_text_line_height_mobile); ?>;
            --footer-contact-text-letter-spacing-mobile: <?php echo esc_attr($footer_contact_text_letter_spacing_mobile); ?>px;

        }
        
    </style>
       <style id="menu-typography-variables">           
        
        /* Apply Top Header Menu Typography */
        .top-header-navigation a {
            font-size: var(--menu-top-font-size);
            font-weight: var(--menu-top-font-weight);
            text-transform: var(--menu-top-text-transform);
            letter-spacing: var(--menu-top-letter-spacing);
        }       
        
    </style>
    <?php
}
add_action('wp_head', 'theme_dynamic_typography', 8);


