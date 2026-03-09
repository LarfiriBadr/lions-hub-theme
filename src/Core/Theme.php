<?php
namespace RTM2030\Core;

class Theme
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
        add_action('after_setup_theme', [$this, 'setup']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

        // AJAX Quiz Handler
        add_action('wp_ajax_get_next_quiz_question', [$this, 'ajax_get_next_quiz_question']);
        add_action('wp_ajax_nopriv_get_next_quiz_question', [$this, 'ajax_get_next_quiz_question']);
    }

    public function setup()
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    }

    public function enqueue_scripts()
    {
        wp_enqueue_style('rtm2030-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@700;800;900&display=swap', [], null);
        wp_enqueue_style('rtm2030-style', get_template_directory_uri() . '/style.css', [], '1.0.0');

        // Confetti Library
        wp_enqueue_script('canvas-confetti', 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js', [], '1.9.3', true);

        // Localize AJAX
        wp_localize_script('canvas-confetti', 'rtm_ajax', [
            'url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('rtm_quiz_nonce')
        ]);
    }

    public function ajax_get_next_quiz_question()
    {
        check_ajax_referer('rtm_quiz_nonce', 'nonce');

        $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;

        $args = [
            'post_type' => 'rtm_quiz',
            'posts_per_page' => 1,
            'offset' => $offset,
            'post_status' => 'publish',
            'orderby' => 'menu_order date',
            'order' => 'ASC'
        ];

        $query = new \WP_Query($args);

        if ($query->have_posts()) {
            $query->the_post();
            $id = get_the_ID();

            $data = [
                'success' => true,
                'title' => get_the_title(),
                'question' => get_post_meta($id, 'quiz_question', true),
                'answers' => [
                    get_post_meta($id, 'quiz_answer_1', true),
                    get_post_meta($id, 'quiz_answer_2', true),
                    get_post_meta($id, 'quiz_answer_3', true),
                    get_post_meta($id, 'quiz_answer_4', true),
                ],
                'correct' => (int)get_post_meta($id, 'correct_answer', true),
                'fun_fact' => get_post_meta($id, 'quiz_fun_fact', true),
                'total' => (int)wp_count_posts('rtm_quiz')->publish
            ];

            wp_send_json($data);
        }
        else {
            wp_send_json(['success' => false, 'message' => 'No more questions.']);
        }

        wp_die();
    }
}