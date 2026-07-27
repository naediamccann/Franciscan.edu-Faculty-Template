<?php

// Pull all functions files (from functions folder in this directory)
$roots_includes = array(
    '/functions/functions-addsearch.php',
    '/functions/functions-editor-addons.php',

    '/functions/shortcodes/shortcode-iacbe.php',
);
  
foreach($roots_includes as $file){
    if(!$filepath = locate_template($file)) {
      trigger_error("Error locating `$file` for inclusion!", E_USER_ERROR);
    }
  
    require_once $filepath;
}
unset($file, $filepath);

/*remove quickedit for all non-admins */
function remove_quick_edit( $actions ) {
    unset($actions['inline hide-if-no-js']);
    return $actions;
}
if ( !current_user_can('manage_options') ) {
    add_filter('page_row_actions','remove_quick_edit',10,1);
    add_filter('post_row_actions','remove_quick_edit',10,1);
}
/*remove oasis VC update button */
add_action('admin_head', 'hide_vc_publish_button');
 
function hide_vc_publish_button() { 
 echo '<style>
 
    div#vc_navbar #vc_button-update {
            display: none;
    }
 
    div#vc_navbar #wpb-save-post {
      display: none;
    }  
 </style>
';
}
/** Add meta boxes to custom post types - codepoetry
 * http://www.thecodepoetry.com/add-the7-meta-boxes-to-custom-post-types/
*/
function add_dt_metaboxes_custom( $pages ) {
      $pages[] = 'department';
      $pages[] = 'mec-events';
      $pages[] = 'dt_team';
      $pages[] = 'events';
	$pages[] = 'major'; // add each post type in new line
	return $pages;
}

add_filter( 'presscore_pages_with_basic_meta_boxes', 'add_dt_metaboxes_custom' );

/** Add tags to portfolio posts
 * https://gist.github.com/bigdigital/5aa522ee7c5f17c6d57c112888bbf602
*/
add_action( 'init', 'dt_register_taxonomy_for_object_type' );
function dt_register_taxonomy_for_object_type() {
	register_taxonomy_for_object_type( 'post_tag', 'dt_portfolio' );
};
//The7 add custom post types to microsite metaboxes https://gist.github.com/bigdigital/52ef920ba8a4d7f4f21ecc1d1b608d1f
function dt_add_CPT_to_microsite_metabox() {

	global $DT_META_BOXES;

	if ( $DT_META_BOXES ) {
        foreach($DT_META_BOXES  as $id => $metabox) {
	        if ( isset( $metabox['id'] ) && ( $metabox['id'] == 'dt_page_box-microsite' ) ||  ( $metabox['id'] == 'dt_page_box-microsite_logo' ) ) {
		        $DT_META_BOXES[$id]['pages'][] = 'my_custom_postytype';
		        break;
	        }
        }
	}
}

add_action( 'admin_init', 'dt_add_CPT_to_microsite_metabox', 30 );
//since The7 5.0.2 global log URL change
function my_custom_logo_url($url)
{
    return network_home_url();
}

add_filter('presscore_display_the_logo-url', 'my_custom_logo_url' ,  10, 1 );

//bigdigital multisite global URL logo change
function my_presscore_display_the_logo_url($url) {
	$url = network_home_url();
		if ( presscore_is_microsite() && ( $m_url = get_post_meta( $post->ID, '_dt_microsite_logo_link', true ) ) ) {
		$url = $m_url;
	}
	return $url;
}


