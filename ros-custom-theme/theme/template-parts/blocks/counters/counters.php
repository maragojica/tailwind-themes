<?php

$content_block = get_field('content_block_counters');

if ( $is_preview ) {
    echo '<div style="padding:2rem;background:#f5f5f5;border:2px dashed #ccc;text-align:center;font-family:sans-serif;">
        <strong>Counters Block</strong>
    </div>';
    return;
}

if ( $content_block ) {

    // ── Section BG & Container ───────────────────────────────────────────────
    $bg_color               = $content_block['bg_color'];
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
    $card_content_alignment    = $content_block['card_content_alignment']    ?: 'center';
    $add_card_radius           = $content_block['add_card_radius']           ?: 'false';
    $add_card_border           = $content_block['add_card_border']           ?: 'false';
    $add_hover_trans           = $content_block['add_hover_trans']           ?: 'false';
    $full_width_card_btn       = $content_block['full_width_card_btn']       ?: 'false';

    // ── Card Title & Text Styles ─────────────────────────────────────────────
    $card_title_style_field = $content_block['card_title_style']    ?: 'heading_tag';
    $card_title_type        = $content_block['card_title_type']     ?: 'headfive';
    $card_title_color       = $content_block['card_title_color']    ?: 'global';
    $card_subtitle_color    = $content_block['card_subtitle_color'] ?: 'global';
    $card_text_size         = $content_block['card_text_size']      ?: 'medium';
    $card_subtitle_size     = $content_block['card_subtitle_size']  ?: 'medium';
    $cards_text_color       = $content_block['cards_text_color']    ?: 'global';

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
    $className   = isset( $block['className'] ) ? $block['className'] : '';
    $anchor      = isset( $block['anchor'] )    ? $block['anchor']    : '';
    $anchor_attr = $anchor ? 'id="' . esc_attr( $anchor ) . '"' : '';

    // ── Build Classes ────────────────────────────────────────────────────────
    $bg_class = '';
    if ( $bg_color && $bg_color !== 'global' ) {
        $bg_class = 'bg-' . $bg_color;
    }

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

    $justify_class           = $halignment === 'middle' ? 'justify-center mx-auto' : ( $halignment === 'right' ? 'justify-end' : 'justify-start' );
    $content_alignment_class = $content_alignment === 'right' ? 'text-right' : ( $content_alignment === 'center' ? 'text-center' : 'text-left' );
    $valignment_class        = $valignment === 'middle' ? 'items-center' : ( $valignment === 'bottom' ? 'items-end' : ( $valignment === 'top' ? 'items-start' : 'items-stretch' ) );
    $row_classes             = 'flex flex-col lg:flex-row ' . $justify_class . ' ' . $content_alignment_class . ' ' . $valignment_class;

    $contain_class      = $full_width_content ? 'w-full container-full' : 'container';
    $custom_width_value = '';
    if ( ! $full_width_content && ( $container_width === false || $container_width == 0 ) ) {
        $custom_width_value = $custom_container_width ? $custom_container_width . '%' : '100%';
    }

    $grid_cols_class = '';
    switch ( $columns_layout ) {
        case 'one':   $grid_cols_class = 'grid grid-cols-1'; break;
        case 'two':   $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2'; break;
        case 'three': $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'; break;
        case 'four':  $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'; break;
        case 'five':  $grid_cols_class = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5'; break;
        case 'six':   $grid_cols_class = 'grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6'; break;
        default:      $grid_cols_class = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3';
    }

    $card_inner_class = $card_layout_type === 'horizontal'
        ? 'flex flex-row items-start'
        : 'flex flex-col ' . ( $card_content_alignment === 'center' ? 'items-center' : ( $card_content_alignment === 'right' ? 'items-end' : 'items-start' ) );

    $card_padding_class = $card_padding !== 'none' ? 'p-[var(--' . $card_padding . ')]' : '';

    $card_bg_class = ( $bg_color_card && ! in_array( $bg_color_card, [ 'global', 'none' ] ) )
        ? 'bg-' . $bg_color_card
        : 'no-bg';

    // ── Section heading style ─────────────────────────────────────────────────
    $heading_style = ( $heading_color && $heading_color !== 'global' )
        ? 'style="color: var(--wp--preset--color--' . esc_attr( $heading_color ) . ');"'
        : '';

    // ── Counter alignment class helper ────────────────────────────────────────
    $counter_justify = $card_content_alignment === 'center' ? 'justify-center'
                     : ( $card_content_alignment === 'right' ? 'justify-end' : 'justify-start' );

    // ── ARIA LABEL ────────────────────────────────────────────────────────────
    $section_aria_label = $heading
        ? esc_attr( wp_strip_all_tags( $heading ) )
        : esc_attr__( 'Counters section', 'ros-custom-theme' );
?>

<section
    class="counters-section max-w-full relative overflow-hidden <?php if ( $bg_color && $bg_color !== 'global' ) echo $bg_class; ?> <?php echo esc_attr( $className ); ?>"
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

                            $card_icon      = $card['icon'];
                            $before_counter = $card['before_counter'];
                            $counter_number = $card['counter_number'];
                            $after_counter  = $card['after_counter'];
                            $card_subtitle  = $card['subtitle'];
                            $card_text      = $card['text'];
                            $card_buttons   = $card['buttons_card'];

                            $icon_id   = ! empty( $card_icon['ID'] )        ? $card_icon['ID']        : null;
                            $icon_url  = ! empty( $card_icon['url'] )       ? $card_icon['url']       : null;
                            $icon_alt  = ! empty( $card_icon['alt'] )       ? $card_icon['alt']       : ( ! empty( $counter_number ) ? $counter_number : '' );
                            $icon_mime = ! empty( $card_icon['mime_type'] ) ? $card_icon['mime_type'] : '';
                            $is_svg    = ( $icon_mime === 'image/svg+xml' );

                            // ── Per-card color styles ─────────────────────────
                            $counter_color_style = ( $card_subtitle_color && $card_subtitle_color !== 'global' )
                                ? 'style="color: var(--wp--preset--color--' . esc_attr( $card_subtitle_color ) . ');"'
                                : '';
                            $title_color_style = ( $card_title_color && $card_title_color !== 'global' )
                                ? 'style="color: var(--wp--preset--color--' . esc_attr( $card_title_color ) . ');"'
                                : '';
                            $title_classes = 'card-title mb-[10px]';

                            $card_classes = implode( ' ', array_filter( [
                                'card cards-items card-icon-item',
                                ( $add_card_border === 'true' ) ? 'border-card' : '',
                                ( $add_card_radius === 'true' ) ? 'radius-card' : '',
                                ( $add_hover_trans  === 'true' ) ? 'hover-trans'  : '',
                                'w-full',
                                esc_attr( $card_inner_class ),
                                esc_attr( $card_padding_class ),
                                esc_attr( $card_bg_class ),
                            ] ) );
                        ?>
                            <div class="<?php echo $card_classes; ?>">

                                <?php if ( $card_icon ) : ?>
                                    <div class="icon-wrapper flex items-center justify-center <?php echo esc_attr( $columns_icon_wrapper_size ); ?>"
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

                                <div class="card-content flex-1 min-w-full <?php if ( $card_icon ) echo 'card-top-icon'; ?> <?php echo $card_content_alignment === 'center' ? 'text-center' : ( $card_content_alignment === 'right' ? 'text-right' : 'text-left' ); ?>">

                                    <?php if ( $counter_number ) : ?>
                                        <?php
                                        // ── Shared counter inner markup ───────
                                        $counter_inner = '<div class="flex items-center gap-[4px] box-counters uppercase ' . $counter_justify . '" ' . $counter_color_style . '>'
                                            . ( $before_counter ? '<span>' . esc_html( $before_counter ) . '</span>' : '' )
                                            . '<span class="counter-number" data-count="' . esc_attr( $counter_number ) . '">0</span>'
                                            . ( $after_counter ? '<span>' . esc_html( $after_counter ) . '</span>' : '' )
                                            . '</div>';
                                        ?>

                                        <?php if ( $card_title_style_field === 'heading_tag' ) : ?>
                                            <?php if ( $card_title_type === 'headthree' ) : ?>
                                                <h3 class="<?php echo $title_classes; ?>" <?php echo $title_color_style; ?>><?php echo $counter_inner; ?></h3>
                                            <?php elseif ( $card_title_type === 'headfour' ) : ?>
                                                <h4 class="<?php echo $title_classes; ?>" <?php echo $title_color_style; ?>><?php echo $counter_inner; ?></h4>
                                            <?php elseif ( $card_title_type === 'headfive' ) : ?>
                                                <h5 class="<?php echo $title_classes; ?>" <?php echo $title_color_style; ?>><?php echo $counter_inner; ?></h5>
                                            <?php elseif ( $card_title_type === 'headsix' ) : ?>
                                                <h6 class="<?php echo $title_classes; ?>" <?php echo $title_color_style; ?>><?php echo $counter_inner; ?></h6>
                                            <?php endif; ?>
                                        <?php elseif ( $card_title_style_field === 'custom_style' ) : ?>
                                            <div class="counters-title <?php echo $title_classes; ?>" <?php echo $title_color_style; ?>><?php echo $counter_inner; ?></div>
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

                                    <?php if ( $card_buttons ) : ?>
                                        <div class="wrap-btn flex flex-wrap gap-3 mt-[25px] md:flex-row flex-col <?php echo $card_content_alignment === 'center' ? 'justify-center' : ( $card_content_alignment === 'right' ? 'justify-end' : 'justify-start' ); ?>">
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
                            </div>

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