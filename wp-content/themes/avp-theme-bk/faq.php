<?php include 'header.php'; ?>
<!-- Main Content Start -->
<main>

    <!-- Page Header -->
    <?php
    $faq_page_id    = avp_page_id('faq');
    $faq_banner_id  = $faq_page_id ? get_post_meta($faq_page_id, 'faq_page_banner_image', true) : '';
    $faq_banner_img = $faq_banner_id ? wp_get_attachment_url($faq_banner_id) : get_template_directory_uri() . '/images/contact-page-title.jpg';
    $faq_page_title = ($faq_page_id ? get_post_meta($faq_page_id, 'faq_page_title', true) : '') ?: 'Frequently Asked Questions (FAQ)';
    ?>
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo esc_url($faq_banner_img); ?>" alt="FAQ"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title">
                        <h1 class="title"><?php echo esc_html($faq_page_title); ?></h1>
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
                            <li class="breadcrumb-item active" aria-current="page">FAQ</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion -->
    <section class="container-fluid mainContent faq-page-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="accordion-block p-0">
                        <div class="accordion" id="pageAccordion-01">
                            <?php
                            $faq_query = new WP_Query([
                                'post_type'      => 'faq',
                                'posts_per_page' => -1,
                                'orderby'        => 'menu_order',
                                'order'          => 'ASC',
                                'post_status'    => 'publish',
                            ]);

                            if ($faq_query->have_posts()) :
                                $i = 1;
                                while ($faq_query->have_posts()) :
                                    $faq_query->the_post();
                                    $answer  = get_post_meta(get_the_ID(), 'faq_answer', true);
                                    $is_first = ($i === 1);
                            ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-faq-<?php echo $i; ?>">
                                    <button class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse-faq-<?php echo $i; ?>"
                                            aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                            aria-controls="collapse-faq-<?php echo $i; ?>">
                                        <?php the_title(); ?>
                                    </button>
                                </h2>
                                <div id="collapse-faq-<?php echo $i; ?>"
                                     class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                                     aria-labelledby="heading-faq-<?php echo $i; ?>"
                                     data-bs-parent="#pageAccordion-01">
                                    <div class="accordion-body">
                                        <p><?php echo wp_kses_post($answer); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php
                                    $i++;
                                endwhile;
                                wp_reset_postdata();
                            else :
                            ?>
                            <p>No FAQ items found.</p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Slider -->
    <section class="container-fluid mainContent testimonials-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <div class="left-block">
                            <span class="sub-title">Testimonials</span>
                            <h2 class="title">Hear From <span>Those</span> <br><span>Who've</span> Been <span>Here</span></h2>
                        </div>
                        <div class="right-block">
                            <p>For the ill, Coimbatore Ayurvedic Centre is a place of healing. For those seeking relief from the demands of a busy lifestyle, it is a sanctuary for the rejuvenation of body, mind, and spirit.</p>
                        </div>
                    </div>
                    <div class="slider-wrapper">
                        <div class="owl-carousel owl-theme testimonials-slider">
                            <?php
                            $testimonials_query = new WP_Query([
                                'post_type'      => 'testimonials',
                                'posts_per_page' => -1,
                                'orderby'        => 'menu_order',
                                'order'          => 'ASC',
                                'post_status'    => 'publish',
                            ]);

                            if ($testimonials_query->have_posts()) :
                                while ($testimonials_query->have_posts()) :
                                    $testimonials_query->the_post();
                                    $t_image   = get_post_meta(get_the_ID(), 'testimonial_image', true);
                                    $t_img_url = $t_image ? wp_get_attachment_url($t_image) : get_template_directory_uri() . '/images/ava.webp';
                                    $t_excerpt = get_post_meta(get_the_ID(), 'testimonial_excerpt', true);
                                    $t_link    = get_post_meta(get_the_ID(), 'testimonial_link', true) ?: '#';
                                    $t_rating     = get_post_meta(get_the_ID(), 'testimonial_rating',    true) ?: 5;
                                    $t_google_url = get_post_meta(get_the_ID(), 'testimonial_google_url', true) ?: '';
                                    $t_full       = get_post_meta(get_the_ID(), 'testimonial_full',       true) ?: $t_excerpt;
                                                                ?>
                              <!-- changed today 26-06 --> 
                            
<div class="slider-item">
    <div class="testimonials-home-card"
     data-modal="true"
     data-img="<?php echo esc_attr($t_img_url); ?>"
     data-name="<?php the_title_attribute(); ?>"
     data-role="<?php echo esc_attr(get_post_meta(get_the_ID(), 'testimonial_role', true)); ?>"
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
            <img src="<?php echo esc_url($t_img_url); ?>" alt="<?php the_title_attribute(); ?>">
            <div class="t-card-header-info">
                <h4><?php the_title(); ?></h4>
                <?php
                $t_role = get_post_meta(get_the_ID(), 'testimonial_role', true);
                if ($t_role): ?>
                    <span class="t-role" style="font-size:11px;text-transform:capitalize;margin-top:1px;line-height:1.2;">
                        <i class="fa-solid fa-location-dot" style="font-size:10px;"></i>
                        <?php echo esc_html(ucwords(strtolower($t_role))); ?> Branch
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
                            else :
                                // Fallback static slides
                                $fallback = [
                                    ['img' => 'testimonials-01.jpg'],
                                    ['img' => 'testimonials-02.jpg'],
                                    ['img' => 'testimonials-03.jpg'],
                                ];
                                foreach ($fallback as $fb) :
                            ?>
                            <div class="slider-item">
                                <div class="testimonials-card">
                                    <div class="image-block">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/<?php echo $fb['img']; ?>" alt="testimonials">
                                    </div>
                                    <div class="content-block">
                                        <h4>ശരിയായ ചികിത്സയിൽ കാഴ്ച് തിരിച്ചു കിട്ടി..</h4>
                                        <p>ദൃഷ്ടി സംബന്ധമായ പ്രശ്നങ്ങൾ മൂലം ചികിത്സ തേടിയ രോഗിക്ക്...</p>
                                    </div>
                                    <a href="#" class="more-link"></a>
                                </div>
                            </div>
                            <?php
                                endforeach;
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