<?php
    while ( have_posts() ) : the_post();
        
        // Cargar la imagen si existe la imagen destacada
        if(has_post_thumbnail()) {
            the_post_thumbnail('full', array('class' => 'imagen-destacada-nosotros'));
        }
        ?>
        <div class="contenido">
            <?php
            the_title('<h2 class="text-center text-primary">','</h2>');
            the_content();
            ?>
        </div>
        <?php
    endwhile;