<?php
/**
 * Template Name: Appointment Page
 * Template: Appointment Request Page
 * Slug: /appointment
 */

include 'header.php';

$pre_doctor = isset($_GET['doctor']) ? sanitize_text_field(urldecode($_GET['doctor'])) : '';
$pre_branch = isset($_GET['branch']) ? sanitize_text_field(urldecode($_GET['branch'])) : '';
$pre_bid    = isset($_GET['bid'])    ? absint($_GET['bid']) : 0;

// ── Fetch branches from the 'branch' taxonomy (linked to doctors CPT) ──
$branch_terms = get_terms([
    'taxonomy'   => 'branch',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);


?>

<!-- Main Content Start -->
<main>

    <!-- Page Header -->
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo get_template_directory_uri(); ?>/images/contact-page-title.jpg" alt="page title"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title">
                        <h1 class="title">Book an Appointment</h1>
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
                            <li class="breadcrumb-item active" aria-current="page">Request an Appointment</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <section class="container-fluid mainContent contact-page-form-section appointment-form">
        <div class="container custom-container">
            <div class="row">

                <!-- Left: Intro Text -->
                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-content">
                    <div class="form-content-block">
                        <h2 class="title">Let's <span>consult</span> with <br> a <span>Doctor</span></h2>
                        <p>Please check the branch page to view the doctors' OP days and timings before selecting the appointment date.</p>
                        <p>This is a request form only. The final appointment confirmation will be provided by our team.</p>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-form">
                    <div class="contact-form">

                        <!-- Success / error messages -->
                        <div id="appt-message" class="appt-message" style="display:none;" role="alert"></div>

                        <form id="appointment-form" novalidate>
                            <?php wp_nonce_field('avp_appointment_request', 'appt_nonce'); ?>
                            <input type="hidden" name="action" value="avp_submit_appointment">

                            <div class="row g-4">

                                <!-- Full Name -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_name">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" id="appt_name" name="appt_name"
                                               class="form-control" placeholder="Full Name" required>
                                        <div class="field-error" id="err-appt_name"></div>
                                    </div>
                                </div>

                                <!-- OP Number -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_op_number">OP Number</label>
                                        <input type="text" id="appt_op_number" name="appt_op_number"
                                               class="form-control" placeholder="OP Number (if existing patient)">
                                    </div>
                                </div>

                                <!-- Age -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_age">Age <span class="text-danger">*</span></label>
                                        <input type="number" id="appt_age" name="appt_age"
                                               class="form-control" placeholder="Age"
                                               min="1" max="120" required>
                                        <div class="field-error" id="err-appt_age"></div>
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_phone">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" id="appt_phone" name="appt_phone"
                                               class="form-control" placeholder="Phone Number" required>
                                        <div class="field-error" id="err-appt_phone"></div>
                                    </div>
                                </div>

                                <!-- Branch (from 'branch' taxonomy on doctors CPT) -->
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_branch">Select Branch <span class="text-danger">*</span></label>
                                        <select class="form-select" id="appt_branch" name="appt_branch" required>
                                            <option value="" disabled selected hidden>Select Branch</option>
                                            <?php if (!is_wp_error($branch_terms) && !empty($branch_terms)) : ?>
                                                <?php foreach ($branch_terms as $term) : ?>
    <option value="<?php echo esc_attr($term->term_id); ?>" data-name="<?php echo esc_attr($term->name); ?>" <?php selected($pre_bid, $term->term_id); ?>><?php echo esc_html($term->name); ?></option>
<?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <div class="field-error" id="err-appt_branch"></div>
                                    </div>
                                </div>

                                <!-- Doctor (filtered by branch via AJAX) -->
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_doctor">Select Doctor <span class="text-danger">*</span></label>
                                        <select class="form-select" id="appt_doctor" name="appt_doctor" required
        <?php echo $pre_bid ? '' : 'disabled'; ?>>
    <option value="" disabled selected hidden>
        <?php echo $pre_bid ? 'Loading...' : 'Select Branch First'; ?>
    </option>
</select>
                                        <div class="field-error" id="err-appt_doctor"></div>
                                    </div>
                                </div>

                                <!-- Appointment Date -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_date">Appointment Request Date <span class="text-danger">*</span></label>
                                        <input type="date" id="appt_date" name="appt_date"
                                               class="form-control" required
                                               min="<?php echo esc_attr(date('Y-m-d', strtotime('+1 day'))); ?>">
                                        <div class="field-error" id="err-appt_date"></div>
                                    </div>
                                </div>

                                <!-- Preferred Time -->
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="form-group">
                                        <label for="appt_time">Preferred Time <span class="text-danger">*</span></label>
                                        <select class="form-select" id="appt_time" name="appt_time" required>
                                            <option value="" disabled selected hidden>Select Time</option>
                                            <option value="Morning (8am – 12pm)">Morning (8am – 12pm)</option>
                                            <option value="Afternoon (12pm – 4pm)">Afternoon (12pm – 4pm)</option>
                                            <option value="Evening (4pm – 8pm)">Evening (4pm – 8pm)</option>
                                        </select>
                                        <div class="field-error" id="err-appt_time"></div>
                                    </div>
                                </div>

                                <!-- Message / Notes (optional) -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="appt_message">Additional Notes</label>
                                        <textarea id="appt_message" name="appt_message"
                                                  class="form-control" rows="3"
                                                  placeholder="Any specific concerns or notes for the doctor (optional)"></textarea>
                                    </div>
                                </div>

                                <!-- CAPTCHA Section -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <div id="appt_captcha" class="cf-turnstile" data-sitekey="<?php echo esc_attr(defined('CF_TURNSTILE_SITE_KEY') ? CF_TURNSTILE_SITE_KEY : '1x00000000000000000000AA'); ?>" data-callback="turnstileCallback" data-theme="light"></div>
                                        <div class="field-error" id="err-appt_captcha"></div>
                                    </div>
                                </div>
                                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

                                <!-- Submit -->
                                <div class="col-12">
                                    <div class="form-button">
                                        <button type="submit" id="appt-submit-btn" class="site-btn btn-stroke">
                                            <span class="text">Book Consultation</span>
                                            <span class="icon">
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/btn-icon.svg"
                                                     class="svg" alt="cta">
                                            </span>
                                        </button>
                                    </div>
                                </div>

                            </div><!-- /.row -->
                        </form>
                    </div><!-- /.contact-form -->
                </div><!-- /.col-form -->

            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>

</main>
<!-- Main Content End -->

<style>
/* ── Success / Error Banner ── */
.appt-message {
    padding: 14px 18px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 500;
}
.appt-message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.appt-message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ── Inline field validation ── */
.form-control.is-invalid,
.form-select.is-invalid {
    border-color: #dc3545;
}
.form-control.is-valid,
.form-select.is-valid {
    border-color: #28a745;
}
.field-error {
    display: none;
    color: #dc3545;
    font-size: 0.8rem;
    margin-top: 4px;
}
.field-error.visible {
    display: block;
}

/* ── Submit disabled state ── */
#appt-submit-btn:disabled {
    opacity: 0.65;
    pointer-events: none;
}

footer.theme-footer .cta-block .icon {
    background: #ffffff;
    border-radius: 10px;
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 10px;
}

footer.theme-footer .cta-block .icon img {
    width: 28px;
    height: 28px;
    display: block;
    filter: brightness(0) saturate(100%) invert(39%) sepia(85%) saturate(400%) hue-rotate(100deg) brightness(90%);
}
</style>



<?php include 'footer.php'; ?>