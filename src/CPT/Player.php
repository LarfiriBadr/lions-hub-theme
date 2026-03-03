<?php
namespace RTM2030\CPT;

class Player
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
            'label' => 'Players',
            'menu_icon' => 'dashicons-businessman',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'show_in_rest' => true,
        ];
        register_post_type('rtm_player', $args);
    }
}