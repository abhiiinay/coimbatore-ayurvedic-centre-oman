<?php
/**
 * front-page.php — Dynamic Homepage
 */
get_header();

$theme_uri = get_template_directory_uri();

$sections_query = get_transient('avp_front_page_sections_query');
if (false === $sections_query) {
    $sections_query = new WP_Query([
        'post_type'              => 'home_section',
        'posts_per_page'         => -1,
        'post_status'            => 'publish',
        'orderby'                => 'menu_order',
        'order'                  => 'ASC',
        'no_found_rows'          => true,
        'update_post_term_cache' => false,
    ]);
    set_transient('avp_front_page_sections_query', $sections_query, 12 * HOUR_IN_SECONDS);
}

if (!$sections_query->have_posts()) {
    get_template_part('index-static-fallback');
    get_footer();
    exit;
}

delete_transient('avp_homepage_html_cache');
$homepage_html = get_transient('avp_homepage_html_cache');
if (false !== $homepage_html) {
    echo $homepage_html;
    get_footer();
    return;
}

ob_start();
echo '<main>';


// ── BANNER SLIDER FROM BANNER CPT ────────────────────────────
delete_transient('avp_front_page_banner_query');
$banner_q = new WP_Query([
    'post_type'              => 'banner',
    'posts_per_page'         => -1,
    'post_status'            => 'publish',
    'orderby'                => 'menu_order date',
    'order'                  => 'ASC',
    'no_found_rows'          => true,
    'update_post_term_cache' => false,
]);

if ($banner_q->have_posts()):
?>
<style>
/* ── Make owl-stage stretch all items to the same height ── */
.hero-section .hero-slider .owl-stage {
    display: flex !important;
}
.hero-section .hero-slider .owl-item {
    display: flex !important;
    flex: 1 0 auto !important;
}

/* ── Content slides ── */
.hero-section .bg-img img {
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
}

/* ── Image-only slides: fill the same height as content slides ── */
.hero-section .hero-slider .slider-item.image-only-slide {
    padding: 0 !important;
    position: relative;
    overflow: hidden;
    width: 100% !important;
}

.hero-section .hero-slider .slider-item.image-only-slide::before {
    display: none !important;
    background: none !important;
}

