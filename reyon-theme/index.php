<?php
get_header();
?>
<div class="sd-container">
	<h1 class="sd-page-title"><?php echo esc_html( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<div class="sd-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<a class="sd-post" href="<?php the_permalink(); ?>">
					<span class="sd-post__img"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></span>
					<span class="sd-post__body"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><strong><?php the_title(); ?></strong></span>
				</a>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Burada henüz içerik yok.', 'reyon' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
