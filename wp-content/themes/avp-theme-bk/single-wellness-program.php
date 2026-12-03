<?php

/**

 * single-wellness-program.php

 * Loaded by the custom router in functions.php for /wellness-programs/{slug}/

 * $post is already set to the wellness_programs CPT post before this file is included.

 */



global $post;



// ── ACF / meta fields ──────────────────────────────────────

$banner_image    = get_field('wellness_banner_image', $post->ID);     // image url

$detail_image_id = get_post_meta($post->ID, 'wellness_detail_image', true);

$card_image_id_f = get_post_meta($post->ID, 'wellness_card_image', true);

// Use detail image if set, fall back to card image, then placeholder

$content_image   = $detail_image_id

    ? wp_get_attachment_url($detail_image_id)

    : ($card_image_id_f ? wp_get_attachment_url($card_image_id_f) : get_template_directory_uri() );



$subtitle        = get_post_meta($post->ID, 'wellness_subtitle', true);

$highlight       = get_post_meta($post->ID, 'wellness_highlight', true);

$treatments_list = get_post_meta($post->ID, 'wellness_treatments_list', true); // textarea, one per line

$duration        = get_post_meta($post->ID, 'wellness_duration', true);

$benefits_list   = get_post_meta($post->ID, 'wellness_benefits_list', true);   // textarea, one per line

$note            = get_post_meta($post->ID, 'wellness_note', true);



$parent_url      = home_url('/wellness-programs/');

$program_title   = get_the_title($post->ID);

$program_slug    = $post->post_name;



// Parse textarea line items into arrays

$treatments_arr  = $treatments_list ? array_filter(array_map('trim', explode("\n", $treatments_list))) : [];

$benefits_arr    = $benefits_list   ? array_filter(array_map('trim', explode("\n", $benefits_list)))   : [];



include 'header.php';

?>

<!-- Main Content Start -->

<main>



    <!-- Page Header -->

    <section class="container-fluid page-header">

        <div class="bg-img">

            <img src="<?php echo esc_url($banner_image ?: get_template_directory_uri() . '/images/about-page-title.jpg'); ?>" alt="<?php echo esc_attr($program_title); ?>">

        </div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php echo esc_html($program_title); ?></h1>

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

                            <li class="breadcrumb-item"><a href="<?php echo esc_url($parent_url); ?>">Wellness Programs</a></li>

                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($program_title); ?></li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Program Detail Content -->

    <section class="container-fluid mainContent wellness-details-page-section">

        <div class="container custom-container">

            <div class="row g-4">



                <!-- Image Column -->

                <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-image">

                    <div class="image-block">

                        <img src="<?php echo esc_url($content_image); ?>" alt="<?php echo esc_attr($program_title); ?>">

                    </div>

                </div>



                <!-- Content Column -->

                <div class="col-12 col-sm-12 col-md-12 col-lg-7 col-content">

                    <div class="content-block">



                        <!-- Title -->

                        <h2 class="title">

                            <?php if ($subtitle) : ?>

                                <span><?php echo esc_html($program_title); ?></span> – <?php echo wp_kses($subtitle, ['span' => ['class' => [], 'style' => []]]); ?>

                            <?php else : ?>

                                <?php echo esc_html($program_title); ?>

                            <?php endif; ?>

                        </h2>



                        <!-- Opening highlight / description -->

                        <?php if ($highlight) : ?>

                            <p><?php echo esc_html($highlight); ?></p>

                        <?php endif; ?>



                        <!-- Treatments Included -->

                        <?php if (!empty($treatments_arr)) : ?>

                            <p><b>Treatments included:</b></p>

                            <ul>

                                <?php foreach ($treatments_arr as $item) : ?>

                                    <li><?php echo esc_html($item); ?></li>

                                <?php endforeach; ?>

                            </ul>

                        <?php endif; ?>



                        <!-- Duration -->

                        <?php if ($duration) : ?>

                            <div class="Duration">Duration: <span><?php echo esc_html($duration); ?></span></div>

                        <?php endif; ?>



                        <!-- Divider only if both sections exist -->

                        <?php if (!empty($benefits_arr) && !empty($treatments_arr)) : ?>

                            <div class="line"></div>

                        <?php endif; ?>



                        <!-- Benefits -->

                        <?php if (!empty($benefits_arr)) : ?>

                            <p><b>Benefits:</b></p>

                            <ul>

                                <?php foreach ($benefits_arr as $benefit) : ?>

                                    <li><?php echo esc_html($benefit); ?></li>

                                <?php endforeach; ?>

                            </ul>

                        <?php endif; ?>



                        <!-- Note -->

                        <?php if ($note) : ?>

                            <div class="note"><b>Note:</b> <?php echo esc_html($note); ?></div>

                        <?php endif; ?>



                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Other Wellness Programs Slider -->

    <section class="container-fluid mainContent specialities-section" data-bg-color="#F4F7F4">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="section-title">

                        <div class="left-block">

                            <h2 class="title"><span>Wellness</span> <br>Programs</h2>

                        </div>

                        <div class="right-block">

                            <p>Our clinics provide authentic Kerala Ayurvedic therapies performed by trained therapists under medical supervision.</p>

                        </div>

                    </div>

                    <div class="slider-wrapper">

                        <div class="owl-carousel owl-theme specialities-slider">

                            <?php

                            $others_query = new WP_Query([

                                'post_type'      => 'wellness_programs',

                                'posts_per_page' => -1,

                                'orderby'        => 'menu_order',

                                'order'          => 'ASC',

                                'post_status'    => 'publish',

                            ]);

                            if ($others_query->have_posts()) :

                                while ($others_query->have_posts()) :

                                    $others_query->the_post();

                                    $other_card_id  = get_post_meta(get_the_ID(), 'wellness_card_image', true);

                                    $other_card_url = $other_card_id ? wp_get_attachment_url($other_card_id) : get_template_directory_uri() . '/images/mc.jpg';

                                    $other_url      = home_url('/wellness-programs/' . get_post_field('post_name', get_the_ID()) . '/');

                            ?>

                            <div class="slider-item">

                                <div class="specialities-card">

                                    <div class="bg-img">

                                        <img src="<?php echo esc_url($other_card_url); ?>" alt="<?php the_title_attribute(); ?>">

                                    </div>

                                    <h4><?php the_title(); ?></h4>

                                    <a href="<?php echo esc_url($other_url); ?>" class="specialities-link"></a>

                                </div>

                            </div>

                            <?php

                                endwhile;

                                wp_reset_postdata();

                            endif;

                            ?>

                        </div>

                        <div class="owl-control-block">

                            <div class="text-block">drag here</div>

                            <div class="nav-loader"></div>

                            <div class="owl-nav">

                                <button type="button" role="presentation" class="owl-prev">

                                    <span class="nav-btn prev"><img src="<?php echo get_template_directory_uri(); ?>/images/owl-nav-prev.svg" class="svg"></span>

                                </button>

                                <button type="button" role="presentation" class="owl-next">

                                    <span class="nav-btn next"><img src="<?php echo get_template_directory_uri(); ?>/images/owl-nav-next.svg" class="svg"></span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



</main>

<!-- Main Content End -->

<?php include 'footer.php'; ?>