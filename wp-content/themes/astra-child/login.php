<?php
/**
 * Template Name: Admin Login
 * Простая страница входа в админку без заморочек
 */

// Подключаем наши функции
require_once get_stylesheet_directory() . '/auth.php';

// Если уже вошел - перенаправляем в админку
if (is_admin_logged_in()) {
    $redirect_to = isset($_GET['return_to']) ? $_GET['return_to'] : '/admin-page/';
    wp_redirect(home_url($redirect_to));
    exit;
}

$error_message = '';
$success_message = '';

// Обрабатываем отправку формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Проверяем что поля заполнены
    if (empty($username) || empty($password)) {
        $error_message = 'Введите логин и пароль';
    } else {
        // Проверяем в базе данных
        $admin_data = check_admin_login($username, $password);

        if ($admin_data) {
            // Логин и пароль правильные - авторизуем
            login_admin($admin_data);
            $success_message = 'Вход выполнен успешно!';

            // Перенаправляем в админку через секунду
            $redirect_to = isset($_GET['return_to']) ? $_GET['return_to'] : '/admin-page/';
            echo '<script>setTimeout(function() { window.location.href = "' . home_url($redirect_to) . '"; }, 1000);</script>';
        } else {
            $error_message = 'Неверный логин или пароль';
        }
    }
}

get_header();
?>

<style>
/* Простые стили для страницы входа */
.login-container {
    max-width: 400px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.login-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 3px;
    font-size: 16px;
    box-sizing: border-box;
}

.login-button {
    width: 100%;
    padding: 12px;
    background: #0073aa;
    color: white;
    border: none;
    border-radius: 3px;
    font-size: 16px;
    cursor: pointer;
}

.login-button:hover {
    background: #005a87;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 3px;
    margin-bottom: 20px;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 3px;
    margin-bottom: 20px;
}

.info-box {
    background: #f0f0f0;
    padding: 15px;
    border-radius: 3px;
    margin-bottom: 20px;
    font-size: 14px;
    color: #666;
}
</style>

<div class="login-container">
    <h2>🔐 Вход в админку</h2>

    <!-- Показываем сообщения об ошибках или успехе -->
    <?php if (!empty($error_message)): ?>
        <div class="error-message"><?php echo esc_html($error_message); ?></div>
    <?php endif; ?>

    <?php if (!empty($success_message)): ?>
        <div class="success-message"><?php echo esc_html($success_message); ?> Перенаправление...</div>
    <?php endif; ?>

    <!-- Информация о тестовом доступе -->
    <div class="info-box">
        <strong>Тестовый доступ:</strong><br>
        Логин: admin<br>
        Пароль: admin123
    </div>

    <!-- Форма входа -->
    <form method="post">
        <div class="form-group">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username" required 
                   value="<?php echo isset($username) ? esc_attr($username) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="login-button">Войти</button>
    </form>

    <div class="info-box" style="margin-top: 20px;">
        <strong>Добавление новых админов:</strong><br>
        Выполните в phpMyAdmin:<br>
        <code>INSERT INTO admin_users (username, password, email) VALUES ('новый_логин', 'новый_пароль', 'email');</code>
    </div>
</div>

<?php get_footer(); ?>