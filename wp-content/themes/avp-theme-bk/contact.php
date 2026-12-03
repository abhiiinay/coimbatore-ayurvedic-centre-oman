<?php get_header(); ?>

<!-- Main Content Start -->
<main>

    <!-- Page Header -->
<section class="container-fluid page-header">
    <?php
    $contact_page = get_page_by_path('contact-us');
    $banner = $contact_page ? get_post_meta($contact_page->ID, 'contact_banner_image', true) : '';
    $banner = $banner ? wp_get_attachment_url($banner) : '';
    $banner = $banner ?: get_template_directory_uri() . '/images/contact-page-title.jpg';
    ?>
    <div class="bg-img"><img src="<?php echo esc_url($banner); ?>" alt="Contact"></div>
    <div class="custom-container">
        <div class="row">
            <div class="col-12">
                <div class="page-title page-title-styled">
                    <h1 class="title">Contact</h1>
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
                            <li class="breadcrumb-item active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Branches Section -->
    <section id="branches-section" class="container-fluid mainContent contact-page-branches-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title text-center">
                        <span class="sub-title">Branches</span>
                        <h2 class="title">Our <span>Presence</span> <br>in <span>Oman</span></h2>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <?php
                $branches = get_terms([
                    'taxonomy'   => 'branch',
                    'hide_empty' => false,
                    'orderby'    => 'term_order',
                    'order'      => 'ASC',
                ]);
                if (!empty($branches) && !is_wp_error($branches)) :
                    foreach ($branches as $branch) :
                        $phone      = get_field('branch_phone',          'branch_' . $branch->term_id);
                        $email      = get_field('branch_email',          'branch_' . $branch->term_id);
                        $address    = get_field('branch_address',        'branch_' . $branch->term_id);
                        $directions = get_field('branch_directions_url', 'branch_' . $branch->term_id);
                        $term_link  = get_term_link($branch);
                ?>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-branches">
                    <div class="branches-card">
                        <h4><?php echo esc_html($branch->name); ?></h4>
                        <ul>
                            <?php if ($address) : ?>
                            <li class="address"><?php echo nl2br(esc_html($address)); ?></li>
                            <?php endif; ?>
                            <?php if ($phone) : ?>
                            <li class="call"><?php echo esc_html($phone); ?></li>
                            <?php endif; ?>
                            <?php if ($email) : ?>
                            <li class="email">
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                            </li>
                            <?php endif; ?>
                        </ul>
                        <a href="<?php echo esc_url($directions ?: $term_link); ?>" class="get-location-btn"
                           <?php echo $directions ? 'target="_blank" rel="noopener"' : ''; ?>>
                            <span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/images/location-icon.svg" alt=""></span>
                            <span class="text">Get Directions</span>
                        </a>
                    </div>
                </div>
                <?php
                    endforeach;
                else :
                    $fallback_branches = [
                        ['name' => 'Al Seeb (Principal Office)', 'address' => "Al Seeb\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Al-Seeb,\nSultanate of Oman", 'phone' => '(0968) 24421010, 24422246', 'email' => 'cacseeb@gmail.com', 'link' => home_url('/al-seeb/')],
                        ['name' => 'Ruwi', 'address' => "Ruwi\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Ruwi,\nSultanate of Oman", 'phone' => '(0968) 24787629, 24787639, 24787649', 'email' => 'cacmuscat@gmail.com', 'link' => '#'],
                        ['name' => 'Al Ghubra', 'address' => "Al Ghubra\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Al ghubrah,\nSultanate of Oman", 'phone' => '(0968) 24490102, 24490103', 'email' => 'cacgubrah@gmail.com', 'link' => '#'],
                        ['name' => 'Barka', 'address' => "Barka\nCoimbatore Ayurvedic Centre LLC\nPB No. 765, PC: 121 Barka,\nSultanate of Oman", 'phone' => '(0968) 91752004, 92123862', 'email' => 'cacbarka2019@gmail.com', 'link' => '#'],
                        ['name' => 'Mabella', 'address' => "Mabella\nCoimbatore Ayurvedic Centre LLC\nOppo. Nesto Hypermarket Mabella, PB No. 765,\nPC: 121 Mabella, Sultanate of Oman", 'phone' => '(0968) 24463080, 95290123, 94777952', 'email' => 'cacmabella@gmail.com', 'link' => '#'],
                    ];
                    foreach ($fallback_branches as $fb) :
                ?>
                <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-branches">
                    <div class="branches-card">
                        <h4><?php echo esc_html($fb['name']); ?></h4>
                        <ul>
                            <li class="address"><?php echo nl2br(esc_html($fb['address'])); ?></li>
                            <li class="call"><?php echo esc_html($fb['phone']); ?></li>
                            <li class="email"><a href="mailto:<?php echo esc_attr($fb['email']); ?>"><?php echo esc_html($fb['email']); ?></a></li>
                        </ul>
                        <a href="<?php echo esc_url($fb['link']); ?>" class="get-location-btn">
                            <span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/images/location-icon.svg" alt=""></span>
                            <span class="text">Get Directions</span>
                        </a>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="container-fluid mainContent contact-page-form-section">
        <div class="container custom-container">
            <div class="row">

                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-content">
                    <div class="form-content-block">
                        <h2 class="title">Let's <span>GET</span> IN <br>  <span>TOUCH</span></h2>
                        <p>Have a question or need assistance? Fill out the form below, and our team will get back to you as soon as possible.</p>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-form">
                    <div class="contact-form">

                        <div id="contact-form-response" style="display:none;"></div>

                        <form id="contact-ajax-form" method="post">
                            <?php wp_nonce_field('avp_contact_submit', 'avp_contact_nonce'); ?>
                            <input type="hidden" name="action" value="avp_contact_ajax">

                            <div class="row g-4">
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name*">
                                        <span class="field-error-msg" id="err-first_name"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name*">
                                        <span class="field-error-msg" id="err-last_name"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="email_address" id="email_address" class="form-control" placeholder="Email Address*">
                                        <span class="field-error-msg" id="err-email_address"></span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number*">
                                        <span class="field-error-msg" id="err-phone"></span>
                                    </div>
                                </div>

                                <!-- Branch select -->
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
                                        <select class="form-select" name="branch" id="branch">
                                            <option value="" disabled selected>Select Branch</option>
                                            <?php if (!empty($branch_options) && !is_wp_error($branch_options)) : ?>
                                                <?php foreach ($branch_options as $b) : ?>
                                                    <option value="<?php echo esc_attr($b->name); ?>">
                                                        <?php echo esc_html($b->name); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <span class="field-error-msg" id="err-branch"></span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea name="message" id="message" class="form-control" placeholder="Message / Project Brief*"></textarea>
                                        <span class="field-error-msg" id="err-message"></span>
                                    </div>
                                </div>

                                <!-- CAPTCHA Section -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <div id="contact_captcha" class="cf-turnstile" data-sitekey="<?php echo esc_attr(defined('CF_TURNSTILE_SITE_KEY') ? CF_TURNSTILE_SITE_KEY : '1x00000000000000000000AA'); ?>" data-callback="turnstileCallback" data-theme="light" ></div>
                                        <span class="field-error-msg" id="err-contact_captcha"></span>
                                    </div>
                                </div>
                                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

                                <div class="col-12">
                                    <div class="form-button">
                                        <button type="submit" id="contact-submit-btn" class="site-btn btn-stroke">
                                            <span class="text">Send Message</span>
                                            <span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/images/btn-icon.svg" class="svg" alt="cta"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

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
#contact-form-response {
    padding: 14px 18px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 15px;
}
#contact-form-response.success {
    background: #e8f5e9;
    border: 1px solid #a5d6a7;
    color: #2e7d32;
}
#contact-form-response.error {
    background: #fdecea;
    border: 1px solid #f5c6cb;
    color: #c62828;
}
</style>

