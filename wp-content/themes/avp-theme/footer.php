<?php
/**
 * footer.php — Dynamic Footer
 * Pulls all content from the footer_section CPT.
 */

$theme_uri = get_template_directory_uri();

// ── Pull the single published footer section ──────────────────
$ftr = get_posts([
    'post_type'      => 'footer_section',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);

$f = !empty($ftr) ? $ftr[0] : null;
$fid = $f ? $f->ID : 0;

// ── Meta values ───────────────────────────────────────────────
$cta_title      = $fid ? get_post_meta($fid, 'ftr_cta_title',      true) : 'Begin Your Journey to <span>Natural Healing</span>';
$cta_desc       = $fid ? get_post_meta($fid, 'ftr_cta_desc',       true) : 'Discover the power of authentic Ayurveda and experience holistic wellness.';
$cta_btn_text   = $fid ? get_post_meta($fid, 'ftr_cta_btn_text',   true) : 'Book an Appointment';
$cta_btn_link   = $fid ? get_post_meta($fid, 'ftr_cta_btn_link',   true) : '/contact';

$tagline        = $fid ? get_post_meta($fid, 'ftr_tagline',        true) : 'Find Your <span>Nature.</span>';
$tagline_desc   = $fid ? get_post_meta($fid, 'ftr_tagline_desc',   true) : 'Talk to our friendly experts to build a health plan that fits your body and soul perfectly.';
$call_label     = $fid ? get_post_meta($fid, 'ftr_call_label',     true) : 'Call Us Directly';
$call_number    = $fid ? get_post_meta($fid, 'ftr_call_number',    true) : '';

$address        = $fid ? get_post_meta($fid, 'ftr_address',        true) : '';
$directions_url = $fid ? get_post_meta($fid, 'ftr_directions_url', true) : '#';

$fb_url         = $fid ? get_post_meta($fid, 'ftr_fb',             true) : '#';
$tw_url         = $fid ? get_post_meta($fid, 'ftr_tw',             true) : '#';
$li_url         = $fid ? get_post_meta($fid, 'ftr_li',             true) : '#';
$ig_url         = $fid ? get_post_meta($fid, 'ftr_ig',             true) : '#';

$copyright      = $fid ? get_post_meta($fid, 'ftr_copyright',      true) : '© ' . date('Y') . ', All rights reserved.';
$terms_url      = $fid ? get_post_meta($fid, 'ftr_terms_url',      true) : '#';
$privacy_url    = $fid ? get_post_meta($fid, 'ftr_privacy_url',    true) : '#';

// Quick links — stored as JSON array of {label, url}
$quick_links_raw = $fid ? get_post_meta($fid, 'ftr_quick_links', true) : '';
$quick_links     = ($quick_links_raw && is_string($quick_links_raw)) ? json_decode($quick_links_raw, true) : [];
if (!is_array($quick_links)) $quick_links = [];

// Fallback quick links if none saved
if (empty($quick_links)) {
    $quick_links = [
        ['label' => 'Home',              'url' => '/'],
        ['label' => 'About Us',          'url' => '/about'],
        ['label' => 'Doctors',           'url' => '/doctors'],
        ['label' => 'Specialities',      'url' => '/specialities'],
        ['label' => 'Treatments',        'url' => '/treatments'],
        ['label' => 'Wellness Programs', 'url' => '/wellness-programs'],
        ['label' => 'Contact Us',        'url' => '/contact'],
    ];
}
?>
<!-- Footer Start -->
<footer class="theme-footer">
    <div class="bg-img">
        <img src="<?php echo $theme_uri; ?>/images/footer.webp" alt="">
        <div class="bg-overlay"></div>
    </div>
    <div class="container custom-container">

        <!-- CTA Strip -->
        <div class="row">
            <div class="col-12">
                <div class="footer-top">
                    <div class="content-block">
                        <h2 class="title"><?php echo wp_kses_post($cta_title); ?></h2>
                        <?php if ($cta_desc): ?>
                            <p><?php echo esc_html($cta_desc); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="cta-block">
                        <a href="<?php echo esc_url(home_url($cta_btn_link)); ?>" class="site-btn btn-fill">
                            <span class="text"><?php echo esc_html($cta_btn_text); ?></span>
                            <span class="icon"><img src="<?php echo $theme_uri; ?>/images/cta-call-icon.svg" class="svg" alt="cta"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row"><div class="col-12"><div class="line-sp"></div></div></div>

        <!-- Footer Body -->
        <div class="row">

            <!-- About / Call block -->
            <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-footer-about">
                <div class="footer-content-block">
                    <h2 class="title"><?php echo wp_kses_post($tagline); ?></h2>
                    <?php if ($tagline_desc): ?>
                        <p><?php echo esc_html($tagline_desc); ?></p>
                    <?php endif; ?>
                    <?php if ($call_number): ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/\s/', '', $call_number)); ?>" class="cta-block">
                        <div class="icon">
                            <svg width="15" height="18" viewBox="0 0 15 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.7512 0.419296L3.8953 0.104893C4.52204 -0.0677828 5.19613 -0.0262151 5.7918 0.22184C6.38746 0.469895 6.864 0.907491 7.13248 1.45297L8.01678 3.24981C8.24762 3.719 8.3119 4.24245 8.20061 4.74671C8.08931 5.25097 7.80802 5.71074 7.3962 6.06152L5.93055 7.30928C5.88773 7.34573 5.86061 7.39498 5.85408 7.44812C5.81094 7.80372 6.07466 8.49613 6.68347 9.45904C7.12464 10.1586 7.52561 10.6504 7.8658 10.9254C8.10403 11.1179 8.23442 11.1591 8.2903 11.1448L10.2608 10.5939C10.799 10.4435 11.3751 10.4508 11.9086 10.6146C12.442 10.7785 12.9059 11.0907 13.2353 11.5076L14.4902 13.0984C14.8722 13.5821 15.0492 14.176 14.9882 14.7698C14.9273 15.3637 14.6326 15.9172 14.1588 16.3275L13.2892 17.0799C12.8282 17.4788 12.262 17.7618 11.6457 17.9014C11.0295 18.0409 10.3841 18.0323 9.77262 17.8762C7.07268 17.1874 4.65214 15.1057 2.48356 11.6742C0.313019 8.23815 -0.44971 5.27865 0.254197 2.79478C0.412209 2.23614 0.725055 1.72411 1.16258 1.30804C1.60011 0.89197 2.14659 0.585887 2.7512 0.419296ZM3.17668 1.70647C2.81384 1.80617 2.48522 1.98958 2.22249 2.23904C1.95977 2.48849 1.77181 2.79557 1.67672 3.13068C1.08653 5.21953 1.76201 7.84314 3.75804 11.0024C5.75212 14.1572 7.89815 16.0033 10.1697 16.5828C10.5366 16.6763 10.9238 16.6814 11.2935 16.5976C11.6632 16.5138 12.0029 16.3439 12.2794 16.1045L13.148 15.3521C13.3635 15.1656 13.4976 14.9139 13.5254 14.6439C13.5532 14.3739 13.4727 14.1039 13.299 13.884L12.0441 12.294C11.8944 12.1043 11.6834 11.9622 11.4408 11.8877C11.1981 11.8131 10.936 11.8099 10.6912 11.8784L8.71578 12.4311C7.56875 12.7428 6.52857 11.8999 5.41095 10.1308C4.65607 8.93951 4.30509 8.01691 4.39333 7.29943C4.43842 6.9268 4.62861 6.58284 4.92763 6.32666L6.39328 5.0789C6.58039 4.91937 6.70814 4.71031 6.7586 4.48107C6.80906 4.25183 6.77971 4.01391 6.67465 3.80069L5.79134 2.00385C5.66928 1.7559 5.45265 1.557 5.18188 1.44426C4.9111 1.33152 4.60468 1.31265 4.3198 1.39117L3.17668 1.70647Z" fill="#19462D"/>
                            </svg>
                        </div>
                        <div class="text-block">
                            <span class="label-title"><?php echo esc_html($call_label); ?></span>
                            <span class="number"><?php echo esc_html($call_number); ?></span>
                        </div>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Links + Contact + Social -->
            <div class="col-12 col-sm-12 col-md-12 col-lg-7 col-footer-links">
                <div class="footer-details-block">

                    <!-- Quick Links -->
                    <div class="footer-links">
                        <h4>Main Links</h4>
                        <ul>
                            <?php foreach ($quick_links as $ql): ?>
                            <li>
                                <a href="<?php echo esc_url(home_url($ql['url'] ?? '#')); ?>">
                                    <?php echo esc_html($ql['label'] ?? ''); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="footer-contact">
                        <h4>Contact Us</h4>
                        <?php if ($address): ?>
                            <p><?php echo nl2br(esc_html($address)); ?></p>
                        <?php endif; ?>
                        <?php if ($directions_url && $directions_url !== '#'): ?>
                        <a href="<?php echo esc_url(home_url('/contact-us#branches-section')); ?>" class="get-location-btn">
                            <span class="icon">
                                <svg width="16" height="19" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.30379 16.882C8.16715 16.9813 8.03979 17.0713 7.92341 17.152C7.79925 17.0706 7.66155 16.9768 7.51221 16.8712C6.80811 16.3726 5.89493 15.6408 4.99561 14.7281C3.15095 12.8558 1.6 10.4659 1.6 7.91667C1.6 4.41886 4.46538 1.58333 8 1.58333C11.5346 1.58333 14.4 4.41886 14.4 7.91667C14.4 10.4386 12.7807 12.8216 10.8686 14.7137C9.94091 15.6318 9.00736 16.3716 8.30379 16.882ZM16 7.91667C16 14.25 8 19 8 19C7.6 19 0 14.25 0 7.91667C0 3.54441 3.58172 0 8 0C12.4182 0 16 3.54441 16 7.91667ZM9.6 7.91667C9.6 8.79109 8.88363 9.5 8 9.5C7.11637 9.5 6.4 8.79109 6.4 7.91667C6.4 7.04221 7.11637 6.33333 8 6.33333C8.88363 6.33333 9.6 7.04221 9.6 7.91667ZM11.2 7.91667C11.2 9.66562 9.76736 11.0833 8 11.0833C6.23264 11.0833 4.8 9.66562 4.8 7.91667C4.8 6.16777 6.23264 4.75 8 4.75C9.76736 4.75 11.2 6.16777 11.2 7.91667Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <span class="text">Get Directions</span>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- Social Links -->
                    <div class="footer-social-links">
                        <h4>Follow Us</h4>
                        <ul>
                            <?php if ($fb_url && $fb_url !== '#'): ?>
                            <li><a href="<?php echo esc_url($fb_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <?php endif; ?>
                            <?php if ($tw_url && $tw_url !== '#'): ?>
                            <li><a href="<?php echo esc_url($tw_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a></li>
                            <?php endif; ?>
                            <?php if ($li_url && $li_url !== '#'): ?>
                            <li><a href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            <?php endif; ?>
                            <?php if ($ig_url && $ig_url !== '#'): ?>
                            <li><a href="<?php echo esc_url($ig_url); ?>" target="_blank" rel="noopener"><i class="fa-brands fa-instagram"></i></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="row"><div class="col-12"><div class="line-sp line-sp-btm"></div></div></div>

        <!-- Copyright -->
        <div class="row copy-row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-copy">
                <div class="copy-block">
                    <p><?php echo wp_kses_post($copyright); ?></p>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 col-other-links">
                <div class="other-links">
                    <ul>
                        <li><a href="<?php echo esc_url($terms_url); ?>">Terms &amp; Conditions</a></li>
                        <li><a href="<?php echo esc_url($privacy_url); ?>">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</footer>
<!-- Footer End -->
<!-- For Gallery -->

<?php wp_footer(); ?>

<!-- ── Floating Action Buttons: Translate (right-center) + WhatsApp (bottom-right) ── -->

<!-- Custom Language Toggle button (drives the hidden Google Website Translator widget) -->
<button type="button" id="avp-lang-toggle" class="avp-float-btn avp-translate-btn notranslate" translate="no" aria-label="Toggle site language">
    <span class="icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="2" y1="12" x2="22" y2="12"></line>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
        </svg>
    </span>
    <span class="text notranslate" translate="no" id="avp-lang-toggle-text">Arabic</span>
</button>

<!-- Google Website Translator (kept in DOM but visually hidden — driven by the button above) -->
<div id="google_translate_element" class="avp-gt-hidden"></div>

<!-- WhatsApp -->
<a href="https://api.whatsapp.com/send?phone=+968 9547 0577"
   target="_blank" rel="noopener" class="avp-float-btn avp-whatsapp-btn" aria-label="Chat on WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="26" height="26" fill="#fff">
        <path d="M16 .396C7.163.396 0 7.559 0 16.396c0 2.845.75 5.634 2.173 8.086L.06 31.396l7.104-2.075A15.9 15.9 0 0016 32.396c8.837 0 16-7.163 16-16s-7.163-16-16-16zm0 29.09c-2.51 0-4.955-.674-7.087-1.951l-.508-.302-4.214 1.231 1.257-4.104-.331-.53A13.06 13.06 0 012.9 16.396c0-7.223 5.877-13.1 13.1-13.1s13.1 5.877 13.1 13.1-5.877 13.09-13.1 13.09zm7.19-9.804c-.393-.197-2.324-1.146-2.685-1.277-.36-.132-.622-.197-.884.197-.262.393-1.015 1.277-1.245 1.539-.229.262-.458.295-.851.098-.393-.197-1.66-.612-3.161-1.951-1.168-1.042-1.957-2.328-2.186-2.721-.229-.393-.024-.605.172-.801.177-.176.393-.459.59-.688.196-.229.262-.393.393-.655.131-.262.065-.492-.033-.688-.098-.197-.884-2.13-1.211-2.916-.319-.766-.643-.662-.884-.674-.229-.01-.491-.012-.753-.012s-.688.098-1.048.492c-.36.393-1.375 1.343-1.375 3.276s1.408 3.801 1.605 4.063c.196.262 2.766 4.222 6.7 5.921.936.404 1.667.646 2.238.827.94.299 1.796.257 2.472.156.754-.113 2.324-.95 2.652-1.868.328-.918.328-1.704.229-1.868-.098-.164-.36-.262-.753-.459z"/>
    </svg>
</a>

<style>
.avp-float-btn {
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: transform 0.2s ease;
    cursor: pointer;
    border: none;
    z-index: 99999;
}
.avp-float-btn:hover {
    transform: scale(1.05);
}

/* Translate toggle — pinned to the right edge, vertically centered */
.avp-translate-btn {
    position: fixed;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    transform-origin: right center;
    background: #1a7a4c;
    border-radius: 30px 0 0 30px;
    padding: 10px 18px;
    min-width: 60px;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: inherit;
}
.avp-translate-btn:hover {
    transform: translateY(-50%) scale(1.05);
}
.avp-translate-btn .icon {
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}
.avp-translate-btn .text {
    color: #fff;
    font-weight: 600;
    font-size: 13px;
    white-space: nowrap;
}

/* Keep the real Google Translate widget in the DOM (so it still works) but fully hidden from view */
.avp-gt-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0 0 0 0);
    white-space: nowrap;
}

