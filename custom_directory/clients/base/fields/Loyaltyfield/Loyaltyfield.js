({
    extendsFrom: 'EnumField',
    /**
     * Called when initializing the field
     * @param options
     */
    initialize: function(options) {
        this._super('initialize', [options]);
    },

    /**
     * Called when rendering the field
     * @private
     */
    _render: function() {
        this._super('_render');
    },

    /**
     * Called when formatting the value for display
     * @param value
     */
    format: function(value) {
        idx = value;
        if (value == "") {
            idx = 0;
        }

        this.icon = this.def.icons[idx];
        this.height = this.def.icon_height;
        this.width = this.def.icon_width;

        if (this.icon == "undefined") {
            this.icon = "";
        }

        return this._super('format', [value]);
    },

    /**
     * Called when unformatting the value for storage
     * @param value
     */
    unformat: function(value) {
        return this._super('unformat', [value]);
    }
})