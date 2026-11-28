<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link screen-reader-text" href="#sd-main"><?php esc_html_e( 'İçeriğe atla', 'reyon' ); ?></a>
<?php wp_body_open(); ?>
<?php
// Without the Reyon Modern plugin, show at least a logo bar.
if ( ! function_exists( 'reyon_modern_header' ) ) :
	?>
	<header class="sd-container" style="padding-block:12px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo has_custom_logo() ? wp_kses_post( get_custom_logo() ) : esc_html( get_bloginfo( 'name' ) ); ?></a></header>
<?php endif; ?>
<main id="sd-main" class="sd-main">
