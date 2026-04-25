<!DOCTYPE html>
<html <?php language_attributes(); ?> >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php 
    if ( is_home() ) {
        echo get_bloginfo('description');
    } elseif ( is_singular() ) {
        echo wp_strip_all_tags( get_the_excerpt() );
    } else {
        echo get_bloginfo('description');
    }
?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
    <?php 
        if ( is_home() ) {
            $blog_id = get_option('page_for_posts');
            $hero_image_id = get_field('hero_image', $blog_id);
            $hero_title    = get_field('hero_title', $blog_id);
            $hero_content  = get_field('hero_content', $blog_id);
        } else {
            $hero_image_id = get_field('hero_image');
            $hero_title    = get_field('hero_title');
            $hero_content  = get_field('hero_content');
        };

        // Convertir ID a URL
        $hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'full') : '';
    ?>

    <?php if( (is_front_page() || is_home() || is_page('eventos') || is_page('sobre-nosotros') || is_page('menu')) 
          && ($hero_image_url || $hero_title || $hero_content) ): ?>
        <header class="header header-bg" style="background-image: linear-gradient( rgb( 0 0 0 / .6), rgb( 0 0 0 / .6) ), url('<?php echo esc_url($hero_image_url); ?>'); background-repeat:no-repeat; background-size:cover; background-position:center;">
            <div class="contenedor barra-navegacion">
                <div class="logo">
                    <a href="<?php echo site_url('/'); ?>"> <?php echo get_bloginfo('name'); ?> </a>
                </div>
                <button class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
                <?php
                    $args = array(
                        'theme_location' => 'menu-principal',
                        'container' => 'nav',
                        'container_class' => 'menu-principal',
                    );
                    wp_nav_menu($args);
                ?>
            </div>
            
            <div class="tagline text-center">
                <?php if($hero_title): ?>
                    <h1><?php echo esc_html($hero_title); ?></h1>
                <?php endif; ?>
                
                <?php if($hero_content): ?>
                    <p><?php echo esc_html($hero_content); ?></p>
                <?php endif; ?>
            </div>
        </header>
    <?php else: ?>
        <header class="header header-n">
            <div class="contenedor barra-navegacion barra-navegacion-n">
                <div class="logo">
                    <a href="<?php echo site_url('/'); ?>"> <?php echo get_bloginfo('name'); ?> </a>
                </div>
                
                <button class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
                <?php
                    $args = array(
                        'theme_location' => 'menu-principal',
                        'container' => 'nav',
                        'container_class' => 'menu-principal',
                    );
                    wp_nav_menu($args);
                ?>
            </div>
        </header>
    <?php endif; ?>
</body>
</html>