//echo "567567";
 class Push_Menu_Walker extends Walker_Nav_Menu {
        /**
         * Start the element output.
         *
         * @param  string $output Passed by reference. Used to append additional content.
         * @param  object $item   Menu item data object.
         * @param  int $depth     Depth of menu item. May be used for padding.
         * @param  array $args    Additional strings.
         * @return void
         */
        function start_el( &$output, $item, $depth = 5, $args = array(), $id = 0 ) {
			
			//$urlval = $_SERVER['REQUEST_URI'];
			$urlval = $args->walker_arg;
			$wholeurl = $item->url;
			$clsurl = "";

			if($urlval=="/") 
			{
				
				//$urlc = home_url();	$urln = home_url()."/";
				
				$urlini = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://");
				$urlc = $urlini.$_SERVER['HTTP_HOST'];
				$urln = $urlini.$_SERVER['HTTP_HOST']."/"; 
				
				//if (strpos($wholeurl, $urlc) !== false) 
				if($urlc==$wholeurl || $urln==$wholeurl)
				{
					$clsurl = "mm-listitem_selected";
				}
				else
				{
					$clsurl = "";
				}
				
			} 
			else 
			{
				if (strpos($wholeurl, $urlval) !== false) 
				{
					$clsurl = "mm-listitem_selected";
				}
				else
				{
					$clsurl = "";
				}		
			}

            $output .= "<li class='menu_".$item->ID." ".$clsurl." '>";

            $attributes  = '';
            $title = $item->title;
            $desc = $item->description;
            $classes = $item->classes;
                    //["classes"] => array(8) {
                    //    [0]=> string(0) "" <-- THIS IS THE CUSTOM CLASS
                    //    [1]=> string(9) "menu-item" 
                     //   [2]=> string(24) "menu-item-type-post_type" 
                    //    [3]=> string(21) "menu-item-object-page" 
                     //   [4]=> string(17) "current-menu-item" 
                     //   [5]=> string(9) "page_item"
                     //   [6]=> string(12) "page-item-50"
                     //   [7]=> string(17) "current_page_item"
                   // }
            $font_awesome_class = ' class="fa fa-'. $classes[0] . '"';

            ! empty( $item->url )
                and $attributes .= ' href="'   . esc_attr( $item->url ) .'"';

            $title = apply_filters( 'the_title', $item->title, $item->ID );

            if (!empty ( $classes[0] )) : // If we have a custom class, add the H2 + icon
                    $item_output = $args->before
                        . "<a $attributes>"
                        .       $args->link_before
                        .       $title
                        . '</a> '
                        . '<h2>'
                        .       '<i ' . $font_awesome_class . '></i>'
                        .       $title
                        . '</h2>'
                        . $args->link_after
                        // . $description <-- Not needed for now...
                        . $args->after;
            else :
			
			if($item->url=="#" || $item->url=="")
			{
				$item_output = $args->before
                        . "<span $attributes>"
                        . $args->link_before
                        . $title
                        . '</span> '
                        . $args->link_after
                        . $args->after;
			}
			else
			{
				 $item_output = $args->before
                        . "<a $attributes>"
                        . $args->link_before
                        . $title
                        . '</a> '
                        . $args->link_after
                        . $args->after;
			}
                 
            endif;

            // Since $output is called by reference we don't need to return anything.
            $output .= apply_filters(
                'walker_nav_menu_start_el',
                $item_output,
                $item,
                $depth,
                $args
            );
        }
    }

function remove_link_contact_menu($item_output, $item) {

    if ($item->post_name == 'contact')
        return '<span>' . $item->title . '</span>';

    return $item_output;
}
//add_filter('walker_nav_menu_start_el', 'remove_link_contact_menu', 20, 2);
add_filter('megamenu_walker_nav_menu_start_el', 'remove_link_contact_menu', 20, 2);
	

add_action('wp_ajax_ajax_call_file_actions', 'ajax_call_file_actions');
add_action('wp_ajax_nopriv_ajax_call_file_actions', 'ajax_call_file_actions');
function ajax_call_file_actions() {
	switch_to_blog( 1 );
	wp_nav_menu( array( 'menu' => 'Home', 'container'=>'', 'walker' => new Push_Menu_Walker(), 'walker_arg' => $_POST['purl']) );
	restore_current_blog();
    exit;
}

add_action( 'wp_footer', 'custom_floatingbar' );
function custom_floatingbar() {
	include("footerbar.php");
}

add_action('admin_menu', 'navbar_backend_custom_page');
function navbar_backend_custom_page() {
   add_menu_page("Navbar Settings", "Navbar Settings", 'manage_options', "navbar_settings", "navbar_settings"); 
}

function navbar_settings() {
	include("footerbarback.php");
}
add_filter( 'presscore_post_type_dt_testimonials_args', 'my_testimonials_slug' );

