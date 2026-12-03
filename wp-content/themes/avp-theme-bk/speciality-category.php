<?php

/**

 * Template: speciality-category.php

 * Level 2 — e.g. /specialities/musculoskeletal-diseases/

 */



// Get slug from URL — extract last segment to support nested URLs

$path      = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$path      = trim(str_ireplace('cacoman', '', $path), '/');

$segments  = explode('/', $path);

$page_slug = end($segments);



// Find matching term by slug

$term = get_term_by('slug', $page_slug, 'speciality_category');



if (!$term || is_wp_error($term)) {

    get_header();

    echo '<main><div class="container" style="padding:80px 0;text-align:center"><h2>Category not found.</h2></div></main>';

    get_footer();

    exit;

}



$term_id          = $term->term_id;

$term_name        = $term->name;

$term_slug        = $term->slug;

$banner_image     = get_field('sc_banner_image',     'speciality_category_' . $term_id);

$section_title = get_term_meta($term_id, 'sc_section_title', true);



$section_subtitle = get_field('sc_section_subtitle', 'speciality_category_' . $term_id);

$banner_src       = $banner_image ? esc_url($banner_image) : get_template_directory_uri() . '/images/about-page-title.jpg';



get_header();

?>



<!-- Main Content Start -->

<main>



    <!-- Page Header -->

    <section class="container-fluid page-header">

        <div class="bg-img"><img src="<?php echo $banner_src; ?>" alt="<?php echo esc_attr($term_name); ?>"></div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php echo esc_html($term_name); ?></h1>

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

                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($term_name); ?></li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Condition Cards -->

    <section class="container-fluid mainContent specialities-sub-categories-page-section">

        <div class="container custom-container">



            <?php if ($section_title || $section_subtitle) : ?>

            <div class="row">

                <div class="col-12">

                    <div class="specialities-title">

                        <?php if ($section_title || $section_subtitle) : ?>

<div class="row">

    <div class="col-12">

        <div class="specialities-title">

            <?php if ($section_title) : ?>

<h2 class="specialities-section-title" style="font-size:3.5rem; width:100%; max-width:100%; margin:0 auto; text-align:center; line-height:1.15; display:block; font-weight:900;">                <?php 

                $raw = get_term_meta($term_id, 'sc_section_title', true);

                $test = str_replace('<span>', '<span style="color:#0E6937;font-weight:900;">', $raw);

                echo wp_kses($test, ['span' => ['class' => [], 'style' => []], 'br' => []]);

                ?>

                </h2>

            <?php endif; ?>

            <?php if ($section_subtitle) : ?>

                <p><?php echo nl2br(esc_html($section_subtitle)); ?></p>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php endif; ?>

                    </div>

                </div>

            </div>

            <?php endif; ?>



            <div class="row g-4">

                <?php

                $query = new WP_Query([

                    'post_type'      => 'specialities',

                    'posts_per_page' => -1,

                    'orderby'        => 'menu_order',

                    'order'          => 'ASC',

                    'tax_query'      => [[

                        'taxonomy' => 'speciality_category',

                        'field'    => 'term_id',

                        'terms'    => $term_id,

                    ]],

                ]);



                if ($query->have_posts()) :

                    while ($query->have_posts()) : $query->the_post();

                        $description = get_post_meta(get_the_ID(), 'speciality_description', true);

                        $link_slug   = get_post_meta(get_the_ID(), 'speciality_link', true);

                        // Build nested URL: /specialities/category-slug/condition-slug/

                        $condition_slug = ltrim($link_slug, '/');

                        $link = $link_slug

                            ? home_url('/specialities/' . $term_slug . '/' . $condition_slug . '/')

                            : '#';

                        $btn_icon = get_template_directory_uri() . '/images/btn-icon.svg';

                ?>



                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-categories">

                    <div class="categories-card">

                        <div class="text-block">

                            <h4><?php the_title(); ?></h4>

                            <?php if ($description) : ?>

                                <p><?php echo esc_html($description); ?></p>

                            <?php endif; ?>

                        </div>

                        <span class="link">

                            <span class="text">Learn More</span>

                            <span class="link-icon">

                                <img src="<?php echo esc_url($btn_icon); ?>" class="svg" alt="Learn More">

                            </span>

                        </span>

                        <a href="<?php echo esc_url($link); ?>" class="specialities-link"></a>

                    </div>

                </div>



                <?php

                    endwhile;

                    wp_reset_postdata();

                else :

                    echo '<p>No conditions found in this category.</p>';

                endif;

                ?>

            </div>



        </div>

    </section>



</main>

<!-- Main Content End -->

<?php get_footer(); ?>