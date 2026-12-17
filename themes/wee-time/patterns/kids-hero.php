<?php
/**
 * Title: Kids Corner: opening
 * Slug: wee-time/kids-hero
 * Categories: featured
 * Description: Sky-blue opening with Abtuvi and the three promises. Everything comes from this site, so Kids Corner's strict privacy headers still hold.
 */
$img = get_theme_file_uri( 'assets/img/' );
?>
<!-- wp:html -->
<section class="wt-kidhero">
	<div class="wt-kidhero__text">
		<p class="wt-kid-eyebrow"><span aria-hidden="true">&#9733;</span> Hi, curious kid!</p>
		<h1 class="wt-kid-display">Pick a doorway. <span>Go see what&rsquo;s inside.</span></h1>
		<p>Games, coloring, printables and The Adventures of Abtuvi, about growing, learning and finding your way.</p>
		<p class="wt-pills"><span>No ads</span><span>Made for kids</span><span>Grown-up membership</span></p>
	</div>
	<div class="wt-kidhero__art">
		<img src="<?php echo esc_url( $img . 'adventures-banner.webp' ); ?>" width="1280" height="369" alt="The Adventures of Abtuvi">
		<img class="wt-kidhero__abtuvi" src="<?php echo esc_url( $img . 'abtuvi-character.webp' ); ?>" width="716" height="808" alt="">
	</div>
</section>
<!-- /wp:html -->
