<?php

$content_block = get_field('content_block_logos_slider');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Logos Slider Block</strong>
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

    $slider_logos = $content_block['slider_logos'];
    $buttons      = $content_block['buttons'];

    $full_width_content     = $content_block['full_width_content'];
    $container_width        = $content_block['container_width'];
    $custom_container_width = $content_block['custom_container_width'];

    $add_top_divider      = $content_block['add_top_divider'];
    $add_bottom_divider   = $content_block['add_bottom_divider'];
    $divider_top_color    = $content_block['divider_top_color']    ?: 'global';
    $divider_bottom_color = $content_block['divider_bottom_color'] ?: 'global';

    $valignment        = $content_block['vertical_alignment'];
    $btnalignment      = $content_block['button_alignment'];
    $content_alignment = $content_block['content_alignment'] ?: 'left';
    $row_gap           = $content_block['row_gap'];

    $align_text = [
        'left'   => 'text-left',
        'center' => 'text-center',
        'right'  => 'text-center lg:text-right',
    ];
    $align = $align_text[ $content_alignment ] ?? 'text-left';

    $row_classes = ' flex flex-col '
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

    $row_gap_class = '';
    switch ( $row_gap ) {
        case 'xsmall': $row_gap_class = ' lg:py-[var(--row-gap-xsmall)]'; break;
        case 'small':  $row_gap_class = ' lg:py-[var(--row-gap-small)]';  break;
        case 'medium': $row_gap_class = ' lg:py-[var(--row-gap-medium)]'; break;
        case 'large':  $row_gap_class = ' lg:py-[var(--row-gap-large)]';  break;
        case 'xlarge': $row_gap_class = ' lg:py-[var(--row-gap-xlarge)]'; break;
        default:       $row_gap_class = ' lg:py-[var(--row-gap-medium)]'; break;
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

    $btn_align_class = match( $btnalignment ) {
        'center' => 'lg:justify-center',
        'right'  => 'lg:justify-end',
        default  => 'lg:justify-start',
    };

    // ── Heading style ─────────────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Logo slider', 'ros-custom-theme' );
?>

<section
    class="logo-slider-section max-w-full relative overflow-hidden <?php if ( $bg_color && $bg_color !== 'global' ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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
                'container',
                'left',
                ''
            );
        endif; ?>

        <div class="<?php echo esc_attr( $contain_class ); ?> mx-auto relative z-2">
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> lg:gap-y-0 gap-y-[2em] overflow-hidden mx-auto"
                <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>

                <div class="content-wrap w-full justify-center <?php echo esc_attr( $align ); ?>">

                    <?php if ( $subheading ) : ?>
                        <div class="eyebrow mb-[20px]"
                            <?php if ( $subheading_color && $subheading_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $subheading_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $subheading; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $heading ) : ?>
                        <?php if ( $heading_type === 'headthree' ) : ?>
                            <h3 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h3>
                        <?php elseif ( $heading_type === 'headtwo' ) : ?>
                            <h2 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h2>
                        <?php elseif ( $heading_type === 'headone' ) : ?>
                            <h1 class="mb-0" <?php echo $heading_style; ?>><?php echo $heading; ?></h1>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <div class="text-content style-disc <?php echo $text_size_class; ?> mt-[18px]"
                            <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $description; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <?php if ( $slider_logos ) :
                    $logos_count = count( $slider_logos );
                    $slider_id   = 'logos-slider-' . $block['id'];
                ?>
                    <div class="logos-slider-section"
                         role="region"
                         aria-label="<?php esc_attr_e( 'Partner logos', 'ros-custom-theme' ); ?>">
                        <div class="w-full">
                            <div id="<?php echo esc_attr( $slider_id ); ?>"
                                 class="owl-carousel logos-slider"
                                 role="region"
                                 aria-live="polite"
                                 aria-atomic="false"
                                 data-logo-count="<?php echo esc_attr( $logos_count ); ?>">
                                <?php foreach ( $slider_logos as $index => $logo ) :
                                    $logo_image  = $logo['logo'];
                                    $logo_link   = $logo['link'];
                                    if ( ! $logo_image ) continue;
                                    $logo_alt    = $logo_image['alt'] ?: sprintf( __( 'Partner logo %d', 'ros-custom-theme' ), $index + 1 );
                                ?>
                                    <div class="logo-item">
                                        <?php if ( $logo_link ) :
                                            $link_url    = $logo_link['url'];
                                            $link_title  = $logo_link['title'] ?: $logo_alt;
                                            $link_target = $logo_link['target'] ?: '_self';
                                        ?>
                                            <a href="<?php echo esc_url( $link_url ); ?>"
                                               target="<?php echo esc_attr( $link_target ); ?>"
                                               aria-label="<?php echo esc_attr( $link_title ); ?>"
                                               title="<?php echo esc_attr( $link_title ); ?>"
                                               class="logo-link"
                                               <?php if ( $link_target === '_blank' ) echo 'rel="noopener noreferrer"'; ?>>
                                                <img
                                                    class="logo-image"
                                                    src="<?php echo esc_url( $logo_image['url'] ); ?>"
                                                    alt="<?php echo esc_attr( $logo_alt ); ?>"
                                                    width="150"
                                                    height="80"
                                                    loading="lazy"
                                                    decoding="async">
                                            </a>
                                        <?php else : ?>
                                            <div class="logo-wrapper">
                                                <img
                                                    class="logo-image"
                                                    src="<?php echo esc_url( $logo_image['url'] ); ?>"
                                                    alt="<?php echo esc_attr( $logo_alt ); ?>"
                                                    width="150"
                                                    height="80"
                                                    loading="lazy"
                                                    decoding="async">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( $buttons ) : ?>
                    <div class="wrap-btn flex flex-wrap gap-3 md:flex-row flex-col <?php echo esc_attr( $btn_align_class ); ?>">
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