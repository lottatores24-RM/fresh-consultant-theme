<?php
/**
 * Header situs: logo, menu, tombol cari, dan "Hubungi Kami".
 *
 * Di halaman Program Pelatihan header transparan di atas foto hero (logo &
 * menu putih), di halaman lain header putih (logo berwarna), sesuai desain.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

$fresh_overlay = fresh_header_overlay();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#1d4ea3">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $fresh_overlay ? 'has-overlay-header' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#konten"><?php esc_html_e( 'Langsung ke konten', 'fresh' ); ?></a>

<header class="site-header<?php echo $fresh_overlay ? ' is-overlay' : ''; ?>" data-header>
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img class="brand-logo brand-logo--color" src="<?php echo esc_url( fresh_img( 'logo-fresh.png' ) ); ?>" width="127" height="64" alt="">
			<img class="brand-logo brand-logo--white" src="<?php echo esc_url( fresh_img( 'logo-fresh-white.png' ) ); ?>" width="127" height="64" alt="">
		</a>

		<nav class="main-nav" id="menu-utama" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh' ); ?>" data-nav>
			<span class="nav-indicator" aria-hidden="true" data-nav-indicator></span>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'fresh_menu_fallback',
				)
			);
			?>
			<a class="btn btn-primary nav-cta-mobile" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?></a>
		</nav>

		<div class="header-actions">
			<button class="icon-btn search-toggle" type="button" aria-expanded="false" aria-controls="cari-overlay" data-search-toggle>
				<?php echo fresh_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan', 'fresh' ); ?></span>
			</button>
			<a class="btn btn-primary header-cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?></a>
			<button class="icon-btn nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama" data-nav-toggle>
				<?php echo fresh_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Buka menu', 'fresh' ); ?></span>
			</button>
		</div>
	</div>

	<div class="search-overlay" id="cari-overlay" hidden data-search-overlay>
		<form class="container search-overlay-form" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ? get_post_type_archive_link( 'pelatihan' ) : home_url( '/pelatihan/' ) ); ?>" role="search">
			<?php echo fresh_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<label class="screen-reader-text" for="cari-global"><?php esc_html_e( 'Cari pelatihan', 'fresh' ); ?></label>
			<input id="cari-global" type="search" name="cari" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh' ); ?>" autocomplete="off">
			<button class="btn btn-primary" type="submit"><?php esc_html_e( 'Cari', 'fresh' ); ?></button>
			<button class="icon-btn" type="button" data-search-close aria-label="<?php esc_attr_e( 'Tutup pencarian', 'fresh' ); ?>"><?php echo fresh_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</form>
	</div>
</header>

<main id="konten" class="site-main">
