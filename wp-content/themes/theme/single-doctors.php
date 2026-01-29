<?php

/**
 * Template Name: Single Doctor
 * 
 * @package Doctors CPT
 */

get_header();
?>

<main id="main" class="site-main">
    <section class="single-doctors section">
        <div class="container ">
            <div id="primary" class="content-area">
    
                <div class="back-to-archive">
                    <a href="<?php echo esc_url(get_post_type_archive_link('doctors')); ?>" class="back-link">
                        <span class="arrow">←</span>
                        <?php _e('Back to all doctors', 'doctors-cpt'); ?>
                    </a>
                </div>
    
                <?php while (have_posts()) : the_post(); ?>
    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('doctor-detail'); ?>>
    
                        <header class="doctor-header">
                            <h1 class="doctor-title"><?php the_title(); ?></h1>
    
                            <div class="doctor-meta">
                                <?php
                                $specializations = get_the_terms(get_the_ID(), 'specialization');
                                $cities = get_the_terms(get_the_ID(), 'city');
                                ?>
    
                                <?php if ($specializations && !is_wp_error($specializations)): ?>
                                    <div class="doctor-specializations">
                                        <strong><?php _e('Specializations:', 'doctors-cpt'); ?></strong>
                                        <?php
                                        $specialization_names = [];
                                        foreach ($specializations as $spec) {
                                            $specialization_names[] = '<a href="' . esc_url(get_term_link($spec)) . '">' . esc_html($spec->name) . '</a>';
                                        }
                                        echo implode(', ', $specialization_names);
                                        ?>
                                    </div>
                                <?php endif; ?>
    
                                <?php if ($cities && !is_wp_error($cities)): ?>
                                    <div class="doctor-cities">
                                        <strong><?php _e('Cities:', 'doctors-cpt'); ?></strong>
                                        <?php
                                        $city_names = [];
                                        foreach ($cities as $city) {
                                            $city_names[] = '<a href="' . esc_url(get_term_link($city)) . '">' . esc_html($city->name) . '</a>';
                                        }
                                        echo implode(', ', $city_names);
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </header>
    
                        <div class="doctor-content-wrapper">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="doctor-image">
                                    <?php the_post_thumbnail('large', ['class' => 'doctor-thumbnail']); ?>
                                </div>
                            <?php endif; ?>
    
                            <div class="doctor-details">
                                <div class="doctor-stats">
                                    <div class="stat-item">
                                        <span class="stat-label"><?php _e('Experience:', 'doctors-cpt'); ?></span>
                                        <span class="stat-value"><?php echo esc_html(get_doctor_experience()); ?> <?php _e('years', 'doctors-cpt'); ?></span>
                                    </div>
    
                                    <div class="stat-item">
                                        <span class="stat-label"><?php _e('Price from:', 'doctors-cpt'); ?></span>
                                        <span class="stat-value"><?php echo esc_html(get_doctor_price()); ?> <?php _e('currency', 'doctors-cpt'); ?></span>
                                    </div>
    
                                    <div class="stat-item">
                                        <span class="stat-label"><?php _e('Rating:', 'doctors-cpt'); ?></span>
                                        <span class="stat-value rating-stars" data-rating="<?php echo esc_attr(get_doctor_rating()); ?>">
                                            <?php echo esc_html(get_doctor_rating()); ?>/5
                                        </span>
                                    </div>
                                </div>
    
                                <?php if (has_excerpt()): ?>
                                    <div class="doctor-excerpt">
                                        <h3><?php _e('About doctor', 'doctors-cpt'); ?></h3>
                                        <?php the_excerpt(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
    
                        <div class="doctor-content">
                            <h3><?php _e('Detailed information', 'doctors-cpt'); ?></h3>
                            <?php the_content(); ?>
                        </div>
    
                    </article>
    
                    <?php
                    // Навигация между записями
                    the_post_navigation([
                        'prev_text' => __('&larr; Previous doctor', 'doctors-cpt'),
                        'next_text' => __('Next doctor &rarr;', 'doctors-cpt'),
                    ]);
                    ?>
    
                <?php endwhile; ?>
    
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>