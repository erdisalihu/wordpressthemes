<?php get_header(); while(have_posts()):the_post(); ?>
<main class="container site-main"><div class="row g-4"><div class="col-lg-8"><article class="panel">
<?php if(has_post_thumbnail()) the_post_thumbnail('large',array('class'=>'img-fluid rounded w-100 mb-4')); ?>
<h1><?php the_title(); ?></h1><p class="car-price"><?php echo esc_html(get_post_meta(get_the_ID(),'_ad_price',true)); ?></p>
<div class="row g-2 mb-4"><?php foreach(array('Viti'=>'year','Karburanti'=>'fuel','Transmisioni'=>'transmission') as $label=>$key): ?><div class="col-sm-4"><div class="widget mb-0"><strong><?php echo esc_html($label); ?></strong><br><?php echo esc_html(get_post_meta(get_the_ID(),'_ad_'.$key,true) ?: '—'); ?></div></div><?php endforeach; ?></div>
<div class="entry-content"><?php the_content(); ?></div></article></div><aside class="col-lg-4"><?php get_sidebar(); ?></aside></div></main>
<?php endwhile; get_footer(); ?>
