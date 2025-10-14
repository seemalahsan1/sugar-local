({
    extendsFrom: 'EmailsRecordView',

    initialize: function (options) {
        this._super('initialize', [options]);
        // Check the user's role after the view is rendered
        this.on('render', this.checkUserRoleAndSetVisibility, this);
    },

    /**
     * Function to check user role and set field visibility accordingly
     */
    checkUserRoleAndSetVisibility: function() {
        var self = this;
        // Set field visibility based on the role check
        if (this.hasRole(['DHF Senior Sales Agent'])) {
            // Show both fields if the user is in the role
            self.$('div[data-name="error"]').show();
            self.$('div[data-name="error_description"]').show();
        } else {
            // Hide both fields if the user is not in the role
            self.$('div[data-name="error"]').hide();
            self.$('div[data-name="error_description"]').hide();
        }
    },

    hasRole: function (rolesParam) {
        if (app.user.get('type') == 'admin') return true;

        roles = app.user.get('roles');

        for (var i = 0; i < rolesParam.length; i++) {

            if (roles.indexOf(rolesParam[i]) != -1) {
                return true;
            }
        }

        return false;
    },
    
})