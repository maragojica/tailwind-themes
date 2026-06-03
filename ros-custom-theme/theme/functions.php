<?php
/**
 * ROS Custom Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ROS_Custom_Theme
 */

if ( ! defined( 'ROS_CUSTOM_THEME_VERSION' ) ) {
	define( 'ROS_CUSTOM_THEME_VERSION', '1.0.0' );
}

if ( ! defined( 'ROS_CUSTOM_THEME_TYPOGRAPHY_CLASSES' ) ) {
	define(
		'ROS_CUSTOM_THEME_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

if ( ! function_exists( 'ros_custom_theme_setup' ) ) :
	function ros_custom_theme_setup() {
		load_theme_textdomain( 'ros-custom-theme', get_template_directory() . '/languages' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		register_nav_menus(
			array(
				'menu-primary'       => __( 'Primary', 'ros-custom-theme' ),
				'menu-mobile'        => __( 'Mobile', 'ros-custom-theme' ),
                'menu-info'        => __( 'Info', 'ros-custom-theme' ),
                'menu-header-top'        => __( 'Header Top', 'ros-custom-theme' ),
				'menu-footer-bottom' => __( 'Footer Bottom', 'ros-custom-theme' ),
				'menu-footer-1'      => __( 'Footer Menu 1', 'ros-custom-theme' ),
				'menu-footer-2'      => __( 'Footer Menu 2', 'ros-custom-theme' ),
				'menu-footer-3'      => __( 'Footer Menu 3', 'ros-custom-theme' ),
				'menu-footer-4'      => __( 'Footer Menu 4', 'ros-custom-theme' ),
				'menu-footer-5'      => __( 'Footer Menu 5', 'ros-custom-theme' ),
			)
		);
		add_theme_support( 'html5', array(
			'search-form', 'comment-form', 'comment-list',
			'gallery', 'caption', 'style', 'script',
		) );
		add_theme_support( 'customize-selective-refresh-widgets' );
		/*add_theme_support( 'editor-styles' );
		add_editor_style( 'style-editor.css' );*/
		add_theme_support( 'responsive-embeds' );
		remove_theme_support( 'block-templates' );
	}
endif;
add_action( 'after_setup_theme', 'ros_custom_theme_setup' );


/**
 * Register widget area.
 */
function ros_custom_theme_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer', 'ros-custom-theme' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Add widgets here to appear in your footer.', 'ros-custom-theme' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'ros_custom_theme_widgets_init' );

// ─────────────────────────────────────────────────────────────────────────────
// VIDEO DETECTION
// ─────────────────────────────────────────────────────────────────────────────
function ros_page_has_video() {
    $post = get_post();
    if ( ! $post ) return false;

    $transient_key = 'ros_has_video_' . $post->ID;
    $cached        = get_transient( $transient_key );
    if ( $cached !== false ) return (bool) $cached;

    $has_video = str_contains( $post->post_content, '"video"' )
              || str_contains( $post->post_content, 'class="player"' );

    set_transient( $transient_key, $has_video ? 1 : 0, 12 * HOUR_IN_SECONDS );
    return $has_video;
}

// ─────────────────────────────────────────────────────────────────────────────
// FORM DETECTION — Contact block (CF7 + Ninja Forms via ACF shortcode field)
// ─────────────────────────────────────────────────────────────────────────────
function ros_page_has_form() {
    $post = get_post();
    if ( ! $post ) return false;

    $transient_key = 'ros_has_form_' . $post->ID;
    $cached        = get_transient( $transient_key );
    if ( $cached !== false ) return (bool) $cached;

    $has_form = str_contains( $post->post_content, 'acf/contact' );

    set_transient( $transient_key, $has_form ? 1 : 0, 12 * HOUR_IN_SECONDS );
    return $has_form;
}

// ─────────────────────────────────────────────────────────────────────────────
// ENQUEUE SCRIPTS AND STYLES
// ─────────────────────────────────────────────────────────────────────────────
function ros_custom_theme_scripts() {

    // ── Main theme stylesheet
    wp_enqueue_style(
        'ros-custom-theme-style',
        get_stylesheet_uri(),
        array(),
        ROS_CUSTOM_THEME_VERSION
    );

    // ── Main JS — deferred in footer
    wp_enqueue_script(
        'ros-custom-theme-script',
        get_template_directory_uri() . '/js/script.min.js',
        array(),
        ROS_CUSTOM_THEME_VERSION,
        true
    );

    //Install node module for Plyr
    wp_enqueue_style(
        'plyr-css',
        get_theme_root_uri() . '/ros-custom-theme/node_modules/plyr/dist/plyr.css',
        array(),
        '3.7.8'
    );

    if ( ros_page_has_video() ) {
        wp_enqueue_script(
            'plyr-js',
            get_theme_root_uri() . '/ros-custom-theme/node_modules/plyr/dist/plyr.min.js',
            array(),
            '3.7.8',
            true // footer
        );
    }
     wp_enqueue_style(
        'owl-carousel-css',
        get_theme_root_uri() . '/ros-custom-theme/node_modules/owl.carousel/dist/assets/owl.carousel.min.css',
        array(),
        '2.3.4'
    );

    wp_enqueue_script(
        'owl-carousel-js',
        get_theme_root_uri() . '/ros-custom-theme/node_modules/owl.carousel/dist/owl.carousel.min.js',
        array( 'jquery' ),
        '2.3.4',
        true
    );

    // ── Comment reply 
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'ros_custom_theme_scripts' );

//Disable Ninja Forms Gutenberg block and assets, since we use it only via ACF shortcode in the contact block
add_action( 'init', function() {
    unregister_block_type( 'ninja-forms/form' );
    unregister_block_type( 'ninja-forms/submissions-table' );
}, 100 );

// ─────────────────────────────────────────────────────────────────────────────
// FLATPICKR — Date/Time Picker
// Only loads on pages containing the contact block
// ─────────────────────────────────────────────────────────────────────────────
function ros_enqueue_flatpickr() {
    if ( ! ros_page_has_form() ) return;

    // Install node module for Flatpickr
    wp_enqueue_style(
        'flatpickr-css',
        get_theme_root_uri() . '/ros-custom-theme/node_modules/flatpickr/dist/flatpickr.min.css',
        array(),
        '4.6.13'
    );

    wp_enqueue_script(
        'flatpickr-js',
        get_theme_root_uri() . '/ros-custom-theme/node_modules/flatpickr/dist/flatpickr.min.js',
        array(),
        '4.6.13',
        true
    );

    wp_add_inline_script( 'flatpickr-js', '
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".datetime-picker", {
                enableTime: true,
                dateFormat: "Y-m-d h:i K",
                time_24hr: false,
                minDate: "today",
                minuteIncrement: 15
            });
        });
    ' );
}
add_action( 'wp_enqueue_scripts', 'ros_enqueue_flatpickr' );

