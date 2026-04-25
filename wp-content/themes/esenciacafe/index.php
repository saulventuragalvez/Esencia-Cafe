<?php
    get_header();
?>
    <!-- Para cualqueir tipo de pagina o post (entrada) -->
    <main>
        <?php
            while ( have_posts() ) : the_post();
                the_title();
                the_content();
            endwhile;
        ?>
    </main>

<?php
    get_footer();
?>