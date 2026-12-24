<?php get_header(); ?>
<section class="hero"><div class="container py-5"><div class="row align-items-center"><div class="col-lg-7">
  <p class="eyebrow fw-bold text-uppercase">Drive your dream</p><h1>Gjeje veturën <span>tënde ideale.</span></h1>
  <p class="lead my-4">Shfleto ofertat, krahaso modelet dhe gjej veturën që të përshtatet.</p>
  <a class="btn-ad d-inline-block" href="<?php echo esc_url(get_post_type_archive_link('car')); ?>">Shiko veturat →</a>
</div></div></div></section>
<main class="container site-main">
  <section class="panel mb-5"><h2 class="h4 section-title">Kërko veturën</h2>
    <form method="get" action="<?php echo esc_url(get_post_type_archive_link('car')); ?>" class="row g-3">
      <div class="col-md-9"><input class="form-control" name="car_search" placeholder="Shkruaj markën ose modelin..."></div>
      <div class="col-md-3"><button class="btn-ad w-100" type="submit">Kërko tani</button></div>
    </form>
  </section>
  <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="section-title mb-0">Veturat e fundit</h2><a href="<?php echo esc_url(get_post_type_archive_link('car')); ?>">Shiko të gjitha →</a></div>
  <div class="row g-4">
  <?php $cars=new WP_Query(array('post_type'=>'car','posts_per_page'=>6)); if($cars->have_posts()): while($cars->have_posts()):$cars->the_post(); get_template_part('template-parts/car-card'); endwhile; wp_reset_postdata(); else: ?>
    <div class="col-12"><div class="panel">Ende nuk ka vetura. Shto veturën e parë nga paneli WordPress: Veturat → Shto veturë.</div></div>
  <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
