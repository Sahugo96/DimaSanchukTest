<?php

/**
 * Plugin Name: Doctors Custom Post Type
 * Plugin URI: https://example.com
 * Description: Custom post type for doctors with taxonomies, custom fields and templates
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: doctors-cpt
 */

// Безопасность: предотвращаем прямой доступ
if (!defined('ABSPATH')) {
  exit;
}

// Константы плагина
define('DOCTORS_CPT_VERSION', '1.0.0');
define('DOCTORS_CPT_PATH', plugin_dir_path(__FILE__));
define('DOCTORS_CPT_URL', plugin_dir_url(__FILE__));

class Doctors_CPT
{

  private static $instance = null;

  public static function get_instance()
  {
    if (null === self::$instance) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  private function __construct()
  {
    add_action('init', [$this, 'register_post_type']);
    add_action('init', [$this, 'register_taxonomies']);
    add_action('add_meta_boxes', [$this, 'add_meta_boxes']);
    add_action('save_post_doctors', [$this, 'save_meta_fields']);
    add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
    add_filter('template_include', [$this, 'include_templates']);
    add_action('pre_get_posts', [$this, 'modify_archive_query']);

    // Админ-колонки
    add_filter('manage_doctors_posts_columns', [$this, 'add_admin_columns']);
    add_action('manage_doctors_posts_custom_column', [$this, 'display_admin_columns'], 10, 2);
    add_filter('manage_edit-doctors_sortable_columns', [$this, 'make_columns_sortable']);

    add_filter('redirect_canonical', [$this, 'disable_canonical_redirect_for_filters'], 10, 2);
  }

  public function disable_canonical_redirect_for_filters($redirect_url, $requested_url)
  {
    // Проверяем, находимся ли мы на архиве врачей или таксономии
    if (is_post_type_archive('doctors') || is_tax('specialization') || is_tax('city')) {
      // Если есть параметры фильтров или post_type, отключаем канонический редирект
      if (
        isset($_GET['specialization']) || isset($_GET['city']) || isset($_GET['sort']) ||
        (isset($_GET['post_type']) && $_GET['post_type'] === 'doctors')
      ) {
        return $requested_url;
      }
    }
    return $redirect_url;
  }

  /**
   * Регистрация кастомного типа записей "Доктор"
   */
  public function register_post_type()
  {
    $labels = [
      'name'               => __('Doctors', 'doctors-cpt'),
      'singular_name'      => __('Doctor', 'doctors-cpt'),
      'menu_name'          => __('Doctors', 'doctors-cpt'),
      'name_admin_bar'     => __('Doctor', 'doctors-cpt'),
      'add_new'            => __('Add New', 'doctors-cpt'),
      'add_new_item'       => __('Add New Doctor', 'doctors-cpt'),
      'new_item'           => __('New Doctor', 'doctors-cpt'),
      'edit_item'          => __('Edit Doctor', 'doctors-cpt'),
      'view_item'          => __('View Doctor', 'doctors-cpt'),
      'all_items'          => __('All Doctors', 'doctors-cpt'),
      'search_items'       => __('Search Doctors', 'doctors-cpt'),
      'parent_item_colon'  => __('Parent Doctors:', 'doctors-cpt'),
      'not_found'          => __('No doctors found.', 'doctors-cpt'),
      'not_found_in_trash' => __('No doctors found in Trash.', 'doctors-cpt')
    ];

    $args = [
      'labels'             => $labels,
      'public'             => true,
      'publicly_queryable' => true,
      'show_ui'            => true,
      'show_in_menu'       => true,
      'query_var'          => true,
      'rewrite'            => ['slug' => 'doctors'],
      'capability_type'    => 'post',
      'has_archive'        => true,
      'hierarchical'       => false,
      'menu_position'      => 20,
      'menu_icon'          => 'dashicons-businessperson',
      'supports'           => ['title', 'editor', 'thumbnail', 'excerpt'],
      'show_in_rest'       => true,
    ];

    register_post_type('doctors', $args);
  }

  /**
   * Регистрация таксономий
   * Город сделан неиерархическим (как теги), так как обычно города не имеют 
   * родительско-дочерних отношений. Если нужна иерархия (например, страна > регион > город),
   * можно сделать hierarchical=true
   */
  public function register_taxonomies()
  {
    // Таксономия: Специализация (иерархическая)
    $specialization_labels = [
      'name'              => __('Specializations', 'doctors-cpt'),
      'singular_name'     => __('Specialization', 'doctors-cpt'),
      'search_items'      => __('Search Specializations', 'doctors-cpt'),
      'all_items'         => __('All Specializations', 'doctors-cpt'),
      'parent_item'       => __('Parent Specialization', 'doctors-cpt'),
      'parent_item_colon' => __('Parent Specialization:', 'doctors-cpt'),
      'edit_item'         => __('Edit Specialization', 'doctors-cpt'),
      'update_item'       => __('Update Specialization', 'doctors-cpt'),
      'add_new_item'      => __('Add New Specialization', 'doctors-cpt'),
      'new_item_name'     => __('New Specialization Name', 'doctors-cpt'),
      'menu_name'         => __('Specializations', 'doctors-cpt'),
    ];

    register_taxonomy('specialization', ['doctors'], [
      'hierarchical'      => true,
      'labels'            => $specialization_labels,
      'show_ui'           => true,
      'show_admin_column' => true,
      'query_var'         => true,
      'rewrite'           => ['slug' => 'specialization'],
      'show_in_rest'      => true,
    ]);

    // Таксономия: Город (неиерархическая)
    $city_labels = [
      'name'              => __('Cities', 'doctors-cpt'),
      'singular_name'     => __('City', 'doctors-cpt'),
      'search_items'      => __('Search Cities', 'doctors-cpt'),
      'all_items'         => __('All Cities', 'doctors-cpt'),
      'edit_item'         => __('Edit City', 'doctors-cpt'),
      'update_item'       => __('Update City', 'doctors-cpt'),
      'add_new_item'      => __('Add New City', 'doctors-cpt'),
      'new_item_name'     => __('New City Name', 'doctors-cpt'),
      'menu_name'         => __('Cities', 'doctors-cpt'),
      'separate_items_with_commas' => __('Separate cities with commas', 'doctors-cpt'),
      'add_or_remove_items' => __('Add or remove cities', 'doctors-cpt'),
    ];

    register_taxonomy('city', ['doctors'], [
      'hierarchical'      => false, // Неиерархическая, как теги
      'labels'            => $city_labels,
      'show_ui'           => true,
      'show_admin_column' => true,
      'query_var'         => true,
      'rewrite'           => ['slug' => 'city'],
      'show_in_rest'      => true,
    ]);
  }

  /**
   * Добавление метабокса с кастомными полями
   */
  public function add_meta_boxes()
  {
    add_meta_box(
      'doctors_meta',
      __('Doctor Details', 'doctors-cpt'),
      [$this, 'render_meta_box'],
      'doctors',
      'normal',
      'high'
    );
  }

  /**
   * Отображение метабокса
   */
  public function render_meta_box($post)
  {
    // Nonce для верификации
    wp_nonce_field('doctors_meta_box', 'doctors_meta_box_nonce');

    // Получение существующих значений
    $experience = get_post_meta($post->ID, '_doctor_experience', true);
    $price = get_post_meta($post->ID, '_doctor_price', true);
    $rating = get_post_meta($post->ID, '_doctor_rating', true);

?>
    <div class="doctors-meta-fields">
      <p>
        <label for="doctor_experience"><?php _e('Experience (years):', 'doctors-cpt'); ?></label>
        <input type="number" id="doctor_experience" name="doctor_experience"
          value="<?php echo esc_attr($experience); ?>" min="0" max="100" step="0.5" />
      </p>

      <p>
        <label for="doctor_price"><?php _e('Price from:', 'doctors-cpt'); ?></label>
        <input type="number" id="doctor_price" name="doctor_price"
          value="<?php echo esc_attr($price); ?>" min="0" step="1" />
        <span><?php _e('currency', 'doctors-cpt'); ?></span>
      </p>

      <p>
        <label for="doctor_rating"><?php _e('Rating (0-5):', 'doctors-cpt'); ?></label>
        <select id="doctor_rating" name="doctor_rating">
          <?php for ($i = 0; $i <= 5; $i += 0.5): ?>
            <option value="<?php echo esc_attr($i); ?>"
              <?php selected($rating, $i); ?>>
              <?php echo esc_html($i); ?>
            </option>
          <?php endfor; ?>
        </select>
      </p>

      <style>
        .doctors-meta-fields p {
          margin-bottom: 15px;
        }

        .doctors-meta-fields label {
          display: inline-block;
          width: 150px;
          font-weight: bold;
        }

        .doctors-meta-fields input,
        .doctors-meta-fields select {
          width: 200px;
        }
      </style>
    </div>
    <?php
  }

  /**
   * Сохранение метаполей
   */
  public function save_meta_fields($post_id)
  {
    // Проверка nonce
    if (
      !isset($_POST['doctors_meta_box_nonce']) ||
      !wp_verify_nonce($_POST['doctors_meta_box_nonce'], 'doctors_meta_box')
    ) {
      return;
    }

    // Проверка автосохранения
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
      return;
    }

    // Проверка прав пользователя
    if (!current_user_can('edit_post', $post_id)) {
      return;
    }

    // Сохранение полей с санитизацией
    $fields = [
      'doctor_experience' => 'floatval',
      'doctor_price' => 'absint',
      'doctor_rating' => 'floatval'
    ];

    foreach ($fields as $field => $sanitize) {
      if (isset($_POST[$field])) {
        $value = call_user_func($sanitize, $_POST[$field]);

        // Дополнительная валидация для рейтинга
        if ($field === 'doctor_rating') {
          $value = max(0, min(5, $value));
        }

        update_post_meta($post_id, '_' . $field, $value);
      }
    }
  }

