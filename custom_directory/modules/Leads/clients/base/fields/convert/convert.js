({
    extendsFrom: 'ButtonField',
    show: function () {
        if (this.model.get('ready_to_convert_c') && this.model.get('status') != 'ConvertedToMembership') {
            this._show();
        } else {
            this.isHidden = true;
        }
    }
})