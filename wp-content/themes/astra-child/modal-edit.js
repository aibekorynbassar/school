// Модальное окно для редактирования новостей
jQuery(document).ready(function ($) {

    // Создание HTML структуры модального окна
    const modalNewsHTML = `
        <div id="editNewsModal" class="news-modal-overlay" style="display: none;">
            <div class="news-modal-content">
                <div class="news-modal-header">
                    <h2>Редактировать новость</h2>
                    <span class="news-modal-close">&times;</span>
                </div>
                <div class="news-modal-body">
                    <form id="editNewsForm">
                        <div class="form-group">
                            <label for="edit_img_url">URL изображения:</label>
                            <input type="text" id="edit_img_url" name="img_url" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_title">Заголовок:</label>
                            <input type="text" id="edit_title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_data_event">Дата события:</label>
                            <input type="text" id="edit_data_event" name="data_event" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_content">Контент:</label>
                            <textarea id="edit_content" name="content" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="edit_btn_link">Ссылка кнопки:</label>
                            <input type="url" id="edit_btn_link" name="btn_link" required>
                        </div>
                        <input type="hidden" id="edit_news_id" name="news_id">
                    </form>
                </div>
                <div class="news-modal-footer">
                    <button type="button" class="btn-cancel">Отмена</button>
                    <button type="submit" form="editNewsForm" class="btn-save">Сохранить</button>
                </div>
            </div>
        </div>
    `;

    // Добавляем модальное окно в DOM
    $('body').append(modalNewsHTML);

    // Функция открытия модального окна
    function openEditModal(newsData) {
        $('#edit_news_id').val(newsData.id);
        $('#edit_img_url').val(newsData.img_url);
        $('#edit_title').val(newsData.title);
        $('#edit_data_event').val(newsData.data_event);
        $('#edit_content').val(newsData.content);
        $('#edit_btn_link').val(newsData.btn_link);
       
        $('.news-modal-overlay').addClass('active');
        // $('#editNewsModal').fadeIn(300);
        $('body').addClass('modal-open');
    }

    // Функция закрытия модального окна
    function closeEditModal() {
        $('.news-modal-overlay').removeClass('active');
        // $('#editNewsModal').fadeOut(300);
        $('body').removeClass('modal-open');
        $('#editNewsForm')[0].reset();
    }

    // Обработчик клика по кнопке "Перейти" (теперь "Редактировать")
    $(document).on('click', '.edit-news-btn', function (e) {
        e.preventDefault();

        const newsId = $(this).data('news-id');
        const row = $(this).closest('tr');

        // Получаем данные из строки таблицы
        const newsData = {
            id: newsId,
            img_url: row.find('td:eq(1)').text().trim(),
            title: row.find('td:eq(2)').text().trim(),
            data_event: row.find('td:eq(3)').text().trim(),
            content: row.find('td:eq(4)').text().trim(),
            btn_link: $(this).data('btn-link')
        };

        openEditModal(newsData);
    });

    // Закрытие модального окна
    $(document).on('click', '.news-modal-close, .btn-cancel', function () {
        closeEditModal();
    });

    // Закрытие при клике вне модального окна
    $(document).on('click', '.news-modal-overlay', function (e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    // Закрытие по клавише Escape
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $('#editNewsModal').is(':visible')) {
            closeEditModal();
        }
    });

    // Отправка формы редактирования
    $('#editNewsForm').on('submit', function (e) {
        e.preventDefault();

        const formData = {
            action: 'update_news_item',
            security: newsEditAjax.nonce,
            news_id: $('#edit_news_id').val(),
            img_url: $('#edit_img_url').val(),
            title: $('#edit_title').val(),
            data_event: $('#edit_data_event').val(),
            content: $('#edit_content').val(),
            btn_link: $('#edit_btn_link').val()
        };

        $.ajax({
            url: newsEditAjax.ajaxurl,
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('.btn-save').prop('disabled', true).text('Сохранение...');
            },
            success: function (response) {
                if (response.success) {
                    // Обновляем строку в таблице
                    const row = $(`tr:has([data-news-id="${formData.news_id}"])`);
                    row.find('td:eq(1)').text(formData.img_url);
                    row.find('td:eq(2)').text(formData.title);
                    row.find('td:eq(3)').text(formData.data_event);
                    row.find('td:eq(4)').text(formData.content);
                    row.find('.edit-news-btn').data('btn-link', formData.btn_link);

                    closeEditModal();

                    // Показываем уведомление об успехе
                    showNotification('Новость успешно обновлена!', 'success');
                } else {
                    showNotification('Ошибка при сохранении: ' + response.data, 'error');
                }
            },
            error: function () {
                showNotification('Произошла ошибка при отправке данных', 'error');
            },
            complete: function () {
                $('.btn-save').prop('disabled', false).text('Сохранить');
            }
        });
    });

    // Функция показа уведомлений
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="news-notification ${type}">
                ${message}
            </div>
        `);

        $('body').append(notification);

        notification.fadeIn(300);

        setTimeout(function () {
            notification.fadeOut(300, function () {
                $(this).remove();
            });
        }, 3000);
    }
});


jQuery(document).ready(function ($) {
    // Создание HTML структуры модального окна
    const modalStudentHTML = `
        <div id="editStudentModal" class="student-modal-overlay" style="display: none;">
            <div class="student-modal-content">
                <div class="student-modal-header">
                    <h2>Редактировать изоброжения студентов</h2>
                    <span class="student-modal-close">&times;</span>
                </div>
                <div class="student-modal-body">
                    <form id="editStudentForm">
                        <div class="form-group">
                            <label for="edit_img">URL изображения:</label>
                            <input type="text" id="edit_img" name="img_url" required>
                        </div>
                        <input type="hidden" id="edit_student_id" name="student_id">
                    </form>
                </div>
                <div class="student-modal-footer">
                    <button type="button" class="btn-cancel">Отмена</button>
                    <button type="submit" form="editStudentForm" class="btn-save">Сохранить</button>
                </div>
            </div>
        </div>
    `;

    // Добавляем модальное окно в DOM
    $('body').append(modalStudentHTML);

    // Функция открытия модального окна
    function openStudentEditModal(studentData) {
        $('#edit_student_id').val(studentData.id);
        $('#edit_img').val(studentData.img_url);
        $('.student-modal-overlay').addClass('active');

        // $('#editStudentModal').fadeIn(300);
        $('body').addClass('modal-open');
    }

    function closeStudentEditModal() {
        $('.student-modal-overlay').removeClass('active');
        // $('#editStudentModal').fadeOut(300);
        $('body').removeClass('modal-open');
        $('#editStudentForm')[0].reset();
    }

    // Обработчик клика по кнопке Редактировать
    $(document).on('click', '.edit-student-btn', function (e) {
        e.preventDefault();

        const studentId = $(this).data('student-id');
        const row = $(this).closest('tr');

        // Получаем данные из строки таблицы
        const studentData = {
            id: studentId,
            img_url: row.find('td:eq(1)').text().trim(),
        };

        openStudentEditModal(studentData);
    });

    // Закрытие модального окна
    $(document).on('click', '.student-modal-close, .btn-cancel', function () {
        closeStudentEditModal();
    });

    // Закрытие при клике вне модального окна
    $(document).on('click', '.student-modal-overlay', function (e) {
        if (e.target === this) {
            closeStudentEditModal();
        }
    });

    // Закрытие по клавише Escape
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $('#editStudentModal').is(':visible')) {
            closeStudentEditModal();
        }
    });

    // Отправка формы редактирования
    $('#editStudentForm').on('submit', function (e) {
        e.preventDefault();

        const formData = {
            action: 'update_student_item',
            security: studentEditAjax.nonce,
            student_id: $('#edit_student_id').val(),
            img_url: $('#edit_img').val(),
        };

        $.ajax({
            url: studentEditAjax.ajaxurl,
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('.btn-save').prop('disabled', true).text('Сохранение...');
            },
            success: function (response) {
                if (response.success) {
                    // Обновляем строку в таблице
                    const row = $(`tr:has([data-student-id="${formData.student_id}"])`);
                    row.find('td:eq(1)').text(formData.img_url);

                    closeStudentEditModal();


                    // Показываем уведомление об успехе
                    showNotification('Изображение успешно обновлена!', 'success');
                } else {
                    showNotification('Ошибка при сохранении: ' + response.data, 'error');
                }

            },
            error: function () {
                showNotification('Произошла ошибка при отправке данных', 'error');
            },
            complete: function () {
                $('.btn-save').prop('disabled', false).text('Сохранить');
            }
        });
    });

    // Функция показа уведомлений
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="student-notification ${type}">
                ${message}
            </div>
        `);

        $('body').append(notification);

        notification.fadeIn(300);

        setTimeout(function () {
            notification.fadeOut(300, function () {
                $(this).remove();
            });
        }, 3000);
    }
});