// ─────────────────────────────────────────────────────────────────────────────
// DEFER JS
// ─────────────────────────────────────────────────────────────────────────────
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {

    $defer_handles = array(
        'ros-custom-theme-script',
        'header-mobile-menu',
        'header-sticky',
        'header-search',
        'lazysizes',
        'plyr-js',
        'flatpickr-js',
    );

    if ( ! in_array( $handle, $defer_handles, true ) ) {
        return $tag;
    }

    if ( str_contains( $tag, ' defer' ) || str_contains( $tag, ' defer=' ) ) {
        return $tag;
    }

    return str_replace( '<script ', '<script defer ', $tag );

}, 10, 3 );

// ─────────────────────────────────────────────────────────────────────────────
// ASYNC CSS 
// ─────────────────────────────────────────────────────────────────────────────
add_filter( 'style_loader_tag', function( $tag, $handle ) {

    $async_handles = array(
        'plyr-css', 
        'flatpickr-css',
        'owl-carousel-css'
    );

    if ( ! in_array( $handle, $async_handles, true ) ) {
        return $tag;
    }

    preg_match( "/href='([^']+)'/", $tag, $matches );
    if ( empty( $matches[1] ) ) return $tag;
    $href = $matches[1];

    return '<link rel="preload" as="style" href="' . $href . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n"
         . '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";

}, 10, 2 );

/**
 * Enqueue the block editor script.
 */
function ros_custom_theme_enqueue_block_editor_script() {
	$current_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if (
		$current_screen &&
		$current_screen->is_block_editor() &&
		'widgets' !== $current_screen->id
	) {
		wp_enqueue_script(
			'ros-custom-theme-editor',
			get_template_directory_uri() . '/js/block-editor.min.js',
			array( 'wp-blocks', 'wp-edit-post' ),
			ROS_CUSTOM_THEME_VERSION,
			true
		);
		wp_add_inline_script(
            'ros-custom-theme-editor',
            "tailwindTypographyClasses = '" . esc_attr( ROS_CUSTOM_THEME_TYPOGRAPHY_CLASSES ) . "'.split(' ');",
            'before'
        );
	}
}
add_action( 'enqueue_block_editor_assets', 'ros_custom_theme_enqueue_block_editor_script' );

/**
 * Add the Tailwind Typography classes to TinyMCE.
 */
function ros_custom_theme_tinymce_add_class( $settings ) {
	$settings['body_class'] = ROS_CUSTOM_THEME_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'ros_custom_theme_tinymce_add_class' );

/**
 * Limit the block editor to heading levels supported by Tailwind Typography.
 */
function ros_custom_theme_modify_heading_levels( $args, $block_type ) {
	if ( 'core/heading' !== $block_type ) return $args;
	$args['attributes']['levelOptions']['default'] = array( 2, 3, 4 );
	return $args;
}
add_filter( 'register_block_type_args', 'ros_custom_theme_modify_heading_levels', 10, 2 );

// ─────────────────────────────────────────────────────────────────────────────
// LAZY LOAD
// Native WordPress lazy load
// ─────────────────────────────────────────────────────────────────────────────


add_filter( 'wp_lazy_loading_enabled', '__return_true' );

// Disable EWWW lazy load — we handle it natively
add_filter( 'ewww_image_optimizer_lazy_load', '__return_false' );

// Add loading="lazy" to content images that don't have it yet
add_filter( 'the_content', function( $content ) {
    return preg_replace(
        '/<img(?![^>]*loading=)/',
        '<img loading="lazy"',
        $content
    );
});

/**
 * Activate Accessibility for links
 */
function add_attribute_to_current_menu_item( $atts, $item, $args ) {
    $atts['aria-label'] = $item->title;
    $atts['tabindex']   = 0;
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'add_attribute_to_current_menu_item', 10, 3 );

/**
 * Register Thumbnail Sizes
 */
function custom_thumbnail_size() {

    // ── Hero background sizes
    add_image_size( 'hero-mobile',    480,  0, false ); // phones 1x
    add_image_size( 'hero-mobile-2x', 620,  0, false ); // phones 2x retina
    add_image_size( 'hero-tablet',    1024, 0, false ); // tablets
    add_image_size( 'hero-desktop',   1920, 0, false ); // desktop
    add_image_size( 'hero-xlarge',    2560, 0, false ); // large monitors
    add_image_size( 'hero-4k',        3840, 0, false ); // 4K

    // ── Hero media image sizes (stacks below text, container max 1440px)
    add_image_size( 'hero-media-sm',     480,  0, false );
    add_image_size( 'hero-media-sm-2x',  620,  0, false );
    add_image_size( 'hero-media-md',     768,  0, false );
    add_image_size( 'hero-media-xl',     1024, 0, false );
    add_image_size( 'hero-media-2xl',    1440, 0, false );
    add_image_size( 'hero-media-2xl-2x', 2880, 0, false );

    // ── General content image sizes
    add_image_size( 'general-small',  400,  0, false );
    add_image_size( 'general-medium', 800,  0, false );
    add_image_size( 'general-large',  1440, 0, false );
    add_image_size( 'general-xlarge', 2880, 0, false );

    // Back and Forth image sizes
    add_image_size( 'bf-media-mob-2x',  750,  0, false );
    add_image_size( 'bf-media-desk',    640,  0, false );
    add_image_size( 'bf-media-desk-lg', 720,  0, false );
    add_image_size( 'bf-media-full-xl', 1800, 0, false );
}
add_action( 'after_setup_theme', 'custom_thumbnail_size' );

