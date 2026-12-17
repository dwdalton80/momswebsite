<?php
/**
 * Title: Home: Kids Corner teaser
 * Slug: wee-time/home-kids
 * Categories: featured
 */
$img  = get_theme_file_uri( 'assets/img/' );
$kids = home_url( '/kids-corner/' );
$ages = array(
	'0-2'  => array( 'Ages 0–2', 'Little ones', 'sun' ),
	'3-5'  => array( 'Ages 3–5', 'Preschool', 'peach' ),
	'6-8'  => array( 'Ages 6–8', 'Big kids', 'lilac' ),
	'9-12' => array( 'Ages 9–12', 'Older kids', 'mint' ),
);
?>
<!-- wp:html -->
<section class="wt-kidsband">
	<div class="wt-kidsband__text">
		<p class="wt-kid-eyebrow"><span aria-hidden="true">&#9733;</span> Kids Corner</p>
		<h2 class="wt-kid-display">Pick a doorway. <span>Go see what&rsquo;s inside.</span></h2>
		<p>The Adventures of Abtuvi, coloring pages, printables and games, made for ages 0 to 12. No ads, and nothing collected from children.</p>
		<div class="wt-kid-doors">
			<?php foreach ( $ages as $slug => $a ) : ?>
			<a class="wt-kid-door wt-kid-door--<?php echo esc_attr( $a[2] ); ?>" href="<?php echo esc_url( add_query_arg( 'age', $slug, $kids ) ); ?>"><small><?php echo esc_html( $a[0] ); ?></small><b><?php echo esc_html( $a[1] ); ?></b></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="wt-kidsband__art"><img src="<?php echo esc_url( $img . 'abtuvi-character.webp' ); ?>" width="716" height="808" alt="Abtuvi the armadillo, smiling, with his backpack and yellow scarf" loading="lazy"></div>
</section>
<!-- /wp:html -->
