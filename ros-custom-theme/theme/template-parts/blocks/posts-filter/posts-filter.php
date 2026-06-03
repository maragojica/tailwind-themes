<?php

$content_block = get_field('content_block_posts_filter');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Posts Filter Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    $bg_color = $content_block['bg_color'];

    $add_breadcrumbs = $content_block['add_breadcrumbs'];

    $heading       = $content_block['heading'];
    $heading_type  = $content_block['heading_type'];
    $heading_color = $content_block['heading_color'] ?: 'global';

    $subheading       = $content_block['subheading'];
    $subheading_color = $content_block['subheading_color'] ?: 'global';

    $description = $content_block['description'];
    $text_size   = $content_block['text_size'];
    $text_color  = $content_block['text_color'] ?: 'global';

    $buttons = $content_block['buttons'];

    $full_width_content     = $content_block['full_width_content'];
    $container_width        = $content_block['container_width'];
    $custom_container_width = $content_block['custom_container_width'];

    $add_top_divider      = $content_block['add_top_divider'];
    $add_bottom_divider   = $content_block['add_bottom_divider'];
    $divider_top_color    = $content_block['divider_top_color']    ?: 'global';
    $divider_bottom_color = $content_block['divider_bottom_color'] ?: 'global';

    $valignment        = $content_block['vertical_alignment'];
    $halignment        = $content_block['horizontal_alignment'];
    $content_alignment = $content_block['content_alignment'];

    $posts_category  = $content_block['posts_category'] ? (array) $content_block['posts_category'] : [];
    $number_of_posts = $content_block['number_of_posts'];
    $post_type       = 'post';
    $cat             = 'category';

    $selected_categories = [];
    foreach ( $posts_category as $term ) {
        if ( is_object( $term ) && isset( $term->term_id ) ) {
            $selected_categories[] = $term->term_id;
        } elseif ( is_numeric( $term ) ) {
            $selected_categories[] = intval( $term );
        }
    }

    $justify_class           = $halignment === 'middle' ? 'justify-center mx-auto' : ( $halignment === 'right' ? 'justify-end' : 'justify-start' );
    $content_alignment_class = $content_alignment === 'right' ? 'text-right'
        : ( $content_alignment === 'center' ? 'text-center mx-auto'
        : ( $content_alignment === 'left'   ? 'text-left' : 'items-stretch' ) );
    $row_classes = ' flex flex-col ' . $justify_class . ' ' . $content_alignment_class . ' '
        . ( $valignment === 'middle' ? 'items-center'
          : ( $valignment === 'bottom' ? 'items-end'
          : ( $valignment === 'top'    ? 'items-start' : 'items-stretch' ) ) );

    // Block settings
    $className   = isset( $block['className'] ) ? $block['className'] : '';
    $anchor      = isset( $block['anchor'] )    ? $block['anchor']    : '';
    $anchor_attr = $anchor ? 'id="' . esc_attr( $anchor ) . '"' : '';
    $block_class = 'block-' . $block['id'];

    // Spacing
    $spacing                = $content_block['spacing'];
    $spacing_top_desktop    = $content_block['spacing_top_desktop'];
    $spacing_bottom_desktop = $content_block['spacing_bottom_desktop'];
    $spacing_top_mobile     = $content_block['spacing_top_mobile'];
    $spacing_bottom_mobile  = $content_block['spacing_bottom_mobile'];

    $spacing_class = '';
    switch ( $spacing ) {
        case 'xsmall': $spacing_class = 'padding-xsmall'; break;
        case 'small':  $spacing_class = 'padding-small';  break;
        case 'medium': $spacing_class = 'padding-medium'; break;
        case 'large':  $spacing_class = 'padding-large';  break;
        case 'xlarge': $spacing_class = 'padding-xlarge'; break;
    }

    $spacing_responsive_class = '';
    if ( ! $spacing_top_desktop )    $spacing_responsive_class .= ' lg:pt-0';
    if ( ! $spacing_bottom_desktop ) $spacing_responsive_class .= ' lg:pb-0';
    if ( ! $spacing_top_mobile )     $spacing_responsive_class .= ' pt-0-important';
    if ( ! $spacing_bottom_mobile )  $spacing_responsive_class .= ' pb-0-important';

    $bg_class = '';
    if ( $bg_color && $bg_color !== 'global' ) {
        $bg_class = 'bg-' . $bg_color;
    }

    $text_size_class = '';
    switch ( $text_size ) {
        case 'xsmall': $text_size_class = ' text-xsmall '; break;
        case 'small':  $text_size_class = ' text-small ';  break;
        case 'large':  $text_size_class = ' text-large ';  break;
        default:       $text_size_class = ' ';
    }

    $contain_class      = $full_width_content ? 'w-full container-full' : 'container';
    $custom_width_value = '';
    if ( ! $full_width_content ) {
        if ( $container_width === false || $container_width == 0 ) {
            $custom_width_value = $custom_container_width ? $custom_container_width . '%' : '100%';
        }
    }

    // ── Heading style ─────────────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Posts', 'ros-custom-theme' );

    // ── WP_Query ──────────────────────────────────────────────────────────────
    $args = [
        'post_type'      => $post_type,
        'post_status'    => 'publish',
        'posts_per_page' => $number_of_posts,
        'orderby'        => 'post_date',
        'order'          => 'DESC',
    ];

    if ( ! empty( $selected_categories ) ) {
        $args['tax_query'] = [ [
            'taxonomy' => $cat,
            'field'    => 'term_id',
            'terms'    => $selected_categories,
            'operator' => 'IN',
        ] ];
    }

    $posts_query   = new WP_Query( $args );
    $count_allpost = $posts_query->post_count;

    wp_enqueue_script( 'posts', get_template_directory_uri() . '/js/posts.js', [ 'jquery' ], ROS_CUSTOM_THEME_VERSION, true );
    wp_localize_script( 'posts', 'NewsInfo', [
        'rest_url'           => rest_url(),
        'nonce'              => wp_create_nonce( 'wp_rest' ),
        'posts_per_page'     => $number_of_posts,
        'current_page'       => 1,
        'default_postype'    => $post_type,
        'taxonomy'           => $cat,
        'filter_categories'  => $selected_categories,
    ] );
