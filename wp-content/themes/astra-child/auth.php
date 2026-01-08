<?php
/**
 * Простые функции аутентификации для WordPress админки
 * Только самое необходимое без замудренностей
 */

// Настройки подключения к БД (те же что у WordPress)
$db_host = 'localhost';
$db_name = 'newordpress'; // Имя вашей БД WordPress
$db_user = 'root';      // Пользователь БД
$db_pass = '';          // Пароль БД (пустой для локалки)

/**
 * Подключение к базе данных
 * Возвращает PDO объект или false при ошибке
 */
function get_db_connection() {
    global $db_host, $db_name, $db_user, $db_pass;

    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        // Логируем ошибку
        error_log("DB Connection Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Проверка авторизации - есть ли админ в сессии
 * Возвращает true если авторизован, false если нет
 */
function is_admin_logged_in() {
    // Стартуем сессию если еще не начата
    if (!session_id()) {
        session_start();
    }

    // Проверяем есть ли в сессии данные админа
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        return true;
    }

    return false;
}

/**
 * Проверка логина и пароля в базе данных
 * Возвращает данные админа если верно, false если неверно
 */
function check_admin_login($username, $password) {
    $pdo = get_db_connection();

    if (!$pdo) {
        return false; // Ошибка подключения к БД
    }

    try {
        // Ищем админа с таким логином и паролем
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            return $admin; // Нашли админа
        } else {
            return false; // Не нашли
        }

    } catch (PDOException $e) {
        error_log("Login check error: " . $e->getMessage());
        return false;
    }
}

/**
 * Авторизация админа - создание сессии
 * Вызывается после успешной проверки логина/пароля
 */
function login_admin($admin_data) {
    // Стартуем сессию если еще не начата
    if (!session_id()) {
        session_start();
    }

    // Записываем данные в сессию
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $admin_data['id'];
    $_SESSION['admin_username'] = $admin_data['username'];
    $_SESSION['admin_email'] = $admin_data['email'];
}

/**
 * Выход из админки - удаление сессии
 */
function logout_admin() {
    // Стартуем сессию если еще не начата
    if (!session_id()) {
        session_start();
    }

    // Удаляем все данные админа из сессии
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_email']);

    // Уничтожаем сессию полностью если больше ничего нет
    if (empty($_SESSION)) {
        session_destroy();
    }
}

/**
 * Получить данные текущего админа из сессии
 * Возвращает массив с данными или null если не авторизован
 */
function get_current_admin() {
    if (!is_admin_logged_in()) {
        return null;
    }

    return [
        'id' => $_SESSION['admin_id'],
        'username' => $_SESSION['admin_username'],
        'email' => $_SESSION['admin_email']
    ];
}

/**
 * Перенаправление на страницу входа если не авторизован
 * Вызывается на защищенных страницах
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        // Запоминаем куда хотел зайти пользователь
        $return_url = $_SERVER['REQUEST_URI'];

        // Перенаправляем на страницу входа
        $login_url = home_url('/admin-login/?return_to=' . urlencode($return_url));
        wp_redirect($login_url);
        exit;
    }
}

?>