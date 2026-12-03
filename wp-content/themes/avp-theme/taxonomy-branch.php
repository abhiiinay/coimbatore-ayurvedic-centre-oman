<?php get_header(); ?>



<?php

$term        = get_queried_object();

$branch_name = $term->name;

$phone       = get_field('branch_phone', $term);

$email       = get_field('branch_email', $term);

$address     = get_field('branch_address', $term);

$map_url     = get_field('branch_map_url', $term);

$dir_url     = get_field('branch_directions_url', $term) ?: '#';

$banner_img  = get_field('branch_banner_image', $term);

?>



<main>



    <!-- Page Header -->

    <section class="container-fluid page-header">

        <?php if ($banner_img): ?>

        <div class="bg-img"><img src="<?php echo esc_url($banner_img); ?>" alt="page title"></div>

        <?php endif; ?>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php echo esc_html($branch_name); ?></h1>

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

                                <a href="<?php echo home_url(); ?>"><i class="fa-solid fa-house"></i></a>

                            </li>

                            <li class="breadcrumb-item">

                                <a href="<?php echo home_url('/branches'); ?>">Branches</a>

                            </li>

                            <li class="breadcrumb-item active" aria-current="page">

                                <?php echo esc_html($branch_name); ?>

                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!-- Branch Detail -->

    <section class="container-fluid mainContent branches-page-section">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="branches-listing">

                        <div class="branches-item">



                            <div class="branches-card">

                                <h4><?php echo esc_html($branch_name); ?></h4>

                                <ul>

                                    <?php if ($address): ?>

                                    <li class="address">

                                        <?php echo nl2br(esc_html($address)); ?>

                                    </li>

                                    <?php endif; ?>

                                    <?php if ($phone):
                                        $phone_numbers = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $phone)));
                                    ?>
                                    <li class="call">
                                        <?php foreach ($phone_numbers as $i => $number):
                                            $tel = preg_replace('/[\s\-\(\)]+/', '', $number);
                                        ?>
                                        <?php if ($i > 0): ?> , <?php endif; ?>
                                        <a href="tel:<?php echo esc_attr($tel); ?>" style="color:inherit;text-decoration:none;">
                                            <?php echo esc_html($number); ?>
                                        </a>
                                        <?php endforeach; ?>
                                    </li>
                                    <?php endif; ?>

                                    <?php if ($email): ?>

                                    <li class="email"><?php echo esc_html($email); ?></li>

                                    <?php endif; ?>

                                </ul>

                                <a href="<?php echo esc_url($dir_url); ?>" class="get-location-btn">

                                    <span class="icon">

                                        <img src="<?php echo get_template_directory_uri(); ?>/images/location-icon.svg" alt="">

                                    </span>

                                    <span class="text">Get Directions</span>

                                </a>

                            </div>



                            <?php if ($map_url): ?>

                            <div class="branches-map">

                                <iframe src="<?php echo esc_url($map_url); ?>"

                                    style="border:0;" allowfullscreen="" loading="lazy"

                                    referrerpolicy="no-referrer-when-downgrade"></iframe>

                            </div>

                            <?php endif; ?>



                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Doctors at this Branch -->

    <?php

    $doctors = new WP_Query([

        'post_type'      => 'doctors',

        'posts_per_page' => -1,

        'orderby'        => 'menu_order',

        'order'          => 'ASC',

        'tax_query'      => [[

            'taxonomy' => 'branch',

            'field'    => 'term_id',

            'terms'    => $term->term_id,

        ]],

    ]);

    ?>



    <?php if ($doctors->have_posts()): ?>

    <section class="container-fluid mainContent doctors-section">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="section-title">

                        <div class="left-block">

                            <span class="sub-title">Our Team</span>

                            <h2 class="title">Doctors at <span><?php echo esc_html($branch_name); ?></span></h2>

                        </div>

                    </div>

                    <div class="slider-wrapper">

                        <div class="owl-carousel owl-theme team-slider">

                            <?php while ($doctors->have_posts()): $doctors->the_post();

                                $doc_image = has_post_thumbnail()

                                    ? wp_get_attachment_url(get_post_thumbnail_id())

                                    : get_template_directory_uri() . '/images/doctor-placeholder.jpg';

                                $doc_role = get_field('role');

                            ?>

                            <div class="slider-item">

                                <div class="team-card" data-bg-color="#ffffff">

                                    <div class="image-block">

                                        <img src="<?php echo esc_url($doc_image); ?>"

                                             alt="<?php echo esc_attr(get_the_title()); ?>">

                                    </div>

                                    <div class="content-block">

                                        <h4><?php the_title(); ?></h4>

                                        <?php if ($doc_role): ?>

                                        <span><?php echo esc_html($doc_role); ?></span>

                                        <?php endif; ?>

                                    </div>

                                    <a href="<?php the_permalink(); ?>" class="dc-link"></a>

                                </div>

                            </div>

                            <?php endwhile; wp_reset_postdata(); ?>

                        </div>

                        <div class="owl-control-block">

                            <div class="text-block">drag here</div>

                            <div class="nav-loader"></div>

                            <div class="owl-nav">

                                <button type="button" role="presentation" class="owl-prev">

                                    <span class="nav-btn prev">

                                        <img src="<?php echo get_template_directory_uri(); ?>/images/owl-nav-prev.svg" class="svg">

                                    </span>

                                </button>

                                <button type="button" role="presentation" class="owl-next">

                                    <span class="nav-btn next">

                                        <img src="<?php echo get_template_directory_uri(); ?>/images/owl-nav-next.svg" class="svg">

                                    </span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php endif; ?>



</main>



<?php get_footer(); ?>