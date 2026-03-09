<?php
namespace RTM2030\Components;

class CityExplorer {
	public static function render() {
		$cities = [ 
			'Casablanca' => [
				'img' => get_template_directory_uri() . '/assets/images/casablanca.jpg',
				'stadium' => 'Hassan II Stadium',
				'capacity' => '115,000'
			],
			'Marrakesh' => [
				'img' => get_template_directory_uri() . '/assets/images/marrakech.jpeg',
				'stadium' => 'Marrakesh Stadium',
				'capacity' => '45,860'
			],
			'Rabat' => [
				'img' => get_template_directory_uri() . '/assets/images/rabat-city.jpg',
				'stadium' => 'Prince Moulay Abdellah Stadium',
				'capacity' => '68,700'
			],
			'Tangier' => [
				'img' => get_template_directory_uri() . '/assets/images/tangier.jpg',
				'stadium' => 'Ibn Batouta Stadium',
				'capacity' => '75,600'
			],
			'Agadir' => [
				'img' => get_template_directory_uri() . '/assets/images/agadir.jpg',
				'stadium' => 'Adrar Stadium',
				'capacity' => '46,000'
			],
			'Fez' => [
				'img' => get_template_directory_uri() . '/assets/images/fes.jpg',
				'stadium' => 'Fez Grand Stadium',
				'capacity' => '55,800'
			]
		];
		?>
		<div class="rtm-city-explorer section-padding">
			<h2 class="section-title">Host Cities Explorer</h2>
			<div class="city-grid">
				<?php foreach($cities as $name => $data): ?>
					<div class="city-card premium-card">
						<div class="city-image-container">
							<div class="city-image" style="background-image: url('<?php echo esc_url($data['img']); ?>');"></div>
							<div class="zellige-separator"></div>
							<div class="city-info-overlay">
								<span class="stadium-name"><?php echo esc_html($data['stadium']); ?></span>
								<span class="stadium-capacity">Capacity: <?php echo esc_html($data['capacity']); ?></span>
							</div>
						</div>
						<div class="city-content">
							<h4 class="city-name"><?php echo esc_html($name); ?></h4>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
