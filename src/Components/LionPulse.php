<?php
namespace RTM2030\Components;

class LionPulse {
    public static function render() {
        ?>
        <section class="rtm-lion-pulse section-padding">
            <div class="container">
                <div class="pulse-card-container">
                    <div class="zellige-overlay"></div>
                    <div class="pulse-card glass-morphism">
                        <div class="pulse-header">
                            <div class="pulse-icon">
                                <span class="pulse-dot"></span>
                                <i class="dashicons dashicons-megaphone"></i>
                            </div>
                            <span class="pulse-label">Lion Pulse: Question of the Day</span>
                        </div>
                        
                        <h2 class="pulse-question">Which venue should host the 2030 Opening Match?</h2>
                        
                        <div class="pulse-options" id="lion-pulse-poll">
                            <button class="pulse-option" data-percent="45">
                                <span class="option-label">Grand Stade de Casablanca</span>
                                <span class="option-bar" style="width: 0%"></span>
                                <span class="option-percent">45%</span>
                            </button>
                            
                            <button class="pulse-option" data-percent="30">
                                <span class="option-label">Prince Moulay Abdellah (Rabat)</span>
                                <span class="option-bar" style="width: 0%"></span>
                                <span class="option-percent">30%</span>
                            </button>
                            
                            <button class="pulse-option" data-percent="25">
                                <span class="option-label">Ibn Batouta (Tangier)</span>
                                <span class="option-bar" style="width: 0%"></span>
                                <span class="option-percent">25%</span>
                            </button>
                        </div>

                        <div class="pulse-footer">
                            <p class="vote-count"><i class="dashicons dashicons-groups"></i> 12,840 fans have voted</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pollOptions = document.querySelectorAll('.pulse-option');
            const pollContainer = document.getElementById('lion-pulse-poll');

            pollOptions.forEach(option => {
                option.addEventListener('click', function() {
                    if (pollContainer.classList.contains('voted')) return;
                    
                    pollContainer.classList.add('voted');
                    this.classList.add('selected');

                    pollOptions.forEach(opt => {
                        const percent = opt.getAttribute('data-percent');
                        const bar = opt.querySelector('.option-bar');
                        const label = opt.querySelector('.option-percent');
                        
                        // Animate bars
                        setTimeout(() => {
                            bar.style.width = percent + '%';
                            label.style.opacity = '1';
                            label.style.transform = 'translateX(0)';
                        }, 100);
                    });
                });
            });
        });
        </script>
        <?php
    }
}
