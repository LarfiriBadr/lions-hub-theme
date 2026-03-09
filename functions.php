<?php
/**
 * Theme functions and definitions
 *
 * @package RTM2030
 */

// Basic PSR-4 Autoloader implementation since there is no composer setup yet
require_once get_template_directory() . '/src/Core/Autoloader.php';

$autoloader = new \RTM2030\Core\Autoloader();
$autoloader->register();
$autoloader->addNamespace('RTM2030\\', get_template_directory() . '/src/');

// Instantiate theme
\RTM2030\Core\Theme::get_instance();

// Instantiate CPTs
\RTM2030\CPT\Player::get_instance();
\RTM2030\CPT\News::get_instance();
\RTM2030\CPT\Quiz::get_instance();