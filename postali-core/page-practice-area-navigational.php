<?php
/**
 * Template Name: Practice Areas Navigational
 * @package Postali Child
 * @author Postali LLC
**/

get_header(); ?>

<div class="body-container">

    <?php get_template_part('block','banner'); ?>

    <section class="main-content">
        <div class="container">
            <div class="columns">
                <div class="column-full">
                    <?php if ( have_rows('items') ): ?>
                    <?php while ( have_rows('items') ): the_row(); ?>  
                        <div class="landing-box-container">
                            <div class="landing-box">
                            <?php if (get_sub_field('item_link')) { ?>
                            <a href="<?php the_sub_field('item_link'); ?>" title="<?php the_sub_field('item_title'); ?>">
                                <h2><?php the_sub_field('item_title'); ?></h2>
                            </a>
                            <?php } else { ?>
                                <h2><?php the_sub_field('item_title'); ?></h2>
                            <?php } ?>
                            </div>

                            <?php if ( have_rows('sub_items') ): ?>
                            <div class="accordions">
                                <div class="accordions_title"><p>View All Pages <span></span></p></div>
                                <div class="accordions_content">
                                    <ul>
                                    <?php while ( have_rows('sub_items') ): the_row(); ?>  
                                        <li><a href="<?php the_sub_field('item_link'); ?>" title="<?php the_sub_field('item_title'); ?>"><?php the_sub_field('item_title'); ?></a></li>
                                    <?php endwhile; ?>
                                    </ul>
                                </div>
                            </div>
                            <?php endif; ?> 
                        </div>
                    <?php endwhile; ?>
                    <?php endif; ?> 
                    <div class="spacer-60"></div>
                </div>
            </div>
        </div>
    </section>
    
    <?php if(get_field('include_awards','options')) : ?>
        <?php get_template_part('block','awards'); ?>
    <?php endif; ?>

</div>

<?php get_footer(); ?>