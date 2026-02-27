<?php
/* Template Name: Servicio Consultoría */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Consultoría TI</h1><p>Servicio de consultoría tecnológica y estratégica.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
