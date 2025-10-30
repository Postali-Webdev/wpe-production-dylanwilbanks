<?php 
    
    $GLOBALS['font_primary'] = get_field('font_primary','options');
    $GLOBALS['font_secondary'] = get_field('font_secondary','options');

    if(get_field('font_H1','options') == 'primary') {
        $GLOBALS['font_H1'] = $GLOBALS['font_primary'];
    } else {
        $GLOBALS['font_H1'] = $GLOBALS['font_secondary'];
    }

    if(get_field('font_H2','options') == 'primary') {
        $GLOBALS['font_H2'] = $GLOBALS['font_primary'];
    } else {
        $GLOBALS['font_H2'] = $GLOBALS['font_secondary'];
    }

    if(get_field('font_H3','options') == 'primary') {
        $GLOBALS['font_H3'] = $GLOBALS['font_primary'];
    } else {
        $GLOBALS['font_H3'] = $GLOBALS['font_secondary'];
    }

    if(get_field('font_H4','options') == 'primary') {
        $GLOBALS['font_H4'] = $GLOBALS['font_primary'];
    } else {
        $GLOBALS['font_H4'] = $GLOBALS['font_secondary'];
    }

    if(get_field('font_paragraph','options') == 'primary') {
        $GLOBALS['font_paragraph'] = $GLOBALS['font_primary'];
    } else {
        $GLOBALS['font_paragraph'] = $GLOBALS['font_secondary'];
    }

    $body_font_color = get_field('body_font_color','options');
    $font_h2_color = get_field('h2_font_color','options');
    $font_h3_color = get_field('h3_font_color','options');
    $font_h4_color = get_field('h4_font_color','options');
    $color_primary_1 = get_field('color_primary_1','options');
    $color_primary_2 = get_field('color_primary_2','options');
    $color_secondary_1 = get_field('color_secondary_1','options');
    $color_secondary_2 = get_field('color_secondary_2','options');
    $color_page_bg = get_field('color_page_bg','options');
    
    // banner styles
    $color_banner_gradient = get_field('color_banner_gradient','options');
    $color_banner_gradient_opacity = get_field('color_banner_gradient_opacity','options');
    $color_banner_fonts = get_field('color_banner_fonts','options');
    
    // button styles
    $primary_button_style = get_field('primary_button_style','options');
    $primary_button_background_color = get_field('primary_button_background_color','options');
    $primary_button_text_color = get_field('primary_button_text_color','options');
    $primary_button_background_color_hover = get_field('primary_button_background_color_hover','options');
    $primary_button_text_color_hover = get_field('primary_button_text_color_hover','options');
    $primary_button_border_color = get_field('primary_button_border_color','options');
    $primary_button_border_weight = get_field('primary_button_border_weight','options');
    $primary_button_border_radius = get_field('primary_button_border_radius','options');

    $secondary_button_style = get_field('secondary_button_style','options');
    $secondary_button_background_color = get_field('secondary_button_background_color','options');
    $secondary_button_text_color = get_field('secondary_button_text_color','options');
    $secondary_button_background_color_hover = get_field('secondary_button_background_color_hover','options');
    $secondary_button_text_color_hover = get_field('secondary_button_text_color_hover','options');
    $secondary_button_border_color = get_field('secondary_button_border_color','options');
    $secondary_button_border_weight = get_field('secondary_button_border_weight','options');
    $secondary_button_border_radius = get_field('secondary_button_border_radius','options');

    // rgba value of primary color for gradient //
    list($r, $g, $b) = array_map(
        function ($c) {
          return hexdec(str_pad($c, 2, $c));
        },
        str_split(ltrim($color_banner_gradient, '#'), strlen($color_banner_gradient) > 4 ? 2 : 1)
      );

      // rgba value for header background when scrolled
      list($r2, $g2, $b2) = array_map(
        function ($c2) {
          return hexdec(str_pad($c2, 2, $c2));
        },
        str_split(ltrim($color_primary_1, '#'), strlen($color_primary_1) > 4 ? 2 : 1)
      );
?>

