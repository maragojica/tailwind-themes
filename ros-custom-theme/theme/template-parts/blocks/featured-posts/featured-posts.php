<?php

$content_block = get_field('content_block_featured_posts');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Featured Posts Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    // ─────────────────────────────────────────────────────────────────────────
    // LCP FLAG
    // ─────────────────────────────────────────────────────────────────────────
    $is_lcp_image = ! empty( $content_block['is_lcp_image'] );

    $bg_color = $content_block['bg_color'];

    $add_breadcrumbs = $content_block['add_breadcrumbs'];

    $heading       = $content_block['heading'];
    $heading_type  = $content_block['heading_type'];
    $heading_color = $content_block['heading_color'] ?: 'global';

    $subheading       = $content_block['subheading'];
    $subheading_color = $content_block['subheading_color'] ?: 'global';

    $featured_posts        = $content_block['featured_posts'];
    $add_posts_description = $content_block['add_posts_description'];
    $description_type      = $content_block['description_type'];
    $post_description      = $content_block['post_description'];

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
    $content_alignment_class = $content_alignment === 'right' ? 'text-right' : ( $content_alignment === 'center' ? 'text-center' : ( $content_alignment === 'left' ? 'text-left' : 'items-stretch' ) );
    $row_classes             = ' flex flex-col lg:flex-row ' . $justify_class . ' ' . $content_alignment_class . ' '
                             . ( $valignment === 'middle' ? 'items-center' : ( $valignment === 'bottom' ? 'items-end' : ( $valignment === 'top' ? 'items-start' : 'items-stretch' ) ) );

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

    $heading_tag = match( $heading_type ) {
        'headone'   => 'h1',
        'headtwo'   => 'h2',
        'headthree' => 'h3',
        default     => 'h2',
    };

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Featured post', 'ros-custom-theme' );
?>

<section
    class="featured-posts-section max-w-full relative overflow-hidden <?php if ( $bg_color && $bg_color !== 'global' ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> lg:gap-y-0 gap-y-[3em] overflow-hidden"
                <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>

                <div class="content-wrap w-full justify-center">

                    <?php if ( $heading ) : ?>
                        <<?php echo $heading_tag; ?> class="mb-0" <?php echo $heading_style; ?>>
                            <?php echo $heading; ?>
                        </<?php echo $heading_tag; ?>>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <div class="text-content style-disc <?php echo $text_size_class; ?> mt-[18px]"
                            <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $description; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $featured_posts ) :

                        $fn_title     = $featured_posts->post_title;
                        $fn_image_id  = get_post_thumbnail_id( $featured_posts->ID );
                        $fn_permalink = get_permalink( $featured_posts->ID );

                        $fn_image_src = null;
                        if ( $fn_image_id ) {
                            $fn_img_data  = wp_get_attachment_image_src( $fn_image_id, 'general-large' );
                            $fn_image_src = $fn_img_data ? $fn_img_data[0] : wp_get_attachment_url( $fn_image_id );
                        }

                        if ( $is_lcp_image && $fn_image_src ) {
                            set_transient(
                                'ros_lcp_fn_img_' . get_the_ID(),
                                $fn_image_src,
                                12 * HOUR_IN_SECONDS
                            );
                        }
                    ?>
                        <div class="post-featured group w-full flex flex-col-reverse lg:flex-row items-stretch text-left"
                             style="margin-top: var(--fn-top-margin);">

                            <?php if ( ! empty( $fn_image_src ) ) : ?>
                                <div class="fn-image-panel">
                                    <div class="fn-image-bg"
                                         style="background-image: url('<?php echo esc_url( $fn_image_src ); ?>');"
                                         role="img"
                                         aria-label="<?php echo esc_attr( $fn_title ); ?>">
                                        <a href="<?php echo esc_url( $fn_permalink ); ?>"
                                           aria-label="<?php echo esc_attr( $fn_title ); ?>"
                                           title="<?php echo esc_attr( $fn_title ); ?>"
                                           tabindex="0"
                                           class="fn-image-link block w-full h-full"
                                           aria-hidden="true"
                                           tabindex="-1"></a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ( $fn_title ) : ?>
                                <div class="fn-content-panel flex flex-col justify-center">

                                    <?php if ( $subheading ) : ?>
                                        <div class="eyebrow fn-eyebrow"
                                            <?php if ( $subheading_color && $subheading_color !== 'global' ) : ?>
                                                style="color: var(--wp--preset--color--<?php echo esc_attr( $subheading_color ); ?>);"
                                            <?php endif; ?>>
                                            <?php echo $subheading; ?>
                                        </div>
                                    <?php endif; ?>

                                    <h3 class="fn-title mb-0">
                                        <a href="<?php echo esc_url( $fn_permalink ); ?>"
                                           aria-label="<?php echo esc_attr( $fn_title ); ?>"
                                           title="<?php echo esc_attr( $fn_title ); ?>"
                                           tabindex="0">
                                            <?php echo $fn_title; ?>
                                        </a>
                                    </h3>

                                    <?php if ( $add_posts_description ) :
                                        $fn_desc_output = '';

                                        if ( $description_type === 'custom' ) {
                                            $fn_desc_output = $post_description;
                                        } else {
                                            $fn_post_obj    = get_post( $featured_posts->ID );
                                            $fn_raw_excerpt = isset( $fn_post_obj->post_excerpt ) ? trim( $fn_post_obj->post_excerpt ) : '';

                                            if ( $fn_raw_excerpt !== '' ) {
                                                $fn_desc_output = wpautop( $fn_raw_excerpt );
                                            } else {
                                                $fn_desc_output = wpautop(
                                                    wp_trim_words(
                                                        strip_shortcodes( get_the_content( null, false, $featured_posts->ID ) ),
                                                        30,
                                                        '&hellip;'
                                                    )
                                                );
                                            }
                                        }

                                        if ( $fn_desc_output ) : ?>
                                            <div class="fn-description text-content mt-[18px]">
                                                <?php echo wp_kses_post( $fn_desc_output ); ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if ( $buttons ) : ?>
                                        <div class="wrap-btn flex flex-wrap gap-3 fn-btn-row md:flex-row flex-col justify-start">
                                            <?php foreach ( $buttons as $button ) :
                                                $button_link   = $button['button'];
                                                $button_size   = $button['button_size'];
                                                $button_style  = $button['button_style'];
                                                $button_action = $button['button_action'];
                                                $icon_svg      = $button['icon_svg'];
                                                $icon_align    = $button['icon_align'];
                                                $btn_align_class = ( $icon_align === 'left' ) ? ' flex-row-reverse' : '';
                                                if ( ! $button_link ) continue;
                                                $btn_url    = $button_link['url'];
                                                $btn_title  = $button_link['title'];
                                                $btn_target = $button_link['target'] ?: '_self';
                                            ?>
                                                <div class="position-relative flex">
                                                    <a href="<?php echo esc_url( $btn_url ); ?>"
                                                       role="button"
                                                       tabindex="0"
                                                       target="<?php echo esc_attr( $btn_target ); ?>"
                                                       aria-label="<?php echo esc_attr( $btn_title ); ?>"
                                                       title="<?php echo esc_attr( $btn_title ); ?>"
                                                       class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center<?php echo esc_attr( $btn_align_class ); ?>">
                                                        <?php echo esc_html( $btn_title ); ?>
                                                        <?php echo ros_hero_render_button_icon( $button_action, $icon_svg, $icon_align ); ?>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                </div>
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