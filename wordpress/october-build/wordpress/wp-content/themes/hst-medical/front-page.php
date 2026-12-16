<?php
/**
 * Home: static banner (no carousel), trust strip (genuine / rating / Kowa), current promotion, shop by health
 * goal, bestsellers, awards, pain-relief row + TV commercial, cough & cold row, brands, company band, health notes.
 * Words: Appearance > Customize > Home page. Facts (promotion, awards, rating, Bestsellers, TV commercial):
 * Customize > HST Medical: shop facts (HST Medical Core plugin). Products: WP EasyCart > Products.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
$hst_has  = hst_has_catalogue();
$hst_cat  = $hst_has ? hst_catalogue() : null;
$hst_site = function_exists( 'hst_site' ) ? hst_site() : array();
$hst_arr  = hst_icon( 'arrow' );
$hst_balm = $hst_has ? hst_product( hst_mod( 'hst_banner_product' ) ) : null;
$hst_tvp  = ( $hst_has && ! empty( $hst_site['tvc']['product'] ) ) ? hst_product( $hst_site['tvc']['product'] ) : null;
$hst_img  = function ( $slug, $thumb = true ) {
	$p = hst_product( $slug );
	return $p ? hst_product_img( $p['image'], $thumb ) : '';
};
$hst_zh   = function ( $text ) {
	return ' <span class="h-zh" lang="zh-Hans">' . esc_html( $text ) . '</span>';
};
?>
<main id="main">
<div class="wrap">

<section class="banner" aria-labelledby="h1">
  <div class="banner-main">
    <div class="banner-copy">
      <h1 id="h1"><?php echo esc_html( hst_mod( 'hst_banner_heading' ) ); ?></h1>
      <p><?php echo esc_html( hst_mod( 'hst_banner_text' ) ); ?></p>
      <div class="banner-ctas">
        <a class="btn btn-primary btn-lg" href="<?php echo esc_url( hst_link_shelf( hst_mod( 'hst_banner_range' ) ) ); ?>"><?php echo esc_html( hst_mod( 'hst_banner_button' ) ); ?> <?php echo hst_icon( 'arrow' ); // phpcs:ignore ?></a>
        <a class="btn btn-outline btn-lg" href="<?php echo esc_url( hst_link_store() ); ?>"><?php esc_html_e( 'All products', 'hst-medical' ); ?></a>
      </div>
    </div>
    <?php if ( $hst_balm ) : ?>
    <a class="banner-pack" href="<?php echo esc_url( hst_product_url( $hst_balm['slug'] ) ); ?>">
      <img src="<?php echo esc_url( hst_product_img( $hst_balm['image'], false ) ); ?>" alt="<?php echo esc_attr( $hst_balm['name'] ); ?>" width="536" height="536" fetchpriority="high" decoding="async">
      <span class="tag"><b><?php echo esc_html( trim( $hst_balm['name'] . ' ' . hst_short_size( $hst_balm['size'] ) ) ); ?></b><?php echo esc_html( hst_money( $hst_balm['price'] ) ); ?></span>
    </a>
    <?php endif; ?>
  </div>
  <?php if ( $hst_has ) : ?>
  <a class="banner-side side-cough" href="<?php echo esc_url( hst_link_shelf( 'cough-cold-flu' ) ); ?>">
    <span class="side-copy"><b><?php esc_html_e( 'Cough, cold & flu', 'hst-medical' ); ?></b><span><?php esc_html_e( 'Herbal lozenges, syrups and inhalers, from sore throat to blocked nose.', 'hst-medical' ); ?></span><span class="more"><?php esc_html_e( 'Shop now', 'hst-medical' ); ?> <?php echo $hst_arr; // phpcs:ignore ?></span></span>
    <img src="<?php echo esc_url( $hst_img( 'alievaid-herbal-drops' ) ); ?>" alt="" width="200" height="200" loading="lazy" decoding="async">
  </a>
  <a class="banner-side side-kids" href="<?php echo esc_url( hst_link_shelf( 'kids' ) ); ?>">
    <span class="side-copy"><b><?php esc_html_e( 'Zoo-Vite® for kids', 'hst-medical' ); ?></b><span><?php esc_html_e( 'Multivitamin gummies and jelly sticks children ask for.', 'hst-medical' ); ?></span><span class="more"><?php esc_html_e( 'Shop now', 'hst-medical' ); ?> <?php echo $hst_arr; // phpcs:ignore ?></span></span>
    <img src="<?php echo esc_url( $hst_img( 'zoo-vite-multivitamin-gummies' ) ); ?>" alt="" width="200" height="200" loading="lazy" decoding="async">
  </a>
  <?php endif; ?>
</section>

<?php if ( $hst_site ) : ?>
<section class="trust" aria-label="<?php esc_attr_e( 'Why buy direct', 'hst-medical' ); ?>">
  <div class="trust-item trust-genuine">
    <?php echo hst_icon( 'shield' ); // phpcs:ignore ?>
    <div>
      <b><?php echo esc_html( hst_mod( 'hst_trust_heading' ) ); ?></b>
      <p class="trust-langs">
        <?php
        $hst_langs = trim( (string) hst_mod( 'hst_trust_langs' ) );
        if ( '' !== $hst_langs ) {
            foreach ( preg_split( '/\R+/', $hst_langs ) as $hst_l ) {
                echo '<span>' . esc_html( trim( $hst_l ) ) . '</span> ';
            }
        } else {
            foreach ( (array) ( $hst_site['authentic'] ?? array() ) as $hst_l ) {
                echo '<span lang="' . esc_attr( $hst_l[0] ) . '">' . esc_html( $hst_l[1] ) . '</span> ';
            }
        }
        ?>
      </p>
    </div>
  </div>
  <?php if ( ! empty( $hst_site['rating'] ) ) : $hst_r = $hst_site['rating']; ?>
  <a class="trust-item trust-rating" href="<?php echo esc_url( $hst_r['url'] ); ?>" rel="noopener nofollow">
    <span class="stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: score */ __( 'Rated %s out of 5', 'hst-medical' ), $hst_r['score'] ) ); ?>"><?php echo str_repeat( '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.8 2.8 5.9 6.4.8-4.7 4.4 1.2 6.3L12 17.1l-5.7 3.1 1.2-6.3-4.7-4.4 6.4-.8z"/></svg>', 5 ); // phpcs:ignore ?></span>
    <div><b><?php echo esc_html( $hst_r['score'] . ' ' . sprintf( /* translators: %s: Google */ __( 'on %s', 'hst-medical' ), $hst_r['source'] ) ); ?></b><p><?php echo esc_html( sprintf( /* translators: 1: label, 2: verifier */ __( '%1$s, verified by %2$s', 'hst-medical' ), $hst_r['label'], $hst_r['verified_by'] ) ); ?></p></div>
  </a>
  <?php endif; ?>
  <a class="trust-item" href="<?php echo esc_url( hst_url( 'about/' ) ); ?>">
    <?php echo hst_icon( 'store' ); // phpcs:ignore ?>
    <div><b><?php echo esc_html( hst_mod( 'hst_kowa_heading' ) ); ?></b><p><?php echo esc_html( hst_mod( 'hst_kowa_text' ) ); ?></p></div>
  </a>