/**
 * Enable SVG and WebP uploads
 */
add_filter( 'upload_mimes', 'custom_upload_mimes' );
function custom_upload_mimes( $existing_mimes = array() ) {
    $existing_mimes['svg']  = 'image/svg+xml';
    $existing_mimes['webp'] = 'image/webp';
    return $existing_mimes;
}
// Disable emojis — loads extra scripts/styles on every admin page
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles',  'print_emoji_styles' );

// Disable the admin color scheme picker (small but adds a DB query)
remove_action( 'admin_color_scheme_picker', 'admin_color_scheme_picker' );

// Disable XML-RPC if not needed
add_filter( 'xmlrpc_enabled', '__return_false' );

// Disable application passwords UI (not needed for this setup)
add_filter( 'wp_is_application_passwords_available', '__return_false' );

// Disable dashicons on frontend (already not used)
add_action( 'wp_enqueue_scripts', function() {
    if ( ! is_admin_bar_showing() ) {
        wp_deregister_style( 'dashicons' );
    }
});

/**
 * Disable post revisions
 */
add_filter( 'wp_revisions_to_keep', function( $num, $post ) {
    return 0;
}, 10, 2 );

/**
 * Open external links in new tab
 */
function open_external_links_in_new_tab( $content ) {
    if ( is_admin() ) return $content;
    return preg_replace_callback(
        '#<a[^>]+href=["\'](http[s]?://[^"\']+)["\'][^>]*>#i',
        function( $matches ) {
            $host      = parse_url( home_url(), PHP_URL_HOST );
            $link_host = parse_url( $matches[1], PHP_URL_HOST );
            if ( $host && $link_host && $host !== $link_host ) {
                return preg_replace( '/<a/i', '<a target="_blank" rel="noopener noreferrer"', $matches[0] );
            }
            return $matches[0];
        },
        $content
    );
}
add_filter( 'the_content', 'open_external_links_in_new_tab' );

// ─────────────────────────────────────────────────────────────────────────────
// WP HEAD — Preloads for LCP performance
// Priority 1 = runs before everything else in <head>
// ─────────────────────────────────────────────────────────────────────────────
add_action( 'wp_head', function() {

    // ── Plyr JS preload — only on pages with video
    // rel=preload downloads silently in background, never blocks render
    if ( ros_page_has_video() ) {
        echo '<link rel="preload" as="script" href="'
            . esc_url( get_theme_root_uri() . '/ros-custom-theme/node_modules/plyr/dist/plyr.min.js' )
            . '">' . "\n";
    }

    // ── Flatpickr preload — only on pages with contact form
    if ( ros_page_has_form() ) {
        echo '<link rel="preload" as="script" href="'
            . esc_url( get_theme_root_uri() . '/ros-custom-theme/node_modules/flatpickr/dist/flatpickr.min.js' )
            . '">' . "\n";
    }

    $post_id = get_the_ID();
    if ( ! $post_id ) return;

    // ── Back & Forth LCP image preload
    $bf_img = get_transient( 'ros_lcp_bf_img_' . $post_id );
    if ( $bf_img ) {
        echo '<link rel="preload" as="image"'
            . ' href="'        . esc_url( $bf_img['src_mob_1x'] ) . '"'
            . ' imagesrcset="'
                . esc_url( $bf_img['src_mob_1x'] ) . ' ' . $bf_img['w_mob_1x'] . 'w, '
                . esc_url( $bf_img['src_mob_2x'] ) . ' ' . $bf_img['w_mob_2x'] . 'w, '
                . esc_url( $bf_img['src_tab_1x'] ) . ' ' . $bf_img['w_tab_1x'] . 'w"'
            . ' imagesizes="calc(100vw - 2rem)"'
            . ' media="(max-width: 1023px)"'
            . ' fetchpriority="high">' . "\n";

        echo '<link rel="preload" as="image"'
            . ' href="'        . esc_url( $bf_img['src_desk_1x'] ) . '"'
            . ' imagesrcset="'
                . esc_url( $bf_img['src_desk_1x'] ) . ' ' . $bf_img['w_desk_1x'] . 'w, '
                . esc_url( $bf_img['src_desk_lg'] ) . ' ' . $bf_img['w_desk_lg'] . 'w, '
                . esc_url( $bf_img['src_desk_2x'] ) . ' ' . $bf_img['w_desk_2x'] . 'w, '
                . esc_url( $bf_img['src_full_xl'] ) . ' ' . $bf_img['w_full_xl'] . 'w"'
            . ' imagesizes="' . esc_attr( $bf_img['sizes'] ) . '"'
            . ' media="(min-width: 1024px)"'
            . ' fetchpriority="high">' . "\n";
    }
     // ── Featured News LCP image preload (single background-image URL)
    $fn_img = get_transient( 'ros_lcp_fn_img_' . $post_id );
    if ( $fn_img ) {
        echo '<link rel="preload" as="image"'
            . ' href="' . esc_url( $fn_img ) . '"'
            . ' fetchpriority="high">' . "\n";
    }

    // ── Hero background image preload
    $bg = get_transient( 'ros_lcp_bg_' . $post_id );
    if ( $bg ) {
        echo '<link rel="preload" as="image"
            href="'        . esc_url( $bg['mob_sm'] ) . '"
            imagesrcset="' . esc_url( $bg['mob_sm'] ) . ' 480w, ' . esc_url( $bg['mob_md'] ) . ' 1024w"
            imagesizes="100vw"
            media="(max-width: 767px)"
            fetchpriority="high">' . "\n";

        echo '<link rel="preload" as="image"
            href="'        . esc_url( $bg['desk'] ) . '"
            imagesrcset="' . esc_url( $bg['desk'] ) . ' 1920w, ' . esc_url( $bg['desk_xl'] ) . ' 2560w"
            imagesizes="100vw"
            media="(min-width: 768px) and (max-width: 2559px)"
            fetchpriority="high">' . "\n";

        echo '<link rel="preload" as="image"
            href="'        . esc_url( $bg['bg_4k'] ) . '"
            imagesrcset="' . esc_url( $bg['bg_4k'] ) . ' 3840w"
            imagesizes="100vw"
            media="(min-width: 2560px)"
            fetchpriority="high">' . "\n";
    }

    // ── Hero background video poster preload
    $bg_poster = get_transient( 'ros_lcp_bg_poster_' . $post_id );
    if ( $bg_poster ) {
        echo '<link rel="preload" as="image" href="' . esc_url( $bg_poster ) . '" fetchpriority="high">' . "\n";
    }

    // ── Hero media image preload
    $img = get_transient( 'ros_lcp_media_img_' . $post_id );
    if ( $img && ! empty( $img['src_mob_xs'] ) ) {
        echo '<link rel="preload" as="image"'
            . ' href="'        . esc_url( $img['src_mob_xs'] ) . '"'
            . ' imagesrcset="' . esc_url( $img['src_mob_xs'] ) . ' ' . $img['w_mob_xs'] . 'w, '
                               . esc_url( $img['src_mob_sm'] ) . ' ' . $img['w_mob_sm'] . 'w"'
            . ' imagesizes="calc(100vw - 2rem)"'
            . ' media="(max-width: 479px)"'
            . ' fetchpriority="high">' . "\n";
    }

    if ( $img && ! empty( $img['src_mob_sm'] ) ) {
        echo '<link rel="preload" as="image"'
            . ' href="'        . esc_url( $img['src_mob_sm'] ) . '"'
            . ' imagesrcset="' . esc_url( $img['src_mob_sm'] )    . ' ' . $img['w_mob_sm']    . 'w, '
                               . esc_url( $img['src_mob_sm_2x'] ) . ' ' . $img['w_mob_sm_2x'] . 'w, '
                               . esc_url( $img['src_mob_md'] )    . ' ' . $img['w_mob_md']    . 'w"'
            . ' imagesizes="calc(100vw - 4rem)"'
            . ' media="(min-width: 480px) and (max-width: 767px)"'
            . ' fetchpriority="high">' . "\n";

        echo '<link rel="preload" as="image"'
            . ' href="'        . esc_url( $img['src_desk_xl'] ) . '"'
            . ' imagesrcset="' . esc_url( $img['src_desk_xl'] )   . ' ' . $img['w_desk_xl']   . 'w, '
                               . esc_url( $img['src_desk_2xl'] )  . ' ' . $img['w_desk_2xl']  . 'w, '
                               . esc_url( $img['src_desk_2xl2'] ) . ' ' . $img['w_desk_2xl2'] . 'w"'
            . ' imagesizes="min(100vw, 1440px)"'
            . ' media="(min-width: 768px)"'
            . ' fetchpriority="high">' . "\n";
    }

}, 1 );