/* WhatsApp — pinned to the bottom-right corner */
.avp-whatsapp-btn {
    position: fixed;
    right: 20px;
    bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #25D366;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    text-decoration: none;
}

/* Hide Google's default top translate banner that pushes page down.
   Google tags every element it injects (banner, tooltip, redesigned toolbar, etc.)
   with the "skiptranslate" class — that has stayed stable across its UI redesigns,
   so we target that directly rather than relying on a specific iframe/class name. */
html body { top: 0 !important; position: static !important; }
html { top: 0 !important; }
body > .skiptranslate,
html > .skiptranslate,
iframe.skiptranslate,
.goog-te-banner-frame,
#goog-gt-tt,
.goog-tooltip {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
    width: 0 !important;
}

/* ── Tablets (all screen sizes up to 1366px & touch devices): Lock floating icons in place ── */
@media (max-width: 1366px), (hover: none), (pointer: coarse) {
    .avp-float-btn {
        transition: none !important;
    }
    .avp-float-btn:hover,
    .avp-float-btn:active,
    .avp-float-btn:focus {
        transform: none !important;
    }
    .avp-translate-btn {
        position: fixed !important;
        right: 0 !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        transform-origin: right center !important;
        transition: none !important;
    }
    .avp-translate-btn:hover,
    .avp-translate-btn:active,
    .avp-translate-btn:focus {
        transform: translateY(-50%) !important;
    }
    .avp-whatsapp-btn {
        position: fixed !important;
        right: 20px !important;
        bottom: 30px !important;
        transform: none !important;
        transition: none !important;
    }
    .avp-whatsapp-btn:hover,
    .avp-whatsapp-btn:active,
    .avp-whatsapp-btn:focus {
        transform: none !important;
    }
}

