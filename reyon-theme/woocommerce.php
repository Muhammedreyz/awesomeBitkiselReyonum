<?php
/**
 * Shop, category and single product pages.
 */
get_header();
?>
<div class="sd-container<?php echo is_product() ? ' sd-product' : ''; ?>">
	<?php woocommerce_breadcrumb(); ?>
	<?php woocommerce_content(); ?>
</div>
<?php
get_footer();