// ─────────────────────────────────────────────────────────────────────────────
// PRECONNECT — only on pages that actually have video
// Avoids unused preconnect warnings on non-video pages
// ─────────────────────────────────────────────────────────────────────────────
add_action( 'wp_head', function() {
    if ( ! ros_page_has_video() ) return;

    $origins = [
        'https://www.youtube-nocookie.com',
        'https://i.ytimg.com',
        'https://vimeo.com',
    ];
    foreach ( $origins as $origin ) {
        echo '<link rel="preconnect" href="' . esc_url( $origin ) . '" crossorigin>' . "\n";
    }
}, 2 );

// ─────────────────────────────────────────────────────────────────────────────
// CLEAR LCP TRANSIENTS on post save
// ─────────────────────────────────────────────────────────────────────────────
add_action( 'save_post', function( $post_id ) {
    delete_transient( 'ros_lcp_fn_img_'   . $post_id );
    delete_transient( 'ros_lcp_bf_img_'   . $post_id );
    delete_transient( 'ros_lcp_bg_'       . $post_id );
    delete_transient( 'ros_lcp_bg_poster_'. $post_id );
    delete_transient( 'ros_lcp_media_img_'. $post_id );
    delete_transient( 'ros_lcp_poster_'   . $post_id );
    delete_transient( 'ros_has_video_'    . $post_id ); 
    delete_transient( 'ros_has_form_'      . $post_id );
} );

/**
 * Filter search results by title only
 */
function filter_search_by_title_only( $search, $query ) {
    global $wpdb;
    if ( $query->is_search() && ! is_admin() && $query->is_main_query() && is_search() ) {
        $search_term = $query->get( 's' );
        if ( ! empty( $search_term ) ) {
            $search = $wpdb->prepare(
                " AND {$wpdb->posts}.post_title LIKE %s ",
                '%' . $wpdb->esc_like( $search_term ) . '%'
            );
        }
    }
    return $search;
}
add_filter( 'posts_search', 'filter_search_by_title_only', 10, 2 );

add_action( 'admin_head', function() {
    $screen = get_current_screen();
    if ( $screen && $screen->post_type === 'wp_block' ) {
        echo '<style>
            .interface-complementary-area,
            .interface-interface-skeleton__sidebar {
                width: 100vw !important;
                min-width: 100vw !important;
            }
            .editor-layout__content {
                margin-right: 100vw !important;
            }
            .edit-post-layout .editor-layout__content {
                margin-right: 100vw !important;
            }
            .interface-interface-skeleton__body {
                flex-direction: column;
            }
        </style>';
    }
} );


add_action( 'admin_head', function() {
    $screen = get_current_screen();
    if ( ! $screen || ! $screen->is_block_editor() ) return;
    ?>
    <script>
    wp.domReady( function() {
        const observer = new MutationObserver( function() {
            document.querySelectorAll(
                '.block-editor-block-toolbar__slot .components-button'
            ).forEach( function( btn ) {
                if ( btn.textContent.trim() === 'Edit original' ) {
                    btn.style.display = 'none';
                }
            });
        });

        observer.observe( document.body, {
            childList: true,
            subtree: true
        });
    });
    </script>
    <?php
} );

// Adding "Patterns" menu item in the admin sidebar
add_action( 'admin_menu', function() {
    add_menu_page(
        'Patterns', 'Patterns', 'edit_posts',
        'edit.php?post_type=wp_block', '',
        'dashicons-layout', 25
    );
} );