function my_testimonials_slug( $args ) {
    $args['rewrite'] = array('slug' => 'voices');
    return $args;
}


/**
 * M Menu Assets
 */
function m_menu_scripts() {
        wp_register_style( 'm_menu_css', get_stylesheet_directory_uri() . '/mmenu/mmenu.css', false, '1.0.0' );
        wp_enqueue_style( 'm_menu_css' );
        wp_register_style( 'custom-css-global', get_stylesheet_directory_uri() . '/mmenu/custom.css?ver='.mt_rand(), false, '1.0.0' );
        wp_enqueue_style( 'custom-css-global' );

        wp_register_script( 'm_menu_js', get_stylesheet_directory_uri() . '/mmenu/mmenu.js', array('jquery'), '1.0' );
        wp_register_script( 'm_menu_js_1', get_stylesheet_directory_uri() . '/mmenu/mmenu.polyfills.js', array('jquery'), '1.0' );
        wp_register_script( 'custom-js-global', get_stylesheet_directory_uri() . '/mmenu/custom.js?ver='.mt_rand(), array('jquery'), '1.0' );    
        wp_enqueue_script( 'jquery' );
        wp_enqueue_script( 'm_menu_js' );
        wp_enqueue_script( 'm_menu_js_1' );
        wp_enqueue_script( 'custom-js-global' );

        // franciscan and boot styles
        wp_register_style( 'fran_fran_css', 'https://fran-css.pages.dev/assets/fran-min.css?ver=1.0.6', false, '1.0.6' );
        wp_enqueue_style( 'fran_fran_css' );
        wp_register_style( 'fran_boot_css', 'https://fran-css.pages.dev/assets/boot-min.css?ver=1.0.2', false, '1.0.2' );
        wp_enqueue_style( 'fran_boot_css' );

        // franciscan script
        $fran_script_args = array( 'in_footer' => true );
        wp_register_script( 'fran_script_js', 'https://fran-css.pages.dev/assets/script-min.js?ver=1.0.5', NULL, '1.0.5', true, $fran_script_args );
        wp_enqueue_script( 'fran_script_js' );
        wp_register_script( 'fran_header_script_js', get_stylesheet_directory_uri() . '/assets/js/header.js?ver=1.0.2', NULL, '1.0.2', true, $fran_script_args );
        wp_enqueue_script( 'fran_header_script_js' );

        wp_register_style( 'fran_adobe_fonts', 'https://use.typekit.net/utn5jle.css', false, '1.0.0' );
        wp_enqueue_style( 'fran_adobe_fonts' );
}
add_action( 'wp_enqueue_scripts', 'm_menu_scripts' );

function custom_mmmenu_func() {
    echo '<nav id="menu123" class="custom_fsc_mmenu"></nav>';
?>
<script>
jQuery(document).ready(function() {
    var form_data = new FormData();
    form_data.append('action', 'ajax_call_file_actions');
    form_data.append('type', 'getmenu');
    form_data.append('purl', '<?php echo $_SERVER['REQUEST_URI']; ?>');
        jQuery.ajax({
            url: '<?php echo admin_url( 'admin-ajax.php' ); ?>',
            type: 'POST',
            dataType: 'HTML',
            contentType: false,
            processData: false,
            data: form_data,
            success: function(data){
                fsc_mmenu_init(data);
            },
            error : function(XMLHttpRequest, textStatus, errorThrown) {
                console.log("Error: " + errorThrown);
            }
        });
});
</script>
<?php
}
add_action( 'wp_footer', 'custom_mmmenu_func' );



function cptui_register_my_taxes_angular_facets() {

    /**
     * Taxonomy: Angular Facets.
     */

    $labels = [
        "name" => __( "Search Facets", "custom-post-type-ui" ),
        "singular_name" => __( "Search Facet", "custom-post-type-ui" ),
    ];

    
    $args = [
        "label" => __( "Search Facets", "custom-post-type-ui" ),
        "labels" => $labels,
        "public" => true,
        "publicly_queryable" => true,
        "hierarchical" => true,
        "show_ui" => true,
        "show_in_menu" => true,
        "show_in_nav_menus" => true,
        "query_var" => true,
        "rewrite" => [ 'slug' => 'angular_facets', 'with_front' => true, ],
        "show_admin_column" => true,
        "show_in_rest" => true,
        "show_tagcloud" => false,
        "rest_base" => "angular_facets",
        "rest_controller_class" => "WP_REST_Terms_Controller",
        "show_in_quick_edit" => false,
        "show_in_graphql" => false,
    ];
    register_taxonomy( "angular_facets", [ "post", "page", "dt_team", "product", "dt_testimonials", "dt_portfolio", "mec-events", "articles", "issues"], $args );
}
add_action( 'init', 'cptui_register_my_taxes_angular_facets' );


