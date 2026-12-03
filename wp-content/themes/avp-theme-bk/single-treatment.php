<?php
/**
 * Template: single-treatment.php
 * Individual treatment page — e.g. /treatments/abhyangam/
 */

// Buffer all output — prevents stray PHP notices/warnings appearing as
// broken HTML characters (e.g. ">) before the page header renders.
ob_start();

$path     = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path     = trim(str_ireplace('cacoman', '', $path), '/');
$segments = explode('/', $path);
$slug     = end($segments);

$treatment_posts = get_posts([
    'post_type'   => 'treatments',
    'name'        => $slug,
    'numberposts' => 1,
    'post_status' => 'publish',
]);

if (empty($treatment_posts)) {
    ob_end_clean();
    get_header();
    echo '<main><div class="container" style="padding:80px 0;text-align:center"><h2>Treatment not found.</h2></div></main>';
    get_footer();
    exit;
}

global $post;
$post = $treatment_posts[0];
setup_postdata($post);

$post_id        = $post->ID;
$title          = get_the_title();
$banner_image   = get_field('treatment_banner_image',   $post_id);
$banner_src     = esc_url($banner_image ?: get_template_directory_uri() . '/images/contact-page-title.jpg');
$main_image     = get_field('treatment_main_image',     $post_id);
$main_image_src = esc_url($main_image ?: get_template_directory_uri() . '/images/abhyangam-main.jpg');
// Build form action from current URL — avoids get_permalink() notices before get_header()
$form_action    = esc_url(home_url(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));
$highlight      = get_field('treatment_highlight',      $post_id);
$main_content   = get_field('treatment_main_content',   $post_id);
$benefits_title = get_field('treatment_benefits_title', $post_id);
$benefits_intro = get_field('treatment_benefits_intro', $post_id);
$benefits_content = get_field('treatment_benefits_content', $post_id);


ob_end_clean(); // discard any stray notices/warnings captured before this point
get_header();
?>

