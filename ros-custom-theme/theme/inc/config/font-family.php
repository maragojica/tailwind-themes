<?php
/**
 * Dynamic Font Management
 * Loads fonts and generates CSS custom properties for font families.
 *
 * Loading method is controlled by the ACF radio field `font_loading_method`:
 *   local  — Builds @font-face rules from the `local_fonts` repeater (uploaded files via WP Media)
 *   google — Loads Google Fonts URL via async non-blocking <link>
 *
 * For local fonts, woff2 files are preloaded in <head> at priority 1
 * so the browser fetches them immediately — before CSS is even parsed.
 * This is the single biggest LCP improvement for self-hosted fonts.
 *
 * Only the body font weight (400) is preloaded by default to avoid
 * preloading files the browser might not need on first paint.
 * Bold/heading weights load normally via @font-face (still fast,
 * just not critical-path).
 */

// ---------------------------------------------------------------------------
// 1a. Preload tags — local fonts only, woff2 only, body weight first
//     Priority 1 = as early as possible in <head>
// ---------------------------------------------------------------------------
function theme_font_preloads() {
    $method = get_field( 'font_loading_method', 'option' ) ?: 'local';
    if ( $method !== 'local' ) return;

    $rows = get_field( 'local_fonts', 'option' );
    if ( ! $rows || ! is_array( $rows ) ) return;

    // Determine which font families are actually used for body text
    // so we only preload what matters for above-the-fold rendering.
    $body_choice      = get_field( 'body_text_font', 'option' ) ?: 'primary';
    $headings_choice  = get_field( 'headings_font',  'option' ) ?: 'secondary';

    // Collect woff2 URLs grouped by priority:
    //   priority 0 = body font weight 400 (most critical — used on every paragraph)
    //   priority 1 = headings font weight (used above the fold in hero/H1)
    //   priority 2 = everything else
    $preload_slots = [ 0 => [], 1 => [], 2 => [] ];

    foreach ( $rows as $row ) {
        $file = $row['file_woff2'] ?? null;
        if ( ! $file ) continue;

        $url = is_array( $file ) ? ( $file['url'] ?? '' ) : $file;
        if ( ! $url ) continue;

        $family_key = $row['font_family'] ?? 'primary';
        $weight     = $row['font_weight'] ?? '400';

        if ( $family_key === $body_choice && $weight === '400' ) {
            $preload_slots[0][] = $url; // highest priority
        } elseif ( $family_key === $headings_choice && in_array( $weight, [ '400', '700', '800' ], true ) ) {
            $preload_slots[1][] = $url;
        } else {
            $preload_slots[2][] = $url;
        }
    }

    // Output preload tags — body first, then headings, then rest
    foreach ( $preload_slots as $urls ) {
        foreach ( $urls as $url ) {
            echo '<link rel="preload" href="' . esc_url( $url ) . '" as="font" type="font/woff2" crossorigin="anonymous">' . "\n";
        }
    }
}
add_action( 'wp_head', 'theme_font_preloads', 1 ); // priority 1 = very top of <head>


// ---------------------------------------------------------------------------
// 1b. Font loading — @font-face or Google Fonts
// ---------------------------------------------------------------------------
function theme_font_loader() {
    $method = get_field( 'font_loading_method', 'option' ) ?: 'local';

    if ( $method === 'google' ) {
        theme_load_google_fonts();
    } else {
        theme_load_local_fonts();
    }
}
add_action( 'wp_head', 'theme_font_loader', 2 );


/**
 * Google Fonts — async non-blocking load.
 */
function theme_load_google_fonts() {
    $url = get_field( 'google_fonts_url', 'option' );
    if ( ! $url ) return;
    $url = esc_url( $url );
    ?>
<!-- Google Fonts: async non-blocking -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="<?php echo $url; ?>" as="style"
      onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?php echo $url; ?>"></noscript>
    <?php
}


