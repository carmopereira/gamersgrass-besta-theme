<?php
/**
 * Main template file (fallback)
 *
 * @package Besta
 * @since 1.0.0
 */

// Block themes use HTML templates, this is just a fallback
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks">
	<p><?php esc_html_e( 'Please configure your templates in the Site Editor.', 'besta' ); ?></p>
</div>
<?php wp_footer(); ?>
</body>
</html>
