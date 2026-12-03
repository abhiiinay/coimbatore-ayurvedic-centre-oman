

<?php get_header(); ?>

    

<!-- Main Content Start -->

<main>



    <?php
    $spec_page_id = avp_page_id('specialities');
    $spec_banner_image = $spec_page_id ? get_post_meta($spec_page_id, 'specialities_page_banner_image', true) : '';
    $spec_banner_image = $spec_banner_image ? wp_get_attachment_url($spec_banner_image) : get_template_directory_uri() . '/images/about-page-title.jpg';
    $spec_page_title = ($spec_page_id ? get_post_meta($spec_page_id, 'specialities_page_title', true) : '') ?: 'Specialities';
    ?>

    <!-- Page Header -->
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo esc_url($spec_banner_image); ?>" alt="page title"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title page-title-styled">
                        <h1 class="title"><?php echo esc_html($spec_page_title); ?></h1>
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

                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($spec_page_title); ?></li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Specialities Cards -->

    <section class="container-fluid mainContent specialities-page-section">

        <div class="container custom-container">

            <div class="row g-4">



                <?php

                $categories = get_terms([

                    'taxonomy'   => 'speciality_category',

                    'hide_empty' => false,

                    'orderby'    => 'term_order',

                    'order'      => 'ASC',

                ]);



                if (!empty($categories) && !is_wp_error($categories)) :

                    foreach ($categories as $cat) :

                        $card_image = get_field('sc_card_image', 'speciality_category_' . $cat->term_id);

                        // Points to the WP Page with matching slug e.g. /musculoskeletal-diseases/

                        $page_link = home_url('/specialities/' . $cat->slug . '/');

                ?>



                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-specialities-card">

                        <div class="specialities-card">

                            <?php if ($card_image) : ?>

                                <div class="bg-img">

                                    <img src="<?php echo esc_url($card_image); ?>" alt="<?php echo esc_attr($cat->name); ?>">

                                </div>

                            <?php endif; ?>

                                <h4><?php 

                                    $name = esc_html($cat->name);

                                    $words = explode(' ', $name);

                                    if (count($words) >= 2) {

                                        $mid = ceil(count($words) / 2);

                                        echo implode(' ', array_slice($words, 0, $mid)) . '<br>' . implode(' ', array_slice($words, $mid));

                                    } else {

                                        echo $name;

                                    }

                                ?></h4>

                            <a href="<?php echo esc_url($page_link); ?>" class="specialities-link"></a>

                        </div>

                    </div>



                <?php

                    endforeach;

                else :

                    echo '<p>No specialities found.</p>';

                endif;

                ?>



            </div>

        </div>

    </section>



</main>

<!-- Main Content End -->

<?php get_footer(); ?>