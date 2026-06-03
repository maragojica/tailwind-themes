<?php
/**
 * Footer System – Conditional Asset Loading, Dynamic CSS Variables & Helpers
 * File: inc/footer-system.php
 *
 * Loads only the CSS/JS needed for the selected footer layout
 * Generates dynamic CSS variables from ACF settings
 */



function _footer_color_var( string $slug ): string {
    return 'var(--wp--preset--color--' . $slug . ')';
}

// ─────────────────────────────────────────────────────────
// 1. ASSET LOADING
// ─────────────────────────────────────────────────────────

function theme_footer_system_assets() {
    $base_path = get_template_directory() . '/css/footers/footer-base.css';
    if ( file_exists( $base_path ) ) {
        wp_register_style( 'footer-base-inline', false );
        wp_enqueue_style( 'footer-base-inline' );
        wp_add_inline_style( 'footer-base-inline', file_get_contents( $base_path ) );
    }
   
}
add_action( 'wp_enqueue_scripts', 'theme_footer_system_assets' );


// ─────────────────────────────────────────────────────────
// 2. DYNAMIC SPACING CSS VARIABLES
// ─────────────────────────────────────────────────────────

function theme_footer_dynamic_styles() {
    $pt_desk = get_field( 'footer_padding_top_desktop',    'option' ) ?: '60px';
    $pb_desk = get_field( 'footer_padding_bottom_desktop', 'option' ) ?: '60px';
    $pl_desk = get_field( 'footer_padding_left_desktop',   'option' ) ?: '40px';
    $pr_desk = get_field( 'footer_padding_right_desktop',  'option' ) ?: '40px';

    $pt_mob  = get_field( 'footer_padding_top_mobile',    'option' ) ?: '40px';
    $pb_mob  = get_field( 'footer_padding_bottom_mobile', 'option' ) ?: '40px';
    $pl_mob  = get_field( 'footer_padding_left_mobile',   'option' ) ?: '24px';
    $pr_mob  = get_field( 'footer_padding_right_mobile',  'option' ) ?: '24px';

    $col_gap     = get_field( 'footer_columns_gap',        'option' ) ?: '40px';
    $col_gap_mob = get_field( 'footer_columns_gap_mobile', 'option' ) ?: '32px';

    $logo_footer_bottom_space = get_field( 'logo_footer_bottom_space', 'option' ) ?: '27px';
    $contact_footer_bottom_space = get_field( 'contact_footer_bottom_space', 'option' ) ?: '23px';
    $contact_items_gap = get_field( 'contact_items_gap', 'option' ) ?: '0px';
     $cta_footer_top_space = get_field( 'cta_footer_top_space', 'option' ) ?: '24px';
      $cta_footer_bottom_space = get_field( 'cta_footer_bottom_space', 'option' ) ?: '0px';

    $menu_gap    = get_field( 'footer_menu_items_gap',     'option' ) ?: '14px';
    $bottom_pad  = get_field( 'footer_bottom_bar_padding', 'option' ) ?: '24px';

    $logo_max_w = get_field( 'footer_logo_max_width',  'option' ) ?: 200;
    $logo_max_h = get_field( 'footer_logo_max_height', 'option' ) ?: 60;
    $logo_max_w = ( $logo_max_w && $logo_max_w !== 'auto' ) ? (int) $logo_max_w . 'px' : 'auto';
    $logo_max_h = ( $logo_max_h && $logo_max_h !== 'auto' ) ? (int) $logo_max_h . 'px' : 'auto';

    $social_size = get_field( 'footer_social_icon_size', 'option' ) ?: 20;
    $social_gap  = get_field( 'footer_social_icons_gap', 'option' ) ?: '20px';

    $contact_icon_size = get_field( 'footer_contact_icon_size', 'option' ) ?: 16;
    $contact_icon_gap  = get_field( 'footer_contact_icons_gap', 'option' ) ?: '16px';

    $footer_divider_height  = get_field( 'footer_divider_height', 'option' ) ?: '1px';
    $footer_divider_top_space  = get_field( 'footer_divider_top_space', 'option' ) ?: '40px';
    ?>
    <style id="footer-dynamic-styles">
        :root {
            --footer-pt-desk:     <?php echo esc_attr( $pt_desk ); ?>;
            --footer-pb-desk:     <?php echo esc_attr( $pb_desk ); ?>;
            --footer-pl-desk:     <?php echo esc_attr( $pl_desk ); ?>;
            --footer-pr-desk:     <?php echo esc_attr( $pr_desk ); ?>;
            --footer-pt-mob:      <?php echo esc_attr( $pt_mob ); ?>;
            --footer-pb-mob:      <?php echo esc_attr( $pb_mob ); ?>;
            --footer-pl-mob:      <?php echo esc_attr( $pl_mob ); ?>;
            --footer-pr-mob:      <?php echo esc_attr( $pr_mob ); ?>;
            --footer-col-gap:     <?php echo esc_attr( $col_gap ); ?>;
            --footer-col-gap-mob: <?php echo esc_attr( $col_gap_mob ); ?>;
            --footer-logo-bottom-space: <?php echo esc_attr( $logo_footer_bottom_space ); ?>;
            --footer-contact-bottom-space: <?php echo esc_attr( $contact_footer_bottom_space ); ?>;
            --footer-contact-items-gap: <?php echo esc_attr( $contact_items_gap ); ?>;
            --footer-cta-top-space: <?php echo esc_attr( $cta_footer_top_space ); ?>;
            --footer-cta-bottom-space: <?php echo esc_attr( $cta_footer_bottom_space ); ?>;

            --footer-menu-gap:    <?php echo esc_attr( $menu_gap ); ?>;
            --footer-bottom-pad:  <?php echo esc_attr( $bottom_pad ); ?>;
            --footer-logo-max-w:  <?php echo esc_attr( $logo_max_w ); ?>;
            --footer-logo-max-h:  <?php echo esc_attr( $logo_max_h ); ?>;

            --footer-social-size: <?php echo esc_attr( (int) $social_size ); ?>px;
            --footer-social-gap:  <?php echo esc_attr( $social_gap ); ?>;

            --footer-contact-icon-size: <?php echo esc_attr( (int) $contact_icon_size ); ?>px;
            --footer-contact-icon-gap:  <?php echo esc_attr( $contact_icon_gap ); ?>;

            --footer-divider-height:  <?php echo esc_attr( $footer_divider_height ); ?>;
            --footer-divider-top-space:  <?php echo esc_attr( $footer_divider_top_space ); ?>;
        }
        
    </style>
    <?php
}
add_action( 'wp_head', 'theme_footer_dynamic_styles', 11 );


