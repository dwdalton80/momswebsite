<?php
/**
 * Title: Site footer
 * Slug: wee-time/footer
 * Inserter: no
 * Description: Logo, a line, the way to the other side of the site, and the privacy promise.
 */
$img = get_theme_file_uri( 'assets/img/' );
?>
<!-- wp:html -->
<div class="wt-footer">
	<div class="wt-footer__top">
		<a class="wt-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Wee Time, Me Time home"><img class="wt-brand__logo" src="<?php echo esc_url( $img . 'logo-transparent.webp' ); ?>" width="200" height="70" alt="Wee Time, Me Time"></a>
		<p class="wt-footer__line wt-only-mom">A softer place for the everyday.</p>
		<p class="wt-footer__line wt-only-kid">Go play a little.</p>
		<a class="wt-footer__jump wt-only-mom" href="<?php echo esc_url( home_url( '/kids-corner/' ) ); ?>">Take me to Kids Corner <span aria-hidden="true">&rarr;</span></a>
		<a class="wt-footer__jump wt-only-kid" href="<?php echo esc_url( home_url( '/' ) ); ?>">For grown-ups <span aria-hidden="true">&rarr;</span></a>
	</div>
	<div class="wt-footer__bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Wee Time, Me Time</span>
		<span>Kids Corner collects nothing from children. Only a grown-up can make an account or pay.</span>
		<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy</a>
	</div>
</div>
<!-- /wp:html -->
