<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="sd-container sd-narrow">
		<article class="sd-card sd-entry">
			<h1><?php the_title(); ?></h1>
			<p class="sd-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			<?php if ( has_post_thumbnail() ) : ?><p><?php the_post_thumbnail( 'large' ); ?></p><?php endif; ?>
			<?php the_content(); ?>
		</article>
	</div>
	<?php
endwhile;
get_footer();
