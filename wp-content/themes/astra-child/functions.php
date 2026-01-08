<?php



function start_php_session() {
    if (!session_id()) {
        session_start();
    }
}
add_action('init', 'start_php_session', 1);

/**
 * ГЛАВНАЯ ФУНКЦИЯ - перехватывает доступ к админ странице
 * Если пользователь не авторизован, перенаправляет на страницу входа
 */
function check_admin_page_protection() {
    // Проверяем, пытается ли пользователь зайти на админ страницу
    if (is_page_template('admin-page.php')) {

        // Подключаем наши функции аутентификации
        require_once get_stylesheet_directory() . '/auth.php';

        // Если не авторизован - перенаправляем на вход
        if (!is_admin_logged_in()) {
            $current_url = $_SERVER['REQUEST_URI'];
            $login_url = home_url('/admin-login/?return_to=' . urlencode($current_url));
            wp_redirect($login_url);
            exit;
        }
    }
}
// Этот хук срабатывает перед показом страницы - тут мы и проверяем доступ
add_action('template_redirect', 'check_admin_page_protection');

/**
 * Автоматически создает страницу входа при активации темы
 * Вызывается один раз при первой загрузке
 */
function create_admin_login_page() {
    // Проверяем есть ли уже страница входа
    $page = get_page_by_path('admin-login');

    if (!$page) {
        // Создаем страницу входа
        $page_data = array(
            'post_title'    => 'Admin Login', // Название страницы
            'post_name'     => 'admin-login', // ЧПУ (URL будет /admin-login/)
            'post_content'  => 'Страница входа в админку', // Содержимое
            'post_status'   => 'publish', // Опубликована
            'post_type'     => 'page', // Тип - страница
            'post_author'   => 1, // Автор - админ
            'page_template' => 'login.php' // Шаблон
        );

        $page_id = wp_insert_post($page_data);

        if ($page_id) {
            // Устанавливаем шаблон страницы
            update_post_meta($page_id, '_wp_page_template', 'login.php');
        }
    }
}
// Выполняется при активации темы
add_action('after_setup_theme', 'create_admin_login_page');






add_action( 'wp_enqueue_scripts', function() {
  wp_enqueue_style( 'child-style', get_stylesheet_uri(), [ 'astra-theme-css' ], '1.0' );
});

function get_translations_json() {
    $json_path = get_stylesheet_directory() . '/lang.json';
    if (file_exists($json_path)) {
        $json_data = file_get_contents($json_path);
        return json_decode($json_data, true);
    }
    return [];
}



// Подключение стилей родительской темы

function render_dynamic_containers($atts = array()) {
    global $wpdb;

    $table = $wpdb->prefix . 'news_containers';
    $sql = "SELECT id, img_url, title, data_event, content, btn_link FROM {$table} ORDER BY id DESC";
    $results = $wpdb->get_results($sql);

    if (empty($results)) {
        return '<p>Нет данных для отображения</p>';
    }

    $output = '<div class="main-container">';

    foreach ($results as $row) {
        $title_key   = "news_title_" . $row->id;
        $content_key = "news_content_" . $row->id;

        $output .= '<div class="inner-container">';
        $output .= '<div class="thumb"><img src="' . esc_url($row->img_url) . '" alt="Image"></div>';

        // 🔹 Заголовок с data-translate и data-original
        $output .= '<h3 class="item-title">';
        $output .= '<a href="' . esc_url($row->btn_link) . '" data-translate="' . esc_attr($title_key) . '" data-original="' . esc_attr($row->title) . '">' . esc_html($row->title) . '</a>';
        $output .= '</h3>';

        // 🔹 Дата (без перевода, она фиксированная)
        $output .= '<time class="event-date" datetime="' . esc_attr($row->data_event) . '">' . esc_html($row->data_event) . '</time>';

        // 🔹 Контент с data-translate и data-original
        $output .= '<p class="content" data-translate="' . esc_attr($content_key) . '" data-original="' . esc_attr($row->content) . '">' . esc_html($row->content) . '</p>';

        $output .= '</div>';
    }

    $output .= '</div>';

    return $output;
}
add_shortcode('dynamic_containers', 'render_dynamic_containers');


function render_dynamic_slides() {
    global $wpdb;
    $table = 'best_students';
    $sql = "SELECT id, img_url FROM `{$table}` ORDER BY id ASC";
    $results = $wpdb->get_results($sql);

    $output  = '<div class="swiper mySwiper">';         // обёртка swiper
    $output .= '<div class="swiper-wrapper">';          // обязательный wrapper

    foreach ($results as $row) {
        $output .= '<div class="swiper-slide">';        // каждый слайд
        $output .= '<img src="' . esc_url($row->img_url) . '" alt="Slide Image">';
        $output .= '</div>';
    }

    $output .= '</div>'; // swiper-wrapper
    $output .= '<div class="swiper-pagination"></div>'; // точки
    $output .= '<div class="swiper-button-next"></div>'; // стрелка вправо
    $output .= '<div class="swiper-button-prev"></div>'; // стрелка влево
    $output .= '</div>'; // swiper

    return $output;
}
add_shortcode('dynamic_slides', 'render_dynamic_slides');




add_action( 'elementor_pro/forms/form_submitted', 'form_submitted_handler', 10, 1 );


