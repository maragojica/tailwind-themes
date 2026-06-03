<?php

$content_block = get_field('content_block_posts');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Posts Block</strong>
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

    $posts_display  = $content_block['posts_display'];
    $by_category    = $content_block['by_category'];
    $posts_category = $content_block['posts_category'];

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

    $contain_class      = $full_width_content ? 'w-full container-full ' : 'container';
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
        : esc_attr__( 'Latest posts', 'ros-custom-theme' );

    // ── WP_Query ──────────────────────────────────────────────────────────────
    $posts_per_page = ( $posts_display === 'all' ) ? -1 : 3;

    $args = [
        'post_type'      => 'post',
        'posts_per_page' => $posts_per_page,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ( $by_category && $posts_category && is_array( $posts_category ) ) {
        $category_ids = array_map( function( $cat ) {
            return is_object( $cat ) ? $cat->term_id : $cat;
        }, $posts_category );

        $args['tax_query'] = [ [
            'taxonomy' => 'category',
            'field'    => 'term_id',
            'terms'    => $category_ids,
        ] ];
    }

    $posts_query   = new WP_Query( $args );
    $count_allpost = $posts_query->post_count;
?>

<section
    class="posts-section max-w-full relative overflow-hidden <?php if ( $bg_color && $bg_color !== 'global' ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> overflow-hidden">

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

                <div class="post-wrap w-full justify-center">

                    <?php if ( $posts_query->have_posts() ) : ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 md:gap-x-10 lg:gap-x-12 gap-y-8 lg:gap-y-12">
                            <?php while ( $posts_query->have_posts() ) : $posts_query->the_post();

                                $posts_title = get_the_title();

                                $featured_image = null;
                                if ( has_post_thumbnail() ) {
                                    $featured_image = [
                                        'url' => get_the_post_thumbnail_url( get_the_ID(), 'full' ),
                                        'alt' => get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ),
                                    ];
                                }

                                if ( has_excerpt() ) {
                                    $short_description = wpautop( get_the_excerpt() );
                                } else {
                                    $short_description = wpautop(
                                        wp_trim_words(
                                            strip_shortcodes( get_the_content( null, false, get_the_ID() ) ),
                                            30,
                                            '&hellip;'
                                        )
                                    );
                                }

                                $post_categories = get_the_category( get_the_ID() );
                                $post_cat_name   = ! empty( $post_categories ) ? esc_html( $post_categories[0]->name ) : '';
                            ?>
                                <article class="post-card <?php if ( $count_allpost > 6 ) echo 'post-item'; ?>">

                                    <?php if ( $featured_image && ! empty( $featured_image['url'] ) ) : ?>
                                        <div class="post-image relative overflow-visible">
                                            <a class="block w-full h-full relative z-[2]"
                                               href="<?php echo esc_url( get_permalink() ); ?>"
                                               aria-label="<?php echo esc_attr( $posts_title ); ?>"
                                               title="<?php echo esc_attr( $posts_title ); ?>"
                                               tabindex="0">
                                                <img
                                                    src="<?php echo esc_url( $featured_image['url'] ); ?>"
                                                    alt="<?php echo esc_attr( $featured_image['alt'] ); ?>"
                                                    loading="lazy"
                                                    decoding="async">
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="post-content group">

                                        <?php if ( $post_cat_name ) : ?>
                                            <div class="eyebrow cat-post">
                                                <?php echo $post_cat_name; ?>
                                            </div>
                                        <?php endif; ?>

                                        <h3 class="post-title mt-[20px] mb-0">
                                            <a href="<?php echo esc_url( get_permalink() ); ?>"
                                               aria-label="<?php echo esc_attr( $posts_title ); ?>"
                                               title="<?php echo esc_attr( $posts_title ); ?>"
                                               tabindex="0">
                                                <?php echo esc_html( $posts_title ); ?>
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

                    <?php if ( $posts_display === 'all' && $count_allpost > 6 ) : ?>
                        <div class="flex items-center gap-4 lg:gap-8 gap-2 mt-[40px] justify-center">
                            <div class="button-container-wrap flex lg:flex-row flex-col gap-[20px] sm:w-fit w-full">
                                <div class="relative group sm:w-fit w-full">
                                    <button type="button"
                                            class="load-more-post btn large btn_fill_primary d-inline-flex align-items-center"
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