<?php
/**
 * Template: condition.php
 * Level 3 — e.g. /specialities/musculoskeletal-diseases/osteoarthritis/
 */

$path      = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path      = trim(str_ireplace('cacoman', '', $path), '/');
$segments  = explode('/', $path);
$page_slug = end($segments); // always use last segment

// Find matching specialities CPT post by slug
$posts = get_posts([
    'post_type'   => 'specialities',
    'name'        => $page_slug,
    'numberposts' => 1,
]);

if (empty($posts)) {
    get_header();
    echo '<main><div class="container" style="padding:80px 0;text-align:center"><h2>Condition not found.</h2></div></main>';
    get_footer();
    exit;
}

$condition    = $posts[0];
$condition_id = $condition->ID;

// Get the parent category (first assigned term)
$terms = wp_get_post_terms($condition_id, 'speciality_category');
$parent_term = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;

// ACF fields on the condition post
$banner_image     = get_field('condition_banner_image',   $condition_id);
$highlight        = get_field('condition_highlight',      $condition_id);
$main_content     = get_field('condition_main_content',   $condition_id);
$content_image    = get_field('condition_content_image',  $condition_id);
$symptoms_title   = get_field('condition_symptoms_title', $condition_id);
$symptoms_list    = get_field('condition_symptoms_list',  $condition_id);
$section2_title   = get_field('condition_section2_title', $condition_id);
$section2_content = get_field('condition_section2_content', $condition_id);
$management_title = get_field('condition_management_title', $condition_id);
$management_list  = get_field('condition_management_list',  $condition_id);
$faq_raw          = get_post_meta($condition_id, 'condition_faq_items', true);
$faq_items        = $faq_raw ? json_decode($faq_raw, true) : [];
$cta_link         = get_field('condition_cta_link', $condition_id);

$banner_src = $banner_image ? esc_url($banner_image) : get_template_directory_uri() . '/images/about-page-title.jpg';
$btn_icon   = get_template_directory_uri() . '/images/btn-icon.svg';

// Sidebar: all sibling posts in same category
$sidebar_posts = [];
if ($parent_term) {
    $sidebar_posts = get_posts([
        'post_type'      => 'specialities',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'tax_query'      => [[
            'taxonomy' => 'speciality_category',
            'field'    => 'term_id',
            'terms'    => $parent_term->term_id,
        ]],
    ]);
}

get_header();
?>
<!-- Main Content Start -->
<main>

    <!-- Page Header -->
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo $banner_src; ?>" alt="<?php echo esc_attr($condition->post_title); ?>"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title">
                        <h1 class="title"><?php echo esc_html($condition->post_title); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Breadcrumb -->
    <section class="container-fluid page-navigation">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo home_url('/'); ?>"><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="<?php echo home_url('/specialities/'); ?>">Specialities</a></li>
                            <?php if ($parent_term) : ?>
                                <li class="breadcrumb-item">
                                    <a href="<?php echo home_url('/specialities/' . $parent_term->slug . '/'); ?>">
                                        <?php echo esc_html($parent_term->name); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($condition->post_title); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="container-fluid mainContent specialities-details-page-section">
        <div class="container custom-container">
            <div class="row g-4">

                <!-- Content Column -->
                <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-content">
                    <div class="content-block">

                        <h2 class="title"><?php echo esc_html($condition->post_title); ?></h2>

                        <?php if ($highlight) : ?>
                            <p class="highlights"><?php echo esc_html($highlight); ?></p>
                        <?php endif; ?>

                        <?php if ($main_content) : ?>
                            <?php echo wp_kses_post($main_content); ?>
                        <?php endif; ?>

                        <?php if ($content_image) : ?>
                            <figure>
                                <img src="<?php echo esc_url($content_image); ?>" alt="<?php echo esc_attr($condition->post_title); ?>">
                            </figure>
                        <?php endif; ?>

                        <?php if ($symptoms_title || $symptoms_list) : ?>
                            <?php if ($symptoms_title) : ?>
                                <h3><?php echo esc_html($symptoms_title); ?></h3>
                            <?php endif; ?>
                            <?php if ($symptoms_list) : ?>
                                <?php echo wp_kses_post($symptoms_list); ?>
                            <?php endif; ?>
                            <div class="line"></div>
                        <?php endif; ?>

                        <?php if ($section2_title || $section2_content) : ?>
                            <?php if ($section2_title) : ?>
                                <h3><?php echo esc_html($section2_title); ?></h3>
                            <?php endif; ?>
                            <?php if ($section2_content) : ?>
                                <?php echo wp_kses_post($section2_content); ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($management_title || $management_list) : ?>
                            <?php if ($management_title) : ?>
                                <p><b><?php echo esc_html($management_title); ?></b></p>
                            <?php endif; ?>
                            <?php if ($management_list) : ?>
                                <?php echo wp_kses_post($management_list); ?>
                            <?php endif; ?>
                            <div class="line"></div>
                        <?php endif; ?>

                        <?php if ($faq_items) : ?>
                            <h3>Frequently Asked Questions</h3>
                            <div class="accordion" id="faq">
                                <?php foreach ($faq_items as $index => $faq) :
                                    $collapse_id = 'collapse-' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                    $is_first    = ($index === 0);
                                ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#<?php echo $collapse_id; ?>"
                                                aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                                aria-controls="<?php echo $collapse_id; ?>">
                                            <?php echo esc_html($faq['question']); ?>
                                        </button>
                                    </h2>
                                    <div id="<?php echo $collapse_id; ?>"
                                        class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                                        data-bs-parent="#faq">
                                        <div class="accordion-body">
                                            <p><?php echo esc_html($faq['answer']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-sidebar">
                    <div class="sidebar">
                        <?php if (!empty($sidebar_posts)) : ?>
                            <ul>
                                <?php foreach ($sidebar_posts as $sibling) :
                                    $sibling_link = get_post_meta($sibling->ID, 'speciality_link', true);
                                    // Build nested URL: /specialities/category-slug/condition-slug/
                                    $sibling_url  = $sibling_link && $parent_term
                                        ? home_url('/specialities/' . $parent_term->slug . '/' . ltrim($sibling_link, '/') . '/')
                                        : '#';
                                    $is_active = ($sibling->ID === $condition_id);
                                ?>
                                    <li>
                                        <a href="<?php echo esc_url($sibling_url); ?>"
                                           <?php echo $is_active ? 'class="active"' : ''; ?>>
                                            <?php echo esc_html($sibling->post_title); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- CTA Block -->
                <div class="col-12 col-cta">
                    <div class="cta-block">
                        <h4>Personalized Treatment Note</h4>
                        <p>All treatments and internal medicines are prescribed only after a detailed consultation with our Ayurvedic medical experts. Therapies and medications are customized according to the patient's disease condition, body constitution, and clinical evaluation by the consulting physician.</p>
                        <a href="<?php echo $cta_link ? esc_url($cta_link) : '#'; ?>" class="site-btn btn-stroke">
                            <span class="text">Find a Branch Near You</span>
                            <span class="icon"><img src="<?php echo esc_url($btn_icon); ?>" class="svg" alt="cta"></span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
<!-- Main Content End -->
<?php get_footer(); ?>