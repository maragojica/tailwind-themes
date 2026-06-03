<?php
/**
 * Footer Layout: Logo Center
 * File: template-parts/layout/footers-parts/footer-logo-center.php
 *
 * Structure: 3-zone grid → [ menus ] [ logo center ] [ contact or spacer ]
 * Menus position option: left or right — logo always stays centered.
 * All other options identical to footer-logo-left.php.
 */

// ── All shared options (identical to logo-left) ───────────
$col_count    = theme_footer_menu_columns();
$show_contact = theme_footer_show_contact();
$social_pos   = theme_footer_social_position();
$contact_pos  = theme_footer_contact_position_left();
$cta_pos      = theme_footer_cta_position();

$brand_content_align  = get_field( 'footer_brand_content_align',  'option' ) ?: 'center';
$brand_vertical_align = get_field( 'footer_brand_vertical_align', 'option' ) ?: 'start';

$brand_align_class  = 'footer-brand--align-'  . $brand_content_align;
$brand_valign_class = 'footer-brand--valign-' . $brand_vertical_align;
$columns_stretch    = ( $brand_vertical_align !== 'start' ) ? 'footer-cols--stretch' : '';

$contact_items_align       = get_field( 'footer_contact_items_align', 'option' ) ?: 'start';
$contact_items_align_class = 'footer-contact--items-' . $contact_items_align;

$social_inline_align       = get_field( 'footer_social_inline_align', 'option' ) ?: 'start';
$social_inline_align_class = 'footer-social--align-' . $social_inline_align;

// CTA follows contact only when BOTH:
// 1. contact is pulled out of the brand column
// 2. cta is set to below-contact
// own-column never triggers this — $cta_pos must be 'below-contact'
$cta_follows_contact = ( $contact_pos !== 'below-logo' && $cta_pos === 'below-contact' );

$v_align = theme_get_footer_columns_align_class();

// ── Logo center only option ───────────────────────────────
// 'left'  → menus left, contact/spacer right
// 'right' → contact/spacer left, menus right
$menus_position = get_field( 'footer_center_menus_position', 'option' ) ?: 'left';
?>

