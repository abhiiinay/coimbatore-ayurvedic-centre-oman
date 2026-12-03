<?php
/* Template Name: Branches */

get_header();

$page_id = avp_page_id('branches');

$banner_image = $page_id ? get_post_meta($page_id, 'branches_page_banner_image', true) : '';
$banner_image = $banner_image ? wp_get_attachment_url($banner_image) : '';
if (!$banner_image && $page_id) {
    $banner_image = get_field('branches_page_banner_image', $page_id) ?: '';
}
if (!$banner_image) {
    $banner_image = get_template_directory_uri() . '/images/contact-page-title.jpg';
}

$page_title = ($page_id ? get_post_meta($page_id, 'branches_page_title', true) : '') ?: 'Our Branches';
?>

<!-- Main Content Start  -->
<main>

    <!-- Page Header -->
    <section class="container-fluid page-header">
        <div class="bg-img">
            <img src="<?php echo esc_url($banner_image); ?>" alt="<?php echo esc_attr($page_title); ?>">
        </div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title page-title-styled">
                        <h1 class="title"><?php echo esc_html($page_title); ?></h1>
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
                            <li class="breadcrumb-item">
                                <a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i></a>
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

    <!-- Branches Listing Section -->
    <section class="container-fluid mainContent branches-page-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="branches-listing">
                        <?php
                        $branches = get_terms([
                            'taxonomy'   => 'branch',
                            'hide_empty' => false,
                            'orderby'    => 'term_order',
                            'order'      => 'ASC',
                        ]);

                        if (!empty($branches) && !is_wp_error($branches)) :
                            foreach ($branches as $branch) :
                                $branch_name = $branch->name;
                                $phone       = get_field('branch_phone',          'branch_' . $branch->term_id) ?: get_term_meta($branch->term_id, 'branch_phone', true);
                                $email       = get_field('branch_email',          'branch_' . $branch->term_id) ?: get_term_meta($branch->term_id, 'branch_email', true);
                                $address     = get_field('branch_address',        'branch_' . $branch->term_id) ?: get_term_meta($branch->term_id, 'branch_address', true);
                                $map_url     = get_field('branch_map_url',        'branch_' . $branch->term_id) ?: get_term_meta($branch->term_id, 'branch_map_url', true);
                                $directions  = get_field('branch_directions_url', 'branch_' . $branch->term_id) ?: get_term_meta($branch->term_id, 'branch_directions_url', true) ?: '#';
                                $term_link   = get_term_link($branch);
                        ?>
                        <div class="branches-item<?php echo empty($map_url) ? ' no-map' : ''; ?>">
                            <div class="branches-card"<?php echo empty($map_url) ? ' style="width:100%;"' : ''; ?>>
                                <h4>
                                    <?php if (!is_wp_error($term_link)) : ?>
                                        <a href="<?php echo esc_url($term_link); ?>" style="color:inherit;text-decoration:none;">
                                            <?php echo esc_html($branch_name); ?>
                                        </a>
                                    <?php else : ?>
                                        <?php echo esc_html($branch_name); ?>
                                    <?php endif; ?>
                                </h4>

                                <ul>
                                    <?php if ($address) : ?>
                                    <li class="address">
                                        <?php echo nl2br(esc_html($address)); ?>
                                    </li>
                                    <?php endif; ?>

                                    <?php if ($phone) :
                                        $phone_numbers = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $phone)));
                                    ?>
                                    <li class="call">
                                        <?php foreach ($phone_numbers as $i => $number) :
                                            $tel = preg_replace('/[^\d\+]+/', '', $number);
                                        ?>
                                        <?php if ($i > 0) : ?>, <?php endif; ?>
                                        <a href="tel:<?php echo esc_attr($tel); ?>" style="color:inherit;text-decoration:none;">
                                            <?php echo esc_html($number); ?>
                                        </a>
                                        <?php endforeach; ?>
                                    </li>
                                    <?php endif; ?>

                                    <?php if ($email) : ?>
                                    <li class="email">
                                        <a href="mailto:<?php echo esc_attr($email); ?>" style="color:inherit;text-decoration:none;">
                                            <?php echo esc_html($email); ?>
                                        </a>
                                    </li>
                                    <?php endif; ?>
                                </ul>

                                <div class="branches-card-actions" style="display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-top:40px;">
                                    <?php if ($directions && $directions !== '#') : ?>
                                    <a href="<?php echo esc_url($directions); ?>" class="get-location-btn" style="margin-top:0;" target="_blank" rel="noopener">
                                        <span class="icon">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/location-icon.svg" alt="Location">
                                        </span>
                                        <span class="text">Get Directions</span>
                                    </a>
                                    <?php endif; ?>

                                    <?php if (!is_wp_error($term_link)) : ?>
                                    <a href="<?php echo esc_url($term_link); ?>" class="get-location-btn" style="margin-top:0;border-color:rgba(255,255,255,0.4);background:rgba(255,255,255,0.06);">
                                        <span class="text">View Doctors</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($map_url) : ?>
                            <div class="branches-map">
                                <iframe src="<?php echo esc_url($map_url); ?>"
                                        style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php
                            endforeach;
                        else :
                            // Fallback branches in case taxonomy terms are not populated yet
                            $fallback_branches = [
                                [
                                    'name'       => 'Al Seeb (Principal Office)',
                                    'address'    => "Al Seeb\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Al-Seeb,\nSultanate of Oman",
                                    'phone'      => '(0968) 24421010, 24422246',
                                    'email'      => 'cacseeb@gmail.com',
                                    'directions' => '#',
                                    'map'        => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7482980.736841239!2d49.2120821!3d23.6831383!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e8de4dac7e40531%3A0x1bf399853e0a33a9!2zQ29pbWJhdG9yZSBBeXVydmVkaWMgQ2VudHJlIHwgQWwgU2VlYiB8IEF5dXJ2ZWRpYyBNYXNzYWdlICYgVHJlYXRtZW50IENsaW5pYyBpbiBNdXNjYXQsIE9tYW4u!5e0!3m2!1sen!2sin!4v1782320194747!5m2!1sen!2sin',
                                    'link'       => home_url('/branches/seeb/'),
                                ],
                                [
                                    'name'       => 'Ruwi',
                                    'address'    => "Ruwi\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Ruwi,\nSultanate of Oman",
                                    'phone'      => '(0968) 24787629, 24787639, 24787649',
                                    'email'      => 'cacmuscat@gmail.com',
                                    'directions' => '#',
                                    'map'        => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d58502.17003168188!2d58.472253!3d23.5904991!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e91f9c4af8354a7%3A0xcce2f668581e0d33!2zQ29pbWJhdG9yZSBBeXVydmVkaWMgQ2VudHJlIHwgUnV3aQ!5e0!3m2!1sen!2sin!4v1782320229036!5m2!1sen!2sin',
                                    'link'       => home_url('/branches/ruwi/'),
                                ],
                                [
                                    'name'       => 'Al Ghubra',
                                    'address'    => "Al Ghubra\nCoimbatore Ayurvedic Centre LLC\nPB No. 756, PC: 121 Al ghubrah,\nSultanate of Oman",
                                    'phone'      => '(0968) 24490102, 24490103',
                                    'email'      => 'cacgubrah@gmail.com',
                                    'directions' => '#',
                                    'map'        => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d58498.75031584806!2d58.3262924!3d23.5981674!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e91ff94ec87bbf5%3A0x6796aeddda4e33a3!2zQ29pbWJhdG9yZSBBeXVydmVkaWMgQ2VudHJlIHwgR2h1YnJhaA!5e0!3m2!1sen!2sin!4v1782320075845!5m2!1sen!2sin',
                                    'link'       => home_url('/branches/al-ghubra/'),
                                ],
                                [
                                    'name'       => 'Barka',
                                    'address'    => "Barka\nCoimbatore Ayurvedic Centre LLC\nPB No. 765, PC: 121 Barka,\nSultanate of Oman",
                                    'phone'      => '(0968) 91752004, 92123862',
                                    'email'      => 'cacbarka2019@gmail.com',
                                    'directions' => '#',
                                    'map'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3653.580288726462!2d57.8873282!3d23.690963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e8dc59c4f8e2e9f%3A0x652856bbff22fd11!2zQ29pbWJhdG9yZSBBeXVydmVkaWMgQ2VudHJlIQ!5e0!3m2!1sen!2sin!4v1782320313729!5m2!1sen!2sin',
                                    'link'       => home_url('/branches/barka/'),
                                ],
                                [
                                    'name'       => 'Mabella',
                                    'address'    => "Mabella\nCoimbatore Ayurvedic Centre LLC\nOppo. Nesto Hypermarket Mabella, PB No. 765,\nPC: 121 Mabella, Sultanate of Oman",
                                    'phone'      => '(0968) 24463080, 95290123, 94777952',
                                    'email'      => 'cacmabella@gmail.com',
                                    'directions' => '#',
                                    'map'        => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d935685.9621357097!2d57.55535908438462!3d23.639336966885402!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e91ff56e8629e37%3A0xca2dc8ff492795c3!2zQ29pbWJhdG9yZSBBeXVydmVkaWMgQ2VudHJlIQ!5e0!3m2!1sen!2sin!4v1782320357341!5m2!1sen!2sin',
                                    'link'       => home_url('/branches/mabellah/'),
                                ],
                            ];
                            foreach ($fallback_branches as $fb) :
                        ?>
                        <div class="branches-item">
                            <div class="branches-card">
                                <h4><a href="<?php echo esc_url($fb['link']); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($fb['name']); ?></a></h4>
                                <ul>
                                    <li class="address"><?php echo nl2br(esc_html($fb['address'])); ?></li>
                                    <li class="call"><?php echo esc_html($fb['phone']); ?></li>
                                    <li class="email"><a href="mailto:<?php echo esc_attr($fb['email']); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html($fb['email']); ?></a></li>
                                </ul>
                                <div class="branches-card-actions" style="display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-top:40px;">
                                    <?php if (!empty($fb['directions']) && $fb['directions'] !== '#') : ?>
                                    <a href="<?php echo esc_url($fb['directions']); ?>" class="get-location-btn" style="margin-top:0;" target="_blank" rel="noopener">
                                        <span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/images/location-icon.svg" alt=""></span>
                                        <span class="text">Get Directions</span>
                                    </a>
                                    <?php endif; ?>
                                    <a href="<?php echo esc_url($fb['link']); ?>" class="get-location-btn" style="margin-top:0;border-color:rgba(255,255,255,0.4);background:rgba(255,255,255,0.06);">
                                        <span class="text">View Doctors</span>
                                    </a>
                                </div>
                            </div>
                            <?php if (!empty($fb['map'])) : ?>
                            <div class="branches-map">
                                <iframe src="<?php echo esc_url($fb['map']); ?>"
                                        style="border:0;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>
<!-- Main Content End  -->

<?php get_footer(); ?>