.hero-section .hero-slider .slider-item.image-only-slide .pure-banner-img {
    width: 100% !important;
    height: 100% !important;
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    object-fit: cover !important;
    object-position: center center !important;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    /* NOTE: No display:block!important here — Bootstrap d-md-block/d-md-none controls visibility */
}
</style>
<section class="container-fluid hero-section">
    <div class="owl-carousel owl-theme hero-slider">
        <?php 
        $b_index = 0;
        while ($banner_q->have_posts()):
            $banner_q->the_post();
            $bid         = get_the_ID();
            $large_img   = get_post_meta($bid, 'large_banner_image',  true);
            $mobile_img  = get_post_meta($bid, 'mobile_banner_image', true);
            $large_url   = $large_img  ? wp_get_attachment_image_url($large_img,  'full') : '';
            $mobile_url  = $mobile_img ? wp_get_attachment_image_url($mobile_img, 'full') : '';
            $b_title     = get_post_meta($bid, 'banner_title',       true);
            $b_subtitle  = get_post_meta($bid, 'banner_subtitle',    true);
            $b_desc      = get_post_meta($bid, 'banner_description', true);
            $b_bullets   = get_post_meta($bid, 'banner_bullets',     true);
            $b_btn1_text = get_post_meta($bid, 'banner_btn1_text',   true);
            $b_btn1_link = get_post_meta($bid, 'banner_btn1_link',   true) ?: '#';
            $b_btn2_text = get_post_meta($bid, 'banner_btn2_text',   true);
            $b_btn2_link = get_post_meta($bid, 'banner_btn2_link',   true) ?: '#';
            $bullets_arr = $b_bullets ? array_filter(explode("\n", $b_bullets)) : [];
            $is_lcp      = ($b_index === 0);
            $img_attrs   = $is_lcp ? 'fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"';
            $b_index++;

            $has_content = !empty(trim($b_title)) || !empty(trim($b_subtitle)) || !empty(trim($b_desc)) || !empty($bullets_arr) || !empty(trim($b_btn1_text)) || !empty(trim($b_btn2_text));
            $slide_class = $has_content ? 'slider-item' : 'slider-item image-only-slide';
            $link_target = ($b_btn1_link && $b_btn1_link !== '#') ? $b_btn1_link : (($b_btn2_link && $b_btn2_link !== '#') ? $b_btn2_link : '');
        ?>
        <div class="<?php echo esc_attr($slide_class); ?>">
            <?php if (!$has_content): ?>
                <!-- ── PURE GRAPHIC BANNER (NO OVERLAY TEXT) ── -->
                <?php if ($link_target): ?>
                    <a href="<?php echo esc_url($link_target); ?>" style="display:block; width:100%;">
                <?php endif; ?>
                    <?php if ($large_url): ?>
                        <img src="<?php echo esc_url($large_url); ?>" alt="<?php the_title_attribute(); ?>" class="pure-banner-img d-none d-md-block" <?php echo $img_attrs; ?>>
                    <?php endif; ?>
                    <?php if ($mobile_url): ?>
                        <img src="<?php echo esc_url($mobile_url); ?>" alt="<?php the_title_attribute(); ?>" class="pure-banner-img d-block d-md-none" <?php echo $img_attrs; ?>>
                    <?php elseif ($large_url): ?>
                        <img src="<?php echo esc_url($large_url); ?>" alt="<?php the_title_attribute(); ?>" class="pure-banner-img d-block d-md-none" <?php echo $img_attrs; ?>>
                    <?php endif; ?>
                <?php if ($link_target): ?>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <!-- ── CONTENT OVERLAY BANNER ── -->
                <?php if ($large_url): ?>
                <div class="bg-img d-none d-md-block">
                    <img src="<?php echo esc_url($large_url); ?>" alt="<?php the_title_attribute(); ?>">
                </div>
                <?php endif; ?>
                <?php if ($mobile_url): ?>
                <div class="bg-img d-block d-md-none">
                    <img src="<?php echo esc_url($mobile_url); ?>" alt="<?php the_title_attribute(); ?>">
                </div>
                <?php elseif ($large_url): ?>
                <div class="bg-img d-block d-md-none">
                    <img src="<?php echo esc_url($large_url); ?>" alt="<?php the_title_attribute(); ?>">
                </div>
                <?php endif; ?>
                <div class="meta-content">
                    <div class="container custom-container">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-hero-content">
                                <?php if ($b_title): ?>
                                    <h1 class="meta-title"><?php echo wp_kses_post($b_title); ?></h1>
                                <?php endif; ?>
                                <?php if ($b_subtitle): ?>
                                    <h2 class="meta-sub-title"><?php echo esc_html($b_subtitle); ?></h2>
                                <?php endif; ?>
                                <?php if ($b_desc): ?>
                                    <p><?php echo esc_html($b_desc); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($bullets_arr)): ?>
                                <ul>
                                    <?php foreach ($bullets_arr as $b): ?>
                                    <li><?php echo esc_html(trim($b)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                                <?php if ($b_btn1_text || $b_btn2_text): ?>
                                <div class="cta-group">
                                    <?php if ($b_btn1_text): ?>
                                    <a href="<?php echo esc_url($b_btn1_link); ?>" class="site-btn btn-fill">
                                        <span class="text"><?php echo esc_html($b_btn1_text); ?></span>
                                        <span class="icon"><img src="<?php echo $theme_uri; ?>/images/cta-call-icon.svg" class="svg" alt=""></span>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($b_btn2_text): ?>
                                    <a href="#branches-section" 
                                    class="site-btn btn-stroke"
                                    onclick="event.preventDefault(); document.getElementById('branches-section').scrollIntoView({behavior:'smooth'});">
                                        <span class="text"><?php echo esc_html($b_btn2_text); ?></span>
                                        <span class="icon"><img src="<?php echo $theme_uri; ?>/images/btn-icon.svg" class="svg" alt=""></span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>
<?php 

endif;  // ← ADD THIS LINE
wp_reset_postdata();

// ── HOME SECTIONS LOOP ────────────────────────────────────────
while ($sections_query->have_posts()):
    $sections_query->the_post();
    $sid = get_the_ID();

    $type           = get_post_meta($sid, 'hs_section_type',   true) ?: 'custom';
    $bg_color       = get_post_meta($sid, 'hs_bg_color',       true);
    $subtitle       = get_post_meta($sid, 'hs_subtitle',       true);
    $title          = get_post_meta($sid, 'hs_title',          true);
    $content        = get_post_meta($sid, 'hs_content',        true);
    $image_id       = get_post_meta($sid, 'hs_image',          true);
    $image_url      = $image_id ? wp_get_attachment_image_url($image_id, 'large') : '';
    $image_position = get_post_meta($sid, 'hs_image_position', true) ?: 'left';
    $btn1_text      = get_post_meta($sid, 'hs_btn1_text',      true);
    $btn1_link      = get_post_meta($sid, 'hs_btn1_link',      true) ?: '#';
    $btn2_text      = get_post_meta($sid, 'hs_btn2_text',      true);
    $btn2_link      = get_post_meta($sid, 'hs_btn2_link',      true) ?: '#';

    $bullets_raw  = get_post_meta($sid, 'hs_bullets',   true);
    $bullets      = ($bullets_raw  && is_string($bullets_raw))  ? json_decode($bullets_raw,  true) : [];
    $counters_raw = get_post_meta($sid, 'hs_counters',  true);
    $counters     = ($counters_raw && is_string($counters_raw)) ? json_decode($counters_raw, true) : [];
    $cards_raw    = get_post_meta($sid, 'hs_cards',     true);
    $cards        = ($cards_raw    && is_string($cards_raw))    ? json_decode($cards_raw,    true) : [];
    $wp_cards_raw = get_post_meta($sid, 'hs_wp_cards', true);
    $wp_cards     = ($wp_cards_raw && is_string($wp_cards_raw)) ? json_decode($wp_cards_raw, true) : [];

    $inline_bg = $bg_color ? ' style="background-color:' . esc_attr($bg_color) . ';"' : '';

    // ── Skip hero & treatments (removed from homepage) ────────
    if ($type === 'hero' || $type === 'treatments'):
        // intentionally skipped

    // ── ABOUT ────────────────────────────────────────────────
    elseif ($type === 'about'):
        $img_col     = $image_position === 'right' ? 'order-lg-2' : '';
        $content_col = $image_position === 'right' ? 'order-lg-1' : '';
        ?>
        <section class="container-fluid mainContent about-section"<?php echo $inline_bg; ?>>
            <div class="shape-top-left"><img src="<?php echo $theme_uri; ?>/images/shape-01.png" alt="shape"></div>
            <div class="container custom-container">
                <div class="row about-row">
                    <div class="animBx anim1c"><img src="<?php echo $theme_uri; ?>/images/anim1c.png" alt=""></div>
                    <div class="animBx anim3"><img src="<?php echo $theme_uri; ?>/images/anim3.png" alt=""></div>
                    <?php if ($image_url): ?>
                    <div class="col-12 col-lg-5 col-about-image <?php echo $img_col; ?>" data-aos="fade-up">
                        <div class="image-block">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($subtitle ?: 'About'); ?>" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-12 col-lg-<?php echo $image_url ? '7' : '12'; ?> col-about-content <?php echo $content_col; ?>">
                        <div class="about-content">
                            <?php if ($subtitle): ?><span class="sub-title" data-aos="fade-up"><?php echo esc_html($subtitle); ?></span><?php endif; ?>
                            <?php if ($title): ?><h2 class="title" data-aos="fade-up"><?php echo wp_kses_post($title); ?></h2><?php endif; ?>
                            <?php if ($content): ?><div data-aos="fade-up"><?php echo wpautop(wp_kses_post($content)); ?></div><?php endif; ?>
                            <?php if ($btn1_text): ?>
                            <a href="<?php echo esc_url($btn1_link); ?>" class="site-btn btn-fill" data-aos="fade-up">
                                <span class="text"><?php echo esc_html($btn1_text); ?></span>
                                <span class="icon"><img src="<?php echo $theme_uri; ?>/images/btn-icon.svg" class="svg" alt=""></span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-bottom-right"><img src="<?php echo $theme_uri; ?>/images/shape-02.png" alt="shape"></div>
        </section>
        <?php

    // ── WELLNESS PROGRAMS (manual cards from hs_wp_cards) ────
   elseif ($type === 'wellness_programs'): 
    $wp_bg_url = $image_url;
?>
<section class="container-fluid mainContent treatment-section wellness-programs-section" style="position:relative;overflow:hidden;<?php echo $bg_color ? 'background-color:'.esc_attr($bg_color).';' : ''; ?>">
    <?php if ($wp_bg_url): ?>
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;z-index:0;">
        <img src="<?php echo esc_url($wp_bg_url); ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;" loading="lazy" decoding="async">
    </div>
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.55);z-index:1;"></div>
    <?php endif; ?>
    <div class="container custom-container" style="position:relative;z-index:2;">
        <div class="row">
            <div class="col-12">
                <?php if ($subtitle || $title || $content): ?>
                <div class="section-title">
                    <div class="left-block">
                        <?php if ($subtitle): ?>
                            <span class="sub-title" data-aos="fade-up"><?php echo esc_html($subtitle); ?></span>
                        <?php endif; ?>
                        <?php if ($title): ?>
                            <h2 class="title" data-aos="fade-up"><?php echo wp_kses_post($title); ?></h2>
                        <?php endif; ?>
                    </div>
                    <?php if ($content): ?>
                    <div class="right-block" data-aos="fade-up">
                        <p><?php echo esc_html($content); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($wp_cards)): ?>
                <div class="slider-wrapper" data-aos="fade-up">
                    <div class="owl-carousel owl-theme treatment-slider">
                        <?php foreach ($wp_cards as $wcard):
                            $w_icon_id  = $wcard['icon_id'] ?? 0;
                            $w_icon_url = $w_icon_id ? wp_get_attachment_image_url($w_icon_id, 'medium') : '';
                            $raw_link = !empty($wcard['link']) ? $wcard['link'] : '';
                            $w_link   = $raw_link ? home_url($raw_link) : '#';
                        ?>
                        <div class="slider-item">
                            <div class="treatment-card">
                                <?php if ($w_icon_url): ?>
                                <div class="icon">
                                    <img src="<?php echo esc_url($w_icon_url); ?>"
                                         alt="<?php echo esc_attr($wcard['title'] ?? ''); ?>">
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($wcard['subtitle'])): ?>
                                    <span class="card-subtitle"><?php echo esc_html($wcard['subtitle']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($wcard['title'])): ?>
                                    <h3><?php echo esc_html($wcard['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($wcard['desc'])): ?>
                                    <p><?php echo esc_html($wcard['desc']); ?></p>
                                <?php endif; ?>
                                <span class="link">
                                    <span class="link-icon">
                                        <img src="<?php echo esc_url($theme_uri); ?>/images/btn-icon.svg"
                                             class="svg" alt="Learn More">
                                    </span>
                                    <span class="text">Learn More</span>
                                </span>
                                <a href="<?php echo esc_url($w_link); ?>"
                                   class="treatment-link"
                                   aria-label="<?php echo esc_attr($wcard['title'] ?? 'Learn More'); ?>"></a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php echo avp_owl_nav_html($theme_uri); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php

    // ── THERAPIES (manual cards) ──────────────────────────────
    elseif ($type === 'therapies'): ?>
        <section class="container-fluid mainContent therapies-section"<?php echo $inline_bg; ?>>
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12">
                        <?php avp_render_section_title($subtitle, $title, $content); ?>
                        <?php if (!empty($cards)): ?>
                        <div class="slider-wrapper" data-aos="fade-up">
                            <div class="owl-carousel owl-theme therapies-slider">
                                <?php foreach ($cards as $card):
                                    $c_img = (!empty($card['image_id'])) ? wp_get_attachment_image_url($card['image_id'], 'medium_large') : '';
                                ?>
                                <div class="slider-item">
                                    <div class="therapies-card">
                                        <?php if ($c_img): ?>
                                        <div class="image-block"><img src="<?php echo esc_url($c_img); ?>" alt="<?php echo esc_attr($card['title'] ?? ''); ?>"></div>
                                        <?php endif; ?>
                                        <div class="content-block">
                                            <h4><?php echo esc_html($card['title'] ?? ''); ?></h4>
                                            <?php if (!empty($card['subtitle'])): ?><span><?php echo esc_html($card['subtitle']); ?></span><?php endif; ?>
                                            <?php if (!empty($card['desc'])): ?><p><?php echo esc_html($card['desc']); ?></p><?php endif; ?>
                                            <div class="button-group">
                                                <a class="inquire-btn" href="<?php echo esc_url(home_url('/contact')); ?>">Quick Inquiry</a>
                                                <?php if (!empty($card['link']) && $card['link'] !== '#'): ?>
                                                <a class="details-btn" href="<?php echo esc_url(home_url($card['link'])); ?>">Details View</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php echo avp_owl_nav_html($theme_uri); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php

    // ── SPECIALITIES ─────────────────────────────────────────
elseif ($type === 'specialities'):
    $spec_terms = get_transient('avp_front_page_spec_terms');
    if (false === $spec_terms) {
        $spec_terms = get_terms(['taxonomy' => 'speciality_category', 'hide_empty' => false]);
        set_transient('avp_front_page_spec_terms', $spec_terms, 12 * HOUR_IN_SECONDS);
    } ?>
    <section class="container-fluid mainContent specialities-section"<?php echo $inline_bg; ?>>
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <?php avp_render_section_title($subtitle, $title, $content); ?>
                    <?php if (!empty($spec_terms) && !is_wp_error($spec_terms)): ?>
                    <div class="slider-wrapper" data-aos="fade-up">
                        <div class="owl-carousel owl-theme specialities-slider">
                            <?php foreach ($spec_terms as $term):
                                // ACF may store attachment ID or URL — handle both
                                $term_img_raw = get_term_meta($term->term_id, 'sc_card_image', true);
                                $term_img = '';
                                if ($term_img_raw) {
                                    $term_img = is_numeric($term_img_raw)
                                        ? wp_get_attachment_image_url((int)$term_img_raw, 'medium_large')
                                        : $term_img_raw;
                                }
                                $term_link = get_term_link($term);
                            ?>
                            <div class="slider-item">
                                <div class="specialities-card">
                                    <?php if ($term_img): ?>
                                    <div class="bg-img">
                                        <img src="<?php echo esc_url($term_img); ?>" 
                                             alt="<?php echo esc_attr($term->name); ?>">
                                    </div>
                                    <?php endif; ?>
                                    <h4><?php echo esc_html($term->name); ?></h4>
                                    <a href="<?php echo esc_url($term_link); ?>" class="specialities-link"></a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php echo avp_owl_nav_html($theme_uri); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php

    // ── WHY CHOOSE ───────────────────────────────────────────
    elseif ($type === 'why_choose'): ?>
        <section class="container-fluid mainContent why-choose-section"<?php echo $inline_bg; ?>>
            <?php if ($image_url): ?>
            <div class="bg-img"><img src="<?php echo esc_url($image_url); ?>" alt="why bg"></div>
            <?php endif; ?>
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12 col-lg-8 col-why-content">
                        <div class="content-block">
                            <?php if ($title): ?><h2 class="title" data-aos="fade-up"><?php echo wp_kses_post($title); ?></h2><?php endif; ?>
                            <?php if (!empty($bullets)): ?>
                            <ul>
                                <?php foreach ($bullets as $b): ?>
                                <li data-aos="fade-up"><?php echo esc_html($b); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($counters)): ?>
                    <div class="col-12 col-lg-4 col-why-details">
                        <div class="contenr-block">
                            <?php foreach ($counters as $c): ?>
                            <div class="counter-item" data-aos="fade-up">
                                <h4><?php echo wp_kses_post($c['num'] ?? ''); ?></h4>
                                <p><?php echo esc_html($c['label'] ?? ''); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php

    // ── BRANCHES ─────────────────────────────────────────────
    elseif ($type === 'branches'):
        $branch_terms = get_transient('avp_front_page_branch_terms');
        if (false === $branch_terms) {
            $branch_terms = get_terms(['taxonomy' => 'branch', 'hide_empty' => false]);
            set_transient('avp_front_page_branch_terms', $branch_terms, 12 * HOUR_IN_SECONDS);
        } ?>
        <section id="branches-section" class="container-fluid mainContent branches-section"<?php echo $inline_bg; ?>>
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12">
                        <?php avp_render_section_title($subtitle, $title, $content); ?>
                    </div>
                </div>
                <?php if (!empty($branch_terms) && !is_wp_error($branch_terms)): ?>
                <div class="row g-4">
                    <?php foreach ($branch_terms as $branch):
                        $b_phone   = get_term_meta($branch->term_id, 'branch_phone',          true);
                        $b_email   = get_term_meta($branch->term_id, 'branch_email',          true);
                        $b_address = get_term_meta($branch->term_id, 'branch_address',        true);
                        $b_dir_url = get_term_meta($branch->term_id, 'branch_directions_url', true) ?: '#';
                    ?>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-branches" data-aos="fade-up">
                        <div class="branches-card">
                            <h4><?php echo esc_html($branch->name); ?></h4>
                            <ul>
                                <?php if ($b_address): ?><li class="address"><?php echo nl2br(esc_html($b_address)); ?></li><?php endif; ?>
                                <?php if ($b_phone):
                                    $b_numbers = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $b_phone)));
                                ?>
                                <li class="call">
                                    <?php foreach ($b_numbers as $i => $b_num):
                                        $b_tel = preg_replace('/[\s\-\(\)]+/', '', $b_num);
                                    ?>
                                    <?php if ($i > 0): ?> / <?php endif; ?>
                                    <a href="tel:<?php echo esc_attr($b_tel); ?>" style="color:inherit;text-decoration:none;">
                                        <?php echo esc_html($b_num); ?>
                                    </a>
                                    <?php endforeach; ?>
                                </li>
                                <?php endif; ?>
                                <?php if ($b_email):   ?><li class="email"><?php echo esc_html($b_email); ?></li><?php endif; ?>
                            </ul>
                            <a href="<?php echo esc_url($b_dir_url); ?>" class="get-location-btn">
                                <span class="icon"><img src="<?php echo $theme_uri; ?>/images/location-icon.svg" alt=""></span>
                                <span class="text">Get Directions</span>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-branches" data-aos="fade-up">
                        <div class="branches-card content-card">
                            <h3><?php echo wp_kses_post($content) ?: 'Each branch maintains high standards of hygiene, patient care, and professional Ayurvedic treatment.'; ?></h3>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php

    // ── PARTNERS ─────────────────────────────────────────────
    elseif ($type === 'partners'): ?>
        <section class="container-fluid mainContent partners-section pt-0"<?php echo $inline_bg; ?>>
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12">
                        <?php avp_render_section_title($subtitle, $title, $content, 'text-center'); ?>
                        <?php if (!empty($cards)): ?>
                        <div class="owl-carousel owl-theme partners-slider">
                            <?php foreach ($cards as $card):
                                $p_img = (!empty($card['image_id'])) ? wp_get_attachment_image_url($card['image_id'], 'medium') : '';
                            ?>
                            <div class="slider-item">
                                <div class="partners-card">
                                <?php if ($p_img): ?>
                                    <img src="<?php echo esc_url($p_img); ?>" 
                                         alt="<?php echo esc_attr($card['title'] ?? ''); ?>">
                                <?php endif; ?>
                                <?php if (!empty($card['title'])): ?>
                                    <h4><?php echo esc_html($card['title']); ?></h4>  <!-- must be here -->
                                <?php endif; ?>
                            </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php

         // ── TESTIMONIALS ─────────────────────────────────────────
    elseif ($type === 'testimonials'):
        $testimonials_query = get_transient('avp_front_page_testimonials_query');
        if (false === $testimonials_query) {
            $testimonials_query = new WP_Query([
                'post_type'              => 'testimonials',
                'posts_per_page'         => -1,
                'orderby'                => 'menu_order',
                'order'                  => 'ASC',
                'post_status'            => 'publish',
                'no_found_rows'          => true,
                'update_post_term_cache' => false,
            ]);
            set_transient('avp_front_page_testimonials_query', $testimonials_query, 12 * HOUR_IN_SECONDS);
        }
    ?>
        <section class="container-fluid mainContent testimonials-section"<?php echo $inline_bg; ?>>
            <div class="container custom-container">
                <div class="row testimonials-row align-items-center">

                    <!-- LEFT SIDEBAR -->
                    <div class="col-12 col-lg-4 testimonials-sidebar">
                        <?php if ($subtitle): ?>
                            <span class="sub-title" data-aos="fade-up"><?php echo esc_html($subtitle); ?></span>
                        <?php endif; ?>
                        <?php if ($title): ?>
                            <h2 class="title" data-aos="fade-up"><?php echo wp_kses_post($title); ?></h2>
                        <?php endif; ?>
                        <?php if ($content): ?>
                            <p class="sidebar-desc" data-aos="fade-up"><?php echo esc_html($content); ?></p>
                        <?php endif; ?>

                        <!-- Owl nav buttons injected here via JS -->
                        <div class="testimonials-custom-nav" data-aos="fade-up">
                            <button type="button" class="t-nav-prev">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <button type="button" class="t-nav-next">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>

                        <?php if ($btn1_text): ?>
                        <a href="<?php echo esc_url($btn1_link ?: '#'); ?>" class="site-btn btn-stroke testimonials-view-more" data-aos="fade-up">
                            <span class="text"><?php echo esc_html($btn1_text); ?></span>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- RIGHT CARDS SLIDER -->
                    <div class="col-12 col-lg-8 testimonials-cards-col">
                        <div class="owl-carousel owl-theme testimonials-home-slider"
                             data-owl-items="2"
                             data-owl-margin="24"
                             data-owl-loop="true"
                             data-owl-dots="false"
                             data-owl-nav="false">
                            <?php if ($testimonials_query->have_posts()):
                                while ($testimonials_query->have_posts()):
                                    $testimonials_query->the_post();
                                    $t_image   = get_post_meta(get_the_ID(), 'testimonial_image', true);
                                    $t_img_url = $t_image
                                        ? wp_get_attachment_image_url($t_image, 'thumbnail')
                                        : get_template_directory_uri() . '/images/ava.webp';
                                    $t_excerpt = get_post_meta(get_the_ID(), 'testimonial_excerpt', true);
                                    $t_role    = get_post_meta(get_the_ID(), 'testimonial_role', true);
                                    $t_link    = get_post_meta(get_the_ID(), 'testimonial_link', true) ?: '#';
                                    $t_rating     = get_post_meta(get_the_ID(), 'testimonial_rating',    true) ?: 5;
                                    $t_google_url = get_post_meta(get_the_ID(), 'testimonial_google_url', true) ?: '';
                                    $t_full       = get_post_meta(get_the_ID(), 'testimonial_full',       true) ?: $t_excerpt;
                            ?>
                            
                            <div class="slider-item">
                                <div class="testimonials-home-card"
                                    data-modal="true"
                                    data-img="<?php echo esc_attr($t_img_url); ?>"
                                    data-name="<?php the_title_attribute(); ?>"
                                    data-role="<?php echo esc_attr($t_role); ?>"
                                    data-full="<?php echo esc_attr($t_full ?? $t_excerpt); ?>"
                                    data-rating="<?php echo esc_attr($t_rating); ?>"
                                    data-google="<?php echo esc_attr($t_google_url); ?>">
                            
                                    <!-- Background quote icon -->
                                    <div class="t-quote-bg" aria-hidden="true">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H16.017C15.4647 8 15.017 8.44772 15.017 9V12C15.017 12.5523 14.5693 13 14.017 13H13.017C12.4647 13 12.017 12.5523 12.017 12V9C12.017 6.79086 13.8079 5 16.017 5H19.017C21.2261 5 23.017 6.79086 23.017 9V15C23.017 18.3137 20.3307 21 17.017 21H14.017ZM3.017 21L3.017 18C3.017 16.8954 3.91243 16 5.017 16H8.017C8.56928 16 9.017 15.5523 9.017 15V9C9.017 8.44772 8.56928 8 8.017 8H5.017C4.46472 8 4.017 8.44772 4.017 9V12C4.017 12.5523 3.56928 13 3.017 13H2.017C1.46472 13 1.017 12.5523 1.017 12V9C1.017 6.79086 2.80786 5 5.017 5H8.017C10.2261 5 12.017 6.79086 12.017 9V15C12.017 18.3137 9.33071 21 6.017 21H3.017Z"/>
                                        </svg>
                                    </div>
                            
                                    <!-- Avatar + Name + Role -->
                                    
                                    <div class="t-card-header">
            <img src="<?php echo esc_url($t_img_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async">
            <div class="t-card-header-info">
            <h4><?php the_title(); ?></h4>
            <?php if ($t_role): ?>
    <span class="t-role" style="font-size:11px;text-transform:capitalize;margin-top:1px;line-height:1.2;">
    <i class="fa-solid fa-location-dot" style="font-size:10px;"></i>
    <?php echo esc_html(ucwords(strtolower($t_role))); ?> branch