// ─────────────────────────────────────────────────────────
// 3. FULL COLOR CSS VARIABLES 
// ─────────────────────────────────────────────────────────

function theme_footer_color_variables() {

    // ── Background ───────────────────────────────────────
    $footer_bg_raw = get_field( 'footer_bg_color', 'option' ) ?: 'primary';
    $footer_bg     = _footer_color_var( $footer_bg_raw );

    $bottom_bg_raw = get_field( 'footer_bottom_bar_bg', 'option' ) ?: 'same-as-footer';
    $bottom_bg     = ( $bottom_bg_raw === 'same-as-footer' )
        ? $footer_bg
        : _footer_color_var( $bottom_bg_raw );

    $divider_raw   = get_field( 'footer_divider_color', 'option' ) ?: 'primary-light';
    $divider       = ( $divider_raw === 'transparent' ) ? 'transparent' : _footer_color_var( $divider_raw );

    // ── Menu links ───────────────────────────────────────
    $menu_text_raw   = get_field( 'footer_menu_text_color',   'option' ) ?: 'primary-light';
    $menu_text       = _footer_color_var( $menu_text_raw );

    $menu_hover_raw  = get_field( 'footer_menu_hover_color',  'option' ) ?: 'primary';
    $menu_hover      = ( $menu_hover_raw === 'same-as-text' )
        ? $menu_text
        : _footer_color_var( $menu_hover_raw );

    $menu_active_raw = get_field( 'footer_menu_active_color', 'option' ) ?: 'same-as-hover';
    $menu_active     = ( $menu_active_raw === 'same-as-hover' )
        ? $menu_hover
        : _footer_color_var( $menu_active_raw );

    // ── Column title ─────────────────────────────────────
    $title_raw   = get_field( 'footer_menu_title_color', 'option' ) ?: 'tertiary-light';
    $title_color = _footer_color_var( $title_raw );

    // ── Contact ──────────────────────────────────────────
    $ct_text_raw   = get_field( 'footer_contact_text_color',  'option' ) ?: 'primary-light';
    $ct_text       = _footer_color_var( $ct_text_raw );

    $ct_label_raw  = get_field( 'footer_contact_label_color', 'option' ) ?: 'secondary';
    $ct_label      = ( $ct_label_raw === 'same-as-text' )
        ? $ct_text
        : _footer_color_var( $ct_label_raw );

    $ct_link_raw   = get_field( 'footer_contact_link_color',  'option' ) ?: 'same-as-menu-hover';
    $ct_link       = ( $ct_link_raw === 'same-as-menu-hover' )
        ? $menu_hover
        : _footer_color_var( $ct_link_raw );

    // ── Social ───────────────────────────────────────────
    $social_raw       = get_field( 'footer_social_icon_color',       'option' ) ?: 'tertiary-light';
    $social_color     = _footer_color_var( $social_raw );

    $social_hov_raw   = get_field( 'footer_social_icon_hover_color', 'option' ) ?: 'primary';
    $social_hov_color = ( $social_hov_raw === 'same-as-default' )
        ? $social_color
        : _footer_color_var( $social_hov_raw );

    // ── Bottom bar ───────────────────────────────────────
    $copy_raw       = get_field( 'footer_copyright_color',        'option' ) ?: 'primary-light';
    $copy_color     = _footer_color_var( $copy_raw );

    $bmenu_raw      = get_field( 'footer_bottom_menu_color',      'option' ) ?: 'same-as-copyright';
    $bmenu_color    = ( $bmenu_raw === 'same-as-copyright' )
        ? $copy_color
        : _footer_color_var( $bmenu_raw );

    $bmenu_hov_raw  = get_field( 'footer_bottom_menu_hover_color', 'option' ) ?: 'same-as-menu-hover';
    $bmenu_hov      = ( $bmenu_hov_raw === 'same-as-menu-hover' )
        ? $menu_hover
        : _footer_color_var( $bmenu_hov_raw );

    ?>
    <style id="footer-color-variables">
        :root {
            /* Footer Backgrounds */
            --footer-bg:            <?php echo $footer_bg; ?>;
            --footer-bottom-bg:     <?php echo $bottom_bg; ?>;
            --footer-divider:       <?php echo $divider; ?>;

            /* Menu Link Colors */
            --footer-menu-text:     <?php echo $menu_text; ?>;
            --footer-menu-hover:    <?php echo $menu_hover; ?>;
            --footer-menu-active:   <?php echo $menu_active; ?>;

            /* Column Title Color */
            --footer-nav-title:     <?php echo $title_color; ?>;

            /* Contact Colors */
            --footer-contact-text:  <?php echo $ct_text; ?>;
            --footer-contact-label: <?php echo $ct_label; ?>;
            --footer-contact-link:  <?php echo $ct_link; ?>;

            /* Social Icon Colors */
            --footer-social-color:  <?php echo $social_color; ?>;
            --footer-social-hover:  <?php echo $social_hov_color; ?>; 

            /* Bottom Bar Colors */
            --footer-copy-color:    <?php echo $copy_color; ?>;
            --footer-bmenu-color:   <?php echo $bmenu_color; ?>;
            --footer-bmenu-hover:   <?php echo $bmenu_hov; ?>;
        }
       
    </style>
    <?php
}
add_action( 'wp_head', 'theme_footer_color_variables', 10 );


