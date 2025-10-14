/*
 * Your installation or use of this SugarCRM file is subject to the applicable
 * terms available at
 * http://support.sugarcrm.com/Resources/Master_Subscription_Agreements/.
 * If you do not agree to all of the applicable terms or do not have the
 * authority to bind the entity as an authorized representative, then do not
 * install or use this SugarCRM file.
 *
 * Copyright (C) SugarCRM Inc. All rights reserved.
 */
/**
 * @class View.Views.Base.Leads.CreateView
 * @alias SUGAR.App.view.views.LeadsCreateView
 * @extends View.Views.Base.CreateView
 */
({
    extendsFrom: 'CreateView',

    myEvents: {
        'change [name=primary_address_street]': 'setmodelvalueforprimary',
        'change [name=alt_address_street]': 'setmodelvalueforalt',
        'change [data-name=first_name]': 'medicareFirstName',
        'change [data-name=last_name]': 'medicareLastName',
    },

    medicareFirstName: function ()
    {
        this.model.set("medicarecardgivenname_c", this.model.get("first_name"));
    },
    medicareLastName: function ()
    {
        this.model.set("medicarecardsurname_c", this.model.get("last_name"));
    },

    getCustomSaveOptions: function () {
        var options = {};

        if (this.context.get('prospect_id')) {
            options.params = {};
            // Needed for populating the relationship
            options.params.relate_to = 'Prospects';
            options.params.relate_id = this.context.get('prospect_id');

            this.context.unset('prospect_id');
        }


        return options;
    },

    setmodelvalueforprimary: function ()
    {
        this.model.set('primary_address_country', $("[name='primary_address_country']").val());
        this.model.set('primary_address_city', $("[name='primary_address_city']").val());
        this.model.set('primary_address_street', $("[name='primary_address_street']").val());
        this.model.set('primary_address_postalcode', $("[name='primary_address_postalcode']").val());
        this.model.set('primary_address_state', $("[name='primary_address_state']").val());


    },

    setmodelvalueforalt: function ()
    {
        this.model.set('alt_address_country', $("[name='alt_address_country']").val());
        this.model.set('alt_address_city', $("[name='alt_address_city']").val());
        this.model.set('alt_address_street', $("[name='alt_address_street']").val());
        this.model.set('alt_address_postalcode', $("[name='alt_address_postalcode']").val());
        this.model.set('alt_address_state', $("[name='alt_address_state']").val());


    },

    save: function ()
    {
        var primaryEmail = "";

        var emailArray = this.model.get('email');
        if (!_.isEmpty(emailArray))
        {
            _.each(emailArray, function (email)
            {
                if (email.primary_address)
                {
                    primaryEmail = email.email_address;

                }
            }, this);
        }
        phone_mobile = this.model.get("phone_mobile");
        lead_id = this.model.get("id");
        first_name = this.model.get("first_name");
        last_name = this.model.get("last_name");
        var self = this;

        if (primaryEmail != "" || phone_mobile != "" || first_name != "" || last_name != "")
        { ///leadid: lead_id , email: primaryEmail, mobile: phone_mobile
            app.api.call('GET', app.api.buildURL('Leads/duplicateLeadCheck?' + 'leadid=' + lead_id + '&email=' + primaryEmail + '&mobile=' + phone_mobile + '&first_name=' + first_name + '&last_name=' + last_name), null, {
                success: _.bind(function (response) {
                    console.log("Response is " + response.status);
                    console.log(response)
                    if (response.status == 'ERROR') {
                        app.alert.show('get_confirmation_as_error_for_duplicate', {
                            level: 'confirmation',
                            messages: response.msg,
                            autoClose: false,
                            onConfirm: function () {

                                self._super('save');

                            },
                            onCancel: function () {

                            }
                        });

                    } else
                    {

                        self._super('save');
                    }

                }, this)
            });

        } else
        {
            this._super('save');
        }
    },

    initialize: function (options) {
        this._super('initialize', [options]);
        this.collection.on('data:sync:complete', this.checkUserRoleAndSetVisibility, this);
        this.model.on("change:birthdate", this.setLHSvalue, this);
        app.error.errorName2Keys['required_error'] = 'Enter 4 digits for year';
        this.model.addValidationTask('check_medicarecardexpiryyear_c', _.bind(this._validateMedicareCardExpiryYear, this));

        // Check the user's role after the view is rendered
        this.on('render', this.checkUserRoleAndSetVisibility, this);


        if (this.events) {
            // Extend events hash with my events if one already exists  
            _.extend(this.events, this.myEvents)
        } else {
            // Otherwise, just use my events  
            this.events = this.myEvents;
        }


    },

    _validateMedicareCardExpiryYear: function (fields, errors, callback) {
        var expiryYear = this.model.get('medicarecardexpiryyear_c');
        
        if (expiryYear && expiryYear.toString().length < 4) {
            errors['medicarecardexpiryyear_c'] = errors['medicarecardexpiryyear_c'] || {};
            errors['medicarecardexpiryyear_c'].required_error = true;
        }

        callback(null, fields, errors);
    },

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
    }
})
