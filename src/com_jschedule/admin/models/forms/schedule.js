jQuery(function () {
    document.formvalidator.setHandler('hour',
        function (value) {
            regex = /^\d{1,2}(\/\d{1,2})?$/;
            return regex.test(value);
        });
});