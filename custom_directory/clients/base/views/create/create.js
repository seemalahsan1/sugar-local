({
    extendsFrom: 'CreateView',
    _renderHtml: function () {
        this._super('_renderHtml');
        my_self = this;
        $.getScript('custom/include/address-autofill/address-autofill.js', function (data, textStatus, jqxhr) {
            /*
             * The getScript is used to get address-autofill.js on the view. Every thing else is being handled in this js file.
             * Do something
             */
        });
    },
})