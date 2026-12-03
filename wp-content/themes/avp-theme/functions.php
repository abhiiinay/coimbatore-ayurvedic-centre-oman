<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ── Let WordPress (and Rank Math) manage the <title> tag ──────
add_action('after_setup_theme', function() {
    add_theme_support('title-tag');
});

// ── MAIL FROM ADDRESS ─────────────────────────────────────────
add_filter('wp_mail_from', function($email) {
    return 'info@coimbatoreayurvediccentre.com';
});
add_filter('wp_mail_from_name', function($name) {
    return 'Coimbatore Ayurvedic Centre | Oman';
});
// Register Gallery CPT
    function register_gallery_cpt() {
        register_post_type('gallery_item', array(
            'labels' => array(
                'name' => 'Gallery',
                'singular_name' => 'Gallery Image',
                'add_new_item' => 'Add New Gallery Image',
            ),
            'public' => true,
            'has_archive' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-format-gallery',
            'supports' => array('title', 'thumbnail', 'editor'),
            'rewrite' => array('slug' => 'gallery-item'),
        ));
    }
    add_action('init', 'register_gallery_cpt');

    // Register Gallery Category taxonomy
    function register_gallery_taxonomy() {
        register_taxonomy('gallery_category', 'gallery_item', array(
            'labels' => array(
                'name' => 'Gallery Categories',
                'singular_name' => 'Gallery Category',
            ),
            'hierarchical' => true,
            'show_admin_column' => true,
            'show_in_nav_menus' => true,
            'rewrite' => array('slug' => 'gallery-category'),
        ));
    }
    add_action('init', 'register_gallery_taxonomy');

// ── FORCE-ROUTE TREATMENT SLUGS AT REQUEST PARSE TIME ────────
add_action('parse_request', function($wp) {
    if (is_admin()) return;

    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace('cacoman', '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));

    // CHANGED: Look for exactly 2 segments (e.g., treatments/abhyangam)
    if (count($segments) !== 2 || $segments[0] !== 'treatments') return;
    
    // The second segment is our actual treatment post slug
    $slug = $segments[1];

    $treatment = get_posts([
        'post_type'   => 'treatments',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);

    if (empty($treatment)) return;

    // Set up post data so single-treatment.php works
    global $post, $wp_query;
    $post = $treatment[0];
    setup_postdata($post);

    // Fix 404 status
    $wp_query->is_404  = false;
    $wp_query->is_page = true;
    status_header(200);

    // Directly load the template and stop WordPress
    $file = get_template_directory() . '/single-treatment.php';
    if (file_exists($file)) {
        include $file;
        exit;
    }
}, 1);
// -------------------------
// 1. ENQUEUE ASSETS
// -------------------------

function avp_theme_assets() {
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Manjari:wght@400;700&family=Outfit:wght@400;600;700&display=swap', array(), null);
    wp_enqueue_style('fontawesome',  $theme_uri . '/plugins/fontawesome/css/all.min.css', array(), '1.0');
    wp_enqueue_style('bootstrap',    $theme_uri . '/plugins/bootstrap/bootstrap.min.css', array(), '1.0');
    wp_enqueue_style('aos',          $theme_uri . '/plugins/aos/aos.css', array(), '1.0');
    wp_enqueue_style('popupbox',     $theme_uri . '/plugins/popupbox/popupbox.css', array(), '1.0');
    wp_enqueue_style('owl-carousel', $theme_uri . '/plugins/owl-carousel/owl.carousel.min.css', array(), '1.0');
    wp_enqueue_style('theme-style',  $theme_uri . '/css/theme-style.min.css', array(), '1.0');
    wp_enqueue_style('main-style',   get_stylesheet_uri(), array(), '1.0');
    // wp_enqueue_style('locomotive-scroll-css', 'https://cdn.jsdelivr.net/npm/locomotive-scroll@4.1.4/dist/locomotive-scroll.min.css', array(), '4.1.4');

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery',            $theme_uri . '/js/jquery-3.6.1.min.js',                    array(),                           '3.6.1', true);
    wp_enqueue_script('jquery-migrate',    $theme_uri . '/js/jquery-migrate.min.js',                  array('jquery'),                   '1.0',   true);
    wp_enqueue_script('bootstrap-js',      $theme_uri . '/plugins/bootstrap/bootstrap.bundle.min.js', array('jquery'),                   '1.0',   true);
    wp_enqueue_script('aos-js',            $theme_uri . '/plugins/aos/aos.js',                        array('jquery'),                   '1.0',   true);
    wp_enqueue_script('popupbox-js',       $theme_uri . '/plugins/popupbox/popupbox.js',              array('jquery'),                   '1.0',   true);
    wp_enqueue_script('owl-carousel-js',   $theme_uri . '/plugins/owl-carousel/owl.carousel.js',      array('jquery'),                   '1.0',   true);
    wp_enqueue_script('smoothscroll',      $theme_uri . '/js/smoothscroll.min.js',                    array('jquery'),                   '1.0',   true);
    wp_enqueue_script('counter-js',        $theme_uri . '/js/counter.js',                             array('jquery'),                   '1.0',   true);
    wp_enqueue_script('custom-slider',     $theme_uri . '/js/custom-slider.js',                       array('jquery', 'owl-carousel-js'), '1.0',   true);
    //wp_enqueue_script('locomotive-scroll', 'https://cdn.jsdelivr.net/npm/locomotive-scroll@4.1.4/dist/locomotive-scroll.min.js', array('jquery'), '4.1.4', true); 

    wp_enqueue_script('custom-animations', $theme_uri . '/js/custom-animations.js', array('jquery', 'aos-js'), '1.0', true);
    wp_enqueue_script('theme-script',      $theme_uri . '/js/theme-script.js',                        array('jquery'),                   '1.0',   true);

    // Pass theme URI to JS — fixes broken SVG arrow paths in owl carousel nav
    wp_localize_script('custom-slider', 'avpTheme', [
        'uri' => $theme_uri,
    ]);

    wp_localize_script('theme-script', 'avpAjax', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('avp_contact_submit'),
    ]);
}
add_action('wp_enqueue_scripts', 'avp_theme_assets');   

/**
 * Automatically defer non-critical JavaScript to prevent render-blocking
 */
add_filter('script_loader_tag', function($tag, $handle, $src) {
    if (is_admin()) return $tag;
    $defer_scripts = [
        'bootstrap-js',
        'aos-js',
        'popupbox-js',
        'owl-carousel-js',
        'smoothscroll',
        'counter-js',
        'custom-slider',
        'custom-animations',
        'theme-script'
    ];
    if (in_array($handle, $defer_scripts, true) && strpos($tag, 'defer') === false) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}, 10, 3);

// -------------------------
// 2. THEME SETUP
// -------------------------

function avp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary_menu' => __('Primary Menu'),
        'top_menu'     => __('Top Bar Menu'),
        'footer_menu'  => __('Footer Menu'),
    ]);
    // Automatically create Appointment page in WP Admin if it doesn't exist (e.g. on live server)
    if (!get_page_by_path('appointment')) {
        wp_insert_post([
            'post_title'     => 'Book an Appointment',
            'post_name'      => 'appointment',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'page_template'  => 'appointment.php',
        ]);
    }
}
add_action('after_setup_theme', 'avp_theme_setup');
// -------------------------
// 3. CUSTOM PAGE ROUTING
// -------------------------
function avp_custom_page_templates($template) {
    // ── Handle root-level treatment slugs via rewrite tag ──────
    $avp_slug = get_query_var('avp_treatment_slug');
    if ($avp_slug) {
        $treatment_posts = get_posts([
            'post_type'   => 'treatments',
            'name'        => $avp_slug,
            'numberposts' => 1,
            'post_status' => 'publish',
        ]);
        if (!empty($treatment_posts)) {
            global $post;
            $post = $treatment_posts[0];
            setup_postdata($post);
            $file = get_template_directory() . '/single-treatment.php';
            if (file_exists($file)) return $file;
        }
    }
 
    $static_pages = [
        'about', 'doctors', 'contact', 'contact-us','branches',
        'gallery', 'faq', 'blogs', 'wellness-programs', 'therapies',
        'ayur-relax', 'al-seeb', 'treatment','treatments', 'appointment',
    ];

    // Get slug from URL directly — don't rely on is_page()
    $path  = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path  = trim(str_ireplace(['cacoman', 'cac'], '', $path), '/');
    // Get the last segment for matching
    $segments = explode('/', trim($path, '/'));
    $slug     = end($segments);

    if (empty($slug)) return $template;

    // ── Slug aliases — map alternate URLs to their template ──
    $slug_aliases = [
        'contact-us' => 'contact',
    ];
    if (array_key_exists($slug, $slug_aliases)) {
        $slug = $slug_aliases[$slug];
    }

    // Level 1 — /specialities/
    if ($slug === 'specialities') {
        $file = get_template_directory() . '/specialities.php';
        if (file_exists($file)) return $file;
    }

    // Level 1 — /treatments/
    if ($slug === 'treatments') {
        $file = get_template_directory() . '/treatments.php';
        if (file_exists($file)) return $file;
    }

    // Static pages
    if (in_array($slug, $static_pages)) {
        $file = get_template_directory() . '/' . $slug . '.php';
        if (file_exists($file)) return $file;
    }

    // Level 2 — speciality category
    $cat_term = get_term_by('slug', $slug, 'speciality_category');
    if ($cat_term && !is_wp_error($cat_term)) {
        $file = get_template_directory() . '/speciality-category.php';
        if (file_exists($file)) return $file;
    }

    

    // Level 3 — condition post
    $condition_posts = get_posts([
        'post_type'   => 'specialities',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($condition_posts)) {
        global $post;
        $post = $condition_posts[0];
        setup_postdata($post);
        $file = get_template_directory() . '/condition.php';
        if (file_exists($file)) return $file;
    }

    // Level 3 — individual treatment post
        $treatment_posts = get_posts([
            'post_type'   => 'treatments',
            'name'        => $slug,
            'numberposts' => 1,
            'post_status' => 'publish',
        ]);
        if (!empty($treatment_posts)) {
            global $post;
            $post = $treatment_posts[0];
            setup_postdata($post);
            $file = get_template_directory() . '/single-treatment.php';
            if (file_exists($file)) return $file;
        }

        // ── WELLNESS PROGRAMS ────────────────────────────────────
    // Level 1 — /wellness-programs/ listing page
    if ($slug === 'wellness-programs') {
        $file = get_template_directory() . '/wellness-programs.php';
        if (file_exists($file)) return $file;
    }

    // Level 2 — individual wellness program post
    $wellness_posts = get_posts([
        'post_type'   => 'wellness_programs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($wellness_posts)) {
        global $post;
        $post = $wellness_posts[0];
        setup_postdata($post);
        $file = get_template_directory() . '/single-wellness-program.php';
        if (file_exists($file)) return $file;
    }
    // ────────────────────────────────────────────────────────

    // Level 1 — /blogs/ listing page
    if ($slug === 'blogs') {
        $file = get_template_directory() . '/blogs.php';
        if (file_exists($file)) return $file;
    }
 
    // Level 2 — individual blog post
    $blog_posts = get_posts([
        'post_type'   => 'blogs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($blog_posts)) {
        global $post;
        $post = $blog_posts[0];
        setup_postdata($post);
        $file = get_template_directory() . '/single-blog.php';
        if (file_exists($file)) return $file;
    }

    return $template;
}
add_filter('template_include', 'avp_custom_page_templates');

// -------------------------
// HELPER — get page ID by slug
// -------------------------

function avp_page_id($slug) {
    $page = get_page_by_path($slug);
    if (!$page) {
        $aliases = [
            'contact'    => 'contact-us',
            'contact-us' => 'contact',
            'treatment'  => 'treatments',
            'treatments' => 'treatment',
        ];
        if (isset($aliases[$slug])) {
            $page = get_page_by_path($aliases[$slug]);
        }
    }
    return $page ? $page->ID : null;
}
// -------------------------
// 4. ACF — HOME PAGE FIELDS
// -------------------------

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    $home_id = get_option('page_on_front');
    if (!$home_id) return;

    acf_add_local_field_group([
        'key'    => 'group_home_page',
        'title'  => 'Home Page Fields',
        'fields' => [
            ['key' => 'field_hero_title',         'label' => 'Hero Title',         'name' => 'hero_title',         'type' => 'textarea', 'rows' => 2],
            ['key' => 'field_hero_subtitle',      'label' => 'Hero Subtitle',      'name' => 'hero_subtitle',      'type' => 'text'],
            ['key' => 'field_hero_description',   'label' => 'Hero Description',   'name' => 'hero_description',   'type' => 'textarea', 'rows' => 3],
            ['key' => 'field_hero_bullets',       'label' => 'Hero Bullets',       'name' => 'hero_bullets',       'type' => 'textarea', 'rows' => 4, 'instructions' => 'One bullet per line'],
            ['key' => 'field_cta_button_1_text',  'label' => 'CTA Button 1 Text',  'name' => 'cta_button_1_text',  'type' => 'text'],
            ['key' => 'field_cta_button_1_link',  'label' => 'CTA Button 1 Link',  'name' => 'cta_button_1_link',  'type' => 'text'],
            ['key' => 'field_cta_button_2_text',  'label' => 'CTA Button 2 Text',  'name' => 'cta_button_2_text',  'type' => 'text'],
            ['key' => 'field_cta_button_2_link',  'label' => 'CTA Button 2 Link',  'name' => 'cta_button_2_link',  'type' => 'text'],
            ['key' => 'field_about_title',        'label' => 'About Title',        'name' => 'about_title',        'type' => 'text'],
            ['key' => 'field_about_description',  'label' => 'About Description',  'name' => 'about_description',  'type' => 'textarea', 'rows' => 4],
            ['key' => 'field_about_image',        'label' => 'About Image',        'name' => 'about_image',        'type' => 'image',    'return_format' => 'array'],
            ['key' => 'field_about_btn_text',     'label' => 'About Button Text',  'name' => 'about_btn_text',     'type' => 'text'],
            ['key' => 'field_counter_therapies',  'label' => 'Counter Therapies',  'name' => 'counter_therapies',  'type' => 'text'],
            ['key' => 'field_counter_patients',   'label' => 'Counter Patients',   'name' => 'counter_patients',   'type' => 'text'],
            ['key' => 'field_counter_treatments', 'label' => 'Counter Treatments', 'name' => 'counter_treatments', 'type' => 'text'],
            ['key' => 'field_counter_branches',   'label' => 'Counter Branches',   'name' => 'counter_branches',   'type' => 'text'],
        ],
        'location' => [[['param' => 'page', 'operator' => '==', 'value' => $home_id]]],
        'active'   => true,
    ]);
});
// -------------------------
// 5. BANNER CUSTOM POST TYPE
// -------------------------

function avp_register_banner_cpt() {
    register_post_type('banner', [
        'labels' => [
            'name'          => 'Banner',
            'singular_name' => 'Banner',
            'add_new'       => 'Add New Banner',
            'add_new_item'  => 'Add New Banner',
            'edit_item'     => 'Edit Banner',
            'all_items'     => 'All Banner',
            'view_item'     => 'View Banner',
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-images-alt2',
        'supports'     => ['title'],
        'rewrite'      => ['slug' => 'banner'],
    ]);
}
add_action('init', 'avp_register_banner_cpt');

function avp_banner_meta_boxes() {
    add_meta_box('banner_fields', 'Banner Fields', 'avp_banner_meta_box_html', 'banner', 'normal', 'high');
}
add_action('add_meta_boxes', 'avp_banner_meta_boxes');

function avp_banner_meta_box_html($post) {
    $large_image_id  = get_post_meta($post->ID, 'large_banner_image', true);
    $mobile_image_id = get_post_meta($post->ID, 'mobile_banner_image', true);
    $banner_link     = get_post_meta($post->ID, 'banner_link', true);
    $banner_title    = get_post_meta($post->ID, 'banner_title', true);
    $banner_subtitle = get_post_meta($post->ID, 'banner_subtitle', true);
    $banner_desc     = get_post_meta($post->ID, 'banner_description', true);
    $banner_bullets  = get_post_meta($post->ID, 'banner_bullets', true);
    $btn1_text       = get_post_meta($post->ID, 'banner_btn1_text', true);
    $btn1_link       = get_post_meta($post->ID, 'banner_btn1_link', true);
    $btn2_text       = get_post_meta($post->ID, 'banner_btn2_text', true);
    $btn2_link       = get_post_meta($post->ID, 'banner_btn2_link', true);

    $large_url  = $large_image_id  ? wp_get_attachment_url($large_image_id)  : '';
    $mobile_url = $mobile_image_id ? wp_get_attachment_url($mobile_image_id) : '';

    wp_nonce_field('avp_banner_save', 'avp_banner_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 200px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table textarea { width: 100%; }
        .avp-meta-table .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>

    <table class="form-table avp-meta-table">
        <tr><td colspan="2" class="section-heading">Slide Text Content</td></tr>
        <tr>
            <th><label for="banner_title">Hero Title</label><br><small>Use span tag for coloured text</small></th>
            <td><textarea id="banner_title" name="banner_title" rows="2" class="large-text"><?php echo esc_textarea($banner_title); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="banner_subtitle">Subtitle</label></th>
            <td><input type="text" id="banner_subtitle" name="banner_subtitle" value="<?php echo esc_attr($banner_subtitle); ?>" placeholder="e.g. Rooted in Tradition. Delivered with Clinical Excellence."></td>
        </tr>
        <tr>
            <th><label for="banner_description">Description</label></th>
            <td><textarea id="banner_description" name="banner_description" rows="3" class="large-text"><?php echo esc_textarea($banner_desc); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="banner_bullets">Bullet Points</label><br><small>One bullet per line</small></th>
            <td><textarea id="banner_bullets" name="banner_bullets" rows="4" class="large-text" placeholder="Exclusive AVP Ayurvedic Medicines"><?php echo esc_textarea($banner_bullets); ?></textarea></td>
        </tr>
        <tr><td colspan="2" class="section-heading">CTA Buttons</td></tr>
        <tr>
            <th><label for="banner_btn1_text">Button 1 Text</label></th>
            <td><input type="text" id="banner_btn1_text" name="banner_btn1_text" value="<?php echo esc_attr($btn1_text); ?>" placeholder="Book a Consultation"></td>
        </tr>
        <tr>
            <th><label for="banner_btn1_link">Button 1 Link</label></th>
            <td><input type="text" id="banner_btn1_link" name="banner_btn1_link" value="<?php echo esc_attr($btn1_link); ?>" placeholder="#"></td>
        </tr>
        <tr>
            <th><label for="banner_btn2_text">Button 2 Text</label></th>
            <td><input type="text" id="banner_btn2_text" name="banner_btn2_text" value="<?php echo esc_attr($btn2_text); ?>" placeholder="Find a Branch Near You"></td>
        </tr>
        <tr>
            <th><label for="banner_btn2_link">Button 2 Link</label></th>
            <td><input type="text" id="banner_btn2_link" name="banner_btn2_link" value="<?php echo esc_attr($btn2_link); ?>" placeholder="#"></td>
        </tr>
        <tr><td colspan="2" class="section-heading">Slide Images</td></tr>
        <tr>
            <th><label>Large / Desktop Image</label></th>
            <td>
                <input type="hidden" id="large_banner_image" name="large_banner_image" value="<?php echo esc_attr($large_image_id); ?>">
                <button type="button" class="button avp-upload-btn" data-target="large_banner_image" data-preview="large_banner_preview">
                    <?php echo $large_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($large_url): ?>
                    <br><img id="large_banner_preview" src="<?php echo esc_url($large_url); ?>" style="max-width:400px;margin-top:8px;display:block;">
                <?php else: ?>
                    <img id="large_banner_preview" src="" style="max-width:400px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label>Mobile Image</label></th>
            <td>
                <input type="hidden" id="mobile_banner_image" name="mobile_banner_image" value="<?php echo esc_attr($mobile_image_id); ?>">
                <button type="button" class="button avp-upload-btn" data-target="mobile_banner_image" data-preview="mobile_banner_preview">
                    <?php echo $mobile_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($mobile_url): ?>
                    <br><img id="mobile_banner_preview" src="<?php echo esc_url($mobile_url); ?>" style="max-width:400px;margin-top:8px;display:block;">
                <?php else: ?>
                    <img id="mobile_banner_preview" src="" style="max-width:400px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label for="banner_link">Banner Link URL</label></th>
            <td><input type="text" id="banner_link" name="banner_link" value="<?php echo esc_attr($banner_link); ?>" class="regular-text" placeholder="#"></td>
        </tr>
    </table>

    <script>
    jQuery(document).ready(function($) {
        $('.avp-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_banner_save_meta($post_id) {
    if (!isset($_POST['avp_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_banner_nonce'], 'avp_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $text_fields = [
        'large_banner_image', 'mobile_banner_image', 'banner_link',
        'banner_title', 'banner_subtitle', 'banner_description',
        'banner_bullets', 'banner_btn1_text', 'banner_btn1_link',
        'banner_btn2_text', 'banner_btn2_link',
    ];
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            if (in_array($field, ['banner_title', 'banner_description'])) {
                update_post_meta($post_id, $field, wp_kses_post($_POST[$field]));
            } elseif ($field === 'banner_bullets') {
                update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
            } else {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}
add_action('save_post_banner', 'avp_banner_save_meta');
// -------------------------
// 6. ENQUEUE MEDIA FOR ADMIN
// -------------------------

function avp_admin_enqueue_media() {
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'avp_admin_enqueue_media');
// -------------------------
// 7. WALKER - TOP BAR MENU
// -------------------------

class AVP_Top_Menu_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<li><a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></li>';
    }
    function end_el(&$output, $item, $depth = 0, $args = null) {}
    function start_lvl(&$output, $depth = 0, $args = null) {}
    function end_lvl(&$output, $depth = 0, $args = null) {}
}
// -------------------------
// 8. WALKER - PRIMARY DESKTOP MENU
// -------------------------

class AVP_Primary_Menu_Walker extends Walker_Nav_Menu {

    private $theme_uri;
    public function __construct() { $this->theme_uri = get_template_directory_uri(); }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $is_mega      = in_array('mega-menu', $classes);
        $has_children = in_array('menu-item-has-children', $classes);
        $chevron      = '<img src="' . $this->theme_uri . '/images/chevron-down.svg" class="svg" alt="">';

        if ($depth === 0) {
            if ($is_mega || strtolower($item->title) === 'treatments') {
                $output .= '<li class="nav-item mega-menu dropdown">';
                $output .= '<a href="' . esc_url($item->url) . '" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">' . esc_html($item->title) . ' ' . $chevron . '</a>';
                $output .= '<div class="mega-menu-wrapper dropdown-menu border-0 shadow-sm w-100">';
                
                // ── DYNAMIC CARD LOOP FOR TREATMENTS ──
                $treatments_query = new WP_Query([
                    'post_type'      => 'treatments',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                    'post_status'    => 'publish'
                ]);

                if ($treatments_query->have_posts()) {
                    // Added a wrapper container and fixed structural grid spacing
                    $output .= '<div class="container py-3">';
                    $output .= '<ul class="row list-unstyled m-0 g-3">';

                    while ($treatments_query->have_posts()) {
                        $treatments_query->the_post();
                        $output .= '<li class="col-12 col-sm-6 col-md-4 col-lg-3">';
                        $output .= '<a href="' . get_permalink() . '" class="dropdown-item text-wrap py-2" style="white-space: normal; display: block;">' . get_the_title() . '</a>';
                        $output .= '</li>';
                    }
                    
                    $output .= '</ul>';
                    $output .= '</div>';
                    wp_reset_postdata();
                }
            } elseif ($has_children) {
                $output .= '<li class="nav-item dropdown">';
                $output .= '<a href="' . esc_url($item->url) . '" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">' . esc_html($item->title) . ' ' . $chevron . '</a>';
                $output .= '<ul class="dropdown-menu">';
            } else {
                $output .= '<li class="nav-item"><a href="' . esc_url($item->url) . '" class="nav-link">' . esc_html($item->title) . '</a>';
            }
        } elseif ($depth === 1) {
            $output .= '<li><a class="dropdown-item" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $is_mega      = in_array('mega-menu', $classes);
        $has_children = in_array('menu-item-has-children', $classes);

        if ($depth === 0) {
            if ($is_mega || strtolower($item->title) === 'treatments')  { $output .= '</div></li>'; }
            elseif ($has_children)          { $output .= '</ul></li>'; }
            else                            { $output .= '</li>'; }
        } elseif ($depth === 1) {
            $output .= '</li>';
        }
    }

    function start_lvl(&$output, $depth = 0, $args = null) {}
    function end_lvl(&$output, $depth = 0, $args = null) {}
}

// -------------------------
// 9. WALKER - MOBILE MENU
// -------------------------

class AVP_Mobile_Menu_Walker extends Walker_Nav_Menu {

    private $theme_uri;
    public function __construct() { $this->theme_uri = get_template_directory_uri(); }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        $arrow        = '<img class="svg" src="' . $this->theme_uri . '/images/menu-down-arrow.svg">';

        if ($depth === 0) {
            if ($has_children) {
                $output .= '<li class="nav-item dropdown">';
                $output .= '<a class="nav-link menu-toggle" href="#">' . esc_html($item->title) . ' <i>' . $arrow . '</i></a>';
                $output .= '<ul class="dropdown-menu" style="display:none">';
            } else {
                $output .= '<li class="nav-item"><a class="nav-link" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
            }
        } elseif ($depth === 1) {
            $output .= '<li><a class="dropdown-item" href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        if ($depth === 0) { $output .= $has_children ? '</ul></li>' : '</li>'; }
        elseif ($depth === 1) { $output .= '</li>'; }
    }

    function start_lvl(&$output, $depth = 0, $args = null) {}
    function end_lvl(&$output, $depth = 0, $args = null) {}
}
// -------------------------
// 10. FALLBACK MENUS
// -------------------------

function avp_fallback_primary_menu() {
    echo '<ul class="navbar-nav">';
    echo '<li class="nav-item"><a href="' . home_url('/') . '" class="nav-link">Home</a></li>';
    echo '<li class="nav-item"><a href="' . home_url('/about') . '" class="nav-link">About Us</a></li>';
    echo '<li class="nav-item"><a href="' . home_url('/doctors') . '" class="nav-link">Doctors</a></li>';
    echo '<li class="nav-item"><a href="' . home_url('/specialities') . '" class="nav-link">Specialities</a></li>';
    echo '<li class="nav-item"><a href="' . home_url('/wellness-programs') . '" class="nav-link">Wellness Programs</a></li>';
    echo '<li class="nav-item"><a href="' . home_url('/contact') . '" class="nav-link">Contact Us</a></li>';
    echo '</ul>';
}

function avp_fallback_mobile_menu() {
    echo '<ul class="navbar-nav">';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/') . '">Home</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/about') . '">About Us</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/doctors') . '">Doctors</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/specialities') . '">Specialities</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/wellness-programs') . '">Wellness Programs</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/contact') . '">Contact Us</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/faq') . '">FAQ</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/blogs') . '">Blogs</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/gallery') . '">Gallery</a></li>';
    echo '</ul>';
}
// -------------------------
// 11. DOCTORS CUSTOM POST TYPE
// -------------------------

function avp_register_doctors_cpt() {
    register_post_type('doctors', [
        'labels' => [
            'name'          => 'Doctors',
            'singular_name' => 'Doctor',
            'add_new'       => 'Add New Doctor',
            'add_new_item'  => 'Add New Doctor',
            'edit_item'     => 'Edit Doctor',
            'all_items'     => 'All Doctors',
            'view_item'     => 'View Doctor',
            'search_items'  => 'Search Doctors',
        ],
        'public'        => true,
        'has_archive'   => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-businessman',
        'supports'      => ['title', 'thumbnail'],
        'rewrite'       => ['slug' => 'doctor'],
    ]);
}
add_action('init', 'avp_register_doctors_cpt');
// -------------------------
// 12. BRANCH TAXONOMY
// -------------------------

function avp_register_branch_taxonomy() {
    register_taxonomy('branch', 'doctors', [
        'labels' => [
            'name'          => 'Branches',
            'singular_name' => 'Branch',
            'add_new_item'  => 'Add New Branch',
            'all_items'     => 'All Branches',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite' => ['slug' => 'branches'],
    ]);
}
add_action('init', 'avp_register_branch_taxonomy');
// -------------------------
// 13. ACF - BRANCH TERM FIELDS
// -------------------------

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_branch_term_fields',
        'title'  => 'Branch Details',
        'fields' => [
            ['key' => 'field_branch_banner_image',   'label' => 'Banner Background Image', 'name' => 'branch_banner_image',   'type' => 'image',    'return_format' => 'url'],
            ['key' => 'field_branch_phone',          'label' => 'Phone Number(s)',          'name' => 'branch_phone',          'type' => 'text'],
            ['key' => 'field_branch_email',          'label' => 'Email Address',            'name' => 'branch_email',          'type' => 'email'],
            ['key' => 'field_branch_address',        'label' => 'Address',                  'name' => 'branch_address',        'type' => 'textarea', 'rows' => 4],
            ['key' => 'field_branch_map_url',        'label' => 'Google Maps Embed URL',    'name' => 'branch_map_url',        'type' => 'text'],
            ['key' => 'field_branch_directions_url', 'label' => 'Get Directions URL',       'name' => 'branch_directions_url', 'type' => 'text'],
        ],
        'location' => [[['param' => 'taxonomy', 'operator' => '==', 'value' => 'branch']]],
        'active'   => true,
    ]);
});
// -------------------------
// 14. ACF - DOCTOR CPT FIELDS
// -------------------------

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_single_doctor_cpt',
        'title'  => 'Doctor Profile Fields',
        'fields' => [
            ['key' => 'field_doc_role',              'label' => 'Role / Designation',             'name' => 'role',              'type' => 'text',    'wrapper' => ['width' => '50']],
            ['key' => 'field_doc_qualification',     'label' => 'Qualification',                  'name' => 'qualification',     'type' => 'text',    'wrapper' => ['width' => '50']],
            ['key' => 'field_doc_book_link',         'label' => 'Book Consultation Link',         'name' => 'book_link',         'type' => 'text',    'wrapper' => ['width' => '50']],
            ['key' => 'field_doc_profile_content',   'label' => 'Profile Description',            'name' => 'profile_content',   'type' => 'wysiwyg', 'media_upload' => 0, 'wrapper' => ['width' => '100']],
            ['key' => 'field_doc_interests_title',   'label' => 'Areas of Interest - Title',      'name' => 'interests_title',   'type' => 'text',    'wrapper' => ['width' => '100']],
            ['key' => 'field_doc_interests_content', 'label' => 'Areas of Interest',              'name' => 'interests_content', 'type' => 'wysiwyg', 'media_upload' => 0, 'wrapper' => ['width' => '100']],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'doctors']]],
        'active'   => true,
    ]);
});
// -------------------------
// 15. SINGLE DOCTOR TEMPLATE
// -------------------------

