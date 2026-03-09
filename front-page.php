<?php
/**
 * The template for displaying the front page
 *
 * @package RTM2030
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="cinematic-hero">
		<div class="hero-overlay"></div>
		<div class="container hero-content">
			<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.svg'); ?>"
				alt="Road to Morocco 2030 Logo" class="hero-logo"
				style="max-height: 200px; width: auto; margin: 0 auto 1.5rem auto; display: block; filter: drop-shadow(0 4px 15px rgba(0,0,0,0.6));" />
			<h1 style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(1px, 1px, 1px, 1px);">Road
				to Morocco 2030</h1>
			<p class="hero-subtitle">Uniting continents. Celebrating the beautiful game.</p>
			<?php
// Render Countdown JS Component inside Hero
\RTM2030\Components\Countdown::render();
?>
		</div>
	</div>

	<div class="container">
		<?php
// Render City Explorer Component
\RTM2030\Components\CityExplorer::render();

// Render Al Boraq Travel Planner
\RTM2030\Components\AlBoraqPlanner::render();

// Render Stadium Spotlight
\RTM2030\Components\StadiumSpotlight::render();

// Render Professional Quiz System
\RTM2030\Components\QuizEngine::render();
?>

		<div class="lions-hub section-padding">
			<h2 class="section-title">Lions Hub: Latest News</h2>
			<div class="news-grid grid-3col">
				<?php
$news_query = new WP_Query([
	'post_type' => 'rtm_ai_news',
	'posts_per_page' => 3,
]);

if ($news_query->have_posts()) {
	while ($news_query->have_posts()) {
		$news_query->the_post();
?>
				<article class="news-article">
					<?php if (has_post_thumbnail()): ?>
					<div class="news-thumb">
						<?php the_post_thumbnail('medium_large'); ?>
					</div>
					<?php
		else: ?>
					<div class="news-thumb">
						<img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=800&auto=format&fit=crop"
							alt="Football placeholder" />
					</div>
					<?php
		endif; ?>
					<div class="news-padding">
						<h3 class="news-title"><a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a></h3>
						<div class="news-excerpt">
							<?php the_excerpt(); ?>
						</div>
						<a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
					</div>
				</article>
				<?php
	}
	wp_reset_postdata();
}
else {
	echo '<p>No latest news generated yet.</p>';
}
?>
			</div>
		</div>

	</div>
</main>

<?php
get_footer();