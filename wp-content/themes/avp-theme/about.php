<?php include 'header.php'; ?>

<!-- Main Content Start  -->

<main>



    <?php

    // ── Page-level ACF fields ────────────────────────────────

    $about_page    = get_page_by_path('about');

    $about_page_id = $about_page ? $about_page->ID : null;



    $banner_image = $about_page_id ? get_field('about_banner_image', $about_page_id)   : '';

    $page_title   = $about_page_id ? get_field('about_page_title',   $about_page_id)   : 'About Us';



    // Kept only as a FALLBACK for the Why Choose section in case no

    // dynamic "Why Choose" about_section post has been created yet.

    $why_bg       = $about_page_id ? get_field('about_why_bg',        $about_page_id)   : '';

    $why_title    = $about_page_id ? get_field('about_why_title',     $about_page_id)   : '';

    $why_list_raw = $about_page_id ? get_field('about_why_list',      $about_page_id)   : '';

    $counters     = [];

    if ($about_page_id) {

        for ($i = 1; $i <= 4; $i++) {

            $num   = get_field("about_counter_{$i}_num",   $about_page_id);

            $label = get_field("about_counter_{$i}_label", $about_page_id);

            if ($num || $label) {

                $counters[] = ['num' => $num, 'label' => $label];

            }

        }

    }



    $banner_src = $banner_image ?: 'images/about-page-title.jpg';

    $page_title = $page_title   ?: 'About Coimbatore<br> Ayurvedic Centre';

    ?>



    <!-- ── Page Header ──────────────────────────────────── -->

    <section class="container-fluid page-header">

        <div class="bg-img"><img src="<?php echo esc_url($banner_src); ?>" alt="page title"></div>

        <div class="custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="page-title page-title-styled">

                        <h1 class="title"><?php echo wp_kses($page_title, ['br' => [], 'span' => ['class' => [], 'style' => []]]); ?></h1>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ── Breadcrumb ───────────────────────────────────── -->

    <section class="container-fluid page-navigation">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb">

                            <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house"></i></a></li>

                            <li class="breadcrumb-item active" aria-current="page">About Us</li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <?php

    // ── Fetch all about sections ordered by menu_order ───────

    $sections = get_posts([

        'post_type'      => 'about_section',

        'posts_per_page' => -1,

        'orderby'        => 'menu_order',

        'order'          => 'ASC',

        'post_status'    => 'publish',

    ]);



    // Tracks whether a dynamic "Why Choose" section was rendered from

    // the loop below. If none exists, we fall back to the legacy

    // page-level block at the bottom so the page never breaks.

    $why_choose_rendered = false;



    foreach ($sections as $section) :

        $layout         = get_post_meta($section->ID, 'about_layout',         true) ?: 'text_image';

        $bg_color       = get_post_meta($section->ID, 'about_bg_color',       true) ?: '#ffffff';

        $subtitle       = get_post_meta($section->ID, 'about_subtitle',       true);

        $sec_title      = get_post_meta($section->ID, 'about_title',          true);

        $content        = get_post_meta($section->ID, 'about_content',        true);

        $image_id       = get_post_meta($section->ID, 'about_image',          true);

        $image_url      = $image_id ? wp_get_attachment_url($image_id) : '';

        $image_position = get_post_meta($section->ID, 'about_image_position', true) ?: 'left';

        $list_raw       = get_post_meta($section->ID, 'about_list_items',     true);

        $list_items     = $list_raw ? json_decode($list_raw, true) : [];

        if (!is_array($list_items)) $list_items = [];

        $title_2 = get_post_meta($section->ID, 'about_title_2', true);

        $content_2 = get_post_meta($section->ID, 'about_content_2', true);



        // ── Layout: Why Choose (now order-controlled, rendered inline) ──

        if ($layout === 'why_choose') :

            $why_choose_rendered = true;



            $wc_bg    = $image_url ?: 'images/bg-02.jpg';

            $wc_title = $sec_title ?: 'Why Choose Coimbatore <span>Ayurvedic Centre</span>';



            $wc_bullets = !empty($list_items)

                ? wp_list_pluck($list_items, 'text')

                : [

                    'Established Ayurvedic Centre Since 2008',

                    'Over 10 Lakh Patients Successfully Treated',

                    'Only Authorized Distributor of AVP Medicines in Oman',

                    'Access to 400+ Classical Ayurvedic Formulations',

                    'Experienced Ayurvedic Doctors and Therapists',

                    'Personalized Treatment Plans Based on Ayurvedic Diagnosis',

                ];



            $counters_raw_section = get_post_meta($section->ID, 'about_counters', true);

            $wc_counters = $counters_raw_section ? json_decode($counters_raw_section, true) : [];

            if (!is_array($wc_counters)) $wc_counters = [];

            if (empty($wc_counters)) {

                $wc_counters = [

                    ['num' => '800 <span>+</span>',  'label' => 'Therapies'],

                    ['num' => '1000 <span>+</span>', 'label' => 'Patients'],

                    ['num' => '3500 <span>+</span>', 'label' => 'Treatments'],

                    ['num' => '05 <span>+</span>',   'label' => 'Branches'],

                ];

            }

    ?>

    <section class="container-fluid mainContent why-choose-section">

        <div class="bg-img"><img src="<?php echo esc_url($wc_bg); ?>" alt="why bg"></div>

        <div class="container custom-container">

            <div class="row">

                <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-why-content">

                    <div class="content-block">

                        <h2 class="title" data-aos="fade-up">

                            <?php echo wp_kses($wc_title, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?>

                        </h2>

                        <ul>

                            <?php foreach ($wc_bullets as $bullet) : ?>

                                <li data-aos="fade-up"><?php echo esc_html($bullet); ?></li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-why-details">

                    <div class="contenr-block">

                        <?php foreach ($wc_counters as $counter) : ?>

                            <div class="counter-item" data-aos="fade-up">

                                <h4><?php echo wp_kses($counter['num'], ['span' => []]); ?></h4>

                                <p><?php echo esc_html($counter['label']); ?></p>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <?php

        // ── Layout: Full Width Text ──────────────────────────

        elseif ($layout === 'full_text') :

    ?>

    <section class="container-fluid mainContent about-center-content-section"

             data-bg-color="<?php echo esc_attr($bg_color); ?>"

             style="background-color:<?php echo esc_attr($bg_color); ?>">

        <div class="container custom-container">

            <div class="row">

                <div class="col-12">

                    <div class="content-block">

                        <?php if ($subtitle) : ?>

                            <span class="sub-title" data-aos="fade-up"><?php echo esc_html($subtitle); ?></span>

                        <?php endif; ?>

                        <?php if ($sec_title) : ?>

                            <h2 class="title" data-aos="fade-up"><?php echo wp_kses($sec_title, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?></h2>

                        <?php endif; ?>

                        <?php if ($content) : ?>

                            <div data-aos="fade-up"><?php echo wp_kses_post(wpautop($content)); ?></div>

                        <?php endif; ?>

                        <?php if (!empty($list_items)) : ?>

                            <ul>

                                <?php foreach ($list_items as $li) : ?>

                                    <li data-aos="fade-up">

                                        <?php if (!empty($li['link'])) : ?>

                                            <a href="<?php echo esc_url($li['link']); ?>"><?php echo esc_html($li['text']); ?></a>

                                        <?php else : ?>

                                            <?php echo esc_html($li['text']); ?>

                                        <?php endif; ?>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php

        // ── Layout: Vision & Mission (2 titles + image) ──────

        elseif ($layout === 'vision_mission') :

            $row_class = ($image_position === 'right') ? 'about-row row-rv' : 'about-row';

?>

        <section class="container-fluid mainContent about-page-content-section mission-vission"

                data-bg-color="<?php echo esc_attr($bg_color); ?>"

                style="background-color:<?php echo esc_attr($bg_color); ?>">

            <div class="container custom-container">

                <div class="row <?php echo esc_attr($row_class); ?>">



                    <?php if ($image_url) : ?>

                    <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-about-image" data-aos="fade-up">

                        <div class="image-block">

                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($section->post_title); ?>">

                        </div>

                    </div>

                    <?php endif; ?>



                    <div class="col-12 col-sm-12 col-md-12 <?php echo $image_url ? 'col-lg-7' : 'col-lg-12'; ?> col-about-content">

                        <div class="about-content">



                            <?php if ($sec_title) : ?>

                                <h2 class="title" data-aos="fade-up"><?php echo wp_kses($sec_title, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?></h2>

                            <?php endif; ?>

                            <?php if ($content) : ?>

                                <div data-aos="fade-up"><?php echo wp_kses_post(wpautop($content)); ?></div>

                            <?php endif; ?>



                            <?php if ($title_2) : ?>

                                <h2 class="title" data-aos="fade-up" style="margin-top:30px;"><?php echo wp_kses($title_2, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?></h2>

                            <?php endif; ?>

                            <?php if ($content_2) : ?>

                                <div data-aos="fade-up"><?php echo wp_kses_post(wpautop($content_2)); ?></div>

                            <?php endif; ?>

                            <?php if (!empty($list_items)) : ?>

                                <ul>

                                    <?php foreach ($list_items as $li) : ?>

                                        <li data-aos="fade-up">

                                            <?php if (!empty($li['link'])) : ?>

                                                <a href="<?php echo esc_url($li['link']); ?>"><?php echo esc_html($li['text']); ?></a>

                                            <?php else : ?>

                                                <?php echo esc_html($li['text']); ?>

                                            <?php endif; ?>

                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            <?php endif; ?>



                        </div>

                    </div>



                </div>

            </div>

        </section>

        <?php

    

        // ── Layout: Image + Text ─────────────────────────────

        else :

            // row-rv class flips image to right on desktop

            $row_class = ($image_position === 'right') ? 'about-row row-rv' : 'about-row';



            // Pick section class: first section gets the intro class

            static $section_index = 0;

            $sec_class = ($section_index === 0)

                ? 'about-page-section-indro'

                : 'about-page-content-section';

            $section_index++;

    ?>

    <section class="container-fluid mainContent <?php echo esc_attr($sec_class); ?>"

             data-bg-color="<?php echo esc_attr($bg_color); ?>"

             style="background-color:<?php echo esc_attr($bg_color); ?>">

        <div class="container custom-container">

            <div class="row <?php echo esc_attr($row_class); ?>">



                <?php if ($image_url) : ?>

                <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-about-image" data-aos="fade-up">

                    <div class="image-block">

                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($section->post_title); ?>">

                    </div>

                </div>

                <?php endif; ?>



                <div class="col-12 col-sm-12 col-md-12 <?php echo $image_url ? 'col-lg-7' : 'col-lg-12'; ?> col-about-content">

                    <div class="about-content">

                        <?php if ($subtitle) : ?>

                            <span class="sub-title" data-aos="fade-up"><?php echo esc_html($subtitle); ?></span>

                        <?php endif; ?>

                        <?php if ($sec_title) : ?>

                            <h2 class="title" data-aos="fade-up"><?php echo wp_kses($sec_title, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?></h2>

                        <?php endif; ?>

                        <?php if ($content) : ?>

                            <div data-aos="fade-up"><?php echo wp_kses_post(wpautop($content)); ?></div>

                        <?php endif; ?>

                        <?php if (!empty($list_items)) : ?>

                            <ul>

                                <?php foreach ($list_items as $li) : ?>

                                    <li data-aos="fade-up">

                                        <?php if (!empty($li['link'])) : ?>

                                            <a href="<?php echo esc_url($li['link']); ?>"><?php echo esc_html($li['text']); ?></a>

                                        <?php else : ?>

                                            <?php echo esc_html($li['text']); ?>

                                        <?php endif; ?>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php endif; ?>

                    </div>

                </div>



            </div>

        </div>

    </section>

    <?php endif; // end layout check ?>



    <?php endforeach; // end sections loop ?>





    <?php

    // ── Legacy fallback: only renders if no "Why Choose" about_section

    //    post exists yet. Once you create one (Layout = Why Choose),

    //    this block is skipped entirely and the dynamic one above is used.

    if (!$why_choose_rendered) :



        $why_bg_src   = $why_bg    ?: 'images/bg-02.jpg';

        $why_title    = $why_title ?: 'Why Choose Coimbatore <span>Ayurvedic Centre</span>';

        $why_bullets  = $why_list_raw

            ? array_filter(array_map('trim', explode("\n", $why_list_raw)))

            : [

                'Established Ayurvedic Centre Since 2008',

                'Over 10 Lakh Patients Successfully Treated',

                'Only Authorized Distributor of AVP Medicines in Oman',

                'Access to 400+ Classical Ayurvedic Formulations',

                'Experienced Ayurvedic Doctors and Therapists',

                'Personalized Treatment Plans Based on Ayurvedic Diagnosis',

            ];



        $default_counters = [

            ['num' => '800 <span>+</span>',  'label' => 'Therapies'],

            ['num' => '1000 <span>+</span>', 'label' => 'Patients'],

            ['num' => '3500 <span>+</span>', 'label' => 'Treatments'],

            ['num' => '05 <span>+</span>',   'label' => 'Branches'],

        ];

        $display_counters = !empty($counters) ? $counters : $default_counters;

    ?>

    <section class="container-fluid mainContent why-choose-section">

        <div class="bg-img"><img src="<?php echo esc_url($why_bg_src); ?>" alt="why bg"></div>

        <div class="container custom-container">

            <div class="row">

                <div class="col-12 col-sm-12 col-md-12 col-lg-8 col-why-content">

                    <div class="content-block">

                        <h2 class="title" data-aos="fade-up">

                            <?php echo wp_kses($why_title, ['span' => ['class' => [], 'style' => []], 'br' => []]); ?>

                        </h2>

                        <ul>

                            <?php foreach ($why_bullets as $bullet) : ?>

                                <li data-aos="fade-up"><?php echo esc_html($bullet); ?></li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-why-details">

                    <div class="contenr-block">

                        <?php foreach ($display_counters as $counter) : ?>

                            <div class="counter-item" data-aos="fade-up">

                                <h4><?php echo wp_kses($counter['num'], ['span' => []]); ?></h4>

                                <p><?php echo esc_html($counter['label']); ?></p>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <?php endif; ?>



</main>

<!-- Main Content End  -->

<?php include 'footer.php'; ?>