// ─────────────────────────────────────────────────────────
// 4. HELPER FUNCTIONS (used by layout templates)
// ─────────────────────────────────────────────────────────

function theme_get_footer_layout()             { return get_field( 'footer_layout',             'option' ) ?: 'logo-left'; }
function theme_get_footer_container_class()    { return 'footer-container-' . ( get_field( 'footer_container_type', 'option' ) ?: 'container' ); }
function theme_get_footer_columns_align_class() {
    $align = get_field( 'footer_columns_align', 'option' ) ?: 'start';
    $map = array(
        'items-start'  => 'footer-cols--align-start',
        'items-center' => 'footer-cols--align-center',
        'items-end'    => 'footer-cols--align-end',
    );
    return $map[ $align ] ?? 'footer-cols--align-start';
}
function theme_get_footer_mobile_text_class()  { return 'mobile-text-' . ( get_field( 'footer_mobile_text_align', 'option' ) ?: 'center' ); }
function theme_footer_show_contact()           { return (bool) get_field( 'footer_show_contact', 'option' ); }
function theme_footer_show_social()            { return (bool) get_field( 'footer_show_social',  'option' ); }
function theme_footer_social_position()        { return get_field( 'footer_social_position',     'option' ) ?: 'bottom-bar'; }
function theme_footer_contact_position_left() {
    return get_field( 'contact_info_position_left_logo', 'option' ) ?: 'below-logo';
}
function theme_footer_cta_position() {
    return get_field( 'cta_buttons_position', 'option' ) ?: 'below-logo';
}
function theme_footer_show_cta()               { return (bool) get_field( 'footer_show_cta',     'option' ); }
function theme_footer_show_divider()           { return (bool) get_field( 'footer_show_divider', 'option' ); }
function theme_footer_bottom_layout()          { return get_field( 'footer_bottom_layout',        'option' ) ?: 'social-right'; }
function theme_footer_menu_columns()           { return (int) ( get_field( 'footer_menu_columns', 'option' ) ?: 3 ); }