@media (max-width: 576px) {
    .avp-translate-btn { padding: 8px 14px; }
    .avp-whatsapp-btn { right: 14px !important; bottom: 16px !important; width: 50px; height: 50px; }
}
</style>

<!-- Google Website Translator init -->
<script type="text/javascript">
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'ar',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Custom language toggle logic -->
<script type="text/javascript">
(function () {
    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : '';
    }

    function isCurrentlyArabic() {
        var c = getCookie('googtrans');
        return c.indexOf('/ar') !== -1;
    }

    function clearGoogTransCookie() {
        var expire = 'expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        document.cookie = 'googtrans=; ' + expire;
        document.cookie = 'googtrans=; ' + expire + ' domain=.' + location.hostname + ';';
        document.cookie = 'googtrans=; ' + expire + ' domain=' + location.hostname + ';';
    }

    function setGoogTransCookie(lang) {
        var value = '/en/' + lang;
        document.cookie = 'googtrans=' + value + '; path=/;';
        document.cookie = 'googtrans=' + value + '; domain=.' + location.hostname + '; path=/;';
    }

    function updateToggleLabel() {
        var labelEl = document.getElementById('avp-lang-toggle-text');
        if (!labelEl) return;
        // Show the language the user can switch TO
        labelEl.textContent = isCurrentlyArabic() ? 'English' : 'Arabic';
    }

    function handleToggleClick() {
        if (isCurrentlyArabic()) {
            clearGoogTransCookie();
        } else {
            setGoogTransCookie('ar');
        }
        location.reload();
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateToggleLabel();
        var btn = document.getElementById('avp-lang-toggle');
        if (btn) {
            btn.addEventListener('click', handleToggleClick);
        }
    });
})();
</script>

