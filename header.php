<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

    <!-- Site Branding -->
    <div class="site-branding">

        <?php if ( has_custom_logo() ) : ?>
            <!-- Logo from Customizer -->
            <?php the_custom_logo(); ?>

        <?php else : ?>
            <!-- Site Title -->
            <h1 class="site-title">
                <a href="<?php echo esc_url( home_url('/') ); ?>">
                    <?php bloginfo('name'); ?>
                </a>
            </h1>

            <!-- Site Tagline -->
            <p class="site-description">
                <?php bloginfo('description'); ?>
            </p>
        <?php endif; ?>

    </div>

    <!-- Navigation -->
    <nav class="main-navigation">
        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'menu_class'     => 'primary-menu',
            'container'      => false,
        ]);
        ?>
    </nav>

</header>
