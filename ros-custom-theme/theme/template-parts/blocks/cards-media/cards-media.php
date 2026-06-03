<?php

$content_block = get_field('content_block_cards_media');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Cards Media Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    // ── Section BG & Container ───────────────────────────────────────────────
    $bg_type         = $content_block['bg_type'];
    $bg_color        = $content_block['bg_color'];
    $bg_image        = $content_block['bg_image'];
    $bg_image_mobile = ! empty( $content_block['bg_image_mobile'] ) ? $content_block['bg_image_mobile'] : $bg_image;
    $bg_image_4k     = ! empty( $content_block['bg_image_4k'] )     ? $content_block['bg_image_4k']     : $bg_image;

    $bg_position  = $content_block['bg_position'] ?: 'center';
    $bg_size      = $content_block['bg_size']     ?: 'bg-cover';
    $bg_repeat    = $content_block['bg_repeat']   ?: 'bg-no-repeat';
    $add_parallax = $content_block['add_parallax'] ? 'lg:bg-fixed' : '';

    $add_overlay = $content_block['add_overlay'];
    $overlay     = $content_block['overlay'];

    $full_width_content     = $content_block['full_width_content'];
    $container_width        = $content_block['container_width'];
    $custom_container_width = $content_block['custom_container_width'];

    // ── Breadcrumbs ──────────────────────────────────────────────────────────
    $add_breadcrumbs = $content_block['add_breadcrumbs'];

    // ── Section Header ───────────────────────────────────────────────────────
    $subheading       = $content_block['subheading'];
    $subheading_color = $content_block['subheading_color'] ?: 'global';
    $heading          = $content_block['heading'];
    $heading_type     = $content_block['heading_type'];
    $heading_color    = $content_block['heading_color'] ?: 'global';
    $description      = $content_block['description'];
    $text_size        = $content_block['text_size'];
    $text_color       = $content_block['text_color'] ?: 'global';
    $buttons          = $content_block['buttons'];

    // ── Cards Grid Settings ──────────────────────────────────────────────────
    $columns_layout            = $content_block['columns_layout']            ?: 'three';
    $card_layout_type          = $content_block['card_layout_type']          ?: 'vertical';
    $card_padding              = $content_block['card_padding']              ?: 'none';
    $columns_h_gap             = $content_block['columns_h_gap']             ?: 'gap-h-small';
    $columns_v_gap             = $content_block['columns_v_gap']             ?: 'gap-v-small';
    $columns_icon_size         = $content_block['columns_icon_size']         ?: 'icon-size-large';
    $columns_icon_wrapper_size = $content_block['columns_icon_wrapper_size'] ?: 'icon-wrapper-size-large';
    $bg_color_card             = $content_block['bg_color_card'];
    $card_content_alignment    = $content_block['card_content_alignment']    ?: 'left';
    $add_card_radius           = $content_block['add_card_radius']           ?: 'false';
    $add_hover_trans           = $content_block['add_hover_trans']           ?: 'false';
    $full_width_card_btn       = $content_block['full_width_card_btn']       ?: 'false';

    // ── Media Settings ───────────────────────────────────────────────────────
    $card_media_width = $content_block['card_media_width'] ?: '40';
    $card_media_size  = $content_block['card_media_size']  ?: 'card-media-small';

    // ── Card Title & Text Styles ─────────────────────────────────────────────
    $card_title_type     = $content_block['card_title_type']     ?: 'headfive';
    $card_title_color    = $content_block['card_title_color']    ?: 'global';
    $card_subtitle_color = $content_block['card_subtitle_color'] ?: 'global';
    $card_text_size      = $content_block['card_text_size']      ?: 'medium';
    $card_subtitle_size  = $content_block['card_subtitle_size']  ?: 'medium';
    $cards_text_color    = $content_block['cards_text_color']    ?: 'global';

    // ── Cards Repeater ───────────────────────────────────────────────────────
    $cards_list = $content_block['cards_list'];

    // ── Dividers ─────────────────────────────────────────────────────────────
    $add_top_divider      = $content_block['add_top_divider'];
    $add_bottom_divider   = $content_block['add_bottom_divider'];
    $divider_top_color    = $content_block['divider_top_color']    ?: 'global';
    $divider_bottom_color = $content_block['divider_bottom_color'] ?: 'global';

    // ── Alignment ────────────────────────────────────────────────────────────
    $content_alignment = $content_block['content_alignment']    ?: 'left';
    $valignment        = $content_block['vertical_alignment']   ?: 'items-stretch';
    $halignment        = $content_block['horizontal_alignment'] ?: 'middle';

    // ── Spacing ──────────────────────────────────────────────────────────────
    $spacing                = $content_block['spacing'];
    $spacing_top_desktop    = $content_block['spacing_top_desktop'];
    $spacing_bottom_desktop = $content_block['spacing_bottom_desktop'];
    $spacing_top_mobile     = $content_block['spacing_top_mobile'];
    $spacing_bottom_mobile  = $content_block['spacing_bottom_mobile'];

    // ── Block Meta ───────────────────────────────────────────────────────────
    $block_id    = 'cards-media-' . $block['id'];
    $className   = isset( $block['className'] ) ? $block['className'] : '';
    $anchor      = isset( $block['anchor'] )    ? $block['anchor']    : '';
    $anchor_attr = $anchor ? 'id="' . esc_attr( $anchor ) . '"' : '';

    // ── Section BG ───────────────────────────────────────────────────────────
    if ( $bg_type === 'color' ) {
        $bg_class = '';
        $bg_style = '';
        if ( $bg_color && $bg_color !== 'global' ) {
            $bg_style = 'background-color: var(--wp--preset--color--' . esc_attr( $bg_color ) . ');';
        }
    } elseif ( $bg_type === 'image' && $bg_image ) {
        $bg_class = $bg_size . ' bg-' . $bg_position . ' ' . $bg_repeat . ' ' . $add_parallax;
        $bg_style = '';
    } else {
        $bg_class = '';
        $bg_style = '';
    }

    // ── Spacing Classes ───────────────────────────────────────────────────────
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

    // ── Text Size Classes ─────────────────────────────────────────────────────
    $text_size_class = '';
    switch ( $text_size ) {
        case 'small': $text_size_class = ' text-small '; break;
        case 'large': $text_size_class = ' text-large '; break;
        default:      $text_size_class = ' ';
    }

    $card_subtitle_size_class = '';
    switch ( $card_subtitle_size ) {
        case 'small': $card_subtitle_size_class = ' text-small '; break;
        case 'large': $card_subtitle_size_class = ' text-large '; break;
        default:      $card_subtitle_size_class = ' ';
    }

    $card_text_size_class = '';
    switch ( $card_text_size ) {
        case 'small': $card_text_size_class = ' text-small '; break;
        case 'large': $card_text_size_class = ' text-large '; break;
        default:      $card_text_size_class = ' ';
    }

    // ── Layout Classes ────────────────────────────────────────────────────────
    $justify_class           = $halignment === 'middle' ? 'justify-center mx-auto' : ( $halignment === 'right' ? 'justify-end' : 'justify-start' );
    $content_alignment_class = $content_alignment === 'right' ? 'text-right' : ( $content_alignment === 'center' ? 'text-center' : 'text-left' );

    $contain_class      = $full_width_content ? 'w-full container-full' : 'container';
    $custom_width_value = '';
    if ( ! $full_width_content && ( $container_width === false || $container_width == 0 ) ) {
        $custom_width_value = $custom_container_width ? $custom_container_width . '%' : '100%';
    }

    // ── Columns Grid Class ────────────────────────────────────────────────────
    if ( $card_layout_type === 'horizontal' ) {
        $grid_cols_class = 'grid grid-cols-1';
    } else {
        switch ( $columns_layout ) {
            case 'one':   $grid_cols_class = 'grid grid-cols-1'; break;
            case 'two':   $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2'; break;
            case 'three': $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'; break;
            case 'four':  $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'; break;
            case 'five':  $grid_cols_class = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5'; break;
            case 'six':   $grid_cols_class = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6'; break;
            default:      $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3';
        }
    }

    $card_padding_class = $card_padding !== 'none' ? 'card-padding-' . $card_padding : '';

    $card_bg_class = ( $bg_color_card && ! in_array( $bg_color_card, [ 'global', 'none' ] ) )
        ? 'bg-' . $bg_color_card
        : '';

    $media_width_map = [
        '30' => [ 'media' => 'lg:w-[30%]', 'content' => 'lg:w-[70%]' ],
        '40' => [ 'media' => 'lg:w-[40%]', 'content' => 'lg:w-[60%]' ],
        '50' => [ 'media' => 'lg:w-1/2',   'content' => 'lg:w-1/2'   ],
        '60' => [ 'media' => 'lg:w-[60%]', 'content' => 'lg:w-[40%]' ],
    ];
    $media_w   = $media_width_map[ $card_media_width ]['media']   ?? 'lg:w-[40%]';
    $content_w = $media_width_map[ $card_media_width ]['content'] ?? 'lg:w-[60%]';

    // ── Section heading style ─────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── ARIA LABEL ───────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Cards section', 'ros-custom-theme' );

