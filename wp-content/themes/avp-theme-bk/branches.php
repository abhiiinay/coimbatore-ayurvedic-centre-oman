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
 * Convert WYSIWYG output into <ul><li> bullets automatically.
 * - If content already contains <ul> or <ol>, leave it as-is.
 * - Otherwise, treat each <p> (or line) as a separate bullet item.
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
            if ($para !== '') {
                $items[] = $para;
            }
        }
    }

    if (empty($items)) {
        $lines = preg_split('/<br\s*\/?>|\r\n|\r|\n/i', $html);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $items[] = $line;
            }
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

<!-- Main Content Start  -->
<main>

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
                                <a href="<?php echo home_url('/doctors'); ?>">Doctors</a>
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
                            <div class="cta-block">
                                <a href="<?php echo esc_url($book_link); ?>" class="site-btn btn-stroke">
                                    <span class="text">Book a Consultation</span>
                                    <span class="icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/cta-call-icon.svg"
                                             class="svg" alt="cta">
                                    </span>
                                </a>
                            </div>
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
                            <?php foreach ($related_doctors as $rd) :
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
                            <?php endforeach; ?>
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
    <?php endif; wp_reset_postdata(); ?>

</main>
<!-- Main Content End  -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>