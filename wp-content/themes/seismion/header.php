<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <title><?php echo get_the_title();?> - Seismion Audio</title>
  <meta name="viewport" content="width=device-width" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <link href="<?php echo get_template_directory_uri(); ?>/css/seismion.css" rel="stylesheet" type="text/css">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header<?php if(!is_front_page()){ echo ' class="subpage"';}?>>
    <div class="header-container">
      <div class="branding">
        <a href="/">
          <?php if(is_front_page()){?>
          <img src="/wp-content/themes/seismion/images/logo-dark.png" alt="Seismion Audio" class="logo">
          <?php } ?>
          <?php if(!is_front_page()){?>
          <img src="/wp-content/themes/seismion/images/logo.png" alt="Seismion Audio" class="logo">
          <?php } ?>
        </a>
      </div>
      <div class="navigation desktop-only">
      <?php wp_nav_menu( array(
        'menu' => 'Header Menu',
        'menu_class' => 'header-nav',
        'container' => 'nav'
        )); ?>
      </div>
      <div class="hamburger mobile-only">
        <a class="nav-trigger inactive">
          <span class="top"></span>
          <span class="mid"></span>
          <span class="bot"></span>
        </a>
      </div>
    </div>
</header>