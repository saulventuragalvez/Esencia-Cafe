<?php
    while ( have_posts() ) : the_post();
        the_title('<h2 class="text-center text-primary">','</h2>');
        // Cargar la imagen si existe la imagen destacada
        if(has_post_thumbnail()) {
            the_post_thumbnail('full', array('class' => 'imagen-destacada'));
        }
        the_content();
    endwhile;