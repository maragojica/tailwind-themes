<?php
/**
 * Armada Hoffler Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Armada_Hoffler_Theme
 */

if ( ! defined( 'ARMADA_HOFFLER_THEME_VERSION' ) ) {
	/*
	 * Set the theme’s version number.
	 *
	 * This is used primarily for cache busting. If you use `npm run bundle`
	 * to create your production build, the value below will be replaced in the
	 * generated zip file with a timestamp, converted to base 36.
	 */
	define( 'ARMADA_HOFFLER_THEME_VERSION',  time() );
}

if ( ! defined( 'ARMADA_HOFFLER_THEME_TYPOGRAPHY_CLASSES' ) ) {
	/*
	 * Set Tailwind Typography classes for the front end, block editor and
	 * classic editor using the constant below.
	 *
	 * For the front end, these classes are added by the `armada_hoffler_theme_content_class`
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
		'ARMADA_HOFFLER_THEME_TYPOGRAPHY_CLASSES',
		'prose prose-neutral max-w-none prose-a:text-primary'
	);
}

if ( ! function_exists( 'armada_hoffler_theme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function armada_hoffler_theme_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Armada Hoffler Theme, use a find and replace
		 * to change 'armada-hoffler-theme' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'armada-hoffler-theme', get_template_directory() . '/languages' );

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
				'menu-primary' => __( 'Primary Menu', 'armada-hoffler-theme' ),
				'menu-mobile' => __( 'Mobile Menu', 'armada-hoffler-theme' ),
				'menu-footer-1' => __( 'Footer Menu 1', 'armada-hoffler-theme' ),
				'menu-footer-2' => __( 'Footer Menu 2', 'armada-hoffler-theme' ),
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
		add_editor_style( 'style-editor-extra.css' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Remove support for block templates.
		remove_theme_support( 'block-templates' );
	}
endif;
add_action( 'after_setup_theme', 'armada_hoffler_theme_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function armada_hoffler_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer', 'armada-hoffler-theme' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your footer.', 'armada-hoffler-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'armada_hoffler_theme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function armada_hoffler_theme_scripts() {
	
	wp_enqueue_style('armada-hoffler-theme-aos-css', get_template_directory_uri() . '/css/aos.css', array(), ARMADA_HOFFLER_THEME_VERSION);
	wp_enqueue_style('armada-hoffler-theme-owlcarousel-css', get_template_directory_uri() . '/css/owl.carousel.min.css', array(), ARMADA_HOFFLER_THEME_VERSION);
	wp_enqueue_style('armada-hoffler-theme-plyr-css', get_template_directory_uri() . '/css/plyr.css', array(), ARMADA_HOFFLER_THEME_VERSION);
	wp_enqueue_style('armada-hoffler-theme-fancybox-css', get_template_directory_uri() . '/css/fancybox.css', array(), ARMADA_HOFFLER_THEME_VERSION);

    wp_enqueue_style('armada-hoffler-theme-style', get_stylesheet_uri(), array(), ARMADA_HOFFLER_THEME_VERSION);
	
	
	wp_enqueue_script('jquery');
	
	
	wp_enqueue_script('armada-hoffler-theme-aos-js', get_template_directory_uri() . '/js/aos.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);
	wp_enqueue_script('armada-hoffler-theme-owlcarrousel-js', get_template_directory_uri() . '/js/owl.carousel.min.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);
	wp_enqueue_script('armada-hoffler-theme-plyr-js', get_template_directory_uri() . '/js/plyr.polyfilled.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);
	wp_enqueue_script('armada-hoffler-theme-fancybox-js', get_template_directory_uri() . '/js/fancybox.umd.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);
	
	
	wp_enqueue_script('armada-hoffler-theme-custom-js', get_template_directory_uri() . '/js/custom.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);
	wp_enqueue_script('armada-hoffler-theme-script', get_template_directory_uri() . '/js/script.min.js', array('jquery'), ARMADA_HOFFLER_THEME_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'armada_hoffler_theme_scripts');

// Preconnect to Google Fonts
function armada_hoffler_theme_preconnect() {
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php
}
add_action('wp_head', 'armada_hoffler_theme_preconnect', 1);

// Load Google Fonts asynchronously
function armada_hoffler_theme_async_fonts() {
	?>
	<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" media="print" onload="this.media='all'">
	<noscript>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap">
	</noscript>
	<?php
}
add_action('wp_head', 'armada_hoffler_theme_async_fonts', 2);



/**
 * Improve carousel load experience and Shape BG Image for LCP Performance (Change img url as needed)
 */

function smooth_carousel_load() {
    
    if (!is_front_page() || is_paged()) {
        return;
    }
    ?>
    <!-- Preload first carousel image -->
    <link rel="preload" fetchpriority="high" as="image" href="https://armadahoffler.com/wp-content/uploads/2019/12/a2357e5974352df51a82c6b6cc2b453cb8feddb8-1.webp">
    
    <!-- Preload corner shape SVG -->
    <link rel="preload" fetchpriority="high" as="image" href="https://armadahoffler.com/wp-content/uploads/2025/07/AH-Logo-Ghosted-Color-Crop.svg">
    
    <style>
    
    .hero-slider-section .hero-properties-slider {
        opacity: 0;
        transition: opacity 0.3s ease-in;
    }
    
    .hero-slider-section .hero-properties-slider.owl-loaded {
        opacity: 1;
    }
    
    </style>
    <?php
}
add_action('wp_head', 'smooth_carousel_load', 1);


/**
 * Enqueue the block editor script.
 */
function armada_hoffler_theme_enqueue_block_editor_script() {
	$current_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if (
		$current_screen &&
		$current_screen->is_block_editor() &&
		'widgets' !== $current_screen->id
	) {
		wp_enqueue_style('armada-hoffler-theme-gfonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap', [], null );
		wp_enqueue_script(
			'armada-hoffler-theme-editor',
			get_template_directory_uri() . '/js/block-editor.min.js',
			array(
				'wp-blocks',
				'wp-edit-post',
			),
			ARMADA_HOFFLER_THEME_VERSION,
			true
		);
		wp_add_inline_script( 'armada-hoffler-theme-editor', "tailwindTypographyClasses = '" . esc_attr( ARMADA_HOFFLER_THEME_TYPOGRAPHY_CLASSES ) . "'.split(' ');", 'before' );
	}
}
add_action( 'enqueue_block_assets', 'armada_hoffler_theme_enqueue_block_editor_script' );

/**
 * Add the Tailwind Typography classes to TinyMCE.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
function armada_hoffler_theme_tinymce_add_class( $settings ) {
	$settings['body_class'] = ARMADA_HOFFLER_THEME_TYPOGRAPHY_CLASSES;
	return $settings;
}
add_filter( 'tiny_mce_before_init', 'armada_hoffler_theme_tinymce_add_class' );

/**
 * Limit the block editor to heading levels supported by Tailwind Typography.
 *
 * @param array  $args Array of arguments for registering a block type.
 * @param string $block_type Block type name including namespace.
 * @return array
 */
function armada_hoffler_theme_modify_heading_levels( $args, $block_type ) {
	if ( 'core/heading' !== $block_type ) {
		return $args;
	}

	// Remove <h1>, <h5> and <h6>.
	$args['attributes']['levelOptions']['default'] = array( 2, 3, 4 );

	return $args;
}
add_filter( 'register_block_type_args', 'armada_hoffler_theme_modify_heading_levels', 10, 2 );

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
  * Register Thumbnail Sizes
  */
 function mobile_thumbnail_size() {
	 add_image_size('mobile', 500, 0, true);
	 
 }
 add_action('after_setup_theme', 'mobile_thumbnail_size');
 
 /**
  *	ENABLED FILE *.svg
  **/
 
  add_filter('upload_mimes', 'custom_upload_mimes');
  function custom_upload_mimes ( $existing_mimes=array() ) {
	  // add your extension to the array
	 
	  $existing_mimes['svg'] = 'image/svg+xml';
	  return $existing_mimes;
  }

    /**
  *	TAILWIND CUSTOM MENU CLASSES *
  **/


  class Tailwind_Walker_Nav_Menu extends Walker_Nav_Menu {
    // Start Level (submenu wrapper)
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"submenu absolute left-0 min-w-[15em] w-max py-6 px-7 hidden border-t-[3px] border-ah-light-blue shadow-ah-custom group-hover:block bg-ah-light-blue-tint \">\n";
    }

    // Start Element (menu item)
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Check if item has children based on the depth
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $class_names = join(' ', apply_filters('nav_menu_css_class', $classes, $item, $args));
        $class_names .= $has_children ? ' group relative lg:pr-[30px] xl:pr-[55px]' : ' lg:pr-[30px] xl:pr-[55px]'; // Add 'group' class if item has children
        $class_names = ' class="' . esc_attr($class_names) . '"';

        $output .= $indent . '<li' . $class_names . '>';

        // Link
        $item_output = $args->before;
        $item_output .= '<a href="' . esc_url($item->url) . '" class="block text-[16px] font-extrabold transition-all ease-in-out duration-300">' . apply_filters('the_title', $item->title, $item->ID) . '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

 /**
  *	CUSTOM TAXONOMY CPT POST*
  **/
add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_leadership_type');
function tsm_filter_post_type_by_taxonomy_leadership_type() {
	global $typenow;
	$post_type = 'leadership'; 
	$taxonomy  = 'leadership-roles'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_leadership_type');
function tsm_convert_id_to_term_in_query_leadership_type($query) {
	global $pagenow;
	$post_type = 'leadership'; 
	$taxonomy  = 'leadership-roles'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}

 /**
  *	CUSTOM TAXONOMY CPT NEWS*
  **/
  add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_news_type');
function tsm_filter_post_type_by_taxonomy_news_type() {
	global $typenow;
	$post_type = 'recent-news'; 
	$taxonomy  = 'company-news'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_news_type');
function tsm_convert_id_to_term_in_query_news_type($query) {
	global $pagenow;
	$post_type = 'recent-news'; 
	$taxonomy  = 'company-news'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}


 /**
  *	CUSTOM TAXONOMY CPT PROPERTIES STATE*
  **/
add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_property_state');
function tsm_filter_post_type_by_taxonomy_property_state() {
	global $typenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-state'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_property_state');
function tsm_convert_id_to_term_in_query_property_state($query) {
	global $pagenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-state'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}


/**
*	CUSTOM TAXONOMY CPT PROPERTIES TYPE*
**/

add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_property_type');
function tsm_filter_post_type_by_taxonomy_property_type() {
	global $typenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-type'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_property_type');
function tsm_convert_id_to_term_in_query_property_type($query) {
	global $pagenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-type'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}

/**
*	CUSTOM TAXONOMY CPT PROPERTIES ASSET CLASS*
**/

add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_property_asset_class');
function tsm_filter_post_type_by_taxonomy_property_asset_class() {
	global $typenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-asset-class'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_property_asset_class');
function tsm_convert_id_to_term_in_query_property_asset_class($query) {
	global $pagenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-asset-class'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}

/**
*	CUSTOM TAXONOMY CPT PROPERTIES STATUS*
**/

add_action('restrict_manage_posts', 'tsm_filter_post_type_by_taxonomy_property_status');
function tsm_filter_post_type_by_taxonomy_property_status() {
	global $typenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-status'; 
	if ($typenow == $post_type) {
		$selected      = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
		$info_taxonomy = get_taxonomy($taxonomy);
		wp_dropdown_categories(array(
				'show_option_all' => sprintf( __( 'Show all %s', 'textdomain' ), $info_taxonomy->label ),
				'taxonomy'        => $taxonomy,
				'name'            => $taxonomy,
				'orderby'         => 'name',
				'selected'        => $selected,
				'show_count'      => true,
				'hide_empty'      => true,
		));
	};
}

add_filter('parse_query', 'tsm_convert_id_to_term_in_query_property_status');
function tsm_convert_id_to_term_in_query_property_status($query) {
	global $pagenow;
	$post_type = 'properties'; 
	$taxonomy  = 'property-status'; 
	$q_vars    = &$query->query_vars;
	if ( $pagenow == 'edit.php' && isset($q_vars['post_type']) && $q_vars['post_type'] == $post_type && isset($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy]) && $q_vars[$taxonomy] != 0 ) {
		$term = get_term_by('id', $q_vars[$taxonomy], $taxonomy);
		$q_vars[$taxonomy] = $term->slug;
	}
}

 /**
 * COMMUNITIES Block Rest API
 */

function register_armada_communities_block_endpoint() {
    register_rest_route('armada-communities-block/v1', '/get-communities/', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'armada_communities_block_callback',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'register_armada_communities_block_endpoint');

function armada_communities_block_callback($request) {
    $posts_per_page = isset($request['per_page']) ? intval($request['per_page']) : 6;
    $page = isset($request['page']) ? intval($request['page']) : 1;
    $state = isset($request['category']) ? $request['category'] : ''; // State filter
    $post_type = isset($request['postype']) ? $request['postype'] : 'properties';

    // Tax queries: must include both community type and state (if provided)
    $tax_query = array(
        'relation' => 'AND',
        array(
            'taxonomy' => 'property-type',
            'field'    => 'slug',
            'terms'    => array('community'),
        ),
    );
    if (!empty($state)) {
        $tax_query[] = array(
            'taxonomy' => 'property-state',
            'field'    => 'term_id',
            'terms'    => is_array($state) ? $state : array($state),
        );
    }

    $args = array(
        'post_type'      => $post_type,
        'posts_per_page' => $posts_per_page,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'paged'          => $page,
        'post_status'    => 'publish',
        'tax_query'      => $tax_query,
		 'meta_query' => array(
            array(
                'key'     => 'is_featured',
                'value'   => '1',
                'compare' => '!=',
            )
         )
    );
	  

    $query = new WP_Query($args);
    $posts_data = array();

    foreach ($query->posts as $post) {
        $states = get_the_terms($post->ID, 'property-state');
        $state_names = [];
        if (is_array($states)) {
            foreach ($states as $term) {
                if ($term->name !== "All States") {
                    $state_names[] = $term->name;
                }
            }
        }
		// Get assets class taxonomy terms
        $assets_terms = get_the_terms($post->ID, 'property-asset-class');
        $assets_names = [];
        if (is_array($assets_terms) && !is_wp_error($assets_terms)) {
            foreach ($assets_terms as $term) {
                $assets_names[] = strtolower($term->name);
            }
        }
        $assets_string = !empty($assets_names) ? implode(', ', $assets_names) : '';
		
        $posts_data[] = array(
            'id' => $post->ID,
            'title' => get_the_title($post->ID),
            'permalink' => get_permalink($post->ID),
            'featured_image_src' => get_the_post_thumbnail_url($post->ID, 'full'),
            'states' => $state_names,
            'assets' => $assets_string,
        );
    }

    $response = new WP_REST_Response($posts_data, 200);
    $response->header('X-WP-Total', $query->found_posts);
    return $response;
}

/**
 * ASSETS Block Rest API
 */
function register_armada_assets_block_endpoint() {
    register_rest_route('armada-assets-block/v1', '/get-assets/', array(
        'methods' => WP_REST_Server::READABLE,
        'callback' => 'armada_assets_block_callback',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'register_armada_assets_block_endpoint');

function armada_assets_block_callback($request) {
    $posts_per_page = isset($request['per_page']) ? intval($request['per_page']) : 6;
    $page = isset($request['page']) ? intval($request['page']) : 1;
    $state = isset($request['category']) ? $request['category'] : ''; // State filter
    $post_type = isset($request['postype']) ? $request['postype'] : 'properties';

    // Tax queries: must include both individual type and state (if provided)
    $tax_query = array(
        'relation' => 'AND',
        array(
            'taxonomy' => 'property-type',
            'field'    => 'slug',
            'terms'    => array('individual'),
        ),
		 array(
			'taxonomy' => 'property-type',
			'field'    => 'slug',
			'terms'    => array('single-use'),
			'operator' => 'NOT IN',
		),
    );
    if (!empty($state)) {
        $tax_query[] = array(
            'taxonomy' => 'property-state',
            'field'    => 'term_id',
            'terms'    => is_array($state) ? $state : array($state),
        );
    }

    $args = array(
        'post_type'      => $post_type,
        'posts_per_page' => $posts_per_page,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'paged'          => $page,
        'post_status'    => 'publish',
        'tax_query'      => $tax_query,
		 'meta_query' => array(
            array(
                'key'     => 'is_featured',
                'value'   => '1',
                'compare' => '!=',
            )
         )
    );


    $query = new WP_Query($args);
    $posts_data = array();

    foreach ($query->posts as $post) {
        $states = get_the_terms($post->ID, 'property-state');
        $state_names = [];
        if (is_array($states)) {
            foreach ($states as $term) {
                if ($term->name !== "All States") {
                    $state_names[] = $term->name;
                }
            }
        }
		// Get assets class taxonomy terms
        $assets_terms = get_the_terms($post->ID, 'property-asset-class');
        $assets_names = [];
        if (is_array($assets_terms) && !is_wp_error($assets_terms)) {
            foreach ($assets_terms as $term) {
                $assets_names[] = strtolower($term->name);
            }
        }
        $assets_string = !empty($assets_names) ? implode(', ', $assets_names) : '';

        $posts_data[] = array(
            'id' => $post->ID,
            'title' => get_the_title($post->ID),
            'permalink' => get_permalink($post->ID),
            'featured_image_src' => get_the_post_thumbnail_url($post->ID, 'full'),
            'states' => $state_names,
			'assets' => $assets_string,
        );
    }

    $response = new WP_REST_Response($posts_data, 200);
    $response->header('X-WP-Total', $query->found_posts);
    return $response;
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
  *	ADDING HELP TEXT TO FEATURED IMAGE FOR SPECIFIC POST TYPES *
  **/
function featured_image_help_gutenberg() {
    // Only add help text on post edit screens
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'post' && ($screen->base === 'post' || $screen->id === 'post')) {
        ?>
        <style>
        .featured-image-help {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 4px;
            padding: 12px;
            margin: 15px 0;
            font-size: 13px;
            line-height: 1.4;
        }
        .featured-image-help strong {
            color: #0073aa;
        }
        </style>
        <script>
        jQuery(document).ready(function($) {
            function addFeaturedImageHelp() {
                // Target Gutenberg's featured image panel
                var featuredImagePanel = $('.editor-post-featured-image, .components-panel__body .editor-post-featured-image__container');
                
                if (featuredImagePanel.length && !featuredImagePanel.siblings('.featured-image-help').length) {
                    featuredImagePanel.after(
                        '<div class="featured-image-help">' +
                        '<strong>💡 Featured Image Tips:</strong><br>' +
                        '• Use high-quality images (1200x630px recommended)<br>' +
                        '• This image appears in social media shares<br>' +
                        '• Keep file size under 2MB for better performance' +
                        '</div>'
                    );
                }
                
                // Also try targeting the panel body
                var panelBody = $('.components-panel__body').filter(function() {
                    return $(this).find('.editor-post-featured-image').length > 0;
                });
                
                if (panelBody.length && !panelBody.find('.featured-image-help').length) {
                    panelBody.append(
                        '<div class="featured-image-help">' +
                        '<strong>💡 Featured Image Tips:</strong><br>' +
                        '• Use high-quality images (Sizing recommended at 1440x690px @ 72DPI.)<br>' +
                        '• This image appears in social media shares<br>' +
                        '• Keep file size under 2MB for better performance' +
                        '</div>'
                    );
                }
            }
            
            // Try adding help text multiple times as Gutenberg loads dynamically
            setTimeout(addFeaturedImageHelp, 1000);
            setTimeout(addFeaturedImageHelp, 2000);
            setTimeout(addFeaturedImageHelp, 3000);
            
            // Also try when user interacts with the editor
            $(document).on('click', '.editor-sidebar', addFeaturedImageHelp);
            $(document).on('click', '.edit-post-sidebar', addFeaturedImageHelp);
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'featured_image_help_gutenberg');

/**
 * ADDING HELP TEXT TO PROPERTY-TYPE TAXONOMY FOR SPECIFIC POST TYPES
 **/
function property_type_help_gutenberg() {
    // Only add help text on post edit screens for post types that use property-type taxonomy
    $screen = get_current_screen();
    if ($screen && in_array($screen->base, ['post']) && is_object_in_taxonomy($screen->post_type, 'property-type')) {
        ?>
        <style>
        .property-type-help {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 4px;
            padding: 12px;
            margin: 15px 0;
            font-size: 13px;
            line-height: 1.4;
        }
        .property-type-help strong {
            color: #0073aa;
        }
        </style>
        <script>
        jQuery(document).ready(function($) {
            function addPropertyTypeHelp() {
                // Check if help text already exists anywhere on the page to prevent duplicates
                if ($('.property-type-help').length > 0) {
                    return;
                }
                
                // Target both Gutenberg and Classic Editor taxonomy panels
                var taxonomySelectors = [
                    '#property-typediv',                    // Classic editor
                    '.taxonomy-panel-property-type',        // Gutenberg taxonomy panel
                    '.components-panel__body:contains("Properties Types")', // Gutenberg panel by title
                    '[data-label*="Properties Types"]',     // Gutenberg panel by data attribute
                    '.editor-post-taxonomies__hierarchical-terms-choice:contains("Properties Types")', // Gutenberg taxonomy
                    'div[class*="property-type"]',          // Any div with property-type in class
                ];
                
                var targetPanel = null;
                
                // Try each selector
                $.each(taxonomySelectors, function(index, selector) {
                    var element = $(selector);
                    if (element.length > 0 && !element.find('.property-type-help').length && !element.siblings('.property-type-help').length) {
                        targetPanel = element;
                        return false; // Break the loop
                    }
                });
                
                // If we found a panel, add the help text
                if (targetPanel && targetPanel.length) {
                    var helpText = '<div class="property-type-help">' +
                        '<strong>💡 Property Type Definitions:</strong><br>' +
                        '• <strong>Mixed-Use:</strong> Mixed-use communities that are made up of individual assets<br>' +
                        '• <strong>Individual:</strong> Individual assets that are included within a Community<br>' +
                        '• <strong>Single-Use:</strong> Standalone assets' +
                        '</div>';
                    
                    // Try different insertion methods
                    if (targetPanel.find('.inside').length) {
                        targetPanel.find('.inside').append(helpText);
                    } else if (targetPanel.find('.components-panel__body').length) {
                        targetPanel.find('.components-panel__body').append(helpText);
                    } else {
                        targetPanel.append(helpText);
                    }
                }
                
                // Alternative approach: Look for any element containing "Properties Types" text
                $('.components-panel__body h2, .postbox h3, .hndle').each(function() {
                    if ($(this).text().toLowerCase().includes('properties types') || 
                        $(this).text().toLowerCase().includes('property type')) {
                        
                        var panel = $(this).closest('.components-panel__body, .postbox');
                        
                        if (panel.length && !panel.find('.property-type-help').length) {
                            var helpText = '<div class="property-type-help">' +
                                '<strong>💡 Property Type Definitions:</strong><br>' +
                                '• <strong>Mixed-Use:</strong> Mixed-use communities that are made up of individual assets<br>' +
                                '• <strong>Individual:</strong> Individual assets that are included within a Community<br>' +
                                '• <strong>Single-Use:</strong> Standalone assets' +
                                '</div>';
                            
                            if (panel.find('.inside').length) {
                                panel.find('.inside').append(helpText);
                            } else {
                                panel.append(helpText);
                            }
                        }
                    }
                });
            }
            
            // Try adding help text multiple times as Gutenberg loads dynamically
            setTimeout(addPropertyTypeHelp, 1000);
            setTimeout(addPropertyTypeHelp, 2000);
            setTimeout(addPropertyTypeHelp, 3000);
            
            // Also try when user interacts with the editor
            $(document).on('click', '.editor-sidebar', addPropertyTypeHelp);
            $(document).on('click', '.edit-post-sidebar', addPropertyTypeHelp);
            $(document).on('click', '.components-panel__body', addPropertyTypeHelp);
            
            // For classic editor
            $(document).on('click', '#property-typediv', addPropertyTypeHelp);
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'property_type_help_gutenberg');