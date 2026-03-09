<?php
namespace RTM2030\CPT;

class Quiz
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
        add_action('add_meta_boxes', [$this, 'add_quiz_meta_boxes']);
        add_action('save_post', [$this, 'save_quiz_meta']);
    }

    public function register_cpt()
    {
        $args = [
            'public' => true,
            'label' => 'Quizzes',
            'menu_icon' => 'dashicons-welcome-learn-more',
            'supports' => ['title'],
            'show_in_rest' => true,
        ];
        register_post_type('rtm_quiz', $args);
    }

    public function add_quiz_meta_boxes()
    {
        add_meta_box(
            'rtm_quiz_details',
            'Quiz Question Details',
            [$this, 'render_quiz_meta_box'],
            'rtm_quiz',
            'normal',
            'high'
        );
    }

    public function render_quiz_meta_box($post)
    {
        wp_nonce_field('save_quiz_meta', 'quiz_meta_nonce');
        
        $question = get_post_meta($post->ID, 'quiz_question', true);
        $answer1 = get_post_meta($post->ID, 'quiz_answer_1', true);
        $answer2 = get_post_meta($post->ID, 'quiz_answer_2', true);
        $answer3 = get_post_meta($post->ID, 'quiz_answer_3', true);
        $answer4 = get_post_meta($post->ID, 'quiz_answer_4', true);
        $correct = get_post_meta($post->ID, 'correct_answer', true);
        $fun_fact = get_post_meta($post->ID, 'quiz_fun_fact', true);
        ?>
        <div class="rtm-meta-box">
            <p>
                <label for="quiz_question"><strong>Question:</strong></label><br>
                <input type="text" id="quiz_question" name="quiz_question" value="<?php echo esc_attr($question); ?>" class="large-text">
            </p>
            <hr>
            <p>
                <label><strong>Answers:</strong></label><br>
                1. <input type="text" name="quiz_answer_1" value="<?php echo esc_attr($answer1); ?>" style="width: 80%"><br>
                2. <input type="text" name="quiz_answer_2" value="<?php echo esc_attr($answer2); ?>" style="width: 80%"><br>
                3. <input type="text" name="quiz_answer_3" value="<?php echo esc_attr($answer3); ?>" style="width: 80%"><br>
                4. <input type="text" name="quiz_answer_4" value="<?php echo esc_attr($answer4); ?>" style="width: 80%">
            </p>
            <p>
                <label for="correct_answer"><strong>Correct Answer (1-4):</strong></label>
                <select name="correct_answer" id="correct_answer">
                    <?php for($i=1; $i<=4; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php selected($correct, $i); ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </p>
            <hr>
            <p>
                <label for="quiz_fun_fact"><strong>Fun Fact:</strong></label><br>
                <textarea id="quiz_fun_fact" name="quiz_fun_fact" class="large-text" rows="3"><?php echo esc_textarea($fun_fact); ?></textarea>
            </p>
        </div>
        <?php
    }

    public function save_quiz_meta($post_id)
    {
        if (!isset($_POST['quiz_meta_nonce']) || !wp_verify_nonce($_POST['quiz_meta_nonce'], 'save_quiz_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        $fields = ['quiz_question', 'quiz_answer_1', 'quiz_answer_2', 'quiz_answer_3', 'quiz_answer_4', 'correct_answer', 'quiz_fun_fact'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}
