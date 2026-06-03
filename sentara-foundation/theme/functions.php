<?php
/**
 * Sentara Foundation functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Sentara_Foundation
 */

if ( ! defined( 'SENTARA_FOUNDATION_VERSION' ) ) {
	/*
	 * Set the theme’s version number.
	 *
	 * This is used primarily for cache busting. If you use `npm run bundle`
	 * to create your production build, the value below will be replaced in the
	 * generated zip file with a timestamp, converted to base 36.
	 */
	define( 'SENTARA_FOUNDATION_VERSION', time() );
}

if ( ! defined( 'SENTARA_FOUNDATION_TYPOGRAPHY_CLASSES' ) ) {
	/*
	 * Set Tailwind Typography classes for the front end, block editor and
	 * classic editor using the constant below.
	 *
	 * For the front end, these classes are added by the `sentara_foundation_content_class`
	 * function. You will see that function used everywhere an `entry-content`
	 * or `page-content` class has been added to a wrapper element.
	 *
	 * For the block editor, these classes are converted to a JavaScript array
	 * and then used by the `./javascript/block-editor.js` file, which adds
	 * them to the appropriate elements in the block editor (and adds them
	 * again when they’re removed.)
	 *
	 * For the classic editor (and anything using TinyMCE, like Advanced Custom
	 * Fields), these classes are added to TinyMCE’s body class when it
	 * initializes.
	 */
	define(
		'SENTARA_FOUNDATION_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

if ( ! function_exists( 'sentara_foundation_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function sentara_foundation_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Sentara Foundation, use a find and replace
		 * to change 'sentara-foundation' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'sentara-foundation', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'menu-primary' => __( 'Primary', 'sentara-foundation' ),
				'menu-mobile' => __( 'Mobile', 'sentara-foundation' ),
				'menu-top-header' => __( 'Top Header', 'sentara-foundation' ),
				'menu-footer-primary' => __( 'Footer Menu Primary', 'sentara-foundation' ),
				'menu-footer-secondary' => __( 'Footer Menu Secondary', 'sentara-foundation' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style-editor.css' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Remove support for block templates.
		remove_theme_support( 'block-templates' );
	}
endif;
add_action( 'after_setup_theme', 'sentara_foundation_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function sentara_foundation_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'sentara-foundation' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your footer.', 'sentara-foundation' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sentara_foundation_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function sentara_foundation_scripts() {
	wp_enqueue_style('sentara-foundation-gfonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Literata:ital,opsz,wght@0,7..72,200..900;1,7..72,200..900&display=swap', [], null );
	wp_enqueue_style('sentara-foundation-plyr-css', 'https://cdn.plyr.io/3.8.3/plyr.css', array(), SENTARA_FOUNDATION_VERSION);
	wp_enqueue_style( 'sentara-foundation-style', get_stylesheet_uri(), array(), SENTARA_FOUNDATION_VERSION );

	wp_enqueue_script('jquery');
	wp_enqueue_script('sentara-foundation-plyr-js', 'https://cdn.plyr.io/3.8.3/plyr.polyfilled.js', array(), null, SENTARA_FOUNDATION_VERSION);	
	wp_enqueue_script( 'sentara-foundation-custom-js', get_template_directory_uri() . '/js/custom.js', array(), SENTARA_FOUNDATION_VERSION, true );
	wp_enqueue_script( 'sentara-foundation-script', get_template_directory_uri() . '/js/script.min.js', array(), SENTARA_FOUNDATION_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sentara_foundation_scripts' );

function sentara_foundation_preconnect_fonts() {
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php
}
add_action('wp_head', 'sentara_foundation_preconnect_fonts', 1);

/**
 * Enqueue the block editor script.
 */
function sentara_foundation_enqueue_block_editor_script() {
	$current_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if (
		$current_screen &&
		$current_screen->is_block_editor() &&
		'widgets' !== $current_screen->id
	) {
		wp_enqueue_style('sentara-foundation-gfonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Literata:ital,opsz,wght@0,7..72,200..900;1,7..72,200..900&display=swap', [], null );
		wp_enqueue_script(
			'sentara-foundation-editor',
			get_template_directory_uri() . '/js/block-editor.min.js',
			array(
				'wp-blocks',
				'wp-edit-post',
			),
			SENTARA_FOUNDATION_VERSION,
			true
		);
		wp_add_inline_script( 'sentara-foundation-editor', "tailwindTypographyClasses = '" . esc_attr( SENTARA_FOUNDATION_TYPOGRAPHY_CLASSES ) . "'.split(' ');", 'before' );
	}
}
add_action( 'enqueue_block_assets', 'sentara_foundation_enqueue_block_editor_script' );

/**
 * Add the Tailwind Typography classes to TinyMCE.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
function sentara_foundation_tinymce_add_class( $settings ) {
	$settings['body_class'] = SENTARA_FOUNDATION_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'sentara_foundation_tinymce_add_class' );

/**
 * Limit the block editor to heading levels supported by Tailwind Typography.
 *
 * @param array  $args Array of arguments for registering a block type.
 * @param string $block_type Block type name including namespace.
 * @return array
 */
function sentara_foundation_modify_heading_levels( $args, $block_type ) {
	if ( 'core/heading' !== $block_type ) {
		return $args;
	}

	// Remove <h1>, <h5> and <h6>.
	$args['attributes']['levelOptions']['default'] = array( 2, 3, 4 );

	return $args;
}
add_filter( 'register_block_type_args', 'sentara_foundation_modify_heading_levels', 10, 2 );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Activate Global Theme Options
 */

 require get_template_directory() . '/inc/admin/general-settings.php';

 /**
 * Functions which enhance the theme by hooking into Advanced Custom Fields.
 */
require get_template_directory() . '/inc/admin/acf-functions.php';

 /**
  * Activate Accessibility for links
  */
 function add_attribute_to_current_menu_item( $atts, $item, $args ) {
	 
	 $atts['aria-label'] = $item->title;
	 $atts['tabindex'] = 0;
	 return $atts;
 }
 add_filter( 'nav_menu_link_attributes', 'add_attribute_to_current_menu_item', 10, 3 );

 /**
 * Register Thumbnail Sizes - WebP, Retina, Max Width with 4K Support
 */
function mobile_thumbnail_size() {
     // Hero images - Full width
    // Regular (1x) sizes
    add_image_size('hero-mobile', 640, 0, false);
    add_image_size('hero-tablet', 1024, 0, false);
    add_image_size('hero-desktop', 1920, 0, false);
    add_image_size('hero-large', 2560, 0, false);        // Large desktop
    
    // Hero Retina (2x) sizes - for the separate retina field
    add_image_size('hero-mobile-2x', 1280, 0, false);    // 640 * 2
    add_image_size('hero-tablet-2x', 2048, 0, false);    // 1024 * 2
    add_image_size('hero-desktop-2x', 2560, 0, false);   // Standard retina
    add_image_size('hero-4k', 3840, 0, false);           // True 4K for monitors > 3000px
    
    // General purpose images (for content, cards, thumbnails, etc.)
    add_image_size('general-small', 400, 0, false);
    add_image_size('general-medium', 800, 0, false);
    add_image_size('general-large', 1200, 0, false);
    
    // General purpose Retina - for the separate retina field
    add_image_size('general-small-2x', 800, 0, false);    // 400 * 2
    add_image_size('general-medium-2x', 1600, 0, false);  // 800 * 2
    add_image_size('general-large-2x', 2400, 0, false);   // 1200 * 2
}
add_action('after_setup_theme', 'mobile_thumbnail_size');
 
 /**
  *	ENABLED FILE *.svg
  **/
 
  add_filter('upload_mimes', 'custom_upload_mimes');
  function custom_upload_mimes ( $existing_mimes=array() ) {
	  // add your extension to the array
	 
	  $existing_mimes['svg'] = 'image/svg+xml';
	  $existing_mimes['webp'] = 'image/webp';
	  return $existing_mimes;
  }

  /**
 *	OPEN EXTERNAL LINK NEW TAB *
 **/
function open_external_links_in_new_tab($content) {
  return preg_replace_callback(
    '#<a[^>]+href=["\'](http[s]?://[^"\']+)["\'][^>]*>#i',
    function ($matches) {
      $host = parse_url(home_url(), PHP_URL_HOST);
      $link_host = parse_url($matches[1], PHP_URL_HOST);
      if ($host && $link_host && $host !== $link_host) {
        return preg_replace('/<a/i', '<a target="_blank" rel="noopener noreferrer"', $matches[0]);
      }
      return $matches[0];
    },
    $content
  );
}
add_filter('the_content', 'open_external_links_in_new_tab');

/**
  *	FILTER SEARCH RESULTS BY TITLE *
  **/
function filter_search_by_title_only($search, $query) {
	global $wpdb;

	// Only modify main front-end search queries on the search results page
	if ($query->is_search() && !is_admin() && $query->is_main_query() && is_search()) {
		$search_term = $query->get('s');
		if (!empty($search_term)) {
			$search = $wpdb->prepare(
				" AND {$wpdb->posts}.post_title LIKE %s ",
				'%' . $wpdb->esc_like($search_term) . '%'
			);
		}
	}

	return $search;
}
add_filter('posts_search', 'filter_search_by_title_only', 10, 2);

/**
  *	TAILWIND CUSTOM MENU CLASSES *
  **/


class Tailwind_Walker_Nav_Menu extends Walker_Nav_Menu {
    // Start Level (submenu wrapper)
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"submenu absolute top-full left-0 min-w-[20em] w-max p-[24px] hidden rounded-bl-[16px] rounded-br-[16px] shadow-custom-menu group-hover:block\" role=\"menu\" aria-label=\"Submenu\">\n";
    }

    // Start Element (menu item)
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Check if item has children
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $class_names = join(' ', apply_filters('nav_menu_css_class', $classes, $item, $args));
        $class_names .= $has_children ? ' group relative pl-[8px] pr-[31px]' : ' pl-[8px] pr-[8px]';
        $class_names = ' class="' . esc_attr($class_names) . '"';

        // FIXED: Detect parent role and set appropriate child role
        // If parent is menubar, children need role="none" (link gets role instead)
        // If parent is menu, children need role="menuitem"
        // If parent is list, children need role="listitem"
        $role = '';
        if ($depth > 0) {
            // Submenu items
            $role = ' role="menuitem"';
        } else {
            // Top level - check if this is a navigation menu or footer menu
            // Navigation menus use menubar (children get role=none, links get role)
            // Footer menus use list (children get role=listitem)
            $menu_class = isset($args->menu_class) ? $args->menu_class : '';
            if (strpos($menu_class, 'footer') !== false || strpos($menu_class, 'text-center') !== false) {
                // This is likely a footer menu with role="list"
                $role = ' role="listitem"';
            } else {
                // This is a navigation menu with role="menubar"
                $role = ' role="none"';
            }
        }
        
        $output .= $indent . '<li' . $class_names . $role . '>';

        // Link attributes
        $atts = array();
        $atts['href'] = !empty($item->url) ? $item->url : '#';
        $atts['class'] = 'block text-[16px] font-bold tracking-[0.32px] capitalize transition-all ease-in-out duration-300';
        
        // FIXED: Add role="menuitem" to links in menubar (top level nav)
        if ($depth == 0) {
            $menu_class = isset($args->menu_class) ? $args->menu_class : '';
            // Only add role="menuitem" if this is a navigation menu (not footer)
            if (strpos($menu_class, 'footer') === false && strpos($menu_class, 'text-center') === false) {
                $atts['role'] = 'menuitem';
            }
        } elseif ($depth > 0) {
            // Submenu links always get role="menuitem"
            $atts['role'] = 'menuitem';
        }
        
        // Check both attr_title and post_excerpt
        $title_attr = '';
        if (!empty($item->attr_title)) {
            $title_attr = $item->attr_title;
        } elseif (!empty($item->post_excerpt)) {
            $title_attr = $item->post_excerpt;
        }
        
        $aria_label_text = !empty($title_attr) ? $title_attr : $item->title;
        
        if ($has_children) {
            $atts['aria-haspopup'] = 'true';
            $atts['aria-expanded'] = 'false';
            $atts['class'] .= ' has-dropdown';
        }
        
        $atts['aria-label'] = $aria_label_text;
        
        if (!empty($item->target)) {
            $atts['target'] = $item->target;
            if ($item->target === '_blank') {
                $atts['rel'] = 'noopener noreferrer';
                $atts['aria-label'] = $aria_label_text . ' (opens in new tab)';
            }
        }
        
        if (!empty($title_attr)) {
            $atts['title'] = $title_attr;
        }
        
        if (!empty($item->xfn)) {
            $atts['rel'] = isset($atts['rel']) ? $atts['rel'] . ' ' . $item->xfn : $item->xfn;
        }
        
        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);
        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
// Only load block styles that are actually used
add_action('wp_enqueue_scripts', function() {
    // Remove global styles if using theme.json
    wp_dequeue_style('global-styles');
    
    // Remove Gutenberg duotone SVG filters if not using them
    remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');
});

// Defer jQuery Migrate if you don't need old jQuery compatibility
add_action('wp_default_scripts', function($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, ['jquery-migrate']);
        }
    }
});

// Optimize emoji detection script
add_action('init', function() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
});

add_action('wp_head', function() {
    if (is_front_page()) {
        // Get the ACF field for media shape block
        $content_block = get_field('content_block_media_shape');
        if ($content_block && !empty($content_block['image'])) {
            $hero_image = $content_block['image'];
            $hero_image_id = is_array($hero_image) ? $hero_image['ID'] : $hero_image;
            $hero_url = is_array($hero_image) ? $hero_image['url'] : wp_get_attachment_image_url($hero_image_id, 'full');
            
            // Preload desktop image
            ?>
            <link rel="preload" as="image" href="<?php echo esc_url($hero_url); ?>" fetchpriority="high" media="(min-width: 1024px)">
            
            <?php
            // Optionally preload mobile version if you have a different size
            $hero_url_mobile = wp_get_attachment_image_url($hero_image_id, 'large');
            if ($hero_url_mobile) {
                ?>
                <link rel="preload" as="image" href="<?php echo esc_url($hero_url_mobile); ?>" fetchpriority="high" media="(max-width: 1023px)">
                <?php
            }
        }
    }
}, 1);