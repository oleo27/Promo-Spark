(function () {
    var popup = document.querySelector('.promo-spark--preview');
    var media = popup.querySelector('.promo-spark__media');
    var imageId = document.getElementById('ps-image-id');
    var thumbnail = document.getElementById('ps-image-preview');
    var frame;

    function field(name) {
        return document.querySelector('[name="promo_spark_settings[' + name + ']"]');
    }

    function setImage(container, url, className) {
        container.innerHTML = '';

        if (url) {
            var img = document.createElement('img');

            img.src = url;
            img.alt = '';
            img.className = className;
            container.appendChild(img);
        }
    }

    [
        ['title', '.promo-spark__content h2'],
        ['text', '.promo-spark__content p'],
        ['button_text', '.promo-spark__btn']
    ].forEach(function (pair) {
        field(pair[0]).addEventListener('input', function () {
            popup.querySelector(pair[1]).textContent = this.value;
        });
    });

    [
        ['bg_color', '--ps-bg'],
        ['text_color', '--ps-text'],
        ['btn_color', '--ps-btn']
    ].forEach(function (pair) {
        jQuery(field(pair[0])).wpColorPicker({
            change: function (event, ui) {
                popup.style.setProperty(pair[1], ui.color.toString());
            }
        });
    });

    document.getElementById('ps-image-select').addEventListener('click', function () {
        if (!frame) {
            frame = wp.media({ title: 'Wybierz zdjęcie', library: { type: 'image' }, multiple: false });

            frame.on('select', function () {
                var image = frame.state().get('selection').first().toJSON();
                var sizes = image.sizes || {};

                imageId.value = image.id;
                setImage(thumbnail, (sizes.medium || image).url, '');
                setImage(media, (sizes.large || image).url, 'promo-spark__img');
            });
        }

        frame.open();
    });

    document.getElementById('ps-image-remove').addEventListener('click', function () {
        imageId.value = 0;
        setImage(thumbnail, '', '');
        setImage(media, '', '');
    });
})();
