<?php
/* Template Name: Gallery Page */
get_header();

$categories = get_terms(array(
    'taxonomy' => 'gallery_category',
    'hide_empty' => true,
));
?>

<div class="gallery-page-wrap">
    <div class="gallery-filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <?php foreach ($categories as $cat) : ?>
            <button class="filter-btn" data-filter="<?php echo esc_attr($cat->slug); ?>">
                <?php echo esc_html($cat->name); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="gallery-grid">
        <?php
        $query = new WP_Query(array(
            'post_type' => 'gallery_item',
            'posts_per_page' => -1,
        ));

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $terms = get_the_terms(get_the_ID(), 'gallery_category');
                $slugs = $terms ? implode(' ', wp_list_pluck($terms, 'slug')) : '';
                $img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                $img_full = get_the_post_thumbnail_url(get_the_ID(), 'full');
        ?>
            <div class="gallery-item" data-categories="<?php echo esc_attr($slugs); ?>">
                <a href="<?php echo esc_url($img_full); ?>" class="glightbox" data-gallery="gallery1">
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                </a>
            </div>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>