function ep_add_featured_image_post_meta_hook( $post_id, $post, $update ) {
    if ( 'publish' == $post->post_status ) {
        $featured_image_url = wp_get_attachment_url( get_post_thumbnail_id( $post_id ) );
        $content_post = get_post($post_id);
        $content_post = $content_post->post_content;
        $content_post = apply_filters('the_content', $content_post);

        $content_post = strip_tags(strip_shortcodes( $content_post ));
        $content_post = trim(stripslashes($content_post));
        $content_post = trim(preg_replace('/\s+/', ' ', $content_post));


        $content_post =  preg_replace( '/\[([^\]]+)]/', '', $content_post );
        $content_post = substr(ltrim($content_post),0,150);
        $content_post = explode(' ',$content_post);
        $content_post_filter = array_pop($content_post);
        $content_post = implode(' ',$content_post);
        update_post_meta( $post_id, 'featured_image_url', $featured_image_url );
        update_post_meta( $post_id, 'filtered_post_content', $content_post );
    }
}
add_action( 'wp_insert_post', 'ep_add_featured_image_post_meta_hook', 10, 3 );

add_filter(
    'ep_prepare_meta_data',
    function( $all_meta ) {
        // Change this array to match all meta keys you want to index.
        $allowed_meta = array( 'search_excerpt', 'search_excluded', 'search_rating', 'search_keywords', 'additional-keywords', 'featured_image_url', 'filtered_post_content' );
        $meta         = [];

 

        foreach ( $allowed_meta as $meta_key ) {
            if ( ! isset( $all_meta[ $meta_key ] ) ) {
                continue;
            }
            $meta[ $meta_key ] = $all_meta[ $meta_key ];
        }

 

        return $meta;
    }
);


// Addsearch fields
add_action( 'add_meta_boxes', 'wpt_franciscan_add_global_metaboxes' );
function wpt_franciscan_add_global_metaboxes() {

    add_meta_box(
        'add_global_addsearch_cattype_fields', //id
        "AddSearch Categories", //title
        'add_global_addsearch_cattype_fields', //callback
        get_post_types(), //screen &/or post type
        'side', //context
        'high', //priority
        null //callback_args
    );

};

