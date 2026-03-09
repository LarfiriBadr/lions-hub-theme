<?php
namespace RTM2030\Components;

class StadiumSpotlight {
    public static function render() {
        $stadiums = [
            [
                'id' => 'hassan-ii',
                'name' => 'Stade Hassan II',
                'location' => 'Casablanca',
                'capacity' => '115,000',
                'design' => 'Moussem Tent',
                'description' => 'A record-breaking architectural marvel inspired by the traditional Moroccan "Moussem" tent. The structure features a unique translucent roof that provides natural ventilation and a dramatic silhouette against the Atlantic coast.',
                'image' => get_template_directory_uri() . '/assets/images/casablanca.jpg', // Using existing asset for now
                'sustainability' => 'Rainwater harvesting & Natural ventilation',
                'connectivity' => '5G-Ready Smart Bowl'
            ],
            [
                'id' => 'tanger',
                'name' => 'Grand Stade de Tanger',
                'location' => 'Tangier',
                'capacity' => '75,600',
                'design' => 'Tensile Fabric',
                'description' => 'Featuring a state-of-the-art tensile fabric roof, the second of its kind in Africa. This stadium integrates advanced facial recognition systems at all entry points for a seamless, secure fan experience.',
                'image' => get_template_directory_uri() . '/assets/images/tangier.jpg',
                'sustainability' => 'Solar-powered smart lighting',
                'connectivity' => 'Unified Wi-Fi 6E Fan Network'
            ],
            [
                'id' => 'rabat',
                'name' => 'Prince Moulay Abdellah',
                'location' => 'Rabat',
                'capacity' => '68,700',
                'design' => 'Parametric LED Façade',
                'description' => 'A futuristic venue for the capital, boasting a parametrically-designed LED façade that transforms into a massive digital canvas at night, lighting up the Rabat skyline with dynamic Moroccan patterns.',
                'image' => get_template_directory_uri() . '/assets/images/rabat-city.jpg',
                'sustainability' => 'Eco-friendly adaptive cooling',
                'connectivity' => 'Real-time Fan Engagement Hub'
            ]
        ];
        ?>
        <section class="rtm-stadium-spotlight section-padding">
            <div class="container-fluid px-0">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">Stadium Spotlight</h2>
                    <p class="section-subtitle">Future-ready infrastructure for a historic World Cup</p>
                </div>

                <div class="stadium-feature-grid">
                    <?php foreach($stadiums as $stadium): ?>
                        <div class="stadium-feature-item" id="spotlight-<?php echo esc_attr($stadium['id']); ?>">
                            <div class="stadium-bg" style="background-image: url('<?php echo esc_url($stadium['image']); ?>');"></div>
                            <div class="stadium-overlay"></div>
                            
                            <div class="stadium-content-wrapper">
                                <div class="container h-100">
                                    <div class="row h-100 align-items-center">
                                        <div class="col-lg-6">
                                            <div class="stadium-info">
                                                <span class="stadium-location"><?php echo esc_html($stadium['location']); ?></span>
                                                <h3 class="stadium-name"><?php echo esc_html($stadium['name']); ?></h3>
                                                <p class="stadium-desc"><?php echo esc_html($stadium['description']); ?></p>
                                                
                                                <div class="stadium-tech-specs">
                                                    <div class="spec-card">
                                                        <div class="spec-header">
                                                            <i class="dashicons dashicons-admin-site-alt3"></i>
                                                            <span>Sustainability</span>
                                                        </div>
                                                        <p class="spec-text"><?php echo esc_html($stadium['sustainability']); ?></p>
                                                    </div>
                                                    <div class="spec-card">
                                                        <div class="spec-header">
                                                            <i class="dashicons dashicons-rss"></i>
                                                            <span>Connectivity</span>
                                                        </div>
                                                        <p class="spec-text"><?php echo esc_html($stadium['connectivity']); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="stadium-capacity-badge">
                                <span class="cap-label">Capacity</span>
                                <span class="cap-value"><?php echo esc_html($stadium['capacity']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
