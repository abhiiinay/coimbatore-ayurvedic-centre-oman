<?php get_header(); ?>

<!-- Main Content Start -->

<main>



    <?php

    // Get current taxonomy term

    $term        = get_queried_object();

    $term_id     = $term->term_id;

    $term_name   = $term->name;



    // ACF fields on the term

    $banner_image    = get_field('sc_banner_image',    'speciality_category_' . $term_id);

    $section_title   = get_field('sc_section_title',   'speciality_category_' . $term_id);

    $section_subtitle = get_field('sc_section_subtitle', 'speciality_category_' . $term_id);



    // Fallback banner image

    $banner_src = $banner_image

        ? esc_url($banner_image)

        : get_template_directory_uri() . '/images/about-page-title.jpg';

    ?>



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

                            <li class="breadcrumb-item"><a href="<?php echo home_url('/specialities'); ?>">Specialities</a></li>

                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($term_name); ?></li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Category Cards -->

    <section class="container-fluid mainContent specialities-sub-categories-page-section">

        <div class="container custom-container">



            <!-- Section Heading (ACF controlled) -->

            <?php if ($section_title || $section_subtitle) : ?>

            <div class="row">

                <div class="col-12">

                    <div class="specialities-title">

                        <?php if ($section_title) : ?>

                            <h2 class="title"><?php echo wp_kses_post($section_title); ?></h2>

                        <?php endif; ?>

                        <?php if ($section_subtitle) : ?>

                            <p><?php echo nl2br(esc_html($section_subtitle)); ?></p>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <?php endif; ?>



            <!-- Speciality Posts (cards) -->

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

                        $link        = get_post_meta(get_the_ID(), 'speciality_link', true);

                        $link        = $link ? home_url($link) : '#';

                        $btn_icon    = get_template_directory_uri() . '/images/btn-icon.svg';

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

                            <span class="link-icon"><img src="<?php echo esc_url($btn_icon); ?>" class="svg" alt="Learn More"></span>

                        </span>

                        <a href="<?php echo esc_url($link); ?>" class="specialities-link"></a>

                    </div>

                </div>



                <?php

                    endwhile;

                    wp_reset_postdata();

                else :

                    echo '<p>No items found in this category.</p>';

                endif;

                ?>

            </div>



        </div>

    </section>



</main>

<!-- Main Content End -->

<?php get_footer(); ?>