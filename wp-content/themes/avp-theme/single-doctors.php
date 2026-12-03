<?php get_header(); ?>



<?php

if (have_posts()) : while (have_posts()) : the_post();



$page_title = get_the_title();



$photo = has_post_thumbnail()

    ? wp_get_attachment_url(get_post_thumbnail_id())

    : get_template_directory_uri() . '/images/doctor-placeholder.jpg';



$role              = get_field('role');

$qualification     = get_field('qualification');

$book_link         = get_field('book_link') ?: '#';

$profile_content   = get_field('profile_content');

$interests_title   = get_field('interests_title') ?: 'Areas of Interest';

$interests_content = get_field('interests_content');



// Branch term

$branch_terms = wp_get_post_terms(get_the_ID(), 'branch');

$branch       = (!empty($branch_terms) && !is_wp_error($branch_terms)) ? $branch_terms[0] : null;



// Related doctors — same branch first, then other doctors

$related_doctors = [];

if ($branch) {

    // First: doctors from same branch (exclude current)

    $same_branch_query = new WP_Query([

        'post_type'      => 'doctors',

        'posts_per_page' => -1,

        'post__not_in'   => [get_the_ID()],

        'orderby'        => 'menu_order',

        'order'          => 'ASC',

        'tax_query'      => [[

            'taxonomy' => 'branch',

            'field'    => 'term_id',

            'terms'    => $branch->term_id,

        ]],

    ]);

    if ($same_branch_query->have_posts()) {

        $related_doctors = $same_branch_query->posts;

    }

    wp_reset_postdata();



    // Then: doctors from other branches (exclude current + already added)

    $exclude_ids = array_merge([get_the_ID()], wp_list_pluck($related_doctors, 'ID'));

    $other_query = new WP_Query([

        'post_type'      => 'doctors',

        'posts_per_page' => -1,

        'post__not_in'   => $exclude_ids,

        'orderby'        => 'menu_order',

        'order'          => 'ASC',

        'tax_query'      => [[

            'taxonomy' => 'branch',

            'field'    => 'term_id',

            'terms'    => $branch->term_id,

            'operator' => 'NOT IN',

        ]],

    ]);

    if ($other_query->have_posts()) {

        $related_doctors = array_merge($related_doctors, $other_query->posts);

    }

    wp_reset_postdata();



} else {

    // No branch assigned — show all other doctors

    $all_query = new WP_Query([

        'post_type'      => 'doctors',

        'posts_per_page' => -1,

        'post__not_in'   => [get_the_ID()],

        'orderby'        => 'menu_order',

        'order'          => 'ASC',

    ]);

    if ($all_query->have_posts()) {

        $related_doctors = $all_query->posts;

    }

    wp_reset_postdata();

}

/**

 * Auto-convert WYSIWYG paragraphs to <ul><li> bullets.

 * If content already has <ul>/<ol>, leave it untouched.

 */

function avp_auto_bullets($html) {

    if (empty($html)) return '';



    if (preg_match('/<(ul|ol)[\s>]/i', $html)) {

        return wp_kses_post($html);

    }



    preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $html, $matches);



    $items = [];

    if (!empty($matches[1])) {

        foreach ($matches[1] as $para) {

            $para = trim($para);

            if ($para !== '') $items[] = $para;

        }

    }



    if (empty($items)) {

        $lines = preg_split('/<br\s*\/?>|\r\n|\r|\n/i', $html);

        foreach ($lines as $line) {

            $line = trim(strip_tags($line));

            if ($line !== '') $items[] = $line;

        }

    }



    if (empty($items)) return '';



    $output = '<ul>';

    foreach ($items as $item) {

        $output .= '<li>' . wp_kses_post($item) . '</li>';

    }

    $output .= '</ul>';



    return $output;

}

?>