/**
 * Render the footer logo.
 */
function theme_footer_render_logo() {
    $branding = get_field( 'branding', 'option' );
    $logo     = $branding['footer_logo'] ?? null;

    if ( ! $logo ) return;

    $logo_id     = $logo['ID'] ?? 0;
    $logo_width  = $logo['width']  ?? 0;
    $logo_height = $logo['height'] ?? 0;

    // If dimensions not in ACF array, get from metadata
    if ( ( ! $logo_width || ! $logo_height ) && $logo_id ) {
        $meta        = wp_get_attachment_metadata( $logo_id );
        $logo_width  = $meta['width']  ?? 0;
        $logo_height = $meta['height'] ?? 0;
    }
    $display_width  = $logo_width  ?: '';
    $display_height = $logo_height ?: '';
    ?>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
   rel="home"
   class="footer-logo block"
   aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' - ' . __( 'Go to homepage', 'ros-custom-theme' ) ); ?>"
   <?php if ( is_front_page() ) echo 'aria-current="page"'; ?>>
    <img src="<?php echo esc_url( $logo['url'] ); ?>"
         alt="<?php echo esc_attr( $logo['alt'] ?: get_bloginfo( 'name' ) . ' Logo' ); ?>"
         class="skip-lazy"
         loading="<?php echo is_front_page() ? 'eager' : 'lazy'; ?>"
         decoding="async"
         <?php if ( $display_width ):  ?>width="<?php echo esc_attr( $display_width );  ?>"<?php endif; ?>
         <?php if ( $display_height ): ?>height="<?php echo esc_attr( $display_height ); ?>"<?php endif; ?> />
    </a>
    <?php
}

/**
 * Render a single footer nav column (1-5).
 */
function theme_footer_render_menu( int $index ) {
    $title    = get_field( "footer_title_menu_{$index}", 'option' );
    $menu_loc = get_field( "footer_menu_{$index}",       'option' );
    if ( ! $menu_loc ) return;
    ?>
    <nav id="footer-nav-<?php echo $index; ?>"
         class="footer-nav footer-nav--<?php echo $index; ?>"
         aria-label="<?php echo esc_attr( $title ?: 'Footer navigation ' . $index ); ?>">
        <?php if ( $title ) : ?>
            <p class="footer-nav__title" role="heading" aria-level="3"><?php echo esc_html( $title ); ?></p>
        <?php endif; ?>
        <?php wp_nav_menu( array(
            'menu'        => $menu_loc,
            'container'   => false,
            'menu_class'  => 'footer-nav__list flex flex-col',
            'fallback_cb' => false,
        ) ); ?>
    </nav>
    <?php
}