function add_global_addsearch_cattype_fields( $post ) { //function handle same as callback
    $cattype_fields = get_post_meta( $post->ID, 'cattype_fields', true );
    ?>

    <style>
        .cattype-label-row label {
            display: block;
            margin-bottom: 5px;
        }
    </style>

    <div class="cattype-label-row">

        <label for="cattype_program"><input type="checkbox" id="cattype_program" value="programs" <?php if ( is_array($cattype_fields) ) { if (in_array("programs", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Programs</label>
        <label for="cattype_departments"><input type="checkbox" id="cattype_departments" value="departments" <?php if ( is_array($cattype_fields) ) { if (in_array("departments", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Departments</label>
        <label for="cattype_applying"><input type="checkbox" id="cattype_applying" value="applying" <?php if ( is_array($cattype_fields) ) { if (in_array("applying", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Applying</label>
        <label for="cattype_athletics"><input type="checkbox" id="cattype_athletics" value="athletics" <?php if ( is_array($cattype_fields) ) { if (in_array("athletics", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Athletics</label>
        <label for="cattype_faculty_staff"><input type="checkbox" id="cattype_faculty_staff" value="faculty_staff" <?php if ( is_array($cattype_fields) ) { if (in_array("faculty_staff", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Faculty & Staff</label>
        <label for="cattype_news"><input type="checkbox" id="cattype_news" value="news" <?php if ( is_array($cattype_fields) ) { if (in_array("news", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />News</label>
        <label for="cattype_events"><input type="checkbox" id="cattype_events" value="events" <?php if ( is_array($cattype_fields) ) { if (in_array("events", $cattype_fields)) { echo "checked"; } } ?> name="cattype_fields[]" />Events</label>

    </div>


<?php


};

add_action( 'save_post', 'save_global_addsearch_cattype_fields' );
function save_global_addsearch_cattype_fields( $post_ID ) {

    if ( isset( $_POST[ 'cattype_fields' ] ) ) {
        update_post_meta( $post_ID, 'cattype_fields', $_POST[ 'cattype_fields' ] );
    } else {
        update_post_meta( $post_ID, 'cattype_fields', 'unset' );
    };


};




// New Header / Nav Menu
// Menu set up
function register_franciscan_main_nav_menus() {
    register_nav_menus(
        array (
            'fran-main-site-menu' => __( 'Franciscan Main Site Menu' ),
        )
    );
}
add_action( 'init', 'register_franciscan_main_nav_menus' );





function fran_menu_custom_fields( $item_id, $item ) {
    wp_nonce_field( 'custom_menu_meta_nonce', '_custom_menu_meta_nonce_name' );
    $custom_menu_icon = get_post_meta( $item_id, 'custom_menu_icon', true );?>

    <input type="hidden" name="custom-menu-meta-nonce" value="<?php echo wp_create_nonce( 'custom-menu-meta-name' ); ?>" />
    <div class="field-custom_menu_meta description-wide" style="margin: 5px 0;">
        <label><?php _e( "Menu Icon", 'custom_menu_icon' ); ?></label>
        <input type="text" name="custom_menu_icon[<?php echo $item_id; ?>]" value="<?php echo $custom_menu_icon; ?>" />
        <br />

    </div> <?php
   }
add_action( 'wp_nav_menu_item_custom_fields', 'fran_menu_custom_fields', 10, 2 );
/**
* Save the menu item meta
* 
* @param int $menu_id
* @param int $menu_item_db_id
*/
   
function fran_menu_nav_update( $menu_id, $menu_item_db_id ) {
    error_log(  '============='  );
    // Verify this came from our screen and with proper authorization.
    if ( ! isset( $_POST['_custom_menu_meta_nonce_name'] ) || !wp_verify_nonce( $_POST['_custom_menu_meta_nonce_name'], 'custom_menu_meta_nonce' ) ) {
        return $menu_id;
    }


    if ( isset( $_POST['custom_menu_icon'][$menu_item_db_id]  ) ) {
        $sanitized_data =  esc_attr( $_POST['custom_menu_icon'][$menu_item_db_id] );
        update_post_meta( $menu_item_db_id, 'custom_menu_icon', $sanitized_data );
    } else {
        delete_post_meta( $menu_item_db_id, 'custom_menu_icon' );
    }
}
add_action( 'wp_update_nav_menu_item', 'fran_menu_nav_update', 10, 2 );

function fus_uses_custom_faculty_template() {
    if ( ! is_singular( 'dt_team' ) ) {
        return false;
    }

    $post_id = get_queried_object_id();

    return (
        get_field( 'name', $post_id ) &&
        get_field( 'photo', $post_id ) &&
        get_field( 'overview', $post_id )
    );
}
function fus_disable_wpbakery_when_custom_faculty_template() {
    error_log( 'WPBAKERY DISABLE FUNCTION RAN' );
error_log( 'uses custom faculty template: ' . ( fus_uses_custom_faculty_template() ? 'yes' : 'no' ) );
    if ( ! function_exists( 'fus_uses_custom_faculty_template' ) || ! fus_uses_custom_faculty_template() ) {
        return;
    }

    // Core WPBakery / Visual Composer styles
    wp_dequeue_style( 'js_composer_front' );
    wp_deregister_style( 'js_composer_front' );

    wp_dequeue_style( 'js_composer_custom_css' );
    wp_deregister_style( 'js_composer_custom_css' );

    wp_dequeue_style( 'vc_shortcodes-custom-css' );
    wp_deregister_style( 'vc_shortcodes-custom-css' );

    wp_dequeue_style( 'the7-wpbakery' );
    wp_deregister_style( 'the7-wpbakery' );

    // Core WPBakery scripts
    wp_dequeue_script( 'wpb_composer_front_js' );
    wp_deregister_script( 'wpb_composer_front_js' );

    wp_dequeue_script( 'vc_waypoints' );
    wp_deregister_script( 'vc_waypoints' );

    wp_dequeue_script( 'js_composer_front' );
    wp_deregister_script( 'js_composer_front' );

    // Ultimate VC Addons
    wp_dequeue_style( 'ultimate-vc-addons-style-min' );
    wp_deregister_style( 'ultimate-vc-addons-style-min' );

    wp_dequeue_script( 'ultimate-vc-addons-script' );
    wp_deregister_script( 'ultimate-vc-addons-script' );

    wp_dequeue_script( 'ultimate-vc-addons-row-bg' );
    wp_deregister_script( 'ultimate-vc-addons-row-bg' );

    // Livemesh / Addons for Visual Composer assets
    if ( function_exists( 'wp_styles' ) ) {
        foreach ( wp_styles()->queue as $handle ) {
            if (
                strpos( $handle, 'lvca' ) !== false ||
                strpos( $handle, 'visual-composer' ) !== false
            ) {
                wp_dequeue_style( $handle );
                wp_deregister_style( $handle );
            }
        }
    }

    if ( function_exists( 'wp_scripts' ) ) {
        foreach ( wp_scripts()->queue as $handle ) {
            if (
                strpos( $handle, 'lvca' ) !== false ||
                strpos( $handle, 'visual-composer' ) !== false
            ) {
                wp_dequeue_script( $handle );
                wp_deregister_script( $handle );
            }
        }
    }
}

// Run at multiple late points because some plugins enqueue late.
add_action( 'wp_enqueue_scripts', 'fus_disable_wpbakery_when_custom_faculty_template', 999 );
add_action( 'wp_print_styles', 'fus_disable_wpbakery_when_custom_faculty_template', 999 );
add_action( 'wp_print_scripts', 'fus_disable_wpbakery_when_custom_faculty_template', 999 );


/**
 * Register Department Custom Post Type
 */
function fus_register_department_post_type() {

    $labels = array(
        'name'                  => 'Departments',
        'singular_name'         => 'Department',
        'menu_name'             => 'Departments',
        'name_admin_bar'        => 'Department',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Department',
        'new_item'              => 'New Department',
        'edit_item'             => 'Edit Department',
        'view_item'             => 'View Department',
        'all_items'             => 'All Departments',
        'search_items'          => 'Search Departments',
        'not_found'             => 'No departments found.',
        'not_found_in_trash'    => 'No departments found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 21,
        'menu_icon'          => 'dashicons-building',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ),
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'departments',
        ),
        'show_in_rest'       => true,
        'publicly_queryable' => true,
        'hierarchical'       => false,
    );

    register_post_type( 'department', $args );
}
add_action( 'init', 'fus_register_department_post_type' );


/**
 * Department Categories
 */
function fus_register_department_taxonomy() {

    register_taxonomy(
        'department_category',
        'department',
        array(
            'label'             => 'Department Categories',
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'rewrite'           => array(
                'slug' => 'department-category',
            ),
            'show_in_rest'      => true,
        )
    );

}
add_action( 'init', 'fus_register_department_taxonomy' );
/*
function fus_force_team_template_include( $template ) {

    if ( is_singular( 'team' ) ) {
        $custom_template = get_stylesheet_directory() . '/single-team.php';

        if ( file_exists( $custom_template ) ) {
            return $custom_template;
        }
    }

    return $template;
}
add_filter( 'template_include', 'fus_force_team_template_include', 99999 );
*/
function fus_force_department_template_include( $template ) {
    if ( is_singular( 'department' ) ) {
        $custom_template = get_stylesheet_directory() . '/single-department.php';

        if ( file_exists( $custom_template ) ) {
            return $custom_template;
        }
    }

    return $template;
}
add_filter( 'template_include', 'fus_force_department_template_include', 9999 );

