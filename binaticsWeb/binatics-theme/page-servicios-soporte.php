<?php
/* Template Name: Servicio Soporte */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Mantenimiento y Soporte</h1><p>Soporte y evolución continua de tus sistemas.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