<!-- Main Content Start -->
<main>

    <!-- Page Header -->
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo $banner_src; ?>" alt="<?php echo esc_attr($title); ?>"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title page-title-styled">
                        <h1 class="title"><?php echo esc_html($title); ?></h1>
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
                            <li class="breadcrumb-item"><a href="<?php echo home_url('/'); ?>"><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="<?php echo home_url('/treatments/'); ?>">Treatments</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($title); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="container-fluid mainContent treatment-single-page-section">
        <div class="container custom-container">

            <div class="row sc-row-aln g-4">
                <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-img">
                    <div class="image-block">
                        <img src="<?php echo $main_image_src; ?>" alt="<?php echo esc_attr($title); ?>">
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-12 col-lg-7 col-content">
                    <div class="content-block">
                        <?php if ($highlight) : ?>
                            <h4><?php echo esc_html($highlight); ?></h4>
                        <?php endif; ?>
                        <?php if ($main_content) : ?>
                            <?php echo wp_kses_post($main_content); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($benefits_title || $benefits_content) : ?>
            <div class="row">
                <div class="col-12">
                    <div class="benifits-block">
                        <?php if ($benefits_title) : ?>
                            <h3><?php echo esc_html($benefits_title); ?></h3>
                        <?php endif; ?>
                        <?php if ($benefits_intro) : ?>
                            <p><?php echo esc_html($benefits_intro); ?></p>
                        <?php endif; ?>
                        <?php if ($benefits_content) : ?>
                            <?php echo wp_kses_post($benefits_content); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </section>

 <!-- Contact Form Section -->
    <section class="container-fluid mainContent contact-page-form-section">
        <div class="container custom-container">
            <div class="row">

                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-content">
                    <div class="form-content-block">
                        <h2 class="title">Let's <span>BEGIN</span> <br> YOUR <span>HEALING</span> JOURNEY</h2>
                        <p>Explore our holistic Ayurvedic therapies designed to restore balance and promote long-term wellness. Reach out today to begin your healing journey.</p>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-form">
                    <div class="contact-form">

                        <div id="treatment-form-response" style="display:none;"></div>

                        <form id="treatment-contact-form" method="post">
                            <?php wp_nonce_field('avp_contact_submit', 'avp_contact_nonce'); ?>
                            <input type="hidden" name="action" value="avp_treatment_contact">
                            <input type="hidden" name="source" value="<?php echo esc_attr($title); ?>">

                            <div class="row g-4">
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="first_name" id="t_first_name" class="form-control"
                                               placeholder="First Name*"
                                               value="<?php echo esc_attr($_POST['first_name'] ?? ''); ?>">
                                        <span class="field-error-msg" id="t_err-first_name"></span>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="last_name" id="t_last_name" class="form-control"
                                               placeholder="Last Name*"
                                               value="<?php echo esc_attr($_POST['last_name'] ?? ''); ?>">
                                        <span class="field-error-msg" id="t_err-last_name"></span>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="email" name="email_address" id="t_email_address" class="form-control"
                                               placeholder="Email Address*"
                                               value="<?php echo esc_attr($_POST['email_address'] ?? ''); ?>">
                                        <span class="field-error-msg" id="t_err-email_address"></span>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="tel" name="phone" id="t_phone" class="form-control"
                                               placeholder="Phone Number*"
                                               value="<?php echo esc_attr($_POST['phone'] ?? ''); ?>">
                                        <span class="field-error-msg" id="t_err-phone"></span>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <?php
                                        $treatment_options = get_posts([
                                            'post_type'      => 'treatments',
                                            'posts_per_page' => -1,
                                            'orderby'        => 'title',
                                            'order'          => 'ASC',
                                            'post_status'    => 'publish',
                                        ]);
                                        $selected_topic = sanitize_text_field($_POST['topic'] ?? $title);
                                        ?>
                                        <select class="form-select" name="topic" id="t_topic">
                                            <option value="" disabled>Treatments</option>
                                            <?php if (!empty($treatment_options)) : ?>
                                                <?php foreach ($treatment_options as $t) : ?>
                                                    <option value="<?php echo esc_attr($t->post_title); ?>"
                                                        <?php selected($selected_topic, $t->post_title); ?>>
                                                        <?php echo esc_html($t->post_title); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <option value="Abhyangam"   <?php selected($selected_topic, 'Abhyangam'); ?>>Abhyangam</option>
                                                <option value="Pizhichil"   <?php selected($selected_topic, 'Pizhichil'); ?>>Pizhichil</option>
                                                <option value="Shirodhara"  <?php selected($selected_topic, 'Shirodhara'); ?>>Shirodhara</option>
                                                <option value="Shirovasti"  <?php selected($selected_topic, 'Shirovasti'); ?>>Shirovasti</option>
                                                <option value="Elakizhi"    <?php selected($selected_topic, 'Elakizhi'); ?>>Elakizhi</option>
                                                <option value="Navarakizhi" <?php selected($selected_topic, 'Navarakizhi'); ?>>Navarakizhi</option>
                                                <option value="Kativasthi"  <?php selected($selected_topic, 'Kativasthi'); ?>>Kativasthi</option>
                                                <option value="Nasyam"      <?php selected($selected_topic, 'Nasyam'); ?>>Nasyam</option>
                                                <option value="Steam Bath"  <?php selected($selected_topic, 'Steam Bath'); ?>>Steam Bath</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- NEW: Branch select -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <?php
                                        $branch_options = get_terms([
                                            'taxonomy'   => 'branch',
                                            'hide_empty' => false,
                                            'orderby'    => 'term_order',
                                            'order'      => 'ASC',
                                        ]);
                                        ?>
                                        <select class="form-select" name="branch" id="t_branch">
                                            <option value="" disabled selected>Select Branch</option>
                                            <?php if (!empty($branch_options) && !is_wp_error($branch_options)) : ?>
                                                <?php foreach ($branch_options as $b) : ?>
                                                    <option value="<?php echo esc_attr($b->name); ?>">
                                                        <?php echo esc_html($b->name); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <span class="field-error-msg" id="t_err-branch"></span>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea name="message" id="t_message" class="form-control"
                                                  placeholder="Message / Project Brief*"><?php echo esc_textarea($_POST['message'] ?? ''); ?></textarea>
                                        <span class="field-error-msg" id="t_err-message"></span>
                                    </div>
                                </div>

                                <!-- CAPTCHA Section -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <div id="t_captcha" class="cf-turnstile" data-sitekey="<?php echo esc_attr(defined('CF_TURNSTILE_SITE_KEY') ? CF_TURNSTILE_SITE_KEY : '1x00000000000000000000AA'); ?>" data-callback="turnstileCallback" data-theme="light"></div>
                                        <span class="field-error-msg" id="t_err-t_captcha"></span>
                                    </div>
                                </div>
                                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

                                <div class="col-12">
                                    <div class="form-button">
                                        <button type="submit" id="t_submit_btn" class="site-btn btn-stroke">
                                            <span class="text">Send Message</span>
                                            <span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/images/btn-icon.svg" class="svg" alt="cta"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </form>

                    </div><!-- /.contact-form -->
                </div><!-- /.col-form -->

            </div>
        </div>
    </section>

    <!-- Related Therapies Slider -->
    <section class="container-fluid mainContent therapies-section" data-bg-color="#ffffff">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <div class="left-block">
                            <span class="sub-title">Therapies</span>
                            <h2 class="title">Our <span>Ayurvedic <br> Therapies</span></h2>
                        </div>
                        <div class="right-block">
                            <p>Our clinics provide authentic Kerala Ayurvedic therapies performed by trained therapists under medical supervision.</p>
                        </div>
                    </div>

                    <div class="slider-wrapper">
                        <div class="owl-carousel owl-theme therapies-slider">
                            <?php
                            $related = get_posts([
                                'post_type'      => 'treatments',
                                'posts_per_page' => 6,
                                'post_status'    => 'publish',
                                'post__not_in'   => [$post_id],
                                'orderby'        => 'menu_order',
                                'order'          => 'ASC',
                            ]);

                            foreach ($related as $rel) :
                                $rel_title      = get_the_title($rel->ID);
                                $rel_subtitle   = get_post_meta($rel->ID, 'treatment_description', true);
                                $rel_card_image = get_post_meta($rel->ID, 'treatment_card_image', true);
                                $rel_card_url   = $rel_card_image ? wp_get_attachment_url($rel_card_image) : '';
                                if (!$rel_card_url) {
                                    $rel_card_url = get_field('treatment_main_image', $rel->ID);
                                }
                                $rel_img_src   = $rel_card_url ? esc_url($rel_card_url) : get_template_directory_uri() . '/images/abhyanga.jpg';
                                $rel_link_slug = get_post_meta($rel->ID, 'treatment_link', true);
                                $rel_link      = $rel_link_slug ? home_url('/' . ltrim($rel_link_slug, '/') . '/') : '#';
                            ?>
                            <div class="slider-item">
                                <div class="therapies-card" data-bg-color="#F2F5F2">
                                    <div class="image-block">
                                        <img src="<?php echo $rel_img_src; ?>" alt="<?php echo esc_attr($rel_title); ?>">
                                    </div>
                                    <div class="content-block">
                                        <h4><?php echo esc_html($rel_title); ?></h4>
                                        <?php if ($rel_subtitle) : ?>
                                            <p><?php echo esc_html($rel_subtitle); ?></p>
                                        <?php endif; ?>
                                        <div class="button-group">
                                            <a class="details-btn" href="<?php echo esc_url($rel_link); ?>">Details View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; wp_reset_postdata(); ?>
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

