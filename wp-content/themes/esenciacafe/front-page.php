<?php get_header(); ?>

<section class="caracteristicas">
    <div class="contenedor caracteristicas-grid">
        <div class="caracteristica ">
            <?php
                $caracteristica1 = get_field('caracteristica_1');

                $titulo = $caracteristica1["titulo_caracteristica"];
                $texto = $caracteristica1["contenido_caracteristica"];
                $imagen_svg = $caracteristica1["imagen_svg"];

            ?>
            <div class="feature-item">
                <div class="feature-icon">
                    <?php 
                        echo $imagen_svg; 
                    ?>
                </div>
                <div class="feature-content">
                    <h3 class="title-caracteristicas"><?php echo esc_html($titulo); ?></h3>
                    <p class="contenido-caracteristicas"><?php echo esc_html($texto); ?></p>
                </div>
            </div>
        </div>
        <div class="caracteristica">
            <?php
                $caracteristica2 = get_field('caracteristica_2');

                $titulo = $caracteristica2["titulo_caracteristica"];
                $texto = $caracteristica2["contenido_caracteristica"];
                $imagen_svg = $caracteristica2["imagen_svg"];

            ?>
            <div class="feature-item">
                <div class="feature-icon">
                    <?php 
                        echo $imagen_svg; 
                    ?>
                </div>
                <div class="feature-content">
                    <h3 class="title-caracteristicas"><?php echo esc_html($titulo); ?></h3>
                    <p class="contenido-caracteristicas"><?php echo esc_html($texto); ?></p>
                </div>
            </div>
        </div>
        <div class="caracteristica">
            <?php
                $caracteristica3 = get_field('caracteristica_3');

                $titulo = $caracteristica3["titulo_caracteristica"];
                $texto = $caracteristica3["contenido_caracteristica"];
                $imagen_svg = $caracteristica3["imagen_svg"];

            ?>
            <div class="feature-item">
                <div class="feature-icon">
                    <?php 
                        echo $imagen_svg; 
                    ?>
                </div>
                <div class="feature-content">
                    <h3 class="title-caracteristicas"><?php echo esc_html($titulo); ?></h3>
                    <p class="contenido-caracteristicas"><?php echo esc_html($texto); ?></p>
                </div>
            </div>
        </div>
        <div class="caracteristica">
            <?php
                $caracteristica4 = get_field('caracteristica_4');

                $titulo = $caracteristica4["titulo_caracteristica"];
                $texto = $caracteristica4["contenido_caracteristica"];
                $imagen_svg = $caracteristica4["imagen_svg"];

            ?>
            <div class="feature-item">
                <div class="feature-icon">
                    <?php 
                        echo $imagen_svg; 
                    ?>
                </div>
                <div class="feature-content">
                    <h3 class="title-caracteristicas"><?php echo esc_html($titulo); ?></h3>
                    <p class="contenido-caracteristicas"><?php echo esc_html($texto); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="bg-seccion">
    <div class="contenedor">
        <section class="destacados-home">
            <h2 class="ofertas-title"> <?php echo the_field('ofertas_especiales_titulo') ?> </h2>
            <p class="ofertas-contenido"> <?php echo the_field('ofertas_especiales_contenido') ?> </p>
            <div class="swiper">
                <div class="card-wrapper">
                    <div class="card-list swiper-wrapper">
                        <?php 
                        $destacados = get_featured_menu_items(); 
                        
                        if(!empty($destacados)):
                            foreach($destacados as $item): 
                        ?>
                                <div class="card-item swiper-slide">
                                    <div class="overflow-image-card">
                                        <?php if($item['imagen']): ?>
                                        <img src="<?php echo esc_url($item['imagen']); ?>" alt="<?php echo esc_attr($item['titulo']); ?>" class="card-image" class="swiper-lazy">
                                        <?php endif; ?>
                                    </div>
                                    <p class="precio">S/. <?php echo number_format((float)$item['precio'], 2, '.', ','); ?></p>
                                    <div class="footer-card-contenido">
                                        <h3><?php echo esc_html($item['titulo']); ?></h3>
                                        <p><?php echo esc_html($item['contenido']); ?></p>
                                    </div>
                                </div>

                                
                        <?php 
                        endforeach; 
                        else:
                            echo "<p>No hay productos destacados marcados.</p>";
                        endif;
                        ?>
                    </div>
                    <div class="swiper-pagination"></div>

                    <!-- If we need navigation buttons -->
                    <div class="swiper-slide-button swiper-button-prev"></div>
                    <div class="swiper-slide-button swiper-button-next"></div>
                </div>
            </div>
        </section>
    </div>
</main>


<section class="bg-seccion-wrgray">
    <div class="contenedor">
        <div class="header-eventos">
            <h2 class="eventos-title"> <?php echo the_field('eventos_titulo') ?> </h2>
            <p class="eventos-contenido"> <?php echo the_field('eventos_contenido') ?> </p>
        </div>
        <?php esenciacafe_listado_eventos(4); ?>
        <div class="contenedor-boton">
            <a href=" <?php echo esc_url( get_permalink( get_page_by_path('eventos') ) ); ?> " class="boton-eventos">Ver todo el calendario</a>
        </div>
    </div>
</section>
<section class="bg-seccion seccion">
    <div class="contenedor">
        <div class="header-eventos">
            <h2 class="eventos-title"> <?php echo the_field('blog_titulo') ?> </h2>
            <p class="eventos-contenido"> <?php echo the_field('blog_contenido') ?> </p>
        </div>
        <ul class="listado-grid-3">
            <?php
                $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 3
                );
                $blog = new WP_Query($args);
                while($blog->have_posts()) {
                    $blog->the_post();
                    get_template_part('template-parts/blog');
                }
                wp_reset_postdata();
            ?>
        </ul>
    </div>
</section>

<?php get_footer(); ?>