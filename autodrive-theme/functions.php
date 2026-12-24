<?php
if (!defined('ABSPATH')) exit;

function autodrive_setup() {
    load_theme_textdomain('autodrive', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>70,'width'=>220,'flex-height'=>true,'flex-width'=>true));
    register_nav_menus(array('primary'=>__('Menu kryesor','autodrive')));
}
add_action('after_setup_theme','autodrive_setup');

function autodrive_assets() {
    wp_enqueue_style('bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',array(),'5.3.3');
    wp_enqueue_style('autodrive-style',get_stylesheet_uri(),array('bootstrap'),'1.0.0');
    wp_enqueue_script('bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',array(),'5.3.3',true);
    wp_enqueue_script('autodrive-js',get_template_directory_uri().'/assets/js/theme.js',array(),'1.0.0',true);
}
add_action('wp_enqueue_scripts','autodrive_assets');

function autodrive_widgets_init() {
    register_sidebar(array(
        'name'=>__('Sidebar kryesor','autodrive'),
        'id'=>'main-sidebar',
        'description'=>__('Widget-et shfaqen në anën e faqeve dhe artikujve.','autodrive'),
        'before_widget'=>'<section id="%1$s" class="widget %2$s">',
        'after_widget'=>'</section>',
        'before_title'=>'<h3 class="widget-title">',
        'after_title'=>'</h3>'
    ));
}
add_action('widgets_init','autodrive_widgets_init');

/* Lloji i përmbajtjes: Veturat */
function autodrive_register_car_type() {
    $labels = array('name'=>'Vetura','singular_name'=>'Vetura','add_new'=>'Shto veturë','add_new_item'=>'Shto veturë të re','edit_item'=>'Ndrysho veturën','all_items'=>'Të gjitha veturat');
    register_post_type('car',array(
        'labels'=>$labels,'public'=>true,'has_archive'=>true,'menu_icon'=>'dashicons-car',
        'rewrite'=>array('slug'=>'veturat'),'supports'=>array('title','editor','thumbnail','excerpt'),
        'show_in_rest'=>true
    ));
}
add_action('init','autodrive_register_car_type');

function autodrive_car_meta_box() {
    add_meta_box('autodrive_car_details','Detajet e veturës','autodrive_car_meta_html','car','normal','high');
}
add_action('add_meta_boxes','autodrive_car_meta_box');

function autodrive_car_meta_html($post) {
    wp_nonce_field('autodrive_save_car','autodrive_car_nonce');
    $price=get_post_meta($post->ID,'_ad_price',true);
    $year=get_post_meta($post->ID,'_ad_year',true);
    $fuel=get_post_meta($post->ID,'_ad_fuel',true);
    $trans=get_post_meta($post->ID,'_ad_transmission',true);
    ?>
    <p><label for="ad_price">Çmimi (p.sh. 18500 €)</label><br><input class="widefat" id="ad_price" name="ad_price" value="<?php echo esc_attr($price); ?>"></p>
    <p><label for="ad_year">Viti</label><br><input class="widefat" id="ad_year" name="ad_year" type="number" value="<?php echo esc_attr($year); ?>"></p>
    <p><label for="ad_fuel">Karburanti</label><br><input class="widefat" id="ad_fuel" name="ad_fuel" value="<?php echo esc_attr($fuel); ?>" placeholder="Benzinë, Dizel, Hybrid..."></p>
    <p><label for="ad_transmission">Transmisioni</label><br><input class="widefat" id="ad_transmission" name="ad_transmission" value="<?php echo esc_attr($trans); ?>" placeholder="Automatik / Manual"></p>
    <?php
}
function autodrive_save_car_meta($post_id) {
    if (!isset($_POST['autodrive_car_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['autodrive_car_nonce'])),'autodrive_save_car')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post',$post_id)) return;
    foreach(array('price'=>'ad_price','year'=>'ad_year','fuel'=>'ad_fuel','transmission'=>'ad_transmission') as $key=>$field) {
        if(isset($_POST[$field])) update_post_meta($post_id,'_ad_'.$key,sanitize_text_field(wp_unslash($_POST[$field])));
    }
}
add_action('save_post_car','autodrive_save_car_meta');

function autodrive_car_search() {
    $brand = isset($_GET['car_search']) ? sanitize_text_field(wp_unslash($_GET['car_search'])) : '';
    $args = array('post_type'=>'car','posts_per_page'=>12,'s'=>$brand);
    return new WP_Query($args);
}
