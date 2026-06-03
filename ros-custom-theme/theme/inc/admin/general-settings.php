<?php

/**
 * General Settings Panel
 * @link https://www.advancedcustomfields.com/resources/options-page/
 * This file outputs ALL options associated with the login customizer and tracking code. It performs a sync with the site icon feature in the customizer.
 */

function custom_sync_favicon_with_site_icon()
{
    $branding = get_field('branding', 'option');

    if ($branding && isset($branding['favicon']['ID'])) {
        update_option('site_icon', $branding['favicon']['ID']);
    }
}
add_action('acf/save_post', 'custom_sync_favicon_with_site_icon', 20);

/** 
 * Customize WP Login Screen
 */
function custom_login_screen()
{
    // Get login options.
    $login_options = get_field('login_customizer', 'option');

    // Initialize an array to hold the various background styles.
    $background_styles = [];

    // Check if a background image is set.
    if (!empty($login_options['background_image']['url'])) {
        $background_styles[] = "url('" . esc_url($login_options['background_image']['url']) . "')";
    }

    // Check if a background color is set.
    if (!empty($login_options['background_color'])) {
        $background_styles[] = esc_attr($login_options['background_color']);
    }

    // Now, implode the array to get the final background property value.
    $background_value = implode(', ', $background_styles);

    if (!empty($background_value)) {
        echo '<style type="text/css">
            body {
                background: ' . $background_value . ' !important;
                background-size: cover !important;
            }
        </style>';
    }

    if ($login_options) {
        echo '<style type="text/css">
            #login h1 a,
            .login h1 a {
                background-image: url(' . esc_url($login_options['logo']['url']) . ');
                height: 65px;
                width: 320px;
                background-size: contain;
                background-repeat: no-repeat;
            }

            .login form {
                background: ' . esc_attr($login_options['form_background_color']) . ' !important;
                color: ' . esc_attr($login_options['form_text_color']) . ' !important;
            }
            .login .privacy-policy-link {               
                color: ' . esc_attr($login_options['privacy_text_color']) . ' !important;
            }
            .login .privacy-policy-link:hover{
            text-decoration: none !important;
            }

            .button {
                color: ' . esc_attr($login_options['button_text_color']) . ' !important;
                background: ' . esc_attr($login_options['button_background_color']) . ' !important;
            }

            .login #backtoblog a,
            .login #nav a {
                color: ' . esc_attr($login_options['button_text_color']) . ' !important;
            }
        </style>';
    }
}
add_action('login_enqueue_scripts', 'custom_login_screen');


function custom_login_url()
{
    $login_options = get_field('login_customizer', 'option');
    if ($login_options) {
        return esc_url($login_options['logo_link']);
    }
}
add_filter('login_headerurl', 'custom_login_url');

/**
 * Tracking Code Integration
 * Outputs tracking code in header, body (after opening <body> tag), and footer
 */

// Header tracking code - outputs in <head>
function custom_header_tracking_code()
{
    $tracking_options = get_field('tracking_code', 'option');
    if (isset($tracking_options['header']) && !empty($tracking_options['header'])) {
        echo $tracking_options['header'];
    }
}
add_action('wp_head', 'custom_header_tracking_code');

// Body tracking code - outputs right after opening <body> tag
function custom_body_tracking_code()
{
    $tracking_options = get_field('tracking_code', 'option');
    if (isset($tracking_options['body']) && !empty($tracking_options['body'])) {
        echo $tracking_options['body'];
    }
}
add_action('wp_body_open', 'custom_body_tracking_code');

// Footer tracking code - outputs before closing </body> tag
function custom_footer_tracking_code()
{
    $tracking_options = get_field('tracking_code', 'option');
    if (isset($tracking_options['footer']) && !empty($tracking_options['footer'])) {
        echo $tracking_options['footer'];
    }
}
add_action('wp_footer', 'custom_footer_tracking_code');


/**
 * Register Block Category
 */
function custom_custom($categories, $block_editor_context)
{
    if (!empty($block_editor_context->post)) {
        return array_merge(
            $categories,
            array(
                array(
                    'slug'  => 'custom-blocks',
                    'title' => 'Custom Blocks',
                ),
            )
        );
    }

    return $categories;
}
add_filter('block_categories_all', 'custom_custom', 10, 2);

