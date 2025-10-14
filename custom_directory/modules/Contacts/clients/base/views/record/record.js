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

({
    extendsFrom: 'RecordView',

    /**
     * @inheritdoc
     */
    myEvents: {
        'change [name=primary_address_street]': 'setmodelvalueforprimary',
        'change [name=alt_address_street]': 'setmodelvalueforalt',
        'change [data-name=medicarecardnumber_c]': 'medicareValidation',
        'change [data-name=current_fund_info_frm_lead_c]': 'copyCurrentFundfromLead',

    },

    copyCurrentFundfromLead: function ()
    {

        var current_fund_info_frm_lead = this.model.get("current_fund_info_frm_lead_c");
        if (typeof current_fund_info_frm_lead != "undefined" && current_fund_info_frm_lead)
        {
            self = this;
            app.data.createBean('Leads', {id: this.model.get("leads_contacts_1leads_ida")}).fetch({
                success: _.bind(function (lead)
                {

                    self.model.set("previous_healthfund_c", lead.get("previous_healthfund_c"));
                    self.model.set("previous_healthfund_mem_id_c", lead.get("previous_healthfund_mem_id_c"));
                    self.model.set("previous_healthfund_join_dat_c", lead.get("previous_healthfund_join_dat_c"));
                }, this)});
        }


    },
    medicareValidation: function ()
    {
        pattern = /^(\d{8})(\d)/;



        medicarenumber = this.model.get("medicarecardnumber_c");
        if (medicarenumber == "" || medicarenumber.length == 0)
        {
            $('div[data-name=medicarecardnumber_c]').removeClass('edit error');
            return true;
        }

        if (medicarenumber.length == 10)
        {
            matches = pattern.exec(medicarenumber);
            //console.log("printing matches");
            //console.log(matches);
            if (matches)
            {
                base = matches[1];
                checkDigit = matches[2];
                total = 0;
                multipliers = [1, 3, 7, 9, 1, 3, 7, 9];

                for (var i = 0; i < multipliers.length; i++)
                {
                    total += base[i] * multipliers[i];
                }

                isValid = (total % 10) === Number(checkDigit);
            } else
            {
                isValid = false;
            }
        } else
        {
            isValid = false;
        }

        if (!isValid)
        {
            $('div[data-name=medicarecardnumber_c]').addClass('edit error');
        } else
        {
            $('div[data-name=medicarecardnumber_c]').removeClass('edit error');
        }
        return isValid;
    },

    initialize: function (options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this.plugins.push('ContactsPortalMetadataFilter');
        this._super('initialize', [options]);
        this.removePortalFieldsIfPortalNotActive(this.meta);
        this.collection.on('data:sync:complete', this.initializeValues, this);
        app.error.errorName2Keys['required_error'] = 'Yes is selected for Dependent Disabled. Relationship should be Dependent Disability.';
        this.model.addValidationTask('check_disability_override_c', _.bind(this._validateDependentDisability, this));


        if (this.events) {
            // Extend events hash with my events if one already exists  
            _.extend(this.events, this.myEvents)
        } else {
            // Otherwise, just use my events  
            this.events = this.myEvents;
        }

    },

    _validateDependentDisability: function (fields, errors, callback) {
        var dependent_disability = this.model.get('disability_override_c');
        var dependents = ['ASon', 'ADtr'];
        if (dependent_disability == 'Yes' && !dependents.includes(this.model.get('relationship_code_c'))) {
            errors['disability_override_c'] = errors['disability_override_c'] || {};
            errors['disability_override_c'].required_error = true;
        }

        callback(null, fields, errors);
    },

    initializeValues: function ()
    {
        this.current_membership_code = this.model.get('relationship_code_c');
    },

    handleSave: function ()
    {

        //console.log(this);
        var leadid = this.model.get('leads_contacts_1leads_ida');
        var id = this.model.get('id');

        if (this.current_membership_code == 'Membr')
        {
            app.alert.show('cannot Edit Member', {
                level: 'error',
                messages: "Membership Person with member relationship code cannot be edited. Any information update need to be done from Lead only.",
                autoClose: false,

            });
            /* 	self=this;
             
             app.api.call('create', app.api.buildURL('Leads/duplicateMemberCheck/'), {lead_id: leadid , contact_id: id}, {
             success: _.bind(function (response) {
             
             console.log(response)
             if (response.status == 'notok') {
             
             app.alert.show('dupliate_replationship_code', {
             level: 'error',
             messages: response.msg,
             autoClose: false,
             
             });
             
             
             }
             else
             {
             
             self._super('handleSave');
             }
             
             }, this)
             }); */
        } else if (this.model.get('relationship_code_c') == "Membr")
        {
            app.alert.show('cannot Edit other to Member', {
                level: 'error',
                messages: "Member Person with other type relationship code  cannot be made as Member",
                autoClose: false,

            });
        } else if (this.model.get('relationship_code_c') != "Baby" && !this.medicareValidation())
        {
            $('div[data-name=medicarecardnumber_c]').addClass('edit error');
            app.alert.show('show_error_for_medicarenumber', {
                level: 'error',
                messages: "Medicare Number is invalid",

            });


        } else
        {
            this._super('handleSave');
        }
    },

    setmodelvalueforprimary: function ()
    {
        //console.log(" primary address street in change event, try to get model" + this.model +"street" + $("[name='primary_address_country']").val());
        this.model.set('primary_address_country', $("[name='primary_address_country']").val());
        this.model.set('primary_address_city', $("[name='primary_address_city']").val());
        this.model.set('primary_address_street', $("[name='primary_address_street']").val());
        this.model.set('primary_address_postalcode', $("[name='primary_address_postalcode']").val());
        this.model.set('primary_address_state', $("[name='primary_address_state']").val());


    },

    setmodelvalueforalt: function ()
    {
        //console.log(" alt address street in change event, try to get model" + this.model +"street" + $("[name='alt_address_country']").val());
        this.model.set('alt_address_country', $("[name='alt_address_country']").val());
        this.model.set('alt_address_city', $("[name='alt_address_city']").val());
        this.model.set('alt_address_street', $("[name='alt_address_street']").val());
        this.model.set('alt_address_postalcode', $("[name='alt_address_postalcode']").val());
        this.model.set('alt_address_state', $("[name='alt_address_state']").val());

    },

})
