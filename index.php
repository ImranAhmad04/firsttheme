<!DOCTYPE html>
<html lang="<?php language_attributes();?>">
<head>
    <meta charset="UTF-8">
    <meta charset="<?php bloginfo('charset' ); ?>">
    <title><?php bloginfo('title'); ?> | <?php bloginfo('description'); ?> </title>
    <?php wp_head();?>
</head>
<body <?php body_class();?>>
    <header>
        <h1><?php bloginfo('title'); ?> </h1>
        <p> <?php bloginfo('description'); ?> </p>
    </header>

    <main>
        <?php if (have_posts()) :    
        ?>
        <?php while (have_posts()) : the_post()
        ?>
        <article>
            <h3 <?php the_title();?>>
                <p><?php the_content();?></p>
            </h3>
        </article>
        <?php endwhile ;?>
        <?php else :?>
            <h3>No post found </h3>
        <?php endif ;?>
    </main>
   
<?php wp_footer();?>
</body>
</html>