<?php

/* Template Name: Doctors */

get_header();



$page_id = avp_page_id('doctors');



$banner_image = $page_id ? get_post_meta($page_id, 'doctors_page_banner_image', true) : '';
$banner_image = $banner_image ? wp_get_attachment_url($banner_image) : get_template_directory_uri() . '/images/about-page-title.jpg';
$page_title   = ($page_id ? get_post_meta($page_id, 'doctors_page_title', true) : '') ?: 'Doctors';

?>



<main>



    <!-- Banner -->

    <section class="container-fluid page-header">

        <div class="bg-img">

            <img src="<?php echo esc_url($banner_image); ?>" alt="page title">

        </div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php echo esc_html($page_title); ?></h1>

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

                            <li class="breadcrumb-item">

                                <a href="<?php echo home_url(); ?>">

                                    <i class="fa-solid fa-house"></i>

                                </a>

                            </li>

                            <li class="breadcrumb-item active" aria-current="page">

                                <?php echo esc_html($page_title); ?>

                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Doctors Grid -->

    <section class="container-fluid mainContent doctors-page-section">

        <div class="container custom-container">

            <div class="row g-4">

                <?php

                $loop = new WP_Query([

                    'post_type'      => 'doctors',

                    'posts_per_page' => -1,

                    'order'          => 'ASC',

                    'orderby'        => 'menu_order',

                ]);



                if ($loop->have_posts()) :

                    while ($loop->have_posts()) : $loop->the_post();



                        $feat_image_url = has_post_thumbnail()

                            ? wp_get_attachment_url(get_post_thumbnail_id())

                            : get_template_directory_uri() . '/images/doctor-placeholder.jpg';



                        $role          = get_field('role');

                        $qualification = get_field('qualification');



                        $branch_terms = wp_get_post_terms(get_the_ID(), 'branch');

                        $branch_term  = (!empty($branch_terms) && !is_wp_error($branch_terms))

                            ? $branch_terms[0] : null;

                ?>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-doctors-card">

                    <div class="team-card" data-bg-color="#f9f9f9">

                        <div class="image-block">

                            <img src="<?php echo esc_url($feat_image_url); ?>"

                                 alt="<?php the_title(); ?>">

                        </div>

                        <div class="content-block">

                            <h4><?php the_title(); ?></h4>

                            <?php if ($role) : ?>

                                <span><?php echo esc_html($role); ?></span>

                            <?php endif; ?>

                            <?php if ($qualification) : ?>

                                <p class="doc-qualification"><?php echo esc_html($qualification); ?></p>

                            <?php endif; ?>

                            <?php if ($branch_term) : ?>

                                <span class="branch-tag"><?php echo esc_html($branch_term->name); ?></span>

                            <?php endif; ?>

                        </div>

                        <a href="<?php the_permalink(); ?>" class="dc-link"></a>

                    </div>

                </div>

                <?php

                    endwhile;

                    wp_reset_postdata();

                else :

                ?>

                    <div class="col-12">

                        <p>No doctors found.</p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>



</main>

<?php get_footer(); ?>