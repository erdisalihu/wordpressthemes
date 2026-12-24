<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="topbar"><div class="container d-flex justify-content-between"><span>AutoDrive · Veturat që kërkon</span><span>Kontakti: info@autodrive.com</span></div></div>
  <nav class="navbar navbar-expand-lg navbar-dark"><div class="container">
    <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">Auto<span>Drive</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Hap menunë"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'navbar-nav ms-auto align-items-lg-center','fallback_cb'=>'autodrive_fallback_menu')); ?>
      <form class="d-flex ms-lg-3 mt-3 mt-lg-0" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input class="form-control me-2" type="search" name="s" placeholder="Kërko..." value="<?php echo esc_attr(get_search_query()); ?>">
        <button class="btn-ad" type="submit" aria-label="Kërko">⌕</button>
      </form>
    </div>
  </div></nav>
</header>
<?php
function autodrive_fallback_menu(){ echo '<ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="'.esc_url(home_url('/')).'">Home</a></li><li class="nav-item"><a class="nav-link" href="'.esc_url(get_post_type_archive_link('car')).'">Vetura</a></li><li class="nav-item"><a class="nav-link" href="'.esc_url(home_url('/about')).'">Rreth nesh</a></li><li class="nav-item"><a class="nav-link" href="'.esc_url(home_url('/contact')).'">Kontakt</a></li></ul>'; }
?>