</section>

	<?php if ( ! empty( $hst_site['promo']['active'] ) ) : $hst_p = $hst_site['promo']; ?>
<section class="promo<?php echo ( ! empty( $hst_p['image_id'] ) || ! empty( $hst_p['banner'] ) ) ? ' has-banner' : ''; ?>" aria-labelledby="h-promo">
		<?php if ( ! empty( $hst_p['image_id'] ) || ! empty( $hst_p['banner'] ) ) : ?>
  <a class="promo-img" href="<?php echo esc_url( hst_link_store() ); ?>" tabindex="-1" aria-hidden="true"><?php echo hst_site_image( (int) $hst_p['image_id'], $hst_p['banner'], 'large', array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(min-width: 900px) 560px, 100vw', 'width' => 1024, 'height' => 512 ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?></a>
		<?php endif; ?>
  <div class="promo-copy">
    <h2 id="h-promo"><?php echo esc_html( $hst_p['headline'] ); ?></h2>
    <p><?php echo esc_html( $hst_p['detail'] ); ?> <span class="small"><?php echo esc_html( $hst_p['terms'] ); ?></span></p>
  </div>
  <div class="promo-ctas">
    <a class="btn btn-primary" href="<?php echo esc_url( hst_link_store() ); ?>"><?php esc_html_e( 'Shop now', 'hst-medical' ); ?> <?php echo $hst_arr; // phpcs:ignore ?></a>
		<?php if ( ! empty( $hst_site['telegram'] ) ) : ?>
    <a class="promo-tg" href="<?php echo esc_url( $hst_site['telegram']['url'] ); ?>" rel="noopener"><?php echo hst_icon( 'send' ); // phpcs:ignore ?><?php echo esc_html( sprintf( /* translators: %s: Telegram handle */ __( 'Deals first on Telegram %s', 'hst-medical' ), $hst_site['telegram']['handle'] ) ); ?></a>
		<?php endif; ?>
  </div>
</section>
	<?php endif; ?>
<?php endif; ?>

<?php if ( $hst_has ) : ?>
<section class="sec" aria-labelledby="h-cats">
  <div class="sec-head"><div><h2 id="h-cats"><?php echo esc_html( hst_mod( 'hst_goals_heading' ) ); ?><?php echo hst_mod( 'hst_goals_zh' ) ? $hst_zh( hst_mod( 'hst_goals_zh' ) ) : ''; // phpcs:ignore ?></h2><p><?php echo esc_html( hst_mod( 'hst_goals_intro' ) ); ?></p></div></div>
  <?php echo hst_category_strip(); // phpcs:ignore ?>
</section>

<section class="sec" aria-labelledby="h-best">
  <div class="sec-head"><h2 id="h-best"><?php echo esc_html( hst_mod( 'hst_best_heading' ) ); ?><?php echo hst_mod( 'hst_best_zh' ) ? $hst_zh( hst_mod( 'hst_best_zh' ) ) : ''; // phpcs:ignore ?></h2><a class="sec-link" href="<?php echo esc_url( hst_link_store() ); ?>"><?php esc_html_e( 'View all', 'hst-medical' ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a></div>
  <?php echo hst_product_grid( array_filter( array_map( 'hst_product', ! empty( $hst_site['best_sellers'] ) ? $hst_site['best_sellers'] : $hst_cat['best_sellers'] ) ) ); // phpcs:ignore ?>
</section>

	<?php if ( ! empty( $hst_site['awards'] ) ) : ?>
<section class="sec" aria-labelledby="h-awards">
  <div class="sec-head"><div><h2 id="h-awards"><?php echo esc_html( hst_mod( 'hst_awards_heading' ) ); ?></h2><p><?php echo esc_html( hst_mod( 'hst_awards_intro' ) ); ?></p></div></div>
  <ul class="awards">
		<?php foreach ( $hst_site['awards'] as $hst_a ) : $hst_ap = $hst_a['product'] ? hst_product( $hst_a['product'] ) : null; ?>
    <li>
      <a href="<?php echo esc_url( $hst_ap ? hst_product_url( $hst_a['product'] ) : hst_url( 'about/' ) ); ?>">
        <span class="award-img"><?php
        /* translators: 1: award event, 2: product */
        $hst_alt = sprintf( __( '%1$s award for %2$s', 'hst-medical' ), $hst_a['event'], $hst_a['product_name'] );
        $hst_art = hst_site_image( (int) $hst_a['image_id'], $hst_a['image'], 'medium', array( 'alt' => $hst_alt, 'loading' => 'lazy', 'decoding' => 'async', 'width' => 300, 'height' => 300 ) );
        echo $hst_art ? $hst_art : ( $hst_ap ? '<img src="' . esc_url( hst_product_img( $hst_ap['image'] ) ) . '" alt="" width="200" height="200" loading="lazy" decoding="async">' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup
        ?></span>
        <span class="award-copy">
          <span class="award-event"><?php echo hst_icon( 'award' ); // phpcs:ignore ?><?php echo esc_html( $hst_a['event'] ); ?></span>
          <b><?php echo esc_html( 'Winner' === $hst_a['title'] ? __( 'Winner', 'hst-medical' ) : $hst_a['title'] ); ?></b>
          <?php if ( ! empty( $hst_a['award'] ) ) : ?><span class="award-name"><?php echo esc_html( $hst_a['award'] ); ?></span><?php endif; ?>
          <?php if ( $hst_a['product_name'] ) : ?><span class="award-product"><?php echo esc_html( $hst_a['product_name'] ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></span><?php endif; ?>
        </span>
      </a>
    </li>
		<?php endforeach; ?>
  </ul>
</section>
	<?php endif; ?>

<section class="sec" aria-labelledby="h-pain">
  <div class="sec-head"><div><h2 id="h-pain"><?php esc_html_e( 'Pain relief', 'hst-medical' ); ?></h2><p><?php echo esc_html( $hst_cat['guides']['pain-relief']['intro'] ); ?></p></div><a class="sec-link" href="<?php echo esc_url( hst_link_shelf( 'pain-relief' ) ); ?>"><?php esc_html_e( 'View all', 'hst-medical' ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a></div>
  <?php echo hst_product_grid( array_slice( hst_cat_products( 'pain-relief' ), 0, 4 ) ); // phpcs:ignore ?>
</section>

	<?php if ( ! empty( $hst_site['tvc'] ) && $hst_tvp ) : $hst_t = $hst_site['tvc']; ?>
<section class="sec tvc" aria-labelledby="h-tvc">
  <a class="tvc-play" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $hst_t['youtube'] ); ?>" data-yt="<?php echo esc_attr( $hst_t['youtube'] ); ?>" data-yt-title="<?php echo esc_attr( $hst_t['title'] ); ?>">
    <img src="<?php echo esc_url( hst_product_img( $hst_tvp['image'], false ) ); ?>" alt="" width="536" height="536" loading="lazy" decoding="async">
    <span class="tvc-btn"><?php echo hst_icon( 'play' ); // phpcs:ignore ?><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'hst-medical' ), $hst_t['title'] ) ); ?></span></span>
  </a>
  <div class="tvc-copy">
    <p class="tvc-kicker"><?php esc_html_e( 'As seen on national TV', 'hst-medical' ); ?></p>
    <h2 id="h-tvc"><?php echo esc_html( $hst_tvp['name'] ); ?><?php echo function_exists( 'hst_zh' ) && hst_zh( $hst_tvp['slug'] ) ? $hst_zh( hst_zh( $hst_tvp['slug'] ) ) : ''; // phpcs:ignore ?></h2>
    <p><?php echo esc_html( ! empty( $hst_t['text'] ) ? $hst_t['text'] : $hst_t['title'] ); ?></p>
    <a class="btn btn-primary" href="<?php echo esc_url( hst_product_url( $hst_tvp['slug'] ) ); ?>"><?php esc_html_e( 'Shop now', 'hst-medical' ); ?> <?php echo $hst_arr; // phpcs:ignore ?></a>
  </div>
</section>
	<?php endif; ?>

<section class="sec" aria-labelledby="h-cough">
  <div class="sec-head"><div><h2 id="h-cough"><?php esc_html_e( 'Cough, cold & flu', 'hst-medical' ); ?></h2><p><?php echo esc_html( $hst_cat['guides']['cough-cold-flu']['intro'] ); ?></p></div><a class="sec-link" href="<?php echo esc_url( hst_link_shelf( 'cough-cold-flu' ) ); ?>"><?php esc_html_e( 'View all', 'hst-medical' ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a></div>
  <?php echo hst_product_grid( array_slice( hst_cat_products( 'cough-cold-flu' ), 0, 4 ) ); // phpcs:ignore ?>
</section>

<section class="sec" aria-labelledby="h-brands">
  <div class="sec-head"><h2 id="h-brands"><?php esc_html_e( 'Our brands', 'hst-medical' ); ?></h2><a class="sec-link" href="<?php echo esc_url( hst_url( 'brands/' ) ); ?>"><?php esc_html_e( 'About our brands', 'hst-medical' ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a></div>
  <ul class="brands">
    <?php
    $hst_brands = array(
        array( 'Rheuma-Salve®', __( 'Balm, crème, liniment, patch and Medi-Stick for aches and sprains.', 'hst-medical' ), 'pain-relief', 'rheuma-salve-creme' ),
        array( 'Heritage®', __( 'Premium traditional tonics in easy-to-take capsules.', 'hst-medical' ), 'immunity-energy', 'pearl-powder' ),
        array( 'HST Medical®', __( 'Supplements for joints, sleep, eyes, heart, liver and immunity.', 'hst-medical' ), 'bones-joints', 'flu-gard' ),
        array( 'Zoo-Vite®', __( 'Kids’ gummies and jelly sticks with characters they remember.', 'hst-medical' ), 'kids', 'zoo-vite-multivitamin-gummies' ),
    );
    foreach ( $hst_brands as $b ) :
        ?>
    <li><a href="<?php echo esc_url( hst_link_shelf( $b[2] ) ); ?>"><span class="brands-img"><img src="<?php echo esc_url( $hst_img( $b[3] ) ); ?>" alt="" width="160" height="160" loading="lazy" decoding="async"></span><span class="brands-copy"><b><?php echo esc_html( $b[0] ); ?></b><span><?php echo esc_html( $b[1] ); ?></span></span></a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>
</div>

<section class="company" aria-labelledby="h-co">
  <div class="wrap company-in">
    <div class="company-copy">
      <h2 id="h-co"><?php echo esc_html( hst_mod( 'hst_co_heading' ) ); ?></h2>
      <p><?php echo esc_html( hst_mod( 'hst_co_text' ) ); ?></p>
      <ul class="company-facts">
        <?php for ( $hst_i = 1; $hst_i <= 3; $hst_i++ ) : if ( '' === trim( hst_mod( "hst_co_fact_{$hst_i}_big" ) ) ) { continue; } ?>
        <li><b><?php echo esc_html( hst_mod( "hst_co_fact_{$hst_i}_big" ) ); ?></b><?php echo esc_html( hst_mod( "hst_co_fact_{$hst_i}" ) ); ?></li>
        <?php endfor; ?>
      </ul>
      <a class="btn btn-outline" href="<?php echo esc_url( hst_url( 'about/' ) ); ?>"><?php esc_html_e( 'About HST Medical', 'hst-medical' ); ?></a>
    </div>
    <div class="company-cards">
      <a class="company-card" href="<?php echo esc_url( hst_url( 'where-to-buy/' ) ); ?>"><?php echo hst_icon( 'pin' ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Where to buy', 'hst-medical' ); ?></b><?php esc_html_e( 'Guardian, Watsons, NHGP, Essentials Pharmacy and FairPrice Online.', 'hst-medical' ); ?></span><?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a>
      <a class="company-card" href="<?php echo esc_url( hst_url( 'resellers/' ) ); ?>"><?php echo hst_icon( 'store' ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Trade enquiries', 'hst-medical' ); ?></b><?php esc_html_e( 'Pharmacies, clinics and distributors: open a trade account.', 'hst-medical' ); ?></span><?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a>
      <?php if ( ! empty( $hst_site['telegram'] ) ) : ?>
      <a class="company-card" href="<?php echo esc_url( $hst_site['telegram']['url'] ); ?>" rel="noopener"><?php echo hst_icon( 'send' ); // phpcs:ignore ?><span><b><?php echo esc_html( sprintf( /* translators: %s: Telegram handle */ __( 'Follow %s', 'hst-medical' ), $hst_site['telegram']['handle'] ) ); ?></b><?php esc_html_e( 'Keep up with our deals on Telegram.', 'hst-medical' ); ?></span><?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if ( is_active_sidebar( 'home-extra' ) ) : ?>
<div class="wrap"><section class="sec home-extra" aria-label="<?php esc_attr_e( 'More from HST Medical', 'hst-medical' ); ?>"><?php dynamic_sidebar( 'home-extra' ); ?></section></div>
<?php endif; ?>

<?php
$hst_notes = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( $hst_notes->have_posts() ) :
	$hst_blog = (int) get_option( 'page_for_posts' );
	?>
<div class="wrap">
<section class="sec" aria-labelledby="h-notes">
  <div class="sec-head"><h2 id="h-notes"><?php echo esc_html( hst_mod( 'hst_notes_heading' ) ); ?></h2><a class="sec-link" href="<?php echo esc_url( $hst_blog ? get_permalink( $hst_blog ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'All articles', 'hst-medical' ); ?> <?php echo hst_icon( 'chevron' ); // phpcs:ignore ?></a></div>
  <div class="ngrid">
    <?php
    while ( $hst_notes->have_posts() ) :
        $hst_notes->the_post();
        get_template_part( 'template-parts/note-card' );
    endwhile;
    wp_reset_postdata();
    ?>
  </div>
</section>
</div>
<?php endif; ?>
</main>
<?php
get_footer();