function reduce_autosave_interval() {
    wp_localize_script( 'autosave', 'autosaveL10n', array(
        'autosaveInterval' => 300,
    ) );
}
add_action( 'enqueue_block_editor_assets', 'reduce_autosave_interval' );



add_filter( 'should_load_remote_block_patterns', '__return_false' );

//remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );

add_filter( 'block_editor_settings_all', function( $settings ) {
    $settings['fontLibraryEnabled']        = false;
    $settings['supportsTemplatePartsMode'] = false; 
    return $settings;
} );

/**
 * Required files
 */
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/admin/general-settings.php';
require get_template_directory() . '/inc/admin/acf-functions.php';
require get_template_directory() . '/inc/config/header-system.php';
require get_template_directory() . '/inc/config/footer-system.php';
require get_template_directory() . '/inc/config/font-family.php';

/**
 * Theme config files - Frontend + ACF Options pages only
 */
function ros_load_theme_config_files() {
    $screen          = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $is_options_page = $screen && strpos( $screen->id, 'acf-options' ) !== false;
    $is_block_editor = $screen && $screen->is_block_editor();

    if ( ! is_admin() || $is_options_page || $is_block_editor ) {
        require get_template_directory() . '/inc/brand/brand-colors.php';
        require get_template_directory() . '/inc/config/paddings.php';
        require get_template_directory() . '/inc/config/typography.php';
        require get_template_directory() . '/inc/config/buttons.php';
        require get_template_directory() . '/inc/config/dynamic-components.php';
    }
}
add_action( 'after_setup_theme', 'ros_load_theme_config_files' );

/**
 * Posts Block Rest API
 */
function register_lazy_posts_block_endpoint() {
    register_rest_route('ro-posts-block/v1', '/get-posts/', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'lazy_posts_block_callback',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'register_lazy_posts_block_endpoint');

function lazy_posts_block_callback($request) {
    $posts_per_page = isset($request['per_page']) ? intval($request['per_page']) : 6;
    $page           = isset($request['page'])     ? intval($request['page'])     : 1;
    $category       = isset($request['category']) ? $request['category']         : '';
    $post_type      = isset($request['postype'])  ? $request['postype']          : 'post';
    $filter_categories = isset($request['filter_categories']) ? $request['filter_categories']  : [];
    $cat_taxonomy   = 'category';

     if (!is_array($filter_categories)) {
        $filter_categories = array_filter(array_map('intval', explode(',', $filter_categories)));
    } else {
        $filter_categories = array_map('intval', $filter_categories);
    }

    $args = array(
        'post_type'      => $post_type,
        'posts_per_page' => $posts_per_page,
        'orderby'        => 'post_date',
        'order'          => 'DESC',
        'paged'          => $page,
        'post_status'    => 'publish',
    );

    if ( ! empty( $category ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => $cat_taxonomy,
                'field'    => 'term_id',
                 'terms'    => (array) intval($category),
                'operator' => 'IN',
            ),
        );
    } elseif (!empty($filter_categories)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => $cat_taxonomy,
                'field'    => 'term_id',
                'terms'    => $filter_categories,
                'operator' => 'IN',
            ),
        );
    }

    $query      = new WP_Query( $args );
    $posts_data = array();

    foreach ( $query->posts as $post ) {

        // Categories
        $categories           = get_the_terms( $post->ID, $cat_taxonomy );
        $category_names       = [];
        $category_names_simple = '';

        if ( is_array( $categories ) && ! empty( $categories ) ) {
            foreach ( $categories as $term ) {
                if ( strtolower( $term->name ) !== 'all' ) {
                    $category_names[]      = $term->name;
                    $category_names_simple .= $term->name . ' ';
                }
            }
        }

        // Short description — matches posts block logic
        $word_limit        = 30;
        $short_description = '';
        if ( ! empty( $post->post_excerpt ) ) {
            $short_description = wpautop( $post->post_excerpt );
        } else {
            $short_description = wpautop(
                wp_trim_words(
                    strip_shortcodes( $post->post_content ),
                    $word_limit,
                    '&hellip;'
                )
            );
        }

        $posts_data[] = array(
            'id'                => $post->ID,
            'title'             => $post->post_title,
            'short_description' => $short_description,
            'date'              => $post->post_date,
            'permalink'         => get_permalink( $post->ID ),
            'featured_image_src'=> get_the_post_thumbnail_url( $post->ID, 'full' ) ?: '',
            'categories'        => $category_names,
            'postype'           => $post_type,
            'categories_simple' => trim( $category_names_simple ),
        );
    }

    $response = new WP_REST_Response( $posts_data, 200 );
    $response->header( 'X-WP-Total', $query->found_posts );

    return $response;
}


/**
 * Render a hero decorative image
 * Used by acf/hero block template
 *
 * @param array $deco Single row from deco_images repeater
 */
