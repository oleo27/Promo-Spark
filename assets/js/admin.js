(function () {
    var selectButton = document.getElementById('ps-image-select');
    var removeButton = document.getElementById('ps-image-remove');
    var imageId = document.getElementById('ps-image-id');
    var preview = document.getElementById('ps-image-preview');

    if (!selectButton) {
        return;
    }

    var frame;

    selectButton.addEventListener('click', function () {
        if (!frame) {
            frame = wp.media({
                title: 'Wybierz zdjęcie',
                button: { text: 'Użyj tego zdjęcia' },
                library: { type: 'image' },
                multiple: false
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                var url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
                var img = document.createElement('img');

                img.src = url;
                img.alt = '';

                imageId.value = attachment.id;
                preview.innerHTML = '';
                preview.appendChild(img);
            });
        }

        frame.open();
    });

    removeButton.addEventListener('click', function () {
        imageId.value = 0;
        preview.innerHTML = '';
    });
})();

jQuery('.promo-spark-color').wpColorPicker();
