<?php
/**
 * Template Name: Front Page
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div class="body-container">

    <section class="banner">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <h1><?php the_field('banner_H1'); ?></h1>
                    <div class="spacer-30"></div>
                    <div class="subhead"><?php the_field('banner_headline'); ?></div>
                </div>
                <div class="column-50">
                    <div class="cta">
                        <p><?php the_field('banner_cta'); ?></p>
                        <div class="spacer-15"></div>
                        <a href="tel:<?php the_field('phone_number','options'); ?>" class="btn"><?php the_field('phone_number','options'); ?></a>
                    </div>
                </div>
                <div class="spacer-60"></div>
                <div class="scroll">
                    <p>SCROLL TO LEARN MORE</p> <span class="icon-icon-arrow"></span>
                </div>
                <div class="spacer-60"></div>
                <div class="column-full">
                <?php 
                $banner = get_field('banner_image');
                if( !empty( $banner ) ): ?>
                    <img src="<?php echo esc_url($banner['url']); ?>" alt="<?php echo esc_attr($banner['alt']); ?>" class="banner-img" />
                <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="separator" id="section01">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <p class="section">Section 01</p>
                    <h2><?php the_field('section_01_headline'); ?></h2>
                </div>
                <div class="column-50">
                    <?php the_field('section_01_copy'); ?>
                    <a href="tel:<?php the_field('phone_number','options'); ?>" class="btn"><?php the_field('phone_number','options'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <section class="separator" id="section02">
        <div class="container">
            <div class="columns">
                <div class="column-50 photo">
                <?php 
                $section_02 = get_field('section_02_image');
                if( !empty( $section_02 ) ): ?>
                    <img src="<?php echo esc_url($section_02['url']); ?>" alt="<?php echo esc_attr($section_02['alt']); ?>" />
                <?php endif; ?>
                </div>
                <div class="column-50">
                    <p class="section">Section 02</p>
                    <h2><?php the_field('section_02_headline'); ?></h2>
                    <?php the_field('section_02_copy'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="case-results">
        <div class="container">
            <div class="columns">
                <div class="column-33 copy">
                    <div>
                        <?php the_field('section_03_column_1'); ?>
                    </div>
                </div>
                <?php if( have_rows('case_results') ): ?>
                <?php $n=1 ?>
                <?php while( have_rows('case_results') ): the_row(); ?>  
                    <?php $post_object = get_sub_field('case_result'); ?>
                    <?php if( $post_object ): ?>
                        <?php // override $post
                        $post = $post_object;
                        setup_postdata( $post );
                        ?>
                        <div class="column-33 highlight-box">
                            <div class="top">
                                <div class="number"><?php echo $n; ?></div>
                                <div class="image">
                                <?php 
                                $result_img = get_sub_field('case_result_image');
                                if( !empty( $result_img ) ): ?>
                                    <img src="<?php echo esc_url($result_img['url']); ?>" alt="<?php echo esc_attr($result_img['alt']); ?>" class="result-img" />
                                <?php endif; ?>
                                </div>
                            </div>
                            <div class="middle">
                                <div class="title"><?php the_title(); ?></div>
                                <div class="body"><?php the_content(); ?></div>
                            </div>
                            <div class="bottom">
                                <p class="section">
                                <?php 
                                    $terms = get_the_terms( $post->ID, 'result_category' ); 
                                    foreach($terms as $term) {
                                    echo $term->name;
                                    }
                                ?>
                                </p>
                                <div class="spacer-15"></div>
                                <a href="/results/" class="btn">READ MORE</a>
                            </div>
                        </div>
                        <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
                    <?php endif; ?>
                <?php $n++; ?>
                <?php endwhile; ?>
                <?php endif; ?> 
            </div>
        </div>
    </section>

    <section class="img-separator">
        <div class="container">
            <div class="column-full">
                <?php 
                $section03_img = get_field('section_03_banner_image');
                if( !empty( $section03_img ) ): ?>
                    <img src="<?php echo esc_url($section03_img['url']); ?>" alt="<?php echo esc_attr($section03_img['alt']); ?>" />
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="separator" id="section03">
        <div class="container">
            <div class="columns">
                <div class="column-50">
                    <p class="section">Section 03</p>
                    <h2><?php the_field('section_03_headline'); ?></h2>
                </div>
                <div class="column-50">
                    <?php the_field('section_03_copy'); ?>
                </div>
            </div>
            <div class="columns">
                <div class="column-50 photo">
                    <?php 
                    $section_03 = get_field('section_03_image');
                    if( !empty( $section_03 ) ): ?>
                        <img src="<?php echo esc_url($section_03['url']); ?>" alt="<?php echo esc_attr($section_03['alt']); ?>" />
                    <?php endif; ?>
                </div>
                <div class="column-50 testimonial-block">
                    <?php the_field('section_03_testimonials'); ?>
                    <?php if( have_rows('testimonial_scroller') ): ?>
                        <div id="testimonial-scroller">
                        <?php while( have_rows('testimonial_scroller') ): the_row(); ?>  
                            <?php $headshot = get_sub_field('testimonial_headshot'); ?>
                            <?php $post_object = get_sub_field('testimonial'); ?>
                            <?php if( $post_object ): ?>
                                <?php // override $post
                                $post = $post_object;
                                setup_postdata( $post );
                                ?>
                                <div class="column-33 highlight-box">
                                    <div class="top">
                                        <div class="number">
                                            <?php 
                                                $str = get_the_title();
                                                $first_character = mb_substr($str, 0, 1);
                                                echo $first_character;
                                            ?>
                                        </div>
                                        <div class="image">
                                            <img src="<?php echo $headshot; ?>" alt="Client testimonial" class="result-img" />
                                        </div>
                                    </div>
                                    <div class="middle">
                                        <div class="stars"></div>
                                        <div class="body"><?php the_excerpt(); ?></div>
                                    </div>
                                    <div class="bottom">
                                        <p class="section">
                                            <?php the_title(); ?>
                                        </p>
                                        <div class="spacer-15"></div>
                                        <a href="/testimonials/" class="btn">READ MORE</a>
                                    </div>
                                </div>
                                <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
                        </div>
                    <?php endif; ?> 
                    <div class="testimonial-nav"></div>
                </div>
            </div>
        </div>
    </section>

    <div class="spacer-60"></div>

    <section id="section04">
        <div class="container">
            <div class="columns">
                <div class="column-full centered">
                    <p class="section">Section 04</p>
                    <div class="spacer-break"></div>
                    <h2><?php the_field('section_04_title'); ?></h2>
                </div>

                <div class="spacer-30"></div>

                <?php if( have_rows('practice_areas') ): ?>
                <?php while( have_rows('practice_areas') ): the_row(); ?>  
                    <div class="column-50 practice-area">
                        <a href="<?php the_sub_field('practice_area_link') ?>" class="pa-top"><?php the_sub_field('practice_area'); ?><span></span></a>
                        <div class="content-box">
                            <p><?php the_sub_field('practice_area_copy_top'); ?><span class="ellipsis visible"> ...</span>
                            <span class="extra closed"><?php the_sub_field('practice_area_copy_bottom'); ?></p>
                            <div class="pa-bottom">READ MORE +</div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php endif; ?> 

            </div>
        </div>
    </section>

    <section id="section05">
        <div class="container">
            <div class="columns">
                <div class="column-full centered">
                    <p class="section">Section 05</p>
                    <div class="spacer-break"></div>
                    <h2><?php the_field('section_05_title'); ?></h2>
                </div>
            </div>
            <div class="spacer-30"></div>
            <?php if( have_rows('faqs') ): ?>
            <?php while( have_rows('faqs') ): the_row(); ?>  
            <div class="accordions">
                <div class="accordions_title"><h3><?php the_sub_field('faq_question'); ?></h3><span></span></div>
                <div class="accordions_content"><?php the_sub_field('faq_answer'); ?></div>
            </div>
            <?php endwhile; ?>
            <?php endif; ?> 
        </div>
    </section>

    <section class="separator" id="section06">
        <div class="container">
            <div class="columns">
                <div class="column-50 photo">
                <?php 
                $section_06 = get_field('section_06_image');
                if( !empty( $section_06 ) ): ?>
                    <img src="<?php echo esc_url($section_06['url']); ?>" alt="<?php echo esc_attr($section_06['alt']); ?>" />
                <?php endif; ?>
                </div>
                <div class="column-50">
                    <p class="section">Section 06</p>
                    <h2><?php the_field('section_06_headline'); ?></h2>
                    <?php the_field('section_06_copy'); ?>
                    <a href="tel:<?php the_field('phone_number','options'); ?>" class="btn"><?php the_field('phone_number','options'); ?></a>
                </div>
            </div>
        </div>
    </section>

</div><!-- #front-page -->

<?php get_footer();?>