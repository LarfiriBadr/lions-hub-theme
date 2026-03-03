<?php
/**
 * The main template file
 *
 * @package RTM2030
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			echo '<h2>' . get_the_title() . '</h2>';
			the_content();
		endwhile;
	else :
		echo '<p>No content found</p>';
	endif;
	?>
	</div>
</main>

<?php
get_footer();
