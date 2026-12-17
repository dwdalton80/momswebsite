<?php
/**
 * Title: Site header
 * Slug: wee-time/header
 * Inserter: no
 * Description: Logo, the two sides of the site, and the main button. Kids Corner pages get their own colors and button from site CSS (body class wt-kids).
 */
$img  = get_theme_file_uri( 'assets/img/' );
$join = function_exists( 'wt_join_url' ) ? wt_join_url() : home_url( '/membership-levels/' );
?>
<!-- wp:html -->
<div class="wt-header">
	<a class="wt-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Wee Time, Me Time home">
		<img class="wt-brand__logo" src="<?php echo esc_url( $img . 'logo-transparent.webp' ); ?>" width="280" height="98" alt="Wee Time, Me Time">
		<img class="wt-brand__mark" src="<?php echo esc_url( $img . 'abtuvi-circle.webp' ); ?>" width="44" height="44" alt="">
	</a>
	<nav class="wt-switch" aria-label="Site sections">
		<a class="wt-switch__mom" href="<?php echo esc_url( home_url( '/moms/' ) ); ?>"><span aria-hidden="true"></span>For Moms</a>
		<a class="wt-switch__kid" href="<?php echo esc_url( home_url( '/kids-corner/' ) ); ?>"><span aria-hidden="true"></span>Kids Corner</a>
	</nav>
	<a class="wt-cta wt-cta--mom" href="<?php echo esc_url( home_url( '/moms/' ) ); ?>">Find your stage <span aria-hidden="true">&rarr;</span></a>
	<a class="wt-cta wt-cta--kid" href="<?php echo esc_url( $join ); ?>" data-wt-grownup>For grown-ups</a>
</div>
<!-- /wp:html -->