  /**
   * Подключение скриптов и стилей
   */
  public function enqueue_scripts()
  {
    if (is_post_type_archive('doctors') || is_tax('specialization') || is_tax('city') || is_singular('doctors')) {
      wp_enqueue_style(
        'doctors-cpt-style',
        DOCTORS_CPT_URL . 'assets/css/style.css',
        [],
        DOCTORS_CPT_VERSION
      );

      wp_enqueue_script(
        'doctors-cpt-script',
        DOCTORS_CPT_URL . 'assets/js/script.js',
        ['jquery'],
        DOCTORS_CPT_VERSION,
        true
      );

      // Локализация для AJAX (если понадобится)
      wp_localize_script('doctors-cpt-script', 'doctors_cpt', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('doctors_cpt_nonce')
      ]);
    }
  }

  /**
   * Подключение кастомных шаблонов
   */
  public function include_templates($template)
  {
    if (is_singular('doctors')) {
      $custom_template = DOCTORS_CPT_PATH . 'templates/single-doctors.php';
      if (file_exists($custom_template)) {
        return $custom_template;
      }
    }

    if (is_post_type_archive('doctors') || is_tax('specialization') || is_tax('city')) {
      $custom_template = DOCTORS_CPT_PATH . 'templates/archive-doctors.php';
      if (file_exists($custom_template)) {
        return $custom_template;
      }
    }

    return $template;
  }

  /**
   * Модификация запроса для архива с фильтрацией
   * Используем pre_get_posts вместо WP_Query в шаблоне, 
   * чтобы не нарушать основной цикл WordPress
   */
  public function modify_archive_query($query)
  {
    if (
      !is_admin() && $query->is_main_query() &&
      ($query->is_post_type_archive('doctors') || $query->is_tax(['specialization', 'city']))
    ) {

      // Количество элементов на странице
      $query->set('posts_per_page', 9);

      // Фильтрация по специализации
      if (!empty($_GET['specialization'])) {
        $specialization = sanitize_text_field($_GET['specialization']);
        $query->set('tax_query', [
          [
            'taxonomy' => 'specialization',
            'field' => 'slug',
            'terms' => $specialization,
          ]
        ]);
      }

      // Фильтрация по городу
      if (!empty($_GET['city'])) {
        $city = sanitize_text_field($_GET['city']);
        $tax_query = $query->get('tax_query') ?: [];
        $tax_query[] = [
          'taxonomy' => 'city',
          'field' => 'slug',
          'terms' => $city,
          'operator' => 'AND'
        ];
        $query->set('tax_query', $tax_query);
      }

      // Сортировка
      if (!empty($_GET['sort'])) {
        switch ($_GET['sort']) {
          case 'rating':
            $query->set('meta_key', '_doctor_rating');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'DESC');
            break;

          case 'price':
            $query->set('meta_key', '_doctor_price');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'ASC');
            break;

          case 'experience':
            $query->set('meta_key', '_doctor_experience');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'DESC');
            break;
        }
      }
    }
  }

  /**
   * Добавление колонок в админку
   */
  public function add_admin_columns($columns)
  {
    $new_columns = [];

    foreach ($columns as $key => $value) {
      $new_columns[$key] = $value;

      if ($key === 'title') {
        $new_columns['experience'] = __('Experience', 'doctors-cpt');
        $new_columns['price'] = __('Price', 'doctors-cpt');
        $new_columns['rating'] = __('Rating', 'doctors-cpt');
      }
    }

    return $new_columns;
  }

  /**
   * Отображение данных в админ-колонках
   */
  public function display_admin_columns($column, $post_id)
  {
    switch ($column) {
      case 'experience':
        $experience = get_post_meta($post_id, '_doctor_experience', true);
        echo $experience ? esc_html($experience) . ' ' . __('years', 'doctors-cpt') : '—';
        break;

      case 'price':
        $price = get_post_meta($post_id, '_doctor_price', true);
        echo $price ? esc_html($price) . ' ' . __('currency', 'doctors-cpt') : '—';
        break;

      case 'rating':
        $rating = get_post_meta($post_id, '_doctor_rating', true);
        echo $rating ? esc_html($rating) . '/5' : '—';
        break;
    }
  }

  /**
   * Сделать колонки сортируемыми
   */
  public function make_columns_sortable($columns)
  {
    $columns['experience'] = 'experience';
    $columns['price'] = 'price';
    $columns['rating'] = 'rating';
    return $columns;
  }

  /**
   * Вспомогательная функция: получение значения метаполя
   */
  public static function get_meta($post_id, $key, $default = '')
  {
    $value = get_post_meta($post_id, '_doctor_' . $key, true);
    return $value !== '' ? $value : $default;
  }

  // Добавьте эти методы в класс Doctors_CPT

  /**
   * Регистрация AJAX обработчиков
   */
  public function register_ajax_handlers()
  {
    add_action('wp_ajax_filter_doctors', [$this, 'ajax_filter_doctors']);
    add_action('wp_ajax_nopriv_filter_doctors', [$this, 'ajax_filter_doctors']);
  }

  /**
   * AJAX фильтрация врачей
   */
  public function ajax_filter_doctors()
  {
    // Проверка nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'doctors_cpt_nonce')) {
      wp_die('Security check failed');
    }

    // Парсим данные формы
    parse_str($_POST['form_data'], $form_data);

    // Устанавливаем параметры запроса
    $args = [
      'post_type' => 'doctors',
      'posts_per_page' => 9,
      'paged' => isset($form_data['paged']) ? absint($form_data['paged']) : 1,
    ];

    // Добавляем фильтры
    if (!empty($form_data['specialization'])) {
      $args['tax_query'][] = [
        'taxonomy' => 'specialization',
        'field' => 'slug',
        'terms' => sanitize_text_field($form_data['specialization']),
      ];
    }

    if (!empty($form_data['city'])) {
      $tax_query = isset($args['tax_query']) ? $args['tax_query'] : [];
      $tax_query[] = [
        'taxonomy' => 'city',
        'field' => 'slug',
        'terms' => sanitize_text_field($form_data['city']),
      ];
      $args['tax_query'] = $tax_query;
    }

    // Добавляем сортировку
    if (!empty($form_data['sort'])) {
      switch ($form_data['sort']) {
        case 'rating':
          $args['meta_key'] = '_doctor_rating';
          $args['orderby'] = 'meta_value_num';
          $args['order'] = 'DESC';
          break;
        case 'price':
          $args['meta_key'] = '_doctor_price';
          $args['orderby'] = 'meta_value_num';
          $args['order'] = 'ASC';
          break;
        case 'experience':
          $args['meta_key'] = '_doctor_experience';
          $args['orderby'] = 'meta_value_num';
          $args['order'] = 'DESC';
          break;
      }
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) :
      while ($query->have_posts()) : $query->the_post(); ?>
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
      <?php endwhile;
    else : ?>
      <div class="no-results">
        <p><?php _e('No doctors found.', 'doctors-cpt'); ?></p>
      </div>
