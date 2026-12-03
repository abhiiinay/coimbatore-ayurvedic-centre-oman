<?php

include 'header.php';

$theme_uri = get_template_directory_uri();

?>

<!-- Main Content Start  -->

<main>

    <?php
        $blogs_page_id    = avp_page_id('blogs');
        $blogs_banner_id  = $blogs_page_id ? get_post_meta($blogs_page_id, 'blogs_page_banner_image', true) : '';
        $blogs_banner_img = $blogs_banner_id ? wp_get_attachment_url($blogs_banner_id) : $theme_uri . '/images/about-page-title.jpg';
        $blogs_page_title = ($blogs_page_id ? get_post_meta($blogs_page_id, 'blogs_page_title', true) : '') ?: 'Our Blogs';
        ?>
        <section class="container-fluid page-header">
            <div class="bg-img"><img src="<?php echo esc_url($blogs_banner_img); ?>" alt="page title"></div>
            <div class="custom-container">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title">
                            <h1 class="title"><?php echo esc_html($blogs_page_title); ?></h1>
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

                            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i></a></li>

                            <li class="breadcrumb-item active" aria-current="page">Our Blogs</li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>

    <section class="container-fluid mainContent blogs-page-section">

        <div class="container custom-container">

            <div class="row g-4">

                <?php

                $blogs_query = new WP_Query([

                    'post_type'      => 'blogs',

                    'posts_per_page' => -1,

                    'orderby'        => 'date',

                    'order'          => 'DESC',

                    'post_status'    => 'publish',

                ]);



                if ($blogs_query->have_posts()) :

                    while ($blogs_query->have_posts()) : $blogs_query->the_post();

                        $card_image_id = get_post_meta(get_the_ID(), 'blog_card_image', true);

                        $card_image    = $card_image_id ? wp_get_attachment_url($card_image_id) : ($theme_uri . '/images/abhyanga.jpg');

                        $card_excerpt  = get_post_meta(get_the_ID(), 'blog_card_excerpt', true);

                        $permalink     = get_permalink();

                ?>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-blogs-card">

                    <div class="blogs-card" data-bg-color="#f9f9f9">

                        <div class="image-block">

                            <a href="<?php echo esc_url($permalink); ?>"><img src="<?php echo esc_url($card_image); ?>" alt="<?php the_title_attribute(); ?>"></a>

                        </div>

                        <div class="content-block">

                            <span class="date"><?php echo esc_html(get_the_date('d F Y')); ?></span>

                            <h2><a href="<?php echo esc_url($permalink); ?>"><?php the_title(); ?></a></h2>

                            <p><?php echo esc_html($card_excerpt); ?></p>

                            <a href="<?php echo esc_url($permalink); ?>" class="link">

                                <span class="text">Read More</span>

                                <span class="link-icon"><img src="<?php echo esc_url($theme_uri . '/images/btn-icon.svg'); ?>" class="svg" alt="Learn More"></span>

                            </a>

                        </div>

                    </div>

                </div>

                <?php

                    endwhile;

                    wp_reset_postdata();

                else:

                ?>

                <div class="col-12">

                    <p>No blog posts published yet.</p>

                </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>

<!-- Main Content End  -->

<?php include 'footer.php'; ?>