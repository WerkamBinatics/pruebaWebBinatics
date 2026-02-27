<?php
/* Template Name: Página Contacto */
get_header();
?>
<section class="page-hero"><div class="container"><div class="tag">Página</div><h1>Contacto</h1><p>Cuéntanos tu proyecto y te respondemos.</p></div></section>
<section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php
get_footer();
?>
