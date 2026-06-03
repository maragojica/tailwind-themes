<?php

$content_block = get_field('content_block_hero');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Hero Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    // ─────────────────────────────────────────────────────────────────────────
    // LCP FLAG
    // ─────────────────────────────────────────────────────────────────────────
    $is_lcp_image = ! empty( $content_block['is_lcp_image'] );

    // ─────────────────────────────────────────────────────────────────────────
    // BACKGROUND SETTINGS
    // ─────────────────────────────────────────────────────────────────────────
    $bg_type = $content_block['bg_type'];

    $bg_gradient_color_1      = $content_block['bg_gradient_color_1'];
    $bg_gradient_color_2      = $content_block['bg_gradient_color_2'];
    $bg_gradient_split        = $content_block['bg_gradient_split']        ?: '50';
    $bg_gradient_split_mobile = $content_block['bg_gradient_split_mobile'] ?: $bg_gradient_split;
    $bg_gradient_direction    = $content_block['bg_gradient_direction']    ?: 'to right';

    $bg_color               = $content_block['bg_color'];
    $add_decoratives_images = $content_block['add_decoratives_images'];
    $deco_images            = $content_block['deco_images'];

    $bg_image        = $content_block['bg_image'];
    $bg_image_mobile = ! empty( $content_block['bg_image_mobile'] ) ? $content_block['bg_image_mobile'] : $bg_image;
    $bg_image_4k     = ! empty( $content_block['bg_image_4k'] )     ? $content_block['bg_image_4k']     : $bg_image;

    $bg_position  = $content_block['bg_position'] ?: 'center';
    $add_parallax = $content_block['add_parallax'] ? 'lg:bg-fixed' : '';

    $bg_video  = $content_block['bg_video'];
    $bg_poster = $content_block['bg_video_poster'];

    $add_overlay = $content_block['add_overlay'];
    $overlay     = $content_block['overlay'];

    // ─────────────────────────────────────────────────────────────────────────
    // BACKGROUND CLASS / STYLE
    // ─────────────────────────────────────────────────────────────────────────
    if ( $bg_type === 'color' ) {
        $bg_class = '';
        if ( $bg_color && $bg_color !== 'global' ) {
            $bg_class = 'bg-' . $bg_color;
        }
        $bg_style = '';

    } elseif ( $bg_type === 'gradient' ) {
        $bg_class = 'bg-gradient-block';
        $bg_style = '--grad-color-1:' . $bg_gradient_color_1
                  . '; --grad-color-2:' . $bg_gradient_color_2
                  . '; --grad-direction:' . $bg_gradient_direction
                  . '; --grad-split:' . $bg_gradient_split_mobile . '%'
                  . '; --grad-split-lg:' . $bg_gradient_split . '%;';

    } elseif ( $bg_type === 'image' && $bg_image ) {
        $bg_class = 'bg-cover bg-' . $bg_position . ' bg-no-repeat ' . $add_parallax;
        $bg_style = '';

    } elseif ( $bg_type === 'video' && $bg_video ) {
        $bg_class = 'relative overflow-hidden';
        $bg_style = '';

        if ( $is_lcp_image && $bg_poster ) {
            set_transient( 'ros_lcp_bg_poster_' . get_the_ID(), $bg_poster, 12 * HOUR_IN_SECONDS );
        }

    } else {
        $bg_class = '';
        $bg_style = '';
    }

    // ─────────────────────────────────────────────────────────────────────────
    // BACKGROUND IMAGE PRELOAD — only when LCP flag is on
    // ─────────────────────────────────────────────────────────────────────────
    if ( $bg_type === 'image' && $bg_image && $is_lcp_image ) {
        set_transient( 'ros_lcp_bg_' . get_the_ID(), array(
            'mob_sm'  => wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-mobile' ),
            'mob_md'  => wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-tablet' ),
            'desk'    => wp_get_attachment_image_url( $bg_image['ID'],        'hero-desktop' ),
            'desk_xl' => wp_get_attachment_image_url( $bg_image['ID'],        'hero-xlarge' ),
            'bg_4k'   => wp_get_attachment_image_url( $bg_image_4k['ID'],     'hero-4k' ),
        ), 12 * HOUR_IN_SECONDS );
    }

    // ─────────────────────────────────────────────────────────────────────────
    // CONTENT SETTINGS
    // ─────────────────────────────────────────────────────────────────────────
    $add_breadcrumbs = $content_block['add_breadcrumbs'];

    $heading       = $content_block['heading'];
    $heading_type  = $content_block['heading_type'];
    $heading_color = $content_block['heading_color'] ?: 'global';

    $subheading       = $content_block['subheading'];
    $subheading_color = $content_block['subheading_color'] ?: 'global';

    $description = $content_block['description'];
    $text_size   = $content_block['text_size'];
    $text_color  = $content_block['text_color'] ?: 'global';

    $add_media    = $content_block['add_media'];
    $media_type   = $content_block['media_type'];
    $image        = $content_block['image'];
    $image_mobile = ! empty( $content_block['image_mobile'] ) ? $content_block['image_mobile'] : $image;

    $rounded_media = $content_block['rounded_media'];
    $media_radius  = $content_block['media_radius'] ? $content_block['media_radius'] . 'px' : '0px';

    $video_type = $content_block['video_type'];
    $videomp4   = $content_block['video_mp4'];
    $video_webm = $content_block['video_webm'];
    $youtube_id = $content_block['youtube_id'];
    $vimeo_id   = $content_block['vimeo_id'];
    $poster     = $content_block['poster'];

    $buttons         = $content_block['buttons'];
    $section_buttons = $content_block['section_buttons'];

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

    $justify_class = $halignment === 'middle' ? 'justify-center mx-auto'
                   : ( $halignment === 'right' ? 'justify-end' : 'justify-start' );

    $content_alignment_class = $content_alignment === 'right'  ? 'text-right'
                             : ( $content_alignment === 'center' ? 'text-center'
                             : ( $content_alignment === 'left'   ? 'text-left' : 'items-stretch' ) );

    $row_classes = ' flex flex-col lg:flex-row ' . $justify_class . ' ' . $content_alignment_class . ' '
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

    // ─────────────────────────────────────────────────────────────────────────
    // ARIA LABEL — for <section> landmark, uses heading text when available
    // ─────────────────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Hero', 'ros-custom-theme' );

    // ─────────────────────────────────────────────────────────────────────────
    // BACKGROUND IMAGE CSS
    // ─────────────────────────────────────────────────────────────────────────
