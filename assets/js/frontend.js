(function () {
    var popup = document.querySelector('.promo-spark');

    if (!popup) {
        return;
    }

    var closeButton = popup.querySelector('.promo-spark__close');

    closeButton.addEventListener('click', function () {
        popup.hidden = true;
    });
})();