function ros_render_hero_deco( $deco ) {
    if ( empty( $deco['image_deco'] ) ) return;

    $image    = $deco['image_deco'];
    $image_id = $image['ID'] ?? 0;
    $mime     = $image['mime_type'] ?? '';
    $is_svg   = $mime === 'image/svg+xml';

    $max_width_desktop = ! empty( $deco['max_width_desktop'] ) ? (int) $deco['max_width_desktop'] : 160;
    $max_width_mobile  = ! empty( $deco['max_width_mobile'] )  ? (int) $deco['max_width_mobile']  : 80;
    $pos_h             = $deco['pos_h']    ?? 'left';
    $pos_v             = $deco['pos_v']    ?? 'center';
    $offset_h          = $deco['offset_h'] ?? '';
    $offset_v          = $deco['offset_v'] ?? '';
    $hide_mobile       = ! empty( $deco['hide_mobile'] );

    // ── Position ──────────────────────────────────────────────────────────────
    $style_h = '';
    if ( $offset_h !== '' && $offset_h !== null ) {
        $style_h = ( $pos_h === 'right' )
            ? 'right:' . (int) $offset_h . '%;'
            : 'left:'  . (int) $offset_h . '%;';
    } else {
        $style_h = ( $pos_h === 'right' ) ? 'right:0;' : 'left:0;';
    }

    $style_v     = '';
    $transform_v = '';
    if ( $offset_v !== '' && $offset_v !== null ) {
        $style_v = ( $pos_v === 'bottom' )
            ? 'bottom:' . (int) $offset_v . '%;'
            : 'top:'    . (int) $offset_v . '%;';
    } else {
        switch ( $pos_v ) {
            case 'top':    $style_v = 'top:0;';    break;
            case 'bottom': $style_v = 'bottom:0;'; break;
            case 'center':
            default:
                $style_v     = 'top:50%;';
                $transform_v = 'translateY(-50%)';
                break;
        }
    }

    $transform_style = $transform_v ? 'transform:' . $transform_v . ';' : '';

    $inline_style = 'position:absolute;z-index:1;pointer-events:none;'
        . $style_h
        . $style_v
        . $transform_style
        . '--deco-w-desktop:' . $max_width_desktop . 'px;'
        . '--deco-w-mobile:'  . $max_width_mobile  . 'px;';

    $wrap_class = 'hero-deco' . ( $hide_mobile ? ' hero-deco--hide-mobile' : '' );

    // ── Dimensions ────────────────────────────────────────────────────────────
    $width  = ! empty( $image['width'] )  ? (int) $image['width']  : 0;
    $height = ! empty( $image['height'] ) ? (int) $image['height'] : 0;

    // SVG: WordPress returns 0x0 — parse the file for real dimensions
    if ( $is_svg && $image_id && ( $width === 0 || $height === 0 ) ) {
        $svg_path = get_attached_file( $image_id );
        if ( $svg_path && file_exists( $svg_path ) ) {
            $svg = @file_get_contents( $svg_path );
            if ( $svg ) {
                // viewBox is most reliable: "0 0 W H"
                if ( preg_match( '/viewBox=["\'][\d.]+ [\d.]+ ([\d.]+) ([\d.]+)["\']/', $svg, $m ) ) {
                    $width  = (int) $m[1];
                    $height = (int) $m[2];
                // Fallback: explicit width/height attrs on <svg>
                } elseif (
                    preg_match( '/width=["\'](\d+)["\']/', $svg, $mw ) &&
                    preg_match( '/height=["\'](\d+)["\']/', $svg, $mh )
                ) {
                    $width  = (int) $mw[1];
                    $height = (int) $mh[1];
                }
            }
        }
    }

    // ── src + srcset ──────────────────────────────────────────────────────────
    $src         = $image['url'];
    $srcset_attr = '';

    if ( ! $is_svg && $image_id ) {
        // Pick a registered WP size close to 2× desktop width (retina)
        $target   = $max_width_desktop * 2;
        $wp_size  = $target <= 400 ? 'medium' : 'large';

        $img_data = wp_get_attachment_image_src( $image_id, $wp_size );
        if ( $img_data ) {
            $src = $img_data[0];
        }

        $srcset_raw = wp_get_attachment_image_srcset( $image_id, $wp_size );
        if ( $srcset_raw ) {
            $srcset_attr = 'srcset="' . esc_attr( $srcset_raw ) . '" '
                         . 'sizes="(max-width:767px) ' . $max_width_mobile . 'px, '
                         . $max_width_desktop . 'px"';
        }
    }
    // SVGs scale natively — original src, no srcset needed
    ?>
    <div
        class="<?php echo esc_attr( $wrap_class ); ?>"
        style="<?php echo esc_attr( $inline_style ); ?>"
        aria-hidden="true"
    >
        <img
            src="<?php echo esc_url( $src ); ?>"
            <?php echo $srcset_attr; ?>
            alt=""
            role="presentation"
            aria-hidden="true"
            <?php if ( $width )  : ?>width="<?php echo esc_attr( $width ); ?>"<?php endif; ?>
            <?php if ( $height ) : ?>height="<?php echo esc_attr( $height ); ?>"<?php endif; ?>
            loading="lazy"
            decoding="async"
            fetchpriority="low"
            class="hero-deco__img"
        />
    </div>
    <?php
}
// ─────────────────────────────────────────────────────────────────────────────
// Button icon helper
// ─────────────────────────────────────────────────────────────────────────────
function ros_hero_render_button_icon( string $action, $icon_svg, string $align ): string {
    $side  = ( $align === 'left' ) ? 'me-2' : 'ms-2';
    $class = 'link-icon ' . $side;

    switch ( $action ) {
        case 'is_external':
            return '<span class="external-link-icon ' . $class . '" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 11.75V1.90272H7.24007V3.26624H1.45052V10.3873H9.64416V6.24238H11.0955V11.75H0ZM5.06166 6.32098L10.8929 1.36274H7.81566V0H13.5577L13.4999 0.0861667V5.41283H12.0496V2.1902L6.03525 7.33148L5.06166 6.32098Z"/></svg>
            </span>';

        case 'is_download':
            return '<span class="download-link-icon ' . $class . '" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 13" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.75776 11.3655H12.2935V11.265C12.2935 10.4836 12.2935 9.70236 12.2935 8.9212C12.2953 8.71607 12.3805 8.51915 12.5321 8.36991C12.6836 8.22067 12.8904 8.13016 13.1108 8.11652C13.3312 8.10289 13.549 8.16715 13.7206 8.2964C13.8921 8.42565 14.0047 8.61034 14.0358 8.81344C14.0427 8.85243 14.0467 8.89182 14.0479 8.93131C14.0479 10.0098 14.0479 11.0883 14.0479 12.1669C14.0524 12.3511 13.9891 12.5313 13.8685 12.6777C13.748 12.8241 13.5773 12.928 13.3846 12.9723C13.3078 12.9903 13.2289 12.9992 13.1497 12.9989C9.06171 13.0002 4.97371 13.0002 0.885714 12.9989C0.769621 13.0007 0.654301 12.981 0.546534 12.9409C0.438766 12.9007 0.340725 12.841 0.258175 12.7652C0.175625 12.6894 0.110231 12.599 0.0658376 12.4994C0.0214442 12.3997 -0.00105265 12.2929 -0.000330599 12.1851C-0.00281949 11.0873 -0.00281949 9.98903 -0.000330599 8.89029C0.00713012 8.68813 0.0954623 8.4958 0.247421 8.35086C0.39938 8.20593 0.604056 8.11878 0.821491 8.10644C1.03893 8.09409 1.25351 8.15744 1.42335 8.28411C1.59319 8.41078 1.7061 8.59168 1.74003 8.79149C1.74968 8.85853 1.75467 8.92608 1.75496 8.99371C1.756 9.75234 1.756 10.511 1.75496 11.2696V11.364"/><path d="M7.92496 6.9368C8.13029 6.7442 8.33562 6.55161 8.54096 6.35902C8.99518 5.93638 9.44722 5.51171 9.90549 5.09282C10.0144 4.9877 10.1519 4.91177 10.3033 4.87299C10.4548 4.83422 10.6147 4.83403 10.7662 4.87245C10.9178 4.91087 11.0554 4.98648 11.1647 5.09134C11.2739 5.1962 11.3507 5.32644 11.387 5.46838C11.4272 5.6075 11.4255 5.75421 11.3821 5.8925C11.3387 6.0308 11.2553 6.15539 11.1409 6.25271C10.0576 7.25997 8.97361 8.26646 7.88886 9.27217C7.8114 9.34411 7.73331 9.41662 7.65678 9.48884C7.57482 9.56837 7.47633 9.63162 7.36728 9.67479C7.25823 9.71795 7.14088 9.74012 7.02233 9.73996C6.90379 9.7398 6.78651 9.71731 6.6776 9.67384C6.56869 9.63038 6.4704 9.56686 6.38869 9.48711C5.22721 8.40859 4.06573 7.32959 2.90425 6.25011C2.79098 6.15022 2.70859 6.02398 2.66565 5.88452C2.62271 5.74506 2.62078 5.59746 2.66006 5.45707C2.69934 5.31668 2.7784 5.18863 2.88902 5.08621C2.99964 4.9838 3.13779 4.91077 3.28909 4.87471C3.43959 4.83418 3.59928 4.83345 3.7502 4.8726C3.90113 4.91174 4.0373 4.98921 4.1434 5.09629C4.77392 5.67946 5.40329 6.26369 6.03153 6.84898C6.06264 6.87786 6.09376 6.91138 6.12331 6.94257L6.1482 6.93449C6.1482 6.89423 6.1482 6.85408 6.1482 6.81402C6.1482 5.24593 6.1482 3.67775 6.1482 2.10946C6.1482 1.66496 6.1482 1.22055 6.1482 0.776242C6.14587 0.576299 6.22292 0.382562 6.36464 0.232019C6.50636 0.0814758 6.70283 -0.0153273 6.91653 -0.0399088C7.13024 -0.0644902 7.34621 -0.0151279 7.5232 0.0987538C7.7002 0.212636 7.82583 0.383059 7.87611 0.577487C7.89488 0.651801 7.90396 0.727938 7.90318 0.804265C7.90463 2.81127 7.90463 4.81818 7.90318 6.825V6.92582L7.92433 6.93709"/></svg>
            </span>';

        case 'is_email':
            return '<span class="email-link-icon ' . $class . '" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 14 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.44606 3C1.61444 3 0.939819 3.67462 0.939819 4.50625C0.939819 4.52832 0.939819 4.54795 0.942272 4.57003H0.939819V10.8501C0.939819 11.7161 1.64388 12.4202 2.50985 12.4202H11.93C12.796 12.4202 13.5 11.7161 13.5 10.8501V4.57003H13.4976C13.4976 4.54795 13.5 4.52832 13.5 4.50625C13.5 3.67462 12.8254 3 11.9938 3H2.44606ZM12.3225 6.14741V10.8501C12.3225 11.066 12.1459 11.2426 11.93 11.2426H2.50985C2.29397 11.2426 2.11734 11.066 2.11734 10.8501V6.14741L5.91484 9.02743C6.68514 9.61374 7.75227 9.61374 8.52502 9.02743L12.3225 6.14741ZM2.11734 4.50625C2.11734 4.32471 2.26453 4.17752 2.44606 4.17752H11.9938C12.1753 4.17752 12.3225 4.32471 12.3225 4.50625C12.3225 4.60928 12.2735 4.70741 12.1925 4.76873L7.8136 8.09032C7.46279 8.35527 6.97707 8.35527 6.62626 8.09032L2.24736 4.76873C2.1664 4.70741 2.11734 4.60928 2.11734 4.50625Z"/></svg>
            </span>';

        case 'is_user':
            return '<span class="user-link-icon ' . $class . '" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false"><path d="M13.1111 6.11111C13.1111 7.82933 11.7182 9.22222 9.99999 9.22222C8.28177 9.22222 6.88888 7.82933 6.88888 6.11111C6.88888 4.39289 8.28177 3 9.99999 3C11.7182 3 13.1111 4.39289 13.1111 6.11111Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.99999 11.5556C6.9931 11.5556 4.55554 13.9931 4.55554 17H15.4444C15.4444 13.9931 13.0069 11.5556 9.99999 11.5556Z" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>';

        case 'custom':
            if ( ! $icon_svg ) return '';
            $svg_path = get_attached_file( $icon_svg['ID'] );
            if ( ! $svg_path || ! file_exists( $svg_path ) ) return '';
            $svg_content = file_get_contents( $svg_path );
            $svg_content = str_replace( '<svg', '<svg aria-hidden="true" focusable="false" fill="currentColor" width="18" height="18"', $svg_content );
            return '<span class="custom-link-icon ' . $class . '" aria-hidden="true">' . $svg_content . '</span>';
    }

    return '';
}

