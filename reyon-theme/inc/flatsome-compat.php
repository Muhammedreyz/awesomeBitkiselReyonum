<?php
/**
 * Flatsome left UX Builder shortcodes ([section], [row], [col], [ux_image]...)
 * in pages and posts. Without Flatsome they would print as raw text, so they
 * are mapped to plain markup here. Unknown attributes are ignored.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'reyon_theme_flatsome_compat', 20 );
function reyon_theme_flatsome_compat() {
	if ( defined( 'UXTHEMES_PATH' ) || function_exists( 'flatsome_setup' ) ) {
		return; // Flatsome is active, it owns these
	}
	$wrap = array(
		'section'       => 'ux-section',
		'row'           => 'ux-row',
		'row_inner'     => 'ux-row',
		'row_inner_1'   => 'ux-row',
		'row_inner_2'   => 'ux-row',
		'col'           => 'ux-col',
		'col_inner'     => 'ux-col',
		'col_inner_1'   => 'ux-col',
		'col_inner_2'   => 'ux-col',
		'ux_text'       => 'ux-text',
		'text_box'      => 'ux-text',
		'ux_banner'     => 'ux-banner',
		'ux_slider'     => 'ux-slider',
		'featured_box'  => 'ux-box',
		'ux_stack'      => 'ux-stack',
		'tabgroup'      => 'ux-tabs',
		'tab'           => 'ux-tab',
		'accordion'     => 'ux-accordion',
		'ux_html'       => 'ux-html',
		'message_box'   => 'ux-box',
		'map'           => 'ux-map',
	);
	foreach ( $wrap as $tag => $class ) {
		add_shortcode(
			$tag,
			function ( $atts, $content = '' ) use ( $class ) {
				return '<div class="' . esc_attr( $class ) . '">' . do_shortcode( shortcode_unautop( (string) $content ) ) . '</div>';
			}
		);
	}
	foreach ( array( 'gap', 'divider', 'ux_image_box', 'ux_products', 'blog_posts', 'ux_product_categories', 'logo', 'scroll_to', 'share', 'follow', 'ux_menu', 'ux_nav' ) as $tag ) {
		add_shortcode( $tag, '__return_empty_string' );
	}
	add_shortcode( 'ux_image', 'reyon_theme_ux_image' );
	add_shortcode( 'button', 'reyon_theme_ux_button' );
	add_shortcode( 'title', 'reyon_theme_ux_title' );
	add_shortcode( 'accordion-item', 'reyon_theme_ux_acc_item' );
	add_shortcode( 'block', 'reyon_theme_ux_block' );
}

function reyon_theme_ux_image( $atts ) {
	$a = shortcode_atts( array( 'id' => 0, 'link' => '', 'image_size' => 'large' ), $atts );
	$img = $a['id'] ? wp_get_attachment_image( (int) $a['id'], $a['image_size'], false, array( 'loading' => 'lazy' ) ) : '';
	return $img && $a['link'] ? '<a href="' . esc_url( $a['link'] ) . '">' . $img . '</a>' : $img;
}
function reyon_theme_ux_button( $atts ) {
	$a = shortcode_atts( array( 'text' => '', 'link' => '#' ), $atts );
	return $a['text'] ? '<p><a class="button" href="' . esc_url( $a['link'] ) . '">' . esc_html( $a['text'] ) . '</a></p>' : '';
}
function reyon_theme_ux_title( $atts ) {
	$a = shortcode_atts( array( 'text' => '', 'tag_name' => 'h2' ), $atts );
	$t = in_array( $a['tag_name'], array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $a['tag_name'] : 'h2';
	return $a['text'] ? '<' . $t . '>' . esc_html( $a['text'] ) . '</' . $t . '>' : '';
}
function reyon_theme_ux_acc_item( $atts, $content = '' ) {
	$a = shortcode_atts( array( 'title' => '' ), $atts );
	return '<details class="ux-acc"><summary>' . esc_html( $a['title'] ) . '</summary>' . do_shortcode( wpautop( (string) $content ) ) . '</details>';
}
/* Flatsome "UX Blocks" are posts of type "blocks". */
function reyon_theme_ux_block( $atts ) {
	$a    = shortcode_atts( array( 'id' => '' ), $atts );
	$post = is_numeric( $a['id'] ) ? get_post( (int) $a['id'] ) : get_page_by_path( $a['id'], OBJECT, 'blocks' );
	if ( ! $post || 'publish' !== $post->post_status ) {
		return '';
	}
	return '<div class="ux-block">' . do_shortcode( $post->post_content ) . '</div>';
}
