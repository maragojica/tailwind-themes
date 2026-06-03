<?php

$content_block = get_field('content_block_contact');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Contact Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    $add_media    = ! empty( $content_block['add_media'] );
    $is_lcp_image = ! empty( $content_block['is_lcp_image'] );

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
    $content     = $content_block['content'];

    $form_type                    = $content_block['form_type'];
    $form_shortcode               = $content_block['form_shortcode'];
    $add_form_top_spacing_desktop = $content_block['add_form_top_spacing_desktop'];
    $form_title                   = $content_block['form_title'];
    $form_title_type              = $content_block['form_title_type'];
    $form_title_color             = $content_block['form_title_color'] ?: 'background';
    $form_text                    = $content_block['form_text'];
    $form_text_size               = $content_block['form_text_size'];
    $form_text_color              = $content_block['form_text_color'] ?: 'background';
    $form_bg_color                = $content_block['form_bg_color']   ?: 'foreground';
    $rounded_form                 = $content_block['rounded_form'];
    $form_radius                  = $content_block['form_radius'] ? $content_block['form_radius'] . 'px' : '0px';

    $social_links   = $content_block['social_links'];
    $add_list_icons = $content_block['add_icon_list'];
    $list_icons     = $content_block['icon_list'];
    $buttons        = $content_block['buttons'];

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

    $full_width_content     = $content_block['full_width_content'];
    $container_width        = $content_block['container_width'];
    $custom_container_width = $content_block['custom_container_width'];

    $add_top_divider      = $content_block['add_top_divider'];
    $add_bottom_divider   = $content_block['add_bottom_divider'];
    $divider_top_color    = $content_block['divider_top_color']    ?: 'global';
    $divider_bottom_color = $content_block['divider_bottom_color'] ?: 'global';

    $reverse_desktop = in_array( 'yes', $content_block['reverse_order_desktop'] );
    $reverse_mobile  = in_array( 'yes', $content_block['reverse_order_mobile'] );

    $valignment   = $content_block['vertical_alignment'];
    $columns_size = $content_block['columns_size'];
    $columns_gap  = $content_block['columns_gap'];
    $row_gap      = $content_block['row_gap'];

    $row_classes = ' flex flex-col '
        . ( $columns_size !== 'full' ? 'lg:flex-row ' : '' )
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
    $bg_form_class = 'bg-' . $form_bg_color;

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
    if ( $columns_size !== 'full' ) {
        switch ( $columns_gap ) {
            case 'xsmall': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-xsmall)] lg:pr-0' : ' lg:pr-[var(--column-gap-xsmall)] lg:pl-0'; break;
            case 'small':  $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-small)] lg:pr-0'  : ' lg:pr-[var(--column-gap-small)] lg:pl-0';  break;
            case 'medium': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-medium)] lg:pr-0' : ' lg:pr-[var(--column-gap-medium)] lg:pl-0'; break;
            case 'large':  $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-large)] lg:pr-0'  : ' lg:pr-[var(--column-gap-large)] lg:pl-0';  break;
            case 'xlarge': $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-xlarge)] lg:pr-0' : ' lg:pr-[var(--column-gap-xlarge)] lg:pl-0'; break;
            default:       $columns_gap_class = $reverse_desktop ? ' lg:pl-[var(--column-gap-large)] lg:pr-0'  : ' lg:pr-[var(--column-gap-large)] lg:pl-0';  break;
        }
    }

    $row_gap_class = '';
    switch ( $row_gap ) {
        case 'none':   $row_gap_class = ' lg:gap-y-0';                    break;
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

    $form_text_size_class = '';
    switch ( $form_text_size ) {
        case 'xsmall': $form_text_size_class = ' text-xsmall '; break;
        case 'small':  $form_text_size_class = ' text-small ';  break;
        case 'large':  $form_text_size_class = ' text-large ';  break;
        default:       $form_text_size_class = ' ';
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

    if ( $full_width_content ) {
        switch ( $columns_size ) {
            case 'full':           $desk_sizes = '100vw';  break;
            case 'small':          $desk_sizes = '70vw';   break;
            case 'small-reverse':  $desk_sizes = '30vw';   break;
            case 'wide':           $desk_sizes = '42vw';   break;
            case 'wide-reverse':   $desk_sizes = '58vw';   break;
            case 'narrow':         $desk_sizes = '55vw';   break;
            case 'narrow-reverse': $desk_sizes = '45vw';   break;
            default:               $desk_sizes = '50vw';   break;
        }
    } else {
        switch ( $columns_size ) {
            case 'full':           $desk_sizes = 'min(100vw, 1440px)'; break;
            case 'small':          $desk_sizes = 'min(70vw, 1008px)';  break;
            case 'small-reverse':  $desk_sizes = 'min(30vw, 432px)';   break;
            case 'wide':           $desk_sizes = 'min(42vw, 600px)';   break;
            case 'wide-reverse':   $desk_sizes = 'min(58vw, 835px)';   break;
            case 'narrow':         $desk_sizes = 'min(55vw, 792px)';   break;
            case 'narrow-reverse': $desk_sizes = 'min(45vw, 648px)';   break;
            default:               $desk_sizes = 'min(50vw, 720px)';   break;
        }
    }

    $sizes_attr = '(max-width: 1023px) calc(100vw - 2rem), ' . $desk_sizes;

    // ── Heading style ─────────────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Contact', 'ros-custom-theme' );
?>

<section
    class="contact-section max-w-full relative overflow-hidden <?php if ( $bg_color ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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

                <div class="content-wrap <?php echo esc_attr( $heading_width ); ?> <?php echo $row_gap_class; ?> <?php echo $columns_gap_class; ?>">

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

                    <?php if ( $add_media ) : ?>
                        <div class="contact-image w-full mx-auto h-[20em] md:h-[30em] lg:h-[300px] mt-[40px]"
                            <?php if ( $rounded_media && $media_radius ) : ?>style="border-radius: <?php echo esc_attr( $media_radius ); ?>;"<?php endif; ?>>
                            <div class="w-full h-full <?php if ( $media_type['value'] === 'image' ) echo 'min-h-[20em] md:min-h-[30em]'; ?> lg:min-h-0 relative">

                                <?php if ( $media_type['value'] === 'image' && ! empty( $image ) ) :

                                    $image_id  = $image['ID'];
                                    $image_alt = ! empty( $image['alt'] ) ? $image['alt'] : wp_strip_all_tags( $heading );

                                    $mob_1x  = wp_get_attachment_image_src( $image_id, 'general-small' );
                                    $mob_2x  = wp_get_attachment_image_src( $image_id, 'bf-media-mob-2x' );
                                    $tab_1x  = wp_get_attachment_image_src( $image_id, 'hero-media-md' );
                                    $desk_1x = wp_get_attachment_image_src( $image_id, 'bf-media-desk' );
                                    $desk_lg = wp_get_attachment_image_src( $image_id, 'bf-media-desk-lg' );
                                    $desk_2x = wp_get_attachment_image_src( $image_id, 'general-large' );
                                    $full_xl = wp_get_attachment_image_src( $image_id, 'bf-media-full-xl' );

                                    $src_mob_1x  = $mob_1x  ? $mob_1x[0]  : wp_get_attachment_url( $image_id );
                                    $src_mob_2x  = $mob_2x  ? $mob_2x[0]  : $src_mob_1x;
                                    $src_tab_1x  = $tab_1x  ? $tab_1x[0]  : wp_get_attachment_url( $image_id );
                                    $src_desk_1x = $desk_1x ? $desk_1x[0] : wp_get_attachment_url( $image_id );
                                    $src_desk_lg = $desk_lg ? $desk_lg[0] : $src_desk_1x;
                                    $src_desk_2x = $desk_2x ? $desk_2x[0] : $src_desk_1x;
                                    $src_full_xl = $full_xl ? $full_xl[0] : $src_desk_2x;

                                    $w_mob_1x  = $mob_1x  ? $mob_1x[1]  : 400;
                                    $w_mob_2x  = $mob_2x  ? $mob_2x[1]  : 750;
                                    $w_tab_1x  = $tab_1x  ? $tab_1x[1]  : 768;
                                    $w_desk_1x = $desk_1x ? $desk_1x[1] : 640;
                                    $w_desk_lg = $desk_lg ? $desk_lg[1] : 720;
                                    $w_desk_2x = $desk_2x ? $desk_2x[1] : 1440;
                                    $w_full_xl = $full_xl ? $full_xl[1] : 1800;

                                    $image_meta   = wp_get_attachment_metadata( $image_id );
                                    $image_width  = $image_meta['width']  ?? '';
                                    $image_height = $image_meta['height'] ?? '';

                                    if ( $is_lcp_image ) {
                                        set_transient( 'ros_lcp_bf_img_' . get_the_ID(), array(
                                            'src_mob_1x'  => $src_mob_1x,  'w_mob_1x'  => $w_mob_1x,
                                            'src_mob_2x'  => $src_mob_2x,  'w_mob_2x'  => $w_mob_2x,
                                            'src_tab_1x'  => $src_tab_1x,  'w_tab_1x'  => $w_tab_1x,
                                            'src_desk_1x' => $src_desk_1x, 'w_desk_1x' => $w_desk_1x,
                                            'src_desk_lg' => $src_desk_lg, 'w_desk_lg' => $w_desk_lg,
                                            'src_desk_2x' => $src_desk_2x, 'w_desk_2x' => $w_desk_2x,
                                            'src_full_xl' => $src_full_xl, 'w_full_xl' => $w_full_xl,
                                            'sizes'       => $sizes_attr,
                                        ), 12 * HOUR_IN_SECONDS );
                                    }
                                ?>
                                    <picture>
                                        <source
                                            media="(max-width: 1023px)"
                                            srcset="<?php echo esc_url( $src_mob_1x ); ?> <?php echo $w_mob_1x; ?>w,
                                                    <?php echo esc_url( $src_mob_2x ); ?> <?php echo $w_mob_2x; ?>w,
                                                    <?php echo esc_url( $src_tab_1x ); ?> <?php echo $w_tab_1x; ?>w"
                                            sizes="calc(100vw - 2rem)">
                                        <source
                                            media="(min-width: 1024px)"
                                            srcset="<?php echo esc_url( $src_desk_1x ); ?> <?php echo $w_desk_1x; ?>w,
                                                    <?php echo esc_url( $src_desk_lg ); ?> <?php echo $w_desk_lg; ?>w,
                                                    <?php echo esc_url( $src_desk_2x ); ?> <?php echo $w_desk_2x; ?>w,
                                                    <?php echo esc_url( $src_full_xl ); ?> <?php echo $w_full_xl; ?>w"
                                            sizes="<?php echo esc_attr( $desk_sizes ); ?>">
                                        <img
                                            class="absolute inset-0 object-cover object-center w-full h-full<?php echo $is_lcp_image ? ' skip-lazy' : ''; ?>"
                                            <?php if ( $rounded_media && $media_radius ) : ?>
                                                style="border-radius: <?php echo esc_attr( $media_radius ); ?>;"
                                            <?php endif; ?>
                                            src="<?php echo esc_url( $src_mob_1x ); ?>"
                                            alt="<?php echo esc_attr( $image_alt ); ?>"
                                            width="<?php echo esc_attr( $image_width ); ?>"
                                            height="<?php echo esc_attr( $image_height ); ?>"
                                            loading="<?php echo $is_lcp_image ? 'eager' : 'lazy'; ?>"
                                            fetchpriority="<?php echo $is_lcp_image ? 'high' : 'auto'; ?>"
                                            decoding="<?php echo $is_lcp_image ? 'sync' : 'async'; ?>">
                                    </picture>

                                <?php elseif ( $media_type['value'] === 'video' ) : ?>

                                    <?php if ( $rounded_media && $media_radius ) : ?>
                                        <style>.plyr { border-radius: <?php echo esc_attr( $media_radius ); ?>; }</style>
                                    <?php endif; ?>

                                    <?php if ( $video_type['value'] === 'file' ) : ?>
                                        <video class="player" playsinline controls
                                            <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"<?php endif; ?>>
                                            <?php if ( $videomp4 )   : ?><source src="<?php echo esc_url( $videomp4 );   ?>" type="video/mp4"><?php endif; ?>
                                            <?php if ( $video_webm ) : ?><source src="<?php echo esc_url( $video_webm ); ?>" type="video/webm"><?php endif; ?>
                                        </video>
                                    <?php elseif ( $video_type['value'] === 'youtube' ) : ?>
                                        <div class="player"
                                             data-plyr-provider="youtube"
                                             data-plyr-embed-id="<?php echo esc_attr( $youtube_id ); ?>"
                                             <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"<?php endif; ?>></div>
                                    <?php elseif ( $video_type['value'] === 'vimeo' ) : ?>
                                        <div class="player"
                                             data-plyr-provider="vimeo"
                                             data-plyr-embed-id="<?php echo esc_attr( $vimeo_id ); ?>"
                                             <?php if ( ! empty( $poster ) ) : ?>data-poster="<?php echo esc_url( is_array( $poster ) ? $poster['url'] : wp_get_attachment_url( $poster ) ); ?>"<?php endif; ?>></div>
                                    <?php endif; ?>

                                <?php endif; ?>

                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <div class="text-content style-disc <?php echo $text_size_class; ?> mt-[40px]"
                            <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $description; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $social_links ) ) : ?>
                        <ul class="contact-social__list flex flex-row flex-wrap items-center gap-x-[20px] list-none mt-[40px] p-0"
                            role="list"
                            aria-label="<?php esc_attr_e( 'Social media links', 'ros-custom-theme' ); ?>">
                            <?php foreach ( $social_links as $social ) :
                                $svg        = $social['svg_code_social'];
                                $icon_image = $social['icon_image'];
                                $link       = $social['url'];
                                if ( ! $link ) continue;
                                $link_url    = $link['url'];
                                $link_title  = $link['title'];
                                $link_target = $link['target'] ?: '_self';
                                $is_external = ( $link_target === '_blank' );
                            ?>
                                <li role="listitem">
                                    <a href="<?php echo esc_url( $link_url ); ?>"
                                       class="contact-social__icon transition-transform duration-300 focus-visible:outline focus-visible:outline-offset-2 rounded"
                                       aria-label="<?php echo esc_attr( $is_external
                                           ? sprintf( __( 'Follow us on %s, opens in a new tab', 'ros-custom-theme' ), $link_title )
                                           : sprintf( __( 'Follow us on %s', 'ros-custom-theme' ), $link_title ) ); ?>"
                                       target="<?php echo esc_attr( $link_target ); ?>"
                                       <?php if ( $is_external ) echo 'rel="noopener noreferrer"'; ?>>
                                        <?php if ( $svg ) :
                                            echo $svg;
                                        elseif ( $icon_image ) :
                                            $img_url   = is_array( $icon_image ) ? $icon_image['url'] : wp_get_attachment_url( $icon_image );
                                            $icon_meta = is_array( $icon_image ) ? $icon_image : [];
                                            $icon_w    = $icon_meta['width']  ?? 20;
                                            $icon_h    = $icon_meta['height'] ?? 20;
                                            echo '<img src="' . esc_url( $img_url ) . '"
                                                alt="" aria-hidden="true" focusable="false"
                                                loading="lazy" decoding="async"
                                                width="' . esc_attr( $icon_w ) . '"
                                                height="' . esc_attr( $icon_h ) . '">';
                                        endif; ?>
                                        <span class="sr-only"><?php echo esc_html( $link_title ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ( $add_list_icons && $list_icons ) : ?>
                        <div class="wrap-list-icons mb-[15px] mt-[15px]">
                            <?php foreach ( $list_icons as $column ) :
                                $icon_title = $column['title'];
                                $icon_text  = $column['text'];
                                $icon       = $column['icon'];
                            ?>
                                <div class="flex flex-row gap-x-[30px] lg:gap-x-[50px] items-start pt-[30px]">

                                    <?php if ( $icon ) :
                                        $icon_url = esc_url( $icon['url'] );
                                        $icon_alt = esc_attr( $icon['alt'] ?: $icon_title );
                                        $icon_id  = $icon['ID'] ?? 0;
                                        $is_svg   = isset( $icon['subtype'] ) && $icon['subtype'] === 'svg+xml';
                                    ?>
                                        <div class="icon-wrapper flex items-center justify-center w-[55px] lg:w-[100px] shrink-0"
                                             aria-hidden="true">
                                            <?php if ( $is_svg && $icon_id ) :
                                                $svg_path = get_attached_file( $icon_id );
                                                if ( file_exists( $svg_path ) ) :
                                                    $svg_content = file_get_contents( $svg_path );
                                                    $svg_content = preg_replace(
                                                        '/(<svg)([^>]*)(>)/i',
                                                        '$1$2 role="img" aria-label="' . $icon_alt . '" class="w-[80px] lg:w-[100px] h-auto object-contain"$3',
                                                        $svg_content, 1
                                                    );
                                                    $svg_content = preg_replace(
                                                        '/(<svg[^>]*>)/i',
                                                        '$1<title>' . esc_html( $icon['alt'] ?: $icon_title ) . '</title>',
                                                        $svg_content, 1
                                                    );
                                                    echo $svg_content;
                                                endif;
                                            else : ?>
                                                <img
                                                    src="<?php echo $icon_url; ?>"
                                                    alt="<?php echo $icon_alt; ?>"
                                                    width="100"
                                                    class="w-[55px] lg:w-[100px] h-auto object-contain"
                                                    loading="lazy"
                                                    decoding="async">
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="wrap-icons">
                                        <?php if ( $icon_title ) : ?>
                                            <h4 class="mb-0" <?php echo $heading_style; ?>><?php echo $icon_title; ?></h4>
                                        <?php endif; ?>
                                        <?php if ( $icon_text ) : ?>
                                            <div class="text-content style-disc <?php echo $text_size_class; ?> mt-[10px]"
                                                <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                                    style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                                                <?php endif; ?>>
                                                <?php echo $icon_text; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $content ) : ?>
                        <div class="text-content style-disc <?php echo $text_size_class; ?> <?php if ( $add_form_top_spacing_desktop && ( $heading || $subheading || $description || $add_media || ! empty( $social_links ) ) ) echo 'mt-[40px]'; ?>"
                            <?php if ( $text_color && $text_color !== 'global' ) : ?>
                                style="color: var(--wp--preset--color--<?php echo esc_attr( $text_color ); ?>);"
                            <?php endif; ?>>
                            <?php echo $content; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $buttons ) : ?>
                        <div class="wrap-btn flex flex-wrap gap-3 mt-[40px] md:flex-row flex-col">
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
                                       role="button"
                                       tabindex="0"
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

                <div class="contact-wrap <?php echo esc_attr( $content_width ); ?> self-stretch justify-center <?php if ( $add_form_top_spacing_desktop && $columns_size === 'full' && $form_shortcode ) echo 'full-width-form'; ?>">
                    <?php if ( $form_shortcode ) : ?>
                        <div class="contact-form <?php if ( $form_bg_color ) echo $bg_form_class; ?> w-full h-full flex justify-center flex-col px-[2em] py-[2em] lg:py-[60px] lg:px-[66px]"
                             <?php if ( $rounded_form && $form_radius ) : ?>style="border-radius: <?php echo esc_attr( $form_radius ); ?>;"<?php endif; ?>>

                            <?php if ( $form_title ) : ?>
                                <?php if ( $form_title_type === 'headthree' ) : ?>
                                    <h3 class="mb-[20px]"
                                        <?php if ( $form_title_color ) : ?>style="color: var(--wp--preset--color--<?php echo esc_attr( $form_title_color ); ?>);"<?php endif; ?>>
                                        <?php echo $form_title; ?>
                                    </h3>
                                <?php elseif ( $form_title_type === 'headtwo' ) : ?>
                                    <h2 class="mb-[20px]"
                                        <?php if ( $form_title_color ) : ?>style="color: var(--wp--preset--color--<?php echo esc_attr( $form_title_color ); ?>);"<?php endif; ?>>
                                        <?php echo $form_title; ?>
                                    </h2>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ( $form_text ) : ?>
                                <div class="<?php echo $form_text_size_class; ?> style-disc"
                                    <?php if ( $form_text_color ) : ?>
                                        style="color: var(--wp--preset--color--<?php echo esc_attr( $form_text_color ); ?>);"
                                    <?php endif; ?>>
                                    <?php echo $form_text; ?>
                                </div>
                            <?php endif; ?>

                            <div class="md:mt-[20px]"><?php echo do_shortcode( $form_shortcode ); ?></div>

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