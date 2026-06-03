<?php
/**
 * Dynamic Paddings System 
 * This file handles the generation of CSS variables from ACF padding options.
 */

/**
 * Generate Dynamic Spacing CSS Variables from ACF
 */
function theme_dynamic_spacing_variables() {
    // Get ACF spacing values with fallbacks
    $container_width = get_field('container_width', 'option') ?: '1440px';
    $container_padding_left_desktop = get_field('container_padding_left_desktop', 'option') ?: '1.5rem';
    $container_padding_right_desktop = get_field('container_padding_right_desktop', 'option') ?: '1.5rem';
    $container_padding_left_mobile = get_field('container_padding_left_mobile', 'option') ?: '4rem';
    $container_padding_right_mobile = get_field('container_padding_right_mobile', 'option') ?: '4rem';

    $padding_top_body_desktop = get_field('padding_top_body_desktop', 'option') ?: '106px';
    $padding_top_body_mobile = get_field('padding_top_body_mobile', 'option') ?: '70px';

    $spacing_xsmall = get_field('spacing_xsmall', 'option') ?: '20px';
    $spacing_small = get_field('spacing_small', 'option') ?: '40px';
    $spacing_medium = get_field('spacing_medium', 'option') ?: '60px';
    $spacing_large = get_field('spacing_large', 'option') ?: '80px';
    $spacing_xlarge = get_field('spacing_xlarge', 'option') ?: '100px';

    $padding_general_mobile = get_field('padding_general_mobile', 'option') ?: '3em';

    $row_gap_xsmall = get_field('row_gap_xsmall', 'option') ?: '30px';
    $row_gap_small = get_field('row_gap_small', 'option') ?: '40px';
    $row_gap_medium = get_field('row_gap_medium', 'option') ?: '60px';
    $row_gap_large = get_field('row_gap_large', 'option') ?: '80px';
    $row_gap_xlarge = get_field('row_gap_xlarge', 'option') ?: '120px';

    $column_gap_xsmall = get_field('column_gap_xsmall', 'option') ?: '20px';
    $column_gap_small = get_field('column_gap_small', 'option') ?: '40px';
    $column_gap_medium = get_field('column_gap_medium', 'option') ?: '60px';
    $column_gap_large = get_field('column_gap_large', 'option') ?: '80px';
    $column_gap_xlarge = get_field('column_gap_xlarge', 'option') ?: '140px';

    $card_gap_h_xsmall = get_field('card_gap_h_xsmall', 'option') ?: '18px';
    $card_gap_h_small = get_field('card_gap_h_small', 'option') ?: '32px';
    $card_gap_h_medium = get_field('card_gap_h_medium', 'option') ?: '50px';
    $card_gap_h_large = get_field('card_gap_h_large', 'option') ?: '60px';
    $card_gap_h_xlarge = get_field('card_gap_h_xlarge', 'option') ?: '80px';

    $card_gap_v_xsmall = get_field('card_gap_v_xsmall', 'option') ?: '18px';
    $card_gap_v_small = get_field('card_gap_v_small', 'option') ?: '32px';
    $card_gap_v_medium = get_field('card_gap_v_medium', 'option') ?: '50px';
    $card_gap_v_large = get_field('card_gap_v_large', 'option') ?: '60px';
    $card_gap_v_xlarge = get_field('card_gap_v_xlarge', 'option') ?: '80px';

    $card_gap_h_mobile = get_field('card_gap_h_mobile', 'option') ?: '32px';
    $card_gap_v_mobile = get_field('card_gap_v_mobile', 'option') ?: '32px';
    ?>
    <style id="theme-dynamic-spacing">
        :root {
            /* Container Width */
            --container-width: <?php echo esc_attr($container_width); ?>px;

            /* Container Padding */
            --container-padding-left-desktop: <?php echo esc_attr($container_padding_left_desktop); ?>;
            --container-padding-right-desktop: <?php echo esc_attr($container_padding_right_desktop); ?>;
            --container-padding-left-mobile: <?php echo esc_attr($container_padding_left_mobile); ?>;
            --container-padding-right-mobile: <?php echo esc_attr($container_padding_right_mobile); ?>;

            /* Body Padding */
            --padding-top-body-desktop: <?php echo esc_attr($padding_top_body_desktop); ?>;
            --padding-top-body-mobile: <?php echo esc_attr($padding_top_body_mobile); ?>;
            
            /* Desktop Spacing */
            --spacing-xsmall: <?php echo esc_attr($spacing_xsmall); ?>;
            --spacing-small: <?php echo esc_attr($spacing_small); ?>;
            --spacing-medium: <?php echo esc_attr($spacing_medium); ?>;
            --spacing-large: <?php echo esc_attr($spacing_large); ?>;
            --spacing-xlarge: <?php echo esc_attr($spacing_xlarge); ?>;
            
            /* Mobile Spacing */
            --spacing-mobile-general: <?php echo esc_attr($padding_general_mobile); ?>;

            /* Row Gaps */
            --row-gap-xsmall: <?php echo esc_attr($row_gap_xsmall); ?>;
            --row-gap-small: <?php echo esc_attr($row_gap_small); ?>;
            --row-gap-medium: <?php echo esc_attr($row_gap_medium); ?>;
            --row-gap-large: <?php echo esc_attr($row_gap_large); ?>;
            --row-gap-xlarge: <?php echo esc_attr($row_gap_xlarge); ?>;

            /* Column Gaps */
            --column-gap-xsmall: <?php echo esc_attr($column_gap_xsmall); ?>;
            --column-gap-small: <?php echo esc_attr($column_gap_small); ?>;
            --column-gap-medium: <?php echo esc_attr($column_gap_medium); ?>;
            --column-gap-large: <?php echo esc_attr($column_gap_large); ?>;
            --column-gap-xlarge: <?php echo esc_attr($column_gap_xlarge); ?>;

            /* Card Gaps Horizontal */
            --card-gap-h-xsmall: <?php echo esc_attr($card_gap_h_xsmall); ?>;
            --card-gap-h-small: <?php echo esc_attr($card_gap_h_small); ?>;
            --card-gap-h-medium: <?php echo esc_attr($card_gap_h_medium); ?>;
            --card-gap-h-large: <?php echo esc_attr($card_gap_h_large); ?>;
            --card-gap-h-xlarge: <?php echo esc_attr($card_gap_h_xlarge); ?>;

            /* Card Gaps Vertical */
            --card-gap-v-xsmall: <?php echo esc_attr($card_gap_v_xsmall); ?>;
            --card-gap-v-small: <?php echo esc_attr($card_gap_v_small); ?>;
            --card-gap-v-medium: <?php echo esc_attr($card_gap_v_medium); ?>;
            --card-gap-v-large: <?php echo esc_attr($card_gap_v_large); ?>;
            --card-gap-v-xlarge: <?php echo esc_attr($card_gap_v_xlarge); ?>;

            /* Card Gaps Mobile */
            --card-gap-h-mobile: <?php echo esc_attr($card_gap_h_mobile); ?>;
            --card-gap-v-mobile: <?php echo esc_attr($card_gap_v_mobile); ?>
        }
    </style>
    <?php
}
add_action('wp_head', 'theme_dynamic_spacing_variables', 6);
