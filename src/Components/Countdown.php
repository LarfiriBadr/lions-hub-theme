<?php
namespace RTM2030\Components;

class Countdown {
	public static function render() {
		// Enqueue the JS specifically for this component
		wp_enqueue_script( 'rtm2030-countdown', get_template_directory_uri() . '/assets/js/countdown.js', [], '1.0.0', true );

		?>
		<div class="rtm-countdown-widget premium-countdown">
			<h3 class="countdown-title">World Cup 2030 Starts In</h3>
			<div id="countdown-timer" class="countdown-grid">
				<div class="time-block">
					<span id="cd-days" class="cd-digit">00</span>
					<small class="cd-label">Days</small>
				</div>
				<div class="time-block">
					<span id="cd-hours" class="cd-digit">00</span>
					<small class="cd-label">Hours</small>
				</div>
				<div class="time-block">
					<span id="cd-minutes" class="cd-digit">00</span>
					<small class="cd-label">Mins</small>
				</div>
				<div class="time-block">
					<span id="cd-seconds" class="cd-digit">00</span>
					<small class="cd-label">Secs</small>
				</div>
			</div>
		</div>
		<?php
	}
}