function avp_single_doctor_template($template) {
    if (is_singular('doctors')) {
        $custom = get_template_directory() . '/single-doctor.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}
add_filter('template_include', 'avp_single_doctor_template');
// -------------------------
// 16. BRANCH TAXONOMY TEMPLATE
// -------------------------

function avp_branch_taxonomy_template($template) {
    if (is_tax('branch')) {
        $custom = get_template_directory() . '/taxonomy-branch.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}
add_filter('template_include', 'avp_branch_taxonomy_template');

 
function avp_register_specialities_cpt() {
    register_post_type('specialities', [
        'labels' => [
            'name'          => 'Specialities',
            'singular_name' => 'Speciality',
            'add_new'       => 'Add New Speciality',
            'add_new_item'  => 'Add New Speciality',
            'edit_item'     => 'Edit Speciality',
            'all_items'     => 'All Specialities',
            'view_item'     => 'View Speciality',
            'search_items'  => 'Search Specialities',
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => ['title'],
        'rewrite'      => ['slug' => 'speciality'],
    ]);
}
add_action('init', 'avp_register_specialities_cpt');
 
 
// -------------------------
// 18. SPECIALITY CATEGORY TAXONOMY
// -------------------------
 
function avp_register_speciality_category_taxonomy() {
    register_taxonomy('speciality_category', 'specialities', [
        'labels' => [
            'name'          => 'Speciality Categories',
            'singular_name' => 'Speciality Category',
            'add_new_item'  => 'Add New Category',
            'all_items'     => 'All Categories',
            'edit_item'     => 'Edit Category',
            'search_items'  => 'Search Categories',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => [
            'slug'         => '/',   // No prefix — URL = /musculoskeletal-diseases/
            'with_front'   => false,
        ],
    ]);
}
add_action('init', 'avp_register_speciality_category_taxonomy');
 
 
// -------------------------
// 19. SPECIALITIES META BOX
// -------------------------
 
function avp_specialities_meta_boxes() {
    add_meta_box(
        'speciality_fields',
        'Speciality Fields',
        'avp_speciality_meta_box_html',
        'specialities',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_specialities_meta_boxes');
 
function avp_speciality_meta_box_html($post) {
    $image_id    = get_post_meta($post->ID, 'speciality_image', true);
    $description = get_post_meta($post->ID, 'speciality_description', true);
    $link        = get_post_meta($post->ID, 'speciality_link', true);
    $image_url   = $image_id ? wp_get_attachment_url($image_id) : '';
 
    wp_nonce_field('avp_speciality_save', 'avp_speciality_nonce');
    ?>
    <script>
jQuery(document).ready(function($) {

    // ── Auto-generate slug from post title ──────────────────────
    function titleToSlug(str) {
        return '/' + str
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')   // strip special chars
            .replace(/[\s_]+/g, '-')          // spaces → hyphens
            .replace(/-+/g, '-')              // collapse multiple hyphens
            .replace(/^-|-$/g, '');           // trim leading/trailing hyphens
    }

    var $linkField  = $('#speciality_link');
    var $titleField = $('#title');   // WP post title input

    // Only auto-fill if the field is currently empty or matches a slug pattern
    // (i.e. don't overwrite a manually set custom value)
    function shouldAutoFill() {
        var val = $linkField.val().trim();
        return val === '' || /^\/[a-z0-9-]*$/.test(val);
    }

    $titleField.on('input keyup', function() {
        if (shouldAutoFill()) {
            $linkField.val(titleToSlug($(this).val()));
        }
    });

    // Image upload handler (existing)
    $('.avp-spec-upload-btn').on('click', function(e) {
        e.preventDefault();
        var targetInput  = $('#' + $(this).data('target'));
        var previewImg   = $('#' + $(this).data('preview'));
        var uploadButton = $(this);
        var frame = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            targetInput.val(attachment.id);
            previewImg.attr('src', attachment.url).show();
            uploadButton.text('Change Image');
        });
        frame.open();
    });
});
</script>
    <table class="form-table avp-meta-table">
        <tr><td colspan="2" class="section-heading">Card Content</td></tr>
        <tr>
            <th><label for="speciality_description">Description</label><br><small>Short paragraph shown on the category page card</small></th>
            <td><textarea id="speciality_description" name="speciality_description" rows="4" class="large-text"><?php echo esc_textarea($description); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="speciality_link">Link URL</label><br><small>Page this card links to (e.g. /osteoarthritis)</small></th>
            <td><input type="text" id="speciality_link" name="speciality_link" value="<?php echo esc_attr($link); ?>" placeholder="/osteoarthritis"></td>
        </tr>
 
        <tr><td colspan="2" class="section-heading">Card Image <small style="font-weight:normal">(used on the Specialities listing page)</small></td></tr>
        <tr>
            <th><label>Card Image</label></th>
            <td>
                <input type="hidden" id="speciality_image" name="speciality_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-spec-upload-btn" data-target="speciality_image" data-preview="speciality_image_preview">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($image_url) : ?>
                    <br><img id="speciality_image_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="speciality_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
 
    <script>
    jQuery(document).ready(function($) {
        $('.avp-spec-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
 
function avp_speciality_save_meta($post_id) {
    if (!isset($_POST['avp_speciality_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_speciality_nonce'], 'avp_speciality_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
 
    $fields = ['speciality_image', 'speciality_link'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
 
    if (isset($_POST['speciality_description'])) {
        update_post_meta($post_id, 'speciality_description', sanitize_textarea_field($_POST['speciality_description']));
    }
}
add_action('save_post_specialities', 'avp_speciality_save_meta');
 
 
// -------------------------
// 20. ACF — SPECIALITY CATEGORY TERM FIELDS
// (Section heading + subtitle + description shown at top of category page)
// -------------------------
 
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;
 
    acf_add_local_field_group([
        'key'    => 'group_speciality_category_term',
        'title'  => 'Speciality Category Details',
        'fields' => [
            [
                'key'   => 'field_sc_banner_image',
                'label' => 'Page Banner Image',
                'name'  => 'sc_banner_image',
                'type'  => 'image',
                'return_format' => 'url',
                'instructions'  => 'Background image for the page header banner',
            ],
            [
                'key'   => 'field_sc_card_image',
                'label' => 'Card Image (Specialities listing page)',
                'name'  => 'sc_card_image',
                'type'  => 'image',
                'return_format' => 'url',
                'instructions'  => 'Thumbnail image shown on the main Specialities page card',
            ],
            [
    'key'          => 'field_sc_section_title',
    'label'        => 'Section Title',
    'name'         => 'sc_section_title',
    'type'         => 'text',
    'escape_html' => 0,
    'instructions' => 'Main heading shown above the cards. Use <span> tags for coloured words.',
],
            [
                'key'   => 'field_sc_section_subtitle',
                'label' => 'Section Subtitle / Description',
                'name'  => 'sc_section_subtitle',
                'type'  => 'textarea',
                'rows'  => 3,
                'instructions' => 'Short paragraph shown below the section title.',
            ],
        ],
        'location' => [[['param' => 'taxonomy', 'operator' => '==', 'value' => 'speciality_category']]],
        'active'   => true,
    ]);
});
 
 
// -------------------------
// 21. REGISTER SPECIALITIES PAGE SLUG FOR CUSTOM ROUTING
// (Add 'specialities' is already in avp_custom_page_templates — nothing to change)
// Add the taxonomy template hook below
// -------------------------
 
function avp_speciality_category_template($template) {
    if (is_tax('speciality_category')) {
        $custom = get_template_directory() . '/taxonomy-speciality-category.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}
add_filter('template_include', 'avp_speciality_category_template');
// ============================================================
// 
// for the specialities CPT (replaces the old group_single_doctor_cpt
// 
// ============================================================
 
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;
 
    // Remove old group first to avoid duplicate key conflicts
    // (safe to call even if it doesn't exist)
    // acf_remove_local_field_group('group_condition_page_fields');
 
    acf_add_local_field_group([
        'key'    => 'group_condition_page_fields',
        'title'  => 'Condition Page Content',
        'fields' => [
            [
                'key'           => 'field_condition_banner_image',
                'label'         => 'Page Banner Image',
                'name'          => 'condition_banner_image',
                'type'          => 'image',
                'return_format' => 'url',
                'instructions'  => 'Background image for the page header.',
            ],
            [
                'key'          => 'field_condition_highlight',
                'label'        => 'Opening Highlight Paragraph',
                'name'         => 'condition_highlight',
                'type'         => 'textarea',
                'rows'         => 3,
                'instructions' => 'Bold intro paragraph shown at the top (styled differently).',
            ],
            [
                'key'          => 'field_condition_main_content',
                'label'        => 'Main Content',
                'name'         => 'condition_main_content',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Main body paragraphs about the condition.',
            ],
            [
                'key'           => 'field_condition_content_image',
                'label'         => 'Content Image',
                'name'          => 'condition_content_image',
                'type'          => 'image',
                'return_format' => 'url',
                'instructions'  => 'Image shown in the middle of the content.',
            ],
            [
                'key'           => 'field_condition_symptoms_title',
                'label'         => 'Symptoms Section Title',
                'name'          => 'condition_symptoms_title',
                'type'          => 'text',
                'default_value' => 'Common Symptoms Patients May Notice',
            ],
            [
                'key'          => 'field_condition_symptoms_list',
                'label'        => 'Symptoms List',
                'name'         => 'condition_symptoms_list',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Full editor for symptoms content.',
            ],
            [
                'key'           => 'field_condition_section2_title',
                'label'         => 'Section 2 Title',
                'name'          => 'condition_section2_title',
                'type'          => 'text',
                'default_value' => 'Ayurvedic Perspective',
                'instructions'  => 'e.g. Ayurvedic Perspective',
            ],
            [
                'key'          => 'field_condition_section2_content',
                'label'        => 'Section 2 Content',
                'name'         => 'condition_section2_content',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Ayurvedic perspective / treatment explanation.',
            ],
            [
                'key'           => 'field_condition_management_title',
                'label'         => 'Management List Title',
                'name'          => 'condition_management_title',
                'type'          => 'text',
                'default_value' => 'Management may include:',
            ],
            [
                'key'          => 'field_condition_management_list',
                'label'        => 'Management List',
                'name'         => 'condition_management_list',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Full editor for management content.'
            ],
            [
                'key'          => 'field_condition_treatment_note',
                'label'        => 'Personalized Treatment Note',
                'name'         => 'condition_treatment_note',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Important note shown at the bottom of the content area.',
            ],

            
            
 
            [
                'key'           => 'field_condition_cta_link',
                'label'         => 'CTA Button Link',
                'name'          => 'condition_cta_link',
                'type'          => 'text',
                'default_value' => '/branches/',
                'instructions'  => 'Link for the "Find a Branch Near You" button.',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'specialities']]],
        'active'   => true,
    ]);
});
// ── FAQ META BOX ─────────────────────────────────────────────
// ── FAQ META BOX ─────────────────────────────────────────────
function avp_faq_meta_box() {
    add_meta_box('avp_faq_box', 'FAQ Items', 'avp_faq_meta_box_html', 'specialities', 'normal', 'high');
}
add_action('add_meta_boxes', 'avp_faq_meta_box');

function avp_faq_meta_box_html($post) {
    $faqs = get_post_meta($post->ID, 'condition_faq_items', true);
    $faqs = (!empty($faqs) && is_string($faqs)) ? json_decode($faqs, true) : [];
    if (!is_array($faqs)) $faqs = [];
    $faqs_json = esc_attr(json_encode($faqs));
    wp_nonce_field('avp_faq_save', 'avp_faq_nonce');
    ?>
    <input type="hidden" name="avp_faq_submitted" value="1">
    <input type="hidden" name="avp_faq_json" id="avp_faq_json" value="<?php echo $faqs_json; ?>">
    <style>
        .faq-row { background:#f9f9f9; border:1px solid #ddd; padding:12px; margin-bottom:10px; border-radius:4px; position:relative; }
        .faq-row input[type=text], .faq-row textarea { width:100%; margin-top:4px; box-sizing:border-box; }
        .faq-row textarea { height:80px; resize:vertical; }
        .faq-row label { display:block; margin-top:8px; font-weight:600; }
        .remove-faq { position:absolute; top:8px; right:8px; color:red; cursor:pointer; border:none; background:none; font-size:20px; line-height:1; }
        #add-faq { margin-top:12px; }
    </style>
    <div id="faq-container">
        <?php foreach ($faqs as $i => $faq) : ?>
        <div class="faq-row">
            <button type="button" class="remove-faq" title="Remove">&times;</button>
            <label>Question</label>
            <input type="text" class="faq-question" value="<?php echo esc_attr($faq['question']); ?>">
            <label>Answer</label>
            <textarea class="faq-answer"><?php echo esc_textarea($faq['answer']); ?></textarea>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" id="add-faq" class="button button-primary">+ Add FAQ</button>

    <script>
    jQuery(document).ready(function($) {

        // Serialize all rows into the hidden JSON field before form submits
        function syncFaqJson() {
            var faqs = [];
            $('#faq-container .faq-row').each(function() {
                var q = $(this).find('.faq-question').val().trim();
                var a = $(this).find('.faq-answer').val().trim();
                if (q) faqs.push({ question: q, answer: a });
            });
            $('#avp_faq_json').val(JSON.stringify(faqs));
        }

        // Hook into ALL possible form submission paths
        $('#post').on('submit', syncFaqJson);
        $('#publish, #save-post').on('click', syncFaqJson);

        // Add new row
        $('#add-faq').on('click', function() {
            $('#faq-container').append(
                '<div class="faq-row">' +
                '<button type="button" class="remove-faq" title="Remove">&times;</button>' +
                '<label>Question</label>' +
                '<input type="text" class="faq-question" value="">' +
                '<label>Answer</label>' +
                '<textarea class="faq-answer"></textarea>' +
                '</div>'
            );
        });

        // Remove row
        $(document).on('click', '.remove-faq', function() {
            $(this).closest('.faq-row').remove();
        });
    });
    </script>
    <?php
}

function avp_faq_save_meta($post_id) {
    if (!isset($_POST['avp_faq_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_faq_nonce'], 'avp_faq_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (!isset($_POST['avp_faq_submitted'])) return;

    $raw  = isset($_POST['avp_faq_json']) ? stripslashes($_POST['avp_faq_json']) : '[]';
    $faqs = json_decode($raw, true);

    if (!is_array($faqs)) $faqs = [];

    $clean = [];
    foreach ($faqs as $item) {
        $q = sanitize_text_field($item['question'] ?? '');
        $a = sanitize_textarea_field($item['answer'] ?? '');
        if ($q) $clean[] = ['question' => $q, 'answer' => $a];
    }

    update_post_meta($post_id, 'condition_faq_items', json_encode($clean));
}
add_action('save_post_specialities', 'avp_faq_save_meta');
// ── RESOLVE POST OBJECT FROM CURRENT ROUTE ────────────────────────────
function avp_get_current_route_post_object() {
    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace(['cacoman', 'cac'], '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));
    if (empty($segments)) return null;
    $slug     = end($segments);

    if (empty($slug)) return null;

    // 1. Standard WP page
    $page = get_page_by_path($slug);
    if (!$page || $page->post_status !== 'publish') {
        $aliases = [
            'contact-us' => 'contact',
            'contact'    => 'contact-us',
            'treatment'  => 'treatments',
            'treatments' => 'treatment',
        ];
        if (isset($aliases[$slug])) {
            $alt_page = get_page_by_path($aliases[$slug]);
            if ($alt_page && $alt_page->post_status === 'publish') {
                $page = $alt_page;
            }
        }
    }
    if ($page && $page->post_status === 'publish') {
        return $page;
    }

    // 2. Condition post (specialities CPT)
    $condition = get_posts([
        'post_type'   => 'specialities',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($condition)) return $condition[0];

    // 3. Treatment post (treatments CPT)
    $treatment = get_posts([
        'post_type'   => 'treatments',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($treatment)) return $treatment[0];

    // 4. Wellness Program post
    $wellness = get_posts([
        'post_type'   => 'wellness_programs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($wellness)) return $wellness[0];

    // 5. Blog post
    $blog = get_posts([
        'post_type'   => 'blogs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
    if (!empty($blog)) return $blog[0];

    return null;
}

// ── FIX BROWSER TAB TITLES FOR URL-ROUTED & STATIC PAGES ──────────────
function avp_resolve_custom_document_title($title) {
    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace(['cacoman', 'cac'], '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));
    if (empty($segments)) return $title;
    $slug     = end($segments);

    if (empty($slug)) return $title;

    // 1. Check if the current route has an associated page/post with a custom Rank Math SEO title
    $post_obj = avp_get_current_route_post_object();
    if ($post_obj) {
        $rm_title = get_post_meta($post_obj->ID, 'rank_math_title', true);
        if (!empty($rm_title)) {
            if (class_exists('\RankMath\Helper')) {
                return \RankMath\Helper::replace_vars($rm_title, $post_obj);
            }
            return $rm_title;
        }
    }

    // 2. Check Speciality category term and its Rank Math SEO title
    $term = get_term_by('slug', $slug, 'speciality_category');
    if ($term) {
        $rm_title = get_term_meta($term->term_id, 'rank_math_title', true);
        if (!empty($rm_title)) {
            if (class_exists('\RankMath\Helper')) {
                return \RankMath\Helper::replace_vars($rm_title, $term);
            }
            return $rm_title;
        }
        return esc_html($term->name) . ' - ' . get_bloginfo('name');
    }

    // 3. If a WordPress page/post exists but has no custom Rank Math title, use the post title
    if ($post_obj) {
        return esc_html($post_obj->post_title) . ' - ' . get_bloginfo('name');
    }

    // 4. Fallback static labels for routes without a WP post
    $static_labels = [
        'about'             => 'About Us',
        'doctors'           => 'Doctors',
        'contact'           => 'Contact Us',
        'contact-us'        => 'Contact Us',
        'branches'          => 'Branches',
        'gallery'           => 'Gallery',
        'faq'               => 'FAQ',
        'blogs'             => 'Our Blogs',
        'wellness-programs' => 'Wellness Programs',
        'therapies'         => 'Therapies',
        'treatments'        => 'Treatments',
        'treatment'         => 'Treatments',
        'ayur-relax'        => 'Ayur Relax',
        'al-seeb'           => 'Al Seeb',
        'specialities'      => 'Specialities',
        'appointment'       => 'Request an Appointment',
    ];

    if (isset($static_labels[$slug])) {
        return $static_labels[$slug] . ' - ' . get_bloginfo('name');
    }

    return $title;
}

add_filter('pre_get_document_title', 'avp_resolve_custom_document_title', 999);
add_filter('rank_math/frontend/title', 'avp_resolve_custom_document_title', 999);

// ── FIX RANK MATH META DESCRIPTION FOR URL-ROUTED PAGES ───────────────
add_filter('rank_math/frontend/description', function($description) {
    $post_obj = avp_get_current_route_post_object();
    if ($post_obj) {
        $rm_desc = get_post_meta($post_obj->ID, 'rank_math_description', true);
        if (!empty($rm_desc)) {
            if (class_exists('\RankMath\Helper')) {
                return \RankMath\Helper::replace_vars($rm_desc, $post_obj);
            }
            return $rm_desc;
        }
    }
    return $description;
}, 999);

// ── FIX WP_QUERY FOR VIRTUAL ROUTED PAGES (pre_get_posts) ────────────────────
// This ensures SEO plugins (Rank Math etc.) see a valid queried object,
// preventing "Page Not Found" titles and null-property PHP warnings.
add_action('pre_get_posts', function($query) {
    if (!$query->is_main_query() || is_admin()) return;

    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace(['cacoman', 'cac'], '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));
    if (empty($segments)) return;
    $slug = end($segments);

    // Virtual static pages — map to their WP page by slug
    $virtual_pages = ['specialities', 'about', 'doctors', 'contact', 'contact-us', 'branches',
                      'gallery', 'faq', 'blogs', 'wellness-programs', 'therapies',
                      'ayur-relax', 'al-seeb', 'treatment', 'treatments', 'appointment'];

    if (in_array($slug, $virtual_pages)) {
        // If WordPress hasn't already resolved a page, force it
        if ($query->is_404 || (!$query->is_page && !$query->is_singular)) {
            $page = get_page_by_path($slug);
            if (!$page || $page->post_status !== 'publish') {
                $aliases = [
                    'contact-us' => 'contact',
                    'contact'    => 'contact-us',
                    'treatment'  => 'treatments',
                    'treatments' => 'treatment',
                ];
                if (isset($aliases[$slug])) {
                    $alt_page = get_page_by_path($aliases[$slug]);
                    if ($alt_page && $alt_page->post_status === 'publish') {
                        $page = $alt_page;
                    }
                }
            }
            if ($page) {
                $query->set('page_id', $page->ID);
                $query->set('pagename', '');
                $query->is_page    = true;
                $query->is_404     = false;
                $query->is_archive = false;
                $query->is_tax     = false;
                status_header(200);
            }
        }
        return;
    }
}, 1);

// ── FIX 404 STATUS AND TITLE FOR URL-ROUTED PAGES ────────────
add_action('template_redirect', function() {
$path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path     = trim(str_ireplace(['cacoman', 'cac'], '', $path), '/');
$segments = explode('/', $path);
$slug     = end($segments);
    
    if (empty($slug)) return;

    $is_routed = false;

    $static = ['specialities', 'about', 'doctors', 'contact', 'contact-us', 'branches',
               'gallery', 'faq', 'blogs', 'wellness-programs', 'therapies',
                'ayur-relax', 'al-seeb', 'treatment','treatments', 'appointment'];

    if (in_array($slug, $static)) $is_routed = true;

    if (!$is_routed) {
        $term = get_term_by('slug', $slug, 'speciality_category');
        if ($term) $is_routed = true;
    }

    if (!$is_routed) {
        $posts = get_posts(['post_type' => 'specialities', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish']);
        if (!empty($posts)) $is_routed = true;
    }

    if (!$is_routed) {
        $posts = get_posts(['post_type' => 'treatments', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish']);
        if (!empty($posts)) $is_routed = true;
    }
    // Wellness programs listing
    if ($slug === 'wellness-programs') $is_routed = true;

    // Individual wellness program
    if (!$is_routed) {
        $posts = get_posts(['post_type' => 'wellness_programs', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish']);
        if (!empty($posts)) $is_routed = true;
    }

    // Blogs listing
    if ($slug === 'blogs') $is_routed = true;
 
    // Single blog post
    if (!$is_routed) {
        $posts = get_posts(['post_type' => 'blogs', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish']);
        if (!empty($posts)) $is_routed = true;
    }

    if ($is_routed) {
        global $wp_query;
        $wp_query->is_404 = false;
        status_header(200);
    }
});

// ── REGISTER REWRITE RULES FOR NESTED SPECIALITY URLS ────────
add_action('init', function() {

// Fix the nested treatment item rule structure
    add_rewrite_rule(
        '^treatments/([^/]+)/?$',
        'index.php?treatments=$matches[1]', // <-- CHANGED THIS LINE
        'top'
    );

    // /specialities/category-slug/
    add_rewrite_rule(
        '^specialities/([^/]+)/?$',
        'index.php?pagename=specialities',
        'top'
    );
    // /specialities/category-slug/condition-slug/
    add_rewrite_rule(
        '^specialities/([^/]+)/([^/]+)/?$',
        'index.php?pagename=specialities',
        'top'
    );

    
   
   
},1);
// ── SAVE sc_section_title WITH HTML PRESERVED ────────────────
add_action('edited_term', 'avp_save_sc_section_title', 20, 3);
add_action('create_term', 'avp_save_sc_section_title', 20, 3);

function avp_save_sc_section_title($term_id, $tt_id, $taxonomy) {
    if ($taxonomy !== 'speciality_category') return;
    if (!isset($_POST['acf']['field_sc_section_title'])) return;
    
    $value = wp_unslash($_POST['acf']['field_sc_section_title']);
    $clean = wp_kses($value, [
        'span' => ['class' => [], 'style' => []],
        'br'   => [],
    ]);
    update_term_meta($term_id, 'sc_section_title', $clean);
}
// -------------------------
// TREATMENTS CPT
// -------------------------

function avp_register_treatments_cpt() {
    register_post_type('treatments', [
        'labels' => [
            'name'          => 'Treatments',
            'singular_name' => 'Treatment',
            'add_new'       => 'Add New Treatment',
            'add_new_item'  => 'Add New Treatment',
            'edit_item'     => 'Edit Treatment',
            'all_items'     => 'All Treatments',
            'view_item'     => 'View Treatment',
            'search_items'  => 'Search Treatments',
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-clipboard',
        'supports'     => ['title'],
        'rewrite'      => ['slug' => 'treatments', 'with_front' => false],
    ]);
}
add_action('init', 'avp_register_treatments_cpt');
// -------------------------
// TREATMENT ITEM META BOX
// -------------------------

function avp_treatments_meta_boxes() {
    add_meta_box(
        'treatment_fields',
        'Treatment Fields',
        'avp_treatment_meta_box_html',
        'treatments',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_treatments_meta_boxes');

function avp_treatment_meta_box_html($post) {

   
    $description = get_post_meta($post->ID, 'treatment_description', true);
    $subtitle    = get_post_meta($post->ID, 'treatment_subtitle', true);
    $link        = get_post_meta($post->ID, 'treatment_link', true);
    $image_id    = get_post_meta($post->ID, 'treatment_card_image', true);  // NEW
    $image_url   = $image_id ? wp_get_attachment_url($image_id) : '';        // NEW

    wp_nonce_field('avp_treatment_save', 'avp_treatment_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th><label for="treatment_description">Description</label><br><small>Short paragraph shown on the category card</small></th>
            <td><textarea id="treatment_description" name="treatment_description" rows="4" class="large-text"><?php echo esc_textarea($description); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="treatment_subtitle">Subtitle</label><br><small>e.g. Therapeutic Oil Massage</small></th>
            <td><input type="text" id="treatment_subtitle" name="treatment_subtitle" value="<?php echo esc_attr($subtitle); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="treatment_link">Link URL</label><br><small>e.g. /abhyangam</small></th>
            <td><input type="text" id="treatment_link" name="treatment_link" value="<?php echo esc_attr($link); ?>" class="regular-text" placeholder="/abhyangam"></td>
        </tr>

        <!-- NEW: Card Image row -->
        <tr>
            <th><label>Card Image</label><br><small>Thumbnail shown on the treatments listing card</small></th>
            <td>
                <input type="hidden" id="treatment_card_image" name="treatment_card_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-treatment-upload-btn" data-target="treatment_card_image" data-preview="treatment_card_image_preview">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($image_url) : ?>
                    <br><img id="treatment_card_image_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="treatment_card_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- NEW: Media uploader JS -->
    <script>
jQuery(document).ready(function($) {

    // Auto-fill link from title
    function titleToSlug(str) {
        return '/' + str
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }

    var $linkField  = $('#treatment_link');
    var $titleField = $('#title');

    function shouldAutoFill() {
        var val = $linkField.val().trim();
        return val === '' || /^\/[a-z0-9-]*$/.test(val);
    }

    $titleField.on('input keyup', function() {
        if (shouldAutoFill()) {
            $linkField.val(titleToSlug($(this).val()));
        }
    });

    // Image upload
    $('.avp-treatment-upload-btn').on('click', function(e) {
        e.preventDefault();
        var targetInput  = $('#' + $(this).data('target'));
        var previewImg   = $('#' + $(this).data('preview'));
        var uploadButton = $(this);
        var frame = wp.media({ title: 'Select Card Image', button: { text: 'Use This Image' }, multiple: false });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            targetInput.val(attachment.id);
            previewImg.attr('src', attachment.url).show();
            uploadButton.text('Change Image');
        });
        frame.open();
    });

});
</script>
    <?php
}

function avp_treatment_save_meta($post_id) {
    if (!isset($_POST['avp_treatment_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_treatment_nonce'], 'avp_treatment_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['treatment_link'])) {
        update_post_meta($post_id, 'treatment_link', sanitize_text_field($_POST['treatment_link']));
    }
    if (isset($_POST['treatment_description'])) {
        update_post_meta($post_id, 'treatment_description', sanitize_textarea_field($_POST['treatment_description']));
    }
    if (isset($_POST['treatment_subtitle'])) {  // ← ADD THIS BLOCK HERE
        update_post_meta($post_id, 'treatment_subtitle', sanitize_text_field($_POST['treatment_subtitle']));
    }
    if (isset($_POST['treatment_card_image'])) {
        update_post_meta($post_id, 'treatment_card_image', absint($_POST['treatment_card_image']));
    }
}
add_action('save_post_treatments', 'avp_treatment_save_meta');
// -------------------------
// ACF — TREATMENT SINGLE PAGE FIELDS
// -------------------------

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_treatment_page_fields',
        'title'  => 'Treatment Page Content',
        'fields' => [
            [
                'key'           => 'field_treatment_banner_image',
                'label'         => 'Page Banner Image',
                'name'          => 'treatment_banner_image',
                'type'          => 'image',
                'return_format' => 'url',
            ],
            [
                'key'          => 'field_treatment_main_image',
                'label'        => 'Main Content Image',
                'name'         => 'treatment_main_image',
                'type'         => 'image',
                'return_format' => 'url',
                'instructions' => 'Large image shown on the left side of the content.',
            ],
            [
                'key'          => 'field_treatment_highlight',
                'label'        => 'Opening Highlight Paragraph',
                'name'         => 'treatment_highlight',
                'type'         => 'textarea',
                'rows'         => 3,
                'instructions' => 'Bold intro paragraph shown at the top.',
            ],
            [
                'key'          => 'field_treatment_main_content',  // ← replaces content_1/2/3
                'label'        => 'Main Content',
                'name'         => 'treatment_main_content',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Main body content about the treatment.',
            ],
            [
                'key'           => 'field_treatment_benefits_title',
                'label'         => 'Benefits Section Title',
                'name'          => 'treatment_benefits_title',
                'type'          => 'text',
                'default_value' => 'Benefits of this Therapy',
            ],
            [
                'key'          => 'field_treatment_benefits_intro',
                'label'        => 'Benefits Intro Paragraph',
                'name'         => 'treatment_benefits_intro',
                'type'         => 'textarea',
                'rows'         => 2,
            ],
            [
                'key'          => 'field_treatment_benefits_content',  // ← replaces benefits_list
                'label'        => 'Benefits Content',
                'name'         => 'treatment_benefits_content',
                'type'         => 'wysiwyg',
                'media_upload' => 0,
                'instructions' => 'Use the bullet list button in the editor for list items.',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'treatments']]],
        'active'   => true,
    ]);
});
// ── STEP 1: REGISTER THE wellness_programs CPT ─────────────────────────────────

function avp_register_wellness_programs_cpt() {
    register_post_type('wellness_programs', [
        'labels' => [
            'name'          => 'Wellness Programs',
            'singular_name' => 'Wellness Program',
            'add_new'       => 'Add New Program',
            'add_new_item'  => 'Add New Wellness Program',
            'edit_item'     => 'Edit Wellness Program',
            'all_items'     => 'All Wellness Programs',
            'view_item'     => 'View Wellness Program',
            'search_items'  => 'Search Wellness Programs',
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => ['title', 'page-attributes'], // page-attributes gives menu_order
        'rewrite'      => ['slug' => 'wellness-programs', 'with_front' => false],
    ]);
}
add_action('init', 'avp_register_wellness_programs_cpt');
 
add_action('init', function () {
    add_rewrite_rule(
        '^wellness-programs/([^/]+)/?$',
        'index.php?wellness_programs=$matches[1]',
        'top'
    );
}, 1);
// ── STEP 3: FORCE-ROUTE AT PARSE_REQUEST TIME ─────────────────
// Mirrors the treatments parse_request hook already in your file.
 
add_action('parse_request', function ($wp) {
    if (is_admin()) return;
 
    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace('cacoman', '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));
 
    // Must be exactly /wellness-programs/{slug}/
    if (count($segments) !== 2 || $segments[0] !== 'wellness-programs') return;
 
    $slug = $segments[1];
 
    $program = get_posts([
        'post_type'   => 'wellness_programs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);
 
    if (empty($program)) return;
 
    global $post, $wp_query;
    $post = $program[0];
    setup_postdata($post);
 
    $wp_query->is_404  = false;
    $wp_query->is_page = true;
    status_header(200);
 
    $file = get_template_directory() . '/single-wellness-program.php';
    if (file_exists($file)) {
        include $file;
        exit;
    }
}, 1);
// ── STEP 5: META BOX ─────────────────────────────────────────
 
function avp_wellness_meta_boxes() {
    add_meta_box(
        'wellness_fields',
        'Wellness Program Fields',
        'avp_wellness_meta_box_html',
        'wellness_programs',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_wellness_meta_boxes');
 
function avp_wellness_meta_box_html($post) {
    $subtitle        = get_post_meta($post->ID, 'wellness_subtitle', true);
    $highlight       = get_post_meta($post->ID, 'wellness_highlight', true);
    $treatments_list = get_post_meta($post->ID, 'wellness_treatments_list', true);
    $duration        = get_post_meta($post->ID, 'wellness_duration', true);
    $benefits_list   = get_post_meta($post->ID, 'wellness_benefits_list', true);
    $note            = get_post_meta($post->ID, 'wellness_note', true);
    $card_image_id   = get_post_meta($post->ID, 'wellness_card_image', true);
    $card_image_url  = $card_image_id ? wp_get_attachment_url($card_image_id) : '';
 
    wp_nonce_field('avp_wellness_save', 'avp_wellness_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 220px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table textarea { width: 100%; }
        .avp-meta-table .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>
 
    <table class="form-table avp-meta-table">
        <tr><td colspan="2" class="section-heading">Program Content</td></tr>
 
        <tr>
            <th><label for="wellness_subtitle">Subtitle / Tag Line</label><br><small>e.g. Holistic Rejuvenation Program</small></th>
            <td><input type="text" id="wellness_subtitle" name="wellness_subtitle" value="<?php echo esc_attr($subtitle); ?>" placeholder="Holistic Rejuvenation Program"></td>
        </tr>
 
        <tr>
            <th><label for="wellness_highlight">Opening Description</label><br><small>Short intro paragraph</small></th>
            <td><textarea id="wellness_highlight" name="wellness_highlight" rows="3" class="large-text"><?php echo esc_textarea($highlight); ?></textarea></td>
        </tr>
 
        <tr>
            <th><label for="wellness_treatments_list">Treatments Included</label><br><small>One treatment per line</small></th>
            <td><textarea id="wellness_treatments_list" name="wellness_treatments_list" rows="6" class="large-text" placeholder="Abhyangam&#10;Shirodhara&#10;Navarakizhi"><?php echo esc_textarea($treatments_list); ?></textarea></td>
        </tr>
 
        <tr>
            <th><label for="wellness_duration">Duration</label><br><small>e.g. 7 days / 14 days / 21 days</small></th>
            <td><input type="text" id="wellness_duration" name="wellness_duration" value="<?php echo esc_attr($duration); ?>" placeholder="7 days / 14 days / 21 days"></td>
        </tr>
 
        <tr>
            <th><label for="wellness_benefits_list">Benefits</label><br><small>One benefit per line</small></th>
            <td><textarea id="wellness_benefits_list" name="wellness_benefits_list" rows="6" class="large-text" placeholder="Relieves fatigue and mental exhaustion&#10;Enhances sleep quality"><?php echo esc_textarea($benefits_list); ?></textarea></td>
        </tr>
 
        <tr>
            <th><label for="wellness_note">Note / Disclaimer</label><br><small>Shown at bottom of content</small></th>
            <td><textarea id="wellness_note" name="wellness_note" rows="2" class="large-text" placeholder="Note: Prior doctor consultation is required..."><?php echo esc_textarea($note); ?></textarea></td>
        </tr>
 
        <tr><td colspan="2" class="section-heading">Images</td></tr>

        <!-- Card Image (listing page thumbnail) -->
        <tr>
            <th><label>Card Image</label><br><small>Thumbnail shown on the Wellness Programs listing page</small></th>
            <td>
                <input type="hidden" id="wellness_card_image" name="wellness_card_image" value="<?php echo esc_attr($card_image_id); ?>">
                <button type="button" class="button avp-wellness-upload-btn" data-target="wellness_card_image" data-preview="wellness_card_image_preview">
                    <?php echo $card_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($card_image_url) : ?>
                    <br><img id="wellness_card_image_preview" src="<?php echo esc_url($card_image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="wellness_card_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>

        <!-- Detail Image (shown on the single program detail page) -->
        <tr>
            <?php
            $detail_image_id  = get_post_meta($post->ID, 'wellness_detail_image', true);
            $detail_image_url = $detail_image_id ? wp_get_attachment_url($detail_image_id) : '';
            ?>
            <th><label>Detail Page Image</label><br><small>Large image shown on the left side of the program detail page</small></th>
            <td>
                <input type="hidden" id="wellness_detail_image" name="wellness_detail_image" value="<?php echo esc_attr($detail_image_id); ?>">
                <button type="button" class="button avp-wellness-upload-btn" data-target="wellness_detail_image" data-preview="wellness_detail_image_preview">
                    <?php echo $detail_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($detail_image_url) : ?>
                    <br><img id="wellness_detail_image_preview" src="<?php echo esc_url($detail_image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="wellness_detail_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
 
    <script>
    jQuery(document).ready(function($) {
        $('.avp-wellness-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
 
function avp_wellness_save_meta($post_id) {
    if (!isset($_POST['avp_wellness_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_wellness_nonce'], 'avp_wellness_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
 
    // wellness_subtitle allows <span> tags for coloured words
    if (isset($_POST['wellness_subtitle'])) {
        $clean_subtitle = wp_kses(wp_unslash($_POST['wellness_subtitle']), [
            'span' => ['class' => [], 'style' => []],
        ]);
        update_post_meta($post_id, 'wellness_subtitle', $clean_subtitle);
    }

    if (isset($_POST['wellness_duration'])) {
        update_post_meta($post_id, 'wellness_duration', sanitize_text_field($_POST['wellness_duration']));
    }
 
    $textarea_fields = ['wellness_highlight', 'wellness_treatments_list', 'wellness_benefits_list', 'wellness_note'];
    foreach ($textarea_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
        }
    }
 
    if (isset($_POST['wellness_card_image'])) {
        update_post_meta($post_id, 'wellness_card_image', absint($_POST['wellness_card_image']));
    }
    if (isset($_POST['wellness_detail_image'])) {
        update_post_meta($post_id, 'wellness_detail_image', absint($_POST['wellness_detail_image']));
    }
}
add_action('save_post_wellness_programs', 'avp_wellness_save_meta');
 
 
// ── STEP 6: ACF BANNER IMAGE FIELD ───────────────────────────
// Adds a banner image field on each Wellness Program post (used at top of detail page).
 
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;
 
    acf_add_local_field_group([
        'key'    => 'group_wellness_program_page_fields',
        'title'  => 'Wellness Program Page Fields',
        'fields' => [
            [
                'key'           => 'field_wellness_banner_image',
                'label'         => 'Page Banner Image',
                'name'          => 'wellness_banner_image',
                'type'          => 'image',
                'return_format' => 'url',
                'instructions'  => 'Background image for the page header banner.',
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'wellness_programs']]],
        'active'   => true,
    ]);
});
 
/**
 * ============================================================
 * FAQ & TESTIMONIALS — ADD THIS BLOCK TO functions.php
 * ============================================================
 */
 
 
// ── FAQ CPT ──────────────────────────────────────────────────
 
function avp_register_faq_cpt() {
    register_post_type('faq', [
        'labels' => [
            'name'          => 'FAQ',
            'singular_name' => 'FAQ Item',
            'add_new'       => 'Add New FAQ',
            'add_new_item'  => 'Add New FAQ Item',
            'edit_item'     => 'Edit FAQ Item',
            'all_items'     => 'All FAQ Items',
        ],
        'public'       => false,   // not publicly accessible as single posts
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-editor-help',
        'supports'     => ['title', 'page-attributes'], // page-attributes = menu_order for sorting
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_faq_cpt');
 
 
// ── FAQ META BOX ─────────────────────────────────────────────
 
function avp_faq_page_meta_boxes() {
    add_meta_box(
        'faq_page_fields',
        'FAQ Answer',
        'avp_faq_page_meta_box_html',
        'faq',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_faq_page_meta_boxes');
 
function avp_faq_page_meta_box_html($post) {
    $answer = get_post_meta($post->ID, 'faq_answer', true);
    wp_nonce_field('avp_faq_page_save', 'avp_faq_page_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th><label for="faq_answer">Answer</label></th>
            <td>
                <?php
                wp_editor($answer, 'faq_answer', [
                    'textarea_name' => 'faq_answer',
                    'media_upload'  => false,
                    'textarea_rows' => 6,
                    'teeny'         => true,
                ]);
                ?>
            </td>
        </tr>
    </table>
    <p><small><strong>Tip:</strong> Use the Order field (Page Attributes box) to control accordion order. Lower number = appears first.</small></p>
    <?php
}
 
function avp_faq_page_save_meta($post_id) {
    if (!isset($_POST['avp_faq_page_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_faq_page_nonce'], 'avp_faq_page_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
 
    if (isset($_POST['faq_answer'])) {
        update_post_meta($post_id, 'faq_answer', wp_kses_post($_POST['faq_answer']));
    }
}
add_action('save_post_faq', 'avp_faq_page_save_meta');
 
 
// ── TESTIMONIALS CPT ─────────────────────────────────────────
 
function avp_register_testimonials_cpt() {
    register_post_type('testimonials', [
        'labels' => [
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new'       => 'Add New Testimonial',
            'add_new_item'  => 'Add New Testimonial',
            'edit_item'     => 'Edit Testimonial',
            'all_items'     => 'All Testimonials',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title', 'page-attributes'],
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_testimonials_cpt');
 
 
// ── TESTIMONIALS META BOX ─────────────────────────────────────
 
function avp_testimonials_meta_boxes() {
    add_meta_box(
        'testimonial_fields',
        'Testimonial Fields',
        'avp_testimonials_meta_box_html',
        'testimonials',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_testimonials_meta_boxes');
 
function avp_testimonials_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'testimonial_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
    $excerpt   = get_post_meta($post->ID, 'testimonial_excerpt', true);
    $link      = get_post_meta($post->ID, 'testimonial_link', true);
    $role      = get_post_meta($post->ID, 'testimonial_role', true);
 
    wp_nonce_field('avp_testimonial_save', 'avp_testimonial_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 200px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table textarea { width: 100%; }
        .avp-meta-table .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>
    <table class="form-table avp-meta-table">
        <tr>
            <th><label for="testimonial_role">Branch</label><br><small>Select the branch this testimonial is from</small></th>
            <td>
                <select id="testimonial_role" name="testimonial_role">
                    <option value="">— Select Branch —</option>
                    <?php
                    $branch_terms = get_terms(['taxonomy' => 'branch', 'hide_empty' => false]);
                    if (!empty($branch_terms) && !is_wp_error($branch_terms)):
                        foreach ($branch_terms as $branch_term):
                    ?>
                    <option value="<?php echo esc_attr($branch_term->name); ?>" <?php selected($role, $branch_term->name); ?>>
                        <?php echo esc_html($branch_term->name); ?>
                    </option>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="testimonial_excerpt">Excerpt / Preview Text</label><br><small>Short text shown on the card</small></th>
            <td><textarea id="testimonial_excerpt" name="testimonial_excerpt" rows="3" class="large-text"><?php echo esc_textarea($excerpt); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="testimonial_rating">Star Rating</label><br><small>1 to 5</small></th>
            <td>
                <select id="testimonial_rating" name="testimonial_rating">
                    <?php
                    $rating = get_post_meta($post->ID, 'testimonial_rating', true) ?: '5';
                    foreach ([1,2,3,4,5] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php selected($rating, $s); ?>><?php echo $s; ?> Star<?php echo $s > 1 ? 's' : ''; ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="testimonial_google_url">Google Review URL</label><br><small>Link to this specific Google review</small></th>
            <td><input type="text" id="testimonial_google_url" name="testimonial_google_url" value="<?php echo esc_attr(get_post_meta($post->ID, 'testimonial_google_url', true)); ?>" placeholder="https://maps.google.com/..."></td>
        </tr>
        <tr>
            <th><label for="testimonial_link">Read More Link</label><br><small>URL when card is clicked (leave blank for #)</small></th>
            <td><input type="text" id="testimonial_link" name="testimonial_link" value="<?php echo esc_attr($link); ?>" placeholder="#"></td>
        </tr>
        <tr><td colspan="2" class="section-heading">Card Image</td></tr>
        <tr>
            <th><label>Image</label></th>
            <td>
                <input type="hidden" id="testimonial_image" name="testimonial_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-testimonial-upload-btn" data-target="testimonial_image" data-preview="testimonial_image_preview">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($image_url) : ?>
                    <br><img id="testimonial_image_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="testimonial_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <p><small><strong>Title</strong> = the heading shown on the card. Use the <strong>Order</strong> field (Page Attributes) to control slider order.</small></p>
 
    <script>
    jQuery(document).ready(function($) {
        $('.avp-testimonial-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
 
function avp_testimonial_save_meta($post_id) {
    if (!isset($_POST['avp_testimonial_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_testimonial_nonce'], 'avp_testimonial_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
 
    if (isset($_POST['testimonial_excerpt'])) {
        update_post_meta($post_id, 'testimonial_excerpt', sanitize_textarea_field($_POST['testimonial_excerpt']));
    }
    if (isset($_POST['testimonial_link'])) {
        update_post_meta($post_id, 'testimonial_link', sanitize_text_field($_POST['testimonial_link']));
    }
    if (isset($_POST['testimonial_image'])) {
        update_post_meta($post_id, 'testimonial_image', absint($_POST['testimonial_image']));
    }
    if (isset($_POST['testimonial_role'])) {
        update_post_meta($post_id, 'testimonial_role', sanitize_text_field($_POST['testimonial_role']));
    }
    if (isset($_POST['testimonial_rating'])) {
    update_post_meta($post_id, 'testimonial_rating', absint($_POST['testimonial_rating']));
    }
    if (isset($_POST['testimonial_google_url'])) {
        update_post_meta($post_id, 'testimonial_google_url', sanitize_url($_POST['testimonial_google_url']));
    }
}
add_action('save_post_testimonials', 'avp_testimonial_save_meta');
// ── VIDEO TESTIMONIALS CPT (SHORTS) ───────────────────────────

function avp_register_video_testimonials_cpt() {
    register_post_type('video_testimonials', [
        'labels' => [
            'name'          => 'Shorts',
            'singular_name' => 'Short',
            'add_new'       => 'Add New Short',
            'add_new_item'  => 'Add New Short',
            'edit_item'     => 'Edit Short',
            'all_items'     => 'All Shorts',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-video-alt3',
        'supports'     => ['title', 'thumbnail', 'page-attributes'],
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_video_testimonials_cpt');

function avp_video_testimonials_meta_boxes() {
    add_meta_box(
        'video_testimonial_fields',
        'Short Fields',
        'avp_video_testimonials_meta_box_html',
        'video_testimonials',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_video_testimonials_meta_boxes');

function avp_video_testimonials_meta_box_html($post) {
    $video_url         = get_post_meta($post->ID, 'video_url', true);
    $patient_role      = get_post_meta($post->ID, 'patient_role', true);
    $video_target_type = get_post_meta($post->ID, 'video_target_type', true) ?: 'patient';
    $associated_doctor = get_post_meta($post->ID, 'associated_doctor', true);

    $doctors = get_posts([
        'post_type'      => 'doctors',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC'
    ]);

    wp_nonce_field('avp_video_testimonial_save', 'avp_video_testimonial_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 200px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table select { width: 100%; max-width: 400px; }
    </style>
    <table class="form-table avp-meta-table">
        <tr>
            <th><label for="video_url">Video URL</label><br><small>YouTube URL (e.g., https://www.youtube.com/watch?v=... or https://youtube.com/shorts/...)</small></th>
            <td><input type="text" id="video_url" name="video_url" value="<?php echo esc_attr($video_url); ?>" placeholder="https://www.youtube.com/watch?v=..."></td>
        </tr>
        <tr>
            <th><label for="video_target_type">Short / Video Type</label></th>
            <td>
                <select id="video_target_type" name="video_target_type">
                    <option value="patient" <?php selected($video_target_type, 'patient'); ?>>Patient Short</option>
                    <option value="doctor" <?php selected($video_target_type, 'doctor'); ?>>Doctor Short</option>
                </select>
            </td>
        </tr>
        <tr id="row_associated_doctor" style="<?php echo ($video_target_type === 'doctor') ? '' : 'display:none;'; ?>">
            <th><label for="associated_doctor">Choose Doctor</label><br><small>Associate this short with a specific doctor</small></th>
            <td>
                <select id="associated_doctor" name="associated_doctor">
                    <option value="">-- Select Doctor --</option>
                    <?php foreach ($doctors as $doc): ?>
                        <option value="<?php echo $doc->ID; ?>" <?php selected($associated_doctor, $doc->ID); ?>>
                            <?php echo esc_html($doc->post_title); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="patient_role">Patient Branch / Role / Location</label><br><small>Shown as subtitle (e.g., Al Seeb Branch)</small></th>
            <td><input type="text" id="patient_role" name="patient_role" value="<?php echo esc_attr($patient_role); ?>" placeholder="Al Seeb Branch"></td>
        </tr>
    </table>
    <p><small><strong>Title</strong> = name used only in WordPress admin list to manage shorts. Use the <strong>Order</strong> field (Page Attributes) to control slider order.</small></p>

    <script>
    jQuery(document).ready(function($) {
        $('#video_target_type').on('change', function() {
            if ($(this).val() === 'doctor') {
                $('#row_associated_doctor').show();
            } else {
                $('#row_associated_doctor').hide();
            }
        });
    });
    </script>
    <?php
}

function avp_video_testimonial_save_meta($post_id) {
    if (!isset($_POST['avp_video_testimonial_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_video_testimonial_nonce'], 'avp_video_testimonial_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['video_url'])) {
        update_post_meta($post_id, 'video_url', sanitize_url($_POST['video_url']));
    }
    if (isset($_POST['video_target_type'])) {
        update_post_meta($post_id, 'video_target_type', sanitize_text_field($_POST['video_target_type']));
    }
    if (isset($_POST['associated_doctor'])) {
        update_post_meta($post_id, 'associated_doctor', sanitize_text_field($_POST['associated_doctor']));
    }
    if (isset($_POST['patient_role'])) {
        update_post_meta($post_id, 'patient_role', sanitize_text_field($_POST['patient_role']));
    }
}
add_action('save_post_video_testimonials', 'avp_video_testimonial_save_meta');
/**
 * ============================================================
 * GALLERY CPT
 * Add this block to functions.php (after the blogs section)
 * ============================================================
 */
 
 
// ── STEP 1: REGISTER GALLERY CPT ─────────────────────────────
 
function avp_register_gallery_cpt() {
    register_post_type('gallery_item', [
        'labels' => [
            'name'          => 'Gallery',
            'singular_name' => 'Gallery Item',
            'add_new'       => 'Add New Image',
            'add_new_item'  => 'Add New Gallery Image',
            'edit_item'     => 'Edit Gallery Image',
            'all_items'     => 'All Gallery Images',
            'view_item'     => 'View Gallery Image',
            'search_items'  => 'Search Gallery',
        ],
        'public'       => false,          // no public single post URL needed
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-format-gallery',
        'supports'     => ['title', 'page-attributes'], // page-attributes = menu_order for sorting
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_gallery_cpt');
 
 
// ── STEP 2: GALLERY META BOX ──────────────────────────────────
 
function avp_gallery_meta_boxes() {
    add_meta_box(
        'gallery_item_fields',
        'Gallery Image Fields',
        'avp_gallery_meta_box_html',
        'gallery_item',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_gallery_meta_boxes');
 
function avp_gallery_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'gallery_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
    $caption   = get_post_meta($post->ID, 'gallery_caption', true);
 
    wp_nonce_field('avp_gallery_save', 'avp_gallery_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 200px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table textarea { width: 100%; }
        .avp-meta-table .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>
 
    <table class="form-table avp-meta-table">
        <tr><td colspan="2" class="section-heading">Image Details</td></tr>
        <tr>
            <th><label for="gallery_caption">Caption</label><br><small>Text shown on hover / lightbox (e.g. Abhyanga Therapy)</small></th>
            <td><input type="text" id="gallery_caption" name="gallery_caption" value="<?php echo esc_attr($caption); ?>" placeholder="e.g. Abhyanga Therapy"></td>
        </tr>
        <tr>
            <th><label>Gallery Image</label><br><small>The image displayed in the gallery grid</small></th>
            <td>
                <input type="hidden" id="gallery_image" name="gallery_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-gallery-upload-btn" data-target="gallery_image" data-preview="gallery_image_preview">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($image_url) : ?>
                    <br><img id="gallery_image_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="gallery_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <p><small><strong>Title</strong> = internal label (e.g. "Abhyanga Room"). Use the <strong>Order</strong> field (Page Attributes box on the right) to control the display order — lower number appears first.</small></p>
 
    <script>
    jQuery(document).ready(function($) {
        $('.avp-gallery-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({
                title: 'Select Gallery Image',
                button: { text: 'Use This Image' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
 
 
// ── STEP 3: SAVE GALLERY META ─────────────────────────────────
 
function avp_gallery_save_meta($post_id) {
    if (!isset($_POST['avp_gallery_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_gallery_nonce'], 'avp_gallery_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
 
    if (isset($_POST['gallery_caption'])) {
        update_post_meta($post_id, 'gallery_caption', sanitize_text_field($_POST['gallery_caption']));
    }
    if (isset($_POST['gallery_image'])) {
        update_post_meta($post_id, 'gallery_image', absint($_POST['gallery_image']));
    }
}
add_action('save_post_gallery_item', 'avp_gallery_save_meta');
                    
/**
 * ============================================================
 * ABOUT US PAGE — DYNAMIC CPT + META FIELDS
 * Paste this block into functions.php (after the gallery section)
 * ============================================================
 */
// ── STEP 1: REGISTER ABOUT_SECTION CPT ───────────────────────

function avp_register_about_section_cpt() {
    register_post_type('about_section', [
        'labels' => [
            'name'          => 'About Us Sections',
            'singular_name' => 'About Section',
            'add_new'       => 'Add New Section',
            'add_new_item'  => 'Add New About Section',
            'edit_item'     => 'Edit About Section',
            'all_items'     => 'All About Sections',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-info-outline',
        'supports'     => ['title', 'page-attributes'], // page-attributes = menu_order for ordering
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_about_section_cpt');
// ── STEP 2: ABOUT SECTION META BOX ───────────────────────────

function avp_about_section_meta_boxes() {
    add_meta_box(
        'about_section_fields',
        'About Section Fields',
        'avp_about_section_meta_box_html',
        'about_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_about_section_meta_boxes');

function avp_about_section_meta_box_html($post) {
    $layout         = get_post_meta($post->ID, 'about_layout', true);
    $bg_color       = get_post_meta($post->ID, 'about_bg_color', true);
    $subtitle       = get_post_meta($post->ID, 'about_subtitle', true);
    $title          = get_post_meta($post->ID, 'about_title', true);
    $content        = get_post_meta($post->ID, 'about_content', true);
    $image_id       = get_post_meta($post->ID, 'about_image', true);
    $image_url      = $image_id ? wp_get_attachment_url($image_id) : '';
    $image_position = get_post_meta($post->ID, 'about_image_position', true) ?: 'left';
    $list_items     = get_post_meta($post->ID, 'about_list_items', true);
    $list_items_raw = $list_items ? json_decode($list_items, true) : [];
    if (!is_array($list_items_raw)) $list_items_raw = [];
    $counters_raw  = get_post_meta($post->ID, 'about_counters', true);
    $counters_data = $counters_raw ? json_decode($counters_raw, true) : [];
    if (!is_array($counters_data)) $counters_data = [];
    $title_2 = get_post_meta($post->ID, 'about_title_2', true);
    $content_2 = get_post_meta($post->ID, 'about_content_2', true);

    wp_nonce_field('avp_about_section_save', 'avp_about_section_nonce');
    ?>
    <style>
        .avp-about-meta th { width: 220px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-about-meta td { padding: 10px; }
        .avp-about-meta input[type=text],
        .avp-about-meta textarea,
        .avp-about-meta select { width: 100%; }
        .avp-about-meta .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
        .list-item-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
        .list-item-row input { flex: 1; }
        .list-item-row .list-link-input { flex: 0 0 220px; }
        .remove-list-item { color: #b32d2e; border: none; background: none; font-size: 20px; cursor: pointer; line-height: 1; }
        #add-list-item { margin-top: 6px; }
        .counter-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
        .counter-row input { flex: 1; }
        .remove-counter { color: #b32d2e; border: none; background: none; font-size: 20px; cursor: pointer; line-height: 1; }
        #add-counter { margin-top: 6px; }
    </style>

    <table class="form-table avp-about-meta">

        <tr><td colspan="2" class="section-heading">Section Settings</td></tr>

        <tr>
            <th><label for="about_layout">Layout Type</label><br>
                <small>Choose what this section displays</small></th>
            <td>
                <select id="about_layout" name="about_layout">
                    <option value="text_image" <?php selected($layout, 'text_image'); ?>>Image + Text (side by side)</option>
                    <option value="full_text"  <?php selected($layout, 'full_text');  ?>>Full Width Text Only</option>
                    <option value="why_choose" <?php selected($layout, 'why_choose'); ?>>Why Choose (bg image + counters)</option>
                    <option value="vision_mission" <?php selected($layout, 'vision_mission'); ?>>Vision & Mission (2 titles + image)</option>
                </select>
            </td>
        </tr>

        <tr>
            <th><label for="about_bg_color">Background Colour</label><br>
                <small>Hex value e.g. #F4F7F4 or #ffffff</small></th>
            <td><input type="text" id="about_bg_color" name="about_bg_color"
                       value="<?php echo esc_attr($bg_color); ?>"
                       placeholder="#ffffff"></td>
        </tr>

        <tr><td colspan="2" class="section-heading">Content</td></tr>

        <tr>
            <th><label for="about_subtitle">Subtitle</label><br>
                <small>Small label above the title (optional)</small></th>
            <td><input type="text" id="about_subtitle" name="about_subtitle"
                       value="<?php echo esc_attr($subtitle); ?>"
                       placeholder="e.g. About Me"></td>
        </tr>

        <tr>
    <th><label for="about_title">Section Title</label><br>
        <small>Use &lt;span&gt; tags for coloured words</small></th>
    <td><textarea id="about_title" name="about_title" rows="2"
                  class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
</tr>

<tr>
    <th><label for="about_content">Section 1 Content</label><br>
        <small>Paragraph shown under the Section Title above (e.g. Vision text)</small></th>
    <td>
        <?php
        wp_editor($content, 'about_content', [
            'textarea_name' => 'about_content',
            'media_upload'  => false,
            'textarea_rows' => 6,
            'teeny'         => false,
        ]);
        ?>
    </td>
</tr>

<tr>
    <th><label for="about_title_2">Section 2 Title</label><br>
        <small>Only used for "Vision & Mission" layout — e.g. OUR MISSION. Use
        &lt;span&gt; for coloured words.</small></th>
    <td><input type="text" id="about_title_2" name="about_title_2"
               value="<?php echo esc_attr($title_2); ?>"
               placeholder="e.g. OUR MISSION"></td>
</tr>

<tr>
    <th><label for="about_content_2">Section 2 Content</label><br>
        <small>Paragraph shown under Section 2 Title (e.g. Mission text)</small></th>
    <td>
        <?php
        wp_editor($content_2, 'about_content_2', [
            'textarea_name' => 'about_content_2',
            'media_upload'  => false,
            'textarea_rows' => 6,
            'teeny'         => false,
        ]);
        ?>
    </td>
</tr>

<tr>
    <th><label>List Items</label><br>
        <small>Optional bullet points. Used by "Image + Text" and "Full Width Text"
        layouts. For "Vision & Mission", these appear as extra bullets below Section 2's
        paragraph (leave empty if not needed).<br>
        Add a link URL to make the item a hyperlink (leave blank for plain text).</small></th>
    <td>
        <input type="hidden" id="about_list_items_json" name="about_list_items_json"
               value="<?php echo esc_attr(json_encode($list_items_raw)); ?>">
        <div id="list-items-container">
            <?php foreach ($list_items_raw as $li) :
                $li_text = isset($li['text']) ? $li['text'] : '';
                $li_link = isset($li['link']) ? $li['link'] : '';
            ?>
            <div class="list-item-row">
                <input type="text" class="list-item-text" value="<?php echo esc_attr($li_text); ?>" placeholder="List item text">
                <input type="text" class="list-item-link list-link-input" value="<?php echo esc_attr($li_link); ?>" placeholder="Link URL (optional)">
                <button type="button" class="remove-list-item" title="Remove">&times;</button>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="add-list-item" class="button">+ Add List Item</button>
    </td>
</tr>

        <tr><td colspan="2" class="section-heading">Counters <small style="font-weight:normal">(only used when Layout Type = "Why Choose")</small></td></tr>
<tr>
    <th><label>Counters</label><br>
        <small>Add as many stat boxes as you need — Treatments, Therapies, Patients, Branches, Doctors, etc.<br>
        Wrap the "+" in &lt;span&gt; if you want it styled separately, e.g. <code>800&lt;span&gt;+&lt;/span&gt;</code></small></th>
    <td>
        <input type="hidden" id="about_counters_json" name="about_counters_json"
               value="<?php echo esc_attr(json_encode($counters_data)); ?>">
        <div id="counters-container">
            <?php foreach ($counters_data as $c) :
                $c_num   = isset($c['num'])   ? $c['num']   : '';
                $c_label = isset($c['label']) ? $c['label'] : '';
            ?>
            <div class="counter-row">
                <input type="text" class="counter-num-input" value="<?php echo esc_attr($c_num); ?>" placeholder="800<span>+</span>">
                <input type="text" class="counter-label-input" value="<?php echo esc_attr($c_label); ?>" placeholder="Therapies">
                <button type="button" class="remove-counter" title="Remove">&times;</button>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="add-counter" class="button">+ Add Counter</button>
    </td>
</tr>

        <tr><td colspan="2" class="section-heading">Image (for Image + Text layout)</td></tr>

        <tr>
            <th><label for="about_image_position">Image Position</label></th>
            <td>
                <select id="about_image_position" name="about_image_position">
                    <option value="left"  <?php selected($image_position, 'left');  ?>>Left</option>
                    <option value="right" <?php selected($image_position, 'right'); ?>>Right</option>
                </select>
            </td>
        </tr>

        <tr>
            <th><label>Section Image</label></th>
            <td>
                <input type="hidden" id="about_image" name="about_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-about-upload-btn"
                        data-target="about_image"
                        data-preview="about_image_preview">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($image_url) : ?>
                    <br><img id="about_image_preview" src="<?php echo esc_url($image_url); ?>"
                             style="max-width:300px;margin-top:8px;display:block;">
                <?php else : ?>
                    <img id="about_image_preview" src=""
                         style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>

    </table>

    <p><small><strong>Order</strong> (Page Attributes box on the right) controls the display order on the About page — lower number = appears first.</small></p>

    <script>
    jQuery(document).ready(function($) {

        // ── List items sync ──────────────────────────────────
        function syncListJson() {
            var items = [];
            $('#list-items-container .list-item-row').each(function() {
                var t = $(this).find('.list-item-text').val().trim();
                var l = $(this).find('.list-item-link').val().trim();
                if (t) items.push({ text: t, link: l });
            });
            $('#about_list_items_json').val(JSON.stringify(items));
        }
        $('#post').on('submit', syncListJson);
        $('#publish, #save-post').on('click', syncListJson);

        $('#add-list-item').on('click', function() {
            $('#list-items-container').append(
                '<div class="list-item-row">' +
                '<input type="text" class="list-item-text" value="" placeholder="List item text">' +
                '<input type="text" class="list-item-link list-link-input" value="" placeholder="Link URL (optional)">' +
                '<button type="button" class="remove-list-item" title="Remove">&times;</button>' +
                '</div>'
            );
        });

        $(document).on('click', '.remove-list-item', function() {
            $(this).closest('.list-item-row').remove();
        });

        // ── Image uploader ───────────────────────────────────
        $('.avp-about-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({
                title: 'Select Section Image',
                button: { text: 'Use This Image' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });

        function syncCountersJson() {
            var counters = [];
            $('#counters-container .counter-row').each(function() {
                var n = $(this).find('.counter-num-input').val().trim();
                var l = $(this).find('.counter-label-input').val().trim();
                if (n || l) counters.push({ num: n, label: l });
            });
            $('#about_counters_json').val(JSON.stringify(counters));
            }

            $('#post').on('submit', syncCountersJson);
            $('#publish, #save-post').on('click', syncCountersJson);

            $('#add-counter').on('click', function() {
                $('#counters-container').append(
                    '<div class="counter-row">' +
                    '<input type="text" class="counter-num-input" value="" placeholder="800<span>+</span>">' +
                    '<input type="text" class="counter-label-input" value="" placeholder="Therapies">' +
                    '<button type="button" class="remove-counter" title="Remove">&times;</button>' +
                    '</div>'
                );
            });

            $(document).on('click', '.remove-counter', function() {
                $(this).closest('.counter-row').remove();
            });

    });
    </script>
    <?php
}
// ── STEP 3: SAVE ABOUT SECTION META ──────────────────────────

function avp_about_section_save_meta($post_id) {
    if (!isset($_POST['avp_about_section_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_about_section_nonce'], 'avp_about_section_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $text_fields = ['about_layout', 'about_bg_color', 'about_subtitle', 'about_image_position'];
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }

    // Title allows <span> tags
    if (isset($_POST['about_title'])) {
        $clean = wp_kses(wp_unslash($_POST['about_title']), [
            'span' => ['class' => [], 'style' => []],
            'br'   => [],
        ]);
        update_post_meta($post_id, 'about_title', $clean);
    }

    if (isset($_POST['about_title_2'])) {
    $clean2 = wp_kses(wp_unslash($_POST['about_title_2']), [
        'span' => ['class' => [], 'style' => []],
        'br'   => [],
    ]);
    update_post_meta($post_id, 'about_title_2', $clean2);
}

    // Content — full HTML via wp_editor
    // Save raw so wpautop() on output handles paragraph spacing correctly
    // Section 2 content — same handling as about_content above
if (isset($_POST['about_content_2'])) {
    $raw_content_2   = wp_unslash($_POST['about_content_2']);
    $clean_content_2 = wp_kses_post($raw_content_2);
    update_post_meta($post_id, 'about_content_2', $clean_content_2);
}

    // Image ID
    if (isset($_POST['about_image'])) {
        update_post_meta($post_id, 'about_image', absint($_POST['about_image']));
    }

    // List items JSON
    if (isset($_POST['about_list_items_json'])) {
        $raw   = stripslashes($_POST['about_list_items_json']);
        $items = json_decode($raw, true);
        if (!is_array($items)) $items = [];
        $clean = [];
        foreach ($items as $item) {
            $t = sanitize_text_field($item['text'] ?? '');
            $l = esc_url_raw($item['link'] ?? '');
            if ($t) $clean[] = ['text' => $t, 'link' => $l];
        }
        update_post_meta($post_id, 'about_list_items', json_encode($clean));
    }

    if (isset($_POST['about_counters_json'])) {
    $raw      = stripslashes($_POST['about_counters_json']);
    $counters = json_decode($raw, true);
    if (!is_array($counters)) $counters = [];
    $clean = [];
    foreach ($counters as $c) {
        $num   = wp_kses(wp_unslash($c['num'] ?? ''), ['span' => ['class' => [], 'style' => []]]);
        $label = sanitize_text_field($c['label'] ?? '');
        if ($num || $label) $clean[] = ['num' => $num, 'label' => $label];
    }
    update_post_meta($post_id, 'about_counters', json_encode($clean));
                    if (isset($_POST['about_content'])) {
    update_post_meta($post_id, 'about_content', wp_kses_post(wp_unslash($_POST['about_content'])));
}
    }
}
add_action('save_post_about_section', 'avp_about_section_save_meta');
// ── STEP 4: ACF — ABOUT PAGE GLOBAL FIELDS ───────────────────
// (banner image, page title, why-choose bg, counters — things
//  that belong to the page itself rather than individual sections)

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    // We attach these to a WP Page whose slug is 'about'
    acf_add_local_field_group([
        'key'   => 'group_about_page_global',
        'title' => 'About Page — Global Settings',
        'fields' => [
            [
                'key'           => 'field_about_banner_image',
                'label'         => 'Banner Background Image',
                'name'          => 'about_banner_image',
                'type'          => 'image',
                'return_format' => 'url',
                'instructions'  => 'Large background image shown in the page header.',
            ],
            [
                'key'          => 'field_about_page_title',
                'label'        => 'Page Header Title',
                'name'         => 'about_page_title',
                'type'         => 'textarea',
                'rows'         => 2,
                'instructions' => 'Title shown over the banner. Use line breaks as needed.',
            ],
            [
                'key'           => 'field_about_why_bg',
                'label'         => '"Why Choose" Background Image',
                'name'          => 'about_why_bg',
                'type'          => 'image',
                'return_format' => 'url',
                'instructions'  => 'Background image for the Why Choose section.',
            ],
            [
                'key'          => 'field_about_why_title',
                'label'        => '"Why Choose" Section Title',
                'name'         => 'about_why_title',
                'type'         => 'textarea',
                'rows'         => 2,
                'instructions' => 'Use <span> for coloured words.',
            ],
            [
                'key'          => 'field_about_why_list',
                'label'        => '"Why Choose" Bullet Points',
                'name'         => 'about_why_list',
                'type'         => 'textarea',
                'rows'         => 6,
                'instructions' => 'One bullet point per line.',
            ],
            // Counters
            [
                'key'          => 'field_about_counter_1_num',
                'label'        => 'Counter 1 — Number',
                'name'         => 'about_counter_1_num',
                'type'         => 'text',
                'placeholder'  => '800 +',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_1_label',
                'label'        => 'Counter 1 — Label',
                'name'         => 'about_counter_1_label',
                'type'         => 'text',
                'placeholder'  => 'Therapies',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_2_num',
                'label'        => 'Counter 2 — Number',
                'name'         => 'about_counter_2_num',
                'type'         => 'text',
                'placeholder'  => '1000 +',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_2_label',
                'label'        => 'Counter 2 — Label',
                'name'         => 'about_counter_2_label',
                'type'         => 'text',
                'placeholder'  => 'Patients',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_3_num',
                'label'        => 'Counter 3 — Number',
                'name'         => 'about_counter_3_num',
                'type'         => 'text',
                'placeholder'  => '3500 +',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_3_label',
                'label'        => 'Counter 3 — Label',
                'name'         => 'about_counter_3_label',
                'type'         => 'text',
                'placeholder'  => 'Treatments',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_4_num',
                'label'        => 'Counter 4 — Number',
                'name'         => 'about_counter_4_num',
                'type'         => 'text',
                'placeholder'  => '05 +',
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_about_counter_4_label',
                'label'        => 'Counter 4 — Label',
                'name'         => 'about_counter_4_label',
                'type'         => 'text',
                'placeholder'  => 'Branches',
                'wrapper'      => ['width' => '50'],
            ],
        ],
        'location' => [[['param' => 'page', 'operator' => '==', 'value' => avp_page_id('about')]]],
        'active'   => true,
    ]);
});
// ── FORCE CLASSIC EDITOR FOR about_section CPT ───────────────
add_filter('use_block_editor_for_post_type', function ($use, $post_type) {
    if ($post_type === 'about_section') return false;
    return $use;
}, 10, 2);
/**
 * ============================================================
 * BLOGS — CPT + DYNAMIC SECTIONS (paste this block into functions.php)
 *
 * Structure on the single blog page:
 *   1. Main Heading   -> post title (no field needed)
 *   2. Opening Para   -> blog_opening_para
 *   3. Main Image     -> blog_main_image
 *   4. Paragraph(s)   -> blog_intro_content (rich text)
 *   5+. Unlimited "Section Title + Section Content" blocks via
 *       the "+ Add New Section" button (blog_sections, JSON)
 *
 * NOTE: If you already have register_post_type('blogs', ...)
 * somewhere else in functions.php, delete the duplicate below
 * to avoid a "Cannot redeclare function" fatal error.
 * ============================================================
 */
// ── STEP 1: REGISTER BLOGS CPT ───────────────────────────────

function avp_register_blogs_cpt() {
    register_post_type('blogs', [
        'labels' => [
            'name'          => 'Blogs',
            'singular_name' => 'Blog',
            'add_new'       => 'Add New Blog',
            'add_new_item'  => 'Add New Blog Post',
            'edit_item'     => 'Edit Blog Post',
            'all_items'     => 'All Blogs',
            'view_item'     => 'View Blog Post',
            'search_items'  => 'Search Blogs',
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-edit-page',
        'supports'     => ['title'],
        'rewrite'      => ['slug' => 'blogs', 'with_front' => false],
    ]);
}
add_action('init', 'avp_register_blogs_cpt');
// ── STEP 2: REWRITE RULE FOR /blogs/{slug}/ ──────────────────

add_action('init', function () {
    add_rewrite_rule(
        '^blogs/([^/]+)/?$',
        'index.php?blogs=$matches[1]',
        'top'
    );
}, 1);
// ── STEP 3: FORCE-ROUTE AT PARSE_REQUEST TIME ────────────────
// Mirrors the treatments / wellness_programs hooks already in your file —
// guarantees /blogs/{slug} resolves to single-blog.php directly.

add_action('parse_request', function ($wp) {
    if (is_admin()) return;

    $path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path     = trim(str_ireplace('cacoman', '', $path), '/');
    $segments = array_values(array_filter(explode('/', $path)));

    // Must be exactly /blogs/{slug}/
    if (count($segments) !== 2 || $segments[0] !== 'blogs') return;

    $slug = $segments[1];

    $blog = get_posts([
        'post_type'   => 'blogs',
        'name'        => $slug,
        'numberposts' => 1,
        'post_status' => 'publish',
    ]);

    if (empty($blog)) return;

    global $post, $wp_query;
    $post = $blog[0];
    setup_postdata($post);

    $wp_query->is_404  = false;
    $wp_query->is_page = true;
    status_header(200);

    $file = get_template_directory() . '/single-blog.php';
    if (file_exists($file)) {
        include $file;
        exit;
    }
}, 1);
// ── STEP 4: MAIN CONTENT META BOX (card + banner + opening fields) ──

function avp_blog_meta_boxes() {
    add_meta_box('blog_fields', 'Blog Content Fields', 'avp_blog_meta_box_html', 'blogs', 'normal', 'high');
}
add_action('add_meta_boxes', 'avp_blog_meta_boxes');

function avp_blog_meta_box_html($post) {
    $card_excerpt      = get_post_meta($post->ID, 'blog_card_excerpt', true);
    $card_image_id     = get_post_meta($post->ID, 'blog_card_image', true);
    $card_image_url    = $card_image_id ? wp_get_attachment_url($card_image_id) : '';
    $banner_image_id   = get_post_meta($post->ID, 'blog_banner_image', true);
    $banner_image_url  = $banner_image_id ? wp_get_attachment_url($banner_image_id) : '';
    $opening_para      = get_post_meta($post->ID, 'blog_opening_para', true);
    $main_image_id     = get_post_meta($post->ID, 'blog_main_image', true);
    $main_image_url    = $main_image_id ? wp_get_attachment_url($main_image_id) : '';
    $intro_content     = get_post_meta($post->ID, 'blog_intro_content', true);

    wp_nonce_field('avp_blog_save', 'avp_blog_nonce');
    ?>
    <style>
        .avp-meta-table th { width: 220px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .avp-meta-table td { padding: 10px; }
        .avp-meta-table input[type=text], .avp-meta-table textarea { width: 100%; }
        .avp-meta-table .section-heading { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>

    <table class="form-table avp-meta-table">
        <tr><td colspan="2" class="section-heading">Listing Card <small style="font-weight:normal">(shown on the /blogs/ page)</small></td></tr>
        <tr>
            <th><label for="blog_card_excerpt">Card Excerpt</label><br><small>Short preview text shown on the blog listing card</small></th>
            <td><textarea id="blog_card_excerpt" name="blog_card_excerpt" rows="3" class="large-text"><?php echo esc_textarea($card_excerpt); ?></textarea></td>
        </tr>
        <tr>
            <th><label>Card Image</label><br><small>Thumbnail shown on the blog listing card and on the "Recent Blog" slider</small></th>
            <td>
                <input type="hidden" id="blog_card_image" name="blog_card_image" value="<?php echo esc_attr($card_image_id); ?>">
                <button type="button" class="button avp-blog-upload-btn" data-target="blog_card_image" data-preview="blog_card_image_preview">
                    <?php echo $card_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($card_image_url): ?>
                    <br><img id="blog_card_image_preview" src="<?php echo esc_url($card_image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else: ?>
                    <img id="blog_card_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>

        <tr><td colspan="2" class="section-heading">Single Page Content</td></tr>
        <tr>
            <th><label>Page Banner Image</label><br><small>Background image for the page header banner</small></th>
            <td>
                <input type="hidden" id="blog_banner_image" name="blog_banner_image" value="<?php echo esc_attr($banner_image_id); ?>">
                <button type="button" class="button avp-blog-upload-btn" data-target="blog_banner_image" data-preview="blog_banner_image_preview">
                    <?php echo $banner_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($banner_image_url): ?>
                    <br><img id="blog_banner_image_preview" src="<?php echo esc_url($banner_image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else: ?>
                    <img id="blog_banner_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label for="blog_opening_para">Opening Paragraph</label><br><small>Intro text shown right under the heading, before the main image</small></th>
            <td><textarea id="blog_opening_para" name="blog_opening_para" rows="4" class="large-text"><?php echo esc_textarea($opening_para); ?></textarea></td>
        </tr>
        <tr>
            <th><label>Main Content Image</label><br><small>Large image shown after the opening paragraph</small></th>
            <td>
                <input type="hidden" id="blog_main_image" name="blog_main_image" value="<?php echo esc_attr($main_image_id); ?>">
                <button type="button" class="button avp-blog-upload-btn" data-target="blog_main_image" data-preview="blog_main_image_preview">
                    <?php echo $main_image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <?php if ($main_image_url): ?>
                    <br><img id="blog_main_image_preview" src="<?php echo esc_url($main_image_url); ?>" style="max-width:300px;margin-top:8px;display:block;">
                <?php else: ?>
                    <img id="blog_main_image_preview" src="" style="max-width:300px;margin-top:8px;display:none;">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label for="blog_intro_content">Paragraph(s) After Main Image</label></th>
            <td>
                <?php
                wp_editor($intro_content, 'blog_intro_content', [
                    'textarea_name' => 'blog_intro_content',
                    'media_upload'  => false,
                    'textarea_rows' => 6,
                    'teeny'         => false,
                ]);
                ?>
            </td>
        </tr>
    </table>

    <script>
    jQuery(document).ready(function($) {
        $('.avp-blog-upload-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput  = $('#' + $(this).data('target'));
            var previewImg   = $('#' + $(this).data('preview'));
            var uploadButton = $(this);
            var frame = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                targetInput.val(attachment.id);
                previewImg.attr('src', attachment.url).show();
                uploadButton.text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_blog_save_meta($post_id) {
    if (!isset($_POST['avp_blog_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_blog_nonce'], 'avp_blog_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['blog_card_excerpt'])) {
        update_post_meta($post_id, 'blog_card_excerpt', sanitize_textarea_field($_POST['blog_card_excerpt']));
    }
    if (isset($_POST['blog_card_image'])) {
        update_post_meta($post_id, 'blog_card_image', absint($_POST['blog_card_image']));
    }
    if (isset($_POST['blog_banner_image'])) {
        update_post_meta($post_id, 'blog_banner_image', absint($_POST['blog_banner_image']));
    }
    if (isset($_POST['blog_opening_para'])) {
        update_post_meta($post_id, 'blog_opening_para', sanitize_textarea_field($_POST['blog_opening_para']));
    }
    if (isset($_POST['blog_main_image'])) {
        update_post_meta($post_id, 'blog_main_image', absint($_POST['blog_main_image']));
    }
    if (isset($_POST['blog_intro_content'])) {
        update_post_meta($post_id, 'blog_intro_content', wp_kses_post($_POST['blog_intro_content']));
    }
}
add_action('save_post_blogs', 'avp_blog_save_meta');
// ── STEP 5: SECTIONS REPEATER (the "FAQ-style, but infinite" part) ──
// Stored as JSON in post meta 'blog_sections': [{title, content}, ...]
// Each row gets its own rich text editor. New rows get a live TinyMCE
// instance via wp.editor.initialize() so editors can keep clicking
// "+ Add New Section" forever.

function avp_blog_sections_meta_box() {
    add_meta_box('blog_sections_box', 'Blog Sections', 'avp_blog_sections_meta_box_html', 'blogs', 'normal', 'high');
}
add_action('add_meta_boxes', 'avp_blog_sections_meta_box');

function avp_blog_sections_meta_box_html($post) {
    $sections = get_post_meta($post->ID, 'blog_sections', true);
    $sections = (!empty($sections) && is_string($sections)) ? json_decode($sections, true) : [];
    if (!is_array($sections)) $sections = [];

    wp_nonce_field('avp_blog_sections_save', 'avp_blog_sections_nonce');
    ?>
    <input type="hidden" name="avp_blog_sections_submitted" value="1">

    <p><small>Each section below renders as an H3 heading + its own content on the blog page.</small></p>

    <div id="blog-sections-container">
        <?php foreach ($sections as $i => $sec):
            $sec_title   = $sec['title']   ?? '';
            $sec_content = $sec['content'] ?? '';
            $editor_id   = 'blog_section_content_' . $i;
        ?>
        <div class="blog-section-row" data-index="<?php echo (int)$i; ?>">
            <button type="button" class="remove-blog-section" title="Remove Section">&times;</button>
            <p>
                <label><strong>Section Title</strong></label><br>
                <input type="text"
                       name="blog_section_title_<?php echo (int)$i; ?>"
                       class="blog-section-title"
                       style="width:100%;"
                       value="<?php echo esc_attr($sec_title); ?>"
                       placeholder="e.g. Benefits of Abhyanga">
            </p>
            <p><label><strong>Section Content</strong></label></p>
            <?php
            wp_editor($sec_content, $editor_id, [
                'textarea_name' => 'blog_section_content_' . $i,
                'textarea_rows' => 8,
                'media_upload'  => false,
                'teeny'         => false,
            ]);
            ?>
        </div>
        <?php endforeach; ?>
    </div>

    <p><button type="button" id="add-blog-section" class="button button-primary">+ Add New Section</button></p>

    <style>
        .blog-section-row { background:#f9f9f9; border:1px solid #ddd; padding:14px; margin-bottom:16px; border-radius:4px; position:relative; }
        .remove-blog-section { position:absolute; top:10px; right:10px; color:#b32d2e; cursor:pointer; border:none; background:none; font-size:22px; line-height:1; z-index:5; }
    </style>

    <script>
    jQuery(document).ready(function($) {
        var sectionCount = <?php echo (int) count($sections); ?>;

        // Force ALL tinymce editors to save before form submits
        $('#post').on('submit', function() {
            if (typeof tinymce !== 'undefined') {
                $.each(tinymce.editors, function(i, ed) {
                    try { ed.save(); } catch(e) {}
                });
            }
        });

        $('#add-blog-section').on('click', function() {
            var idx      = sectionCount++;
            var editorId = 'blog_section_content_' + idx;

            var $row = $(
                '<div class="blog-section-row" data-index="' + idx + '">' +
                    '<button type="button" class="remove-blog-section" title="Remove">&times;</button>' +
                    '<p><label><strong>Section Title</strong></label><br>' +
                    '<input type="text" name="blog_section_title_' + idx + '" ' +
                    'class="blog-section-title" style="width:100%;" placeholder="e.g. Benefits of Abhyanga"></p>' +
                    '<p><label><strong>Section Content</strong></label></p>' +
                    '<textarea id="' + editorId + '" name="blog_section_content_' + idx + '" ' +
                    'rows="8" style="width:100%;display:block;"></textarea>' +
                '</div>'
            );
            $('#blog-sections-container').append($row);

            // Wait for DOM then init TinyMCE
            setTimeout(function() {
                var tryInit = function(attempt) {
                    attempt = attempt || 0;
                    if (attempt > 20) return;

                    if (typeof tinymce === 'undefined' || !tinyMCEPreInit || !tinyMCEPreInit.mceInit) {
                        return setTimeout(function(){ tryInit(attempt+1); }, 300);
                    }

                    var keys = Object.keys(tinyMCEPreInit.mceInit);
                    if (!keys.length) {
                        return setTimeout(function(){ tryInit(attempt+1); }, 300);
                    }

                    // Make sure the textarea exists and is visible
                    var $ta = $('#' + editorId);
                    if (!$ta.length) {
                        return setTimeout(function(){ tryInit(attempt+1); }, 300);
                    }

                    var base = $.extend(true, {},
                        tinyMCEPreInit.mceInit['blog_intro_content'] ||
                        tinyMCEPreInit.mceInit[keys[0]]
                    );

                    base.selector         = '#' + editorId;
                    base.id               = editorId;
                    base.wp_autoresize_on = false;
                    base.readonly         = false;
                    
                    // CRITICAL: ensure textarea gets content on save
                    var origSetup = base.setup;
                    base.setup = function(editor) {
                        if (origSetup) origSetup(editor);
                        editor.on('change input keyup paste', function() {
                            editor.save();
                        });
                        // Also save right before form submit
                        editor.on('submit', function() {
                            editor.save();
                        });
                    };

                    if (tinymce.get(editorId)) {
                        tinymce.get(editorId).remove();
                    }

                    tinymce.init(base);

                    // Quicktags
                    if (typeof QTags !== 'undefined' && tinyMCEPreInit.qtInit) {
                        var qtKeys = Object.keys(tinyMCEPreInit.qtInit);
                        var qtBase = tinyMCEPreInit.qtInit['blog_intro_content']
                                   || (qtKeys.length ? tinyMCEPreInit.qtInit[qtKeys[0]] : {});
                        QTags($.extend({}, qtBase, { id: editorId }));
                    }
                };
                tryInit(0);
            }, 100);
        });

        $(document).on('click', '.remove-blog-section', function() {
            var $row     = $(this).closest('.blog-section-row');
            var idx      = $row.data('index');
            var editorId = 'blog_section_content_' + idx;
            if (typeof tinymce !== 'undefined' && tinymce.get(editorId)) {
                tinymce.get(editorId).remove();
            }
            $row.remove();
        });
    });
    </script>
    <?php
}

function avp_blog_sections_save($post_id) {
    if (!isset($_POST['avp_blog_sections_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_blog_sections_nonce'], 'avp_blog_sections_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (!isset($_POST['avp_blog_sections_submitted'])) return;

    $clean   = [];
    $indices = [];

    foreach ($_POST as $key => $val) {
        if (preg_match('/^blog_section_title_(\d+)$/', $key, $m)) {
            $indices[] = (int)$m[1];
        }
    }
    sort($indices);

    foreach ($indices as $i) {
        $title   = sanitize_text_field(wp_unslash($_POST['blog_section_title_'   . $i] ?? ''));
        $content = wp_kses_post(wp_unslash($_POST['blog_section_content_' . $i] ?? ''));
        if ($title || $content) {
            $clean[] = ['title' => $title, 'content' => $content];
        }
    }

    update_post_meta($post_id, 'blog_sections', wp_slash(json_encode($clean)));
}
add_action('save_post_blogs', 'avp_blog_sections_save');
add_action('admin_footer', function() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'blogs') return;
    ?>
    <script>
    (function($) {
        // Intercept the form submission at the earliest possible point
        var form = document.getElementById('post');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            // 1. Save all TinyMCE editors
            if (typeof tinymce !== 'undefined') {
                for (var i = 0; i < tinymce.editors.length; i++) {
                    var ed = tinymce.editors[i];
                    if (ed && !ed.isHidden()) {
                        ed.save();
                        // Also manually copy content to textarea
                        var ta = document.getElementById(ed.id);
                        if (ta) {
                            ta.removeAttribute('disabled');
                            ta.value = ed.getContent();
                        }
                    }
                }
            }
            // 2. Enable ALL textareas that might be disabled
            var textareas = form.querySelectorAll('textarea[name^="blog_section_content_"]');
            for (var j = 0; j < textareas.length; j++) {
                textareas[j].removeAttribute('disabled');
                // If textarea is empty but TinyMCE exists for it
                if (!textareas[j].value && typeof tinymce !== 'undefined') {
                    var ed2 = tinymce.get(textareas[j].id);
                    if (ed2) textareas[j].value = ed2.getContent();
                }
            }
        }, true); // true = capture phase, runs FIRST
    })(jQuery);
    </script>
    <?php
});
/**
 * ============================================================
 * HOME PAGE SECTIONS — DYNAMIC CPT
 * ============================================================
 */

// ── STEP 1: REGISTER home_section CPT ────────────────────────
function avp_register_home_section_cpt() {
    register_post_type('home_section', [
        'labels' => [
            'name'          => 'Home Sections',
            'singular_name' => 'Home Section',
            'add_new'       => 'Add New Section',
            'add_new_item'  => 'Add New Home Section',
            'edit_item'     => 'Edit Home Section',
            'all_items'     => 'All Home Sections',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-admin-home',
        'supports'     => ['title', 'page-attributes', 'custom-fields'],
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_home_section_cpt');

// ── STEP 2: META BOX for home_section ────────────────────────
function avp_home_section_meta_boxes() {
    add_meta_box(
        'home_section_fields',
        'Home Section Fields',
        'avp_home_section_meta_box_html',
        'home_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_home_section_meta_boxes');
function avp_home_section_meta_box_html($post) {
    // ── Retrieve all saved values ──────────────────────────
    $section_type   = get_post_meta($post->ID, 'hs_section_type',   true) ?: 'hero';
    $bg_color       = get_post_meta($post->ID, 'hs_bg_color',       true);
    $subtitle       = get_post_meta($post->ID, 'hs_subtitle',       true);
    $title          = get_post_meta($post->ID, 'hs_title',          true);
    $content        = get_post_meta($post->ID, 'hs_content',        true);
    $image_id       = get_post_meta($post->ID, 'hs_image',          true);
    $image_url      = $image_id ? wp_get_attachment_url($image_id) : '';
    $image_position = get_post_meta($post->ID, 'hs_image_position', true) ?: 'left';
    $btn1_text      = get_post_meta($post->ID, 'hs_btn1_text',      true);
    $btn1_link      = get_post_meta($post->ID, 'hs_btn1_link',      true);
    $btn2_text      = get_post_meta($post->ID, 'hs_btn2_text',      true);
    $btn2_link      = get_post_meta($post->ID, 'hs_btn2_link',      true);
    $bullets_raw    = get_post_meta($post->ID, 'hs_bullets',        true);
    $bullets_data   = ($bullets_raw && is_string($bullets_raw)) ? json_decode($bullets_raw, true) : [];
    if (!is_array($bullets_data)) $bullets_data = [];
    $counters_raw   = get_post_meta($post->ID, 'hs_counters',       true);
    $counters_data  = ($counters_raw && is_string($counters_raw)) ? json_decode($counters_raw, true) : [];
    if (!is_array($counters_data)) $counters_data = [];
    $cards_raw      = get_post_meta($post->ID, 'hs_cards',          true);
    $cards_data     = ($cards_raw && is_string($cards_raw)) ? json_decode($cards_raw, true) : [];
    if (!is_array($cards_data)) $cards_data = [];
    // Wellness program cards use a separate meta key so they don't collide
    $wp_cards_raw  = get_post_meta($post->ID, 'hs_wp_cards', true);
    $wp_cards_data = ($wp_cards_raw && is_string($wp_cards_raw)) ? json_decode($wp_cards_raw, true) : [];
    if (!is_array($wp_cards_data)) $wp_cards_data = [];
    wp_nonce_field('avp_home_section_save', 'avp_home_section_nonce');
    ?>
    <style>
        .hs-meta th { width: 220px; padding: 12px 10px; vertical-align: top; font-weight: 600; }
        .hs-meta td { padding: 10px; }
        .hs-meta input[type=text],
        .hs-meta textarea,
        .hs-meta select { width: 100%; box-sizing: border-box; }
        .hs-meta .sh { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
        .hs-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
        .hs-row input { flex: 1; }
        .hs-remove { color: #b32d2e; border: none; background: none; font-size: 22px; cursor: pointer; line-height: 1; }
        /* Generic card row */
        .hs-card-row { background: #f9f9f9; border: 1px solid #ddd; padding: 12px; margin-bottom: 10px; border-radius: 4px; position: relative; }
        .hs-card-row input[type=text], .hs-card-row textarea { width: 100%; box-sizing: border-box; margin-top: 4px; }
        .hs-card-row label { font-weight: 600; display: block; margin-top: 8px; }
        .hs-card-row .remove-hs-card { position: absolute; top: 8px; right: 8px; color: #b32d2e; border: none; background: none; font-size: 20px; cursor: pointer; }
        /* Wellness program card row */
        .hs-wp-card-row { background: #eef6ee; border: 1px solid #b8ddb8; padding: 12px; margin-bottom: 10px; border-radius: 4px; position: relative; }
        .hs-wp-card-row input[type=text], .hs-wp-card-row textarea { width: 100%; box-sizing: border-box; margin-top: 4px; }
        .hs-wp-card-row label { font-weight: 600; display: block; margin-top: 8px; }
        .hs-wp-card-row .remove-hs-wp-card { position: absolute; top: 8px; right: 8px; color: #b32d2e; border: none; background: none; font-size: 20px; cursor: pointer; }
        /* ALL panels hidden by default; JS shows the active one */
        .hs-panel { display: none; }
        .hs-panel.active { display: table-row-group; }
    </style>
    <table class="form-table hs-meta">
        <!-- ── ALWAYS-VISIBLE ── -->
        <tr><td colspan="2" class="sh">Section Settings</td></tr>
        <tr>
            <th><label for="hs_section_type">Section Type</label><br>
                <small>Determines layout and what content fields appear below</small></th>
            <td>
                <select id="hs_section_type" name="hs_section_type">
                    <option value="about"             <?php selected($section_type,'about');             ?>>About (Image + Text)</option>
                    <option value="wellness_programs" <?php selected($section_type,'wellness_programs'); ?>>Wellness Programs Slider (manual cards)</option>
                    <option value="therapies"         <?php selected($section_type,'therapies');         ?>>Treatments Slider (auto from CPT)</option>
                    <option value="specialities"      <?php selected($section_type,'specialities');      ?>>Specialities Slider (auto from taxonomy)</option>
                    <option value="why_choose"        <?php selected($section_type,'why_choose');        ?>>Why Choose (bullets + counters)</option>
                    <option value="branches"          <?php selected($section_type,'branches');          ?>>Branches Grid (auto from taxonomy)</option>
                    <option value="partners"          <?php selected($section_type,'partners');          ?>>Partners / Insurance (manual logos)</option>
                    <option value="custom"            <?php selected($section_type,'custom');            ?>>Custom Full-Width Block</option>
                    <option value="testimonials" <?php selected($section_type,'testimonials'); ?>>Testimonials Slider</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="hs_bg_color">Background Colour</label><br>
                <small>Hex e.g. #F4F7F4 — leave blank for default</small></th>
            <td><input type="text" id="hs_bg_color" name="hs_bg_color"
                       value="<?php echo esc_attr($bg_color); ?>" placeholder="#ffffff"></td>
        </tr>
        <!-- ══════════════════════════════════════════════
             PANEL: HERO
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-hero <?php echo $section_type === 'hero' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Hero Content</td></tr>
            <tr>
                <th><label>Slide Background Image</label></th>
                <td>
                    <?php avp_hs_image_field('hs_image_hero', 'hs_image_hero_prev', $section_type === 'hero' ? $image_id : '', $section_type === 'hero' ? $image_url : ''); ?>
                </td>
            </tr>
            <tr>
                <th><label for="hs_title_hero">Hero Title</label><br>
                    <small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea id="hs_title_hero" name="hs_title_hero" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label for="hs_subtitle_hero">Subtitle</label></th>
                <td><input type="text" id="hs_subtitle_hero" name="hs_subtitle_hero" value="<?php echo esc_attr($subtitle); ?>"></td>
            </tr>
            <tr>
                <th><label for="hs_content_hero">Description Paragraph</label></th>
                <td><textarea id="hs_content_hero" name="hs_content_hero" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Bullet Points</label><br><small>One bullet per line</small></th>
                <td>
                    <input type="hidden" id="hs_bullets_json_hero" name="hs_bullets_json_hero"
                           value="<?php echo esc_attr(json_encode($section_type === 'hero' ? $bullets_data : [])); ?>">
                    <div id="hs-bullets-hero-container">
                        <?php if ($section_type === 'hero'): foreach ($bullets_data as $b): ?>
                        <div class="hs-row">
                            <input type="text" class="hs-bullet-hero-text" value="<?php echo esc_attr($b); ?>" placeholder="Bullet text">
                            <button type="button" class="hs-remove" title="Remove">&times;</button>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                    <button type="button" class="button add-hs-bullet-hero">+ Add Bullet</button>
                </td>
            </tr>
            <tr>
                <th><label>CTA Button 1</label></th>
                <td>
                    <input type="text" name="hs_btn1_text_hero" value="<?php echo esc_attr($btn1_text); ?>" placeholder="Book a Consultation" style="margin-bottom:6px;">
                    <input type="text" name="hs_btn1_link_hero" value="<?php echo esc_attr($btn1_link); ?>" placeholder="/contact">
                </td>
            </tr>
            <tr>
                <th><label>CTA Button 2</label></th>
                <td>
                    <input type="text" name="hs_btn2_text_hero" value="<?php echo esc_attr($btn2_text); ?>" placeholder="Find a Branch Near You" style="margin-bottom:6px;">
                    <input type="text" name="hs_btn2_link_hero" value="<?php echo esc_attr($btn2_link); ?>" placeholder="/branches">
                </td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: ABOUT
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-about <?php echo $section_type === 'about' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">About Section Content</td></tr>
            <tr>
                <th><label>Subtitle</label><br><small>Small label above the title</small></th>
                <td><input type="text" name="hs_subtitle_about" value="<?php echo esc_attr($subtitle); ?>" placeholder="About Us"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_about" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Content</label></th>
                <td>
                    <?php wp_editor($content, 'hs_content_about', [
                        'textarea_name' => 'hs_content_about',
                        'media_upload'  => false,
                        'textarea_rows' => 8,
                        'teeny'         => false,
                    ]); ?>
                </td>
            </tr>
            <tr>
                <th><label>CTA Button</label></th>
                <td>
                    <input type="text" name="hs_btn1_text_about" value="<?php echo esc_attr($btn1_text); ?>" placeholder="Learn More About Us" style="margin-bottom:6px;">
                    <input type="text" name="hs_btn1_link_about" value="<?php echo esc_attr($btn1_link); ?>" placeholder="/about">
                </td>
            </tr>
            <tr>
                <th><label>Image Position</label></th>
                <td>
                    <select name="hs_image_position_about">
                        <option value="left"  <?php selected($image_position,'left');  ?>>Left</option>
                        <option value="right" <?php selected($image_position,'right'); ?>>Right</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label>Section Image</label></th>
                <td>
                    <?php avp_hs_image_field('hs_image_about', 'hs_image_about_prev', $section_type === 'about' ? $image_id : '', $section_type === 'about' ? $image_url : ''); ?>
                </td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: TREATMENTS (auto from CPT)
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-treatments <?php echo $section_type === 'treatments' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Treatments Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_treatments" value="<?php echo esc_attr($subtitle); ?>" placeholder="Our Treatments"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_treatments" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Description Paragraph</label></th>
                <td><textarea name="hs_content_treatments" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Background Image</label><br><small>Optional dark-bg image</small></th>
                <td>
                    <?php avp_hs_image_field('hs_image_treatments', 'hs_image_treatments_prev', $section_type === 'treatments' ? $image_id : '', $section_type === 'treatments' ? $image_url : ''); ?>
                </td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: WELLNESS PROGRAMS (manual cards)
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-wellness_programs <?php echo $section_type === 'wellness_programs' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Wellness Programs Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_wellness_programs" value="<?php echo esc_attr($subtitle); ?>" placeholder="Wellness Programs"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_wellness_programs" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Description Paragraph</label></th>
                <td><textarea name="hs_content_wellness_programs" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Background Image</label><br><small>Optional background image for the section</small></th>
                <td>
                    <?php avp_hs_image_field('hs_image_wellness_programs', 'hs_image_wellness_programs_prev', $section_type === 'wellness_programs' ? $image_id : '', $section_type === 'wellness_programs' ? $image_url : ''); ?>
                </td>
            </tr>
             
<!-- ── Wellness Program Cards Repeater ── -->
<tr>
    <td colspan="2">
        <div id="hs-wp-cards-container">
            <?php foreach ($wp_cards_data as $wi => $wcard):
                $w_icon_id  = $wcard['icon_id']  ?? '';
                $w_icon_url = $w_icon_id ? wp_get_attachment_url($w_icon_id) : '';
            ?>
            <div class="hs-wp-card-row" data-wp-card-index="<?php echo (int)$wi; ?>">
                <button type="button" class="remove-hs-wp-card" title="Remove">&times;</button>
 
                <label>1. Card Icon (SVG / PNG)</label><br>
                <small style="color:#666;">Small icon shown at the top of the card</small><br>
                <input type="hidden"
                       name="hs_wp_card[<?php echo $wi; ?>][icon_id]"
                       class="hs-wp-card-icon-id"
                       value="<?php echo esc_attr($w_icon_id); ?>">
                <button type="button" class="button hs-wp-card-icon-btn"
                        data-preview="hs_wp_icon_prev_<?php echo $wi; ?>">
                    <?php echo $w_icon_id ? 'Change Icon' : 'Upload Icon'; ?>
                </button><br>
                <img class="hs-wp-card-icon-preview"
                     id="hs_wp_icon_prev_<?php echo $wi; ?>"
                     src="<?php echo esc_url($w_icon_url); ?>"
                     style="max-height:70px;margin-top:6px;display:<?php echo $w_icon_url ? 'block' : 'none'; ?>;">
 
                <label>2. Subtitle / Tag Line</label>
                <input type="text"
                       name="hs_wp_card[<?php echo $wi; ?>][subtitle]"
                       class="hs-wp-card-subtitle"
                       value="<?php echo esc_attr($wcard['subtitle'] ?? ''); ?>"
                       placeholder="e.g. Stress Relief">
 
                <label>3. Title</label>
                <input type="text"
                       name="hs_wp_card[<?php echo $wi; ?>][title]"
                       class="hs-wp-card-title"
                       value="<?php echo esc_attr($wcard['title'] ?? ''); ?>"
                       placeholder="e.g. Abhyanga">
 
                <label>4. Description</label>
                <textarea name="hs_wp_card[<?php echo $wi; ?>][desc]"
                          class="hs-wp-card-desc"
                          rows="3"><?php echo esc_textarea($wcard['desc'] ?? ''); ?></textarea>
 
                <label>5. Custom Link URL</label>
                <small style="color:#666;">Leave blank to use #</small>
                <input type="text"
                       name="hs_wp_card[<?php echo $wi; ?>][link]"
                       class="hs-wp-card-link"
                       value="<?php echo esc_attr($wcard['link'] ?? ''); ?>"
                       placeholder="/wellness-programs/abhyanga">
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="add-hs-wp-card" class="button button-primary"
                style="margin-top:10px;">+ Add Card</button>
 
        <?php /* Keep a counter so JS knows the next index */ ?>
        <input type="hidden" id="hs_wp_card_count"
               value="<?php echo (int)count($wp_cards_data); ?>">
    </td>
</tr>
 
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: SPECIALITIES
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-specialities <?php echo $section_type === 'specialities' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Specialities Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_specialities" value="<?php echo esc_attr($subtitle); ?>" placeholder="Our Specialities"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_specialities" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Description Paragraph</label></th>
                <td><textarea name="hs_content_specialities" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: BRANCHES
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-branches <?php echo $section_type === 'branches' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Branches Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_branches" value="<?php echo esc_attr($subtitle); ?>" placeholder="Our Branches"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_branches" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Content / Tagline</label><br><small>Shown inside the last "content card" in the grid</small></th>
                <td><textarea name="hs_content_branches" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: THERAPIES / PARTNERS — manual card repeater
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-therapies hs-panel-partners
                       <?php echo in_array($section_type, ['therapies','partners']) ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_cards" value="<?php echo esc_attr($subtitle); ?>" placeholder="Therapies"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_cards" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Description Paragraph</label></th>
                <td><textarea name="hs_content_cards" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
            <tr><td colspan="2" class="sh">Cards <small style="font-weight:normal">(each card = one slider item)</small></td></tr>
            <tr>
                <td colspan="2">
                    <input type="hidden" id="hs_cards_json" name="hs_cards_json"
                           value="<?php echo esc_attr(json_encode($cards_data)); ?>">
                    <div id="hs-cards-container">
                        <?php foreach ($cards_data as $ci => $card):
                            $c_img_id  = $card['image_id'] ?? '';
                            $c_img_url = $c_img_id ? wp_get_attachment_url($c_img_id) : '';
                            $c_icon_id  = $card['icon_id'] ?? '';
                            $c_icon_url = $c_icon_id ? wp_get_attachment_url($c_icon_id) : '';
                        ?>
                        <div class="hs-card-row" data-card-index="<?php echo (int)$ci; ?>">
                            <button type="button" class="remove-hs-card" title="Remove">&times;</button>
                            <label>Card Title</label>
                            <input type="text" class="hs-card-title" value="<?php echo esc_attr($card['title'] ?? ''); ?>" placeholder="e.g. Abhyanga">
                            <label>Card Subtitle</label>
                            <input type="text" class="hs-card-subtitle" value="<?php echo esc_attr($card['subtitle'] ?? ''); ?>">
                            <label>Card Description</label>
                            <textarea class="hs-card-desc" rows="3"><?php echo esc_textarea($card['desc'] ?? ''); ?></textarea>
                            <label>Card Link URL</label>
                            <input type="text" class="hs-card-link" value="<?php echo esc_attr($card['link'] ?? '#'); ?>" placeholder="/abhyangam">
                            <label>Card Image</label>
                            <input type="hidden" class="hs-card-image-id" value="<?php echo esc_attr($c_img_id); ?>">
                            <button type="button" class="button hs-card-upload-btn" data-preview="hs_card_img_prev_<?php echo $ci; ?>">
                                <?php echo $c_img_id ? 'Change Image' : 'Upload Image'; ?>
                            </button>
                            <br><img class="hs-card-img-preview" id="hs_card_img_prev_<?php echo $ci; ?>"
                                     src="<?php echo esc_url($c_img_url); ?>"
                                     style="max-width:200px;margin-top:6px;display:<?php echo $c_img_url ? 'block' : 'none'; ?>">
                            <label>Card Icon (SVG/PNG)</label>
                            <input type="hidden" class="hs-card-icon-id" value="<?php echo esc_attr($c_icon_id); ?>">
                            <button type="button" class="button hs-card-icon-upload-btn" data-preview="hs_card_icon_prev_<?php echo $ci; ?>">
                                <?php echo $c_icon_id ? 'Change Icon' : 'Upload Icon'; ?>
                            </button>
                            <br><img class="hs-card-icon-preview" id="hs_card_icon_prev_<?php echo $ci; ?>"
                                     src="<?php echo esc_url($c_icon_url); ?>"
                                     style="max-height:60px;margin-top:6px;display:<?php echo $c_icon_url ? 'block' : 'none'; ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="add-hs-card" class="button button-primary" style="margin-top:10px;">+ Add Card</button>
                </td>
            </tr>
        </tbody>
        <!-- ══════════════════════════════════════════════
             PANEL: WHY CHOOSE
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-why_choose <?php echo $section_type === 'why_choose' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Why Choose Section</td></tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_why" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Background Image</label></th>
                <td>
                    <?php avp_hs_image_field('hs_image_why', 'hs_image_why_prev', $section_type === 'why_choose' ? $image_id : '', $section_type === 'why_choose' ? $image_url : ''); ?>
                </td>
            </tr>
            <tr>
                <th><label>Bullet Points</label></th>
                <td>
                    <input type="hidden" id="hs_bullets_json_why" name="hs_bullets_json_why"
                           value="<?php echo esc_attr(json_encode($section_type === 'why_choose' ? $bullets_data : [])); ?>">
                    <div id="hs-bullets-why-container">
                        <?php if ($section_type === 'why_choose'): foreach ($bullets_data as $b): ?>
                        <div class="hs-row">
                            <input type="text" class="hs-bullet-why-text" value="<?php echo esc_attr($b); ?>" placeholder="Bullet point">
                            <button type="button" class="hs-remove" title="Remove">&times;</button>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                    <button type="button" class="button add-hs-bullet-why">+ Add Bullet</button>
                </td>
            </tr>
            <tr>
                <th><label>Stat Counters</label><br><small>Number + Label pairs</small></th>
                <td>
                    <input type="hidden" id="hs_counters_json" name="hs_counters_json"
                           value="<?php echo esc_attr(json_encode($section_type === 'why_choose' ? $counters_data : [])); ?>">
                    <div id="hs-counters-container">
                        <?php if ($section_type === 'why_choose'): foreach ($counters_data as $c): ?>
                        <div class="hs-row hs-counter-row">
                            <input type="text" class="hs-counter-num"   value="<?php echo esc_attr($c['num']   ?? ''); ?>" placeholder="800+">
                            <input type="text" class="hs-counter-label" value="<?php echo esc_attr($c['label'] ?? ''); ?>" placeholder="Therapies">
                            <button type="button" class="hs-remove" title="Remove">&times;</button>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                    <button type="button" id="add-hs-counter" class="button">+ Add Counter</button>
                </td>
            </tr>
        </tbody>

         <!-- ══════════════════════════════════════════════
             PANEL: TESTIMONIALS
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-testimonials <?php echo $section_type === 'testimonials' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Testimonials Section Heading</td></tr>
            <tr>
                <th><label>Subtitle</label><br><small>Small label above the title</small></th>
                <td><input type="text" name="hs_subtitle_testimonials" value="<?php echo esc_attr($subtitle); ?>" placeholder="e.g. Client Testimonials"></td>
            </tr>
            <tr>
                <th><label>Section Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
                <td><textarea name="hs_title_testimonials" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Description Paragraph</label><br><small>Shown on the left side next to the cards</small></th>
                <td><textarea name="hs_content_testimonials" rows="3" class="large-text"><?php echo esc_textarea($content); ?></textarea></td>
            </tr>
            <tr>
                <th><label>View More Button Text</label></th>
                <td><input type="text" name="hs_btn1_text_testimonials" value="<?php echo esc_attr($btn1_text); ?>" placeholder="View More"></td>
            </tr>
            <tr>
                <th><label>View More Button Link</label></th>
                <td><input type="text" name="hs_btn1_link_testimonials" value="<?php echo esc_attr($btn1_link); ?>" placeholder="/testimonials"></td>
            </tr>
        <!-- ══════════════════════════════════════════════
             PANEL: CUSTOM
        ══════════════════════════════════════════════ -->
        <tbody class="hs-panel hs-panel-custom <?php echo $section_type === 'custom' ? 'active' : ''; ?>">
            <tr><td colspan="2" class="sh">Custom Section Content</td></tr>
            <tr>
                <th><label>Subtitle</label></th>
                <td><input type="text" name="hs_subtitle_custom" value="<?php echo esc_attr($subtitle); ?>"></td>
            </tr>
            <tr>
                <th><label>Title</label></th>
                <td><textarea name="hs_title_custom" rows="2" class="large-text"><?php echo esc_textarea($title); ?></textarea></td>
            </tr>
            <tr>
                <th><label>Content</label></th>
                <td>
                    <?php wp_editor($content, 'hs_content_custom', [
                        'textarea_name' => 'hs_content_custom',
                        'media_upload'  => false,
                        'textarea_rows' => 10,
                        'teeny'         => false,
                    ]); ?>
                </td>
            </tr>
        </tbody>
    </table><!-- /.hs-meta -->
    <p><small><strong>Tip:</strong> Use the <strong>Order</strong> field (Page Attributes box on the right) to control the display order — lower number = appears first.</small></p>
    <script>
    jQuery(document).ready(function($) {
        /* ── Show/hide panels ── */
        function showPanel(type) {
            $('.hs-panel').removeClass('active');
            $('.hs-panel-' + type).addClass('active');
        }
        showPanel($('#hs_section_type').val());
        $('#hs_section_type').on('change', function() { showPanel($(this).val()); });
        /* ── Generic image uploader ── */
        $(document).on('click', '.hs-upload-btn', function(e) {
            e.preventDefault(); e.stopPropagation();
            var targetId = $(this).data('target');
            var prevId   = $(this).data('preview');
            var $btn     = $(this);
            var frame    = wp.media({ title: 'Select Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $('#' + targetId).val(att.id);
                $('#' + prevId).attr('src', att.url).show();
                $btn.text('Change Image');
            });
            frame.open();
            return false;
        });
        /* ── Card image upload ── */
        $(document).on('click', '.hs-card-upload-btn', function(e) {
            e.preventDefault(); e.stopPropagation();
            var $btn   = $(this);
            var prevId = $btn.data('preview');
            var frame  = wp.media({ title: 'Select Card Image', button: { text: 'Use Image' }, multiple: false });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $btn.prevAll('.hs-card-image-id').first().val(att.id);
                $('#' + prevId).attr('src', att.url).show();
                $btn.text('Change Image');
            });
            frame.open();
            return false;
        });
        /* ── Card icon upload ── */
        $(document).on('click', '.hs-card-icon-upload-btn', function(e) {
            e.preventDefault(); e.stopPropagation();
            var $btn   = $(this);
            var prevId = $btn.data('preview');
            var frame  = wp.media({ title: 'Select Icon', button: { text: 'Use Icon' }, multiple: false });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $btn.prevAll('.hs-card-icon-id').first().val(att.id);
                $('#' + prevId).attr('src', att.url).show();
                $btn.text('Change Icon');
            });
            frame.open();
            return false;
        });
        /* ── Wellness program card icon upload ── */
        $(document).on('click', '.hs-wp-card-icon-btn', function(e) {
            e.preventDefault(); e.stopPropagation();
            var $btn   = $(this);
            var prevId = $btn.data('preview');
            var frame  = wp.media({ title: 'Select Card Icon', button: { text: 'Use Icon' }, multiple: false });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $btn.prevAll('.hs-wp-card-icon-id').first().val(att.id);
                $('#' + prevId).attr('src', att.url).show();
                $btn.text('Change Icon');
            });
            frame.open();
            return false;
        });
        /* ── Bullets (hero) ── */
        $(document).on('click', '.add-hs-bullet-hero', function() {
            $('#hs-bullets-hero-container').append(
                '<div class="hs-row"><input type="text" class="hs-bullet-hero-text" placeholder="Bullet text">' +
                '<button type="button" class="hs-remove" title="Remove">&times;</button></div>'
            );
        });
        /* ── Bullets (why choose) ── */
        $(document).on('click', '.add-hs-bullet-why', function() {
            $('#hs-bullets-why-container').append(
                '<div class="hs-row"><input type="text" class="hs-bullet-why-text" placeholder="Bullet point">' +
                '<button type="button" class="hs-remove" title="Remove">&times;</button></div>'
            );
        });
        /* ── Remove any bullet/counter row ── */
        $(document).on('click', '.hs-remove', function() { $(this).closest('.hs-row').remove(); });
        /* ── Counters ── */
        $('#add-hs-counter').on('click', function() {
            $('#hs-counters-container').append(
                '<div class="hs-row hs-counter-row">' +
                '<input type="text" class="hs-counter-num" placeholder="800+">' +
                '<input type="text" class="hs-counter-label" placeholder="Therapies">' +
                '<button type="button" class="hs-remove" title="Remove">&times;</button></div>'
            );
        });
        /* ── Therapies/Partners cards repeater ── */
        var cardCount = <?php echo (int)count($cards_data); ?>;
        $('#add-hs-card').on('click', function() {
            var ci = cardCount++;
            $('#hs-cards-container').append(
                '<div class="hs-card-row" data-card-index="' + ci + '">' +
                '<button type="button" class="remove-hs-card" title="Remove">&times;</button>' +
                '<label>Card Title</label><input type="text" class="hs-card-title" placeholder="e.g. Abhyanga">' +
                '<label>Card Subtitle</label><input type="text" class="hs-card-subtitle">' +
                '<label>Card Description</label><textarea class="hs-card-desc" rows="3"></textarea>' +
                '<label>Card Link URL</label><input type="text" class="hs-card-link" placeholder="/abhyangam">' +
                '<label>Card Image</label><input type="hidden" class="hs-card-image-id" value="">' +
                '<button type="button" class="button hs-card-upload-btn" data-preview="hs_card_img_prev_' + ci + '">Upload Image</button>' +
                '<br><img class="hs-card-img-preview" id="hs_card_img_prev_' + ci + '" src="" style="max-width:200px;margin-top:6px;display:none;">' +
                '<label>Card Icon</label><input type="hidden" class="hs-card-icon-id" value="">' +
                '<button type="button" class="button hs-card-icon-upload-btn" data-preview="hs_card_icon_prev_' + ci + '">Upload Icon</button>' +
                '<br><img class="hs-card-icon-preview" id="hs_card_icon_prev_' + ci + '" src="" style="max-height:60px;margin-top:6px;display:none;">' +
                '</div>'
            );
        });
        $(document).on('click', '.remove-hs-card', function() { $(this).closest('.hs-card-row').remove(); });
        /* ── Wellness program cards repeater ── */
       
var wpCardCount = <?php echo (int)count($wp_cards_data); ?>;
$('#add-hs-wp-card').on('click', function () {
    var wi = wpCardCount++;
    $('#hs-wp-cards-container').append(
        '<div class="hs-wp-card-row" data-wp-card-index="' + wi + '">' +
        '<button type="button" class="remove-hs-wp-card" title="Remove">&times;</button>' +
        '<label>1. Card Icon (SVG / PNG)</label><br>' +
        '<small style="color:#666;">Small icon shown at the top of the card</small><br>' +
        '<input type="hidden" name="hs_wp_card[' + wi + '][icon_id]" class="hs-wp-card-icon-id" value="">' +
        '<button type="button" class="button hs-wp-card-icon-btn" data-preview="hs_wp_icon_prev_' + wi + '">Upload Icon</button><br>' +
        '<img class="hs-wp-card-icon-preview" id="hs_wp_icon_prev_' + wi + '" src="" style="max-height:70px;margin-top:6px;display:none;">' +
        '<label>2. Subtitle / Tag Line</label>' +
        '<input type="text" name="hs_wp_card[' + wi + '][subtitle]" class="hs-wp-card-subtitle" placeholder="e.g. Stress Relief">' +
        '<label>3. Title</label>' +
        '<input type="text" name="hs_wp_card[' + wi + '][title]" class="hs-wp-card-title" placeholder="e.g. Abhyanga">' +
        '<label>4. Description</label>' +
        '<textarea name="hs_wp_card[' + wi + '][desc]" class="hs-wp-card-desc" rows="3"></textarea>' +
        '<label>5. Custom Link URL</label>' +
        '<small style="color:#666;">Leave blank to use #</small>' +
        '<input type="text" name="hs_wp_card[' + wi + '][link]" class="hs-wp-card-link" placeholder="/wellness-programs/abhyanga">'+
        '</div>'
    );
    
});
$(document).on('click', '.remove-hs-wp-card', function () {
    $(this).closest('.hs-wp-card-row').remove();
});
/* ── Auto-generate slug from title (outside click handler) ── */
$(document).on('input', '.hs-wp-card-title', function() {
    var $row  = $(this).closest('.hs-wp-card-row');
    var $link = $row.find('.hs-wp-card-link');
    if ($link.data('manual')) return;
    var slug = $(this).val()
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    $link.val(avpAdmin.wellnessBase + slug);
});
/* ── Auto-generate slug for therapies/partners cards ── */
$(document).on('input', '.hs-card-title', function() {
    var $row  = $(this).closest('.hs-card-row');
    var $link = $row.find('.hs-card-link');
    if ($link.data('manual')) return;
    var slug = $(this).val()
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    $link.val(avpAdmin.treatmentsBase + slug);
});
$(document).on('input', '.hs-card-link', function() {
    $(this).data('manual', $(this).val().length > 0);
});
        /* ── Sync all JSON fields before submit ── */
        function syncAll() {
            // Hero bullets
            var heroArr = [];
            $('#hs-bullets-hero-container .hs-bullet-hero-text').each(function() {
                var v = $(this).val().trim(); if (v) heroArr.push(v);
            });
            $('#hs_bullets_json_hero').val(JSON.stringify(heroArr));
            // Why bullets
            var whyArr = [];
            $('#hs-bullets-why-container .hs-bullet-why-text').each(function() {
                var v = $(this).val().trim(); if (v) whyArr.push(v);
            });
            $('#hs_bullets_json_why').val(JSON.stringify(whyArr));
            // Counters
            var cArr = [];
            $('#hs-counters-container .hs-counter-row').each(function() {
                var n = $(this).find('.hs-counter-num').val().trim();
                var l = $(this).find('.hs-counter-label').val().trim();
                if (n || l) cArr.push({ num: n, label: l });
            });
            $('#hs_counters_json').val(JSON.stringify(cArr));
            // Therapies/Partners cards
            var cards = [];
            $('#hs-cards-container .hs-card-row').each(function() {
                cards.push({
                    title:    $(this).find('.hs-card-title').val().trim(),
                    subtitle: $(this).find('.hs-card-subtitle').val().trim(),
                    desc:     $(this).find('.hs-card-desc').val().trim(),
                    link:     $(this).find('.hs-card-link').val().trim(),
                    image_id: $(this).find('.hs-card-image-id').val(),
                    icon_id:  $(this).find('.hs-card-icon-id').val(),
                });
            });
            $('#hs_cards_json').val(JSON.stringify(cards));
            
            // Save TinyMCE editors to their textareas
            if (typeof tinymce !== 'undefined') {
                tinymce.editors.forEach(function(ed) {
                    if (ed && !ed.isHidden()) {
                        ed.save();
                        var ta = document.getElementById(ed.id);
                        if (ta) { ta.removeAttribute('disabled'); ta.value = ed.getContent(); }
                    }
                });
            }
        }
        /* Attach to every possible save trigger */
        $('#post').on('submit', syncAll);
        $('#publish, #save-post').on('click', syncAll);
        $(document).on('click', '[id^="publishing-action"] input, .editor-post-save-draft', syncAll);
    }); // end ready
    </script>
    <?php
}
/**
 * Helper: render a WP media upload field
 */
function avp_hs_image_field($input_id, $preview_id, $image_id = '', $image_url = '') {
    ?>
    <input type="hidden" id="<?php echo esc_attr($input_id); ?>"
           name="<?php echo esc_attr($input_id); ?>"
           value="<?php echo esc_attr($image_id); ?>">
    <button type="button" class="button hs-upload-btn"
            data-target="<?php echo esc_attr($input_id); ?>"
            data-preview="<?php echo esc_attr($preview_id); ?>">
        <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
    </button>
    <br>
    <img id="<?php echo esc_attr($preview_id); ?>"
         src="<?php echo esc_url($image_url); ?>"
         style="max-width:300px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>">
    <?php
}

// ── STEP 3: SAVE META ─────────────────────────────────────────
function avp_home_section_save_meta($post_id) {
    if (get_post_type($post_id) !== 'home_section') return;
    if (!isset($_POST['avp_home_section_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_home_section_nonce'], 'avp_home_section_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    // ── Section type (always) ──
    $type = sanitize_text_field($_POST['hs_section_type'] ?? '');
    update_post_meta($post_id, 'hs_section_type', $type);
    // ── Background colour (always) ──
    if (isset($_POST['hs_bg_color'])) {
        update_post_meta($post_id, 'hs_bg_color', sanitize_text_field($_POST['hs_bg_color']));
    }
    // ── TITLE ──
    $title_field_map = [
        'hero'            => 'hs_title_hero',
        'about'           => 'hs_title_about',
        'treatments'      => 'hs_title_treatments',
        'wellness_programs'=> 'hs_title_wellness_programs',
        'therapies'       => 'hs_title_cards',
        'partners'        => 'hs_title_cards',
        'specialities'    => 'hs_title_specialities',
        'branches'        => 'hs_title_branches',
        'why_choose'      => 'hs_title_why',
        'custom'          => 'hs_title_custom',
        'testimonials' => 'hs_title_testimonials',
    ];
    $title_field = $title_field_map[$type] ?? '';
    if ($title_field && isset($_POST[$title_field])) {
        update_post_meta($post_id, 'hs_title', wp_kses(wp_unslash($_POST[$title_field]), [
            'span'   => ['class' => [], 'style' => []],
            'br'     => [],
            'strong' => [],
            'em'     => [],
        ]));
    }
    // ── SUBTITLE ──
    $subtitle_field_map = [
        'hero'            => 'hs_subtitle_hero',
        'about'           => 'hs_subtitle_about',
        'treatments'      => 'hs_subtitle_treatments',
        'wellness_programs'=> 'hs_subtitle_wellness_programs',
        'therapies'       => 'hs_subtitle_cards',
        'partners'        => 'hs_subtitle_cards',
        'specialities'    => 'hs_subtitle_specialities',
        'branches'        => 'hs_subtitle_branches',
        'custom'          => 'hs_subtitle_custom',
        'testimonials' => 'hs_subtitle_testimonials',
    ];
    $subtitle_field = $subtitle_field_map[$type] ?? '';
    if ($subtitle_field && isset($_POST[$subtitle_field])) {
        update_post_meta($post_id, 'hs_subtitle', sanitize_text_field($_POST[$subtitle_field]));
    }
    // ── CONTENT ──
    $content_field_map = [
        'hero'            => 'hs_content_hero',
        'about'           => 'hs_content_about',
        'treatments'      => 'hs_content_treatments',
        'wellness_programs'=> 'hs_content_wellness_programs',
        'therapies'       => 'hs_content_cards',
        'partners'        => 'hs_content_cards',
        'specialities'    => 'hs_content_specialities',
        'branches'        => 'hs_content_branches',
        'custom'          => 'hs_content_custom',
        'testimonials' => 'hs_content_testimonials',
    ];
    $content_field = $content_field_map[$type] ?? '';
    if ($content_field && isset($_POST[$content_field])) {
        update_post_meta($post_id, 'hs_content', wp_kses_post(wp_unslash($_POST[$content_field])));
    }
    // ── IMAGE ──
    $image_field_map = [
        'hero'            => 'hs_image_hero',
        'about'           => 'hs_image_about',
        'treatments'      => 'hs_image_treatments',
        'wellness_programs'=> 'hs_image_wellness_programs',
        'why_choose'      => 'hs_image_why',
    ];
    $image_field = $image_field_map[$type] ?? '';
    if ($image_field && isset($_POST[$image_field])) {
        update_post_meta($post_id, 'hs_image', absint($_POST[$image_field]));
    } elseif (!$image_field) {
        delete_post_meta($post_id, 'hs_image');
    }
    // ── IMAGE POSITION (about only) ──
    if ($type === 'about' && isset($_POST['hs_image_position_about'])) {
        update_post_meta($post_id, 'hs_image_position', sanitize_text_field($_POST['hs_image_position_about']));
    }
    // ── CTA BUTTONS ──
    $btn_suffix_map = [
        'hero'  => '_hero',
        'about' => '_about',
        'testimonials' => '_testimonials',
    ];
    $suffix = $btn_suffix_map[$type] ?? '';
    foreach (['hs_btn1_text', 'hs_btn1_link', 'hs_btn2_text', 'hs_btn2_link'] as $f) {
        $posted_field = $f . $suffix;
        if (isset($_POST[$posted_field])) {
            update_post_meta($post_id, $f, sanitize_text_field($_POST[$posted_field]));
        }
    }
    // ── BULLETS ──
    if ($type === 'hero' && isset($_POST['hs_bullets_json_hero'])) {
        $raw   = json_decode(stripslashes($_POST['hs_bullets_json_hero']), true);
        $clean = is_array($raw) ? array_values(array_map('sanitize_text_field', array_filter($raw))) : [];
        update_post_meta($post_id, 'hs_bullets', json_encode($clean));
    } elseif ($type === 'why_choose' && isset($_POST['hs_bullets_json_why'])) {
        $raw   = json_decode(stripslashes($_POST['hs_bullets_json_why']), true);
        $clean = is_array($raw) ? array_values(array_map('sanitize_text_field', array_filter($raw))) : [];
        update_post_meta($post_id, 'hs_bullets', json_encode($clean));
    }
    // ── COUNTERS ──
    if ($type === 'why_choose' && isset($_POST['hs_counters_json'])) {
        $raw   = json_decode(stripslashes($_POST['hs_counters_json']), true);
        $clean = [];
        if (is_array($raw)) {
            foreach ($raw as $c) {
                $num   = wp_kses(wp_unslash($c['num'] ?? ''), ['span' => ['class' => [], 'style' => []]]);
                $label = sanitize_text_field($c['label'] ?? '');
                if ($num || $label) $clean[] = ['num' => $num, 'label' => $label];
            }
        }
        update_post_meta($post_id, 'hs_counters', json_encode($clean));
    }
    // ── THERAPIES / PARTNERS cards ──
    if (in_array($type, ['therapies', 'partners']) && isset($_POST['hs_cards_json'])) {
        $raw   = json_decode(stripslashes($_POST['hs_cards_json']), true);
        $clean = [];
        if (is_array($raw)) {
            foreach ($raw as $card) {
                $clean[] = [
                    'title'    => sanitize_text_field($card['title']    ?? ''),
                    'subtitle' => sanitize_text_field($card['subtitle'] ?? ''),
                    'desc'     => sanitize_textarea_field($card['desc'] ?? ''),
                    'link'     => esc_url_raw($card['link']             ?? '#'),
                    'image_id' => absint($card['image_id']              ?? 0),
                    'icon_id'  => absint($card['icon_id']               ?? 0),
                ];
            }
        }
        update_post_meta($post_id, 'hs_cards', json_encode($clean));
    }
 
// ── WELLNESS PROGRAM cards ──
if ($type === 'wellness_programs') {
    $raw_cards = isset($_POST['hs_wp_card']) ? (array) $_POST['hs_wp_card'] : [];
    $clean     = [];
 
    foreach ($raw_cards as $wcard) {
        if (!is_array($wcard)) continue;
 
        $link = sanitize_text_field($wcard['link'] ?? '');
        // Accept relative paths (e.g. /wellness/abhyanga) as-is; only
        // run esc_url_raw on values that look like full URLs.
        if ($link && preg_match('#^https?://#i', $link)) {
            $link = esc_url_raw($link);
        }
 
        $clean[] = [
            'icon_id'  => absint($wcard['icon_id']  ?? 0),
            'subtitle' => sanitize_text_field($wcard['subtitle'] ?? ''),
            'title' => wp_kses(html_entity_decode(sanitize_text_field($wcard['title'] ?? ''), ENT_QUOTES, 'UTF-8'), []),
            'desc'     => sanitize_textarea_field($wcard['desc'] ?? ''),
            'link'     => $link,
        ];
    }
 
    update_post_meta($post_id, 'hs_wp_cards', wp_json_encode($clean));
}
}
add_action('save_post', 'avp_home_section_save_meta');

// ── STEP 4: FORCE CLASSIC EDITOR ─────────────────────────────
add_filter('use_block_editor_for_post_type', function($use, $post_type) {
    if ($post_type === 'home_section') return false;
    return $use;
}, 10, 2);

// ── STEP 5: FORCE TINYMCE TO SAVE BEFORE SUBMIT ──────────────
add_action('admin_footer', function() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'home_section') return;
    ?>
    <script>
    (function() {
        var form = document.getElementById('post');
        if (!form) return;
        form.addEventListener('submit', function() {
            if (typeof tinymce !== 'undefined') {
                tinymce.editors.forEach(function(ed) {
                    if (ed && !ed.isHidden()) {
                        ed.save();
                        var ta = document.getElementById(ed.id);
                        if (ta) { ta.removeAttribute('disabled'); ta.value = ed.getContent(); }
                    }
                });
            }
        }, true);
    })();
    </script>
    <?php
});

/**
 * ============================================================
 * HEADER & FOOTER SECTIONS — DYNAMIC CPT
 * ============================================================
 */

// ══════════════════════════════════════════════════════════════
// HEADER SECTION CPT
// ══════════════════════════════════════════════════════════════
function avp_register_header_section_cpt() {
    register_post_type('header_section', [
        'labels' => [
            'name'          => 'Header Section',
            'singular_name' => 'Header Section',
            'add_new'       => 'Edit Header',
            'add_new_item'  => 'Header Settings',
            'edit_item'     => 'Edit Header Settings',
            'all_items'     => 'Header Settings',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-layout',
        'supports'     => ['title', 'page-attributes'],
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_header_section_cpt');

// ── Header Meta Box ───────────────────────────────────────────
function avp_header_section_meta_boxes() {
    add_meta_box(
        'header_section_fields',
        'Header Settings',
        'avp_header_section_meta_box_html',
        'header_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_header_section_meta_boxes');
function avp_header_section_meta_box_html($post) {
    $logo_id    = get_post_meta($post->ID, 'hdr_logo',      true);
    $logo_url   = $logo_id ? wp_get_attachment_url($logo_id) : '';
    $whatsapp   = get_post_meta($post->ID, 'hdr_whatsapp',  true);
    $phone      = get_post_meta($post->ID, 'hdr_phone',     true);
    $email      = get_post_meta($post->ID, 'hdr_email',     true);
    $cta_text   = get_post_meta($post->ID, 'hdr_cta_text',  true) ?: 'Get an Appointment';
    $cta_link   = get_post_meta($post->ID, 'hdr_cta_link',  true) ?: '/contact';
    wp_nonce_field('avp_header_section_save', 'avp_header_section_nonce');
    ?>
    <style>
        .hs-hdr th { width: 200px; padding: 10px 8px; vertical-align: top; font-weight: 600; }
        .hs-hdr td { padding: 10px 8px; }
        .hs-hdr input[type=text], .hs-hdr input[type=email] { width: 100%; box-sizing: border-box; }
        .hs-hdr .sh { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
    </style>
    <table class="form-table hs-hdr">
        <tr><td colspan="2" class="sh">Logo</td></tr>
        <tr>
            <th><label>Site Logo</label><br><small>Replaces the default logo image</small></th>
            <td>
                <input type="hidden" id="hdr_logo" name="hdr_logo" value="<?php echo esc_attr($logo_id); ?>">
                <button type="button" class="button hdr-upload-btn" data-target="hdr_logo" data-preview="hdr_logo_prev">
                    <?php echo $logo_id ? 'Change Logo' : 'Upload Logo'; ?>
                </button><br>
                <img id="hdr_logo_prev" src="<?php echo esc_url($logo_url); ?>"
                     style="max-width:200px;margin-top:8px;display:<?php echo $logo_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
        <tr><td colspan="2" class="sh">Top Bar Contact Details</td></tr>
        <tr>
            <th><label for="hdr_whatsapp">WhatsApp Number</label><br><small>e.g. +968 9XXX XXXX</small></th>
            <td><input type="text" id="hdr_whatsapp" name="hdr_whatsapp" value="<?php echo esc_attr($whatsapp); ?>" placeholder="+968 9XXX XXXX"></td>
        </tr>
        <tr>
            <th><label for="hdr_phone">Phone Number</label></th>
            <td><input type="text" id="hdr_phone" name="hdr_phone" value="<?php echo esc_attr($phone); ?>" placeholder="+968 9XXX XXXX"></td>
        </tr>
        <tr>
            <th><label for="hdr_email">Email Address</label></th>
            <td><input type="text" id="hdr_email" name="hdr_email" value="<?php echo esc_attr($email); ?>" placeholder="info@example.com"></td>
        </tr>
        <tr><td colspan="2" class="sh">CTA Button (top-right of nav)</td></tr>
        <tr>
            <th><label for="hdr_cta_text">Button Text</label></th>
            <td><input type="text" id="hdr_cta_text" name="hdr_cta_text" value="<?php echo esc_attr($cta_text); ?>" placeholder="Get an Appointment"></td>
        </tr>
        <tr>
            <th><label for="hdr_cta_link">Button Link</label><br><small>Relative path e.g. /contact</small></th>
            <td><input type="text" id="hdr_cta_link" name="hdr_cta_link" value="<?php echo esc_attr($cta_link); ?>" placeholder="/contact"></td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $(document).on('click', '.hdr-upload-btn', function(e) {
            e.preventDefault();
            var targetId = $(this).data('target');
            var prevId   = $(this).data('preview');
            var $btn     = $(this);
            var frame    = wp.media({ title: 'Select Logo', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $('#' + targetId).val(att.id);
                $('#' + prevId).attr('src', att.url).show();
                $btn.text('Change Logo');
            });
            frame.open();
            return false;
        });
    });
    </script>
    <?php
}

// ── Save Header Meta ──────────────────────────────────────────
function avp_header_section_save_meta($post_id) {
    if (get_post_type($post_id) !== 'header_section') return;
    if (!isset($_POST['avp_header_section_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_header_section_nonce'], 'avp_header_section_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $fields = ['hdr_logo', 'hdr_whatsapp', 'hdr_phone', 'hdr_email', 'hdr_cta_text', 'hdr_cta_link'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            if ($field === 'hdr_logo') {
                update_post_meta($post_id, $field, absint($_POST[$field]));
            } else {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}
add_action('save_post', 'avp_header_section_save_meta');

// ── Force Classic Editor for header_section ───────────────────
add_filter('use_block_editor_for_post_type', function($use, $post_type) {
    if ($post_type === 'header_section') return false;
    return $use;
}, 10, 2);

// ══════════════════════════════════════════════════════════════
// FOOTER SECTION CPT
// ══════════════════════════════════════════════════════════════
function avp_register_footer_section_cpt() {
    register_post_type('footer_section', [
        'labels' => [
            'name'          => 'Footer Section',
            'singular_name' => 'Footer Section',
            'add_new'       => 'Edit Footer',
            'add_new_item'  => 'Footer Settings',
            'edit_item'     => 'Edit Footer Settings',
            'all_items'     => 'Footer Settings',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-align-center',
        'supports'     => ['title', 'page-attributes'],
        'rewrite'      => false,
    ]);
}
add_action('init', 'avp_register_footer_section_cpt');

// ── Footer Meta Box ───────────────────────────────────────────
function avp_footer_section_meta_boxes() {
    add_meta_box(
        'footer_section_fields',
        'Footer Settings',
        'avp_footer_section_meta_box_html',
        'footer_section',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_footer_section_meta_boxes');
function avp_footer_section_meta_box_html($post) {
    $cta_title      = get_post_meta($post->ID, 'ftr_cta_title',      true) ?: 'Begin Your Journey to <span>Natural Healing</span>';
    $cta_desc       = get_post_meta($post->ID, 'ftr_cta_desc',       true) ?: 'Discover the power of authentic Ayurveda.';
    $cta_btn_text   = get_post_meta($post->ID, 'ftr_cta_btn_text',   true) ?: 'Book an Appointment';
    $cta_btn_link   = get_post_meta($post->ID, 'ftr_cta_btn_link',   true) ?: '/contact';
    $tagline        = get_post_meta($post->ID, 'ftr_tagline',        true) ?: 'Find Your <span>Nature.</span>';
    $tagline_desc   = get_post_meta($post->ID, 'ftr_tagline_desc',   true);
    $call_label     = get_post_meta($post->ID, 'ftr_call_label',     true) ?: 'Call Us Directly';
    $call_number    = get_post_meta($post->ID, 'ftr_call_number',    true);
    $address        = get_post_meta($post->ID, 'ftr_address',        true);
    $directions_url = get_post_meta($post->ID, 'ftr_directions_url', true);
    $fb_url         = get_post_meta($post->ID, 'ftr_fb',             true);
    $tw_url         = get_post_meta($post->ID, 'ftr_tw',             true);
    $li_url         = get_post_meta($post->ID, 'ftr_li',             true);
    $ig_url         = get_post_meta($post->ID, 'ftr_ig',             true);
    $copyright      = get_post_meta($post->ID, 'ftr_copyright',      true) ?: '© ' . date('Y') . ', All rights reserved.';
    $terms_url      = get_post_meta($post->ID, 'ftr_terms_url',      true) ?: '#';
    $privacy_url    = get_post_meta($post->ID, 'ftr_privacy_url',    true) ?: '#';
    $quick_links_raw = get_post_meta($post->ID, 'ftr_quick_links', true);
    $quick_links     = ($quick_links_raw && is_string($quick_links_raw)) ? json_decode($quick_links_raw, true) : [];
    if (!is_array($quick_links)) $quick_links = [];
    wp_nonce_field('avp_footer_section_save', 'avp_footer_section_nonce');
    ?>
    <style>
        .hs-ftr th { width: 200px; padding: 10px 8px; vertical-align: top; font-weight: 600; }
        .hs-ftr td { padding: 10px 8px; }
        .hs-ftr input[type=text], .hs-ftr textarea { width: 100%; box-sizing: border-box; }
        .hs-ftr .sh { background: #f0f0f0; font-weight: bold; font-size: 13px; padding: 8px 10px; }
        .ftr-ql-row { display: flex; gap: 8px; margin-bottom: 6px; align-items: center; }
        .ftr-ql-row input { flex: 1; }
        .ftr-ql-remove { color: #b32d2e; border: none; background: none; font-size: 20px; cursor: pointer; }
    </style>
    <table class="form-table hs-ftr">
        <!-- CTA Strip -->
        <tr><td colspan="2" class="sh">Top CTA Strip</td></tr>
        <tr>
            <th><label>CTA Title</label><br><small>Use &lt;span&gt; for coloured words</small></th>
            <td><input type="text" name="ftr_cta_title" value="<?php echo esc_attr($cta_title); ?>"></td>
        </tr>
        <tr>
            <th><label>CTA Description</label></th>
            <td><textarea name="ftr_cta_desc" rows="2"><?php echo esc_textarea($cta_desc); ?></textarea></td>
        </tr>
        <tr>
            <th><label>CTA Button Text</label></th>
            <td><input type="text" name="ftr_cta_btn_text" value="<?php echo esc_attr($cta_btn_text); ?>"></td>
        </tr>
        <tr>
            <th><label>CTA Button Link</label></th>
            <td><input type="text" name="ftr_cta_btn_link" value="<?php echo esc_attr($cta_btn_link); ?>" placeholder="/contact"></td>
        </tr>
        <!-- About Block -->
        <tr><td colspan="2" class="sh">Left Column — About / Call</td></tr>
        <tr>
            <th><label>Tagline</label><br><small>Use &lt;span&gt; for coloured words</small></th>
            <td><input type="text" name="ftr_tagline" value="<?php echo esc_attr($tagline); ?>"></td>
        </tr>
        <tr>
            <th><label>Tagline Description</label></th>
            <td><textarea name="ftr_tagline_desc" rows="2"><?php echo esc_textarea($tagline_desc); ?></textarea></td>
        </tr>
        <tr>
            <th><label>Call Label</label></th>
            <td><input type="text" name="ftr_call_label" value="<?php echo esc_attr($call_label); ?>" placeholder="Call Us Directly"></td>
        </tr>
        <tr>
            <th><label>Phone Number</label></th>
            <td><input type="text" name="ftr_call_number" value="<?php echo esc_attr($call_number); ?>" placeholder="+968 9XXX XXXX"></td>
        </tr>
        <!-- Quick Links -->
        <tr><td colspan="2" class="sh">Main Links (Footer Navigation)</td></tr>
        <tr>
            <td colspan="2">
                <input type="hidden" id="ftr_quick_links_json" name="ftr_quick_links_json"
                       value="<?php echo esc_attr(json_encode($quick_links)); ?>">
                <div id="ftr-ql-container">
                    <?php foreach ($quick_links as $ql): ?>
                    <div class="ftr-ql-row">
                        <input type="text" class="ftr-ql-label" value="<?php echo esc_attr($ql['label'] ?? ''); ?>" placeholder="Label">
                        <input type="text" class="ftr-ql-url"   value="<?php echo esc_attr($ql['url']   ?? ''); ?>" placeholder="/page-slug">
                        <button type="button" class="ftr-ql-remove" title="Remove">&times;</button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="add-ftr-ql" class="button button-primary" style="margin-top:8px;">+ Add Link</button>
            </td>
        </tr>
        <!-- Contact -->
        <tr><td colspan="2" class="sh">Contact Address</td></tr>
        <tr>
            <th><label>Address</label><br><small>Line breaks become &lt;br&gt;</small></th>
            <td><textarea name="ftr_address" rows="3"><?php echo esc_textarea($address); ?></textarea></td>
        </tr>
        <tr>
            <th><label>Google Maps / Directions URL</label></th>
            <td><input type="text" name="ftr_directions_url" value="<?php echo esc_attr($directions_url); ?>" placeholder="https://maps.google.com/..."></td>
        </tr>
        <!-- Social -->
        <tr><td colspan="2" class="sh">Social Media Links</td></tr>
        <tr>
            <th><label>Facebook URL</label></th>
            <td><input type="text" name="ftr_fb" value="<?php echo esc_attr($fb_url); ?>" placeholder="https://facebook.com/..."></td>
        </tr>
        <tr>
            <th><label>Twitter / X URL</label></th>
            <td><input type="text" name="ftr_tw" value="<?php echo esc_attr($tw_url); ?>" placeholder="https://x.com/..."></td>
        </tr>
        <tr>
            <th><label>LinkedIn URL</label></th>
            <td><input type="text" name="ftr_li" value="<?php echo esc_attr($li_url); ?>" placeholder="https://linkedin.com/..."></td>
        </tr>
        <tr>
            <th><label>Instagram URL</label></th>
            <td><input type="text" name="ftr_ig" value="<?php echo esc_attr($ig_url); ?>" placeholder="https://instagram.com/..."></td>
        </tr>
        <!-- Bottom Bar -->
        <tr><td colspan="2" class="sh">Bottom Bar</td></tr>
        <tr>
            <th><label>Copyright Text</label><br><small>Use &lt;span&gt; for coloured words</small></th>
            <td><input type="text" name="ftr_copyright" value="<?php echo esc_attr($copyright); ?>"></td>
        </tr>
        <tr>
            <th><label>Terms &amp; Conditions URL</label></th>
            <td><input type="text" name="ftr_terms_url" value="<?php echo esc_attr($terms_url); ?>" placeholder="/terms"></td>
        </tr>
        <tr>
            <th><label>Privacy Policy URL</label></th>
            <td><input type="text" name="ftr_privacy_url" value="<?php echo esc_attr($privacy_url); ?>" placeholder="/privacy"></td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        /* Quick links add/remove */
        $('#add-ftr-ql').on('click', function() {
            $('#ftr-ql-container').append(
                '<div class="ftr-ql-row">' +
                '<input type="text" class="ftr-ql-label" placeholder="Label">' +
                '<input type="text" class="ftr-ql-url"   placeholder="/page-slug">' +
                '<button type="button" class="ftr-ql-remove" title="Remove">&times;</button>' +
                '</div>'
            );
        });
        $(document).on('click', '.ftr-ql-remove', function() { $(this).closest('.ftr-ql-row').remove(); });
        /* Sync JSON before save */
        function syncFooter() {
            var links = [];
            $('#ftr-ql-container .ftr-ql-row').each(function() {
                var label = $(this).find('.ftr-ql-label').val().trim();
                var url   = $(this).find('.ftr-ql-url').val().trim();
                if (label || url) links.push({ label: label, url: url });
            });
            $('#ftr_quick_links_json').val(JSON.stringify(links));
        }
        $('#post').on('submit', syncFooter);
        $('#publish, #save-post').on('click', syncFooter);
    });
    </script>
    <?php
}

// ── Save Footer Meta ──────────────────────────────────────────
function avp_footer_section_save_meta($post_id) {
    if (get_post_type($post_id) !== 'footer_section') return;
    if (!isset($_POST['avp_footer_section_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_footer_section_nonce'], 'avp_footer_section_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    // Plain text fields
    $text_fields = [
        'ftr_cta_desc', 'ftr_cta_btn_text', 'ftr_cta_btn_link',
        'ftr_tagline_desc', 'ftr_call_label', 'ftr_call_number',
        'ftr_address', 'ftr_directions_url',
        'ftr_fb', 'ftr_tw', 'ftr_li', 'ftr_ig',
        'ftr_copyright', 'ftr_terms_url', 'ftr_privacy_url',
    ];
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
        }
    }
    // Fields that allow <span> HTML
    $html_fields = ['ftr_cta_title', 'ftr_tagline'];
    foreach ($html_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, wp_kses($_POST[$field], [
                'span' => ['class' => [], 'style' => []],
                'br'   => [],
            ]));
        }
    }
    // Quick links JSON
    if (isset($_POST['ftr_quick_links_json'])) {
        $raw   = json_decode(stripslashes($_POST['ftr_quick_links_json']), true);
        $clean = [];
        if (is_array($raw)) {
            foreach ($raw as $ql) {
                $label = sanitize_text_field($ql['label'] ?? '');
                $url   = sanitize_text_field($ql['url']   ?? '');
                if ($label || $url) $clean[] = ['label' => $label, 'url' => $url];
            }
        }
        update_post_meta($post_id, 'ftr_quick_links', json_encode($clean));
    }
}
add_action('save_post', 'avp_footer_section_save_meta');

// ── Force Classic Editor for footer_section ───────────────────
add_filter('use_block_editor_for_post_type', function($use, $post_type) {
    if ($post_type === 'footer_section') return false;
    return $use;
}, 10, 2);
add_action('admin_enqueue_scripts', function($hook) {
    if (get_current_screen()->post_type !== 'home_section') return;
    wp_localize_script('jquery', 'avpAdmin', [
        'wellnessBase' => home_url('/wellness-programs/'),
        'treatmentsBase' => '/treatments/',
    ]);
});
/**
 * ============================================================
 * APPOINTMENT REQUESTS — PASTE THIS BLOCK INTO functions.php
 * ============================================================
 *
 * What this adds:
 *  1. branches CPT             — stores clinic branches
 *  2. appointment_request CPT  — stores every submission
 *  3. Meta box                 — displays all fields in admin
 *  4. AJAX: get doctors by branch
 *  5. AJAX handler             — validates, saves, emails
 *  6. Routing                  — /appointment → appointment.php
 *  7. Page title filter        — correct <title> tag
 * ============================================================
 */
// ── NOTE: BRANCHES ───────────────────────────────────────────
// Your functions.php already registers a 'branch' TAXONOMY on
// the doctors CPT (section 12). That is what the appointment
// form uses — no extra CPT or meta field is needed.
// Doctors are filtered by assigning them the correct 'branch'
// taxonomy term in wp-admin (Doctors → Edit Doctor → Branches).
// ── 1. REGISTER APPOINTMENT REQUEST CPT ──────────────────────

function avp_register_appointment_cpt() {
    register_post_type('appointment_request', [
        'labels' => [
            'name'          => 'Appointment Requests',
            'singular_name' => 'Appointment Request',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Request',
            'edit_item'     => 'Appointment Request Details',
            'all_items'     => 'Appointment Requests',
            'search_items'  => 'Search Requests',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => false,
        'menu_icon'     => 'dashicons-calendar-alt',
        'supports'      => ['title'],
        'rewrite'       => false,
        'capabilities'  => [
            'create_posts' => 'do_not_allow',
        ],
        'map_meta_cap'  => true,
    ]);
}
add_action('init', 'avp_register_appointment_cpt');
// ── 2. META BOX — display all submitted fields ────────────────

function avp_appointment_meta_boxes() {
    add_meta_box(
        'appointment_request_fields',
        'Appointment Details',
        'avp_appointment_meta_box_html',
        'appointment_request',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_appointment_meta_boxes');

function avp_appointment_meta_box_html($post) {
    $fields = [
        'appt_name'      => 'Full Name',
        'appt_op_number' => 'OP Number',
        'appt_age'       => 'Age',
        'appt_phone'     => 'Phone Number',
        'appt_branch'    => 'Branch',
        'appt_doctor'    => 'Doctor',
        'appt_date'      => 'Requested Date',
        'appt_time'      => 'Preferred Time',
        'appt_message'   => 'Additional Notes',
        'appt_submitted' => 'Submitted At',
        'appt_status'    => 'Status',
    ];
    ?>
    <style>
        .appt-detail-table th { width:180px; padding:10px 8px; font-weight:600; vertical-align:top; color:#444; }
        .appt-detail-table td { padding:10px 8px; }
        .appt-detail-table tr:nth-child(even) { background:#f9f9f9; }
        .appt-status-select { padding:4px 8px; border:1px solid #ccc; border-radius:4px; }
    </style>

    <div style="margin: 10px 0 16px;">
        <a href="<?php echo esc_url(admin_url('edit.php?post_type=appointment_request')); ?>" class="button button-secondary">
            &larr; Back to Appointment Requests
        </a>
    </div>

    <table class="form-table appt-detail-table">
        <?php foreach ($fields as $key => $label) :
            $value = get_post_meta($post->ID, $key, true);
            if (empty($value) && $key !== 'appt_status') continue;
        ?>
        <tr>
            <th><?php echo esc_html($label); ?></th>
            <td>
                <?php if ($key === 'appt_status') :
                    $status = $value ?: 'pending';
                    wp_nonce_field('avp_appt_status_save', 'avp_appt_status_nonce');
                    ?>
                    <select name="appt_status" class="appt-status-select">
                        <option value="pending"   <?php selected($status, 'pending');   ?>>⏳ Pending</option>
                        <option value="confirmed" <?php selected($status, 'confirmed'); ?>>✅ Confirmed</option>
                        <option value="cancelled" <?php selected($status, 'cancelled'); ?>>❌ Cancelled</option>
                        <option value="completed" <?php selected($status, 'completed'); ?>>✔️ Completed</option>
                    </select>
                <?php elseif ($key === 'appt_message') : ?>
                    <p style="white-space:pre-wrap;margin:0;"><?php echo esc_html($value); ?></p>
                <?php else : ?>
                    <?php echo esc_html($value); ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php
}

// Save the status field when an admin updates it
function avp_appointment_save_status($post_id) {
    if (get_post_type($post_id) !== 'appointment_request') return;
    if (!isset($_POST['avp_appt_status_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_appt_status_nonce'], 'avp_appt_status_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['appt_status'])) {
        $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];
        $status  = sanitize_text_field($_POST['appt_status']);
        if (in_array($status, $allowed)) {
            update_post_meta($post_id, 'appt_status', $status);
        }
    }
}
add_action('save_post_appointment_request', 'avp_appointment_save_status');
// ── Admin list columns ────────────────────────────────────────

add_filter('manage_appointment_request_posts_columns', function ($cols) {
    return [
        'cb'             => '<input type="checkbox" />',
        'title'          => 'Patient',
        'appt_phone'     => 'Phone',
        'appt_branch'    => 'Branch',
        'appt_doctor'    => 'Doctor',
        'appt_slot'      => 'Appointment Date & Slot',
        'appt_notes'     => 'Notes',
        'appt_status'    => 'Status',
        'appt_submitted' => 'Submitted At',
    ];
});

add_action('manage_appointment_request_posts_custom_column', function ($col, $post_id) {
    switch ($col) {
        case 'appt_phone':
            $age = get_post_meta($post_id, 'appt_age', true);
            $op  = get_post_meta($post_id, 'appt_op_number', true);
            if ($age || $op) {
                $meta_parts = [];
                if ($age) $meta_parts[] = 'Age: ' . esc_html($age);
                if ($op)  $meta_parts[] = 'OP: ' . esc_html($op);
                echo '<span class="avp-patient-meta-raw" style="display:none;">' . implode(' &bull; ', $meta_parts) . '</span>';
            }
            $phone = get_post_meta($post_id, 'appt_phone', true);
            if ($phone) {
                $clean = preg_replace('/[^\d+]/', '', $phone);
                echo '<a href="tel:' . esc_attr($clean) . '" class="avp-admin-link avp-tel-link" title="Call ' . esc_attr($phone) . '">'
                   . '<span class="dashicons dashicons-phone"></span> '
                   . esc_html($phone)
                   . '</a>';
            } else {
                echo '<span class="avp-empty">—</span>';
            }
            break;

        case 'appt_branch':
            $branch = get_post_meta($post_id, 'appt_branch', true);
            echo $branch 
                ? '<span class="avp-admin-badge avp-badge-branch">' . esc_html($branch) . '</span>'
                : '<span class="avp-empty">—</span>';
            break;

        case 'appt_doctor':
            $doctor = get_post_meta($post_id, 'appt_doctor', true);
            echo $doctor 
                ? '<span class="avp-doctor-name"><span class="dashicons dashicons-businessperson"></span> ' . esc_html($doctor) . '</span>'
                : '<span class="avp-empty">—</span>';
            break;

        case 'appt_slot':
            $date = get_post_meta($post_id, 'appt_date', true);
            $time = get_post_meta($post_id, 'appt_time', true);
            $formatted_date = $date ? date_i18n('d M Y (D)', strtotime($date)) : '—';
            echo '<div class="avp-slot-date"><span class="dashicons dashicons-calendar-alt"></span> ' . esc_html($formatted_date) . '</div>';
            if ($time) {
                echo '<div class="avp-slot-time"><span class="dashicons dashicons-clock"></span> ' . esc_html($time) . '</div>';
            }
            break;

        case 'appt_notes':
            $notes = get_post_meta($post_id, 'appt_message', true);
            if ($notes) {
                $short = mb_strimwidth($notes, 0, 70, '…');
                if (mb_strlen($notes) > 70) {
                    echo '<div class="avp-notes-wrap">'
                       . '<span class="avp-notes-short">' . esc_html($short) . '</span> '
                       . '<button type="button" class="avp-toggle-notes button-link" data-full="' . esc_attr($notes) . '">More</button>'
                       . '</div>';
                } else {
                    echo '<span class="avp-notes-full">' . esc_html($notes) . '</span>';
                }
            } else {
                echo '<span class="avp-empty">—</span>';
            }
            break;

        case 'appt_status':
            $s = get_post_meta($post_id, 'appt_status', true) ?: 'pending';
            $statuses = [
                'pending'   => ['label' => '⏳ Pending',   'class' => 'status-pending'],
                'confirmed' => ['label' => '✅ Confirmed', 'class' => 'status-confirmed'],
                'cancelled' => ['label' => '❌ Cancelled', 'class' => 'status-cancelled'],
                'completed' => ['label' => '✔️ Completed', 'class' => 'status-completed'],
            ];
            $current_class = $statuses[$s]['class'] ?? 'status-pending';
            echo '<div class="avp-status-cell ' . esc_attr($current_class) . '">';
            echo '<select class="avp-ajax-status-select" data-post-id="' . esc_attr($post_id) . '" data-nonce="' . wp_create_nonce('avp_update_status_nonce') . '">';
            foreach ($statuses as $key => $data) {
                $sel = selected($s, $key, false);
                echo '<option value="' . esc_attr($key) . '" ' . $sel . '>' . esc_html($data['label']) . '</option>';
            }
            echo '</select>';
            echo '<span class="avp-status-feedback"></span>';
            echo '</div>';
            break;

        case 'appt_submitted':
            $sub = get_post_meta($post_id, 'appt_submitted', true);
            if ($sub) {
                echo '<span class="avp-submitted-time">' . esc_html($sub) . '</span>';
            } else {
                echo esc_html(get_the_date('d M Y, h:i A', $post_id));
            }
            break;
    }
}, 10, 2);
// ── 3. AJAX: GET DOCTORS BY BRANCH ───────────────────────────
// Uses the existing 'branch' taxonomy already registered on the
// doctors CPT. Doctors are filtered by their assigned branch term.
// To assign a doctor to a branch: Doctors → Edit Doctor → Branches
// (right-hand panel in wp-admin).

add_action('wp_ajax_avp_get_doctors_by_branch',        'avp_get_doctors_by_branch');
add_action('wp_ajax_nopriv_avp_get_doctors_by_branch', 'avp_get_doctors_by_branch');

if (!function_exists('avp_get_doctors_by_branch')) :
function avp_get_doctors_by_branch() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'avp_get_doctors')) {
        wp_send_json_error(['message' => 'Security check failed.']);
    }

    $term_id = absint($_POST['term_id'] ?? 0);
    if (!$term_id) {
        wp_send_json_error(['message' => 'Invalid branch.']);
    }

    // Query doctors assigned to this branch taxonomy term
    $doctors = get_posts([
        'post_type'      => 'doctors',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'post_status'    => 'publish',
        'tax_query'      => [
            [
                'taxonomy' => 'branch',
                'field'    => 'term_id',
                'terms'    => $term_id,
            ],
        ],
    ]);

    $list = array_map(fn($d) => ['id' => $d->ID, 'name' => $d->post_title], $doctors);

    wp_send_json_success(['doctors' => $list]);
}
endif;
// ── Turnstile CAPTCHA Verification Helper ────────────────────
if (!function_exists('avp_verify_turnstile')) :
function avp_verify_turnstile($token) {
    if (empty($token)) {
        return false;
    }
    $secret_key = defined('CF_TURNSTILE_SECRET_KEY') ? CF_TURNSTILE_SECRET_KEY : '1x0000000000000000000000000000000AA';
    
    $response = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        'body' => [
            'secret'   => $secret_key,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ],
    ]);

    if (is_wp_error($response)) {
        return false;
    }

    $response_body = wp_remote_retrieve_body($response);
    $result        = json_decode($response_body, true);

    return !empty($result['success']);
}
endif;

// ── 4. AJAX HANDLER — validate, save, email ───────────────────

add_action('wp_ajax_avp_submit_appointment',        'avp_handle_appointment_submission');
add_action('wp_ajax_nopriv_avp_submit_appointment', 'avp_handle_appointment_submission');
if (!function_exists('avp_handle_appointment_submission')) :
function avp_handle_appointment_submission() {

    // Nonce check
    if (!isset($_POST['appt_nonce']) ||
        !wp_verify_nonce($_POST['appt_nonce'], 'avp_appointment_request')) {
        wp_send_json_error(['message' => 'Security check failed. Please refresh the page and try again.']);
    }

    // Turnstile CAPTCHA check
    $turnstile_response = isset($_POST['cf-turnstile-response']) ? sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'])) : '';
    if (!avp_verify_turnstile($turnstile_response)) {
        wp_send_json_error(['message' => 'Security verification failed. Please try again.']);
    }
    // Sanitise
    $name      = sanitize_text_field(wp_unslash($_POST['appt_name']      ?? ''));
    $op_number = sanitize_text_field(wp_unslash($_POST['appt_op_number'] ?? ''));
    $age       = absint($_POST['appt_age'] ?? 0);
    $phone     = sanitize_text_field(wp_unslash($_POST['appt_phone']     ?? ''));
    $branch    = sanitize_text_field(wp_unslash($_POST['appt_branch']    ?? ''));
    $doctor    = sanitize_text_field(wp_unslash($_POST['appt_doctor']    ?? ''));
    $date      = sanitize_text_field(wp_unslash($_POST['appt_date']      ?? ''));
    $time      = sanitize_text_field(wp_unslash($_POST['appt_time']      ?? ''));
    $message   = sanitize_textarea_field(wp_unslash($_POST['appt_message'] ?? ''));

    // Validate
    $errors = [];
    if (empty($name) || strlen(trim($name)) < 2) $errors[] = 'Please enter a valid full name.';
    if ($age < 1 || $age > 120)                  $errors[] = 'Please enter a valid age (1–120).';
    if (empty($phone))                            $errors[] = 'Phone Number is required.';
    elseif (!preg_match('/^\+?[\d\s\-]{7,15}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if (empty($branch))                           $errors[] = 'Please select a branch.';
    if (empty($doctor))                           $errors[] = 'Please select a doctor.';
    if (empty($date))                             $errors[] = 'Please select an appointment date.';
    elseif (strtotime($date) < strtotime('today')) $errors[] = 'Appointment date must be a future date.';
    if (empty($time))                             $errors[] = 'Please select a preferred time.';

    if (!empty($errors)) {
        wp_send_json_error(['message' => implode('<br>', $errors)]);
    }

    // Save CPT post
    $post_title = $name . ' — ' . date('d M Y', strtotime($date));

    $post_id = wp_insert_post([
        'post_type'   => 'appointment_request',
        'post_title'  => $post_title,
        'post_status' => 'publish',
        'meta_input'  => [
            'appt_name'      => $name,
            'appt_op_number' => $op_number,
            'appt_age'       => $age,
            'appt_phone'     => $phone,
            'appt_branch'    => $branch,
            'appt_doctor'    => $doctor,
            'appt_date'      => $date,
            'appt_time'      => $time,
            'appt_message'   => $message,
            'appt_status'    => 'pending',
            'appt_submitted' => current_time('d M Y, h:i A'),
        ],
    ]);

    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => 'Could not save your request. Please try again or call us directly.']);
    }

    // Send notification email
    avp_send_appointment_notification($post_id, compact(
        'name', 'op_number', 'age', 'phone', 'branch', 'doctor', 'date', 'time', 'message'
    ));

    wp_send_json_success([
        'message' => 'Thank you, <strong>' . esc_html($name) . '</strong>! Your appointment request has been received. Our team will contact you shortly to confirm.',
    ]);
}
endif;

if (!function_exists('avp_send_appointment_notification')) :
function avp_send_appointment_notification($post_id, $data) {
    $admin_email = 'info@coimbatoreayurvediccentre.com'; // ← change to clinic email

    $site_name  = get_bloginfo('name');
    $admin_url  = admin_url('edit.php?post_type=appointment_request');
    $date_fmt   = !empty($data['date']) ? date('d M Y', strtotime($data['date'])) : '';

    $subject = '[' . $site_name . '] New Appointment Request — ' . $data['name'];

    $body  = "A new appointment request has been submitted.\n\n";
    $body .= "─────────────────────────────\n";
    $body .= "Patient Name   : {$data['name']}\n";
    $body .= "OP Number      : " . ($data['op_number'] ?: 'N/A') . "\n";
    $body .= "Age            : {$data['age']}\n";
    $body .= "Phone          : {$data['phone']}\n";
    $body .= "Branch         : {$data['branch']}\n";
    $body .= "Doctor         : {$data['doctor']}\n";
    $body .= "Requested Date : {$date_fmt}\n";
    $body .= "Preferred Time : {$data['time']}\n";
    if (!empty($data['message'])) {
        $body .= "Notes          : {$data['message']}\n";
    }
    $body .= "─────────────────────────────\n\n";
    $body .= "View in WordPress admin:\n{$admin_url}\n";

    wp_mail(
        $admin_email,
        $subject,
        $body,
        ['Content-Type: text/plain; charset=UTF-8']
    );
}
endif;
/*----------------------appointment-doctor-------------------------- */
add_action('wp_footer', function() {
    if (strpos($_SERVER['REQUEST_URI'], '/appointment') === false) return;
    ?>
    <script>
    (function waitForjQuery() {
        if (typeof window.jQuery === 'undefined') {
            return setTimeout(waitForjQuery, 50);
        }
        apptFormInit(window.jQuery);
    })();

    window.turnstileCallback = function(token) {
        if (typeof window.jQuery !== 'undefined') {
            var $ = window.jQuery;
            $('#appt_captcha').removeClass('is-invalid').addClass('is-valid');
            $('#err-appt_captcha').text('').removeClass('visible');
        }
    };

    function apptFormInit($) {

        var $form      = $('#appointment-form');
        var $msg       = $('#appt-message');
        var $btn       = $('#appt-submit-btn');
        var $branchSel = $('#appt_branch');
        var $doctorSel = $('#appt_doctor');
        var tomorrow   = '<?php echo date("Y-m-d", strtotime("+1 day")); ?>';

        var rules = {
            appt_name: function(v) {
                if (!v.trim()) return 'Full Name is required.';
                if (v.trim().length < 2) return 'Please enter a valid name.';
                return '';
            },
            appt_age: function(v) {
                if (!v) return 'Age is required.';
                var n = parseInt(v, 10);
                if (isNaN(n) || n < 1 || n > 120) return 'Please enter a valid age (1–120).';
                return '';
            },
            appt_phone: function(v) {
                if (!v.trim()) return 'Phone Number is required.';
                if (!/^\+?[\d\s\-]{7,15}$/.test(v.trim())) return 'Please enter a valid phone number.';
                return '';
            },
            appt_branch: function(v) { if (!v) return 'Please select a branch.'; return ''; },
            appt_doctor: function(v) { if (!v) return 'Please select a doctor.'; return ''; },
            appt_date:   function(v) {
                if (!v) return 'Appointment date is required.';
                if (v < tomorrow) return 'Please select a future date.';
                return '';
            },
            appt_time: function(v) { if (!v) return 'Please select a preferred time.'; return ''; },
            appt_captcha: function(v) {
                if (!v) return 'Please complete the security check.';
                return '';
            },
        };

        function showError(fieldId, msg) {
            $('#' + fieldId).removeClass('is-valid').addClass('is-invalid');
            $('#err-' + fieldId).text(msg).addClass('visible');
        }
        function clearError(fieldId) {
            $('#' + fieldId).removeClass('is-invalid').addClass('is-valid');
            $('#err-' + fieldId).text('').removeClass('visible');
        }
        function validateField(fieldId) {
            if (!rules[fieldId]) return true;
            var val = (fieldId === 'appt_captcha')
                ? ($('[name="cf-turnstile-response"]').val() || '')
                : ($('#' + fieldId).val() || '');
            var err = rules[fieldId](val);
            if (err) { showError(fieldId, err); return false; }
            clearError(fieldId);
            return true;
        }

        $form.on('input', 'input[id]', function() {
            var id = $(this).attr('id');
            if (rules[id]) validateField(id);
        });
        $form.on('blur', 'input[id], select[id], textarea[id]', function() {
            var id = $(this).attr('id');
            if (rules[id]) validateField(id);
        });

        $branchSel.on('change', function() {
            validateField('appt_branch');
            var termId        = $(this).val();
            var pendingDoctor = $doctorSel.data('pending-doctor') || '';

            $doctorSel.prop('disabled', true).empty()
                      .append('<option value="" disabled selected hidden>Loading doctors…</option>');
            $('#err-appt_doctor').text('').removeClass('visible');
            $doctorSel.removeClass('is-valid is-invalid');

            $.ajax({
                url:  '<?php echo esc_js(admin_url("admin-ajax.php")); ?>',
                type: 'POST',
                data: {
                    action:  'avp_get_doctors_by_branch',
                    term_id: termId,
                    nonce:   '<?php echo esc_js(wp_create_nonce("avp_get_doctors")); ?>',
                },
                success: function(res) {
                    $doctorSel.empty().append('<option value="" disabled selected hidden>Select Doctor</option>');
                    if (res.success && res.data.doctors && res.data.doctors.length) {
                        $.each(res.data.doctors, function(i, doc) {
                            var $opt = $('<option>', { value: doc.name, text: doc.name });
                            if (pendingDoctor && doc.name.trim() === pendingDoctor.trim()) {
                                $opt.prop('selected', true);
                            }
                            $doctorSel.append($opt);
                        });
                        $doctorSel.prop('disabled', false);
                        $doctorSel.data('pending-doctor', '');
                    } else {
                        $doctorSel.empty()
                                  .append('<option value="" disabled selected hidden>No doctors found</option>')
                                  .prop('disabled', true);
                    }
                },
                error: function() {
                    $doctorSel.empty()
                              .append('<option value="" disabled selected hidden>Error loading doctors</option>')
                              .prop('disabled', true);
                },
            });
        });

        $doctorSel.on('change', function() { validateField('appt_doctor'); });

        var preDoctor = '<?php echo esc_js(isset($_GET["doctor"]) ? sanitize_text_field(urldecode($_GET["doctor"])) : ""); ?>';
        var preBid    = <?php echo isset($_GET["bid"]) ? absint($_GET["bid"]) : 0; ?>;

        if (preBid && $branchSel.find('option[value="' + preBid + '"]').length) {
            $doctorSel.data('pending-doctor', preDoctor);
            $branchSel.val(preBid).trigger('change');
        }

        $form.on('submit', function(e) {
            e.preventDefault();
            var valid = true;
            $.each(rules, function(id) { if (!validateField(id)) valid = false; });
            if (!valid) {
                var $first = $form.find('.is-invalid').first();
                if ($first.length) $('html,body').animate({ scrollTop: $first.offset().top - 120 }, 300);
                return;
            }

            $btn.prop('disabled', true).find('.text').text('Submitting…');
            $msg.hide().removeClass('success error');

            var formData = $form.serializeArray();
            $.each(formData, function(i, field) {
                if (field.name === 'appt_branch') {
                    field.value = $branchSel.find('option:selected').data('name');
                }
            });

            $.ajax({
                url:  '<?php echo esc_js(admin_url("admin-ajax.php")); ?>',
                type: 'POST',
                data: $.param(formData),
                success: function(response) {
                    if (response.success) {
                        $msg.addClass('success').html(response.data.message).fadeIn();
                        $form[0].reset();
                        $doctorSel.prop('disabled', true).empty()
                                  .append('<option value="" disabled selected hidden>Select Branch First</option>');
                        $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
                        if (typeof turnstile !== 'undefined') {
                            turnstile.reset();
                        }
                    } else {
                        $msg.addClass('error').html(response.data.message).fadeIn();
                        if (typeof turnstile !== 'undefined') {
                            turnstile.reset();
                        }
                    }
                },
                error: function() {
                    $msg.addClass('error').html('Something went wrong. Please try again or call us directly.').fadeIn();
                    if (typeof turnstile !== 'undefined') {
                        turnstile.reset();
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).find('.text').text('Book Consultation');
                    $('html,body').animate({ scrollTop: $msg.offset().top - 100 }, 400);
                },
            });
        });

    }
    </script>
    <?php
}, 99);
/**
 * ============================================================
 * CONTACT FORM HELPERS — paste these into functions.php
 *
 * These REPLACE the versions from functions-contact-additions.php
 * Both functions now accept a $source parameter so the admin
 * can see which page (Contact page or a Treatment page) the
 * inquiry came from inside wp-admin → Contact Inquiries.
 * ============================================================
 */
// ── 1. REGISTER Contact Inquiries CPT ────────────────────────
// Stores every contact form submission (from contact.php AND
// single-treatment.php) so admins can review them in wp-admin.

function avp_register_contact_inquiry_cpt() {
    register_post_type('contact_inquiry', [
        'labels' => [
            'name'          => 'Contact Enquiries',
            'singular_name' => 'Contact Enquiry',
            'all_items'     => 'Contact Enquiries',
            'edit_item'     => 'Contact Enquiry Details',
            'search_items'  => 'Search Enquiries',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_icon'    => 'dashicons-email-alt',
        'supports'     => ['title'],
        'rewrite'      => false,
        'capabilities' => ['create_posts' => 'do_not_allow'],
        'map_meta_cap' => true,
    ]);
}
add_action('init', 'avp_register_contact_inquiry_cpt');
// ── 2. META BOX — display all saved fields ────────────────────

function avp_contact_inquiry_meta_boxes() {
    add_meta_box(
        'contact_inquiry_fields',
        'Enquiry Details',
        'avp_contact_inquiry_meta_box_html',
        'contact_inquiry',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_contact_inquiry_meta_boxes');

function avp_contact_inquiry_meta_box_html($post) {
    $fields = [
        'ci_name'      => 'Full Name',
        'ci_email'     => 'Email Address',
        'ci_phone'     => 'Phone Number',
        'ci_branch'    => 'Branch',
        'ci_topic'     => 'Treatment / Topic',
        'ci_message'   => 'Message',
        'ci_source'    => 'Submitted From',
        'ci_submitted' => 'Submitted At',
    ];
    ?>
    <style>
        .ci-table th { width:160px; padding:10px 8px; font-weight:600; vertical-align:top; color:#444; border-bottom:1px solid #f0f0f0; }
        .ci-table td { padding:10px 8px; border-bottom:1px solid #f0f0f0; }
        .ci-table tr:nth-child(even) td,
        .ci-table tr:nth-child(even) th { background:#f9f9f9; }
        .ci-source-badge {
            display:inline-block;
            background:#e8f5e9;
            color:#2e7d32;
            border:1px solid #a5d6a7;
            border-radius:4px;
            padding:2px 10px;
            font-size:13px;
            font-weight:600;
        }
    </style>

    <div style="margin: 10px 0 16px;">
        <a href="<?php echo esc_url(admin_url('edit.php?post_type=contact_inquiry')); ?>" class="button button-secondary">
            &larr; Back to Contact Enquiries
        </a>
    </div>

    <table class="form-table ci-table">
        <?php foreach ($fields as $key => $label) :
            $value = get_post_meta($post->ID, $key, true);
            if (empty($value)) continue;
        ?>
        <tr>
            <th><?php echo esc_html($label); ?></th>
            <td>
                <?php if ($key === 'ci_message') : ?>
                    <p style="white-space:pre-wrap;margin:0;"><?php echo esc_html($value); ?></p>
                <?php elseif ($key === 'ci_email') : ?>
                    <a href="mailto:<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></a>
                <?php elseif ($key === 'ci_phone') : ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $value)); ?>"><?php echo esc_html($value); ?></a>
                <?php elseif ($key === 'ci_source') : ?>
                    <span class="ci-source-badge"><?php echo esc_html($value); ?></span>
                <?php else : ?>
                    <?php echo esc_html($value); ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php
}
// ── 3. ADMIN LIST COLUMNS ─────────────────────────────────────

add_filter('manage_contact_inquiry_posts_columns', function ($cols) {
    return [
        'cb'           => '<input type="checkbox" />',
        'title'        => 'Name',
        'ci_contact'   => 'Contact Info',
        'ci_branch'    => 'Branch',
        'ci_topic'     => 'Treatment / Topic',
        'ci_message'   => 'Message',
        'ci_source'    => 'Source Page',
        'ci_submitted' => 'Submitted At',
    ];
});

add_action('manage_contact_inquiry_posts_custom_column', function ($col, $post_id) {
    switch ($col) {
        case 'ci_contact':
            $phone = get_post_meta($post_id, 'ci_phone', true);
            $email = get_post_meta($post_id, 'ci_email', true);
            if ($phone) {
                $clean = preg_replace('/[^\d+]/', '', $phone);
                echo '<div class="avp-contact-line"><a href="tel:' . esc_attr($clean) . '" class="avp-admin-link avp-tel-link" title="Call ' . esc_attr($phone) . '">'
                   . '<span class="dashicons dashicons-phone"></span> ' . esc_html($phone) . '</a></div>';
            }
            if ($email) {
                echo '<div class="avp-contact-line"><a href="mailto:' . esc_attr($email) . '" class="avp-admin-link avp-email-link" title="Email ' . esc_attr($email) . '">'
                   . '<span class="dashicons dashicons-email"></span> ' . esc_html($email) . '</a></div>';
            }
            if (!$phone && !$email) {
                echo '<span class="avp-empty">—</span>';
            }
            break;

        case 'ci_branch':
            $branch = get_post_meta($post_id, 'ci_branch', true);
            echo $branch 
                ? '<span class="avp-admin-badge avp-badge-branch">' . esc_html($branch) . '</span>'
                : '<span class="avp-empty">—</span>';
            break;

        case 'ci_topic':
            $topic = get_post_meta($post_id, 'ci_topic', true);
            echo $topic 
                ? '<span class="avp-topic-text">' . esc_html($topic) . '</span>'
                : '<span class="avp-empty">—</span>';
            break;

        case 'ci_message':
            $msg = get_post_meta($post_id, 'ci_message', true);
            if ($msg) {
                $short = mb_strimwidth($msg, 0, 80, '…');
                if (mb_strlen($msg) > 80) {
                    echo '<div class="avp-notes-wrap">'
                       . '<span class="avp-notes-short">' . esc_html($short) . '</span> '
                       . '<button type="button" class="avp-toggle-notes button-link" data-full="' . esc_attr($msg) . '">More</button>'
                       . '</div>';
                } else {
                    echo '<span class="avp-notes-full">' . esc_html($msg) . '</span>';
                }
            } else {
                echo '<span class="avp-empty">—</span>';
            }
            break;

        case 'ci_source':
            $src = get_post_meta($post_id, 'ci_source', true) ?: 'Contact Page';
            echo '<span class="avp-admin-badge avp-badge-source">' . esc_html($src) . '</span>';
            break;

        case 'ci_submitted':
            $submitted = get_post_meta($post_id, 'ci_submitted', true);
            if ($submitted) {
                echo '<span class="avp-submitted-time">' . esc_html($submitted) . '</span>';
            } else {
                echo esc_html(get_the_date('d M Y, h:i A', $post_id));
            }
            break;
    }
}, 10, 2);

// ── SHARED ADMIN ENHANCEMENTS (Appointment Requests & Contact Enquiries) ──

// 1. Format the Title column (clean plain text name, no raw HTML tags)
add_filter('the_title', function ($title, $id = null) {
    if (is_admin() && $id) {
        $pt = get_post_type($id);
        if ($pt === 'appointment_request') {
            $name = get_post_meta($id, 'appt_name', true);
            return !empty($name) ? $name : $title;
        }
        if ($pt === 'contact_inquiry') {
            $name = get_post_meta($id, 'ci_name', true);
            return !empty($name) ? $name : $title;
        }
    }
    return $title;
}, 10, 2);

// 2. Remove edit/view actions; keep Trash
add_filter('post_row_actions', function ($actions, $post) {
    if (in_array($post->post_type, ['appointment_request', 'contact_inquiry'])) {
        unset($actions['edit']);
        unset($actions['inline hide-if-no-js']);
        unset($actions['view']);
    }
    return $actions;
}, 10, 2);

// 3. Search post meta (Phone, Doctor, Branch, Email, Message, Notes)
add_filter('posts_search', function ($search, $query) {
    global $wpdb;
    if (!is_admin() || !$query->is_main_query() || empty($query->get('s'))) return $search;

    $post_type = $query->get('post_type');
    if (!in_array($post_type, ['appointment_request', 'contact_inquiry'])) return $search;

    $term = esc_sql($wpdb->esc_like($query->get('s')));
    if (empty($term)) return $search;

    $search = " AND (
        ({$wpdb->posts}.post_title LIKE '%{$term}%')
        OR EXISTS (
            SELECT 1 FROM {$wpdb->postmeta} 
            WHERE {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID 
            AND {$wpdb->postmeta}.meta_value LIKE '%{$term}%'
        )
    ) ";
    return $search;
}, 10, 2);

// 4. AJAX status updater for appointments
add_action('wp_ajax_avp_update_appointment_status', function () {
    if (!check_ajax_referer('avp_update_status_nonce', 'nonce', false)) {
        wp_send_json_error(['message' => 'Security check failed.']);
    }
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(['message' => 'Permission denied.']);
    }
    $post_id = absint($_POST['post_id'] ?? 0);
    $status  = sanitize_text_field($_POST['status'] ?? '');
    $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];

    if (!$post_id || !in_array($status, $allowed)) {
        wp_send_json_error(['message' => 'Invalid data.']);
    }

    update_post_meta($post_id, 'appt_status', $status);
    wp_send_json_success(['status' => $status, 'message' => 'Saved!']);
});

// 5. Admin CSS
add_action('admin_head-edit.php', function () {
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->post_type, ['appointment_request', 'contact_inquiry'])) return;
    ?>
    <style>
        /* Disable navigation on title link */
        .post-type-appointment_request .row-title,
        .post-type-contact_inquiry .row-title {
            pointer-events: none;
            cursor: default;
            color: #1d2327 !important;
            text-decoration: none !important;
            font-weight: 700;
            font-size: 13.5px;
        }

        /* Column widths */
        .post-type-appointment_request .column-title { width: 14%; }
        .post-type-appointment_request .column-appt_phone { width: 11%; }
        .post-type-appointment_request .column-appt_branch { width: 8%; }
        .post-type-appointment_request .column-appt_doctor { width: 15%; }
        .post-type-appointment_request .column-appt_slot { width: 16%; }
        .post-type-appointment_request .column-appt_notes { width: 14%; }
        .post-type-appointment_request .column-appt_status { width: 12%; }
        .post-type-appointment_request .column-appt_submitted { width: 10%; }

        .post-type-contact_inquiry .column-title { width: 13%; }
        .post-type-contact_inquiry .column-ci_contact { width: 16%; }
        .post-type-contact_inquiry .column-ci_branch { width: 9%; }
        .post-type-contact_inquiry .column-ci_topic { width: 13%; }
        .post-type-contact_inquiry .column-ci_message { width: 27%; }
        .post-type-contact_inquiry .column-ci_source { width: 11%; }
        .post-type-contact_inquiry .column-ci_submitted { width: 11%; }

        /* Typography & Meta elements */
        .avp-patient-sub {
            font-size: 11px;
            color: #646970;
            margin-top: 3px;
            line-height: 1.3;
        }
        .avp-admin-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #2271b1;
            font-weight: 600;
            text-decoration: none;
            font-size: 12.5px;
        }
        .avp-admin-link:hover {
            color: #135e96;
            text-decoration: underline;
        }
        .avp-tel-link .dashicons-phone {
            transform: scaleX(-1);
            -webkit-transform: scaleX(-1);
            display: inline-block;
        }
        .avp-contact-line {
            margin-bottom: 4px;
        }
        .avp-contact-line:last-child {
            margin-bottom: 0;
        }
        .avp-admin-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.2;
        }
        .avp-badge-branch {
            background: #eef2f6;
            color: #1e3a5f;
            border: 1px solid #d0dbe5;
        }
        .avp-badge-source {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .avp-doctor-name {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #1d2327;
            font-size: 12.5px;
        }
        .avp-slot-date {
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #1d2327;
            font-size: 12.5px;
        }
        .avp-slot-time {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #50575e;
            font-size: 11.5px;
            margin-top: 3px;
        }
        .avp-topic-text {
            font-weight: 600;
            color: #2c3338;
            font-size: 12.5px;
        }
        .avp-notes-wrap, .avp-notes-full {
            font-size: 12px;
            line-height: 1.4;
            color: #3c434a;
            word-break: break-word;
        }
        .avp-toggle-notes {
            font-size: 11px;
            color: #2271b1 !important;
            text-decoration: underline !important;
            cursor: pointer;
            padding: 0;
            margin-left: 2px;
        }
        .avp-submitted-time {
            font-size: 12px;
            color: #50575e;
            line-height: 1.3;
        }
        .avp-empty {
            color: #a7aaad;
        }

        /* Status cell & interactive dropdown */
        .avp-status-cell {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .avp-ajax-status-select {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border-width: 1px;
            border-style: solid;
            transition: all 0.2s ease;
            outline: none;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .status-pending .avp-ajax-status-select {
            background-color: #fff8e1;
            border-color: #ffe082;
            color: #8d6e00;
        }
        .status-confirmed .avp-ajax-status-select {
            background-color: #e8f5e9;
            border-color: #a5d6a7;
            color: #2e7d32;
        }
        .status-cancelled .avp-ajax-status-select {
            background-color: #ffebee;
            border-color: #ef9a9a;
            color: #c62828;
        }
        .status-completed .avp-ajax-status-select {
            background-color: #e3f2fd;
            border-color: #90caf9;
            color: #1565c0;
        }
        .avp-status-feedback {
            font-size: 11px;
            font-weight: bold;
            display: none;
            white-space: nowrap;
        }
        .avp-status-feedback.saved {
            color: #2e7d32;
        }
        .avp-status-feedback.error {
            color: #c62828;
        }
        .avp-status-feedback.saving {
            color: #646970;
        }

        /* Table row hover and readability */
        .wp-list-table tbody tr:hover {
            background-color: #f6f7f7 !important;
        }
        .wp-list-table td {
            vertical-align: middle;
        }
    </style>
    <?php
});

// 6. Admin JS
add_action('admin_footer-edit.php', function () {
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->post_type, ['appointment_request', 'contact_inquiry'])) return;
    ?>
    <script>
    jQuery(function($) {
        // Move patient sub-info (Age / OP) under title
        $('#the-list tr').each(function() {
            var $tr = $(this);
            var $metaRaw = $tr.find('.avp-patient-meta-raw');
            if ($metaRaw.length) {
                var metaHtml = $metaRaw.html();
                var $titleStrong = $tr.find('.column-title strong');
                if ($titleStrong.length && !$tr.find('.avp-patient-sub').length) {
                    $titleStrong.after('<div class="avp-patient-sub">' + metaHtml + '</div>');
                }
            }
        });

        // Toggle full text for notes / message
        $(document).on('click', '.avp-toggle-notes', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var $wrap = $btn.closest('.avp-notes-wrap');
            if ($btn.text() === 'More') {
                $wrap.find('.avp-notes-short').hide();
                if (!$wrap.find('.avp-notes-expanded').length) {
                    $wrap.prepend('<span class="avp-notes-expanded" style="white-space:pre-wrap;">' + $('<div>').text($btn.data('full')).html() + '</span> ');
                } else {
                    $wrap.find('.avp-notes-expanded').show();
                }
                $btn.text('Less');
            } else {
                $wrap.find('.avp-notes-expanded').hide();
                $wrap.find('.avp-notes-short').show();
                $btn.text('More');
            }
        });

        // AJAX Status update
        $(document).on('change', '.avp-ajax-status-select', function() {
            var $sel = $(this);
            var postId = $sel.data('post-id');
            var nonce  = $sel.data('nonce');
            var status = $sel.val();
            var $cell  = $sel.closest('.avp-status-cell');
            var $feed  = $cell.find('.avp-status-feedback');

            $feed.removeClass('saved error').addClass('saving').text('Saving…').show();
            $sel.prop('disabled', true);

            $.post(ajaxurl, {
                action: 'avp_update_appointment_status',
                post_id: postId,
                status: status,
                nonce: nonce
            }, function(res) {
                $sel.prop('disabled', false);
                if (res.success) {
                    $cell.removeClass('status-pending status-confirmed status-cancelled status-completed')
                         .addClass('status-' + status);
                    $feed.removeClass('saving').addClass('saved').text('✓ Saved');
                    setTimeout(function() { $feed.fadeOut(300); }, 2000);
                } else {
                    $feed.removeClass('saving').addClass('error').text(res.data && res.data.message ? res.data.message : 'Failed');
                }
            }).fail(function() {
                $sel.prop('disabled', false);
                $feed.removeClass('saving').addClass('error').text('Error');
            });
        });
    });
    </script>
    <?php
});
// ── 4. LOG INQUIRY HELPER ─────────────────────────────────────
// Called from contact.php AND single-treatment.php after a
// successful mail send. $source tells us which page it came from.

if (!function_exists('avp_log_contact_inquiry')) :
function avp_log_contact_inquiry(
    string $first_name,
    string $last_name,
    string $email_addr,
    string $phone,
    string $topic,
    string $message,
    string $source = 'Contact Page',
    string $branch = ''                    // ← NEW
): void {
    $full_name = trim($first_name . ' ' . $last_name);

    wp_insert_post([
        'post_type'   => 'contact_inquiry',
        'post_title'  => $full_name . ' — ' . current_time('d M Y'),
        'post_status' => 'publish',
        'meta_input'  => [
            'ci_name'      => $full_name,
            'ci_email'     => $email_addr,
            'ci_phone'     => $phone,
            'ci_topic'     => $topic,
            'ci_branch'    => $branch,        // ← NEW
            'ci_message'   => $message,
            'ci_source'    => $source,
            'ci_submitted' => current_time('d M Y, h:i A'),
        ],
    ]);
}
endif;
// ── 5. DUAL EMAIL HELPER (Contact Page) ──────────────────────
// Used by contact.php

if (!function_exists('avp_send_contact_emails')) :
function avp_send_contact_emails(
    string $first_name,
    string $last_name,
    string $email_addr,
    string $phone,
    string $topic,
    string $message,
    string $source = 'Contact Page',
    string $branch = ''                       // ← NEW
): array {
    $site_name   = get_bloginfo('name');
    $admin_email = 'info@coimbatoreayurvediccentre.com';
    $full_name   = trim($first_name . ' ' . $last_name);

    // ── Admin notification ────────────────────────────────────
    $admin_subject = 'New Contact Enquiry' . ($topic ? ' — ' . $topic : '') . ' | ' . $site_name;
    $admin_body    = "New contact enquiry received via: {$source}\n\n";
    $admin_body   .= "────────────────────────────\n";
    $admin_body   .= "Name    : {$full_name}\n";
    $admin_body   .= "Email   : {$email_addr}\n";
    $admin_body   .= "Phone   : " . ($phone ?: 'Not provided') . "\n";
    if ($topic) {
    $admin_body .= "Topic   : {$topic}\n";
    }
    $admin_body   .= "Branch  : " . ($branch ?: 'Not selected') . "\n";   // ← NEW
    $admin_body   .= "Source  : {$source}\n";
    $admin_body   .= "────────────────────────────\n\n";
    $admin_body   .= "Message:\n{$message}\n\n";
    $admin_body   .= "View in WordPress admin:\n" . admin_url('edit.php?post_type=contact_inquiry') . "\n";

    $admin_headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $site_name . ' Website <' . $admin_email . '>',
        'Reply-To: ' . $full_name . ' <' . $email_addr . '>',
    ];
    $admin_sent = wp_mail($admin_email, $admin_subject, $admin_body, $admin_headers);

    // ── Sender confirmation ───────────────────────────────────
    $sender_subject = 'Thank you for contacting ' . $site_name;
    $sender_body    = "Dear {$first_name},\n\n";
    $sender_body   .= "Thank you for getting in touch with us. We have received your enquiry and our team will contact you at the earliest.\n\n";
    $sender_body   .= "Here is a summary of your submission:\n";
    $sender_body   .= "────────────────────────────\n";
    $sender_body   .= "Name    : {$full_name}\n";
    $sender_body   .= "Email   : {$email_addr}\n";
    $sender_body   .= "Phone   : " . ($phone ?: 'Not provided') . "\n";
    if ($topic) {
    $sender_body .= "Topic   : {$topic}\n";
    }
    $sender_body   .= "Branch  : " . ($branch ?: 'Not selected') . "\n";   // ← NEW
    $sender_body   .= "────────────────────────────\n\n";
    $sender_body   .= "Your Message:\n{$message}\n\n";
    $sender_body   .= "────────────────────────────\n";
    $sender_body   .= "Warm regards,\n" . $site_name . "\n";

    $sender_headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $site_name . ' <' . $admin_email . '>',
    ];
    $sender_sent = wp_mail($email_addr, $sender_subject, $sender_body, $sender_headers);

    return ['admin' => (bool) $admin_sent, 'sender' => (bool) $sender_sent];
}
endif;

// ── 6. DUAL EMAIL HELPER (Treatment Pages) ───────────────────
// Used by single-treatment.php — same logic, different function
// name so both can coexist without conflicts.

if (!function_exists('avp_send_treatment_contact_emails')) :
function avp_send_treatment_contact_emails(
    string $first_name,
    string $last_name,
    string $email_addr,
    string $phone,
    string $topic,
    string $message,
    string $source = ''   // e.g. "Abhyangam", "Shirodhara"
): array {
    // Reuse the same mailer — just passes source through
    return avp_send_contact_emails(
        $first_name, $last_name, $email_addr, $phone, $topic, $message, $source
    );
}
endif;
add_action('wp_ajax_avp_treatment_contact',        'avp_handle_treatment_contact');
add_action('wp_ajax_nopriv_avp_treatment_contact', 'avp_handle_treatment_contact');

function avp_handle_treatment_contact() {
    if (!isset($_POST['avp_contact_nonce']) ||
        !wp_verify_nonce($_POST['avp_contact_nonce'], 'avp_contact_submit')) {
        wp_send_json_error(['message' => 'Security check failed.']);
    }

    // Turnstile CAPTCHA check
    $turnstile_response = isset($_POST['cf-turnstile-response']) ? sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'])) : '';
    if (!avp_verify_turnstile($turnstile_response)) {
        wp_send_json_error(['message' => 'Security verification failed. Please try again.']);
    }

    $first_name = sanitize_text_field($_POST['first_name']  ?? '');
    $last_name  = sanitize_text_field($_POST['last_name']   ?? '');
    $email_addr = sanitize_email($_POST['email_address']    ?? '');
    $phone      = sanitize_text_field($_POST['phone']       ?? '');
    $topic      = sanitize_text_field($_POST['topic']       ?? '');
    $message    = sanitize_textarea_field($_POST['message'] ?? '');
    $source     = sanitize_text_field($_POST['source']      ?? 'Treatment Page');
    $branch     = sanitize_text_field($_POST['branch']      ?? '');   // ← branch, no more prepending

    if (empty($first_name) || empty($email_addr) || empty($message)) {
        wp_send_json_error(['message' => 'Please fill in all required fields.']);
    }
    if (!is_email($email_addr)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.']);
    }
    if (empty($branch)) {                                              // ← NEW server-side check
        wp_send_json_error(['message' => 'Please select a branch.']);
    }

    $result = avp_send_contact_emails(
        $first_name, $last_name, $email_addr, $phone, $topic, $message, $source, $branch
    );

    if ($result['admin']) {
        avp_log_contact_inquiry(
            $first_name, $last_name, $email_addr, $phone, $topic, $message, $source, $branch
        );
        wp_send_json_success([
            'message' => 'Thank you, <strong>' . esc_html($first_name) . '</strong>! We\'ll be in touch shortly.'
        ]);
    }

    wp_send_json_error(['message' => 'Something went wrong. Please try again.']);
}
add_action('wp_ajax_avp_contact_ajax',        'avp_handle_contact_ajax');
add_action('wp_ajax_nopriv_avp_contact_ajax', 'avp_handle_contact_ajax');

function avp_handle_contact_ajax() {
    if (!isset($_POST['avp_contact_nonce']) ||
        !wp_verify_nonce($_POST['avp_contact_nonce'], 'avp_contact_submit')) {
        wp_send_json_error(['message' => 'Security check failed.']);
    }

    // Turnstile CAPTCHA check
    $turnstile_response = isset($_POST['cf-turnstile-response']) ? sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'])) : '';
    if (!avp_verify_turnstile($turnstile_response)) {
        wp_send_json_error(['message' => 'Security verification failed. Please try again.']);
    }

    $first_name = sanitize_text_field($_POST['first_name']  ?? '');
    $last_name  = sanitize_text_field($_POST['last_name']   ?? '');
    $email_addr = sanitize_email($_POST['email_address']    ?? '');
    $phone      = sanitize_text_field($_POST['phone']       ?? '');
    $topic      = sanitize_text_field($_POST['topic']       ?? '');
    $message    = sanitize_textarea_field($_POST['message'] ?? '');
    $source     = 'Contact Page';

     // ── ADD THESE TWO LINES HERE ──
    $branch  = sanitize_text_field($_POST['branch'] ?? '');
   
    // ───────────────────────────────

    if (empty($first_name) || empty($email_addr) || empty($message)) {
        wp_send_json_error(['message' => 'Please fill in all required fields.']);
    }
    if (!is_email($email_addr)) {
        wp_send_json_error(['message' => 'Please enter a valid email address.']);
    }

    $result = avp_send_contact_emails(
    $first_name, $last_name, $email_addr, $phone, $topic, $message, $source, $branch
);

    if ($result['admin']) {
        avp_log_contact_inquiry(
            $first_name, $last_name, $email_addr, $phone, $topic, $message, $source, $branch
        );
        wp_send_json_success([
            'message' => 'Thank you, <strong>' . esc_html($first_name) . '</strong>! We\'ll be in touch shortly.'
        ]);
    } else {
        wp_send_json_error([
            'message' => 'Something went wrong. Please try again or call us directly.'
        ]);
    }
}
// ── CONTACT PAGE BANNER — META BOX ───────────────────────────
function avp_contact_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'contact-us') return;

    add_meta_box(
        'contact_banner_fields',
        'Contact Page Banner',
        'avp_contact_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_contact_banner_meta_box');

function avp_contact_banner_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'contact_banner_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';

    wp_nonce_field('avp_contact_banner_save', 'avp_contact_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="contact_banner_image" name="contact_banner_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-contact-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="contact_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-contact-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#contact_banner_image').val(attachment.id);
                $('#contact_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-contact-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_contact_banner_save_meta($post_id) {
    if (!isset($_POST['avp_contact_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_contact_banner_nonce'], 'avp_contact_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['contact_banner_image'])) {
        update_post_meta($post_id, 'contact_banner_image', absint($_POST['contact_banner_image']));
    }
}
add_action('save_post_page', 'avp_contact_banner_save_meta');

// ── TREATMENTS PAGE BANNER — META BOX ────────────────────────
function avp_treatments_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'treatments') return;

    add_meta_box(
        'treatments_banner_fields',
        'Treatments Page Banner',
        'avp_treatments_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_treatments_banner_meta_box');

function avp_treatments_banner_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'treatments_banner_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';

    wp_nonce_field('avp_treatments_banner_save', 'avp_treatments_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="treatments_banner_image" name="treatments_banner_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-treatments-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="treatments_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-treatments-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#treatments_banner_image').val(attachment.id);
                $('#treatments_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-treatments-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_treatments_banner_save_meta($post_id) {
    if (!isset($_POST['avp_treatments_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_treatments_banner_nonce'], 'avp_treatments_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['treatments_banner_image'])) {
        update_post_meta($post_id, 'treatments_banner_image', absint($_POST['treatments_banner_image']));
    }
}
add_action('save_post_page', 'avp_treatments_banner_save_meta');
// ── WELLNESS PROGRAMS PAGE BANNER — META BOX ─────────────────
function avp_wellness_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'wellness-programs') return;

    add_meta_box(
        'wellness_page_banner_fields',
        'Wellness Programs Page Banner',
        'avp_wellness_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_wellness_page_banner_meta_box');

function avp_wellness_page_banner_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'wellness_page_banner_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';

    wp_nonce_field('avp_wellness_page_banner_save', 'avp_wellness_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="wellness_page_banner_image" name="wellness_page_banner_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-wellness-page-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="wellness_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-wellness-page-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#wellness_page_banner_image').val(attachment.id);
                $('#wellness_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-wellness-page-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_wellness_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_wellness_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_wellness_page_banner_nonce'], 'avp_wellness_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['wellness_page_banner_image'])) {
        update_post_meta($post_id, 'wellness_page_banner_image', absint($_POST['wellness_page_banner_image']));
    }
}
add_action('save_post_page', 'avp_wellness_page_banner_save_meta');
// ── DOCTORS PAGE BANNER — META BOX ───────────────────────────
function avp_doctors_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'doctors') return;

    add_meta_box(
        'doctors_page_banner_fields',
        'Doctors Page Banner',
        'avp_doctors_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_doctors_page_banner_meta_box');

function avp_doctors_page_banner_meta_box_html($post) {
    $image_id  = get_post_meta($post->ID, 'doctors_page_banner_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'doctors_page_title', true);

    wp_nonce_field('avp_doctors_page_banner_save', 'avp_doctors_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title text shown over the banner. Leave blank to use "Doctors".</small></th>
            <td><input type="text" id="doctors_page_title" name="doctors_page_title" value="<?php echo esc_attr($page_title); ?>" placeholder="Doctors" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="doctors_page_banner_image" name="doctors_page_banner_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-doctors-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="doctors_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-doctors-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#doctors_page_banner_image').val(attachment.id);
                $('#doctors_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-doctors-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_doctors_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_doctors_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_doctors_page_banner_nonce'], 'avp_doctors_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['doctors_page_banner_image'])) {
        update_post_meta($post_id, 'doctors_page_banner_image', absint($_POST['doctors_page_banner_image']));
    }
    if (isset($_POST['doctors_page_title'])) {
        update_post_meta($post_id, 'doctors_page_title', sanitize_text_field($_POST['doctors_page_title']));
    }
}
add_action('save_post_page', 'avp_doctors_page_banner_save_meta');

// ── SPECIALITIES PAGE BANNER — META BOX ──────────────────────
function avp_specialities_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'specialities') return;

    add_meta_box(
        'specialities_page_banner_fields',
        'Specialities Page Banner',
        'avp_specialities_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_specialities_page_banner_meta_box');

function avp_specialities_page_banner_meta_box_html($post) {
    $image_id   = get_post_meta($post->ID, 'specialities_page_banner_image', true);
    $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'specialities_page_title', true);

    wp_nonce_field('avp_specialities_page_banner_save', 'avp_specialities_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title text shown over the banner. Leave blank to use "Specialities".</small></th>
            <td><input type="text" id="specialities_page_title" name="specialities_page_title" value="<?php echo esc_attr($page_title); ?>" placeholder="Specialities" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="specialities_page_banner_image" name="specialities_page_banner_image" value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-specialities-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="specialities_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-specialities-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#specialities_page_banner_image').val(attachment.id);
                $('#specialities_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-specialities-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_specialities_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_specialities_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_specialities_page_banner_nonce'], 'avp_specialities_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['specialities_page_banner_image'])) {
        update_post_meta($post_id, 'specialities_page_banner_image', absint($_POST['specialities_page_banner_image']));
    }
    if (isset($_POST['specialities_page_title'])) {
        update_post_meta($post_id, 'specialities_page_title', sanitize_text_field($_POST['specialities_page_title']));
    }
}
add_action('save_post_page', 'avp_specialities_page_banner_save_meta');

// ── FAQ PAGE BANNER — META BOX ────────────────────────────────
function avp_faq_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'faq') return;

    add_meta_box(
        'faq_page_banner_fields',
        'FAQ Page Banner',
        'avp_faq_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_faq_page_banner_meta_box');

function avp_faq_page_banner_meta_box_html($post) {
    $image_id   = get_post_meta($post->ID, 'faq_page_banner_image', true);
    $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'faq_page_title', true);

    wp_nonce_field('avp_faq_page_banner_save', 'avp_faq_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title shown over the banner. Leave blank to use default.</small></th>
            <td><input type="text" id="faq_page_title" name="faq_page_title"
                       value="<?php echo esc_attr($page_title); ?>"
                       placeholder="Frequently Asked Questions (FAQ)" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="faq_page_banner_image" name="faq_page_banner_image"
                       value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-faq-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="faq_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-faq-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#faq_page_banner_image').val(attachment.id);
                $('#faq_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-faq-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_faq_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_faq_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_faq_page_banner_nonce'], 'avp_faq_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['faq_page_banner_image'])) {
        update_post_meta($post_id, 'faq_page_banner_image', absint($_POST['faq_page_banner_image']));
    }
    if (isset($_POST['faq_page_title'])) {
        update_post_meta($post_id, 'faq_page_title', sanitize_text_field($_POST['faq_page_title']));
    }
}
add_action('save_post_page', 'avp_faq_page_banner_save_meta');
// ── BLOGS PAGE BANNER — META BOX ─────────────────────────────
function avp_blogs_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'blogs') return;

    add_meta_box(
        'blogs_page_banner_fields',
        'Blogs Page Banner',
        'avp_blogs_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_blogs_page_banner_meta_box');

function avp_blogs_page_banner_meta_box_html($post) {
    $image_id   = get_post_meta($post->ID, 'blogs_page_banner_image', true);
    $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'blogs_page_title', true);

    wp_nonce_field('avp_blogs_page_banner_save', 'avp_blogs_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title shown over the banner. Leave blank to use "Our Blogs".</small></th>
            <td><input type="text" id="blogs_page_title" name="blogs_page_title"
                       value="<?php echo esc_attr($page_title); ?>"
                       placeholder="Our Blogs" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="blogs_page_banner_image" name="blogs_page_banner_image"
                       value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-blogs-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="blogs_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-blogs-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#blogs_page_banner_image').val(attachment.id);
                $('#blogs_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-blogs-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_blogs_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_blogs_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_blogs_page_banner_nonce'], 'avp_blogs_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['blogs_page_banner_image'])) {
        update_post_meta($post_id, 'blogs_page_banner_image', absint($_POST['blogs_page_banner_image']));
    }
    if (isset($_POST['blogs_page_title'])) {
        update_post_meta($post_id, 'blogs_page_title', sanitize_text_field($_POST['blogs_page_title']));
    }
}
add_action('save_post_page', 'avp_blogs_page_banner_save_meta');
// ── GALLERY PAGE BANNER — META BOX ───────────────────────────
function avp_gallery_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'gallery') return;

    add_meta_box(
        'gallery_page_banner_fields',
        'Gallery Page Banner',
        'avp_gallery_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_gallery_page_banner_meta_box');

function avp_gallery_page_banner_meta_box_html($post) {
    $image_id   = get_post_meta($post->ID, 'gallery_page_banner_image', true);
    $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'gallery_page_title', true);

    wp_nonce_field('avp_gallery_page_banner_save', 'avp_gallery_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title shown over the banner. Leave blank to use "Gallery".</small></th>
            <td><input type="text" id="gallery_page_title" name="gallery_page_title"
                       value="<?php echo esc_attr($page_title); ?>"
                       placeholder="Gallery" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="gallery_page_banner_image" name="gallery_page_banner_image"
                       value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-gallery-page-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="gallery_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-gallery-page-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#gallery_page_banner_image').val(attachment.id);
                $('#gallery_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-gallery-page-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_gallery_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_gallery_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_gallery_page_banner_nonce'], 'avp_gallery_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['gallery_page_banner_image'])) {
        update_post_meta($post_id, 'gallery_page_banner_image', absint($_POST['gallery_page_banner_image']));
    }
    if (isset($_POST['gallery_page_title'])) {
        update_post_meta($post_id, 'gallery_page_title', sanitize_text_field($_POST['gallery_page_title']));
    }
}
add_action('save_post_page', 'avp_gallery_page_banner_save_meta');

// ── BRANCHES PAGE BANNER — META BOX ─────────────────────────
function avp_branches_page_banner_meta_box() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'page') return;

    global $post;
    if (!$post || $post->post_name !== 'branches') return;

    add_meta_box(
        'branches_page_banner_fields',
        'Branches Page Banner',
        'avp_branches_page_banner_meta_box_html',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'avp_branches_page_banner_meta_box');

function avp_branches_page_banner_meta_box_html($post) {
    $image_id   = get_post_meta($post->ID, 'branches_page_banner_image', true);
    $image_url  = $image_id ? wp_get_attachment_url($image_id) : '';
    $page_title = get_post_meta($post->ID, 'branches_page_title', true);

    wp_nonce_field('avp_branches_page_banner_save', 'avp_branches_page_banner_nonce');
    ?>
    <table class="form-table avp-meta-table">
        <tr>
            <th style="width:200px;"><label>Banner Title</label><br>
                <small>Title shown over the banner. Leave blank to use "Our Branches".</small></th>
            <td><input type="text" id="branches_page_title" name="branches_page_title"
                       value="<?php echo esc_attr($page_title); ?>"
                       placeholder="Our Branches" class="regular-text"></td>
        </tr>
        <tr>
            <th><label>Banner Background Image</label><br>
                <small>Shown in the page header. Falls back to the default theme image if left empty.</small></th>
            <td>
                <input type="hidden" id="branches_page_banner_image" name="branches_page_banner_image"
                       value="<?php echo esc_attr($image_id); ?>">
                <button type="button" class="button avp-branches-page-banner-upload-btn">
                    <?php echo $image_id ? 'Change Image' : 'Upload Image'; ?>
                </button>
                <br><img id="branches_page_banner_image_preview" src="<?php echo esc_url($image_url); ?>"
                         style="max-width:400px;margin-top:8px;display:<?php echo $image_url ? 'block' : 'none'; ?>;">
            </td>
        </tr>
    </table>
    <script>
    jQuery(document).ready(function($) {
        $('.avp-branches-page-banner-upload-btn').on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Select Banner Image', button: { text: 'Use This Image' }, multiple: false });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#branches_page_banner_image').val(attachment.id);
                $('#branches_page_banner_image_preview').attr('src', attachment.url).show();
                $('.avp-branches-page-banner-upload-btn').text('Change Image');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function avp_branches_page_banner_save_meta($post_id) {
    if (!isset($_POST['avp_branches_page_banner_nonce'])) return;
    if (!wp_verify_nonce($_POST['avp_branches_page_banner_nonce'], 'avp_branches_page_banner_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['branches_page_banner_image'])) {
        update_post_meta($post_id, 'branches_page_banner_image', absint($_POST['branches_page_banner_image']));
    }
    if (isset($_POST['branches_page_title'])) {
        update_post_meta($post_id, 'branches_page_title', sanitize_text_field($_POST['branches_page_title']));
    }
}
add_action('save_post_page', 'avp_branches_page_banner_save_meta');
/**
 * Helper: Extract YouTube Video ID from URL
 */
if (!function_exists('avp_get_youtube_id')) :
function avp_get_youtube_id($url) {
    if (empty($url)) return '';
    
    // Patterns for YouTube URLs
    $patterns = [
        '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
        '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
        '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/'
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
    }
    
    // If not matching pattern, but is 11 chars, treat as ID
    if (strlen($url) === 11) {
        return $url;
    }
    
    return '';
}
endif;

/**
 * Helper: Extract Video Provider (YouTube/Instagram) and ID from URL
 */
if (!function_exists('avp_get_video_provider_and_id')) :
function avp_get_video_provider_and_id($url) {
    if (empty($url)) return false;
    
    // Check YouTube first
    $youtube_id = avp_get_youtube_id($url);
    if (!empty($youtube_id)) {
        return [
            'provider' => 'youtube',
            'id'       => $youtube_id
        ];
    }
    
    // Check Instagram Reel or post URL
    if (preg_match('/instagram\.com\/(?:reel|p|tv)\/([a-zA-Z0-9_-]+)/i', $url, $matches)) {
        return [
            'provider' => 'instagram',
            'id'       => $matches[1]
        ];
    }
    
    return false;
}
endif;

/**
 * Clear homepage performance transients when relevant content is updated
 */
function avp_clear_homepage_transient_cache($post_id = null) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    delete_transient('avp_homepage_html_cache');
    delete_transient('avp_front_page_banner_query');
    delete_transient('avp_front_page_sections_query');
    delete_transient('avp_front_page_testimonials_query');
    delete_transient('avp_front_page_voices_query');
    delete_transient('avp_front_page_spec_terms');
    delete_transient('avp_front_page_branch_terms');
}
add_action('save_post_home_section', 'avp_clear_homepage_transient_cache');
add_action('save_post_banner', 'avp_clear_homepage_transient_cache');
add_action('save_post_testimonials', 'avp_clear_homepage_transient_cache');
add_action('save_post_video_testimonials', 'avp_clear_homepage_transient_cache');
add_action('save_post_header_section', 'avp_clear_homepage_transient_cache');
add_action('save_post_popup_banner', 'avp_clear_homepage_transient_cache');
add_action('edited_branch', 'avp_clear_homepage_transient_cache');
add_action('edited_speciality_category', 'avp_clear_homepage_transient_cache');

/**
 * Add Browser Cache-Control Headers for Front-End Requests
 */
add_action('send_headers', function() {
    if (!is_admin()) {
        header('Cache-Control: public, max-age=2592000');
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 2592000) . ' GMT');
    }
});

/**
 * ── POPUP BANNER CPT & BACKEND MANAGEMENT ────────────────────
 */
function avp_register_popup_cpt() {
    register_post_type('popup_banner', array(
        'labels' => array(
            'name'               => 'Popups',
            'singular_name'      => 'Popup Banner',
            'add_new'            => 'Add New Popup',
            'add_new_item'       => 'Add New Popup Banner',
            'edit_item'          => 'Edit Popup Banner',
            'new_item'           => 'New Popup Banner',
            'view_item'          => 'View Popup Banner',
            'search_items'       => 'Search Popups',
            'not_found'          => 'No popups found',
            'not_found_in_trash' => 'No popups found in Trash',
            'menu_name'          => 'Popups',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 21,
        'menu_icon'           => 'dashicons-megaphone',
        'supports'            => array('title', 'thumbnail'),
        'exclude_from_search' => true,
        'publicly_queryable'  => false,
    ));
}
add_action('init', 'avp_register_popup_cpt');

function avp_add_popup_meta_boxes() {
    add_meta_box('avp_popup_meta', 'Popup Options', 'avp_popup_meta_box_cb', 'popup_banner', 'normal', 'high');
}
add_action('add_meta_boxes', 'avp_add_popup_meta_boxes');

add_action('admin_enqueue_scripts', function($hook) {
    global $post_type;
    if ($post_type === 'popup_banner') {
        wp_enqueue_media();
    }
});

function avp_popup_meta_box_cb($post) {
    wp_nonce_field('avp_popup_save_meta', 'avp_popup_meta_nonce');
    $status    = get_post_meta($post->ID, '_popup_status', true) ?: 'active';
    $location  = get_post_meta($post->ID, '_popup_location', true) ?: 'frontpage';
    $frequency = get_post_meta($post->ID, '_popup_frequency', true) ?: 'session';
    $link      = get_post_meta($post->ID, '_popup_link', true) ?: '';

    $image_id = get_post_meta($post->ID, '_popup_image_id', true);
    if ($image_id === '' || $image_id === '0' || $image_id === 0) {
        $image_id = false;
    }
    if (!$image_id && has_post_thumbnail($post->ID)) {
        $image_id = get_post_thumbnail_id($post->ID);
    }
    $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
    ?>
    <table class="form-table">
        <tr>
            <th><label><strong>Popup Image</strong></label></th>
            <td>
                <div id="popup_image_preview_wrap" style="margin-bottom:10px;">
                    <img id="popup_image_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:320px; height:auto; display:<?php echo $image_url ? 'block' : 'none'; ?>; border:1px solid #ccd0d4; padding:5px; border-radius:8px; background:#fff; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                </div>
                <input type="hidden" name="popup_image_id" id="popup_image_id" value="<?php echo esc_attr($image_id ?: ''); ?>">
                <button type="button" class="button button-primary button-large" id="avp_upload_popup_img_btn">
                    <span class="dashicons dashicons-upload" style="margin-top:3px;"></span> Select / Upload Image
                </button>
                <button type="button" class="button button-secondary button-large" id="avp_remove_popup_img_btn" style="display:<?php echo $image_url ? 'inline-block' : 'none'; ?>; margin-left:6px; color:#a00;">
                    Remove Image
                </button>
            </td>
        </tr>
        <tr>
            <th><label for="popup_status">Status (Enable / Disable)</label></th>
            <td>
                <select name="popup_status" id="popup_status" class="widefat" style="max-width:400px;">
                    <option value="active" <?php selected($status, 'active'); ?>>Active (Show Popup)</option>
                    <option value="inactive" <?php selected($status, 'inactive'); ?>>Inactive (Turn Off / Hide Popup Completely)</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="popup_location">Display Location</label></th>
            <td>
                <select name="popup_location" id="popup_location" class="widefat" style="max-width:400px;">
                    <option value="frontpage" <?php selected($location, 'frontpage'); ?>>Front Page Only</option>
                    <option value="all" <?php selected($location, 'all'); ?>>All Pages (Site-wide)</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="popup_frequency">Display Frequency</label></th>
            <td>
                <select name="popup_frequency" id="popup_frequency" class="widefat" style="max-width:400px;">
                    <option value="session" <?php selected($frequency, 'session'); ?>>Once per user session (Default)</option>
                    <option value="always" <?php selected($frequency, 'always'); ?>>On every page load / refresh</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="popup_link">Target Link (Optional)</label></th>
            <td>
                <input type="url" name="popup_link" id="popup_link" value="<?php echo esc_attr($link); ?>" placeholder="https://..." class="widefat" style="max-width:400px;">
            </td>
        </tr>
    </table>

    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;
        $('#avp_upload_popup_img_btn').on('click', function(e) {
            e.preventDefault();
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            mediaUploader = wp.media({
                title: 'Select or Upload Popup Image',
                button: { text: 'Use this Image' },
                multiple: false
            });
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#popup_image_id').val(attachment.id);
                $('#popup_image_preview').attr('src', attachment.url).show();
                $('#avp_remove_popup_img_btn').show();
            });
            mediaUploader.open();
        });

        $('#avp_remove_popup_img_btn').on('click', function(e) {
            e.preventDefault();
            $('#popup_image_id').val('');
            $('#popup_image_preview').attr('src', '').hide();
            $(this).hide();
        });
    });
    </script>
    <?php
}

function avp_save_popup_meta($post_id) {
    if (!isset($_POST['avp_popup_meta_nonce']) || !wp_verify_nonce($_POST['avp_popup_meta_nonce'], 'avp_popup_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['popup_status']))    update_post_meta($post_id, '_popup_status', sanitize_text_field($_POST['popup_status']));
    if (isset($_POST['popup_location']))  update_post_meta($post_id, '_popup_location', sanitize_text_field($_POST['popup_location']));
    if (isset($_POST['popup_frequency'])) update_post_meta($post_id, '_popup_frequency', sanitize_text_field($_POST['popup_frequency']));
    if (isset($_POST['popup_link']))      update_post_meta($post_id, '_popup_link', esc_url_raw($_POST['popup_link']));

    if (isset($_POST['popup_image_id'])) {
        $img_id = intval($_POST['popup_image_id']);
        if ($img_id > 0) {
            update_post_meta($post_id, '_popup_image_id', $img_id);
            set_post_thumbnail($post_id, $img_id);
        } else {
            delete_post_meta($post_id, '_popup_image_id');
            delete_post_thumbnail($post_id);
        }
    }

    // Always update version timestamp so browser session cache resets when saved
    update_post_meta($post_id, '_popup_image_ver', time());

    delete_transient('avp_homepage_html_cache');
}
add_action('save_post_popup_banner', 'avp_save_popup_meta');

/**
 * Ensure initial Popup post exists with the uploaded Anniversary image
 */
function avp_ensure_initial_popup_post() {
    $existing = get_posts(array(
        'post_type'      => 'popup_banner',
        'posts_per_page' => 1,
        'post_status'    => 'any',
    ));
    if (!empty($existing)) return;

    $post_id = wp_insert_post(array(
        'post_title'  => '18 Years Anniversary Popup',
        'post_status' => 'publish',
        'post_type'   => 'popup_banner',
    ));

    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_popup_status', 'active');
        update_post_meta($post_id, '_popup_location', 'frontpage');

        $image_path = get_template_directory() . '/images/18-years-trust-healing-oman.jpg';
        if (file_exists($image_path)) {
            $upload_dir  = wp_upload_dir();
            $filename    = '18-years-trust-healing-oman.jpg';
            $target_file = $upload_dir['path'] . '/' . $filename;
            if (!file_exists($target_file)) {
                copy($image_path, $target_file);
            }
            $filetype   = wp_check_filetype($filename, null);
            $attachment = array(
                'post_mime_type' => $filetype['type'],
                'post_title'     => '18 Years Anniversary Popup Image',
                'post_content'   => '',
                'post_status'    => 'inherit'
            );
            $attach_id = wp_insert_attachment($attachment, $target_file, $post_id);
            if ($attach_id && !is_wp_error($attach_id)) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
                $attach_data = wp_generate_attachment_metadata($attach_id, $target_file);
                wp_update_attachment_metadata($attach_id, $attach_data);
                set_post_thumbnail($post_id, $attach_id);
                update_post_meta($post_id, '_popup_image_id', $attach_id);
            }
        }
    }
}
add_action('init', 'avp_ensure_initial_popup_post', 20);