<?php

/**

 * Template: treatments.php

 * Level 1 — /treatments/

 * Lists all treatments as therapies-style cards (image + subtitle + buttons)

 */



get_header();

?>



<main>



<?php

$treatments_page = get_page_by_path('treatments');
$banner_id  = $treatments_page ? get_post_meta($treatments_page->ID, 'treatments_banner_image', true) : '';
$banner_url = $banner_id ? wp_get_attachment_url($banner_id) : get_template_directory_uri() . '/images/about-page-title.jpg';
?>

    <section class="container-fluid page-header">

        <div class="bg-img"><img src="<?php echo esc_url($banner_url); ?>" alt="Treatments"></div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title">

                        <h1 class="title">Our Ayurvedic Treatments</h1>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <section class="container-fluid page-navigation">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb">

                            <li class="breadcrumb-item"><a href="<?php echo home_url('/'); ?>"><i class="fa-solid fa-house"></i></a></li>

                            <li class="breadcrumb-item active" aria-current="page">Treatments</li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <section class="container-fluid mainContent treatment-page-section">

        <div class="container custom-container">

            <div class="row g-4">

                <?php

                $query = new WP_Query([

                    'post_type'      => 'treatments',

                    'posts_per_page' => -1,

                    'orderby'        => 'menu_order',

                    'order'          => 'ASC',

                    'post_status'    => 'publish',

                ]);



                if ($query->have_posts()) :

                    while ($query->have_posts()) : $query->the_post();

                        $post_id       = get_the_ID();

                        $title         = get_the_title();

                        $description   = get_post_meta($post_id, 'treatment_description', true);

                        $subtitle      = get_post_meta($post_id, 'treatment_subtitle', true);

                        

                        // CHANGED HERE: Use native WordPress permalinks dynamically

                        $link          = get_permalink($post_id);

                        

                        $card_image_id = get_post_meta($post_id, 'treatment_card_image', true);

                        $img_src       = $card_image_id ? wp_get_attachment_url($card_image_id) : '';



                        if (!$img_src) {

                            $img_src = get_field('treatment_main_image', $post_id);

                        }

                       $img_src = $img_src ? esc_url($img_src) : '';

                        $contact_link = home_url('/contact/');

                ?>



                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-therapies-card">

                    <div class="therapies-card">

    <?php if ($img_src) : ?>

    <div class="image-block">

        <img src="<?php echo $img_src; ?>" alt="<?php echo esc_attr($title); ?>">

    </div>

    <?php endif; ?>

                        <div class="content-block" data-bg-color="#f9f9f9">

                            <h4><?php echo esc_html($title); ?></h4>

                            <?php if ($subtitle) : ?>

                                <span><?php echo esc_html($subtitle); ?></span>

                            <?php endif; ?>

                            <?php if ($description) : ?>

                                <p><?php echo esc_html($description); ?></p>

                            <?php endif; ?>

                            <div class="button-group">

                                <a class="inquire-btn" href="<?php echo esc_url($contact_link); ?>">Quick Enquiry</a>

                                <a class="details-btn" href="<?php echo esc_url($link); ?>">Details View</a>

                            </div>

                        </div>

                    </div>

                </div>



                <?php

                    endwhile;

                    wp_reset_postdata();

                else :

                    echo '<p>No treatments found.</p>';

                endif;

                ?>

            </div>

        </div>

    </section>



</main>

<?php get_footer(); ?>