<?php endif;

    $content = ob_get_clean();

    // Пагинация
    ob_start();
    $big = 999999999;
    $pagination_args = [
      'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
      'format'  => '?paged=%#%',
      'current' => $args['paged'],
      'total'   => $query->max_num_pages,
      'mid_size' => 2,
      'prev_text' => __('&larr; Previous', 'doctors-cpt'),
      'next_text' => __('Next &rarr;', 'doctors-cpt'),
    ];

    // Добавляем параметры фильтров
    $add_args = [];
    if (!empty($form_data['specialization'])) {
      $add_args['specialization'] = $form_data['specialization'];
    }
    if (!empty($form_data['city'])) {
      $add_args['city'] = $form_data['city'];
    }
    if (!empty($form_data['sort'])) {
      $add_args['sort'] = $form_data['sort'];
    }
    if (!empty($add_args)) {
      $pagination_args['add_args'] = $add_args;
    }

    echo paginate_links($pagination_args);
    $pagination = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success([
      'content' => $content,
      'pagination' => $pagination,
      'no_results' => !$query->have_posts(),
    ]);
  }
}

// Инициализация плагина
Doctors_CPT::get_instance();

// Вспомогательные функции для использования в шаблонах
if (!function_exists('get_doctor_experience')) {
  function get_doctor_experience($post_id = null)
  {
    $post_id = $post_id ?: get_the_ID();
    return Doctors_CPT::get_meta($post_id, 'experience');
  }
}

if (!function_exists('get_doctor_price')) {
  function get_doctor_price($post_id = null)
  {
    $post_id = $post_id ?: get_the_ID();
    return Doctors_CPT::get_meta($post_id, 'price');
  }
}

if (!function_exists('get_doctor_rating')) {
  function get_doctor_rating($post_id = null)
  {
    $post_id = $post_id ?: get_the_ID();
    return Doctors_CPT::get_meta($post_id, 'rating');
  }
}

// Активация плагина
register_activation_hook(__FILE__, function () {
  // При активации сбрасываем permalinks, чтобы зарегистрировать новые URL
  flush_rewrite_rules();
});

// Деактивация плагина
register_deactivation_hook(__FILE__, function () {
  flush_rewrite_rules();
});