/**
 * Render the contact info block.
 */
function theme_footer_render_contact() {
    $items = get_field( 'footer_contact', 'option' );
    if ( ! $items ) return;
    ?>
    <address class="footer-contact not-italic flex flex-col"
             aria-label="<?php esc_attr_e( 'Contact information', 'ros-custom-theme' ); ?>">
        <?php foreach ( $items as $item ) :
            $icon_img = $item['icon']          ?? null;
            $icon_svg = $item['icon_svg']      ?? '';
            $title    = $item['title_contact'] ?? '';
            $text     = $item['text_contact']  ?? '';
            if ( ! $text ) continue;
        ?>
        <div class="footer-contact__item flex flex-row">
            <?php if ( $icon_svg ) : ?>
                <span class="footer-contact__icon pt-[3px]" aria-hidden="true"><?php echo $icon_svg; ?></span>
            <?php elseif ( $icon_img ) : ?>
                <span class="footer-contact__icon pt-[3px]">
                    <img src="<?php echo esc_url( $icon_img['url'] ); ?>" alt=""
                         role="presentation" aria-hidden="true"
                         class="w-[16px] h-auto object-contain skip-lazy"
                         width="16" height="16" loading="lazy" decoding="async" />
                </span>
            <?php endif; ?>
            <div class="footer-contact__text">
                <?php if ( $title ) : ?>
                    <span class="footer-contact__label block mb-[4px]"><?php echo esc_html( $title ); ?></span>
                <?php endif; ?>
                <div class="footer-contact__body style-link"><?php echo $text; ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </address>
    <?php
}

/**
 * Render social icons.
 * @param string $context  'below-logo' | 'bottom-bar' | 'below-contact'
 */
function theme_footer_render_social( string $context = 'bottom-bar' ) {
    if ( ! theme_footer_show_social() ) return;

    $position = theme_footer_social_position();
    if ( $position !== $context ) return;

    $social_source = get_field( 'social_source', 'option' );
    $field_name    = ( $social_source === 'custom' ) ? 'social_networks' : 'social_networks_global';

    if ( ! have_rows( $field_name, 'option' ) ) return;
    ?>
    <ul class="footer-social__list flex flex-row flex-wrap items-center list-none m-0 p-0"
        role="list"
        aria-label="<?php esc_attr_e( 'Social media links', 'ros-custom-theme' ); ?>">
        <?php while ( have_rows( $field_name, 'option' ) ) : the_row();
            $svg        = get_sub_field( 'svg_code_social' );
            $icon_image = get_sub_field( 'icon_image' );
            $link       = get_sub_field( 'url' );
            if ( ! $link ) continue;
            $link_url    = $link['url'];
            $link_title  = $link['title'];
            $link_target = $link['target'] ?: '_self';
            $is_external = ( $link_target === '_blank' );
        ?>
        <li role="listitem">
            <a href="<?php echo esc_url( $link_url ); ?>"
               class="footer-social__icon transition-transform duration-300 focus-visible:outline focus-visible:outline-offset-2 rounded"
               aria-label="<?php echo esc_attr( $is_external
                   ? sprintf( __( 'Follow us on %s, opens in a new tab', 'ros-custom-theme' ), $link_title )
                   : sprintf( __( 'Follow us on %s', 'ros-custom-theme' ), $link_title ) ); ?>"
               target="<?php echo esc_attr( $link_target ); ?>"
               <?php if ( $is_external ) echo 'rel="noopener noreferrer"'; ?>>
                <?php if ( $svg ) :
                    echo $svg;
                elseif ( $icon_image ) :
                    $img_url  = is_array( $icon_image ) ? $icon_image['url'] : wp_get_attachment_url( $icon_image );
                    $icon_meta = is_array( $icon_image ) ? $icon_image : [];
                    $icon_w   = $icon_meta['width']  ?? 20;
                    $icon_h   = $icon_meta['height'] ?? 20;
                    echo '<img src="' . esc_url( $img_url ) . '"
                        alt="" aria-hidden="true" focusable="false"
                        loading="lazy" decoding="async"
                        width="' . esc_attr( $icon_w ) . '"
                        height="' . esc_attr( $icon_h ) . '" />';
                endif; ?>
                <span class="sr-only"><?php echo esc_html( $link_title ); ?></span>
            </a>
        </li>
        <?php endwhile; ?>
    </ul>
    <?php
}
/**
 * Render CTA buttons (same repeater structure as header buttons).
 * Outputs nothing if footer_show_cta is off or repeater is empty.
 */
