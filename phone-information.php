<?php

/*
Plugin Name: Phone Specification Database
Plugin URI: https://github.com/mcdavish
Description: A Phone specification database.
Version: 1.0
Author: David Musk
Author URI: https://github.com/mcdavish
Text Domain: phone-specification-database
*/


/* Activation, Deactivation and Uninstall */

require_once(plugin_dir_path(__FILE__) . 'includes/classes/init.php');
require_once(plugin_dir_path(__FILE__) . 'includes/classes/gsmarena.php');

register_activation_hook(__FILE__, array('init', 'on_activate'));

register_deactivation_hook(__FILE__, array('init', 'on_deactivate'));


wp_enqueue_style('font-awesome', "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css");
wp_enqueue_style('psid_page', plugin_dir_url(__FILE__) . 'includes/css/aps-styles.css');
wp_enqueue_style('fancybox_style', plugin_dir_url(__FILE__) . 'includes/css/fancybox.min.css');
wp_register_script('jquery', plugin_dir_url(__FILE__) . 'includes/js/jquery.min.js');
wp_enqueue_script('jquery');

// ADD FANCYBOX SCRIPT
add_action('wp_enqueue_scripts', 'add_fancybox_script');
function add_fancybox_script()
{
    if (is_single()) { // LOAD ONLY FOR SINGLE POSTS
        $add_script = 'jQuery(document).ready(function($){ 
           $("[data-fancybox]", {
    closeButton: "top",
    Image: {
        zoom: true,
    },

    on: {
        initLayout: (fancybox) => {
            // Create top bar
            const top = document.createElement("div");
            top.classList.add("fancybox__top");

            // Create counter
            const counter = document.createElement("div");
            counter.classList.add("fancybox__counter");
            top.appendChild(counter);
            fancybox.$counter = counter;

            fancybox.$backdrop.after(top);
        },
        "initCarousel Carousel.change": (fancybox) => {
            // Update counter
            fancybox.$counter.innerHTML = `${fancybox.Carousel.page + 1} / ${
                fancybox.Carousel.pages.length
            }`;
        },
    },
});
        });';
        wp_enqueue_script('fancybox-script', plugin_dir_url(__FILE__) . 'includes/js/fancybox.umd.js', array(),  '',true);
        wp_add_inline_script('fancybox-script', $add_script, 'after');
    }
}

// ENQUEUE CSS TO FOOTER
function fancy_footer_styles()
{
    if (is_single()) {
        wp_enqueue_style('fancybox-style', plugin_dir_url(__FILE__) . 'includes/css/fancybox.min.css');
    }
}



add_action('get_footer', 'fancy_footer_styles');

function psid_options() {

	if (!current_user_can('manage_options')) { wp_die(__('You do not have sufficient permissions to access this page.', 'this-day-in-history')); }

	?>
	<div class="wrap">
		<h2><?php _e('Phone Information Database Options', 'phone-specification-database'); ?></h2>
		<form action="options.php" method="post">
			<?php settings_fields('psid_options'); ?>
			<?php do_settings_sections('psid'); ?>
			<p class="submit"><input name="Submit" type="submit" class="button-primary" value="<?php esc_attr_e('Save Changes', 'phone-specification-database'); ?>" /></p>
		</form>
	</div>
	<?php
}
function psid_options_menu() {

	add_options_page('Phone Information Database Options', 'Phone Information Database', 'manage_options', 'psid-settings', 'psid_options');
}

add_action('admin_menu', 'psid_options_menu');


/**
 * The [psid] shortcode.
 *
 * Accepts a title and will display a box.
 *
 * @param array $atts Shortcode attributes. Default empty.
 * @param string $content Shortcode content. Default null.
 * @param string $tag Shortcode tag (name). Default empty.
 * @return string Shortcode output.
 */
