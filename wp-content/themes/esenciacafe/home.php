<?php
    get_header();
?>
    <!-- Para cualqueir tipo de pagina o post (entrada) -->
    <main class="bg-seccion">
        <div class="contenedor">
            <div class="header-blog">
                <?php
                    // Obtener la página asignada como "posts page"
                    $blog_page_id = get_option('page_for_posts');
                    if ($blog_page_id) {
                        $blog_page = get_post($blog_page_id);
                        echo '<h2>' . get_the_title($blog_page_id) . '</h2>';
                        echo apply_filters('the_content', $blog_page->post_content);
                    }
                ?>
            </div>
            <ul class="listado-grid-3">
                <?php
                    while ( have_posts() ) : the_post();
                        get_template_part('template-parts/blog');
                    endwhile;
                ?>
            </ul>
            <?php
                the_posts_pagination();
            ?>
        </div>
    </main>

<?php
    get_footer();
?>