<main>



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

                            <li class="breadcrumb-item">

                                <a href="<?php echo esc_url(home_url('/doctors')); ?>">Doctors</a>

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



    <!-- Doctor Profile -->

    <section class="container-fluid mainContent single-doctors-page-section">

        <div class="container custom-container">

            <div class="row">



                <!-- Photo -->

                <div class="col-12 col-sm-12 col-md-12 col-lg-3 col-doctor-image">

                    <div class="profile-image">

                        <img src="<?php echo esc_url($photo); ?>"

                             alt="<?php echo esc_attr($page_title); ?>">

                    </div>

                </div>



                <!-- Details -->

                <div class="col-12 col-sm-12 col-md-12 col-lg-9 col-doctor-details">

                    <div class="profile-details">



                        <div class="profile-title">

                            <div class="text-block">

                                <h1 class="name"><?php echo esc_html($page_title); ?></h1>

                                <?php if ($role) : ?>

                                    <h2 class="role"><?php echo esc_html($role); ?></h2>

                                <?php endif; ?>

                                <?php if ($qualification) : ?>

                                    <h3 class="qualification"><?php echo esc_html($qualification); ?></h3>

                                <?php endif; ?>

                            </div>

                           <?php
                        $hide_cta_for = array(52); // Doctor IDs

                        if (!in_array(get_the_ID(), $hide_cta_for)) :
                        ?>
                            <div class="cta-block">
                                    <?php
                                    // Build appointment URL with doctor + branch pre-filled
                                    $branch_name  = $branch ? $branch->name : '';
                                    $branch_id    = $branch ? $branch->term_id : '';
                                    $appt_url     = add_query_arg([
                                        'doctor' => urlencode($page_title),
                                        'branch' => urlencode($branch_name),
                                        'bid'    => $branch_id,
                                    ], home_url('/appointment'));
                                    $final_link   = ($book_link && $book_link !== '#') ? $book_link : $appt_url;
                                    ?>
                                    <a href="<?php echo esc_url($final_link); ?>" class="site-btn btn-stroke">
                                    <span class="text">Book a Consultation</span>
                                    <span class="icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/cta-call-icon.svg"
                                             class="svg" alt="cta">
                                    </span>
                                </a>
                            </div>
                        <?php endif; ?>

                        </div>



                        <!-- Profile Description -->

                        <?php if ($profile_content) : ?>

                        <div class="profile-content-block">

                            <?php echo avp_auto_bullets($profile_content); ?>

                        </div>

                        <?php endif; ?>



                        <?php if ($profile_content && $interests_content) : ?>

                        <div class="line-space"></div>

                        <?php endif; ?>



                        <!-- Areas of Interest -->

                        <?php if ($interests_content) : ?>

                        <div class="profile-content-block">

                            <h4><?php echo esc_html($interests_title); ?></h4>

                            <?php echo avp_auto_bullets($interests_content); ?>

                        </div>

                        <?php endif; ?>

                        <!-- Doctor Shorts Block -->
                        <?php
                        $doctor_id = get_the_ID();
                        $shorts_query = new WP_Query([
                            'post_type'      => 'video_testimonials',
                            'posts_per_page' => -1,
                            'post_status'    => 'publish',
                            'meta_query'     => [
                                [
                                    'key'     => 'associated_doctor',
                                    'value'   => $doctor_id,
                                    'compare' => '='
                                ]
                            ],
                            'orderby'        => 'menu_order',
                            'order'          => 'ASC'
                        ]);

                        if ($shorts_query->have_posts()) :
                        ?>
                            <div class="line-space"></div>
                            
                            <div class="profile-content-block">
                                <h4 style="color: #0f7143 !important; margin-bottom: 30px;">Insights & Testimonials</h4>
                                <style>
                                .doctor-shorts-grid {
                                    display: flex;
                                    flex-wrap: wrap;
                                    gap: 20px;
                                    margin-top: 20px;
                                }
                                .doctor-short-card {
                                    width: calc(25% - 15px);
                                    aspect-ratio: 9 / 16;
                                    background-color: #000;
                                    border-radius: 16px;
                                    overflow: hidden;
                                    position: relative;
                                    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                                    cursor: pointer;
                                    transition: transform 0.3s ease;
                                }
                                .doctor-short-card:hover {
                                    transform: translateY(-5px);
                                }
                                .doctor-short-card img {
                                    width: 100%;
                                    height: 100%;
                                    object-fit: cover;
                                }
                                .doctor-short-card .overlay {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    width: 100%;
                                    height: 100%;
                                    background: linear-gradient(to bottom, rgba(0,0,0,0) 50%, rgba(0,0,0,0.8) 100%);
                                    z-index: 1;
                                }
                                .doctor-short-card .play-btn {
                                    position: absolute;
                                    top: 50%;
                                    left: 50%;
                                    transform: translate(-50%, -50%);
                                    width: 50px;
                                    height: 50px;
                                    border-radius: 50%;
                                    background-color: #2D6A4F;
                                    color: #fff;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    z-index: 2;
                                    border: none;
                                    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
                                }
                                .doctor-short-card .play-btn svg {
                                    width: 24px;
                                    height: 24px;
                                    fill: currentColor;
                                }
                                .doctor-short-card .title-overlay {
                                    position: absolute;
                                    bottom: 15px;
                                    left: 15px;
                                    right: 15px;
                                    color: #fff;
                                    font-size: 13px;
                                    font-weight: 600;
                                    z-index: 2;
                                    margin: 0;
                                    line-height: 1.35;
                                }
                                .doctor-short-card iframe {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    width: 100%;
                                    height: 100%;
                                    border: none;
                                    z-index: 3;
                                    background-color: #000;
                                }
                                @media (max-width: 991px) {
                                    .doctor-short-card {
                                        width: calc(33.33% - 14px);
                                    }
                                }
                                @media (max-width: 767px) {
                                    .doctor-short-card {
                                        width: calc(50% - 10px);
                                    }
                                }
                                </style>
                                <div class="doctor-shorts-grid">
                                    <?php while ($shorts_query->have_posts()) : $shorts_query->the_post(); 
                                        $v_url = get_post_meta(get_the_ID(), 'video_url', true);
                                        $y_id  = avp_get_youtube_id($v_url);
                                        $v_quote = get_post_meta(get_the_ID(), 'video_quote', true) ?: get_the_title();
                                        if (!$y_id) continue;
                                    ?>
                                        <div class="doctor-short-card" data-video-id="<?php echo esc_attr($y_id); ?>">
                                            <img src="https://img.youtube.com/vi/<?php echo esc_attr($y_id); ?>/maxresdefault.jpg" alt="" loading="lazy" onerror="this.onerror=null; this.src='https://img.youtube.com/vi/<?php echo esc_attr($y_id); ?>/sddefault.jpg';">
                                            <div class="overlay"></div>
                                            <button class="play-btn">
                                                <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </button>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                            
                            <script>
                            window.addEventListener('load', function() {
                                var $ = jQuery;
                                $(document).on('click', '.doctor-short-card', function() {
                                    var $card = $(this);
                                    var videoId = $card.data('video-id');
                                    if (videoId && !$card.find('iframe').length) {
                                        var iframeHtml = '<iframe src="https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
                                        $card.append(iframeHtml);
                                    }
                                });
                            });
                            </script>
                        <?php 
                        endif; 
                        wp_reset_postdata(); 
                        ?>

                    </div>

                </div>



            </div>

        </div>

    </section>



    <!-- Related Doctors Slider -->

    <?php if (!empty($related_doctors)) : ?>

    <section class="container-fluid mainContent related-doctors-section">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="section-title">

                        <div class="left-block">

                            <span class="sub-title">Our Team</span>

                            <h2 class="title">Our <span>Ayurvedic</span> <br> Consultants</h2>

                        </div>

                        <div class="right-block">

                            <p>Here, you'll meet doctors who approach Ayurveda with both skill and sincerity. Every consultant at Coimbatore Ayurvedic Centre brings strong academic grounding and hands-on clinical experience.</p>

                        </div>

                    </div>

                    <div class="slider-wrapper">

                        <div class="owl-carousel owl-theme team-slider">

                            <?php
                            $excluded_doctors = array(52); // Doctor IDs to hide

                            foreach ($related_doctors as $rd) :

                                if (in_array($rd->ID, $excluded_doctors)) {
                                    continue;
                                }

                                $rd_image = has_post_thumbnail($rd->ID)
                                    ? wp_get_attachment_url(get_post_thumbnail_id($rd->ID))
                                    : get_template_directory_uri() . '/images/doctor-placeholder.jpg';

                                $rd_role = get_field('role', $rd->ID);
                                ?>
                                <div class="slider-item">
                                    <div class="team-card" data-bg-color="#ffffff">
                                        <div class="image-block">
                                            <img src="<?php echo esc_url($rd_image); ?>"
                                                 alt="<?php echo esc_attr($rd->post_title); ?>">
                                        </div>
                                        <div class="content-block">
                                            <h4><?php echo esc_html($rd->post_title); ?></h4>
                                            <span><?php echo esc_html($rd_role); ?></span>
                                        </div>
                                        <a href="<?php echo esc_url(get_permalink($rd->ID)); ?>" class="dc-link"></a>
                                    </div>
                                </div>
                            <?php endforeach; wp_reset_postdata(); ?>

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



<?php endwhile; endif; ?>

<?php get_footer(); ?>