function custom_disable_comments_admin()
{
    $cleanup_options = get_field('cleanup', 'option');

    if (!empty($cleanup_options['disable_comments'])) {
        global $pagenow;

        if ($pagenow === 'edit-comments.php') {
            wp_redirect(admin_url());
            exit;
        }

        remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

        foreach (get_post_types() as $post_type) {
            if (post_type_supports($post_type, 'comments')) {
                remove_post_type_support($post_type, 'comments');
                remove_post_type_support($post_type, 'trackbacks');
            }
        }
    }
}
add_action('admin_init', 'custom_disable_comments_admin');

function custom_close_comments()
{
    $cleanup_options = get_field('cleanup', 'option');

    if (!empty($cleanup_options['disable_comments'])) {
        return false;
    }
    return true;
}
add_filter('comments_open', 'custom_close_comments', 20, 2);
add_filter('pings_open', 'custom_close_comments', 20, 2);

function custom_hide_existing_comments($comments)
{
    $cleanup_options = get_field('cleanup', 'option');

    if (!empty($cleanup_options['disable_comments'])) {
        return array();
    }
    return $comments;
}
add_filter('comments_array', 'custom_hide_existing_comments', 10, 2);

function custom_remove_comments_menu()
{
    $cleanup_options = get_field('cleanup', 'option');

    if (!empty($cleanup_options['disable_comments'])) {
        remove_menu_page('edit-comments.php');
    }
}
add_action('admin_menu', 'custom_remove_comments_menu');

function custom_remove_comments_admin_bar()
{
    if (is_admin_bar_showing()) {
        $cleanup_options = get_field('cleanup', 'option');

        if (!empty($cleanup_options['disable_comments'])) {
            remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
        }
    }
}
add_action('init', 'custom_remove_comments_admin_bar', PHP_INT_MAX);


function custom_disable_wp_emoji()
{
    // Disables WordPress Emoji's this is almost always safe to do on 90% of our sites.   
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');

    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

    add_filter('emoji_svg_url', '__return_false');
}

if (function_exists('get_field')) {
    $cleanup_options = get_field('cleanup', 'option');
    if (!empty($cleanup_options['disable_emojis'])) {
        add_action('init', 'custom_disable_wp_emoji', 10);
    }
}


function custom_allowed_block_types($block_types, $post)
{
    $default_blocks = array(
        'core/paragraph',
        'core/image',
        'core/gallery',
        'core/heading',
        'core/list',
        'core/quote',
        'core/spacer',
        'core/separator',
        'core/table',
        'core/verse',
        'core/freeform',
        'core/pullquote',
        'core/embed',
        'core/video',
        'core/audio',
        'core/menu',
        'core/shortcode',
        'core/block',     
    'core/pattern',
    );
    $registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();

    $acf_blocks = array_filter($registered_blocks, function ($block) {
        return strpos($block->name, 'acf/') === 0;
    });

    $acf_block_names = array_keys($acf_blocks);

    $all_blocks = array_merge($default_blocks, $acf_block_names);

    if ($block_types === true) {
        return $all_blocks;
    }

    return array_merge($all_blocks, $block_types);
}

/**
 * Cleanup actions based on ACF settings.
 */
function custom_cleanup_actions()
{
    if (function_exists('get_field')) {
        $cleanup_options = get_field('cleanup', 'option');

        // Disable Unsupported Blocks
        if (!empty($cleanup_options['disable_unsupported_blocks'])) {
            add_filter('allowed_block_types_all', 'custom_allowed_block_types', 10, 2);
        }

        // Individual Cleanup WP Header Actions
        if (!empty($cleanup_options['disable_wordpress_generator_tag'])) {
            remove_action('wp_head', 'wp_generator');
        }
        if (!empty($cleanup_options['disable_windows_live_writer_support'])) {
            remove_action('wp_head', 'wlwmanifest_link');
        }
        if (!empty($cleanup_options['disable_really_simple_discovery'])) {
            remove_action('wp_head', 'rsd_link');
        }
        if (!empty($cleanup_options['disable_shortlink'])) {
            remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
        }
        if (!empty($cleanup_options['disable_rest_api_link'])) {
            remove_action('wp_head', 'rest_output_link_wp_head');
        }
        if (!empty($cleanup_options['disable_oembed_discovery'])) {
            remove_action('wp_head', 'wp_oembed_add_discovery_links');
        }
        if (!empty($cleanup_options['disable_adjacent_post_links'])) {
            remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
        }

        // Disable Feed URLs
        if (!empty($cleanup_options['disable_feed_links'])) {
            remove_action('wp_head', 'feed_links', 2);
            remove_action('wp_head', 'feed_links_extra', 3);
        }
    }
}
add_action('init', 'custom_cleanup_actions', PHP_INT_MAX);
