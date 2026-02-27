<?php
/* Template Name: Servicio Arquitectura */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Arquitectura de Sistemas</h1><p>Diseño de arquitecturas robustas y escalables.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