function theme_footer_render_cta() {
    if ( ! theme_footer_show_cta() ) return;

    $buttons = get_field( 'footer_buttons', 'option' );
    if ( ! $buttons ) return;

    $btn_align    = get_field( 'footer_buttons_align', 'option' ) ?: 'start';
    $justify_map  = array( 'start' => 'justify-start', 'center' => 'justify-center', 'end' => 'justify-end' );
    $justify_class = $justify_map[ $btn_align ] ?? 'justify-start';
    ?>
    <div class="footer-cta flex flex-wrap gap-3 <?php echo esc_attr( $justify_class ); ?>">
        <?php foreach ( $buttons as $btn ) :
            $link       = $btn['button']       ?? null;
            $style      = $btn['button_style'] ?? 'btn_fill_primary';
            $size       = $btn['button_size']  ?? 'medium';
            $action     = $btn['button_action'] ?? 'default';
            $icon_data  = $btn['icon_svg']     ?? null;
            $icon_align = $btn['icon_align']   ?? 'right';

            if ( ! $link ) continue;

            $btn_url    = $link['url'];
            $btn_title  = $link['title'];
            $btn_target = $link['target'] ?: '_self';
            $is_external = ( $btn_target === '_blank' );

            // Flex direction class
            $btn_align_class = ( $icon_align === 'left' ) ? 'flex-row-reverse' : '';

            // aria-label suffix
            $aria_suffix = '';
            if ( $action === 'is_external' || $is_external ) $aria_suffix = ', ' . __( 'opens in a new tab', 'ros-custom-theme' );
            if ( $action === 'is_download' )                  $aria_suffix = ', ' . __( 'download', 'ros-custom-theme' );
            if ( $action === 'is_email' )                     $aria_suffix = ', ' . __( 'send email', 'ros-custom-theme' );

            // Icon spacing class
            $icon_spacing = ( $icon_align === 'left' ) ? 'me-2' : 'ms-2';

            // Build icon HTML based on action
            $icon_html = '';
            if ( $action === 'is_external' ) :
                $icon_html = '<span class="external-link-icon link-icon ' . $icon_spacing . '" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false">
                    <path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z" fill="currentColor"/>
                    </svg></span>';
            elseif ( $action === 'is_download' ) :
                $icon_html = '<span class="download-link-icon link-icon ' . $icon_spacing . '" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false">
                    <path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364" fill="currentColor"/>
                    <path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709" fill="currentColor"/>
                    </svg></span>';
            elseif ( $action === 'is_email' ) :
                $icon_html = '<span class="email-link-icon link-icon ' . $icon_spacing . '" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false">
                    <path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z" fill="currentColor"/>
                    </svg></span>';
            elseif ( $action === 'is_user' ) :
                $icon_html = '<span class="user-link-icon link-icon ' . $icon_spacing . '" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false">
                    <path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg></span>';
            elseif ( $action === 'custom' && $icon_data ) :
                $svg_path = get_attached_file( $icon_data['ID'] );
                if ( file_exists( $svg_path ) ) :
                    $svg_content = file_get_contents( $svg_path );
                    $svg_content = str_replace(
                        '<svg',
                        '<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"',
                        $svg_content
                    );
                    $icon_html = '<span class="custom-link-icon link-icon ' . $icon_spacing . '" aria-hidden="true">' . $svg_content . '</span>';
                endif;
            endif;
        ?>
            <div class="position-relative flex">
                <a href="<?php echo esc_url( $btn_url ); ?>"
                   role="button"
                   tabindex="0"
                   target="<?php echo esc_attr( $btn_target ); ?>"
                   title="<?php echo esc_attr( $btn_title ); ?>"
                   aria-label="<?php echo esc_attr( $btn_title . $aria_suffix ); ?>"
                   <?php if ( $is_external || $action === 'is_external' ) echo 'rel="noopener noreferrer"'; ?>
                   class="btn <?php echo esc_attr( $size ); ?> <?php echo esc_attr( $style ); ?> d-inline-flex align-items-center <?php echo esc_attr( $btn_align_class ); ?>">
                    <?php echo esc_html( $btn_title ); ?>
                    <?php echo $icon_html; ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Render the bottom bar (social + copyright + optional menu).
 */
function theme_footer_render_bottom_bar() {
    $layout    = theme_footer_bottom_layout();
    $show_menu = (bool) get_field( 'footer_show_bottom_menu', 'option' );
    $menu_loc  = get_field( 'footer_bottom_menu', 'option' );
    ?>
    <div class="site-footer__bottom footer-bottom-layout-<?php echo esc_attr( $layout ); ?>">
        <div class="site-footer__bottom-inner w-full mx-auto">

           <div class="footer-bottom-left flex flex-wrap items-center gap-x-0">
           <div class="footer-copyright">
            &#169; <?php echo date_i18n( 'Y' ) . ' ' . get_bloginfo( 'name' ); ?>
            <?php if ( $copy = get_field( 'footer_copy', 'option' ) ) : ?>
                <span class="footer-separator">|</span><?php echo wp_kses_post( $copy ); ?>
            <?php endif; ?>
        </div>

            <?php if ( $show_menu && $menu_loc ) : ?>
            <nav id="footer-legal-nav" class="footer-bottom-nav" aria-label="<?php esc_attr_e( 'Legal', 'ros-custom-theme' ); ?>">
                <?php wp_nav_menu( array(
                    'menu'        => $menu_loc,
                    'container'   => false,
                    'menu_class'  => 'flex flex-wrap items-center list-none p-0 m-0',
                    'fallback_cb' => false,
                    'items_wrap'  => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ) ); ?>
            </nav>
            <?php endif; ?>
        </div>

            <?php theme_footer_render_social( 'bottom-bar' ); ?>

        </div>
    </div>
    <?php
}


// ─────────────────────────────────────────────────────────
// 5. TRANSIENT CACHE 
// ─────────────────────────────────────────────────────────

function theme_footer_dynamic_styles_cached() {
    $key = 'ros_footer_dynamic_styles';
    $cached = get_transient( $key );
    if ( false !== $cached ) { echo $cached; return; }
    ob_start();
    theme_footer_dynamic_styles();
    $output = ob_get_clean();
    set_transient( $key, $output, 12 * HOUR_IN_SECONDS );
    echo $output;
}

function theme_footer_color_variables_cached() {
    $key = 'ros_footer_color_variables';
    $cached = get_transient( $key );
    if ( false !== $cached ) { echo $cached; return; }
    ob_start();
    theme_footer_color_variables();
    $output = ob_get_clean();
    set_transient( $key, $output, 12 * HOUR_IN_SECONDS );
    echo $output;
}

remove_action( 'wp_head', 'theme_footer_dynamic_styles',  11 );
remove_action( 'wp_head', 'theme_footer_color_variables', 10 );

add_action( 'wp_head', 'theme_footer_dynamic_styles_cached',  11 );
add_action( 'wp_head', 'theme_footer_color_variables_cached', 10 );

add_action( 'acf/save_post', function ( $post_id ) {
    if ( 'options' === $post_id ) {
        delete_transient( 'ros_footer_dynamic_styles' );
        delete_transient( 'ros_footer_color_variables' );
    }
}, 20 );