function phone_info_shortcode($atts = [], $content = null, $tag = '')
{

    // normalize attribute keys, lowercase
    $atts = array_change_key_case((array)$atts, CASE_LOWER);

    // override default attributes with user attributes
    $gsm_atts = shortcode_atts(
        array(
            'brand' => '',
            'slug' => '',
        ), $atts, $tag
    );
    $gsm = new gsmarena();
    $title = array();
    $brand = $gsm->getBrands()['data'];

    if (!empty($gsm_atts['brand']) && !empty($gsm_atts['slug'])) {
        foreach ($brand as $item):
            $title[] = $item['title'];
        endforeach;
        if (in_array($gsm_atts['brand'], $title)) {
            if (!empty($gsm_atts['slug'])) {

                $info = (object)$gsm->detail($gsm_atts['slug']);
                if ($info->status === 'success'):
                    $battery = 'N/A';
                    $processor = 'N/A';
                    $ram = 'N/A';
                    $storage = 'N/A';
                    $display = 'N/A';
                    $camera = 'N/A';
                if (property_exists( $info->data,'platform')){
                    $battery = !empty($info->data->battery)?str_replace(',',' ',$info->data->battery->type):'N/A';
                    $processor =!empty($info->data->platform)?str_replace(',',' ',$info->data->platform->chipset):'N/A';
                    $ram = !empty($info->data->memory)?str_replace(',',' ',$info->data->memory->internal):'N/A';
                    $storage =  !empty($info->data->memory)?str_replace(',',' ',$info->data->memory->internal):'N/A';
                    $cam = $info->data->{'main camera'};
                    if (property_exists($cam,'single')){
                        $camera = str_replace(',',' ',$cam->single);
                    }elseif (property_exists($cam,'features')){
                        $camera = str_replace(',',' ',$cam->features);
                    }else {
                        $camera = 'N/A';
                    }

                    $display = !empty($info->data->display)?str_replace(',',' ',$info->data->display->type):'N/A';

                }
                    $response = '   <section class="topics px-3 py-3 d-none" id="phonefullspec">
   
     <style>
    .entry-content .wp-block-post-content{
    margin:0 !important;
    padding:0 !important;
    }
   
</style>
 <div class="aps-container ">
            <div class="aps-row clearfix">
                <div class="aps-content aps-content-center">
                    <div class="aps-single-product" itemscope>
                        <h1 class="aps-main-title" id="mainTitle" itemprop="name"> ' . $info->title . '</h1>
                        <div class="aps-row">
                            <div class="aps-product-pic">
                                <div class="aps-main-image">
                                    <a data-fancybox="responsive" href="' . $info->img . '" id="phoneImgFancy">
                                        <img alt="" class="aps-image-zoom img-fluid img-thumbnail"
                                             data-src="" id="phoneImg" itemprop="image" src="' . $info->img . '" width="100"/>
                                    </a>
                                    <div class="aps-img-loader"><span class="aps-loader"></span></div>
                                </div>

                            </div>
                            <div class="aps-main-features">

                                <ul class="aps-features-list ">
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon">
                                            <i class="fa fa-microchip"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>Processor</strong>: '.$processor.'
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon">
                                             <i class="fa fa-memory"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>RAM</strong>:'.$ram.'
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon">
                                            <i class="fa fa-sd-card"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>Storage</strong>: '.$storage.'
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon">
                                            <i class="fas fa-desktop"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>Display</strong>: '.$display.'
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon">
                                             <i class="fa fa-camera"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>Camera</strong>: '.$camera.'
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="aps-feature-anim">
                                        <span class="aps-list-icon ">
                                            <i class="fas fa-battery-three-quarters"></i>
                                        </span>
                                            <div class="aps-feature-info">
                                                <strong>Battery</strong>: '.$battery.'
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="aps-tab-container">
                            <div class="aps-tab-content aps-flat-content" id="aps-specs">
                                <div class="aps-column">
                                    <h4 class="aps-tab-title" id="secondtitle">' . $info->title . ' SPECIFICATIONS</h4>
                                    <div id="ph-details">';

                    $response .= '

                                        <div class="aps-group">';
                                        foreach ($info->data as $key => $value) {
                                            $response .= '<h3 class="aps-group-title text-uppercase" >' . $key . '</h3>';
                                            foreach ($value as $id => $prop) {
                                                $response .= '     <div class="aps-specs-table">
                                             <div class="aps-specs-scroller">
                                                 <ul class="aps-specs-list">
                                                   <li>
                                                <div class="aps-attr-title text-capitalize" style=" text-transform: uppercase">
                                                    <strong class="aps-term aps-tooltip">';
                                                $response .= str_replace("_", " ", $id);
                                                $response .= '      </strong>
                                                    <span class="aps-tooltip-data bg-black">
                                                        <strong>';
                                                $response .= str_replace("_", " ", $id);
                                                $response .= '                     </strong> </span> </div>
                                                       <div class="aps-attr-value">
                                                           <span class="aps-1co text-capitalize" style=" text-transform: uppercase">';

                                                $response .= str_replace("_", " ", $prop);
                                                $response .= '                 </span>
                                                       </div>
                                                   </li></ul>
                                             </div>
                                        </div>';
                                            }

                                        }


                    $response .= '</div>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
      
</div>
</section>';
                endif;
                if (!is_null($content)) {
//        // secure output by executing the_content filter hook on $content
                    $response .= apply_filters('the_content', $content);
//
//        // run shortcode parser recursively
                    $response .= do_shortcode($content);
                }
            } else {
                $response = 'Please enter slug.';
            }
        } else {
            $response = 'Not found. check brands list for more information';
        }
    } else {
        $response = 'Please enter slug and brand.';
    }


    return $response;
}

//add_shortcode("phone", "phone_info");

//function wporg_shortcode( $atts = [], $content = null, $tag = '' ) {
//    // normalize attribute keys, lowercase
//    $atts = array_change_key_case( (array) $atts, CASE_LOWER );
//
//    // override default attributes with user attributes
//    $wporg_atts = shortcode_atts(
//        array(
//            'title' => 'WordPress.org',
//        ), $atts, $tag
//    );
//
//    // start box
//    $o = '<div class="wporg-box">';
//
//    // title
//    $o .= '<h2>' . esc_html__( $wporg_atts['title'], 'wporg' ) . '</h2>';
//
//    // enclosing tags
//    if ( ! is_null( $content ) ) {
//        // secure output by executing the_content filter hook on $content
//        $o .= apply_filters( 'the_content', $content );
//
//        // run shortcode parser recursively
//        $o .= do_shortcode( $content );
//    }
//
//    // end box
//    $o .= '</div>';
//
//    // return output
//    return $o;
//}

/**
 * Central location to create all shortcodes.
 */
function gsm_shortcodes_init()
{
    add_shortcode('psid', 'phone_info_shortcode');
}

add_action('init', 'gsm_shortcodes_init');