function form_submitted_handler() {
    global $wpdb;

    // Логируем POST, чтобы увидеть реальные данные
   // error_log('[EF] form_submitted $_POST: ' . print_r($_POST, true));

    // Проверяем, что это AJAX-запрос формы
    if ( empty($_POST['form_fields']) || !is_array($_POST['form_fields']) ) {
        error_log('[EF] form_fields пустые');
        return;
    }

    $fields = $_POST['form_fields'];

    // Вставляем в БД
    $result = $wpdb->insert(
        'form_requests',
        [
            'name'    => $fields['name'] ?? '',
            'email'   => $fields['email'] ?? '',
            'title'   => $fields['title'] ?? '',
            'message' => $fields['message'] ?? '',
        ]
    );

    if ( $result === false ) {
        error_log('[EF] Ошибка вставки: ' . $wpdb->last_error);
        error_log('[EF] SQL: ' . $wpdb->last_query);
    } else {
        error_log('[EF] Успешная вставка. ID: ' . $wpdb->insert_id);
    }
}

// Подключаем JS и передаём путь к JSON
function custom_language_switcher_scripts() {
    wp_enqueue_script(
        'lang-switcher',
        get_stylesheet_directory_uri() . '/lang-switcher.js',
        array('jquery'),
        null,
        true
    );

    wp_localize_script('lang-switcher', 'langData', array(
        'jsonUrl' => get_stylesheet_directory_uri() . '/lang.json'
    ));
}
add_action('wp_enqueue_scripts', 'custom_language_switcher_scripts');


// Добавляем data-translate в пункты Secondary Menu
function add_translate_switcher_to_menu($atts, $item, $args) {
    if ($args->theme_location === 'secondary_menu') {
        if ($item->title === 'Switch') {
            $atts['id'] = 'lang-switcher';
            $atts['data-translate'] = 'lang-switcher';
        } elseif (!empty($item->classes)) {
            foreach ($item->classes as $class) {
                if (strpos($class, 'translate-') === 0) {
                    $atts['data-translate'] = str_replace('translate-', '', $class);
                }
            }
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_translate_switcher_to_menu', 10, 3);




// Добавление AJAX обработчика для обновления новостей
add_action('wp_ajax_update_news_item', 'handle_update_news_item');

// Эта строка нужна для гостей:
add_action('wp_ajax_nopriv_update_news_item', 'handle_update_news_item');

function handle_update_news_item() {
    // Проверка безопасности
    if (!wp_verify_nonce($_POST['security'], 'news_edit_nonce')) {
        wp_die('Ошибка безопасности');
    }
    
    global $wpdb;
    $table_news = $wpdb->prefix . 'news_containers';
    
    // Получение и санитизация данных
    $news_id = intval($_POST['news_id']);
    $img_url = sanitize_text_field($_POST['img_url']);
    $title = sanitize_text_field($_POST['title']);
    $data_event = sanitize_text_field($_POST['data_event']);
    $content = sanitize_textarea_field($_POST['content']);
    $btn_link = esc_url_raw($_POST['btn_link']);
    
    // Обновление записи в базе данных
    $result = $wpdb->update(
        $table_news,
        array(
            'img_url' => $img_url,
            'title' => $title,
            'data_event' => $data_event,
            'content' => $content,
            'btn_link' => $btn_link
        ),
        array('id' => $news_id),
        array('%s', '%s', '%s', '%s', '%s'),
        array('%d')
    );
    
    if ($result !== false) {
        wp_send_json_success('Новость успешно обновлена');
    } else {
        wp_send_json_error('Ошибка при обновлении новости');
    }
}


// Добавление AJAX обработчика для обновления новостей
add_action('wp_ajax_update_student_item', 'handle_update_student_item');

// Эта строка нужна для гостей:
add_action('wp_ajax_nopriv_update_student_item', 'handle_update_student_item');

function handle_update_student_item() {
    // Проверка безопасности
    if (!wp_verify_nonce($_POST['security'], 'student_edit_nonce')) {
        wp_die('Ошибка безопасности');
    }
    
    global $wpdb;
    $table_students = 'best_students';
    
    // Получение и санитизация данных
    $student_id = intval($_POST['student_id']);
    $img_url = sanitize_text_field($_POST['img_url']);
    
    
    // Обновление записи в базе данных
    $result = $wpdb->update(
        $table_students,
        array(
            'img_url' => $img_url,
        ),
        array('id' => $student_id),
        array('%s'),
        array('%d')
    );
    
    if ($result !== false) {
        wp_send_json_success('Изображение успешно обновлена');
    } else {
        wp_send_json_error('Ошибка при обновлении изображения');
    }
}

// Подключение скриптов для админ страницы
add_action('wp_enqueue_scripts', 'enqueue_admin_modal_scripts');

function enqueue_admin_modal_scripts() {
    // Проверяем, что мы на нужной странице (можно добавить более точную проверку)
    if (is_page_template('admin-page.php') || is_admin()) {
        // Подключаем jQuery (если не подключен)
        wp_enqueue_script('jquery');
        
        // Подключаем наш JavaScript файл
        wp_enqueue_script(
            'modal-edit-js',
            get_stylesheet_directory_uri() . '/modal-edit.js',
            array('jquery'),
            '1.0.0',
            true
        );
        
        // Подключаем CSS стили для модального окна
        wp_enqueue_style(
            'modal-edit-css',
            get_stylesheet_directory_uri() . '/modal-styles.css',
            array(),
            '1.0.0'
        );
        
        // Передаем данные для AJAX
        wp_localize_script('modal-edit-js', 'newsEditAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('news_edit_nonce')
        ));

        wp_localize_script('modal-edit-js', 'studentEditAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('student_edit_nonce')
        ));
    }
}









