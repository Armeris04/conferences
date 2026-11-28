import 'bootstrap/dist/js/bootstrap.bundle.min.js';

$ (function() {
    $(document).on('click', '#logout-btn', function (e) {
        e.preventDeafault();
        $('#logout-form').trigger('submit');
    });
});