<!-- Force-hide Google's translate banner + body-push. Google tags every element it
     injects with the stable "skiptranslate" class (regardless of banner redesign/version),
     so we hide anything carrying that class that lives outside our own hidden widget div. -->
<script type="text/javascript">
(function () {
    function forceHideBanner() {
        // Anything Google injects at top level carries "skiptranslate" — hide all of it
        // except our own intentionally-hidden #google_translate_element (already clipped via CSS).
        var candidates = document.querySelectorAll('.skiptranslate, iframe[src*="translate.google"], #goog-gt-tt, .goog-tooltip, .goog-te-banner-frame');
        for (var i = 0; i < candidates.length; i++) {
            var el = candidates[i];
            if (el.id === 'google_translate_element' || (el.closest && el.closest('#google_translate_element'))) {
                continue; // leave our own hidden widget container alone
            }
            el.style.setProperty('display', 'none', 'important');
            el.style.setProperty('visibility', 'hidden', 'important');
            el.style.setProperty('height', '0', 'important');
            el.style.setProperty('width', '0', 'important');
        }
        document.documentElement.style.setProperty('top', '0px', 'important');
        document.body.style.setProperty('top', '0px', 'important');
        document.body.style.setProperty('position', 'static', 'important');
        document.documentElement.style.setProperty('margin-top', '0px', 'important');
    }

    // Run immediately, then keep watching indefinitely — Google can re-inject/re-show
    // its banner on subsequent translation events, not just on initial page load.
    forceHideBanner();

    var observer = new MutationObserver(forceHideBanner);
    observer.observe(document.documentElement, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class', 'src'] });

    // Frequent short-term polling to close any timing gaps right after load
    var tries = 0;
    var poll = setInterval(function () {
        forceHideBanner();
        tries++;
        if (tries > 40) clearInterval(poll); // ~12s of polling, then rely on the observer
    }, 300);
})();
</script>

<!-- ── Testimonial Modal ── -->
<div id="avp-testimonial-modal" role="dialog" aria-modal="true" aria-labelledby="avp-modal-name">
    <div class="modal-inner">
        <button class="modal-close" aria-label="Close">&times;</button>
        <div class="modal-header" style="display:flex;align-items:center;gap:14px;">
    <img id="avp-modal-img" src="" alt="" style="width:64px;height:64px;border-radius:50%;object-fit:cover;flex-shrink:0;align-self:center;">
    <div style="flex:1;display:flex;flex-direction:column;gap:3px;justify-content:center;">
        <h3 id="avp-modal-name" style="margin:0;line-height:1.2;font-size:17px;"></h3>
        <span class="modal-role" id="avp-modal-role" style="font-size:11px;line-height:1.2;margin:0;text-transform:capitalize;">
            <i class="fa-solid fa-location-dot"></i>
            <span id="avp-modal-role-text"></span>
        </span>
        <div id="avp-modal-stars" class="t-stars" style="margin:0;"></div>
    </div>
                    <a id="avp-modal-google" href="#" target="_blank" rel="noopener" aria-label="View on Google" style="display:none;margin-left:auto;align-self:center;opacity:0.85;margin-top:10px;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="28" height="28">
                            <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.2l6.7-6.7C35.8 2.5 30.2 0 24 0 14.6 0 6.6 5.4 2.6 13.3l7.8 6C12.4 13 17.8 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4.1 7.1-10.1 7.1-17z"/>
                            <path fill="#FBBC05" d="M10.4 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.9-4.7l-7.8-6A23.9 23.9 0 0 0 0 24c0 3.9.9 7.5 2.6 10.7l7.8-6z"/>
                            <path fill="#34A853" d="M24 48c6.2 0 11.4-2 15.2-5.5l-7.5-5.8c-2 1.4-4.6 2.3-7.7 2.3-6.2 0-11.5-4.2-13.4-9.8l-7.8 6C6.6 42.6 14.6 48 24 48z"/>
                        </svg>
                    </a>
        </div>
        <div class="modal-body">
            <p id="avp-modal-text"></p>
        </div>
    </div>
</div>

<script src="<?php echo get_template_directory_uri(); ?>/js/gallery-filter.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.gallery-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            items.forEach(item => {
                const cats = item.getAttribute('data-categories');
                if (filter === 'all' || (cats && cats.includes(filter))) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });
});
</script>
 
