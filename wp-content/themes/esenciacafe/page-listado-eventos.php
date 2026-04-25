    <?php
        /*
            Template Name: Listado Eventos
        */

         get_header(); ?>

        <main class="bg-seccion">
            <div class="contenedor">
                <div class="header-eventos">
                    <?php
                        get_template_part('template-parts/pagina');
                    ?>
                </div>
                <?php esenciacafe_listado_eventos(); ?>
            </div>
        </main>

    <?php
        get_footer();
    ?>