?>
<?php if ( $bg_type === 'image' && $bg_image ) :
    $selector = '.hero-section.' . $block_class;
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
<style id="hero-bg-<?php echo esc_attr( $block['id'] ); ?>"><?php echo $bg_css; ?></style>
<?php if ( $is_lcp_image ) : ?>
<link rel="preload" as="image"
    href="<?php echo esc_url( wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-mobile' ) ); ?>"
    imagesrcset="
        <?php echo esc_url( wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-mobile' ) ); ?> 480w,
        <?php echo esc_url( wp_get_attachment_image_url( $bg_image_mobile['ID'], 'hero-tablet' ) ); ?> 1024w,
        <?php echo esc_url( wp_get_attachment_image_url( $bg_image['ID'], 'hero-desktop' ) ); ?> 1920w,
        <?php echo esc_url( wp_get_attachment_image_url( $bg_image['ID'], 'hero-xlarge' ) ); ?> 2560w,
        <?php echo esc_url( wp_get_attachment_image_url( $bg_image_4k['ID'], 'hero-4k' ) ); ?> 3840w"
    imagesizes="100vw"
    fetchpriority="high">
<?php endif; ?>
<?php endif; ?>

<section
    class="hero-section max-w-full relative overflow-hidden
        <?php echo ( $bg_type === 'image' && $bg_image ) ? 'hero-has-bg-image' : ''; ?>
        <?php echo ( $add_media && $media_type['value'] === 'image' ) ? 'hero-has-media-image' : ''; ?>
        <?php if ( $bg_color ) echo $bg_class; ?>
        <?php echo esc_attr( $block_class ); ?>
        <?php echo esc_attr( $className ); ?>"
    <?php echo $anchor_attr; ?>
    aria-label="<?php echo $section_aria_label; ?>"
    <?php if ( $bg_type === 'gradient' ) : ?>style="<?php echo esc_attr( $bg_style ); ?>"<?php endif; ?>>

    <?php if ( $add_overlay && $overlay ) : ?>
        <div class="absolute top-0 left-0 w-full h-full z-2"
             aria-hidden="true"
             style="background-color: <?php echo esc_attr( $overlay ); ?>;"></div>
    <?php endif; ?>

    <?php if ( $bg_type === 'video' && $bg_video ) : ?>
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-1"
             role="presentation"
             aria-hidden="true">
            <video class="w-full h-full object-cover" autoplay muted loop playsinline
                <?php if ( $bg_poster ) : ?>poster="<?php echo esc_url( $bg_poster ); ?>"<?php endif; ?>>
                <source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4">
            </video>
        </div>
    <?php endif; ?>

    <?php if ( $bg_type === 'color' && $add_decoratives_images && ! empty( $deco_images ) ) : ?>
        <?php foreach ( $deco_images as $deco ) : ?>
            <?php ros_render_hero_deco( $deco ); ?>
        <?php endforeach; ?>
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
            <div class="row-wrap <?php echo esc_attr( $row_classes ); ?> lg:gap-y-0 gap-y-[3em] overflow-hidden"
                <?php if ( $custom_width_value ) : ?>style="max-width: <?php echo esc_attr( $custom_width_value ); ?>;"<?php endif; ?>>

                <div class="content-wrap w-full justify-center">

                    <?php if ( $subheading ) : ?>
                        <div class="eyebrow mb-[20px]"
                            <?php if ( $subheading_color && $subheading_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $subheading_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $subheading; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $heading ) : ?>
                        <?php
                        $heading_style = ( $heading_color && $heading_color !== 'global' )
                            ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
                            : '';
                        ?>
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

                    <?php if ( $buttons ) : ?>
                        <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col
                            <?php if ( $content_alignment === 'center' ) echo 'justify-center';
                                  elseif ( $content_alignment === 'right' ) echo 'justify-end';
                                  else echo 'justify-start'; ?>">
                            <?php foreach ( $buttons as $button ) :
                                $button_link   = $button['button'];
                                $button_size   = $button['button_size'];
                                $button_style  = $button['button_style'];
                                $button_action = $button['button_action'];
                                $icon_svg      = $button['icon_svg'];
                                $icon_align    = $button['icon_align'];
                                $btn_align_class = ( $icon_align == 'left' ) ? ' flex-row-reverse' : '';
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

                    <?php if ( $add_media ) : ?>
                        <div class="media-content wrap w-full mt-[40px]">
                            <div class="w-full <?php if ( $media_type['value'] == 'image' ) echo 'h-[20em] md:h-[30em]'; ?> lg:min-h-auto lg:h-full relative">

                                <?php if ( $media_type['value'] == 'image' && ! empty( $image ) ) :

                                    $image_id         = $image['ID'];
                                    $image_alt        = ! empty( $image['alt'] ) ? $image['alt'] : wp_strip_all_tags( $heading );
                                    $image_mobile_id  = ! empty( $image_mobile['ID'] ) ? $image_mobile['ID'] : $image_id;

                                    $mob_xs    = wp_get_attachment_image_src( $image_mobile_id, 'general-small' );
                                    $src_mob_xs = $mob_xs ? $mob_xs[0] : wp_get_attachment_url( $image_mobile_id );
                                    $w_mob_xs   = $mob_xs ? $mob_xs[1] : 400;

                                    $mob_sm    = wp_get_attachment_image_src( $image_mobile_id, 'hero-media-sm' );
                                    $mob_sm_2x = wp_get_attachment_image_src( $image_mobile_id, 'hero-media-sm-2x' );
                                    $mob_md    = wp_get_attachment_image_src( $image_mobile_id, 'hero-media-md' );

                                    $src_mob_sm    = $mob_sm    ? $mob_sm[0]    : wp_get_attachment_url( $image_mobile_id );
                                    $src_mob_sm_2x = $mob_sm_2x ? $mob_sm_2x[0] : $src_mob_sm;
                                    $src_mob_md    = $mob_md    ? $mob_md[0]    : wp_get_attachment_url( $image_mobile_id );
                                    $w_mob_sm      = $mob_sm    ? $mob_sm[1]    : 480;
                                    $w_mob_sm_2x   = $mob_sm_2x ? $mob_sm_2x[1] : 620;
                                    $w_mob_md      = $mob_md    ? $mob_md[1]    : 768;

                                    $desk_xl   = wp_get_attachment_image_src( $image_id, 'hero-media-xl' );
                                    $desk_2xl  = wp_get_attachment_image_src( $image_id, 'hero-media-2xl' );
                                    $desk_2xl2 = wp_get_attachment_image_src( $image_id, 'hero-media-2xl-2x' );

                                    $src_desk_xl   = $desk_xl   ? $desk_xl[0]   : wp_get_attachment_url( $image_id );
                                    $src_desk_2xl  = $desk_2xl  ? $desk_2xl[0]  : wp_get_attachment_url( $image_id );
                                    $src_desk_2xl2 = $desk_2xl2 ? $desk_2xl2[0] : $src_desk_2xl;
                                    $w_desk_xl     = $desk_xl   ? $desk_xl[1]   : 1024;
                                    $w_desk_2xl    = $desk_2xl  ? $desk_2xl[1]  : 1440;
                                    $w_desk_2xl2   = $desk_2xl2 ? $desk_2xl2[1] : 2880;

                                    $image_meta   = wp_get_attachment_metadata( $image_id );
                                    $image_width  = $image_meta['width']  ?? '';
                                    $image_height = $image_meta['height'] ?? '';

                                    if ( $is_lcp_image ) {
                                        set_transient( 'ros_lcp_media_img_' . get_the_ID(), array(
                                            'src_mob_xs'    => $src_mob_xs,    'w_mob_xs'    => $w_mob_xs,
                                            'src_mob_sm'    => $src_mob_sm,    'w_mob_sm'    => $w_mob_sm,
                                            'src_mob_sm_2x' => $src_mob_sm_2x, 'w_mob_sm_2x' => $w_mob_sm_2x,
                                            'src_mob_md'    => $src_mob_md,    'w_mob_md'    => $w_mob_md,
                                            'src_desk_xl'   => $src_desk_xl,   'w_desk_xl'   => $w_desk_xl,
                                            'src_desk_2xl'  => $src_desk_2xl,  'w_desk_2xl'  => $w_desk_2xl,
                                            'src_desk_2xl2' => $src_desk_2xl2, 'w_desk_2xl2' => $w_desk_2xl2,
                                        ), 12 * HOUR_IN_SECONDS );
                                    }
                                ?>
                                    <picture>
                                        <source media="(max-width: 479px)"
                                            srcset="<?php echo esc_url( $src_mob_xs ); ?> <?php echo $w_mob_xs; ?>w,
                                                    <?php echo esc_url( $src_mob_sm ); ?> <?php echo $w_mob_sm; ?>w"
                                            sizes="calc(100vw - 2rem)">
                                        <source media="(max-width: 767px)"
                                            srcset="<?php echo esc_url( $src_mob_sm );    ?> <?php echo $w_mob_sm;    ?>w,
                                                    <?php echo esc_url( $src_mob_sm_2x ); ?> <?php echo $w_mob_sm_2x; ?>w,
                                                    <?php echo esc_url( $src_mob_md );    ?> <?php echo $w_mob_md;    ?>w"
                                            sizes="calc(100vw - 4rem)">
                                        <source media="(min-width: 768px)"
                                            srcset="<?php echo esc_url( $src_desk_xl );   ?> <?php echo $w_desk_xl;   ?>w,
                                                    <?php echo esc_url( $src_desk_2xl );  ?> <?php echo $w_desk_2xl;  ?>w,
                                                    <?php echo esc_url( $src_desk_2xl2 ); ?> <?php echo $w_desk_2xl2; ?>w"
                                            sizes="min(100vw, 1440px)">
                                        <img
                                            class="object-cover object-center w-full h-full<?php echo $is_lcp_image ? ' skip-lazy' : ''; ?>"
                                            <?php if ( $rounded_media && $media_radius ) : ?>
                                                style="border-radius: <?php echo esc_attr( $media_radius ); ?>;"
                                            <?php endif; ?>
                                            src="<?php echo esc_url( $src_mob_xs ); ?>"
                                            alt="<?php echo esc_attr( $image_alt ); ?>"
                                            width="<?php echo esc_attr( $image_width ); ?>"
                                            height="<?php echo esc_attr( $image_height ); ?>"
                                            loading="<?php echo $is_lcp_image ? 'eager' : 'lazy'; ?>"
                                            fetchpriority="<?php echo $is_lcp_image ? 'high' : 'auto'; ?>"
                                            decoding="<?php echo $is_lcp_image ? 'sync' : 'async'; ?>">
                                    </picture>

                                <?php elseif ( $media_type['value'] == 'video' ) : ?>

                                    <?php if ( $rounded_media && $media_radius ) : ?>
                                        <style>.plyr { border-radius: <?php echo esc_attr( $media_radius ); ?>; }</style>
                                    <?php endif; ?>

                                    <?php if ( $is_lcp_image && ! empty( $poster ) ) :
                                        $poster_url = is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster );
                                        if ( $poster_url ) {
                                            set_transient( 'ros_lcp_poster_' . get_the_ID(), $poster_url, 12 * HOUR_IN_SECONDS );
                                        }
                                    endif; ?>

                                    <?php if ( $video_type['value'] == 'file' ) : ?>
                                        <video class="player" playsinline controls
                                            <?php if ( ! empty( $poster ) ) : ?>
                                                data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"
                                            <?php endif; ?>>
                                            <?php if ( $videomp4 )   : ?><source src="<?php echo esc_url( $videomp4 );   ?>" type="video/mp4"><?php endif; ?>
                                            <?php if ( $video_webm ) : ?><source src="<?php echo esc_url( $video_webm ); ?>" type="video/webm"><?php endif; ?>
                                        </video>
                                    <?php elseif ( $video_type['value'] == 'youtube' ) : ?>
                                        <div class="player"
                                             data-plyr-provider="youtube"
                                             data-plyr-embed-id="<?php echo esc_attr( $youtube_id ); ?>"
                                             <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"<?php endif; ?>></div>
                                    <?php elseif ( $video_type['value'] == 'vimeo' ) : ?>
                                        <div class="player"
                                             data-plyr-provider="vimeo"
                                             data-plyr-embed-id="<?php echo esc_attr( $vimeo_id ); ?>"
                                             <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"<?php endif; ?>></div>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $section_buttons ) : ?>
                        <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col justify-center">
                            <?php foreach ( $section_buttons as $button ) :
                                $button_link   = $button['button_section'];
                                $button_size   = $button['button_size'];
                                $button_style  = $button['button_style'];
                                $button_action = $button['button_action'];
                                $icon_svg      = $button['icon_svg'];
                                $icon_align    = $button['icon_align'];
                                $btn_align_class = ( $icon_align == 'left' ) ? ' flex-row-reverse' : '';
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