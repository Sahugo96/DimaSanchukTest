<?php get_header(); ?>



<main id="main" class="main site-main">
    <section class="doctors-archive section">
        <div id="primary" class="container content-area">

            <header class="page-header">
                <h1 class="page-title">
                    <?php
                    if (is_tax('specialization')) {
                        single_term_title('Specialization: ');
                    } elseif (is_tax('city')) {
                        single_term_title('City: ');
                    } else {
                        post_type_archive_title('Doctors');
                    }
                    ?>
                </h1>

                <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
            </header>

            <?php
            // Получаем базовый URL для формы
            $base_url = home_url('/');

            // Если это архив врачей (не таксономия), добавляем post_type в action
            if (is_post_type_archive('doctors')) {
                $base_url = add_query_arg('post_type', 'doctors', home_url('/'));
            }
            // Если это таксономия, используем её URL
            elseif (is_tax('specialization') || is_tax('city')) {
                $base_url = get_term_link(get_queried_object());
            }

            // Фильтры
            $current_specialization = isset($_GET['specialization']) ? sanitize_text_field($_GET['specialization']) : '';
            $current_city = isset($_GET['city']) ? sanitize_text_field($_GET['city']) : '';
            $current_sort = isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : '';

            // Проверяем, есть ли активные фильтры
            $active_filters = false;
            if (!empty($current_specialization) || !empty($current_city) || !empty($current_sort)) {
                $active_filters = true;
            }
            ?>

            <form class="doctors-filters" method="get" action="<?php echo esc_url($base_url); ?>">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="specialization"><?php _e('Specialization:', 'doctors-cpt'); ?></label>
                        <select name="specialization" id="specialization">
                            <option value=""><?php _e('All specializations', 'doctors-cpt'); ?></option>
                            <?php
                            $specializations = get_terms([
                                'taxonomy' => 'specialization',
                                'hide_empty' => true,
                            ]);

                            foreach ($specializations as $spec) {
                                printf(
                                    '<option value="%s"%s>%s</option>',
                                    esc_attr($spec->slug),
                                    selected($current_specialization, $spec->slug, false),
                                    esc_html($spec->name)
                                );
                            }
                            ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="city"><?php _e('City:', 'doctors-cpt'); ?></label>
                        <select name="city" id="city">
                            <option value=""><?php _e('All cities', 'doctors-cpt'); ?></option>
                            <?php
                            $cities = get_terms([
                                'taxonomy' => 'city',
                                'hide_empty' => true,
                            ]);

                            foreach ($cities as $city) {
                                printf(
                                    '<option value="%s"%s>%s</option>',
                                    esc_attr($city->slug),
                                    selected($current_city, $city->slug, false),
                                    esc_html($city->name)
                                );
                            }
                            ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="sort"><?php _e('Sort by:', 'doctors-cpt'); ?></label>
                        <select name="sort" id="sort">
                            <option value=""><?php _e('Default', 'doctors-cpt'); ?></option>
                            <option value="rating" <?php selected($current_sort, 'rating'); ?>>
                                <?php _e('Rating (high to low)', 'doctors-cpt'); ?>
                            </option>
                            <option value="price" <?php selected($current_sort, 'price'); ?>>
                                <?php _e('Price (low to high)', 'doctors-cpt'); ?>
                            </option>
                            <option value="experience" <?php selected($current_sort, 'experience'); ?>>
                                <?php _e('Experience (high to low)', 'doctors-cpt'); ?>
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <button type="submit" class="filter-button">
                            <?php _e('Apply filters', 'doctors-cpt'); ?>
                        </button>

                        <?php if ($active_filters): ?>
                            <?php
                            $reset_url = is_post_type_archive('doctors')
                                ? add_query_arg('post_type', 'doctors', home_url('/'))
                                : (is_tax('specialization') || is_tax('city') ? get_term_link(get_queried_object()) : home_url('/'));
                            ?>
                            <a href="<?php echo esc_url($reset_url); ?>" class="reset-button">
                                <?php _e('Reset filters', 'doctors-cpt'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Скрытое поле для сохранения post_type при фильтрации -->
                <?php if (is_post_type_archive('doctors')): ?>
                    <input type="hidden" name="post_type" value="doctors">
                <?php endif; ?>

                <!-- Сохраняем текущую таксономию, если мы на странице таксономии -->
                <?php if (is_tax()): ?>
                    <?php
                    $term = get_queried_object();
                    if ($term && isset($term->taxonomy) && isset($term->slug)):
                        // Для иерархических таксономий используем term_id, для неиерархических - slug
                        $field = 'hierarchical' === $term->taxonomy && $term->hierarchical ? 'term_id' : 'slug';
                        $value = 'term_id' === $field ? $term->term_id : $term->slug;
                    ?>
                        <input type="hidden" name="<?php echo esc_attr($term->taxonomy); ?>"
                            value="<?php echo esc_attr($value); ?>">
                    <?php endif; ?>
                <?php endif; ?>
            </form>

            <?php if (have_posts()) : ?>

                <div class="doctors-grid">
                    <?php while (have_posts()) : the_post(); ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class('doctor-card'); ?>>

                            <?php if (has_post_thumbnail()): ?>
                                <div class="doctor-card-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium', ['class' => 'doctor-thumbnail']); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="doctor-card-content">
                                <h2 class="doctor-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>

                                <?php
                                $specializations = get_the_terms(get_the_ID(), 'specialization');
                                if ($specializations && !is_wp_error($specializations)):
                                    $spec_names = [];
                                    $count = 0;
                                    foreach ($specializations as $spec) {
                                        if ($count >= 2) break;
                                        $spec_names[] = esc_html($spec->name);
                                        $count++;
                                    }
                                    if (!empty($spec_names)):
                                ?>
                                        <div class="doctor-card-specialization">
                                            <?php echo implode(', ', $spec_names); ?>
                                        </div>
                                <?php endif;
                                endif; ?>

                                <div class="doctor-card-meta">
                                    <div class="meta-item">
                                        <span class="meta-label"><?php _e('Experience:', 'doctors-cpt'); ?></span>
                                        <span class="meta-value"><?php echo esc_html(get_doctor_experience()); ?> <?php _e('years', 'doctors-cpt'); ?></span>
                                    </div>

                                    <div class="meta-item">
                                        <span class="meta-label"><?php _e('Price from:', 'doctors-cpt'); ?></span>
                                        <span class="meta-value"><?php echo esc_html(get_doctor_price()); ?> <?php _e('currency', 'doctors-cpt'); ?></span>
                                    </div>

                                    <div class="meta-item">
                                        <span class="meta-label"><?php _e('Rating:', 'doctors-cpt'); ?></span>
                                        <span class="meta-value rating-stars" data-rating="<?php echo esc_attr(get_doctor_rating()); ?>">
                                            <?php echo esc_html(get_doctor_rating()); ?>/5
                                        </span>
                                    </div>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="doctor-card-link">
                                    <?php _e('View profile', 'doctors-cpt'); ?>
                                </a>
                            </div>

                        </article>

                    <?php endwhile; ?>
                </div>

                <?php
                global $wp_query;
                
                // Пагинация с сохранением всех параметров
                $big = 999999999;
                $base_args = [
                    'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                    'format'  => '?paged=%#%',
                    'current' => max(1, get_query_var('paged')),
                    'total'   => $wp_query->max_num_pages,
                    'mid_size' => 3,
                    'prev_text' => __('&larr; Previous', 'doctors-cpt'),
                    'next_text' => __('Next &rarr;', 'doctors-cpt'),
                ];

                // Добавляем аргументы фильтров
                $add_args = [];

                // Сохраняем post_type в пагинации
                if (is_post_type_archive('doctors')) {
                    $add_args['post_type'] = 'doctors';
                }

                // Добавляем фильтры
                if (!empty($current_specialization)) {
                    $add_args['specialization'] = $current_specialization;
                }
                if (!empty($current_city)) {
                    $add_args['city'] = $current_city;
                }
                if (!empty($current_sort)) {
                    $add_args['sort'] = $current_sort;
                }

                // Если мы на странице таксономии, добавляем её параметры
                if (is_tax()) {
                    $term = get_queried_object();
                    if ($term && isset($term->taxonomy)) {
                        $field = 'hierarchical' === $term->taxonomy && $term->hierarchical ? 'term_id' : 'slug';
                        $value = 'term_id' === $field ? $term->term_id : $term->slug;
                        $add_args[$term->taxonomy] = $value;
                    }
                }

                if (!empty($add_args)) {
                    $base_args['add_args'] = $add_args;
                }

                echo '<div class="pagination">' . paginate_links($base_args) . '</div>';
                ?>

            <?php else : ?>

                <div class="no-results">
                    <p><?php _e('No doctors found.', 'doctors-cpt'); ?></p>

                    <?php if ($active_filters): ?>
                        <?php
                        $clear_url = is_post_type_archive('doctors')
                            ? add_query_arg('post_type', 'doctors', home_url('/'))
                            : (is_tax('specialization') || is_tax('city') ? get_term_link(get_queried_object()) : home_url('/'));
                        ?>
                        <p>
                            <a href="<?php echo esc_url($clear_url); ?>">
                                <?php _e('Try clearing filters', 'doctors-cpt'); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        </div>
    </section>
</main>

<?php get_footer(); ?>