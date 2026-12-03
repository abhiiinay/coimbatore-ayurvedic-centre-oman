<?php

global $post;
echo '<pre style="background:red;color:white;padding:20px;position:fixed;top:0;left:0;z-index:9999;">';
echo 'is_page: ' . (is_page() ? 'YES' : 'NO') . "\n";
echo 'post_name: ' . ($post ? $post->post_name : 'null') . "\n";
echo 'doctors.php exists: ' . (file_exists(get_template_directory() . '/doctors.php') ? 'YES' : 'NO') . "\n";
echo 'template dir: ' . get_template_directory() . "\n";
echo '</pre>';

get_header();
// rest of your index.php...

get_header();
?>
<main>
    <div class="container custom-container" style="padding:80px 0;">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        <?php endwhile; endif; ?>
    </div>
</main>
<?php get_footer(); ?>