</span>
<?php endif; ?>
        </div>
            <?php if ($t_google_url): ?>
            <a href="<?php echo esc_url($t_google_url); ?>" class="t-google-link" target="_blank" rel="noopener" aria-label="View on Google">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="28" height="28">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.2l6.7-6.7C35.8 2.5 30.2 0 24 0 14.6 0 6.6 5.4 2.6 13.3l7.8 6C12.4 13 17.8 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4.1 7.1-10.1 7.1-17z"/>
                    <path fill="#FBBC05" d="M10.4 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.9-4.7l-7.8-6A23.9 23.9 0 0 0 0 24c0 3.9.9 7.5 2.6 10.7l7.8-6z"/>
                    <path fill="#34A853" d="M24 48c6.2 0 11.4-2 15.2-5.5l-7.5-5.8c-2 1.4-4.6 2.3-7.7 2.3-6.2 0-11.5-4.2-13.4-9.8l-7.8 6C6.6 42.6 14.6 48 24 48z"/>
                </svg>
            </a>
            <?php endif; ?>
        </div>


                                    <!-- Stars -->
                                    <div class="t-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="t-star <?php echo $i <= $t_rating ? 'filled' : 'empty'; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                    <!-- Preview text (truncated on card) -->
                                    <p class="t-card-text">"<?php echo esc_html($t_excerpt); ?>"</p>
                            
                                    <!-- Invisible full-area link (kept for SEO / fallback) -->
                                    <?php if ($t_link && $t_link !== '#'): ?>
                                    <a href="<?php echo esc_url($t_link); ?>" class="more-link" aria-label="Read more from <?php the_title_attribute(); ?>"></a>
                                    <?php endif; ?>
                            
                                </div>
                            </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Real Voices Section -->
        <?php
        $voices_query = get_transient('avp_front_page_voices_query');
        if (false === $voices_query) {
            $voices_query = new WP_Query([
                'post_type'              => 'video_testimonials',
                'posts_per_page'         => -1,
                'orderby'                => 'menu_order',
                'order'                  => 'ASC',
                'post_status'            => 'publish',
                'no_found_rows'          => true,
                'update_post_term_cache' => false,
            ]);
            set_transient('avp_front_page_voices_query', $voices_query, 12 * HOUR_IN_SECONDS);
        }

        $patient_voices = [];
        $doctor_voices  = [];
        $reel_voices    = [];

        $default_patient_voices = [
            [
                'title' => 'Sreedevi - Patient Story',
                'role'  => 'Salalah Branch',
                'url'   => 'https://www.youtube.com/shorts/gSg3Ged2pBE'
            ],
            [
                'title' => 'Panchakarma Treatment Review',
                'role'  => 'Sohar Branch',
                'url'   => 'https://www.youtube.com/shorts/y6120QOlsfU'
            ],
            [
                'title' => 'Yoga & Healing Testimonial',
                'role'  => 'Nizwa Branch',
                'url'   => 'https://www.youtube.com/shorts/ScMzIvxBSi4'
            ]
        ];

        $default_doctor_voices = [
            [
                'title' => 'Dr. Sreelakshmi Review',
                'role'  => 'Al Seeb Branch',
                'url'   => 'https://www.youtube.com/shorts/5p89mP-zR4c'
            ],
            [
                'title' => 'Ayurvedic Wellness Journey',
                'role'  => 'Muscat Branch',
                'url'   => 'https://www.youtube.com/shorts/lVj14X7L2U4'
            ]
        ];

        $default_reel_voices = [
            [
                'title' => 'CAC Highlights & Overview',
                'role'  => 'Oman',
                'url'   => 'https://www.youtube.com/shorts/5p89mP-zR4c'
            ]
        ];

        if ($voices_query->have_posts()) {
            // Prime post and meta caches for all associated doctors at once
            $doc_ids = [];
            foreach ($voices_query->posts as $v_post) {
                $t_type = get_post_meta($v_post->ID, 'video_target_type', true) ?: 'patient';
                $d_id   = get_post_meta($v_post->ID, 'associated_doctor', true);
                if ($t_type === 'doctor' && $d_id) {
                    $doc_ids[] = (int)$d_id;
                }
            }
            if (!empty($doc_ids)) {
                _prime_post_caches(array_unique($doc_ids), true, true);
            }

            while ($voices_query->have_posts()) {
                $voices_query->the_post();
                $vid_id = get_the_ID();
                $v_url   = get_post_meta($vid_id, 'video_url', true);
                
                $video_info = avp_get_video_provider_and_id($v_url);
                if (empty($video_info)) continue;

                $provider = $video_info['provider'];
                $video_id = $video_info['id'];

                $target_type = get_post_meta($vid_id, 'video_target_type', true) ?: 'patient';
                $v_title = get_the_title();
                $v_role  = get_post_meta($vid_id, 'patient_role', true);
                
                $doc_id = get_post_meta($vid_id, 'associated_doctor', true);
                if ($target_type === 'doctor' && $doc_id) {
                    $doc_post = get_post($doc_id);
                    if ($doc_post && $doc_post->post_status === 'publish') {
                        $v_title = $doc_post->post_title;
                        $v_role  = get_post_meta($doc_id, 'role', true) ?: 'Ayurvedic Doctor';
                    }
                }

                // Thumbnail logic
                $video_thumbnail = '';
                if (has_post_thumbnail($vid_id)) {
                    $video_thumbnail = wp_get_attachment_image_url(get_post_thumbnail_id($vid_id), 'full');
                } else {
                    if ($provider === 'youtube') {
                        $video_thumbnail = "https://img.youtube.com/vi/{$video_id}/maxresdefault.jpg";
                    } else {
                        // Fallback image for Instagram (e.g. CAC default placeholder)
                        $video_thumbnail = get_template_directory_uri() . '/images/doctor-placeholder.jpg';
                    }
                }

                $video_data = [
                    'title'      => $v_title,
                    'role'       => $v_role,
                    'youtube_id' => $video_id,
                    'provider'   => $provider,
                    'thumbnail'  => $video_thumbnail,
                    'url'        => $v_url,
                    'label'      => ($target_type === 'doctor') ? 'DOCTOR TALK' : (($target_type === 'reel') ? 'HEALTH TIP' : 'PATIENT TESTIMONIAL'),
                ];

                if ($target_type === 'doctor') {
                    $doctor_voices[] = $video_data;
                } elseif ($target_type === 'reel') {
                    $reel_voices[] = $video_data;
                } else {
                    $patient_voices[] = $video_data;
                }
            }
            wp_reset_postdata();
        }

        // Apply defaults if empty
        if (empty($patient_voices)) {
            foreach ($default_patient_voices as $fv) {
                $y_id = avp_get_youtube_id($fv['url']);
                if ($y_id) {
                    $patient_voices[] = [
                        'title'      => $fv['title'],
                        'role'       => $fv['role'],
                        'youtube_id' => $y_id,
                        'provider'   => 'youtube',
                        'thumbnail'  => "https://img.youtube.com/vi/{$y_id}/maxresdefault.jpg",
                        'url'        => $fv['url'],
                        'label'      => 'PATIENT TESTIMONIAL',
                    ];
                }
            }
        }
        if (empty($doctor_voices)) {
            foreach ($default_doctor_voices as $fv) {
                $y_id = avp_get_youtube_id($fv['url']);
                if ($y_id) {
                    $doctor_voices[] = [
                        'title'      => $fv['title'],
                        'role'       => $fv['role'],
                        'youtube_id' => $y_id,
                        'provider'   => 'youtube',
                        'thumbnail'  => "https://img.youtube.com/vi/{$y_id}/maxresdefault.jpg",
                        'url'        => $fv['url'],
                        'label'      => 'DOCTOR TALK',
                    ];
                }
            }
        }
        if (empty($reel_voices)) {
            foreach ($default_reel_voices as $fv) {
                $y_id = avp_get_youtube_id($fv['url']);
                if ($y_id) {
                    $reel_voices[] = [
                        'title'      => $fv['title'],
                        'role'       => $fv['role'],
                        'youtube_id' => $y_id,
                        'provider'   => 'youtube',
                        'thumbnail'  => "https://img.youtube.com/vi/{$y_id}/maxresdefault.jpg",
                        'url'        => $fv['url'],
                        'label'      => 'HEALTH TIP',
                    ];
                }
            }
        }
        ?>
        <section class="container-fluid mainContent real-voices-section" style="background-color: #F8F9FA; padding: 100px 0; overflow: hidden; position: relative;">
            <style>
            /* ── Real Voices Section Style Overrides ── */
            .real-voices-section {
                background-color: #F8F9FA !important;
                position: relative;
                padding: 100px 0;
                overflow: hidden;
            }

            .voices-bg-watermark {
                position: absolute;
                left: -120px;
                top: 5%;
                width: 500px;
                height: 500px;
                opacity: 0.8;
                pointer-events: none;
                z-index: 1;
            }

            .voices-title-block .sub-title {
                font-size: 20px;
                color: #4A90E2 !important; /* Light blue */
                font-weight: 500;
                text-transform: capitalize;
                display: block;
                margin-bottom: 8px;
                font-family: 'Outfit', sans-serif;
            }

            .voices-title-block .title {
                font-size: 38px;
                font-weight: 700;
                color: #1A365D !important; /* Deep dark blue */
                font-family: 'Outfit', sans-serif;
                margin: 0;
            }

            .real-voices-tabs {
                margin-top: 40px;
                padding-left: 0;
            }

            .real-voices-tabs .tab-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 15px 0;
                margin-bottom: 12px;
                cursor: pointer;
                font-size: 24px;
                font-weight: 500;
                color: #8E9A96 !important; /* Grey */
                transition: all 0.3s ease;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                max-width: 250px;
                font-family: 'Outfit', sans-serif;
            }

            .real-voices-tabs .tab-item .tab-arrow-btn {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 36px !important;
                height: 36px !important;
                min-width: 36px !important;
                border-radius: 50% !important;
                background-color: #8E9A96 !important; /* Grey background */
                color: #ffffff !important;
                transition: all 0.3s ease;
            }

            .real-voices-tabs .tab-item .tab-arrow-btn svg {
                width: 16px !important;
                height: 16px !important;
                display: block !important;
            }

            /* Active State */
            .real-voices-tabs .tab-item.active {
                color: #0f7143 !important; /* Theme highlight green */
                border-bottom-color: rgba(15, 113, 67, 0.3);
            }

            .real-voices-tabs .tab-item.active .tab-arrow-btn {
                background-color: #0f7143 !important; /* Theme highlight green background */
                transform: translateX(4px);
            }

            /* Right Column navigation buttons (matches testimonials style) */
            .real-voices-nav-btns {
                display: flex;
                gap: 12px;
            }

            .real-voices-nav-btn {
                width: 44px !important;
                height: 44px !important;
                min-width: 44px !important;
                border-radius: 50% !important;
                background: transparent !important;
                color: #666666 !important;
                border: 1px solid #dddddd !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer;
                box-shadow: none !important;
                transition: all 0.2s ease;
                padding: 0 !important;
            }

            .real-voices-nav-btn.real-voices-next {
                border-color: #2D6A4F !important;
                color: #2D6A4F !important;
            }

            .real-voices-nav-btn:hover {
                border-color: #2D6A4F !important;
                color: #2D6A4F !important;
                background: transparent !important;
            }

            .real-voices-nav-btn svg {
                width: 24px !important;
                height: 24px !important;
                display: block !important;
            }

            /* Cards styles inside Real Voices */
            .real-voices-video-card {
                position: relative;
                width: 100%;
                aspect-ratio: 9 / 16 !important;
                background-color: #000000;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                            box-shadow 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                cursor: pointer;
            }

            .real-voices-video-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 16px 36px rgba(15, 82, 186, 0.15);
            }

            .real-voices-video-card .video-thumbnail-container {
                position: relative;
                width: 100%;
                height: 100%;
                overflow: hidden;
            }

            .real-voices-video-card .video-thumbnail {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 0.5s ease;
            }

            .real-voices-video-card:hover .video-thumbnail {
                transform: scale(1.04);
            }

            .real-voices-video-card .video-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to bottom, rgba(0,0,0,0) 30%, rgba(0,0,0,0.92) 100%) !important;
                z-index: 1;
            }



            .real-voices-video-card .video-card-info {
                position: absolute !important;
                bottom: 20px !important;
                left: 20px !important;
                right: 20px !important;
                z-index: 3 !important;
                pointer-events: none !important;
                text-align: left !important;
            }

            .real-voices-video-card .video-card-quote {
                font-size: 18px !important;
                font-weight: 700 !important;
                color: #ffffff !important;
                margin: 0 0 8px 0 !important;
                line-height: 1.35 !important;
                text-shadow: 0 2px 4px rgba(0,0,0,0.6);
                font-family: 'Outfit', sans-serif !important;
                text-transform: none !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 3 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
            }

            .real-voices-video-card .video-card-name {
                font-size: 12px !important;
                font-weight: 600 !important;
                color: #cbd5e0 !important; /* Light slate/grey */
                text-transform: uppercase !important;
                letter-spacing: 1px !important;
                display: block !important;
                font-family: 'Outfit', sans-serif !important;
                opacity: 0.8 !important;
            }

            .real-voices-video-card iframe {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border: none;
                border-radius: 20px;
                z-index: 5;
                background-color: #000;
            }

            /* Hide sliders that are not active */
            .real-voices-slider-container {
                display: none;
                opacity: 0;
                transition: opacity 0.4s ease;
            }

            .real-voices-slider-container.active {
                display: block;
                opacity: 1;
            }
            </style>
            <div class="voices-bg-watermark">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                    <path d="M50 0 C45 25, 30 40, 0 50 C30 60, 45 75, 50 100 C55 75, 70 60, 100 50 C70 40, 55 25, 50 0 Z" fill="rgba(231, 111, 81, 0.04)" />
                    <path d="M50 10 C47 30, 35 43, 10 50 C35 57, 47 70, 50 90 C53 70, 65 57, 90 50 C65 43, 53 30, 50 10 Z" fill="rgba(231, 111, 81, 0.02)" />
                </svg>
            </div>
            
            <div class="container custom-container" style="position: relative; z-index: 2;">
                <div class="row align-items-center">
                    <!-- Left Side: Title and Tabs -->
                    <div class="col-12 col-lg-4 col-xl-3 voices-left-col">
                        <div class="voices-title-block">
                            <span class="sub-title">Real Voices</span>
                            <h2 class="title">That Matter</h2>
                        </div>
                        
                        <ul class="real-voices-tabs list-unstyled mt-5">
                            <li class="tab-item active" data-target="patients">
                                <span class="tab-text">Patients</span>
                                <span class="tab-arrow-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                            </li>
                            <li class="tab-item" data-target="doctors">
                                <span class="tab-text">Doctors</span>
                                <span class="tab-arrow-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                            </li>

                        </ul>
                    </div>
                    
                    <!-- Right Side: Sliders and Controls -->
                    <div class="col-12 col-lg-8 col-xl-9 voices-right-col mt-5 mt-lg-0">
                        <div class="d-flex justify-content-end mb-4">
                            <div class="real-voices-nav-btns">
                                <button class="real-voices-nav-btn real-voices-prev" aria-label="Previous">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>
                                <button class="real-voices-nav-btn real-voices-next" aria-label="Next">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Slider for Patients -->
                        <div class="real-voices-slider-container active" id="voices-slider-patients">
                            <div class="owl-carousel owl-theme real-voices-owl-slider">
                                <?php foreach ($patient_voices as $voice): ?>
                                <div class="slider-item">
                                    <div class="real-voices-video-card" data-video-id="<?php echo esc_attr($voice['youtube_id']); ?>" data-provider="<?php echo esc_attr($voice['provider']); ?>">
                                        <div class="video-thumbnail-container">
                                            <img src="<?php echo esc_url($voice['thumbnail']); ?>" class="video-thumbnail" alt="<?php echo esc_attr($voice['title']); ?>" loading="lazy" onerror="this.onerror=null; <?php if ($voice['provider'] === 'youtube'): ?>this.src='https://img.youtube.com/vi/<?php echo esc_attr($voice['youtube_id']); ?>/sddefault.jpg'; this.onerror=function(){ this.onerror=null; this.src='https://img.youtube.com/vi/<?php echo esc_attr($voice['youtube_id']); ?>/hqdefault.jpg'; };<?php endif; ?>">
                                            <div class="video-overlay"></div>
                                            <button class="play-btn-circle" aria-label="Play video">
                                                <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                                                    <path d="M8 5v14l11-7z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Slider for Doctors -->
                        <div class="real-voices-slider-container" id="voices-slider-doctors" style="display:none;">
                            <div class="owl-carousel owl-theme real-voices-owl-slider">
                                <?php foreach ($doctor_voices as $voice): ?>
                                <div class="slider-item">
                                    <div class="real-voices-video-card" data-video-id="<?php echo esc_attr($voice['youtube_id']); ?>" data-provider="<?php echo esc_attr($voice['provider']); ?>">
                                        <div class="video-thumbnail-container">
                                            <img src="<?php echo esc_url($voice['thumbnail']); ?>" class="video-thumbnail" alt="<?php echo esc_attr($voice['title']); ?>" loading="lazy" onerror="this.onerror=null; <?php if ($voice['provider'] === 'youtube'): ?>this.src='https://img.youtube.com/vi/<?php echo esc_attr($voice['youtube_id']); ?>/sddefault.jpg'; this.onerror=function(){ this.onerror=null; this.src='https://img.youtube.com/vi/<?php echo esc_attr($voice['youtube_id']); ?>/hqdefault.jpg'; };<?php endif; ?>">
                                            <div class="video-overlay"></div>
                                            <button class="play-btn-circle" aria-label="Play video">
                                                <svg viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                                                    <path d="M8 5v14l11-7z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        

                        
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials and Real Voices sliders init -->
        <script>
        window.addEventListener('load', function() {
            var $ = jQuery;
            
            // Written testimonials slider
            if ($('.testimonials-home-slider').length && !$('.testimonials-home-slider').hasClass('owl-loaded')) {
                var $slider = $('.testimonials-home-slider');
                $slider.owlCarousel({
                    loop:  $slider.children('.slider-item').length > 1,
                    margin: 24,
                    nav:   false,
                    dots:  false,
                    responsive: {
                        0:   { items: 1 },
                        768: { items: 1 },
                        992: { items: 2 }
                    }
                });
                $('.t-nav-prev').on('click', function() { $slider.trigger('prev.owl.carousel'); });
                $('.t-nav-next').on('click', function() { $slider.trigger('next.owl.carousel'); });
            }

            // Real Voices sliders initialization helper
            function initVoicesSlider($slider) {
                if ($slider.length && !$slider.hasClass('owl-loaded')) {
                    $slider.owlCarousel({
                        loop: $slider.children('.slider-item').length > 1,
                        margin: 24,
                        nav: false,
                        dots: false,
                        autoplay: false,
                        smartSpeed: 600,
                        responsive: {
                            0:    { items: 1, margin: 12 },
                            480:  { items: 2, margin: 16 },
                            768:  { items: 3, margin: 20 },
                            1024: { items: 4, margin: 24 }
                        }
                    });
                }
            }

            // Init Patients slider on load
            initVoicesSlider($('#voices-slider-patients .real-voices-owl-slider'));

            // Navigation buttons
            $('.real-voices-prev').on('click', function() {
                $('.real-voices-slider-container.active .real-voices-owl-slider').trigger('prev.owl.carousel');
            });
            $('.real-voices-next').on('click', function() {
                $('.real-voices-slider-container.active .real-voices-owl-slider').trigger('next.owl.carousel');
            });

            // Tabs Switching Click Handler
            $('.real-voices-tabs .tab-item').on('click', function() {
                var $tab = $(this);
                if ($tab.hasClass('active')) return;
                
                var target = $tab.data('target');
                
                // Active tab class
                $('.real-voices-tabs .tab-item').removeClass('active');
                $tab.addClass('active');
                
                // Show selected slider and hide others
                $('.real-voices-slider-container').removeClass('active').hide();
                var $activeContainer = $('#voices-slider-' + target);
                $activeContainer.addClass('active').show();
                
                // Init if needed
                var $slider = $activeContainer.find('.real-voices-owl-slider');
                initVoicesSlider($slider);
            });

            // Video Play Click Interaction
            $(document).on('click', '.real-voices-video-card', function() {
                var $card = $(this);
                var videoId = $card.data('video-id');
                if (!videoId) return;
                var provider = $card.data('provider') || 'youtube';
                
                var iframeHtml = '';
                if (provider === 'instagram') {
                    iframeHtml = '<iframe src="https://www.instagram.com/reel/' + encodeURIComponent(videoId) + '/embed" allowtransparency="true" allowfullscreen="true" frameborder="0" scrolling="no"></iframe>';
                } else {
                    iframeHtml = '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                }
                
                $card.find('.video-thumbnail-container').hide();
                $card.find('.video-card-info').hide();
                $card.append(iframeHtml);
            });
        });
        </script>
        <?php
    // ── CUSTOM ───────────────────────────────────────────────
    else: ?>
        <section class="container-fluid mainContent custom-section"<?php echo $inline_bg; ?>>
            <div class="container custom-container">
                <?php if ($subtitle || $title): ?>
                <div class="row">
                    <div class="col-12"><?php avp_render_section_title($subtitle, $title, ''); ?></div>
                </div>
                <?php endif; ?>
                <?php if ($content): ?>
                <div class="row">
                    <div class="col-12"><?php echo wpautop(wp_kses_post($content)); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    endif;

endwhile;
wp_reset_postdata();

echo '</main>';

$homepage_html = ob_get_clean();
set_transient('avp_homepage_html_cache', $homepage_html, 12 * HOUR_IN_SECONDS);
echo $homepage_html;

get_footer();


/**
 * ── HELPER: Section title block ──────────────────────────────
 */
function avp_render_section_title($subtitle, $title, $content, $extra_class = '') {
    if (!$subtitle && !$title && !$content) return;
    $cls = $extra_class ? ' ' . $extra_class : '';
    echo '<div class="section-title' . esc_attr($cls) . '">';
    echo '<div class="left-block">';
    if ($subtitle) echo '<span class="sub-title" data-aos="fade-up">' . esc_html($subtitle) . '</span>';
    if ($title)    echo '<h2 class="title" data-aos="fade-up">' . wp_kses_post($title) . '</h2>';
    echo '</div>';
    if ($content) {
        echo '<div class="right-block" data-aos="fade-up"><p>' . esc_html($content) . '</p></div>';
    }
    echo '</div>';
}

/**
 * ── HELPER: Owl carousel nav HTML ────────────────────────────
 */
function avp_owl_nav_html($theme_uri) {
    ob_start(); ?>
    <div class="owl-control-block">
        <div class="text-block">drag here</div>
        <div class="nav-loader"></div>
        <div class="owl-nav">
            <button type="button" role="presentation" class="owl-prev">
                <span class="nav-btn prev"><img src="<?php echo esc_url($theme_uri); ?>/images/owl-nav-prev.svg" class="svg"></span>
            </button>
            <button type="button" role="presentation" class="owl-next">
                <span class="nav-btn next"><img src="<?php echo esc_url($theme_uri); ?>/images/owl-nav-next.svg" class="svg"></span>
            </button>
        </div>
    </div>
    <?php return ob_get_clean();
}