<?php
/**
 * Header del tema: logo con monogramma, menu e lingue.
 *
 * @package Anello
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="scroll-progress" aria-hidden="true"><span class="bar" id="scroll-progress-bar"></span></div>

<header class="site-header">
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php anello_logo( true ); ?>
			<span class="logo-tagline"><?php esc_html_e( 'Avvocati e Commercialisti', 'anello' ); ?></span>
		</a>

		<div class="header-right">
			<nav class="main-nav" aria-label="<?php esc_attr_e( 'Navigazione principale', 'anello' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'anello_menu_fallback',
					'depth'          => 2,
				) );
				?>
			</nav>

			<?php $anello_is_en = ( 'en' === anello_lang() ); ?>
			<div class="lang-dropdown" id="lang-dropdown">
				<button type="button" class="lang-current" aria-haspopup="true" aria-expanded="false">
					<span class="lang-name"><?php echo $anello_is_en ? 'EN' : 'IT'; ?></span>
					<span class="lang-caret">&#9662;</span>
				</button>
				<ul class="lang-list" role="menu">
					<li class="<?php echo $anello_is_en ? '' : 'active'; ?>">
						<a href="<?php echo esc_url( anello_lang_url( 'it' ) ); ?>" role="menuitem">IT &mdash; Italiano</a>
					</li>
					<li class="<?php echo $anello_is_en ? 'active' : ''; ?>">
						<a href="<?php echo esc_url( anello_lang_url( 'en' ) ); ?>" role="menuitem">EN &mdash; English</a>
					</li>
				</ul>
			</div>

			<button class="nav-toggle" aria-label="<?php esc_attr_e( 'Apri menu', 'anello' ); ?>" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>
