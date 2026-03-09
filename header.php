<?php
/**
 * The header for our theme
 *
 * @package RTM2030
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="page" class="site">
        <header id="masthead" class="site-header">
            <div class="container header-inner">
                <div class="site-branding">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo-link">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.svg'); ?>"
                            alt="<?php bloginfo('name'); ?> Logo" class="site-logo">
                    </a>
                </div>
                <nav id="site-navigation" class="main-navigation">
                    <?php
if (has_nav_menu('menu-1')) {
    wp_nav_menu(
        array(
        'theme_location' => 'menu-1',
        'menu_id' => 'primary-menu',
        'fallback_cb' => false,
    )
    );
}
?>
                </nav>
            </div>
        </header>