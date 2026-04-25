
<li class="blog-cards">
            <a href="<?php the_permalink(); ?>" class="overflow-image">
            <?php
                // Cargar la imagen si existe la imagen destacada
                if(has_post_thumbnail()) {
                    the_post_thumbnail('full', array('class' => 'imagen-blog'));
                    }
            ?>
            </a>
            <?php the_category(); ?>
            <a href="<?php the_permalink(); ?>">
                <?php the_title('<h3 class="text-primary title-blog">','</h3>'); ?>
            </a>
            <?php the_excerpt('<p class="content-blog">','</p>'); ?>
</li>