?>

<section
    class="posts-filter-section max-w-full relative overflow-hidden <?php if ( $bg_color && $bg_color !== 'global' ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
    <?php echo $anchor_attr; ?>
    aria-label="<?php echo $section_aria_label; ?>">

    <?php if ( $add_top_divider ) : ?>
        <div class="container mx-auto">
            <div class="w-full h-[2px] divider-top"
                <?php if ( $divider_top_color && $divider_top_color !== 'global' ) : ?>
                    style="background-color: var(--wp--preset--color--<?php echo esc_attr( $divider_top_color ); ?>);"
                <?php endif; ?>></div>
        </div>
    <?php endif; ?>

    <div class="w-full mx-auto <?php echo esc_attr( $spacing_class ); ?> <?php echo esc_attr( $spacing_responsive_class ); ?>">

        <?php if ( $add_breadcrumbs && ! empty( $content_block['breadcrumbs'] ) ) :
            ros_render_breadcrumbs(
                $content_block['breadcrumbs'],
                $contain_class,
                $halignment,
                $custom_width_value
            );
        endif; ?>

        <div class="<?php echo esc_attr( $contain_class ); ?> mx-auto relative z-2">
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> lg:gap-y-0 gap-y-[3em] overflow-hidden">

                <?php if ( $subheading || $heading || $description || $buttons ) : ?>
                    <div class="section-header mb-[3em] <?php echo esc_attr( $content_alignment_class ); ?>">

                        <?php if ( $subheading ) : ?>
                            <div class="eyebrow mb-[20px]"
                                <?php if ( $subheading_color && $subheading_color !== 'global' ) : ?>
                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $subheading_color ); ?>);"
                                <?php endif; ?>>
                                <?php echo $subheading; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $heading ) : ?>
                            <?php if ( $heading_type === 'headone' ) : ?>
                                <h1 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h1>
                            <?php elseif ( $heading_type === 'headtwo' ) : ?>
                                <h2 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h2>
                            <?php elseif ( $heading_type === 'headthree' ) : ?>
                                <h3 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h3>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ( $description ) : ?>
                            <div class="text-content style-disc <?php echo $text_size_class; ?> mt-[18px] lg:w-[63%] <?php echo esc_attr( $content_alignment_class ); ?>"
                                <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                                <?php endif; ?>>
                                <?php echo $description; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $selected_categories ) ) : ?>
                    <div class="row-portfolio-filter relative z-[4] w-full lg:mb-[4em]">

                        <nav class="xl:flex hidden text-center select-category-blog filters-projects justify-between items-center gap-[48px] mb-9"
                             aria-label="<?php esc_attr_e( 'Filter posts by category', 'ros-custom-theme' ); ?>">
                            <a href="#" tabindex="0"
                               aria-label="<?php esc_attr_e( 'Show all posts', 'ros-custom-theme' ); ?>"
                               title="<?php esc_attr_e( 'All', 'ros-custom-theme' ); ?>"
                               class="blog-link active"
                               data-category-id=""
                               data-postype="<?php echo esc_attr( $post_type ); ?>"
                               data-taxonomy="<?php echo esc_attr( $cat ); ?>">
                                <?php esc_html_e( 'Show All', 'ros-custom-theme' ); ?>
                            </a>
                            <div class="flex items-center gap-[29px]">
                                <?php foreach ( $selected_categories as $category_id ) :
                                    $category = get_term( $category_id, $cat );
                                    if ( ! is_wp_error( $category ) ) : ?>
                                        <a href="#" tabindex="0"
                                           aria-label="<?php echo esc_attr( $category->name ); ?>"
                                           title="<?php echo esc_attr( $category->name ); ?>"
                                           class="blog-link"
                                           data-category-id="<?php echo esc_attr( $category->term_id ); ?>"
                                           data-postype="<?php echo esc_attr( $post_type ); ?>"
                                           data-taxonomy="<?php echo esc_attr( $cat ); ?>">
                                            <?php echo esc_html( $category->name ); ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </nav>

                        <div class="categories-filters posts-dropdown-wrapper xl:hidden block mb-9 relative w-full max-w-full">
                            <button type="button"
                                    class="posts-dropdown-button w-full flex items-center justify-between px-6 py-4 bg-accent-light border border-accent-light text-left cursor-pointer transition-all duration-300 hover:border-gray-600"
                                    aria-expanded="false"
                                    aria-controls="posts-dropdown-menu-<?php echo esc_attr( $block['id'] ); ?>"
                                    aria-label="<?php esc_attr_e( 'Filter by category', 'ros-custom-theme' ); ?>">
                                <span class="posts-dropdown-selected text-[18px] font-semibold text-primary uppercase">
                                    <?php esc_html_e( 'Show All', 'ros-custom-theme' ); ?>
                                </span>
                                <svg class="posts-dropdown-icon w-5 h-5 transition-transform duration-200"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                     aria-hidden="true" focusable="false">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="posts-dropdown-menu-<?php echo esc_attr( $block['id'] ); ?>"
                                 class="posts-dropdown-menu hidden absolute top-full left-0 right-0 bg-accent-light border border-accent-light shadow-lg mt-2 w-full max-h-[400px] overflow-y-auto z-50">
                                <div class="select-category-blog">
                                    <a href="#" tabindex="0"
                                       aria-label="<?php esc_attr_e( 'Show all posts', 'ros-custom-theme' ); ?>"
                                       title="<?php esc_attr_e( 'All', 'ros-custom-theme' ); ?>"
                                       class="blog-link active block px-6 py-3 hover:bg-primary hover:text-white text-[16px] font-semibold transition-all duration-200"
                                       data-category-id=""
                                       data-postype="<?php echo esc_attr( $post_type ); ?>"
                                       data-taxonomy="<?php echo esc_attr( $cat ); ?>">
                                        <?php esc_html_e( 'Show All', 'ros-custom-theme' ); ?>
                                    </a>
                                    <?php foreach ( $selected_categories as $category_id ) :
                                        $category = get_term( $category_id, $cat );
                                        if ( ! is_wp_error( $category ) ) : ?>
                                            <a href="#" tabindex="0"
                                               aria-label="<?php echo esc_attr( $category->name ); ?>"
                                               title="<?php echo esc_attr( $category->name ); ?>"
                                               class="blog-link block px-6 py-3 hover:bg-primary hover:text-white text-[16px] font-medium transition-all duration-200 border-b border-gray-100 last:border-b-0"
                                               data-category-id="<?php echo esc_attr( $category->term_id ); ?>"
                                               data-postype="<?php echo esc_attr( $post_type ); ?>"
                                               data-taxonomy="<?php echo esc_attr( $cat ); ?>">
                                                <?php echo esc_html( $category->name ); ?>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endif; ?>

                <div class="post-wrap w-full justify-center">

                    <?php if ( $posts_query->have_posts() ) : ?>
                        <div id="main-posts"
                             class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 md:gap-x-10 lg:gap-x-12 gap-y-8 lg:gap-y-12">
                            <?php while ( $posts_query->have_posts() ) : $posts_query->the_post();

                                $post_id    = get_the_ID();
                                $post_title = get_the_title();

                                $featured_image = null;
                                if ( has_post_thumbnail() ) {
                                    $featured_image = [
                                        'url' => get_the_post_thumbnail_url( $post_id, 'full' ),
                                        'alt' => get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ),
                                    ];
                                }

                                if ( has_excerpt() ) {
                                    $short_description = wpautop( get_the_excerpt() );
                                } else {
                                    $short_description = wpautop(
                                        wp_trim_words(
                                            strip_shortcodes( get_the_content( null, false, $post_id ) ),
                                            30,
                                            '&hellip;'
                                        )
                                    );
                                }

                                $terms          = get_the_terms( $post_id, $cat );
                                $category_names = [];
                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    foreach ( $terms as $term ) {
                                        if ( strtolower( $term->name ) !== 'all' ) {
                                            $category_names[] = $term->name;
                                        }
                                    }
                                }
                                $categories_display = ! empty( $category_names ) ? implode( ', ', $category_names ) : '';
                            ?>
                                <article class="post-card <?php if ( $count_allpost > 6 ) echo 'post-item'; ?>">

                                    <?php if ( $featured_image && ! empty( $featured_image['url'] ) ) : ?>
                                        <div class="post-image relative overflow-visible">
                                            <a class="block w-full h-full relative z-[2]"
                                               href="<?php echo esc_url( get_permalink() ); ?>"
                                               tabindex="0"
                                               aria-label="<?php echo esc_attr( $post_title ); ?>"
                                               title="<?php echo esc_attr( $post_title ); ?>">
                                                <img
                                                    src="<?php echo esc_url( $featured_image['url'] ); ?>"
                                                    alt="<?php echo esc_attr( $featured_image['alt'] ); ?>"
                                                    loading="lazy"
                                                    decoding="async">
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="post-content group">

                                        <?php if ( $categories_display ) : ?>
                                            <div class="eyebrow cat-post">
                                                <?php echo esc_html( $categories_display ); ?>
                                            </div>
                                        <?php endif; ?>

                                        <h3 class="post-title mt-[20px] mb-0">
                                            <a class="group-hover:text-secondary"
                                               href="<?php echo esc_url( get_permalink() ); ?>"
                                               tabindex="0"
                                               aria-label="<?php echo esc_attr( $post_title ); ?>"
                                               title="<?php echo esc_attr( $post_title ); ?>">
                                                <?php echo esc_html( $post_title ); ?>
                                            </a>
                                        </h3>

                                        <?php if ( $short_description ) : ?>
                                            <div class="post-description mt-[20px]">
                                                <?php echo $short_description; ?>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                </article>

                            <?php endwhile; wp_reset_postdata(); ?>
                        </div>

                    <?php else : ?>
                        <div class="text-center py-12">
                            <p class="text-foreground"><?php esc_html_e( 'No posts to display.', 'ros-custom-theme' ); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ( $posts_query->found_posts > $number_of_posts ) : ?>
                        <div class="flex items-center gap-4 lg:gap-8 mt-[40px] justify-center">
                            <div class="button-container-wrap flex lg:flex-row flex-col gap-[20px] sm:w-fit w-full">
                                <div class="relative group sm:w-fit w-full">
                                    <button id="load-more"
                                            type="button"
                                            class="btn large btn_fill_primary d-inline-flex align-items-center"
                                            aria-label="<?php esc_attr_e( 'Load more posts', 'ros-custom-theme' ); ?>">
                                        <?php esc_html_e( 'Load More', 'ros-custom-theme' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <?php if ( $buttons ) : ?>
                    <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col justify-center">
                        <?php foreach ( $buttons as $button ) :
                            $button_link   = $button['button'];
                            $button_size   = $button['button_size'];
                            $button_style  = $button['button_style'];
                            $button_action = $button['button_action'];
                            $icon_svg      = $button['icon_svg'];
                            $icon_align    = $button['icon_align'];
                            $btn_align_class = ( $icon_align === 'left' ) ? ' flex-row-reverse' : '';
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
                                   class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center <?php echo esc_attr( $btn_align_class ); ?>">
                                    <?php echo esc_html( $title ); ?>
                                    <?php echo ros_hero_render_button_icon( $button_action, $icon_svg, $icon_align ); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php if ( $add_bottom_divider ) : ?>
        <div class="container mx-auto divider-bottom"
            <?php if ( $divider_bottom_color && $divider_bottom_color !== 'global' ) : ?>
                style="background-color: var(--wp--preset--color--<?php echo esc_attr( $divider_bottom_color ); ?>);"
            <?php endif; ?>>
            <div class="w-full h-[2px]"></div>
        </div>
    <?php endif; ?>

</section>

<?php } ?>