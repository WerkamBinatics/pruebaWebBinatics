<?php
/* Template Name: Página Proyectos */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Proyectos</h1><p>Casos de éxito y experiencias de clientes.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
