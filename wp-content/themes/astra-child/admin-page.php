<?php
/**
 * Template Name: Admin Database Page
 */

require_once get_stylesheet_directory() . '/auth.php';
require_admin_login();

if (isset($_GET['logout'])) {
    logout_admin();
    wp_redirect(home_url('/admin-login/'));
    exit;
}

$current_admin = get_current_admin();

get_header();
global $wpdb;

$table_news = $wpdb->prefix . 'news_containers';

if (isset($_POST['submit_news'])) {
    $img_url = sanitize_text_field($_POST['img_url']);
    $title = sanitize_text_field($_POST['title']);
    $data_event = sanitize_text_field($_POST['data_event']);
    $content = sanitize_textarea_field($_POST['content']);
    $btn_link = esc_url_raw($_POST['btn_link']);

    $wpdb->insert(
        $table_news,
        [
            'img_url' => 'http://wordpress/wp-content/uploads/2025/09/' . $img_url,
            'title' => $title,
            'data_event' => $data_event,
            'content' => $content,
            'btn_link' => $btn_link,
        ]
    );
    echo '<div class="success-message">Новость добавлена!</div>';
}

if (isset($_GET['delete_news'])) {
    $id = intval($_GET['delete_news']);
    $wpdb->delete($table_news, ['id' => $id]);
    echo '<div class="success-message">Новость удалена!</div>';
}

$news = $wpdb->get_results("SELECT * FROM $table_news ORDER BY id DESC");

$table_students = 'best_students';

if (isset($_POST['submit_student'])) {
    $img_url = 'http://wordpress/wp-content/uploads/2025/09/' . sanitize_text_field($_POST['student_img']);
    $wpdb->insert($table_students, ['img_url' => $img_url]);
    echo '<div class="success-message">Студент добавлен!</div>';
}

if (isset($_GET['delete_student'])) {
    $id = intval($_GET['delete_student']);
    $wpdb->delete($table_students, ['id' => $id]);
    echo '<div class="success-message">Студент удален!</div>';
}

$students = $wpdb->get_results("SELECT * FROM $table_students ORDER BY id DESC");

$table_requests = 'form_requests';
$requests = $wpdb->get_results("SELECT * FROM $table_requests ORDER BY created_at DESC");
?>

<div class="admin-database-page">
    <div class="admin-header">
        <div>
            <h1>🛡️ Админ панель</h1>
            <p>Управление содержимым сайта</p>
        </div>
        <div class="admin-info">
            <span>👤 <?php echo esc_html($current_admin['username']); ?></span>
            <span>📧 <?php echo esc_html($current_admin['email']); ?></span>
            <a href="?logout=1" class="logout-link" onclick="return confirm('Выйти из админки?')">Выход</a>
        </div>
    </div>

    <div class="admin-section">
        <h2>📰 Управление новостями</h2>

        <form method="post" class="admin-form">
            <input type="text" name="img_url" placeholder="Название файла изображения" required>
            <input type="text" name="title" placeholder="Заголовок новости" required>
            <input type="text" name="data_event" placeholder="Дата события" required>
            <input type="text" name="content" placeholder="Содержание новости" required>
            <input type="url" name="btn_link" placeholder="Ссылка кнопки" required>
            <input type="submit" name="submit_news" value="Добавить новость">
        </form>

        <h3>📋 Список новостей</h3>
        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Изображение</th>
                <th>Заголовок</th>
                <th>Дата</th>
                <th>Контент</th>
                <th>Редактировать</th>
                <th>Удалить</th>
            </tr>
            <?php foreach ($news as $row): ?>
                <tr>
                    <td><?= $row->id ?></td>
                    <td style="max-width:150px; overflow:hidden; font-size:12px;">
                        <?= esc_html($row->img_url) ?>
                    </td>
                    <td><?= esc_html($row->title) ?></td>
                    <td><?= esc_html($row->data_event) ?></td>
                    <td style="max-width:200px; overflow:hidden;">
                        <?= esc_html($row->content) ?>
                    </td>
                    <td>
                        <button type="button" class="edit-news-btn" data-news-id="<?= $row->id ?>"
                                data-btn-link="<?= esc_url($row->btn_link) ?>">
                            Редактировать
                        </button>
                    </td>
                    <td>
                        <a href="?delete_news=<?= $row->id ?>" class="delete-link"
                           onclick="return confirm('Удалить эту новость?')">
                            Удалить
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="admin-section">
        <h2>🎓 Лучшие студенты</h2>

        <form method="post" class="admin-form">
            <input type="text" name="student_img" placeholder="Название файла изображения студента" required>
            <input type="submit" name="submit_student" value="Добавить студента">
        </form>

        <h3>👥 Список студентов</h3>
        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>URL изображения</th>
                <th>Редактировать</th>
                <th>Удалить</th>
            </tr>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td><?= $row->id ?></td>
                    <td><?= esc_html($row->img_url) ?></td>
                    <td>
                        <button type="button" class="edit-student-btn" data-student-id="<?= $row->id ?>">
                            Редактировать
                        </button>
                    </td>
                    <td>
                        <a href="?delete_student=<?= $row->id ?>" class="delete-link"
                           onclick="return confirm('Удалить этого студента?')">
                            Удалить
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="admin-section">
        <h2>📝 Заявки с форм</h2>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Заголовок</th>
                <th>Сообщение</th>
                <th>Дата</th>
            </tr>
            <?php foreach ($requests as $row): ?>
                <tr>
                    <td><?= $row->id ?></td>
                    <td><?= esc_html($row->name) ?></td>
                    <td><?= esc_html($row->email) ?></td>
                    <td><?= esc_html($row->title) ?></td>
                    <td style="max-width:200px; overflow:hidden;">
                        <?= esc_html($row->message) ?>
                    </td>
                    <td><?= esc_html($row->created_at) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php get_footer(); ?>