/**
 * Local / Self-Hosted Fonts — builds @font-face rules from ACF repeater.
 *
 * Each repeater row contains:
 *   font_family  (select)  primary | secondary
 *   font_weight  (select)  400 | 700 | etc.
 *   font_style   (select)  normal | italic | oblique
 *   file_woff2   (file)    WP attachment array  ← most important
 *   file_woff    (file)    WP attachment array  ← fallback
 *   file_ttf     (file)    WP attachment array  (optional, legacy)
 *   file_otf     (file)    WP attachment array  (optional, legacy)
 *
 * font-display: optional is used instead of swap for the body font
 * to avoid CLS/FOUT on repeat visits (font is already cached).
 * swap is kept for headings since they're large and visible.
 */
function theme_load_local_fonts() {
    $rows = get_field( 'local_fonts', 'option' );
    if ( ! $rows || ! is_array( $rows ) ) return;

    $primary_name   = get_field( 'primary_font_family',   'option' ) ?: 'Poppins';
    $secondary_name = get_field( 'secondary_font_family', 'option' ) ?: 'Inter';
    $body_choice    = get_field( 'body_text_font',         'option' ) ?: 'primary';

    $family_map = [
        'primary'   => $primary_name,
        'secondary' => $secondary_name,
    ];

    $css = '';

    foreach ( $rows as $row ) {
        $family_key = $row['font_family'] ?? 'primary';
        $family     = $family_map[ $family_key ] ?? $primary_name;
        $weight     = $row['font_weight'] ?? '400';
        $style      = $row['font_style']  ?? 'normal';

        // Use `optional` for body 400 weight — browser uses cached version
        // instantly on repeat visits, no layout shift. Use `swap` for everything
        // else so headings/bold text still swaps in on first visit.
        $display = ( $family_key === $body_choice && $weight === '400' )
            ? 'optional'
            : 'swap';

        // Build src — woff2 first, then woff, ttf, otf
        $src_parts = [];
        $formats   = [
            'file_woff2' => 'woff2',
            'file_woff'  => 'woff',
            'file_ttf'   => 'truetype',
            'file_otf'   => 'opentype',
        ];

        foreach ( $formats as $field_name => $format ) {
            $file = $row[ $field_name ] ?? null;
            if ( ! $file ) continue;

            $url = is_array( $file ) ? ( $file['url'] ?? '' ) : $file;
            if ( ! $url ) continue;

            $src_parts[] = "url('" . esc_url( $url ) . "') format('" . $format . "')";
        }

        if ( empty( $src_parts ) ) continue;

        $css .= "\n@font-face {\n";
        $css .= "    font-family: '" . esc_attr( $family ) . "';\n";
        $css .= "    font-weight: "  . esc_attr( $weight ) . ";\n";
        $css .= "    font-style: "   . esc_attr( $style )  . ";\n";
        $css .= "    font-display: " . $display             . ";\n";
        $css .= "    src: " . implode( ",\n         ", $src_parts ) . ";\n";
        $css .= "}\n";
    }

    if ( ! $css ) return;

    echo "\n<style id=\"theme-local-fonts\">" . $css . "</style>\n";
}


