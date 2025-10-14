({
    extendsFrom: 'CallsCreateView',
    initialize: function (options) {

        this._super('initialize', [options]);
        this.model.addValidationTask('check_outcome_c', _.bind(this._doValidateCheckType, this));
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
            self.$('div[data-name="call_error"]').show();
            self.$('div[data-name="call_error_description"]').show();
        } else {
            // Hide both fields if the user is not in the role
            self.$('div[data-name="call_error"]').hide();
            self.$('div[data-name="call_error_description"]').hide();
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

    _doValidateCheckType: function (fields, errors, callback) {
        //validate requirements
        var teamName = 'DFS';
        var validationFields = ['outcome_c', 'outome_comment_c'];
        var teams = app.user.get('my_teams');
        for (var i = 0; i < teams.length; i++) {
            if (teams[i].name == teamName) {
                for (var j = 0; j < validationFields.length; j++) {
                    var field = validationFields[j];
                    if (_.isEmpty(this.model.get(field))) {
                        errors[field] = errors[field] || {};
                        errors[field].required = true;
                        console.log('required field: ' + field + ' :' + this.model.get(field));
                    }
                }
            }
        }
        callback(null, fields, errors);
    },
})