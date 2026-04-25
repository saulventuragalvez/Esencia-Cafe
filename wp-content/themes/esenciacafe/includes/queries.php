<?php

// Listado de Menus
function esenciacafe_listado_menus() {
    $categorias_config = array(
        'espresso-bar'      => 'Espresso Bar',
        'tes-de-hoja'       => 'Tes de Hoja',
        'pasteleria-fresca' => 'Pastelería Fresca'
    );

    $args = array(
        'post_type'      => 'esenciacafe_menus',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC'
    );

    $query = new WP_Query($args);
    $grouped_menu = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            $tipo_slug = get_field('tipo_de_producto'); 
            $precio = get_field('precio_menu');
            
            $item = array(
                'titulo'      => get_the_title(),
                'descripcion' => get_the_content(),
                'precio'      => $precio,
            );

            if ($tipo_slug) {
                $grouped_menu[$tipo_slug][] = $item;
            }
        }
        wp_reset_postdata();
    }

    // Iniciamos la captura de HTML
    ob_start(); 
    ?>

    <main class="bg-seccion">
        <div class="contenedor">
            <header class="menu-header">
                <!-- header y background-image -->
            </header>

            <?php 
            // Recorremos las categorías en el orden exacto definido arriba
            foreach ($categorias_config as $slug => $nombre_visual) : 
                // Si no hay productos cargados en esta categoría, la saltamos
                if (empty($grouped_menu[$slug])) continue; 
                
                $productos = $grouped_menu[$slug];
            ?>
                <section>
                    <h2 class="category-title">
                        <?php echo esc_html($nombre_visual); ?>
                    </h2>
                    
                    <div class="menu-grid">
                        <?php foreach ($productos as $producto) : ?>
                            <div class="menu-items">
                                <div class="item-header">
                                    <span class="item-name"><?php echo esc_html($producto['titulo']); ?></span>
                                    <span class="item-dots"></span>
                                    <span class="item-price">S/. <?php echo number_format((float)$producto['precio'], 2, '.', ','); ?> </span>
                                </div>
                                <div class="item-description">
                                    <?php echo wp_kses_post($producto['descripcion']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </main>

    <?php
    return ob_get_clean();
}

// Listado de Eventos
function esenciacafe_listado_eventos($cantidad = -1) {
    ?>
        <ul class="listado-grid">
            <?php
            $args = array(
                'post_type' => 'esenciacafe_eventos',
                'posts_per_page' => $cantidad
            );
            $eventos = new WP_Query($args);

            while($eventos->have_posts()) {
                $eventos->the_post();
            ?>
            <li class="card">
                <div class="card__fecha">
                    <?php
                        $hora_inicio = get_field('hora_inicio_evento');
                        $hora_fin = get_field('hora_fin_evento');
                        $icon = get_field('icono_de_evento');
                        $fecha = get_field('fecha_de_evento'); 
                    ?>
                    <?php

                    if ($fecha) {
                        $date_obj = DateTime::createFromFormat('d/m/Y', $fecha);

                        $dia = $date_obj->format('d');

                        $meses = [
                            1 => 'ENE', 2 => 'FEB', 3 => 'MAR', 4 => 'ABR',
                            5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AGO',
                            9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DIC'
                        ];

                        $mes = $meses[(int)$date_obj->format('n')];

                        echo '<div class="fecha-evento">';
                        echo '<span class="dia">' . $dia . '</span>';
                        echo '<span class="mes">' . $mes . '.</span>';
                        echo '</div>';
                    }
                    ?>
                </div>
                <div class="card__descripcion">
                    <div class="card__hora">
                        <span class="dashicons  <?php echo esc_attr($icon) ?> "></span>
                        <p class="card__hora-description"> <?php echo $hora_inicio . ' - ' . $hora_fin; ?> </p>
                    </div>
                    <h3 class="card__title"> <?php the_title(); ?> </h3>
                    <p class="content"> <?php the_content(); ?> </p>
                </div>
            </li>
            <?php
            }
            wp_reset_postdata();
            ?>
        </ul>
    <?php
}

// Función para el Home (Muestra destacados con imagen)
function get_featured_menu_items() {
    $args = array(
        'post_type'      => 'esenciacafe_menus',
        'posts_per_page'  => '6',
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'   => 'precio_especial', // Revisa que este sea el nombre de tu campo checkbox en ACF
                'value' => '1',               // 1 suele ser el valor de "verdadero" en ACF
                'compare' => '=='
            )
        )
    );

    $query = new WP_Query($args);
    $featured_items = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            $featured_items[] = array(
                'titulo' => get_the_title(),
                'contenido' => get_the_content(),
                'precio' => get_field('precio_menu'),
                'imagen' => get_the_post_thumbnail_url(get_the_ID(), 'large'), // Aquí traemos la imagen destacada
                'link'   => get_permalink()
            );
        }
        wp_reset_postdata();
    }
    return $featured_items;
}