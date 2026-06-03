<?php
/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Armada_Hoffler_Theme
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<div id="page">
	<button class="scrollToTopBtn" title="Back To Top">
			<svg xmlns="http://www.w3.org/2000/svg" width="53" height="53" viewBox="0 0 53 53" fill="none">
			<g filter="url(#filter0_d_2354_2186)">
				<circle cx="29.5" cy="23.5" r="22.5" transform="rotate(-90 29.5 23.5)" fill="white"/>
				<path d="M30.2124 29.2858L30.2124 16.4286M30.2124 16.4286L25 22.4286M30.2124 16.4286L35.2857 22.4286" stroke="#78BDDD" stroke-width="2" stroke-linecap="round"/>
			</g>
			<defs>
				<filter id="filter0_d_2354_2186" x="0" y="0" width="53" height="53" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
				<feFlood flood-opacity="0" result="BackgroundImageFix"/>
				<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
				<feOffset dx="-3" dy="3"/>
				<feGaussianBlur stdDeviation="2"/>
				<feComposite in2="hardAlpha" operator="out"/>
				<feColorMatrix type="matrix" values="0 0 0 0 0.254902 0 0 0 0 0.278431 0 0 0 0 0.294118 0 0 0 0.45 0"/>
				<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2354_2186"/>
				<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2354_2186" result="shape"/>
				</filter>
			</defs>
			</svg>
		</button>
	<a href="#content" class="sr-only"><?php esc_html_e( 'Skip to content', 'armada-hoffler-theme' ); ?></a>

	<?php get_template_part( 'template-parts/layout/header', 'content' ); ?>

	<div id="content">
