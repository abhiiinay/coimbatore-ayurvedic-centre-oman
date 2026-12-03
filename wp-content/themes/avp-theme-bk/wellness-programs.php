<?php include 'header.php'; ?>

<!-- Main Content Start -->

<main>



    <!-- Page Header -->

    <section class="container-fluid page-header">

        <?php

        $wellness_page = get_page_by_path('wellness-programs');
        $banner_image_id = $wellness_page ? get_post_meta($wellness_page->ID, 'wellness_page_banner_image', true) : '';
        $banner_image  = $banner_image_id ? wp_get_attachment_url($banner_image_id) : '';
        $banner_image  = $banner_image ?: get_template_directory_uri() . '/images/about-page-title.jpg';

        ?>

        <div class="bg-img"><img src="<?php echo esc_url($banner_image); ?>" alt="Wellness Programs"></div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title">Wellness Programs</h1>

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

                            <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house"></i></a></li>

                            <li class="breadcrumb-item active" aria-current="page">Wellness Programs</li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Programs Grid -->

    <section class="container-fluid mainContent wellness-page-section">

        <div class="container custom-container">

            <?php

            // Optional section intro from ACF Options or a page

            $section_title    = get_field('wellness_section_title', 'option');

            $section_subtitle = get_field('wellness_section_subtitle', 'option');

            if ($section_title || $section_subtitle) :

            ?>

            <div class="row mb-4">

                <div class="col-12">

                    <div class="section-title">

                        <div class="left-block">

                            <h2 class="title"><?php echo wp_kses_post($section_title); ?></h2>

                        </div>

                        <?php if ($section_subtitle) : ?>

                        <div class="right-block">

                            <p><?php echo esc_html($section_subtitle); ?></p>

                        </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <?php endif; ?>



            <div class="row g-4">

                <?php

                $wellness_query = new WP_Query([

                    'post_type'      => 'wellness_programs',

                    'posts_per_page' => -1,

                    'orderby'        => 'menu_order',

                    'order'          => 'ASC',

                    'post_status'    => 'publish',

                ]);



                if ($wellness_query->have_posts()) :

                    while ($wellness_query->have_posts()) :

                        $wellness_query->the_post();



                        $card_image_id  = get_post_meta(get_the_ID(), 'wellness_card_image', true);

                        $card_image_url = $card_image_id ? wp_get_attachment_url($card_image_id) : get_template_directory_uri();

                        $slug           = get_post_field('post_name', get_the_ID());

                        $program_url    = home_url('/wellness-programs/' . $slug . '/');

                ?>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-specialities-card">

                    <div class="specialities-card">

                        <div class="bg-img">

                            <img src="<?php echo esc_url($card_image_url); ?>" alt="<?php the_title_attribute(); ?>">

                        </div>

                        <h4><?php the_title(); ?></h4>

                        <a href="<?php echo esc_url($program_url); ?>" class="specialities-link"></a>

                    </div>

                </div>

                <?php

                    endwhile;

                    wp_reset_postdata();

                else :

                ?>

                <div class="col-12">

                    <p>No wellness programs found.</p>

                </div>

                <?php endif; ?>

            </div>

        </div>

    </section>



</main>

<!-- Main Content End -->

<?php include 'footer.php'; ?>