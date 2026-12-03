<?php
/**
 * header.php — Dynamic Header
 * Pulls contact details, logo, nav menus from the header_section CPT.
 */

$theme_uri = get_template_directory_uri();

// ── Pull the single published header section ──────────────────
$hdr = get_posts([
    'post_type'      => 'header_section',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);

$h = !empty($hdr) ? $hdr[0] : null;
$hid = $h ? $h->ID : 0;

// Meta values (with fallbacks)
$whatsapp     = $hid ? get_post_meta($hid, 'hdr_whatsapp',     true) : '';
$phone        = $hid ? get_post_meta($hid, 'hdr_phone',        true) : '';
$email        = $hid ? get_post_meta($hid, 'hdr_email',        true) : '';
$logo_id      = $hid ? get_post_meta($hid, 'hdr_logo',         true) : '';
$logo_url     = $logo_id ? wp_get_attachment_url($logo_id) : $theme_uri . '/images/logo.png';
$cta_text     = $hid ? get_post_meta($hid, 'hdr_cta_text',     true) : 'Get an Appointment';
$cta_link     = $hid ? get_post_meta($hid, 'hdr_cta_link',     true) : '/contact';
$cta_link     = $cta_link ?: '/contact';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?><?php wp_title('|'); ?></title>
    <link rel="shortcut icon" href="<?php echo $theme_uri; ?>/images/favicon.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <style>
.cta-dropdown{position:relative; margin-right:4px !important;}
.navbar-toggler{margin-left:4px !important;}
.cta-dropdown .cta-toggle{cursor:pointer;border:none;}
.cta-dropdown-menu{
    display:none;
    position:absolute;
    top:calc(100% + 10px);
    right:0;
    min-width:200px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    padding:8px;
    z-index:9999;
}
.cta-dropdown.open .cta-dropdown-menu{display:block;}
.cta-dd-item{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
    border-radius:8px;
    text-decoration:none;
    color:#1a1a1a;
    font-size:14px;
    transition:background .2s;
}
.cta-dd-item:hover{background:#f2f2f2;}
.cta-dd-icon{display:flex;align-items:center;justify-content:center;color:#128C7E;}
.cta-dd-icon svg{width:18px;height:18px;display:block;}
.cta-dd-appointment{font-weight:600;}

/* Dropdown is desktop-hidden only. Mobile behavior is untouched. */
@media (min-width: 992px){
    .cta-dropdown.open .cta-dropdown-menu{
        display:none !important;
    }
}
</style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Header Start -->
<header class="<?php echo is_front_page() ? 'main-header' : 'inner-header'; ?>">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="top-bar-content-block">
                        <div class="cta-block">
                            <ul>
                                <?php if ($whatsapp): ?>
                                <li>
                                    <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr(preg_replace('/\D/', '', $whatsapp)); ?>" target="_blank" rel="noopener noreferrer">
                                        <span class="icon"><img src="<?php echo $theme_uri; ?>/images/whatsApp.svg" class="svg" alt="WhatsApp"></span>
                                        <span class="text"><?php echo esc_html($whatsapp); ?></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                               <?php if ($phone): ?>
                                <li>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s/', '', $phone)); ?>">
                                        <span class="icon"><img src="<?php echo $theme_uri; ?>/images/phone.svg" class="svg" alt="Phone"></span>
                                        <span class="text"><?php echo esc_html($phone); ?></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if ($email): ?>
                                <li>
                                    <a href="mailto:<?php echo esc_attr($email); ?>">
                                        <span class="icon"><img src="<?php echo $theme_uri; ?>/images/email.svg" class="svg" alt="Email"></span>
                                        <span class="text"><?php echo esc_html($email); ?></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="top-links">
                            <ul>
                                <?php
                                wp_nav_menu([
                                    'theme_location' => 'top_menu',
                                    'container'      => false,
                                    'items_wrap'     => '%3$s',
                                    'walker'         => new AVP_Top_Menu_Walker(),
                                    'fallback_cb'    => function() {
                                        echo '<li><a href="' . home_url('/faq')     . '">FAQ</a></li>';
                                        echo '<li><a href="' . home_url('/blogs')   . '">Blog</a></li>';
                                        echo '<li><a href="' . home_url('/gallery') . '">Gallery</a></li>';
                                    },
                                ]);
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Nav -->
    <nav>
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="navbar-menu-block">

                        <a class="site-logo" href="<?php echo home_url('/'); ?>">
                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>">
                        </a>

                        <div class="main-menu-block">
                            <?php
                            wp_nav_menu([
                                'theme_location' => 'primary_menu',
                                'container'      => false,
                                'menu_class'     => 'navbar-nav',
                                'walker'         => new AVP_Primary_Menu_Walker(),
                                'fallback_cb'    => 'avp_fallback_primary_menu',
                            ]);
                            ?>
                            <div class="cta-btn cta-dropdown">
                                <a href="<?php echo esc_url(home_url($cta_link)); ?>" class="site-btn cta-toggle" aria-haspopup="true" aria-expanded="false">
                                    <span class="text"><?php echo esc_html($cta_text); ?></span>
                                    <span class="icon"><img src="<?php echo $theme_uri; ?>/images/cta-call-icon.svg" class="svg" alt="cta"></span>
                                </a>

                                <div class="cta-dropdown-menu" role="menu">
                                    <?php if ($phone): ?>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s/', '', $phone)); ?>" class="cta-dd-item" role="menuitem">
                                        <span class="cta-dd-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                        </span>
                                        <span class="cta-dd-text">Call Us</span>
                                    </a>
                                    <?php endif; ?>

                                    <?php if ($whatsapp): ?>
                                    <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr(preg_replace('/\D/', '', $whatsapp)); ?>" target="_blank" rel="noopener noreferrer" class="cta-dd-item" role="menuitem">
                                        <span class="cta-dd-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.8 14.02c-.24.68-1.4 1.3-1.93 1.38-.5.08-1.12.11-1.8-.11-.42-.13-.95-.31-1.64-.6-2.88-1.24-4.76-4.13-4.9-4.32-.14-.19-1.17-1.56-1.17-2.98 0-1.41.74-2.11 1-2.4.26-.29.57-.36.76-.36.19 0 .38 0 .55.01.18.01.41-.07.64.49.24.58.81 2 .88 2.14.07.15.12.32.02.51-.1.19-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.75 1.24 1.62 2.01 1.11.99 2.05 1.3 2.34 1.44.29.15.46.13.63-.08.17-.2.72-.84.91-1.13.19-.29.38-.24.63-.14.26.1 1.65.78 1.94.92.29.14.48.21.55.33.07.12.07.68-.17 1.35z"/></svg>
                                        </span>
                                        <span class="cta-dd-text">WhatsApp</span>
                                    </a>
                                    <?php endif; ?>

                                    <?php if ($email): ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>" class="cta-dd-item" role="menuitem">
                                        <span class="cta-dd-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        </span>
                                        <span class="cta-dd-text">Email</span>
                                    </a>
                                    <?php endif; ?>

                                    <a href="<?php echo esc_url(home_url($cta_link)); ?>" class="cta-dd-item cta-dd-appointment" role="menuitem">
                                        <span class="cta-dd-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        </span>
                                        <span class="cta-dd-text"><?php echo esc_html($cta_text); ?></span>
                                    </a>
                                </div>
                            </div>

                            <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button" aria-controls="navbarOffcanvas">
                                <span class="burger-menu">
                                    <span class="top_bar"></span>
                                    <span class="middle_bar"></span>
                                    <span class="bottom_bar"></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
<!-- Header End -->

<!-- Mobile Menu Start -->
<div class="responsive-menu offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas" aria-modal="true" role="dialog">
    <div class="offcanvas-header mobile-menu-header">
        <div class="mobile-logo">
            <a href="<?php echo home_url('/'); ?>">
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>">
            </a>
        </div>
        <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
            <img src="<?php echo $theme_uri; ?>/images/close.svg" class="svg" alt="">
        </button>
    </div>
    <div class="offcanvas-body main-menu">
    <?php
    wp_nav_menu([
        'theme_location' => 'primary_menu',
        'container'      => false,
        'menu_class'     => 'navbar-nav',
        'walker'         => new AVP_Mobile_Menu_Walker(),
        'fallback_cb'    => 'avp_fallback_mobile_menu',
    ]);
    ?>

    <!-- Top bar links appended to mobile menu -->
    <?php
    wp_nav_menu([
        'theme_location' => 'top_menu',
        'container'      => false,
        'menu_class'     => 'navbar-nav mobile-top-links',
        'walker'         => new AVP_Mobile_Menu_Walker(),
        'fallback_cb'    => function() {
            echo '<ul class="navbar-nav mobile-top-links">';
            echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/faq') . '">FAQ</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/blogs') . '">Blogs</a></li>';
            echo '<li class="nav-item"><a class="nav-link" href="' . home_url('/gallery') . '">Gallery</a></li>';
            echo '</ul>';
        },
    ]);
    ?>
    </div>
</div>
<!-- Mobile Menu End -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    var offcanvas = document.getElementById('navbarOffcanvas');
    var ctaWrap   = document.querySelector('.cta-dropdown');
    var ctaToggle = ctaWrap ? ctaWrap.querySelector('.cta-toggle') : null;

    offcanvas.addEventListener('show.bs.offcanvas', function () {
        document.body.classList.add('offcanvas-open');
        // Close the call/CTA dropdown if it's open
        if (ctaWrap && ctaWrap.classList.contains('open')) {
            ctaWrap.classList.remove('open');
            if (ctaToggle) ctaToggle.setAttribute('aria-expanded', 'false');
        }
    });

    offcanvas.addEventListener('hide.bs.offcanvas', function () {
        document.body.classList.remove('offcanvas-open');
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var wrap   = document.querySelector('.cta-dropdown');
    var toggle = wrap ? wrap.querySelector('.cta-toggle') : null;
    var navbarToggler = document.querySelector('.navbar-toggler');

    if (!wrap || !toggle) return;

    // Dropdown behavior is mobile-only. On desktop the CTA is a plain link
    // straight to the appointment page and must not toggle any state.
    var MOBILE_BREAKPOINT = '(max-width: 991.98px)';
    function isMobile() {
        return window.matchMedia(MOBILE_BREAKPOINT).matches;
    }

    toggle.addEventListener('click', function (e) {
        if (!isMobile()) {
            // Desktop: let the browser navigate normally, don't hijack the click
            // and don't touch the 'open' class at all.
            return;
        }

        // Mobile: open the dropdown instead of navigating.
        e.preventDefault();
        e.stopPropagation();
        var isOpen = wrap.classList.toggle('open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Also close CTA dropdown immediately if hamburger is clicked
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function () {
            wrap.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    }

    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) {
            wrap.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            wrap.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobile() && wrap.classList.contains('open')) {
            wrap.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>

<?php
// ── DYNAMIC POPUP BANNER FROM WORDPRESS BACKEND ──────────────
$popup_query = new WP_Query(array(
    'post_type'      => 'popup_banner',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'meta_query'     => array(
        array(
            'key'     => '_popup_status',
            'value'   => 'active',
            'compare' => '='
        )
    )
));

if ($popup_query->have_posts()):
    $popup_query->the_post();
    $popup_id        = get_the_ID();
    $popup_status    = get_post_meta($popup_id, '_popup_status', true) ?: 'active';
    $popup_location  = get_post_meta($popup_id, '_popup_location', true) ?: 'frontpage';
    $popup_frequency = get_post_meta($popup_id, '_popup_frequency', true) ?: 'session';
    $popup_link      = get_post_meta($popup_id, '_popup_link', true);
    $popup_ver       = get_post_meta($popup_id, '_popup_image_ver', true) ?: '1';

    if ($popup_status === 'active'):
        $should_display = ($popup_location === 'all') || ($popup_location === 'frontpage' && is_front_page());
        $popup_img_id   = get_post_meta($popup_id, '_popup_image_id', true) ?: get_post_thumbnail_id($popup_id);
        $popup_img_url  = $popup_img_id ? wp_get_attachment_image_url($popup_img_id, 'full') : '';

        if ($should_display && $popup_img_url):
            $popup_title = get_the_title($popup_id);
?>
<!-- ── POPUP BANNER MODAL ────────────────────────────────────── -->
<div id="frontpage-anniversary-modal" class="avp-popup-overlay" style="display:none;" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr($popup_title); ?>">
    <div class="avp-popup-dialog">
        <button type="button" class="avp-popup-close" id="avp-popup-close-btn" aria-label="Close popup">&times;</button>
        <div class="avp-popup-content">
            <?php if ($popup_link): ?>
                <a href="<?php echo esc_url($popup_link); ?>" target="_blank" rel="noopener">
                    <img src="<?php echo esc_url($popup_img_url); ?>" alt="<?php echo esc_attr($popup_title); ?>" class="avp-popup-img" loading="eager">
                </a>
            <?php else: ?>
                <img src="<?php echo esc_url($popup_img_url); ?>" alt="<?php echo esc_attr($popup_title); ?>" class="avp-popup-img" loading="eager">
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.avp-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.78);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.35s ease, visibility 0.35s ease;
}

.avp-popup-overlay.active {
    opacity: 1;
    visibility: visible;
}

.avp-popup-dialog {
    position: relative;
    max-width: 580px;
    width: 100%;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45), 0 0 25px rgba(0, 0, 0, 0.2);
    overflow: visible;
    transform: scale(0.85) translateY(20px);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.avp-popup-overlay.active .avp-popup-dialog {
    transform: scale(1) translateY(0);
}

.avp-popup-close {
    position: absolute;
    top: -15px;
    right: -15px;
    width: 42px;
    height: 42px;
    background: #006039;
    color: #ffffff;
    border: 3px solid #ffffff;
    border-radius: 50%;
    font-size: 26px;
    line-height: 1;
    font-weight: 400;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
    z-index: 10;
    transition: all 0.25s ease;
    padding: 0;
    outline: none;
}

.avp-popup-close:hover,
.avp-popup-close:focus {
    background: #004629;
    color: #ffffff;
    transform: scale(1.15) rotate(90deg);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45);
}

.avp-popup-content {
    border-radius: 20px;
    overflow: hidden;
    display: flex;
}

.avp-popup-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
    border-radius: 20px;
}

@media (max-width: 576px) {
    .avp-popup-dialog {
        max-width: 92vw;
    }
    .avp-popup-close {
        top: -12px;
        right: -12px;
        width: 36px;
        height: 36px;
        font-size: 22px;
        border-width: 2px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('frontpage-anniversary-modal');
    var closeBtn = document.getElementById('avp-popup-close-btn');

    if (!modal) return;

    var storageKey = 'avp_popup_closed_ver_' + <?php echo json_encode($popup_ver); ?>;
    var frequency  = <?php echo json_encode($popup_frequency); ?>;

    if (frequency === 'session' && sessionStorage.getItem(storageKey)) {
        return;
    }

    setTimeout(function() {
        modal.style.display = 'flex';
        void modal.offsetWidth;
        modal.classList.add('active');
    }, 400);

    function closeModal() {
        modal.classList.remove('active');
        if (frequency === 'session') {
            sessionStorage.setItem(storageKey, 'true');
        }
        setTimeout(function() {
            modal.style.display = 'none';
        }, 350);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closeModal();
        });
    }

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
});
</script>
<?php
        endif;
    endif;
    wp_reset_postdata();
endif;
?>