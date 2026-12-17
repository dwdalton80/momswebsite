<?php
/**
 * Title: Home: find your stage
 * Slug: wee-time/home-stages
 * Categories: featured
 * Description: The cocoa band that links to each gear list on the For Moms page.
 */
$stages = array(
	'pregnancy'    => array( 'Pregnancy', 'Before baby' ),
	'hospital-bag' => array( 'Hospital bag', 'Pack it by week 36' ),
	'newborn'      => array( 'Newborn', '0 to 3 months' ),
	'infant'       => array( 'Infant', '3 to 12 months' ),
	'toddler'      => array( 'Toddler', '1 to 3 years' ),
	'shower-gifts' => array( 'Gift guide', 'Shower gifts under $50' ),
);
?>
<!-- wp:html -->
<section class="wt-band wt-band--cocoa">
	<div class="wt-band__text">
		<p class="wt-eyebrow">Start where you are</p>
		<h2 class="wt-display">Find what fits <em>this season.</em></h2>
		<p>Pick your stage and go straight to the list that matters right now: what to get, what's nice to have, and what you can skip.</p>
	</div>
	<div class="wt-stages">
		<?php $n = 0; foreach ( $stages as $id => $s ) : ++$n; ?>
		<a class="wt-stage" href="<?php echo esc_url( home_url( '/moms/#' . $id ) ); ?>"><i><?php echo esc_html( sprintf( '%02d', $n ) ); ?></i><span><b><?php echo esc_html( $s[0] ); ?></b><small><?php echo esc_html( $s[1] ); ?></small></span><span aria-hidden="true">&rsaquo;</span></a>
		<?php endforeach; ?>
		<a class="wt-btn wt-stages__all" href="<?php echo esc_url( home_url( '/moms/' ) ); ?>">See every gear list <span aria-hidden="true">&rarr;</span></a>
	</div>
</section>
<!-- /wp:html -->