<script>
(function() {
    var form    = document.getElementById('contact-ajax-form');
    var btn     = document.getElementById('contact-submit-btn');
    var msgBox  = document.getElementById('contact-form-response');
    var ajaxUrl = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';

    window.turnstileCallback = function(token) {
        var captchaEl = document.getElementById('contact_captcha');
        var errEl = document.getElementById('err-contact_captcha');
        if (captchaEl) captchaEl.classList.remove('input-error');
        if (errEl) errEl.textContent = '';
    };

    // ── Validation rules ────────────────────────────────────
    var rules = {
        first_name: function(v) {
            if (!v.trim()) return 'First name is required.';
            if (v.trim().length < 2) return 'Please enter a valid name.';
            return '';
        },
        last_name: function(v) {
            if (!v.trim()) return 'Last name is required.';
            if (v.trim().length < 2) return 'Please enter a valid name.';
            return '';
        },
        email_address: function(v) {
            if (!v.trim()) return 'Email address is required.';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim())) return 'Please enter a valid email address.';
            return '';
        },
        phone: function(v) {
            if (!v.trim()) return 'Phone number is required.';
            if (!/^\+?[\d\s\-]{7,15}$/.test(v.trim())) return 'Please enter a valid phone number.';
            return '';
        },
        branch: function(v) {
            if (!v.trim()) return 'Please select a branch.';
            return '';
        },
        message: function(v) {
            if (!v.trim()) return 'Message is required.';
            if (v.trim().length < 5) return 'Message is too short.';
            return '';
        },
        contact_captcha: function(v) {
            var response = form.querySelector('[name="cf-turnstile-response"]').value;
            if (!response) return 'Please complete the security check.';
            return '';
        },
    };

    function showError(id, msg) {
        var field  = document.getElementById(id);
        var errEl  = document.getElementById('err-' + id);
        if (field) field.classList.add('input-error');
        if (errEl) errEl.textContent = msg;
    }

    function clearError(id) {
        var field = document.getElementById(id);
        var errEl = document.getElementById('err-' + id);
        if (field) field.classList.remove('input-error');
        if (errEl) errEl.textContent = '';
    }

    function validateField(id) {
        if (!rules[id]) return true;
        var field = document.getElementById(id);
        var err;
        if (id === 'contact_captcha') {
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
        Object.keys(rules).forEach(function(id) {
            if (!validateField(id)) valid = false;
        });
        return valid;
    }

    // ── Live validation on blur ──────────────────────────────
    Object.keys(rules).forEach(function(id) {
        var field = document.getElementById(id);
        if (!field) return;
        field.addEventListener('blur', function() { validateField(id); });
        field.addEventListener('input', function() {
            if (this.classList.contains('input-error')) validateField(id);
        });
    });

    // ── Form submit ──────────────────────────────────────────
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (!validateAll()) {
            var firstErr = form.querySelector('.input-error');
            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // ── Capture form data BEFORE hiding the form ─────────
        var formData = new FormData(form);

        // ── Show success instantly ────────────────────────────
        var firstName = document.getElementById('first_name').value.trim();
        msgBox.className = 'success';
        msgBox.innerHTML = 'Thank you, <strong>' + firstName + '</strong>! We\'ll be in touch shortly.';
        msgBox.style.display = 'block';
        form.style.display = 'none';

        // ── Send to server in background ──────────────────────
        // User already sees success — this saves to DB and sends mail
        fetch(ajaxUrl, {
            method: 'POST',
            body: formData,
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            // If server returns an error (e.g. validation fail)
            // show the form again with the error message
            if (!data.success) {
                form.style.display = 'block';
                msgBox.className = 'error';
                msgBox.innerHTML = data.data.message;
                if (typeof turnstile !== 'undefined') {
                    turnstile.reset();
                }
            }
        })
        .catch(function() {
            // Network error — form data was already captured
            // silently fail, user already got their confirmation
            if (typeof turnstile !== 'undefined') {
                turnstile.reset();
            }
        });
    });

})();
</script>

<?php get_footer(); ?>