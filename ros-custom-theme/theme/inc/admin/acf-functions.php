<?php
/**
 * Functions which enhance the theme by hooking into Advanced Custom Fields.
 *
 * @package ROS_Custom_Theme
 */


/**
 * Register Block Category
 */
function custom_theme_block_category($categories, $block_editor_context)
{
    if (!empty($block_editor_context->post)) {
        return array_merge(
            $categories,
            array(
                array(
                    'slug'  => 'custom-block-category',
                    'title' => 'ROS Blocks',
                ),
            )
        );
    }

    return $categories;
}
add_filter('block_categories_all', 'custom_theme_block_category', 10, 2);

/**
 * Register's all blocks found in the blocks directory that have a valid block.json file.
 */
function register_acf_blocks_from_directory() {
    $blocks_dir = get_template_directory() . '/template-parts/blocks/';
    
    if ( ! is_dir( $blocks_dir ) ) {
        return;
    }

    $block_folders = scandir( $blocks_dir );

    foreach ( $block_folders as $folder ) {
        if ( $folder === '.' || $folder === '..' ) {
            continue;
        }
        $block_json_file = $blocks_dir . $folder . '/block.json';
        if ( file_exists( $block_json_file ) ) {
            register_block_type( $block_json_file );
        }
    }
}
add_action( 'init', 'register_acf_blocks_from_directory' );