<?php include 'header.php'; ?>
<!-- Main Content Start  -->
<main>
    <?php
    $gallery_page_id    = avp_page_id('gallery');
    $gallery_banner_id  = $gallery_page_id ? get_post_meta($gallery_page_id, 'gallery_page_banner_image', true) : '';
    $gallery_banner_img = $gallery_banner_id
        ? wp_get_attachment_url($gallery_banner_id)
        : get_template_directory_uri() . '/images/about-page-title.jpg';
    $gallery_page_title = ($gallery_page_id ? get_post_meta($gallery_page_id, 'gallery_page_title', true) : '') ?: 'Gallery';
    ?>
    <section class="container-fluid page-header">
        <div class="bg-img"><img src="<?php echo esc_url($gallery_banner_img); ?>" alt="page title"></div>
        <div class="custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title page-title-styled">
                        <h1 class="title"><?php echo esc_html($gallery_page_title); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid page-navigation">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid mainContent gallery-page-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">

                    <?php
                    // Get all gallery categories that have at least one item
                    $gallery_cats = get_terms([
                        'taxonomy'   => 'gallery_category',
                        'hide_empty' => true,
                    ]);
                    ?>

                    <?php if (!empty($gallery_cats) && !is_wp_error($gallery_cats)) : ?>
                        <div class="gallery-filters">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <?php foreach ($gallery_cats as $cat) : ?>
                                <button class="filter-btn" data-filter="<?php echo esc_attr($cat->slug); ?>">
                                    <?php echo esc_html($cat->name); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="gallery-wrapper">
                        <?php
                        $gallery_items = get_posts([
                            'post_type'      => 'gallery_item',
                            'posts_per_page' => -1,
                            'orderby'        => 'menu_order',
                            'order'          => 'ASC',
                            'post_status'    => 'publish',
                        ]);
                        if (!empty($gallery_items)) :
                            foreach ($gallery_items as $item) :
                                $image_id  = get_post_meta($item->ID, 'gallery_image', true);
                                $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
                                $caption   = get_post_meta($item->ID, 'gallery_caption', true);
                                $alt       = $caption ? $caption : esc_html($item->post_title);
                                if (!$image_url) continue; // skip items with no image

                                // Get this item's categories as slugs for filtering
                                $item_terms = get_the_terms($item->ID, 'gallery_category');
                                $item_slugs = ($item_terms && !is_wp_error($item_terms))
                                    ? implode(' ', wp_list_pluck($item_terms, 'slug'))
                                    : '';
                        ?>
                            <div class="gallery-item" data-categories="<?php echo esc_attr($item_slugs); ?>">
                                <a href="<?php echo esc_url($image_url); ?>"
                                   data-popupbox="gallery"
                                   data-caption="<?php echo esc_attr($caption); ?>">
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy">
                                    <?php if ($caption) : ?>
                                        <div class="gallery-item-title"><?php echo esc_html($caption); ?></div>
                                    <?php endif; ?>
                                </a>
                            </div>
                        <?php
                            endforeach;
                        else :
                        ?>
                            <p>No gallery images found. Please add some from the <strong>Gallery</strong> menu in WordPress admin.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>
<!-- Main Content End  -->
<?php include 'footer.php'; ?>