<?php
/* Template Name: Página Sobre Nosotros */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Sobre Nosotros</h1><p>Equipo, visión y valores de Binatics.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
