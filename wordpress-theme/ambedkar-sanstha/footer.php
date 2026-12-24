<footer class="foot">
  <div class="wrap cols">
    <div class="who">
      <img src="<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>" width="216" height="300" alt="">
      <div><strong data-mr="डॉ. बाबासाहेब आंबेडकर सामाजिक संस्था">Dr. Babasaheb Ambedkar Samajik Sanstha</strong><p data-mr="वारसा विचारांचा">A legacy of ideas</p><p data-mr="नोंदणी क्रमांक: पुणे/०००१४९५/२०२४">Registration no: Pune/0001495/2024</p></div>
    </div>
    <nav aria-label="Footer menu" data-mr-aria-label="तळटीप मेनू">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" data-mr="संस्थेविषयी">About</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#notebooks" data-mr="मोफत वह्या वाटप">Free notebooks</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#trees" data-mr="वृक्षारोपण">Tree plantation</a><a href="<?php echo esc_url( get_post_type_archive_link( 'sanstha_event' ) ); ?>" data-mr="कार्यक्रम">Events</a><a href="<?php echo esc_url( sanstha_blog_url() ); ?>" data-mr="ब्लॉग">Blog</a><?php if ( sanstha_donors_url() ) : ?><a href="<?php echo esc_url( sanstha_donors_url() ); ?>" data-mr="देणगीदार">Donors</a><?php endif; ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>#people" data-mr="पदाधिकारी">Office-bearers</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#join" data-mr="सहभागी व्हा">Get involved</a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" data-mr="संपर्क">Contact</a>
    </nav>
    <div class="reach">
      <a href="tel:+917666511130"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><span data-mr="७६६६५ १११३०">76665 11130</span></a>
      <a href="https://www.instagram.com/dr.babasaheb_sanstha_/" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-insta"/></svg><span data-mr="इन्स्टाग्राम">Instagram</span></a>
    </div>
  </div>
</footer>

<div class="dock" id="dock"><a href="tel:+917666511130"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><span data-mr="फोन करा">Call us</span></a><a href="<?php echo esc_url( home_url( '/' ) ); ?>#join" data-mr="सहभागी व्हा">Get involved</a></div>

<dialog id="poster" aria-label="Event poster" data-mr-aria-label="कार्यक्रमाचे पोस्टर">
  <form method="dialog"><button class="btn" data-mr="बंद करा">Close</button></form>
  <img alt="Event poster" data-mr-alt="कार्यक्रमाचे पोस्टर">
</dialog>
<?php wp_footer(); ?>
</body>
</html>
