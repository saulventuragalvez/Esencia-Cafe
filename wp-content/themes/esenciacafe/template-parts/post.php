<?php
    while ( have_posts() ) : the_post();
        ?>
        <div class="title-post">
            <div class="categorias-post">
            <?php the_category(); ?>
            </div>
            <?php
            the_title('<h1 class="text-center text-primary">','</h1>');
            ?>
            <div class="author-p">
                <p class="meta">
                    <span>Por </span>
                    <a href=" <?php echo get_author_posts_url( get_the_author_meta('ID') ); ?> ">
                        <?php echo get_the_author_meta('display_name'); ?>
                    </a>
                </p>
                <span>•</span>
                <p class="meta">
                    <?php the_time( get_option('date_format') ); ?>
                </p>
            </div>
        </div>
        <?php
        // Cargar la imagen si existe la imagen destacada
        if(has_post_thumbnail()) {
            the_post_thumbnail('full', array('class' => 'imagen-post'));
        }
        ?>
        <div class="contenido-blog">
            <?php the_content(); ?>
        </div>
        <?php
    endwhile;