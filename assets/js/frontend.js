(function () {
    var popup = document.querySelector('.promo-spark');

    if (!popup) {
        return;
    }

    var STORAGE_KEY = 'promo_spark_shown';
    var delay = Math.max(0, parseInt(popup.dataset.delay, 10) || 0);
    var once = popup.dataset.once === '1';
    var closeButton = popup.querySelector('.promo-spark__close');

    function wasShown() {
        try {
            return sessionStorage.getItem(STORAGE_KEY) === '1';
        } catch (e) {
            return false;
        }
    }

    function rememberShown() {
        try {
            sessionStorage.setItem(STORAGE_KEY, '1');
        } catch (e) {}
    }

    if (once && wasShown()) {
        return;
    }

    closeButton.addEventListener('click', function () {
        popup.hidden = true;
    });

    setTimeout(function () {
        popup.hidden = false;

        if (once) {
            rememberShown();
        }
    }, delay * 1000);
})();
