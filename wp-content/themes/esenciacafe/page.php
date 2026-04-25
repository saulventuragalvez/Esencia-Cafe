<?php
    get_header();
?>
    <!-- Page es para cualquier tipo de pagina, excepto entradas o post que es lo mismo -->
    <main class="contenedor seccion">
        <?php
            get_template_part('template-parts/pagina');
        ?>
    </main>

<?php
    get_footer();
?>