// ─────────────────────────────────────────────────────────────────────────────
// FAQ BLOCK — Button row helper
// ─────────────────────────────────────────────────────────────────────────────
function ros_render_faq_buttons( array $buttons, string $btn_align_class ): string {
    if ( empty( $buttons ) ) return '';
    ob_start();
    ?>
    <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col <?php echo esc_attr( $btn_align_class ); ?>">
        <?php foreach ( $buttons as $button ) :
            $button_link   = $button['button'];
            $button_size   = $button['button_size'];
            $button_style  = $button['button_style'];
            $button_action = $button['button_action'];
            $icon_svg      = $button['icon_svg'];
            $icon_align    = $button['icon_align'];
            $btn_icon_class = ( $icon_align === 'left' ) ? ' flex-row-reverse' : '';
            if ( ! $button_link ) continue;
            $url    = $button_link['url'];
            $title  = $button_link['title'];
            $target = $button_link['target'] ?: '_self';
        ?>
            <div class="position-relative flex">
                <a href="<?php echo esc_url( $url ); ?>"
                   role="button" tabindex="0"
                   target="<?php echo esc_attr( $target ); ?>"
                   aria-label="<?php echo esc_attr( $title ); ?>"
                   title="<?php echo esc_attr( $title ); ?>"
                   class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center <?php echo esc_attr( $btn_icon_class ); ?>">
                    <?php echo esc_html( $title ); ?>
                    <?php echo ros_hero_render_button_icon( $button_action, $icon_svg, $icon_align ); ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

// ─────────────────────────────────────────────────────────────────────────────
// BREADCRUMBS — reusable helper for ACF blocks
// Visual output renders per block, schema collected once and output in footer
// Usage: ros_render_breadcrumbs( $breadcrumbs, $contain_class, $halignment, $custom_width_value );
// ─────────────────────────────────────────────────────────────────────────────
function ros_render_breadcrumbs( array $breadcrumbs, string $contain_class = 'container', string $halignment = 'left', string $custom_width_value = '' ): void {
    if ( empty( $breadcrumbs ) ) return;

    $breadcrumb_count = count( $breadcrumbs );
    $current_index    = 0;

    // ── Register schema only from the first breadcrumb trail on the page
    if ( empty( $GLOBALS['ros_breadcrumb_schema'] ) ) {
        $schema_items = [];
        foreach ( $breadcrumbs as $i => $crumb ) {
            $item = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => wp_strip_all_tags( $crumb['title'] ),
            ];
            if ( ! empty( $crumb['link']['url'] ) ) {
                $item['item'] = $crumb['link']['url'];
            }
            $schema_items[] = $item;
        }

        // Auto-append current page if last crumb has a link
        $last = end( $breadcrumbs );
        if ( ! empty( $last['link']['url'] ) ) {
            $schema_items[] = [
                '@type'    => 'ListItem',
                'position' => count( $breadcrumbs ) + 1,
                'name'     => get_the_title(),
                'item'     => get_permalink(),
            ];
        }

        $GLOBALS['ros_breadcrumb_schema'] = $schema_items;
    }
    ?>
    <div class="<?php echo esc_attr( $contain_class ); ?> mx-auto">
        <div class="breadcrumbs mb-[30px] <?php echo ( $halignment === 'middle' ) ? 'mx-auto' : ''; ?>"
            <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>
            <nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'ros-custom-theme' ); ?>">
                <?php foreach ( $breadcrumbs as $breadcrumb ) :
                    $current_index++;
                    $title   = $breadcrumb['title'];
                    $link    = $breadcrumb['link'];
                    $url     = ! empty( $link['url'] )    ? $link['url']    : '';
                    $target  = ! empty( $link['target'] ) ? $link['target'] : '_self';
                    $is_last = ( $current_index === $breadcrumb_count );
                ?>
                    <span class="breadcrumb-item"
                        <?php if ( $is_last ) : ?>aria-current="page"<?php endif; ?>>
                        <?php if ( $url && ! $is_last ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>"
                               target="<?php echo esc_attr( $target ); ?>"
                               aria-label="<?php echo esc_attr( $title ); ?>">
                                <?php echo esc_html( $title ); ?>
                            </a>
                        <?php else : ?>
                            <?php echo esc_html( $title ); ?>
                        <?php endif; ?>
                    </span>
                    <?php if ( ! $is_last ) : ?>
                        <span class="breadcrumb-separator" aria-hidden="true"></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
    <?php
}

