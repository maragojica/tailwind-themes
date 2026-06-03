<?php
/**
 * Dynamic Components System
 * This file handles the generation of CSS variables from ACF component/block options.
 */

/**
 * Returns safe inline SVG markup for the FAQ accordion indicator icon.
 *
 * Priority: SVG Code field > SVG File upload > built-in fallback chevron.
 * Rotate mode always uses the single closed SVG.
 * SVG must use fill="currentColor" so --faq-icon-color-* vars apply.
 *
 * @param  string $state  'closed' | 'open'
 * @return string         SVG markup — pass through wp_kses() in the template
 */
if ( ! function_exists( 'faq_get_indicator_svg' ) ) {
    function faq_get_indicator_svg( string $state = 'closed' ): string {

        $style = get_field( 'faq_icon_style', 'option' ) ?: 'swap';

        // Rotate mode: single icon only — always use closed SVG
        if ( $style === 'rotate' ) {
            $state = 'closed';
        }

        $code_key = ( $state === 'open' ) ? 'faq_svg_open_code' : 'faq_svg_closed_code';
        $file_key = ( $state === 'open' ) ? 'faq_svg_open_file' : 'faq_svg_closed_file';

        // 1. SVG code field wins
        $svg = get_field( $code_key, 'option' );

        // 2. Fallback: uploaded SVG file
        if ( ! $svg ) {
            $file_url = get_field( $file_key, 'option' );
            if ( $file_url ) {
                $file_path = get_attached_file( attachment_url_to_postid( $file_url ) );
                if ( $file_path && file_exists( $file_path ) ) {
                    $svg = file_get_contents( $file_path );
                }
            }
        }

        // 3. Built-in fallback chevron
        if ( ! $svg ) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="10" viewBox="0 0 18 10" fill="none"><path d="M8.86367 3.01772L2.16167 9.63385C1.92272 9.86852 1.60118 10 1.26626 10C0.931342 10 0.609808 9.86852 0.37085 9.63385C0.25342 9.51856 0.160144 9.38102 0.0964695 9.22928C0.0327952 9.07753 0 8.91462 0 8.75006C0 8.58549 0.0327952 8.42258 0.0964695 8.27083C0.160144 8.11909 0.25342 7.98155 0.37085 7.86626L7.96826 0.366154C8.20722 0.131483 8.52875 0 8.86367 0C9.19859 0 9.52013 0.131483 9.75909 0.366154L17.3565 7.86587C17.4739 7.98116 17.5672 8.11869 17.6309 8.27044C17.6946 8.42218 17.7273 8.5851 17.7273 8.74966C17.7273 8.91422 17.6946 9.07714 17.6309 9.22888C17.5672 9.38063 17.4739 9.51816 17.3565 9.63345C17.1175 9.86812 16.796 9.99961 16.4611 9.99961C16.1262 9.99961 15.8046 9.86812 15.5657 9.63345L8.86367 3.01772Z" fill="currentColor"/></svg>';
        }

        // Inject ADA attributes — strip any existing ones first to avoid duplicates
        $svg = preg_replace( '/\s*(aria-hidden|focusable|role)\s*=\s*"[^"]*"/i', '', $svg );
        $svg = preg_replace( '/<svg\b/i', '<svg aria-hidden="true" focusable="false"', $svg );

        return $svg;
    }
}

/**
 * Generate Dynamic Component CSS Variables from ACF
 */
