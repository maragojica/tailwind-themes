<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * 
 * File: template-parts/layout/footer-content.php
 *
 * @package ROS_Custom_Theme
 */

?>

<?php

$footer_layout   = theme_get_footer_layout();
$container_class = theme_get_footer_container_class();
$col_align       = theme_get_footer_columns_align_class();
$mob_text        = theme_get_footer_mobile_text_class();
 
$footer_classes = implode( ' ', array_filter( array(
    'site-footer',
    'footer-layout-' . $footer_layout,
    $container_class,
    $col_align,
    $mob_text,
) ) );
?>
 
<footer
    id="colophon"
    class="<?php echo esc_attr( $footer_classes ); ?>">
 
    <?php
    $layout_partial = 'template-parts/layout/footers-parts/footer-' . $footer_layout;
    get_template_part( $layout_partial );
    ?>
 
</footer><!-- #colophon -->