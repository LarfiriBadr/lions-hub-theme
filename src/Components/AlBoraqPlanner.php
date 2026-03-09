<?php
namespace RTM2030\Components;

class AlBoraqPlanner {
    public static function render() {
        ?>
        <section class="rtm-alboraq-planner section-padding">
            <div class="container">
                <div class="section-header text-center">
                    <h2 class="section-title">Al Boraq Travel Planner</h2>
                    <p class="section-subtitle">Seamless high-speed travel between 2030 Host Cities</p>
                </div>

                <div class="alboraq-map-container">
                    <div class="route-line"></div>
                    
                    <div class="route-nodes">
                        <!-- Tangier Node -->
                        <div class="city-node" data-city="Tangier">
                            <div class="node-dot"></div>
                            <span class="node-label">Tangier</span>
                        </div>

                        <!-- Segment: Tangier to Rabat -->
                        <div class="route-segment" data-from="Tangier" data-to="Rabat">
                            <div class="travel-time">
                                <i class="dashicons dashicons-performance"></i>
                                <span>1h 20m</span>
                            </div>
                        </div>

                        <!-- Rabat Node -->
                        <div class="city-node" data-city="Rabat">
                            <div class="node-dot"></div>
                            <span class="node-label">Rabat</span>
                        </div>

                        <!-- Segment: Rabat to Casablanca -->
                        <div class="route-segment" data-from="Rabat" data-to="Casablanca">
                            <div class="travel-time">
                                <i class="dashicons dashicons-performance"></i>
                                <span>50m</span>
                            </div>
                        </div>

                        <!-- Casablanca Node -->
                        <div class="city-node" data-city="Casablanca">
                            <div class="node-dot"></div>
                            <span class="node-label">Casablanca</span>
                        </div>
                    </div>
                </div>

                <div class="alboraq-footer text-center">
                    <p class="total-info">Tangier to Casablanca in just <strong>2h 10m</strong></p>
                </div>
            </div>
        </section>
        <?php
    }
}