// ---------------------------------------------------------------------------
// 2. CSS custom properties — always output regardless of loading method
// ---------------------------------------------------------------------------
function theme_dynamic_font_families() {
    $primary_font       = get_field( 'primary_font_family',    'option' ) ?: 'Poppins';
    $primary_fallback   = get_field( 'primary_font_fallback',  'option' ) ?: 'sans-serif';
    $secondary_font     = get_field( 'secondary_font_family',  'option' ) ?: 'Inter';
    $secondary_fallback = get_field( 'secondary_font_fallback','option' ) ?: 'sans-serif';

    $body_text_font   = get_field( 'body_text_font',   'option' ) ?: 'primary';
    $headings_font    = get_field( 'headings_font',    'option' ) ?: 'secondary';
    $eyebrows_font    = get_field( 'eyebrow_font',     'option' ) ?: 'primary';
    $breadcrumbs_font = get_field( 'breadcrumbs_font', 'option' ) ?: 'primary';
    $buttons_font     = get_field( 'buttons_font',     'option' ) ?: 'primary';
    $h1_font_override = get_field( 'h1_font_override', 'option' ) ?: 'default';
    $navigation_font  = get_field( 'navigation_font',  'option' ) ?: 'primary';
    $top_bar_navigation_font  = get_field( 'top_bar_navigation_font',  'option' ) ?: 'primary';
    $navigation_footer_items_font  = get_field( 'navigation_footer_items_font',  'option' ) ?: 'primary';
    $navigation_footer_label_font  = get_field( 'navigation_footer_label_font',  'option' ) ?: 'primary';
    $footer_contact_text_font  = get_field( 'footer_contact_text_font',  'option' ) ?: 'primary';
    $search_font      = get_field( 'search_font', 'option' ) ?: 'primary';
    $faq_title_font      = get_field( 'faq_title_font',  'option' ) ?: 'secondary';
    $faq_text_font      = get_field( 'faq_text_font',  'option' ) ?: 'secondary';
    $counter_title_font      = get_field( 'counter_title_font',  'option' ) ?: 'secondary';

    $primary_stack   = '"' . esc_attr( $primary_font )   . '", system-ui, -apple-system, BlinkMacSystemFont, ' . $primary_fallback;
    $secondary_stack = '"' . esc_attr( $secondary_font ) . '", system-ui, -apple-system, BlinkMacSystemFont, ' . $secondary_fallback;

    $resolve = fn( $choice ) => $choice === 'primary' ? $primary_stack : $secondary_stack;

    $h1_stack = match( $h1_font_override ) {
        'primary'   => $primary_stack,
        'secondary' => $secondary_stack,
        default     => $resolve( $headings_font ),
    };
    ?>
<style id="theme-dynamic-font-families">
    :root {
        --font-primary:     <?php echo $primary_stack; ?>;
        --font-secondary:   <?php echo $secondary_stack; ?>;
        --font-body:        <?php echo $resolve( $body_text_font ); ?>;
        --font-headings:    <?php echo $resolve( $headings_font ); ?>;
        --font-eyebrows:    <?php echo $resolve( $eyebrows_font ); ?>;
        --font-breadcrumbs: <?php echo $resolve( $breadcrumbs_font ); ?>;
        --font-buttons:     <?php echo $resolve( $buttons_font ); ?>;
        --font-navigation:  <?php echo $resolve( $navigation_font ); ?>;
        --font-menu-top:    <?php echo $resolve( $top_bar_navigation_font ); ?>;
        --font-footer-items:  <?php echo $resolve( $navigation_footer_items_font ); ?>;
        --font-footer-label:  <?php echo $resolve( $navigation_footer_label_font ); ?>;
        --font-footer-contact-text:  <?php echo $resolve( $footer_contact_text_font ); ?>;
        --font-search:      <?php echo $resolve( $search_font ); ?>;
        --font-faq-title:   <?php echo $resolve( $faq_title_font ); ?>;
        --font-faq-text:    <?php echo $resolve( $faq_text_font ); ?>;
        --font-counter-title:    <?php echo $resolve( $counter_title_font ); ?>;
        --font-h1:          <?php echo $h1_stack; ?>;
    }
</style>
    <?php
}
add_action( 'wp_head', 'theme_dynamic_font_families', 3 );


// ---------------------------------------------------------------------------
// 3. Allow woff, woff2, ttf, otf uploads in WordPress Media Library
// ---------------------------------------------------------------------------
function theme_allow_font_mime_types( $mime_types ) {
    $mime_types['woff']  = 'font/woff';
    $mime_types['woff2'] = 'font/woff2';
    $mime_types['ttf']   = 'font/ttf';
    $mime_types['otf']   = 'font/otf';
    return $mime_types;
}
add_filter( 'upload_mimes', 'theme_allow_font_mime_types' );

function theme_fix_font_mime_check( $data, $file, $filename, $mimes ) {
    $ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

    $font_types = [
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'otf'   => 'font/otf',
    ];

    if ( isset( $font_types[ $ext ] ) ) {
        $data['ext']  = $ext;
        $data['type'] = $font_types[ $ext ];
    }

    return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'theme_fix_font_mime_check', 10, 4 );