function theme_dynamic_component_variables() {

    // ─── Icon Card Block ─────────────────────────────────────────────────────
    $icon_size_small        = get_field('icon_size_small', 'option') ?: '32px';
    $icon_size_medium       = get_field('icon_size_medium', 'option') ?: '48px';
    $icon_size_large        = get_field('icon_size_large', 'option') ?: '64px';
    $icon_size_xlarge       = get_field('icon_size_xlarge', 'option') ?: '80px';

    $icon_wrapper_size_small   = get_field('icon_wrapper_size_small', 'option') ?: '60px';
    $icon_wrapper_size_medium  = get_field('icon_wrapper_size_medium', 'option') ?: '80px';
    $icon_wrapper_size_large   = get_field('icon_wrapper_size_large', 'option') ?: '100px';
    $icon_wrapper_size_xlarge  = get_field('icon_wrapper_size_xlarge', 'option') ?: '120px';

    $icon_border_radius     = get_field('icon_border_radius', 'option') ?: '12px';
    $icon_rounded     = get_field('icon_rounded', 'option') ?: '50%';
    $icon_padding           = get_field('icon_padding_wrapper', 'option') ?: '16px';
    $icon_gap               = get_field('icon_gap', 'option') ?: '20px';

    $card_icon_border    = get_field('card_icon_border', 'option') ?: '4px';
    $card_icon_border_color          = 'var(--wp--preset--color--' . esc_attr( get_field( 'card_icon_border_color',       'option' ) ?: 'primary' ) . ')';

    $stacked_padding_icon_card  = get_field('stacked_padding_icon_card', 'option') ?: '25px';
    $card_padding_icon_small    = get_field('card_padding_icon_small', 'option') ?: '20px';
    $card_padding_icon_medium   = get_field('card_padding_icon_medium', 'option') ?: '36px';
    $card_padding_icon_large    = get_field('card_padding_icon_large', 'option') ?: '45px';
    $card_padding_icon_mobile   = get_field('card_padding_icon_mobile', 'option') ?: '25px';

    $card_padding_media_small   = get_field('card_padding_media_small', 'option') ?: '20px';
    $card_padding_media_medium  = get_field('card_padding_media_medium', 'option') ?: '36px';
    $card_padding_media_large   = get_field('card_padding_media_large', 'option') ?: '40px';
    $card_padding_media_mobile  = get_field('card_padding_media_mobile', 'option') ?: '25px';

    // ─── Card Block (General) ────────────────────────────────────────────────
    $card_media_small           = get_field('card_media_small', 'option') ?: '13em';
    $card_media_medium          = get_field('card_media_medium', 'option') ?: '16em';
    $card_media_large           = get_field('card_media_large', 'option') ?: '23em';
    $card_media_border_radius   = get_field('card_media_border_radius', 'option') ?: '12px';

    // ─── FAQ Accordion Block ──────────────────────────────────────────────────
    $var = fn( $slug ) => 'var(--wp--preset--color--' . esc_attr( $slug ) . ')';

    
    $faq_color = function( string $preset_field, string $fallback_slug ) use ( $var ): string {
    $preset = get_field( $preset_field, 'option' ) ?: $fallback_slug;
    return $var( $preset );
};

    $faq_icon_style         = get_field( 'faq_icon_style',            'option' ) ?: 'swap';
    $faq_icon_size          = get_field( 'faq_icon_size',             'option' ) ?: '27px';
    $faq_icon_bg_radius     = get_field( 'faq_icon_bg_border_radius', 'option' ) ?: '8';
    $faq_icon_rotate_deg    = get_field( 'faq_icon_rotate_deg',       'option' ) ?: '180';
    $faq_icon_bg_enabled    = get_field( 'faq_icon_bg_enabled',       'option' );
    $faq_icon_bg_padding    = get_field( 'faq_icon_bg_padding',       'option' ) ?: '10px';
    
    $faq_icon_color_closed  = $faq_color( 'faq_icon_color_closed_preset',  'primary' );
    $faq_icon_color_open    = $faq_color( 'faq_icon_color_open_preset',    'primary' );
    $faq_icon_bg_color      = $faq_color( 'faq_icon_bg_color_preset',      'secondary' );
    $faq_icon_bg_hover      = $faq_color( 'faq_icon_bg_color_hover_preset','secondary-dark' );

    $faq_bg_enabled    = get_field( 'faq_bg_enabled',       'option' );
    $faq_bg_color_preset  = $faq_color( 'faq_bg_color_preset',  'accent' );
    $title_faq_color_preset  = $faq_color( 'title_accordion_color_preset',  'quaternary' );
    $text_faq_color_preset  = $faq_color( 'text_faq_color_preset',  'secondary-dark' );

    $faq_padding_x          = get_field( 'faq_padding_x',       'option' ) ?: '40px';
    $faq_padding_y          = get_field( 'faq_padding_y',       'option' ) ?: '25px';
    $faq_padding_mobile     = get_field( 'faq_padding_mobile',  'option' ) ?: '20px';
    $faq_item_gap           = get_field( 'faq_item_gap',        'option' ) ?: '10px';

    $faq_border_enabled    = get_field( 'faq_border_enabled',       'option' );
    $faq_border_radius      = get_field( 'faq_border_radius',   'option' ) ?: '0px';
    $faq_border_width       = get_field( 'faq_border_width',    'option' ) ?: '1px';
    $faq_border_color       = $faq_color( 'faq_border_color_preset', 'secondary-dark' );

    $faq_header_size_mobile = get_field( 'faq_header_size_mobile', 'option' ) ?: '18px';
    $faq_header_size_md     = get_field( 'faq_header_size_md',     'option' ) ?: '20px';
    $faq_header_size_lg     = get_field( 'faq_header_size_lg',     'option' ) ?: '22px';

    $faq_header_font_weight = get_field('faq_header_font_weight', 'option') ?: '600';

    $faq_shadow_enabled = get_field( 'faq_shadow_enabled', 'option' );
    $faq_shadow_color = get_field( 'shadow_color', 'option' ) ?: 'transparent';
    $faq_shadow_x       = get_field( 'faq_shadow_x',       'option' ) ?: '0';
    $faq_shadow_y       = get_field( 'faq_shadow_y',       'option' ) ?: '2';
    $faq_shadow_blur    = get_field( 'faq_shadow_blur',     'option' ) ?: '4';
    $faq_shadow_spread  = get_field( 'faq_shadow_spread',  'option' ) ?: '0';

    if ( $faq_shadow_enabled ) {
    $faq_shadow_value = "{$faq_shadow_x}px {$faq_shadow_y}px {$faq_shadow_blur}px {$faq_shadow_spread}px {$faq_shadow_color}";
    } else {
        $faq_shadow_value = 'none';
    }

    // ─── Featured News ──────────────────────────────────────────────────
    $fn_image_width          = get_field( 'fn_image_width',          'option' ) ?: '60%';
    $fn_min_height_desktop   = get_field( 'fn_min_height_desktop',   'option' ) ?: '373px';
    $fn_min_height_tablet    = get_field( 'fn_min_height_tablet',    'option' ) ?: '30em';
    $fn_min_height_mobile    = get_field( 'fn_min_height_mobile',    'option' ) ?: '20em';
    $fn_top_margin           = get_field( 'fn_top_margin',           'option' ) ?: '40px';
    
    // ── Content panel ────────────────────────────────────────────────────────────
    $fn_panel_padding_y      = get_field( 'fn_panel_padding_desktop',   'option' ) ?: '67px';
    $fn_panel_padding_x      = get_field( 'fn_panel_padding_x_desktop', 'option' ) ?: '58px';
    $fn_panel_padding_mobile = get_field( 'fn_panel_padding_mobile',    'option' ) ?: '2.5rem';
    $fn_panel_bg_preset      = get_field( 'fn_panel_bg_preset',         'option' ) ?: 'accent';
    $fn_panel_bg             = 'var(--wp--preset--color--' . esc_attr( $fn_panel_bg_preset ) . ')';
    
    // ── Colors ───────────────────────────────────────────────────────────────────
    $fn_title_color          = 'var(--wp--preset--color--' . esc_attr( get_field( 'fn_title_color_preset',       'option' ) ?: 'secondary' ) . ')';
    $fn_title_hover_color    = 'var(--wp--preset--color--' . esc_attr( get_field( 'fn_title_hover_color_preset', 'option' ) ?: 'primary'   ) . ')';
    $fn_eyebrow_color        = 'var(--wp--preset--color--' . esc_attr( get_field( 'fn_eyebrow_color_preset',     'option' ) ?: 'primary'   ) . ')';
    $fn_postdesc_color          = 'var(--wp--preset--color--' . esc_attr( get_field( 'fn_postdescr_color_preset',       'option' ) ?: 'secondary-dark' ) . ')';
    $fn_eyebrow_margin       = get_field( 'fn_eyebrow_margin', 'option' ) ?: '20px';
    
    // ── Image ────────────────────────────────────────────────────────────────────
    $fn_image_position       = get_field( 'fn_image_position',  'option' ) ?: 'center center';
    $fn_zoom_enabled         = get_field( 'fn_zoom_enabled',    'option' );
    $fn_zoom_scale           = get_field( 'fn_zoom_scale',      'option' ) ?: '1.05';
    $fn_zoom_value           = $fn_zoom_enabled ? esc_attr( $fn_zoom_scale ) : '1';
    
    // ── Button row ───────────────────────────────────────────────────────────────
    $fn_btn_margin_top       = get_field( 'fn_btn_margin_top', 'option' ) ?: '40px';

    // ─── News Feed ──────────────────────────────────────────────────
     $post_panel_padding_y      = get_field( 'post_panel_padding_desktop',   'option' ) ?: '40px';
    $post_panel_padding_x      = get_field( 'post_panel_padding_x_desktop', 'option' ) ?: '40px';
    $post_panel_padding_mobile = get_field( 'post_panel_padding_mobile',    'option' ) ?: '2.5rem';
     $post_title_color          = 'var(--wp--preset--color--' . esc_attr( get_field( 'post_title_color_preset',       'option' ) ?: 'secondary' ) . ')';
    $post_title_hover_color    = 'var(--wp--preset--color--' . esc_attr( get_field( 'post_title_hover_color_preset', 'option' ) ?: 'primary'   ) . ')';
    $post_eyebrow_color        = 'var(--wp--preset--color--' . esc_attr( get_field( 'post_eyebrow_color_preset',     'option' ) ?: 'primary'   ) . ')';
    $post_desc_color          = 'var(--wp--preset--color--' . esc_attr( get_field( 'post_postdescr_color_preset',       'option' ) ?: 'secondary-dark' ) . ')';
    $post_panel_bg_preset      = get_field( 'post_panel_bg_preset',         'option' ) ?: 'accent';

    // ── Counters ─────────────────────────────────────────────────────
   $counter_title_size_mobile = get_field( 'counter_title_size_mobile',   'option' ) ?: '36px';
    $counter_title_size_md     = get_field( 'counter_title_size_md',       'option' ) ?: '40px';
    $counter_title_size_lg     = get_field( 'counters_title_size_lg',       'option' ) ?: '48px';
    $counter_title_font_weight = get_field('counter_title_font_weight', 'option') ?: '400';
    $counters_title_lh_desktop = get_field('counters_title_lh_desktop', 'option') ?: '1.2';
    $counters_title_lh_mobile = get_field('counters_title_lh_mobile', 'option') ?: '1.1';
    $counters_title_ls_desktop = get_field('counters_title_ls_desktop', 'option') ?: '-0.5px';
    $counters_title_ls_mobile = get_field('counters_title_ls_mobile', 'option') ?: '-0.7px';

    ?>
    <style id="theme-dynamic-components">
        :root {
            /* ── Icon Card Block ──────────────────────────────────────── */
            --icon-size-sm:              <?php echo esc_attr($icon_size_small); ?>;
            --icon-size-md:              <?php echo esc_attr($icon_size_medium); ?>;
            --icon-size-lg:              <?php echo esc_attr($icon_size_large); ?>;
            --icon-size-xl:              <?php echo esc_attr($icon_size_xlarge); ?>;

            --icon-wrapper-sm:           <?php echo esc_attr($icon_wrapper_size_small); ?>;
            --icon-wrapper-md:           <?php echo esc_attr($icon_wrapper_size_medium); ?>;
            --icon-wrapper-lg:           <?php echo esc_attr($icon_wrapper_size_large); ?>;
            --icon-wrapper-xl:           <?php echo esc_attr($icon_wrapper_size_xlarge); ?>;

            --icon-border-radius:        <?php echo esc_attr($icon_border_radius); ?>;
            --icon-rounded:              <?php echo esc_attr($icon_rounded); ?>;
            --icon-padding:              <?php echo esc_attr($icon_padding); ?>;
            --icon-gap:                  <?php echo esc_attr($icon_gap); ?>;

            --stacked-padding-icon-card: <?php echo esc_attr($stacked_padding_icon_card); ?>;
            --card-padding-icon-sm:      <?php echo esc_attr($card_padding_icon_small); ?>;
            --card-padding-icon-md:      <?php echo esc_attr($card_padding_icon_medium); ?>;
            --card-padding-icon-lg:      <?php echo esc_attr($card_padding_icon_large); ?>;
            --card-padding-icon-mobile:  <?php echo esc_attr($card_padding_icon_mobile); ?>;

            --card-icon-border:           <?php echo esc_attr($card_icon_border); ?> solid <?php echo esc_attr($card_icon_border_color); ?>;

            --card-padding-media-sm:     <?php echo esc_attr($card_padding_media_small); ?>;
            --card-padding-media-md:     <?php echo esc_attr($card_padding_media_medium); ?>;
            --card-padding-media-lg:     <?php echo esc_attr($card_padding_media_large); ?>;
            --card-padding-media-mobile: <?php echo esc_attr($card_padding_media_mobile); ?>;

            /* ── Media Card Block ─────────────────────────────────────── */
            --card-media-sm:             <?php echo esc_attr($card_media_small); ?>;
            --card-media-md:             <?php echo esc_attr($card_media_medium); ?>;
            --card-media-lg:             <?php echo esc_attr($card_media_large); ?>;
            --card-media-border-radius:  <?php echo esc_attr($card_media_border_radius); ?>;

            /* ── FAQ Accordion Block ───────────────────────────────────── */
            --faq-icon-size:             <?php echo esc_attr( $faq_icon_size ); ?>;
            --faq-icon-bg-radius:        <?php echo esc_attr( $faq_icon_bg_radius ); ?>px;
            --faq-icon-rotate-deg:       <?php echo esc_attr( $faq_icon_rotate_deg ); ?>deg;
            --faq-icon-color-closed:     <?php echo $faq_icon_color_closed; ?>;
            --faq-icon-color-open:       <?php echo $faq_icon_color_open; ?>;
            --faq-icon-bg:               <?php echo $faq_icon_bg_enabled ? $faq_icon_bg_color : 'transparent'; ?>;
            --faq-icon-bg-hover:         <?php echo $faq_icon_bg_enabled ? $faq_icon_bg_hover : 'transparent'; ?>;
            --faq-icon-bg-padding:       <?php echo $faq_icon_bg_enabled ? esc_attr( $faq_icon_bg_padding ) : '0px'; ?>;
            --faq-padding-x:             <?php echo esc_attr( $faq_padding_x ); ?>;
            --faq-padding-y:             <?php echo esc_attr( $faq_padding_y ); ?>;
            --faq-padding-mobile:        <?php echo esc_attr( $faq_padding_mobile ); ?>;
            --faq-item-gap:              <?php echo esc_attr( $faq_item_gap ); ?>;
            --faq-border:        <?php echo $faq_border_enabled ? esc_attr( $faq_border_width ) . ' solid ' . $faq_border_color : 'none'; ?>;
            --faq-border-radius:         <?php echo esc_attr( $faq_border_radius ); ?>;
            --faq-header-size-mobile:    <?php echo esc_attr( $faq_header_size_mobile ); ?>;
            --faq-header-size-md:        <?php echo esc_attr( $faq_header_size_md ); ?>;
            --faq-header-size-lg:        <?php echo esc_attr( $faq_header_size_lg ); ?>;
            --faq-header-font-weight:    <?php echo esc_attr( $faq_header_font_weight ); ?>;
            --faq-bg:                    <?php echo $faq_bg_enabled ? $faq_bg_color_preset : 'transparent'; ?>;
            --faq-title-color:           <?php echo $title_faq_color_preset; ?>;
            --faq-text-color:            <?php echo $text_faq_color_preset; ?>;
            --faq-shadow: <?php echo $faq_shadow_value; ?>;

            /* ── Featured News Block ───────────────────────────────────── */
            --fn-image-width:          <?php echo esc_attr( $fn_image_width ); ?>;
           --fn-min-height-desktop:   <?php echo esc_attr( $fn_min_height_desktop ); ?>;
           --fn-min-height-tablet:    <?php echo esc_attr( $fn_min_height_tablet ); ?>;
           --fn-min-height-mobile:    <?php echo esc_attr( $fn_min_height_mobile ); ?>;
           --fn-top-margin:           <?php echo esc_attr( $fn_top_margin ); ?>;          
           --fn-panel-bg:             <?php echo $fn_panel_bg; ?>;
           --fn-panel-padding-y:      <?php echo esc_attr( $fn_panel_padding_y ); ?>;
            --fn-panel-padding-x:      <?php echo esc_attr( $fn_panel_padding_x ); ?>;
            --fn-panel-padding-mobile: <?php echo esc_attr( $fn_panel_padding_mobile ); ?>;
            --fn-title-color:          <?php echo $fn_title_color; ?>;
            --fn-title-hover:          <?php echo $fn_title_hover_color; ?>;
            --fn-eyebrow-color:        <?php echo $fn_eyebrow_color; ?>;
            --fn-postdesc-color:       <?php echo $fn_postdesc_color; ?>;
            --fn-eyebrow-margin:       <?php echo esc_attr( $fn_eyebrow_margin ); ?>;
            --fn-image-position:       <?php echo esc_attr( $fn_image_position ); ?>;
            --fn-zoom-scale:           <?php echo $fn_zoom_value; ?>;
            --fn-btn-margin-top:       <?php echo esc_attr( $fn_btn_margin_top ); ?>;

            /* ── News Feed Block ───────────────────────────────────── */
            --post-panel-padding-y:      <?php echo esc_attr( $post_panel_padding_y ); ?>;
            --post-panel-padding-x:      <?php echo esc_attr( $post_panel_padding_x ); ?>;
            --post-panel-padding-mobile: <?php echo esc_attr( $post_panel_padding_mobile ); ?>;
            --post-title-color:          <?php echo $post_title_color; ?>;
            --post-title-hover:          <?php echo $post_title_hover_color; ?>;
            --post-eyebrow-color:        <?php echo $post_eyebrow_color; ?>;
            --post-desc-color:           <?php echo $post_desc_color; ?>;
            --post-panel-bg:             <?php echo 'var(--wp--preset--color--' . esc_attr( $post_panel_bg_preset ) . ')'; ?>;

            /* ── Counters Block ───────────────────────────────────── */
            --counter-title-size-mobile: <?php echo esc_attr( $counter_title_size_mobile ); ?>;
            --counter-title-size-md:     <?php echo esc_attr( $counter_title_size_md ); ?>;
            --counter-title-size-lg:     <?php echo esc_attr( $counter_title_size_lg ); ?>;
            --counter-title-font-weight: <?php echo esc_attr( $counter_title_font_weight ); ?>;
            --counter-title-lh-desktop: <?php echo esc_attr( $counters_title_lh_desktop ); ?>;
            --counter-title-lh-mobile:  <?php echo esc_attr( $counters_title_lh_mobile ); ?>;
            --counter-title-ls-desktop: <?php echo esc_attr( $counters_title_ls_desktop ); ?>;
            --counter-title-ls-mobile:  <?php echo esc_attr( $counters_title_ls_mobile ); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'theme_dynamic_component_variables', 7);