// ─────────────────────────────────────────────────────────────────────────────
// BREADCRUMB SCHEMA — output once in footer
// ─────────────────────────────────────────────────────────────────────────────
add_action( 'wp_footer', function() {
    if ( empty( $GLOBALS['ros_breadcrumb_schema'] ) ) return;

    $schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $GLOBALS['ros_breadcrumb_schema'],
    ];

    echo '<script type="application/ld+json">'
        . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
        . '</script>' . "\n";
}, 20 );

//Adding FAQ schema to the footer
add_action( 'wp_footer', function() {
    if ( empty( $GLOBALS['faq_schema_items'] ) ) return;

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $GLOBALS['faq_schema_items'],
    ];

    echo '<script type="application/ld+json">' . 
         json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . 
         '</script>';
}, 20 );

// ─────────────────────────────────────────────────────────────────────────────
// llms.txt — AI crawler sitemap (Yoast doesn't handle this)
// ─────────────────────────────────────────────────────────────────────────────
add_action( 'init', function() {
    add_rewrite_rule( '^llms\.txt$', 'index.php?llms_txt=1', 'top' );
} );

add_filter( 'query_vars', function( $vars ) {
    $vars[] = 'llms_txt';
    return $vars;
} );

add_action( 'template_redirect', function() {
    if ( ! get_query_var( 'llms_txt' ) ) return;

    header( 'Content-Type: text/plain; charset=utf-8' );

    $name        = get_bloginfo( 'name' );
    $description = get_bloginfo( 'description' );

    echo "# {$name}\n\n";
    if ( $description ) echo "> {$description}\n\n";

    echo "## Pages\n\n";
    $pages = get_pages( [ 'post_status' => 'publish', 'sort_column' => 'menu_order' ] );
    foreach ( $pages as $page ) {
        echo '- [' . $page->post_title . '](' . get_permalink( $page->ID ) . ")\n";
    }

    echo "\n## Posts\n\n";
    $posts = get_posts( [ 'numberposts' => 20, 'post_status' => 'publish' ] );
    foreach ( $posts as $post ) {
        echo '- [' . $post->post_title . '](' . get_permalink( $post->ID ) . ")\n";
    }

    exit;
} );