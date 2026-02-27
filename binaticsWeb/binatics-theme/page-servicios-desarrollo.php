<?php
/* Template Name: Servicio Desarrollo */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Desarrollo Web y Apps</h1><p>Diseño y desarrollo de productos digitales a medida.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