<style type="text/css">  
    /* global */
    .btn { color:<?php echo $color_primary_1; ?> }

    /* header */
    header { background:<?php echo $color_primary_1; ?> !important; }
    header.scrolled { background:<?php echo "rgba(" . $r2 . ", " . $g2 . ", " . $b2 . ",.95)"; ?> !important; }
    header #header-top #header-top_right #header-top_right_menu .menu li a { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:<?php echo $color_primary_2; ?>; }
    header #header-top #header-top_right #header-top_right_menu .menu li:hover a { color:#773E2C; }
    header #header-top #header-top_right #header-top_right_menu .menu li a::before { background:<?php echo $color_secondary_1; ?>; }
    header #header-top #header-top_right #header-top_right_menu .menu li.nav-contact a { background: <?php echo $color_primary_2; ?>; color:white; }
    header #header-top #header-top_right #header-top_right_menu .menu li.nav-contact a:hover { background: <?php echo $color_secondary_2; ?>; color: <?php echo $color_primary_1; ?>; }
    header #header-top #header-top_right #header-top_right_menu .menu li .sub-menu { background: <?php echo $color_secondary_1; ?>; }
    header #header-top #header-top_right .navbar-form-search .search-form-container.hdn .search-input-group .btn { background: <?php echo $color_secondary_1; ?>; }
    header .navbar-form-search .form-control { font-family: <?php echo $GLOBALS['font_paragraph']; ?>; }
    header .navbar-form-search .icon-search-icon:before { color: #121212 !important; }
    
    @media screen and (max-width:1024px) {
        header .navbar-form-search .icon-search-icon:before { color:#121212 }
        header #header-top_right_menu #menu-main-menu { background:<?php echo $color_primary_1; ?>; }
        header #header-top_right_menu #menu-main-menu.opened::before { background-color: rgba(240,240,235,.9); }
        header #header-top_right_menu #menu-main-menu li .accordion-toggle span { color: #121212; }
        header #header-top #header-top_right #header-top_right_menu .menu li .sub-menu { background: <?php echo $color_primary_1; ?>; }
        header #header-top_right_menu #menu-main-menu li .sub-menu .child-close { background:<?php echo $color_primary_2 ?>; color:white; }
    }

    /* body */
    .body-container { background:<?php echo $color_page_bg; ?> !important; }
    .body-container p { font-family: <?php echo $GLOBALS['font_paragraph']; ?>; color:<?php echo $body_font_color; ?>; }
    .body-container h1 { font-family: <?php echo $GLOBALS['font_H1']; ?> !important; color:<?php echo $body_font_color; ?>; }
    .body-container h2 { font-family: <?php echo $GLOBALS['font_H2']; ?>; color:<?php echo $font_h2_color; ?>; }
    .body-container h3 { font-family: <?php echo $GLOBALS['font_H3']; ?>; color:<?php echo $font_h3_color; ?>; }
    .body-container h4 { font-family: <?php echo $GLOBALS['font_H4']; ?>; color:<?php echo $font_h4_color; ?>; }
    .body-container ul li { font-family: <?php echo $GLOBALS['font_paragraph']; ?>; color:<?php echo $body_font_color; ?>; }
    .body-container .btn { font-weight: bold; text-transform:uppercase; font-size:14px; letter-spacing:2px; }

    <?php if ($secondary_button_style == 'bordered') { ?>
    .body-container .btn { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $secondary_button_background_color; ?>; border:<?php echo $secondary_button_border_weight; ?>px solid <?php echo $secondary_button_border_color; ?>; color:<?php echo $secondary_button_text_color; ?>; border-radius:<?php echo $secondary_button_border_radius; ?>px; box-sizing:border-box; }
    <?php } else { ?>
    .body-container .btn { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $secondary_button_background_color; ?>; color:<?php echo $secondary_button_text_color; ?>; box-sizing:border-box; }
    <?php } ?>

    <?php if ($secondary_button_style == 'bordered') { ?>
    .body-container .btn:hover { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $secondary_button_background_color_hover; ?>; border:<?php echo $secondary_button_border_weight; ?>px solid <?php echo $secondary_button_border_color; ?>; color:<?php echo $secondary_button_text_color_hover; ?> !important; border-radius:<?php echo $secondary_button_border_radius; ?>px; box-sizing:border-box; }
    <?php } else { ?>
    .body-container .btn:hover { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $secondary_button_background_color_hover; ?>; color:<?php echo $secondary_button_text_color_hover; ?> !important; box-sizing:border-box; }
    <?php } ?>

    /* blocks */
    .awards { background:<?php echo $color_secondary_1; ?> !important; }
    .banner .banner-gradient { background:linear-gradient(0deg, <?php echo "rgba(" . $r . ", " . $g . ", " . $b . ",1)"; ?> 0%, <?php echo "rgba(" . $r . ", " . $g . ", " . $b . ",.9)"; ?> 100%); opacity:.<?php echo $color_banner_gradient_opacity; ?> }
    .banner h1 { font-family: <?php echo $GLOBALS['font_H1']; ?> !important; color:<?php echo $color_banner_fonts; ?> !important; }
    .banner p { font-family: <?php echo $GLOBALS['font_primary']; ?>; } 
    .banner .column-50.result .result-main h3 { color:<?php echo $color_primary_2; ?>; }
    .banner .column-66.result .accordions_content p, .banner .column-50.result .accordions_content p { font-family: <?php echo $GLOBALS['font_secondary']; ?>; } 

    <?php if ($primary_button_style == 'bordered') { ?>
    .banner .btn { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $primary_button_background_color; ?>; border:<?php echo $primary_button_border_weight; ?>px solid <?php echo $primary_button_border_color; ?>; color:<?php echo $primary_button_text_color; ?>; border-radius:<?php echo $primary_button_border_radius; ?>px; box-sizing:border-box; }
    <?php } else { ?>
    .banner .btn { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $primary_button_background_color; ?>; color:<?php echo $primary_button_text_color; ?>; box-sizing:border-box; border:none; }
    <?php } ?>

    <?php if ($primary_button_style == 'bordered') { ?>
    .banner .btn:hover { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $primary_button_background_color_hover; ?>; border:<?php echo $primary_button_border_weight; ?>px solid <?php echo $primary_button_border_color; ?>; color:<?php echo $primary_button_text_color_hover; ?> !important; border-radius:<?php echo $primary_button_border_radius; ?>px; box-sizing:border-box; }
    <?php } else { ?>
    .banner .btn:hover { font-family: <?php echo $GLOBALS['font_primary']; ?>; background:<?php echo $primary_button_background_color_hover; ?>; color:<?php echo $primary_button_text_color_hover; ?> !important; box-sizing:border-box; border:none; }
    <?php } ?>
    
    /* banner contact block */
    .banner .contact-block-left .btn { font-family: <?php echo  $GLOBALS['font_primary']; ?>; } 
    .banner .contact-block-right p { font-family: <?php echo  $GLOBALS['font_primary']; ?>; } 
    .banner .main-contact .contact-block-right a:hover { color:<?php echo $color_primary_1; ?>; }

    /* sidebar */
    .sidebar-block .testimonial-block { background:<?php echo $color_secondary_1; ?> !important; }
    .sidebar-block .testimonial-block p { font-family:<?php echo $GLOBALS['font_primary']; ?>; }
    .sidebar-block .testimonial-block p.testimonial { font-family:<?php echo $GLOBALS['font_secondary']; ?>; }
    .sidebar-block .sidebar-spacer { border-bottom: 1px solid <?php echo $color_primary_2; ?>; }
    .sidebar-block .sidebar-header { color: white; background: <?php echo $color_secondary_2; ?>; font-family: <?php echo $GLOBALS['font_primary']; ?>; }
    .sidebar-block .result-block p.large { font-family:<?php echo $GLOBALS['font_primary']; ?>; }
    .sidebar-block #menu-practice-areas-menu li { border-bottom: 1px solid <?php echo $color_primary_2; ?>; }
    .sidebar-block #menu-practice-areas-menu li a { font-family:<?php echo $GLOBALS['font_primary']; ?>; color:<?php echo $body_font_color; ?>; }
    .sidebar-block #menu-practice-areas-menu li a:hover { font-weight:bold; }
    .sidebar-block .sidebar-more a { font-family:<?php echo $GLOBALS['font_primary']; ?>; color:<?php echo $body_font_color; ?>; }
    .sidebar-block .sidebar-more a:hover { color:<?php echo $color_primary_2; ?>; }
    .sidebar-block .sidebar-more:hover span { color:<?php echo $color_primary_2; ?>; }


    /* homepage */
    .home #hp-banner .subhead { font-family: <?php echo $GLOBALS['font_primary']; ?>; }

    /* blog landing */
    .blog article { background:white; }
    .blog article .meta-content .blog-date { color: <?php echo $color_primary_2; ?>; font-family: <?php echo $GLOBALS['font_primary']; ?>; }
    .blog article .meta-content h2 { color: <?php echo $color_primary_2; ?>; font-family: <?php echo $GLOBALS['font_primary']; ?>; }

    /* case results archive */
    .post-type-archive-results .banner .column-50.result .result-main { background: white; }
    .post-type-archive-results .banner .column-50.result .accordions { background: #773E2C; }

    /* contact form */
    .page-template-page-contact .gform_wrapper { background: #121212; }
    .page-template-page-contact .gform_wrapper input[type="submit"] { background: <?php echo $color_secondary_2; ?>; font-family: <?php echo $GLOBALS['font_primary']; ?>; color:white; }
    .page-template-page-contact .gform_wrapper input[type="submit"]:hover { background: white !important; color:#121212; }

    /* landing box */
    .post-type-archive-results .main-content .column-full .landing-box-container { background: <?php echo $color_secondary_1; ?>; }
    .post-type-archive-results .main-content .column-full .landing-box-container h3 { color: <?php echo $color_primary_2; ?> }
    .post-type-archive-results .main-content .column-full .landing-box-container .accordions { background: <?php echo $color_secondary_2; ?>; }
    .post-type-archive-results .main-content .column-full .landing-box-container .accordions .accordions_title p { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:white; }
    .post-type-archive-results .main-content .column-full .landing-box-container .accordions .accordions_title p span::after { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:white; }
    .post-type-archive-results .main-content .column-full .landing-box-container .accordions .accordions_content { background: <?php echo $color_secondary_2; ?>; }
    .post-type-archive-results .main-content .column-full .landing-box-container .accordions .accordions_content p { font-family: <?php echo $GLOBALS['font_secondary']; ?>; color:white; }

    .page-template-page-landing ul.landing-box li { background: <?php echo $color_secondary_1; ?>; }
    .page-template-page-landing ul.landing-box li a { font-family: <?php echo $GLOBALS['font_primary']; ?>; color: <?php echo $color_primary_2; ?>; }
    .page-template-page-landing ul.landing-box li .all-pages { font-family: <?php echo $GLOBALS['font_primary']; ?>; background: <?php echo $color_secondary_2; ?>; color:white; }
    .page-template-page-landing ul.landing-box li ul.children { font-family: <?php echo $GLOBALS['font_secondary']; ?>; background: <?php echo $color_secondary_2; ?>; }
    .page-template-page-landing ul.landing-box li ul.children li a { color:white; }

    .page-template-page-practice-area-navigational .landing-box-container .accordions .accordions_title p { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:white; }
    .page-template-page-practice-area-navigational .landing-box-container .accordions .accordions_content { background-color: <?php echo $color_secondary_2; ?>; }
    .page-template-page-practice-area-navigational .landing-box-container .accordions .accordions_content ul li {color: white; }
    .page-template-page-practice-area-navigational .landing-box-container .accordions .accordions_content ul li::marker {color: white; }
    .page-template-page-practice-area-navigational .landing-box-container .accordions .accordions_content ul li a { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:white; }

    /* testimonials block */
    #testimonial { background: <?php echo $color_primary_2; ?>; }
    #testimonial h2, #testimonial h3, #testimonial h4, #testimonial p { color: white; }
    #testimonial p.testimonial-callout { color: <?php echo $color_secondary_1; ?>; }

    /* pre-footer */
    #pre-footer { background: <?php echo $color_primary_1; ?>; }
    #pre-footer h2, #pre-footer h3, #pre-footer h4, #pre-footer p { color: <?php echo $color_primary_2; ?>; }

    /* footer */
    .footer { background:<?php echo $color_primary_1; ?> !important; } 
    .footer p, .footer ul li a { font-family: <?php echo $GLOBALS['font_primary']; ?>; }
    .footer p a:hover { color: <?php echo $color_primary_2; ?>; }
    .footer .menu #menu-footer-menu li a { color: <?php echo $color_primary_2; ?>; }
    .footer .menu #menu-footer-menu li a:hover { text-decoration:none; }
    .footer .container .columns a.social-link span { background-color: #773e2c !important; color:white; }
    .footer .container .columns a.social-link span:hover { background-color: #121212 !important; }
    .footer .footer-utility .utility a { font-family: <?php echo $GLOBALS['font_primary']; ?>; color:#121212; }
    .footer .footer-utility .utility a :hover { color: <?php echo $color_primary_2; ?>; }

    .pagination .nav-links a { 
        color: #121212; 
        background: none;
        font-family:"Red Hat Display", sans-serif;
    }
    .pagination .nav-links a.prev:hover::before, 
    .pagination .nav-links a.next:hover::before { 
        background: <?php echo $color_secondary_1; ?>; 
        color: #121212; }
    .pagination .nav-links a.prev::before, 
    .pagination .nav-links a.next::before {
        color: white;
        background: #121212;
    }
    .pagination .nav-links .page-numbers {
        color: #121212;
        font-family: "Red Hat Display", sans-serif;
        background:none;
    }
    .pagination .nav-links .page-numbers.current {
       font-weight:bold;
    }

    @media screen and (max-width:1024px) {
        header #header-top #header-top_right #header-top_menu .menu { background:<?php echo $color_primary_1; ?>; }
        header #header-top #header-top_right #header-top_menu .menu li:hover ul.sub-menu { background:<?php echo $color_secondary_1; ?>; }
    }

</style>