<?php
/* Template Name: Página Blog */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Blog</h1><p>Artículos y recursos sobre tecnología y negocio.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