<script>
(function($) {
    var $modal = $('#avp-testimonial-modal');
    var $mImg  = $('#avp-modal-img');
    var $mName = $('#avp-modal-name');
    var $mRole = $('#avp-modal-role');
    var $mText = $('#avp-modal-text');

    $(document).on('click', '.testimonials-home-card[data-modal="true"]', function(e) {
        if ($(e.target).closest('a.more-link').length) return;
        var $card = $(this);
        $mImg.attr('src', $card.data('img') || '').attr('alt', $card.data('name') || '');
        $mName.text($card.data('name') || '');
        var rawRole = $card.data('role') || '';
        var formattedRole = rawRole.toLowerCase().replace(/\b\w/g, function(c){ return c.toUpperCase(); });
        $('#avp-modal-role-text').text(formattedRole + ' Branch');
        $mText.text($card.data('full') || $card.find('.t-card-text').text());

        var rating = $card.data('rating') || 5;
        var starsHtml = '';
        for (var i = 1; i <= 5; i++) {
            starsHtml += '<span class="t-star ' + (i <= rating ? 'filled' : 'empty') + '">★</span>';
        }
        $('#avp-modal-stars').html(starsHtml);

        var googleUrl = $card.data('google') || '';
        $('#avp-modal-google').attr('href', googleUrl).css('display', googleUrl ? 'block' : 'none');

        
        $modal.addClass('is-open');
        $modal.find('.modal-close').focus();
    });

    $modal.on('click', '.modal-close', function() { closeModal(); });
    $modal.on('click', function(e) { if ($(e.target).is($modal)) closeModal(); });
    $(document).on('keydown', function(e) { if (e.key === 'Escape') closeModal(); });

    function closeModal() {
        $modal.removeClass('is-open');
    }
})(jQuery);
</script>

<script>
window.addEventListener('load', function() {
    if (window.location.hash) {
        var target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(function() {
                target.scrollIntoView({ behavior: 'smooth' });
                // Clean the URL after scrolling
                history.replaceState(null, null, window.location.pathname);
            }, 400);
        }
    }
});
</script>

</body>
</html>