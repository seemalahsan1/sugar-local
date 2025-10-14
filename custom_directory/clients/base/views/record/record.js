({
    extendsFrom: 'RecordView',

    initialize: function (options) {
        this._super('initialize', [options]);
        this.context.on('button:edit_button:click', this.autofillAddress, this);
    },
    _renderHtml: function () {
        this._super('_renderHtml');
        my_self = this;
    },
    autofillAddress: function () {
        $.getScript('custom/include/address-autofill/address-autofill.js', function (data, textStatus, jqxhr) {
            /*
             * The getScript is used to get address-autofill.js on the view. Every thing else is being handled in this js file.
             * Do something
             */
        });
    },
    toggleButtons: function (enable) {
        var state = !_.isUndefined(enable) ? !enable : false;

        _.each(this.buttons, function (button) {
            var showOn = button.def.showOn;
            if (_.isUndefined(showOn) || this.currentState === showOn) {
                button.setDisabled(state);
            }
        }, this);
        this.autofillAddress();
    },
})