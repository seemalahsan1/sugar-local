({
    extendsFrom: 'PreviewView',
    handleEdit: function () {
        this._super('handleEdit');
        my_self = this;
        this.autofillAddress();
    },
    autofillAddress: function () {
        $.getScript('custom/include/address-autofill/address-autofill.js', function (data, textStatus, jqxhr) {
            /*
             * The getScript is used to get address-autofill.js on the view. Every thing else is being handled in this js file.
             * Do something
             */
        });
    },
})