?>

<?php if ( $bg_type === 'image' && $bg_image ) :
    $selector = '.cards-media-section[data-block-id="' . $block_id . '"]';
    $bg_css   = '
    ' . $selector . ' {
        background-image: url(' . esc_url( wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-mobile' ) ) . ');
    }
    @media (min-width: 480px) {
        ' . $selector . ' {
            background-image: url(' . esc_url( wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-tablet' ) ) . ');
        }
    }
    @media (min-width: 768px) {
        ' . $selector . ' {
            background-image: url(' . esc_url( wp_get_attachment_image_url( $bg_image['ID'], 'hero-desktop' ) ) . ');
        }
    }
    @media (min-width: 1920px) {
        ' . $selector . ' {
            background-image: url(' . esc_url( wp_get_attachment_image_url( $bg_image['ID'], 'hero-xlarge' ) ) . ');
        }
    }
    @media (min-width: 2560px) {
        ' . $selector . ' {
            background-image: url(' . esc_url( wp_get_attachment_image_url( $bg_image_4k['ID'], 'hero-4k' ) ) . ');
        }
    }';
?>
<style id="cards-media-bg-<?php echo esc_attr( $block['id'] ); ?>"><?php echo $bg_css; ?></style>
<?php endif; ?>

<section
    data-block-id="<?php echo esc_attr( $block_id ); ?>"
    class="cards-media-section max-w-full relative overflow-hidden <?php echo esc_attr( $bg_class ); ?> <?php echo esc_attr( $className ); ?>"
    <?php echo $anchor_attr; ?>
    aria-label="<?php echo $section_aria_label; ?>"
    <?php if ( $bg_style ) : ?>style="<?php echo $bg_style; ?>"<?php endif; ?>>

    <?php if ( $add_overlay && $overlay ) : ?>
        <div class="absolute top-0 left-0 w-full h-full z-2"
             aria-hidden="true"
             style="background-color: <?php echo esc_attr( $overlay ); ?>;"></div>
    <?php endif; ?>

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
            <div class="row-wrap <?php echo esc_attr( $justify_class ); ?>"
                <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>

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
                            <div class="text-content style-disc<?php echo $text_size_class; ?> mt-[18px]"
                                <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                                <?php endif; ?>>
                                <?php echo $description; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

                <?php if ( $cards_list ) : ?>
                    <div class="cards-grid <?php echo esc_attr( $grid_cols_class ); ?> <?php echo esc_attr( $columns_h_gap ); ?> <?php echo esc_attr( $columns_v_gap ); ?>">
                        <?php foreach ( $cards_list as $card ) :

                            $card_image     = $card['card_image'];
                            $video_type_raw = $card['video_type'];
                            $video_type     = is_array( $video_type_raw ) ? $video_type_raw['value'] : (string) $video_type_raw;
                            $videomp4       = $card['video_mp4'];
                            $video_webm     = $card['video_webm'];
                            $youtube_id     = $card['youtube_id'];
                            $vimeo_id       = $card['vimeo_id'];
                            $poster         = $card['poster'];
                            $media_type_raw = $card['media_type'];
                            $media_type_val = is_array( $media_type_raw ) ? $media_type_raw['value'] : (string) $media_type_raw;
                            $media_type_val = ! empty( $media_type_val ) ? $media_type_val : 'image';

                            $flip_card = ( $card_layout_type === 'horizontal' && ! empty( $card['flip_media'] ) ) ? 'flex-row-reverse' : '';

                            $card_icon = $card['icon'];
                            $icon_id   = ! empty( $card_icon['ID'] )        ? $card_icon['ID']        : null;
                            $icon_url  = ! empty( $card_icon['url'] )       ? $card_icon['url']       : null;
                            $icon_alt  = ! empty( $card_icon['alt'] )       ? $card_icon['alt']       : ( ! empty( $card['title'] ) ? $card['title'] : '' );
                            $icon_mime = ! empty( $card_icon['mime_type'] ) ? $card_icon['mime_type'] : '';
                            $is_svg    = ( $icon_mime === 'image/svg+xml' );

                            $card_title    = $card['title'];
                            $card_subtitle = $card['subtitle'];
                            $card_text     = $card['text'];
                            $add_card_link = $card['add_card_link'];
                            $link_type     = $card['link_type'];
                            $card_link     = $card['card_link'];
                            $card_buttons  = $card['buttons_card'];

                            $is_card_link = ( $add_card_link && $link_type === 'link' && ! empty( $card_link['url'] ) );
                            $cl_url       = $is_card_link ? $card_link['url'] : '';
                            $cl_target    = $is_card_link ? ( ! empty( $card_link['target'] ) ? $card_link['target'] : '_self' ) : '_self';
                            $cl_label     = $is_card_link ? ( ! empty( $card_link['title'] )  ? $card_link['title']  : $card_title ) : '';

                            $card_align_class = $card_content_alignment === 'center' ? 'items-center text-center'
                                              : ( $card_content_alignment === 'right' ? 'items-end text-right' : 'items-start text-left' );
                            $card_btn_justify = $card_content_alignment === 'center' ? 'justify-center'
                                              : ( $card_content_alignment === 'right' ? 'justify-end' : 'justify-start' );

                            $has_media = ( $media_type_val === 'image' && ! empty( $card_image ) ) ||
                                         ( $media_type_val === 'video' && ( ! empty( $videomp4 ) || ! empty( $video_webm ) || ! empty( $youtube_id ) || ! empty( $vimeo_id ) ) );

                            $card_outer_class = implode( ' ', array_filter( [
                                'card cards-items card-media-item w-full overflow-hidden',
                                ( $add_card_radius === 'true' ) ? 'radius-card' : '',
                                ( $add_hover_trans  === 'true' ) ? 'hover-trans'  : '',
                                $is_card_link                   ? 'card-linked'  : '',
                                $card_bg_class,
                                $card_layout_type === 'horizontal'
                                    ? 'flex flex-col lg:flex-row ' . $flip_card
                                    : 'flex flex-col',
                            ] ) );

                            // ── Card title style ──────────────────────────────
                            $card_title_style = ( $card_title_color && $card_title_color !== 'global' )
                                ? ' style="color: var(--wp--preset--color--' . esc_attr( $card_title_color ) . ');"'
                                : '';
                        ?>

                            <?php if ( $is_card_link ) : ?>
                                <a href="<?php echo esc_url( $cl_url ); ?>"
                                   target="<?php echo esc_attr( $cl_target ); ?>"
                                   aria-label="<?php echo esc_attr( $cl_label ); ?>"
                                   class="<?php echo $card_outer_class; ?>">
                            <?php else : ?>
                                <div class="<?php echo $card_outer_class; ?>">
                            <?php endif; ?>

                                <?php if ( $has_media ) : ?>
                                    <div class="card-media-wrap <?php echo $card_layout_type === 'horizontal' ? 'self-stretch w-full ' . $media_w : 'w-full'; ?>">
                                        <div class="w-full relative <?php echo $card_layout_type === 'horizontal' ? 'h-full' : 'h-[20em] md:h-[30em] ' . $card_media_size; ?>">

                                            <?php if ( $media_type_val === 'image' && ! empty( $card_image ) ) :
                                                $img_id    = $card_image['ID'];
                                                $img_alt   = ! empty( $card_image['alt'] ) ? $card_image['alt'] : $card_title;
                                                $src_small = wp_get_attachment_image_url( $img_id, 'general-small' );
                                                $src_med   = wp_get_attachment_image_url( $img_id, 'general-medium' );
                                                $src_large = wp_get_attachment_image_url( $img_id, 'general-large' );
                                                $img_meta  = wp_get_attachment_metadata( $img_id );
                                                $img_w     = $img_meta['width']  ?? '';
                                                $img_h     = $img_meta['height'] ?? '';
                                            ?>
                                                <img
                                                    class="<?php echo $card_layout_type === 'horizontal' ? 'absolute inset-0' : ''; ?> object-cover object-center w-full h-full"
                                                    src="<?php echo esc_url( $src_med ); ?>"
                                                    alt="<?php echo esc_attr( $img_alt ); ?>"
                                                    width="<?php echo esc_attr( $img_w ); ?>"
                                                    height="<?php echo esc_attr( $img_h ); ?>"
                                                    srcset="<?php echo esc_url( $src_small ); ?>  400w,
                                                            <?php echo esc_url( $src_med );   ?>  800w,
                                                            <?php echo esc_url( $src_large ); ?> 1200w"
                                                    sizes="<?php echo $card_layout_type === 'horizontal'
                                                        ? '(max-width: 640px) 100vw, (max-width: 1024px) 100vw, ' . $card_media_width . 'vw'
                                                        : '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'; ?>"
                                                    loading="lazy"
                                                    decoding="async">

                                            <?php elseif ( $media_type_val === 'video' ) : ?>

                                                <?php if ( $video_type === 'file' ) : ?>
                                                    <video class="player" playsinline controls
                                                        <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>>
                                                        <?php if ( $videomp4 )   : ?><source src="<?php echo esc_url( $videomp4 );   ?>" type="video/mp4"><?php endif; ?>
                                                        <?php if ( $video_webm ) : ?><source src="<?php echo esc_url( $video_webm ); ?>" type="video/webm"><?php endif; ?>
                                                    </video>
                                                <?php elseif ( $video_type === 'youtube' ) : ?>
                                                    <div class="player"
                                                         data-plyr-provider="youtube"
                                                         data-plyr-embed-id="<?php echo esc_attr( $youtube_id ); ?>"
                                                         <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>></div>
                                                <?php elseif ( $video_type === 'vimeo' ) : ?>
                                                    <div class="player"
                                                         data-plyr-provider="vimeo"
                                                         data-plyr-embed-id="<?php echo esc_attr( $vimeo_id ); ?>"
                                                         <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : $poster ); ?>"<?php endif; ?>></div>
                                                <?php endif; ?>

                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="card-content flex flex-col flex-1 justify-between <?php echo esc_attr( $card_align_class ); ?> <?php echo esc_attr( $card_padding_class ); ?> <?php echo $card_layout_type === 'horizontal' ? 'w-full ' . $content_w : 'w-full'; ?>">
                                    <div class="card-content-inner flex flex-col <?php echo esc_attr( $card_align_class ); ?>">

                                        <?php if ( $card_icon ) : ?>
                                            <div class="icon-wrapper flex items-center justify-<?php echo $card_content_alignment === 'right' ? 'end' : ( $card_content_alignment === 'center' ? 'center' : 'start' ); ?> mb-[16px] <?php echo esc_attr( $columns_icon_wrapper_size ); ?>"
                                                 aria-hidden="true">
                                                <?php if ( $is_svg && $icon_id ) :
                                                    $svg_path = get_attached_file( $icon_id );
                                                    if ( file_exists( $svg_path ) ) :
                                                        $svg_content = file_get_contents( $svg_path );
                                                        $svg_content = preg_replace(
                                                            '/(<svg)([^>]*)(>)/i',
                                                            '$1$2 role="img" aria-label="' . esc_attr( $icon_alt ) . '" class="' . esc_attr( $columns_icon_size ) . '"$3',
                                                            $svg_content, 1
                                                        );
                                                        $svg_content = preg_replace(
                                                            '/(<svg[^>]*>)/i',
                                                            '$1<title>' . esc_html( $icon_alt ) . '</title>',
                                                            $svg_content, 1
                                                        );
                                                        echo $svg_content;
                                                    endif;
                                                else : ?>
                                                    <img src="<?php echo esc_url( $icon_url ); ?>"
                                                         alt="<?php echo esc_attr( $icon_alt ); ?>"
                                                         class="<?php echo esc_attr( $columns_icon_size ); ?> object-contain"
                                                         loading="lazy"
                                                         decoding="async">
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ( $card_title ) : ?>
                                            <?php if ( $card_title_type === 'headthree' ) : ?><h3 class="card-title mb-[10px]"<?php echo $card_title_style; ?>><?php echo esc_html( $card_title ); ?></h3>
                                            <?php elseif ( $card_title_type === 'headfour' ) : ?><h4 class="card-title mb-[10px]"<?php echo $card_title_style; ?>><?php echo esc_html( $card_title ); ?></h4>
                                            <?php elseif ( $card_title_type === 'headfive' ) : ?><h5 class="card-title mb-[10px]"<?php echo $card_title_style; ?>><?php echo esc_html( $card_title ); ?></h5>
                                            <?php elseif ( $card_title_type === 'headsix' ) : ?><h6 class="card-title mb-[10px]"<?php echo $card_title_style; ?>><?php echo esc_html( $card_title ); ?></h6>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if ( $card_subtitle ) : ?>
                                            <div class="card-subtitle text-content mb-[10px] <?php echo $card_subtitle_size_class; ?>"
                                                <?php if ( $card_subtitle_color && $card_subtitle_color !== 'global' ) : ?>
                                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $card_subtitle_color ); ?>);"
                                                <?php endif; ?>>
                                                <?php echo $card_subtitle; ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ( $card_text ) : ?>
                                            <div class="card-text text-content <?php echo $card_text_size_class; ?>"
                                                <?php if ( $cards_text_color && $cards_text_color !== 'global' ) : ?>
                                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $cards_text_color ); ?>);"
                                                <?php endif; ?>>
                                                <?php echo $card_text; ?>
                                            </div>
                                        <?php endif; ?>

                                    </div>

                                    <?php if ( $add_card_link && $link_type === 'btn' && $card_buttons ) : ?>
                                        <div class="wrap-btn flex flex-wrap gap-3 mt-[25px] md:flex-row flex-col <?php if ( $full_width_card_btn === 'true' ) echo 'w-full '; ?><?php echo esc_attr( $card_btn_justify ); ?>">
                                            <?php foreach ( $card_buttons as $card_btn ) :
                                                $cb_link   = $card_btn['button'];
                                                $cb_style  = $card_btn['button_style'];
                                                $cb_size   = $card_btn['button_size'];
                                                $cb_action = $card_btn['button_action'];
                                                $cb_svg    = $card_btn['icon_svg'];
                                                $cb_align  = $card_btn['icon_align'];
                                                $cb_align_class = ( $cb_align === 'left' ) ? ' flex-row-reverse' : '';
                                                if ( ! $cb_link ) continue;
                                                $cb_url    = $cb_link['url'];
                                                $cb_title  = $cb_link['title'];
                                                $cb_target = $cb_link['target'] ?: '_self';
                                            ?>
                                                <div class="position-relative flex <?php if ( $full_width_card_btn === 'true' ) echo 'w-full'; ?>">
                                                    <a href="<?php echo esc_url( $cb_url ); ?>"
                                                       role="button" tabindex="0"
                                                       target="<?php echo esc_attr( $cb_target ); ?>"
                                                       aria-label="<?php echo esc_attr( $cb_title ); ?>"
                                                       title="<?php echo esc_attr( $cb_title ); ?>"
                                                       class="btn <?php if ( $full_width_card_btn === 'true' ) echo 'w-full '; ?><?php echo esc_attr( $cb_size ); ?> <?php echo esc_attr( $cb_style ); ?> d-inline-flex align-items-center<?php echo esc_attr( $cb_align_class ); ?>">
                                                        <?php echo esc_html( $cb_title ); ?>
                                                        <?php echo ros_hero_render_button_icon( $cb_action, $cb_svg, $cb_align ); ?>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                </div>

                            <?php if ( $is_card_link ) : ?>
                                </a>
                            <?php else : ?>
                                </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $buttons ) : ?>
                    <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col <?php echo $content_alignment === 'center' ? 'justify-center' : ( $content_alignment === 'right' ? 'justify-end' : 'justify-start' ); ?>">
                        <?php foreach ( $buttons as $button ) :
                            $button_link   = $button['button'];
                            $button_style  = $button['button_style'];
                            $button_size   = $button['button_size'];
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
                                   class="btn <?php echo esc_attr( $button_size ); ?> <?php echo esc_attr( $button_style ); ?> d-inline-flex align-items-center<?php echo esc_attr( $btn_align_class ); ?>">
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