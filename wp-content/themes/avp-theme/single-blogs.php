<?php

global $post;

$blog_id = $post->ID; 



include 'header.php';



// Restore our post after header

if ($blog_id) {

    $post = get_post($blog_id);

    setup_postdata($post);

}



$theme_uri = get_template_directory_uri();



 // Use $post->ID directly, not get_the_ID()



$banner_image_id  = get_post_meta($blog_id, 'blog_banner_image', true);

$banner_image_url = $banner_image_id ? wp_get_attachment_url($banner_image_id) : ($theme_uri . '/images/about-page-title.jpg');



$opening_para   = get_post_meta($blog_id, 'blog_opening_para', true);

$main_image_id  = get_post_meta($blog_id, 'blog_main_image', true);

$main_image_url = $main_image_id ? wp_get_attachment_url($main_image_id) : '';

$intro_content  = get_post_meta($blog_id, 'blog_intro_content', true);



$sections_raw = get_post_meta($blog_id, 'blog_sections', true);

$sections     = (!empty($sections_raw) && is_string($sections_raw)) ? json_decode($sections_raw, true) : [];

if (!is_array($sections)) $sections = [];

?>

<!-- Main Content Start  -->

<main>

    <section class="container-fluid page-header">

        <div class="bg-img"><img src="<?php echo esc_url($banner_image_url); ?>" alt="page title"></div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php the_title(); ?></h1>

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

                            <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/blogs')); ?>">Blogs</a></li>

                            <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>

    <section class="container-fluid mainContent blogs-details-page-section">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12 col-sm-12 col-md-12 col-lg-10 m-auto col-blogs-content">

                    <div class="blog-content">



                        <h2><?php the_title(); ?></h2>



                        <?php if ($opening_para): ?>

                            <p><?php echo nl2br(esc_html($opening_para)); ?></p>

                        <?php endif; ?>



                        <?php if ($main_image_url): ?>

                            <figure>

                                <img src="<?php echo esc_url($main_image_url); ?>" alt="<?php the_title_attribute(); ?>">

                            </figure>

                        <?php endif; ?>



                        <?php if ($intro_content): ?>

                            <?php echo wp_kses_post($intro_content); ?>

                        <?php endif; ?>



                        <?php foreach ($sections as $section):

                            $sec_title   = $section['title']   ?? '';

                            $sec_content = $section['content'] ?? '';

                            if (!$sec_title && !$sec_content) continue;

                        ?>

                            <?php if ($sec_title): ?>

                                <h3><?php echo esc_html($sec_title); ?></h3>

                            <?php endif; ?>

                            <?php if ($sec_content): ?>

                                <?php echo wp_kses_post(wpautop($sec_content)); ?>

                            <?php endif; ?>

                        <?php endforeach; ?>



                    </div>

                </div>

            </div>

        </div>

    </section>



    <section class="container-fluid mainContent recent-blog-section" data-bg-color="#F4F7F4">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="section-title text-center">

                        <h2 class="title">Recent <span>Blog</span></h2>

                    </div>

                    <div class="slider-wrapper">

                        <div class="owl-carousel owl-theme specialities-slider">


                            <?php

                            $recent_blogs = new WP_Query([

                                'post_type'      => 'blogs',

                                'posts_per_page' => 6,

                                'orderby'        => 'date',

                                'order'          => 'DESC',

                                'post_status'    => 'publish',

                                'post__not_in'   => [$blog_id],

                            ]);



                            if ($recent_blogs->have_posts()) :

                                while ($recent_blogs->have_posts()) : $recent_blogs->the_post();

                                    $rb_id        = get_the_ID();

                                    $rb_image_id  = get_post_meta($rb_id, 'blog_card_image', true);

                                    $rb_image     = $rb_image_id ? wp_get_attachment_url($rb_image_id) : ($theme_uri . '/images/abhyanga.jpg');

                                    $rb_excerpt   = get_post_meta($rb_id, 'blog_card_excerpt', true);

                                    $rb_permalink = get_permalink();

                            ?>

                            <div class="slider-item">

                                <div class="blogs-card" data-bg-color="#ffffff">

                                    <div class="image-block">

                                        <a href="<?php echo esc_url($rb_permalink); ?>"><img src="<?php echo esc_url($rb_image); ?>" alt="<?php the_title_attribute(); ?>"></a>

                                    </div>

                                    <div class="content-block">

                                        <span class="date"><?php echo esc_html(get_the_date('d F Y')); ?></span>

                                        <h2><a href="<?php echo esc_url($rb_permalink); ?>"><?php the_title(); ?></a></h2>

                                        <p><?php echo esc_html($rb_excerpt); ?></p>

                                        <a href="<?php echo esc_url($rb_permalink); ?>" class="link">

                                            <span class="text">Read More</span>

                                            <span class="link-icon"><img src="<?php echo esc_url($theme_uri . '/images/btn-icon.svg'); ?>" class="svg" alt="Learn More"></span>

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <?php

                                endwhile;

                            endif;

                            wp_reset_postdata();

                            ?>

                        </div>

                        <div class="owl-control-block">

                            <div class="text-block">drag here</div>

                            <div class="nav-loader"></div>

                            <div class="owl-nav">

                                <button type="button" role="presentation" class="owl-prev">

                                    <span class="nav-btn prev"><img src="<?php echo esc_url($theme_uri . '/images/owl-nav-prev.svg'); ?>" class="svg"></span>

                                </button>

                                <button type="button" role="presentation" class="owl-next">

                                    <span class="nav-btn next"><img src="<?php echo esc_url($theme_uri . '/images/owl-nav-next.svg'); ?>" class="svg"></span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

<!-- Main Content End  -->

<?php include 'footer.php'; ?>