<style>
.field-error-msg {
    color: #dc3545;
    font-size: 13px;
    margin-top: 4px;
    display: block;
    min-height: 18px;
}
.form-control.input-error,
.form-select.input-error {
    border-color: #dc3545 !important;
}
#treatment-form-response {
    padding: 14px 18px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 15px;
}
#treatment-form-response.alert-success {
    background: #e8f5e9;
    border: 1px solid #a5d6a7;
    color: #2e7d32;
}
#treatment-form-response.alert-danger {
    background: #fdecea;
    border: 1px solid #f5c6cb;
    color: #c62828;
}
</style>

<script>
(function () {
    var form    = document.getElementById('treatment-contact-form');
    var btn     = document.getElementById('t_submit_btn');
    var msgBox  = document.getElementById('treatment-form-response');
    var ajaxUrl = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
    var btnOrigHTML = btn.innerHTML;

    window.turnstileCallback = function(token) {
        var captchaEl = document.getElementById('t_captcha');
        var errEl = document.getElementById('t_err-t_captcha');
        if (captchaEl) captchaEl.classList.remove('input-error');
        if (errEl) errEl.textContent = '';
    };

    var rules = {
        t_first_name: function (v) {
            if (!v.trim()) return 'First name is required.';
            if (v.trim().length < 2) return 'Please enter a valid name.';
            return '';
        },
        t_last_name: function (v) {
            if (!v.trim()) return 'Last name is required.';
            if (v.trim().length < 2) return 'Please enter a valid name.';
            return '';
        },
        t_email_address: function (v) {
            if (!v.trim()) return 'Email address is required.';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim())) return 'Please enter a valid email address.';
            return '';
        },
        t_phone: function (v) {
            if (!v.trim()) return 'Phone number is required.';
            if (!/^\+?[\d\s\-]{7,15}$/.test(v.trim())) return 'Please enter a valid phone number.';
            return '';
        },
        t_branch: function (v) {                              // ← NEW
        if (!v.trim()) return 'Please select a branch.';
        return '';
         },
        t_message: function (v) {
            if (!v.trim()) return 'Message is required.';
            if (v.trim().length < 5) return 'Message is too short.';
            return '';
        },
        t_captcha: function (v) {
            var response = form.querySelector('[name="cf-turnstile-response"]').value;
            if (!response) return 'Please complete the security check.';
            return '';
        },
    };

    function showError(id, msg) {
        var field = document.getElementById(id);
        var errEl = document.getElementById('t_err-' + id);
        if (field) field.classList.add('input-error');
        if (errEl) errEl.textContent = msg;
    }

    function clearError(id) {
        var field = document.getElementById(id);
        var errEl = document.getElementById('t_err-' + id);
        if (field) field.classList.remove('input-error');
        if (errEl) errEl.textContent = '';
    }

    function validateField(id) {
        if (!rules[id]) return true;
        var field = document.getElementById(id);
        var err;
        if (id === 't_captcha') {
            err = rules[id]('');
        } else {
            if (!field) return true;
            err = rules[id](field.value);
        }
        if (err) { showError(id, err); return false; }
        clearError(id);
        return true;
    }

    function validateAll() {
        var valid = true;
        Object.keys(rules).forEach(function (id) {
            if (!validateField(id)) valid = false;
        });
        return valid;
    }

    Object.keys(rules).forEach(function (id) {
        var field = document.getElementById(id);
        if (!field) return;
        field.addEventListener('blur', function () { validateField(id); });
        field.addEventListener('input', function () {
            if (this.classList.contains('input-error')) validateField(id);
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!validateAll()) {
            var firstErr = form.querySelector('.input-error');
            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        var formData = new FormData(form);
        var firstName = document.getElementById('t_first_name').value.trim();

        msgBox.className = 'alert alert-success';
        msgBox.innerHTML = 'Thank you, <strong>' + firstName + '</strong>! We\'ll be in touch shortly.';
        msgBox.style.display = 'block';
        form.style.display = 'none';

        fetch(ajaxUrl, {
            method: 'POST',
            body: formData,
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data.success) {
                form.style.display = 'block';
                msgBox.className = 'alert alert-danger';
                msgBox.innerHTML = data.data.message;
                if (typeof turnstile !== 'undefined') {
                    turnstile.reset();
                }
            }
        })
        .catch(function () {
            if (typeof turnstile !== 'undefined') {
                turnstile.reset();
            }
        });
    });

})();
</script>

<?php wp_reset_postdata(); get_footer(); ?>