<div class="site-footer__body">
    <div class="site-footer__body-inner w-full mx-auto">
        <div class="site-footer__columns site-footer__columns--center flex flex-col lg:grid <?php echo esc_attr( $v_align . ' ' . $columns_stretch ); ?>"
             style="grid-template-columns: 1fr auto 1fr;">

            <?php if ( $menus_position === 'left' ) : ?>
                <div class="footer-group footer-group--menus footer-group--left">
                    <div class="footer-cols--menus" style="--footer-menu-col-count: <?php echo (int) $col_count; ?>;">
                        <?php for ( $i = 1; $i <= $col_count; $i++ ) : ?>
                            <div class="footer-col footer-col--nav">
                                <?php theme_footer_render_menu( $i ); ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="footer-col footer-col--brand <?php echo esc_attr( $brand_align_class . ' ' . $brand_valign_class ); ?>">

                    <div class="footer-logo-wrap">
                        <?php theme_footer_render_logo(); ?>
                    </div>

                    <?php if ( ! $cta_follows_contact && theme_footer_show_cta() && $cta_pos === 'below-logo' ) : ?>
                        <div class="footer-col__cta w-full">
                            <?php theme_footer_render_cta(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $show_contact && $contact_pos === 'below-logo' ) : ?>
                        <div class="footer-col__contact <?php echo esc_attr( $contact_items_align_class ); ?>">
                            <div class="footer-col__contact">
                            <?php theme_footer_render_contact(); ?>
                            </div>
                        </div>
                        <?php if ( $social_pos === 'below-contact' ) : ?>
                            <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                                <?php theme_footer_render_social( 'below-contact' ); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( ! $cta_follows_contact && theme_footer_show_cta() && $cta_pos === 'below-contact' ) : ?>
                            <div class="footer-col__cta w-full">
                                <?php theme_footer_render_cta(); ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ( $social_pos === 'below-logo' ) : ?>
                        <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                            <?php theme_footer_render_social( 'below-logo' ); ?>
                        </div>
                    <?php endif; ?>

                </div>

                <?php if ( $show_contact && $contact_pos === 'right' ) : ?>
                    <div class="footer-col footer-col--contact-right <?php echo esc_attr( $contact_items_align_class ); ?>">
                        <div class="footer-col__contact">
                        <?php theme_footer_render_contact(); ?>
                       </div>
                        <?php if ( $social_pos === 'below-contact' ) : ?>
                            <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                                <?php theme_footer_render_social( 'below-contact' ); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( $cta_follows_contact && theme_footer_show_cta() ) : ?>
                            <div class="footer-col__cta w-full">
                                <?php theme_footer_render_cta(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif ( theme_footer_show_cta() && $cta_pos === 'own-column' ) : ?>
                    <div class="footer-col footer-col--cta-right flex flex-col items-start">
                        <?php theme_footer_render_cta(); ?>
                    </div>
                <?php else : ?>
                    <div aria-hidden="true"></div>
                <?php endif; ?>

            <?php else :?>

                <?php if ( $show_contact && $contact_pos === 'right' ) : ?>
                    <div class="footer-col footer-col--contact-right <?php echo esc_attr( $contact_items_align_class ); ?>">
                        <div class="footer-col__contact">
                        <?php theme_footer_render_contact(); ?>
                        </div>
                        <?php if ( $social_pos === 'below-contact' ) : ?>
                            <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                                <?php theme_footer_render_social( 'below-contact' ); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( $cta_follows_contact && theme_footer_show_cta() ) : ?>
                            <div class="footer-col__cta w-full">
                                <?php theme_footer_render_cta(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif ( theme_footer_show_cta() && $cta_pos === 'own-column' ) : ?>
                    <div class="footer-col footer-col--cta-right flex flex-col items-start">
                        <?php theme_footer_render_cta(); ?>
                    </div>
                <?php else : ?>
                    <div aria-hidden="true"></div>
                <?php endif; ?>

                <div class="footer-col footer-col--brand <?php echo esc_attr( $brand_align_class . ' ' . $brand_valign_class ); ?>">
                    <div class="footer-logo-wrap">
                        <?php theme_footer_render_logo(); ?>
                    </div>
                    <?php if ( ! $cta_follows_contact && theme_footer_show_cta() && $cta_pos === 'below-logo' ) : ?>
                        <div class="footer-col__cta w-full">
                            <?php theme_footer_render_cta(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( $show_contact && $contact_pos === 'below-logo' ) : ?>
                        <div class="footer-col__contact <?php echo esc_attr( $contact_items_align_class ); ?>">
                            <?php theme_footer_render_contact(); ?>
                        </div>
                        <?php if ( $social_pos === 'below-contact' ) : ?>
                            <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                                <?php theme_footer_render_social( 'below-contact' ); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( ! $cta_follows_contact && theme_footer_show_cta() && $cta_pos === 'below-contact' ) : ?>
                            <div class="footer-col__cta w-full">
                                <?php theme_footer_render_cta(); ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ( $social_pos === 'below-logo' ) : ?>
                        <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                            <?php theme_footer_render_social( 'below-logo' ); ?>
                        </div>
                    <?php endif; ?>

                </div>
                <div class="footer-group footer-group--menus footer-group--right">
                    <div class="footer-cols--menus" style="--footer-menu-col-count: <?php echo (int) $col_count; ?>;">
                        <?php for ( $i = 1; $i <= $col_count; $i++ ) : ?>
                            <div class="footer-col footer-col--nav">
                                <?php theme_footer_render_menu( $i ); ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php if ( $show_contact && $contact_pos === 'center' ) : ?>
            <div class="footer-contact-center-row flex justify-center mt-[var(--footer-col-gap)]">
                <div class="text-center <?php echo esc_attr( $contact_items_align_class ); ?>">
                    <div class="footer-col__contact">
                    <?php theme_footer_render_contact(); ?>
                    </div>
                    <?php if ( $social_pos === 'below-contact' ) : ?>
                        <div class="footer-col__social <?php echo esc_attr( $social_inline_align_class ); ?>">
                            <?php theme_footer_render_social( 'below-contact' ); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( $cta_follows_contact && theme_footer_show_cta() ) : ?>
                        <div class="footer-col__cta w-full justify-center mt-[var(--footer-cta-top-space)]">
                            <?php theme_footer_render_cta(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ( theme_footer_show_divider() ) : ?>
            <div class="site-footer__divider" role="separator" aria-hidden="true"></div>
        <?php endif; ?>

    </div>
</div>

<?php theme_footer_render_bottom_bar(); ?>