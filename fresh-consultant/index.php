<?php
/**
 * Template cadangan WordPress (dilengkapi di fase berikutnya).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<main><h1><?php bloginfo( 'name' ); ?></h1></main>
	<?php wp_footer(); ?>
</body>
</html>
