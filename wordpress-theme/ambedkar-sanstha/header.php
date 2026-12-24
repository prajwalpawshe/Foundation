<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#14208c">
<script>try{document.documentElement.lang=sessionStorage.getItem('lang')==='mr'?'mr':'en'}catch(e){}</script>
<link rel="preload" href="<?php echo esc_url( get_theme_file_uri( 'fonts/baloo2-latin.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
<?php if ( is_front_page() ) : ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"NGO","name":"Dr. Babasaheb Ambedkar Samajik Sanstha","alternateName":"डॉ. बाबासाहेब आंबेडकर सामाजिक संस्था","foundingDate":"2024","telephone":"+917666511130","address":{"@type":"PostalAddress","streetAddress":"ACZ 236, Mata Ramabai Ambedkar Nagar, Sector 8B, Punjab Bhavan, CBD Belapur","addressLocality":"Navi Mumbai","addressRegion":"Maharashtra","postalCode":"400614","addressCountry":"IN"},"sameAs":["https://www.instagram.com/dr.babasaheb_sanstha_/"]}
</script>
<?php endif; ?>
</head>
<body <?php body_class(); ?> data-title-mr="<?php echo esc_attr( sanstha_title_mr() ); ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main" data-mr="मुख्य मजकुराकडे जा">Skip to main content</a>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-phone" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></symbol>
  <symbol id="i-insta" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></g><circle cx="17.3" cy="6.7" r="1.3" fill="currentColor"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 5-3 8.500-7 10-4-1.500-7-5-7-10V6zM9 12l2 2 4-4"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v14H4zM4 10.500h16M8 3.500V8M16 3.500V8"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7.500V12l3 2"/></symbol>
  <symbol id="i-book" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 6.500C10 5 7 4.500 3.500 4.500v14c3.500 0 6.500.5 8.500 2 2-1.500 5-2 8.500-2v-14C17 4.500 14 5 12 6.500zM12 6.500v14"/></symbol>
  <symbol id="i-leaf" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 19C4 10 9 4.500 20 4c.5 11-5 16-13 14.500M5 21c1-5 4-8.500 8.500-11"/></symbol>
  <symbol id="i-flame" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3c.5 4 5.500 6 5.500 11a5.500 5.500 0 0 1-11 0c0-2.500 1.500-4 2.500-5.500.5 1.500 1 2 2 2.500C11.500 8.500 11 6 12 3z"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M10 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM3 20c0-3.500 3-5.500 7-5.500s7 2 7 5.500M19 8v6M16 11h6"/></symbol>
  <symbol id="i-org" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 20V8l8-4 8 4v12M2.500 20h19M9 20v-5h6v5M8.500 10.500h1M14.500 10.500h1"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 20.500C5 15.500 3 12 3 8.700A4.700 4.700 0 0 1 12 6.800a4.700 4.700 0 0 1 9 1.900c0 3.300-2 6.800-9 11.800z"/></symbol>
  <symbol id="i-help" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.4-1 .9-1 1.700M12 16.800v.1"/></symbol>
</svg>

<div class="util">
  <div class="wrap">
    <a href="tel:+917666511130"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><span data-mr="७६६६५ १११३०">76665 11130</span></a>
    <span><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg><span data-mr="सी.बी.डी. बेलापूर, नवी मुंबई">CBD Belapur, Navi Mumbai</span></span>
    <a class="end" href="https://www.instagram.com/dr.babasaheb_sanstha_/" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-insta"/></svg><span data-mr="इन्स्टाग्राम">Instagram</span></a>
    <div class="lang" role="group" aria-label="Language / भाषा">
      <button type="button" data-lang="en" lang="en" aria-pressed="true">English</button>
      <button type="button" data-lang="mr" lang="mr" aria-pressed="false">मराठी</button>
    </div>
  </div>
</div>
<header class="top">
  <div class="wrap">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>" width="216" height="300" alt=""><span><span data-mr="डॉ. बाबासाहेब आंबेडकर">Dr. Babasaheb Ambedkar</span> <span data-mr="सामाजिक संस्था">Samajik Sanstha</span></span></a>
    <button class="menu" id="menu" type="button" aria-expanded="false" aria-controls="nav"><span class="bars" aria-hidden="true"></span><span data-mr="मेनू">Menu</span></button>
    <nav id="nav" aria-label="Main menu" data-mr-aria-label="मुख्य मेनू">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" data-mr="संस्थेविषयी">About</a>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#work" data-mr="उपक्रम">Our work</a>
      <a href="<?php echo esc_url( get_post_type_archive_link( 'sanstha_event' ) ); ?>"<?php sanstha_current( 'events' ); ?> data-mr="कार्यक्रम">Events</a>
      <a href="<?php echo esc_url( sanstha_blog_url() ); ?>"<?php sanstha_current( 'blog' ); ?> data-mr="ब्लॉग">Blog</a>
      <?php if ( sanstha_donors_url() ) : ?><a href="<?php echo esc_url( sanstha_donors_url() ); ?>"<?php sanstha_current( 'donors' ); ?> data-mr="देणगीदार">Donors</a><?php endif; ?>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#people" data-mr="पदाधिकारी">Office-bearers</a>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" data-mr="संपर्क">Contact</a>
      <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>#join" data-mr="सहभागी व्हा">Get involved</a>
    </nav>
  </div>
  <div class="progress" aria-hidden="true"></div>
</header>

