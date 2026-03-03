<?php
namespace RTM2030\CPT;

class News
{
    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('init', [$this, 'register_cpt']);
    }

    public function register_cpt()
    {
        $args = [
            'public' => true,
            'label' => 'AI News',
            'menu_icon' => 'dashicons-media-document',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'author'],
            'show_in_rest' => true,
        ];
        register_post_type('rtm_ai_news', $args);
    }
}