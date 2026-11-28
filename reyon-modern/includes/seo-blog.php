<?php
/**
 * Blog rewrite tool. The Sidra version rewrote posts by their IDs on
 * sidrabitkisel.net; those IDs mean other posts here, so the tool is off
 * until Bitkisel Reyonum's own posts get rewritten texts.
 */
defined( 'ABSPATH' ) || exit;

function reyon_modern_blog_posts() {
	return array();
}

function reyon_modern_apply_blog( $restore = false ) {
	return array( 'Blog aracı bu sitede kapalı: yazılar henüz bu site için yeniden yazılmadı.' );
}
