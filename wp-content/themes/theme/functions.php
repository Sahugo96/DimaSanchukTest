<?php
//Глобальные переменные
require_once(dirname(__FILE__) . '/inc/consts.php');
//Подключение стиоей и скриптов
require_once(dirname(__FILE__) . '/inc/enqueue.php');
//Базовые настройки
require_once(dirname(__FILE__) . '/inc/base.php');
//svg-fix
require_once(dirname(__FILE__) . '/inc/svg-fix.php');
//Строковые переводы
// require_once( dirname(__FILE__) . '/inc/translate.php');



//Обработка форм
// require_once(dirname(__FILE__) . '/inc/FormHandler.php');
//Атрибуты изображений
require_once(dirname(__FILE__) . '/inc/get/Image.php');
//Атрибуты
// require_once(dirname(__FILE__) . '/inc/get/Get.php');

// if (file_exists(dirname(__FILE__) . '/inc/importExportDatabase.php')) {
//     require_once(dirname(__FILE__) . '/inc/importExportDatabase.php');
// }


//Кастомная нарезка картинок
// require_once(dirname(__FILE__) . '/inc/customSrsetCrop.php');




// Установка количества постов на страницу архива врачей
// function set_doctors_archive_posts_per_page($query) {
//     if (!is_admin() && $query->is_main_query()) {
//         if (is_post_type_archive('doctors')) {
//             $query->set('posts_per_page', 9);
//         }
//     }
// }
// add_action('pre_get_posts', 'set_doctors_archive_posts_per_page');
