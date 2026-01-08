jQuery(document).ready(function ($) {
    let currentLang = localStorage.getItem('siteLang') || 'ru';

    function loadTranslations(lang) {
        $.getJSON(langData.jsonUrl, function (translations) {
            $('[data-translate]').each(function () {
                let key = $(this).data('translate');
                let original = $(this).data('original');

                if (translations[lang] && translations[lang][key]) {
                    // Перевод найден → ставим перевод
                    $(this).contents().filter(function () {
                        return this.nodeType === 3;
                    }).first().replaceWith(translations[lang][key] + " ");
                } else if (original) {
                    // Перевода нет → возвращаем оригинал из БД
                    $(this).contents().filter(function () {
                        return this.nodeType === 3;
                    }).first().replaceWith(original + " ");
                }
            });

            // Обновляем <title>
            if (translations[lang]['title_page']) {
                setTimeout(function () {
                    document.title = translations[lang]['title_page'];
                }, 100);
            }
        });
    }

    // Загружаем язык при старте
    loadTranslations(currentLang);

    // Клик по переключателю
    $(document).on('click', '#lang-switcher', function (e) {
        e.preventDefault();
        currentLang = (currentLang === 'ru') ? 'kz' : 'ru';
        localStorage.setItem('siteLang', currentLang);
        document.cookie = "siteLang=" + currentLang + "; path=/";
        loadTranslations(currentLang);
    });
});
