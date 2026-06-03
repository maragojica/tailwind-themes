<?php

$content_block = get_field('content_block_faqs');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>FAQs Block</strong>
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

    $media_type    = $content_block['media_type'];
    $image         = $content_block['image'];
    $rounded_media = $content_block['rounded_media'];
    $media_radius  = $content_block['media_radius'] ? $content_block['media_radius'] . 'px' : '0px';

    $video_type = $content_block['video_type'];
    $videomp4   = $content_block['video_mp4'];
    $video_webm = $content_block['video_webm'];
    $youtube_id = $content_block['youtube_id'];
    $vimeo_id   = $content_block['vimeo_id'];
    $poster     = $content_block['poster'];

    $questions = $content_block['questions'];

    $full_width_content     = $content_block['full_width_content'];
    $container_width        = $content_block['container_width'];
    $custom_container_width = $content_block['custom_container_width'];

    $add_top_divider      = $content_block['add_top_divider'];
    $add_bottom_divider   = $content_block['add_bottom_divider'];
    $divider_top_color    = $content_block['divider_top_color']    ?: 'global';
    $divider_bottom_color = $content_block['divider_bottom_color'] ?: 'global';

    $reverse_desktop = in_array( 'yes', $content_block['reverse_order_desktop'] );
    $reverse_mobile  = in_array( 'yes', $content_block['reverse_order_mobile'] );

    $valignment        = $content_block['vertical_alignment'];
    $btnalignment      = $content_block['button_alignment'];
    $content_alignment = $content_block['content_alignment'];
    $columns_size      = $content_block['columns_size'];
    $columns_gap       = $content_block['columns_gap'];
    $row_gap           = $content_block['row_gap'];

    $content_alignment_class = $content_alignment === 'right' ? 'text-right'
        : ( $content_alignment === 'center' ? 'text-center'
        : ( $content_alignment === 'left'   ? 'text-left' : 'items-stretch' ) );

    $row_classes = ' flex flex-col '
        . ( $columns_size !== 'full' ? 'lg:flex-row ' : '' )
        . $content_alignment_class . ' '
        . ( $columns_size !== 'full' && $reverse_desktop ? 'lg:flex-row-reverse ' : '' )
        . ( $reverse_mobile ? 'flex-col-reverse ' : '' )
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

    switch ( $columns_size ) {
        case 'full':
            $heading_width = 'w-full flex flex-col';
            $content_width = 'w-full flex flex-col';
            break;
        case 'small':
            $heading_width = 'w-full lg:w-[30%] flex flex-col';
            $content_width = 'w-full lg:w-[70%] flex flex-col';
            break;
        case 'small-reverse':
            $heading_width = 'w-full lg:w-[70%] flex flex-col';
            $content_width = 'w-full lg:w-[30%] flex flex-col';
            break;
        case 'equal':
            $heading_width = 'w-full lg:w-1/2 flex flex-col';
            $content_width = 'w-full lg:w-1/2';
            break;
        case 'wide':
            $heading_width = 'w-full lg:w-7/12 flex flex-col';
            $content_width = 'w-full lg:w-5/12';
            break;
        case 'wide-reverse':
            $heading_width = 'w-full lg:w-5/12 flex flex-col';
            $content_width = 'w-full lg:w-7/12 flex flex-col';
            break;
        case 'narrow':
            $heading_width = 'w-full lg:w-[45%] flex flex-col';
            $content_width = 'w-full lg:w-[55%] flex flex-col';
            break;
        case 'narrow-reverse':
            $heading_width = 'w-full lg:w-[55%] flex flex-col';
            $content_width = 'w-full lg:w-[45%] flex flex-col';
            break;
        default:
            $heading_width = 'w-full lg:w-1/2 flex flex-col';
            $content_width = 'w-full lg:w-1/2 flex flex-col';
            break;
    }

    $columns_gap_class = '';
    switch ( $columns_gap ) {
        case 'none':   $columns_gap_class = ' lg:pr-0 lg:pl-0'; break;
        case 'xsmall': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-xsmall)] lg:pr-0' : ' lg:pr-[var(--column-gap-xsmall)] lg:pl-0'; break;
        case 'small':  $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-small)] lg:pr-0'  : ' lg:pr-[var(--column-gap-small)] lg:pl-0';  break;
        case 'medium': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-medium)] lg:pr-0' : ' lg:pr-[var(--column-gap-medium)] lg:pl-0'; break;
        case 'large':  $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-large)] lg:pr-0'  : ' lg:pr-[var(--column-gap-large)] lg:pl-0';  break;
        case 'xlarge': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-xlarge)] lg:pr-0' : ' lg:pr-[var(--column-gap-xlarge)] lg:pl-0'; break;
        default:       $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-large)] lg:pr-0'  : ' lg:pr-[var(--column-gap-large)] lg:pl-0';  break;
    }

    $row_gap_class = '';
    switch ( $row_gap ) {
        case 'none':   $row_gap_class = ' lg:py-0';                        break;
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

    $contain_class = $full_width_content
        ? 'w-full container-full ' . ( $reverse_desktop ? 'pr-contain not-rp' : 'pl-contain not-lp' )
        : 'container';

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

    $faq_icon_style = get_field( 'faq_icon_style', 'option' ) ?: 'swap';
    $faq_text_size  = get_field( 'faq_text_size',  'option' ) ?: 'medium';

    $text_faq_size_class = '';
    switch ( $faq_text_size ) {
        case 'xsmall': $text_faq_size_class = ' text-xsmall '; break;
        case 'small':  $text_faq_size_class = ' text-small ';  break;
        case 'large':  $text_faq_size_class = ' text-large ';  break;
        default:       $text_faq_size_class = ' ';
    }

    // ── Heading style ─────────────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Frequently asked questions', 'ros-custom-theme' );

    // ── Allowed SVG tags for wp_kses ──────────────────────────────────────────
    $allowed_svg = [
        'svg'    => [ 'xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true, 'aria-hidden' => true, 'focusable' => true, 'role' => true, 'class' => true, 'style' => true ],
        'path'   => [ 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'fill-rule' => true, 'clip-rule' => true ],
        'circle' => [ 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true ],
        'rect'   => [ 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'fill' => true ],
        'g'      => [ 'fill' => true, 'mask' => true, 'transform' => true ],
        'mask'   => [ 'id' => true, 'style' => true, 'maskunits' => true, 'x' => true, 'y' => true, 'width' => true, 'height' => true ],
        'defs'   => [],
        'title'  => [],
        'desc'   => [],
        'use'    => [ 'href' => true, 'xlink:href' => true ],
        'symbol' => [ 'id' => true, 'viewbox' => true ],
    ];
?>

<section
    class="faqs-section max-w-full relative overflow-hidden <?php if ( $bg_color ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> lg:gap-y-0 gap-y-[3em] overflow-hidden mx-auto"
                <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>

                <div class="content-wrap <?php echo esc_attr( $heading_width ); ?> <?php echo $row_gap_class; ?> <?php echo $columns_gap_class; ?> justify-center">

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

                    <?php if ( $media_type['value'] !== 'none' ) : ?>
                        <div class="w-full h-fit <?php if ( $media_type['value'] === 'image' ) echo 'min-h-[20em] md:min-h-[30em]'; ?> mt-[2em] relative">

                            <?php if ( $media_type['value'] === 'image' && ! empty( $image ) ) :
                                $image_id  = $image['ID'];
                                $image_alt = ! empty( $image['alt'] ) ? $image['alt'] : wp_strip_all_tags( $heading );

                                $src_small     = wp_get_attachment_image_url( $image_id, 'general-small' );
                                $src_medium    = wp_get_attachment_image_url( $image_id, 'general-medium' );
                                $src_large     = wp_get_attachment_image_url( $image_id, 'general-large' );
                                $src_small_2x  = wp_get_attachment_image_url( $image_id, 'general-small-2x' );
                                $src_medium_2x = wp_get_attachment_image_url( $image_id, 'general-medium-2x' );
                                $src_large_2x  = wp_get_attachment_image_url( $image_id, 'general-large-2x' );
                                $src_fallback  = $src_medium ?: wp_get_attachment_url( $image_id );

                                $image_meta   = wp_get_attachment_metadata( $image_id );
                                $image_width  = $image_meta['width']  ?? '';
                                $image_height = $image_meta['height'] ?? '';
                            ?>
                                <img
                                    class="absolute inset-0 object-cover object-center w-full h-full"
                                    <?php if ( $rounded_media && $media_radius ) : ?>style="border-radius: <?php echo esc_attr( $media_radius ); ?>;"<?php endif; ?>
                                    src="<?php echo esc_url( $src_fallback ); ?>"
                                    alt="<?php echo esc_attr( $image_alt ); ?>"
                                    width="<?php echo esc_attr( $image_width ); ?>"
                                    height="<?php echo esc_attr( $image_height ); ?>"
                                    srcset="
                                        <?php echo esc_url( $src_small );     ?> 400w,
                                        <?php echo esc_url( $src_small_2x );  ?> 800w,
                                        <?php echo esc_url( $src_medium );    ?> 800w,
                                        <?php echo esc_url( $src_medium_2x ); ?> 1600w,
                                        <?php echo esc_url( $src_large );     ?> 1200w,
                                        <?php echo esc_url( $src_large_2x );  ?> 2400w"
                                    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 100vw, 50vw"
                                    loading="lazy"
                                    decoding="async">

                            <?php elseif ( $media_type['value'] === 'video' ) : ?>

                                <?php if ( $rounded_media && $media_radius ) : ?>
                                    <style>.plyr { border-radius: <?php echo esc_attr( $media_radius ); ?>; }</style>
                                <?php endif; ?>

                                <?php if ( $video_type['value'] === 'file' ) : ?>
                                    <video class="player" playsinline controls
                                        <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>>
                                        <?php if ( $videomp4 )   : ?><source src="<?php echo esc_url( $videomp4 );   ?>" type="video/mp4"><?php endif; ?>
                                        <?php if ( $video_webm ) : ?><source src="<?php echo esc_url( $video_webm ); ?>" type="video/webm"><?php endif; ?>
                                    </video>
                                <?php elseif ( $video_type['value'] === 'youtube' ) : ?>
                                    <div class="player"
                                         data-plyr-provider="youtube"
                                         data-plyr-embed-id="<?php echo esc_attr( $youtube_id ); ?>"
                                         <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>></div>
                                <?php elseif ( $video_type['value'] === 'vimeo' ) : ?>
                                    <div class="player"
                                         data-plyr-provider="vimeo"
                                         data-plyr-embed-id="<?php echo esc_attr( $vimeo_id ); ?>"
                                         <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>></div>
                                <?php endif; ?>

                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $columns_size !== 'full' && $buttons ) : ?>
                        <?php echo ros_render_faq_buttons( $buttons, $btn_align_class ); ?>
                    <?php endif; ?>

                </div>

                <div class="info-wrap <?php echo esc_attr( $content_width ); ?>">

                    <?php if ( $questions ) : ?>
                        <div class="w-full overflow-hidden <?php echo ( $columns_size === 'full' ) ? 'lg:mt-[34px]' : 'lg:mt-0'; ?>"
                             data-faq-icon-style="<?php echo esc_attr( $faq_icon_style ); ?>">
                            <?php foreach ( $questions as $index => $question ) :
                                $unique_id = $block['id'] . '-' . $index;
                            ?>
                                <div class="wrap-faqs full-border shadow-faqs"
                                     style="margin-top: var(--faq-item-gap, 10px); border-radius: var(--faq-border-radius, 0px);">
                                    <button
                                        id="controlsAccordionItem<?php echo esc_attr( $unique_id ); ?>"
                                        type="button"
                                        class="cursor-pointer accordion-header flex w-full items-center justify-between gap-4 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                        aria-controls="accordionItem<?php echo esc_attr( $unique_id ); ?>"
                                        aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                        <div class="faq-header my-0 w-fit">
                                            <?php echo esc_html( $question['title'] ); ?>
                                        </div>
                                        <span class="indicator-wrap flex-shrink-0 inline-flex items-center justify-center transition-colors duration-300"
                                              aria-hidden="true">
                                            <?php if ( $faq_icon_style === 'rotate' ) : ?>
                                                <span class="indicator transition-transform duration-300">
                                                    <?php echo wp_kses( faq_get_indicator_svg( 'closed' ), $allowed_svg ); ?>
                                                </span>
                                            <?php else : ?>
                                                <span class="indicator indicator-closed transition-opacity duration-300">
                                                    <?php echo wp_kses( faq_get_indicator_svg( 'closed' ), $allowed_svg ); ?>
                                                </span>
                                                <span class="indicator indicator-open transition-opacity duration-300 hidden">
                                                    <?php echo wp_kses( faq_get_indicator_svg( 'open' ), $allowed_svg ); ?>
                                                </span>
                                            <?php endif; ?>
                                        </span>
                                    </button>

                                    <div
                                        id="accordionItem<?php echo esc_attr( $unique_id ); ?>"
                                        class="accordion-content text-left"
                                        role="region"
                                        aria-labelledby="controlsAccordionItem<?php echo esc_attr( $unique_id ); ?>"
                                        aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>">
                                        <div class="style-disc text-foreground accordeon-text <?php echo esc_attr( $text_faq_size_class ); ?>">
                                            <?php echo $question['text']; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $columns_size === 'full' && $buttons ) : ?>
                        <?php echo ros_render_faq_buttons( $buttons, $btn_align_class ); ?>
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

    <?php if ( $questions ) :
        foreach ( $questions as $question ) {
            $answer_text = html_entity_decode( wp_strip_all_tags( $question['text'] ), ENT_QUOTES, 'UTF-8' );
            $GLOBALS['faq_schema_items'][] = [
                '@type'          => 'Question',
                'name'           => wp_strip_all_tags( $question['title'] ),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $answer_text,
                ],
            ];
        }
    endif; ?>

</section>

<?php } ?>