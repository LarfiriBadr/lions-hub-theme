<?php
namespace RTM2030\Components;

class QuizEngine {
    public static function render() {
        $args = [
            'post_type' => 'rtm_quiz',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'orderby' => 'menu_order date',
            'order' => 'ASC'
        ];
        
        $query = new \WP_Query($args);
        
        if (!$query->have_posts()) return;
        
        $query->the_post();
        $id = get_the_ID();
        $total = (int)wp_count_posts('rtm_quiz')->publish;
        
        $question = get_post_meta($id, 'quiz_question', true);
        $answers = [
            get_post_meta($id, 'quiz_answer_1', true),
            get_post_meta($id, 'quiz_answer_2', true),
            get_post_meta($id, 'quiz_answer_3', true),
            get_post_meta($id, 'quiz_answer_4', true),
        ];
        $correct = (int)get_post_meta($id, 'correct_answer', true);
        $fun_fact = get_post_meta($id, 'quiz_fun_fact', true);
        ?>
        <section class="rtm-quiz-system section-padding">
            <div class="container">
                <div class="quiz-card-wrapper">
                    <div id="rtm-quiz-container" class="tactile-card" data-current="0" data-total="<?php echo $total; ?>">
                        <div class="quiz-progress">
                            <span class="progress-text">Question <span id="current-q">1</span>/<?php echo $total; ?></span>
                            <div class="progress-bar-bg">
                                <div id="quiz-progress-fill" class="progress-bar-fill" style="width: <?php echo (1/$total)*100; ?>%"></div>
                            </div>
                        </div>

                        <div class="quiz-content">
                            <h2 class="quiz-question-text" id="quiz-q-text"><?php echo esc_html($question); ?></h2>
                            
                            <div class="quiz-options" id="quiz-options-list">
                                <?php foreach($answers as $index => $answer): if(empty($answer)) continue; ?>
                                    <button class="gummy-button" data-index="<?php echo $index + 1; ?>" data-correct="<?php echo ($index + 1 === $correct) ? 'true' : 'false'; ?>">
                                        <span class="btn-inner"><?php echo esc_html($answer); ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <div id="quiz-reveal" class="quiz-reveal-box" style="display: none;">
                                <div class="reveal-content">
                                    <div class="reveal-status"></div>
                                    <p class="fun-fact-text" id="quiz-fun-fact"><?php echo esc_html($fun_fact); ?></p>
                                    <button id="next-question" class="next-btn">Next Question <i class="dashicons dashicons-arrow-right-alt2"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('rtm-quiz-container');
            if (!container) return;

            function initQuiz() {
                const options = container.querySelectorAll('.gummy-button');
                const reveal = document.getElementById('quiz-reveal');
                const status = reveal.querySelector('.reveal-status');
                const nextBtn = document.getElementById('next-question');

                options.forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (container.classList.contains('answered')) return;
                        
                        container.classList.add('answered');
                        const isCorrect = this.getAttribute('data-correct') === 'true';
                        
                        if (isCorrect) {
                            this.classList.add('correct');
                            status.innerHTML = '<span class="status-tag correct">Excellent!</span>';
                            // Trigger Confetti
                            confetti({
                                particleCount: 150,
                                spread: 70,
                                origin: { y: 0.6 },
                                colors: ['#D29D63', '#ffffff', '#0B1121']
                            });
                        } else {
                            this.classList.add('incorrect');
                            status.innerHTML = '<span class="status-tag incorrect">Not quite!</span>';
                            // Highlight correct answer
                            container.querySelector('.gummy-button[data-correct="true"]').classList.add('highlight-correct');
                        }

                        reveal.style.display = 'block';
                        setTimeout(() => reveal.classList.add('visible'), 50);
                    });
                });

                nextBtn.onclick = function() {
                    loadNextQuestion();
                };
            }

            function loadNextQuestion() {
                let current = parseInt(container.getAttribute('data-current')) + 1;
                const total = parseInt(container.getAttribute('data-total'));
                
                if (current >= total) {
                    showQuizEnd();
                    return;
                }

                // AJAX call
                const formData = new FormData();
                formData.append('action', 'get_next_quiz_question');
                formData.append('offset', current);
                formData.append('nonce', rtm_ajax.nonce);

                fetch(rtm_ajax.url, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateQuizUI(data, current);
                    }
                });
            }

            function updateQuizUI(data, index) {
                container.setAttribute('data-current', index);
                container.classList.remove('answered');
                
                // Update Progress
                document.getElementById('current-q').textContent = index + 1;
                document.getElementById('quiz-progress-fill').style.width = ((index + 1) / parseInt(container.getAttribute('data-total'))) * 100 + '%';

                // Update Question
                document.getElementById('quiz-q-text').textContent = data.question;
                
                // Update Options
                const list = document.getElementById('quiz-options-list');
                list.innerHTML = '';
                data.answers.forEach((ans, i) => {
                    if (!ans) return;
                    const btn = document.createElement('button');
                    btn.className = 'gummy-button';
                    btn.setAttribute('data-index', i + 1);
                    btn.setAttribute('data-correct', (i + 1 === data.correct) ? 'true' : 'false');
                    btn.innerHTML = `<span class="btn-inner">${ans}</span>`;
                    list.appendChild(btn);
                });

                // Update Fun Fact
                document.getElementById('quiz-fun-fact').textContent = data.fun_fact;
                
                // Reset Reveal
                const reveal = document.getElementById('quiz-reveal');
                reveal.classList.remove('visible');
                reveal.style.display = 'none';

                initQuiz();
            }

            function showQuizEnd() {
                container.innerHTML = `
                    <div class="quiz-end">
                        <i class="dashicons dashicons-awards"></i>
                        <h2>Quiz Complete!</h2>
                        <p>You're becoming a true expert on Morocco 2030. Ready for more?</p>
                        <button onclick="window.location.reload()" class="next-btn">Replay Quiz</button>
                    </div>
                `;
            }

            initQuiz();
        });
        </script>
        <?php
    }
}
