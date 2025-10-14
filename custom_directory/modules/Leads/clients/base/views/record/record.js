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

    myEvents: {
        'change [name=primary_address_street]': 'setmodelvalueforprimary',
        'change [name=alt_address_street]': 'setmodelvalueforalt',
        'change [data-name=copy_debit_to_credit_c]': 'docopydebittocredit',

        'change [data-name=debit_bank_account_name_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_account_no_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_bsb_no_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_bsb_name_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_name_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_address_c]': 'docopydebittocredit',
        'change [data-name=debit_bank_state_c]': 'docopydebittocredit',

        'change [data-name=medicarecardnumber_c]': 'medicareValidation',

        'change [data-name=first_name]': 'medicareFirstName',
        'change [data-name=last_name]': 'medicareLastName',

        /******* due to change in credit card flow *********/
        'change [data-name=debit_account_type_c]': 'getCreditCardInfo', 

    },

    
    medicareFirstName: function ()
    {
        this.model.set("medicarecardgivenname_c", this.model.get("first_name"));
    },
    medicareLastName: function ()
    {
        this.model.set("medicarecardsurname_c", this.model.get("last_name"));
    },
    getCreditCardInfo: function ()
    {
        //console.log(this.model);
        var debit_account_type = this.model.get("debit_account_type_c")
        var group_type = this.model.get("group_type_c");
        var temp_crn_number = this.model.get("temp_crn_number_c");
        if (typeof temp_crn_number == "undefined")
        {
            temp_crn_number = "";

        }
        //console.log("temp crn number is :" + temp_crn_number);
        if (debit_account_type == "Credit Card" && group_type == "Direct Debit" && temp_crn_number == "")
        {
            //console.log("in if ");
            var cardModel = app.data.createBean('CRD_CardToken');
            cardModel.set("from_lead_c", true);
            $('[name="save_button"]').trigger('click');
            self = this;
            app.drawer.open({
                layout: 'create',
                context: {
                    create: true,
                    module: 'CRD_CardToken',
                    model: cardModel
                }
            }, function (cardModel) {
                // Need to know how to check meetings note added correctly then show error here
                if (!cardModel)
                {
                    //console.log("In If block, csrdmodel not created");    
                    return;
                } else
                {
                    var cardmodelid = cardModel.attributes.model.get("id");
                    if (typeof cardmodelid != 'undefined')
                    {
                        //console.log("created");
                        self.model.set("temp_crn_number_c", cardModel.attributes.model.get("temp_crn_c"));
                        self.model.set("card_holder_name_c", cardModel.attributes.model.get("card_holder_name_c"));
                        self.model.set("card_type_c", cardModel.attributes.model.get("card_type_c"));
                        //Added or the Case 36816
                        self.model.set("credit_card_no_c", cardModel.attributes.model.get("lead_card_no_c"));
                        self.model.set("credit_card_expiry_month_c", cardModel.attributes.model.get("expiry_month_c"));
                        self.model.set("credit_card_expiry_year_c", cardModel.attributes.model.get("expiry_year_c"));
                    } else
                    {
                        //console.log("not created");
                    }
                }
            });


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
    docopydebittocredit: function ()
    {

        if (this.model.get("copy_debit_to_credit_c"))
        {
            $('[name="credit_bank_account_name_c"]').attr('readonly', true);
            $('[name="credit_bank_account_no_c"]').attr('readonly', true);
            $('[name="credit_bank_bsb_no_c"]').attr('readonly', true);
            $('[name="credit_bank_bsb_name_c"]').attr('readonly', true);
            $('[name="credit_bank_name_c"]').attr('readonly', true);
            $('[name="credit_bank_address_c"]').attr('readonly', true);
            $('[name="credit_bank_state_c"]').attr('readonly', true);

            this.model.set("credit_bank_account_name_c", this.model.get("debit_bank_account_name_c"));
            this.model.set("credit_bank_account_no_c", this.model.get("debit_bank_account_no_c"));
            this.model.set("credit_bank_bsb_no_c", this.model.get("debit_bank_bsb_no_c"));
            this.model.set("credit_bank_bsb_name_c", this.model.get("debit_bank_bsb_name_c"));
            this.model.set("credit_bank_name_c", this.model.get("debit_bank_name_c"));
            this.model.set("credit_bank_address_c", this.model.get("debit_bank_address_c"));
            this.model.set("credit_bank_state_c", this.model.get("debit_bank_state_c"));
        } else
        {

            $('[name="credit_bank_account_name_c"]').attr('readonly', false);
            $('[name="credit_bank_account_no_c"]').attr('readonly', false);
            $('[name="credit_bank_bsb_no_c"]').attr('readonly', false);
            $('[name="credit_bank_bsb_name_c"]').attr('readonly', false);
            $('[name="credit_bank_name_c"]').attr('readonly', false);
            $('[name="credit_bank_address_c"]').attr('readonly', false);
            $('[name="credit_bank_state_c"]').attr('readonly', false);
        }
    },
    /**
     * @inheritdoc
     */
    initialize: function (options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this._super('initialize', [options]);
        this.context.on('button:convert_to_membership:click', this.convert_to_membership_func, this);
        this.collection.on('data:sync:complete', this.checkandhidebuttton, this);
        this.context.on('button:cancel_button:click', this.checkandhidebuttton, this);
        this.context.on('button:edit_button:click', this.editButtonClicked, this);
        this.model.on("change:selected_campaign_id_c", this.getjoininggiftdropdown, this);   
        app.error.errorName2Keys['required_error'] = 'Enter 4 digits for year';
        this.model.addValidationTask('check_medicarecardexpiryyear_c', _.bind(this._validateMedicareCardExpiryYear, this));
        
        // Check the user's role after the view is rendered
        this.on('render', this.checkUserRoleAndSetVisibility, this);
        this.collection.on('data:sync:complete', this.checkUserRoleAndSetVisibility, this);
        if (this.events) {
            // Extend events hash with my events if one already exists  
            _.extend(this.events, this.myEvents)
        } else {
            // Otherwise, just use my events  
            this.events = this.myEvents;
        }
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


    _validateMedicareCardExpiryYear: function (fields, errors, callback) {
        var expiryYear = this.model.get('medicarecardexpiryyear_c');
        
        if (expiryYear && expiryYear.toString().length < 4) {
            errors['medicarecardexpiryyear_c'] = errors['medicarecardexpiryyear_c'] || {};
            errors['medicarecardexpiryyear_c'].required_error = true;
        }

        callback(null, fields, errors);
    },
    
    getjoininggiftdropdown: function() {
        var temp = this.model.get("selected_campaign_id_c");
        this.model.set("selected_campaign_dropdown_c", temp.toString());
    },
    
    checkandhidebuttton: function ()
    {
        var params = {
            campaign_id: this.model.get('campaign_id'),
            lead_id: this.model.get('id'),

        };
        app.api.call('create', app.api.buildURL('Leads/ConvertToMemberShipCheck/'), params, {
            success: _.bind(function (data) {

                this.prev_status = this.model.get("status");
                if(this.model.get('status') == 'ConvertedToMembership') {
                    $("[name='convert_to_membership']").hide();
                    console.log('Button Hidden');
                }
                else if(!this.model.get('ready_to_convert_c') && (data['extra_field'] == 1 && !data['user_in_team'])) {
                    $("[name='convert_to_membership']").hide();
                    console.log('Button Hidden');
                }
                else if(!this.model.get('ready_to_convert_c') && data['extra_field'] == 1 && data['user_in_team']) {
                    $("[name='convert_to_membership']").hide();
                    console.log('Button Hidden');
                }
                else if(!this.model.get('ready_to_convert_c') && data['extra_field'] == 0 && !data['user_in_team']) {
                    $("[name='convert_to_membership']").hide();
                    console.log('Button Hidden');
                }
                else if((data['extra_field'] == 0 && data['user_in_team']) || (this.model.get('ready_to_convert_c') && this.model.get('status') != 'ConvertedToMembership')) {
                    $("[name='convert_to_membership']").removeClass('btn-invisible hide');
                    $("[name='convert_to_membership']").addClass('btn-primary');
                    $("[name='convert_to_membership']").show();
                }
                
                // Allow admin to convert lead even if join date is upto 14 days prior to today
                const last14date = Date.parse(new Date()) - (14 * 24 * 60 * 60 * 1000);
                const join_date_now = Date.parse(this.model.get('join_date_c'));
                if ((data['extra_field'] == 0 && data['user_in_team'] && data['user_in_team'] && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership') || (data['extra_field'] == 0 && app.user.get('type') == 'admin' && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership')) {
                        app.api.call('GET', app.api.buildURL('Leads/' + this.model.get('id')), null, {
                        success: _.bind(function (response) {
                            if (response.status == 'ERROR') {
                                app.alert.show('Lead Record not found', {
                                    level: 'error',
                                    messages: 'Lead Record not found',
                                });
                            }
                            else {
                                const obj = JSON.parse(response.description);
                                contact_empty = 1;
                                if (obj["Contact"]) {
                                    if (Object.keys(obj["Contact"]).length == 0) {
                                        contact_empty = 1;
                                    } else {
                                        contact_empty = 0;
                                    }
                                }
                                //console.log('Obj'+response);
                                //console.log('Contact Empty:'+contact_empty);
                                //console.log('Object Key Length'+Object.keys(obj["Lead"]).length);
                                //console.log('Earlier Joining date:'+obj["Lead"]["earlier_lead_join_date"]);

                                //if (contact_empty == 1 && Object.keys(obj["Lead"]).length == 1 && obj["Lead"]["earlier_lead_join_date"] == 'Join Date must be equal or greater than today') {
                                // if(data['extra_field'] == 0 && data['user_in_team'] || this.model.get('ready_to_convert_c')) {
                                    $("[name='convert_to_membership']").removeClass('btn-invisible hide');
                                    $("[name='convert_to_membership']").addClass('btn-primary');
                                    $("[name='convert_to_membership']").show();
                                // }
                                    
                                //}
                            }
                        }, this)
                    });
                }
            }, this)
        });
    },
    getBSBDetailsforDebit: function ()
    {
        //console.log(" in get BSB details function");
        var bsb = "";
        bsb = this.model.get("debit_bank_bsb_no_c");

        if (bsb != "")
        {
            app.api.call('GET', app.api.buildURL('mem_Membership/getBSBDetails/' + bsb), null, {
                success: _.bind(function (response) {
                    //console.log("Response is ")
                    //console.log(response)
                    if (response.status == 'ERROR') {

                        app.alert.show('non_bsb_information', {
                            level: 'error',
                            messages: 'Not a valid BSB',

                        });


                    } else
                    {

                        this.mode.set("debit_bank_bsb_name_c", response.BsbName);
                        this.mode.set("debit_bank_name_c", response.InstitutionName);
                        this.mode.set("debit_bank_address_c", response.Address);
                        this.mode.set("debit_bank_state_c", response.StateCode);

                    }

                }, this)
            });
        }
    },

    getBSBDetailsforCredit: function ()
    {
        //console.log(" in get BSB details function for Credit");
        var bsb = "";
        bsb = this.model.get("credit_bank_bsb_no_c");

        if (bsb != "")
        {
            app.api.call('GET', app.api.buildURL('mem_Membership/getBSBDetails/' + bsb), null, {
                success: _.bind(function (response) {
                    //console.log("Response is ")
                    //console.log(response)
                    if (response.status == 'ERROR') {

                        app.alert.show('non_bsb_information', {
                            level: 'error',
                            messages: 'Not a valid BSB',

                        });


                    } else
                    {

                        this.mode.set("credit_bank_bsb_name_c", response.BsbName);
                        this.mode.set("credit_bank_name_c", response.InstitutionName);
                        this.mode.set("credit_bank_address_c", response.Address);
                        this.mode.set("credit_bank_state_c", response.StateCode);

                    }

                }, this)
            });
        }
    },

    handleSave: function ()
    {

        var debit_bsb = "";
        var credit_bsb = "";
        if ((this.prev_status == "ConvertedToMembership") && !this.hasRole(['Sales Manager'])) {                
            app.alert.show('show_error_for_quote_status', {
                level: 'error',
                messages: "Cannot edit as Lead already has been converted to Member",

            });
            return;
        }

        if (!this.medicareValidation())
        {
            $('div[data-name=medicarecardnumber_c]').addClass('edit error');
            app.alert.show('show_error_for_medicarenumber', {
                level: 'error',
                messages: "Medicare Number is invalid",

            });
            return;
        } else
        {
            this.$('div[data-name=medicarecardnumber_c]').removeClass('edit error');
        }
        /* console.log("previous value of debit bsb" + this.prev_debit_bsb_no + " and current valie " + this.model.get("debit_bank_bsb_no_c"));
         
         console.log("previous value of credit bsb" + this.prev_credit_bsb_no + " and current valie " + this.model.get("credit_bank_bsb_no_c"));
         
         if(this.prev_debit_bsb_no!=this.model.get("debit_bank_bsb_no_c"))
         {
         console.log(" inf debit bsb if");
         debit_bsb=this.model.get("credit_bank_bsb_no_c");
         }
         if(this.prev_credit_bsb_no!=this.model.get("credit_bank_bsb_no_c"))
         {
         console.log(" inf credit bsb if");
         credit_bsb=this.model.get("credit_bank_bsb_no_c");
         } */

        var debit_account_type = this.model.get("debit_account_type_c")
        var group_type = this.model.get("group_type_c");
        var lead_id_bsb_validation = this.model.get("id");
        var brand_select = this.model.get("brand_select_c");

        if ((debit_account_type == "Bank" && group_type == "Direct Debit") || (this.model.get("credit_bank_bsb_no_c") != "" && typeof this.model.get("credit_bank_bsb_no_c") != "undefined"))
        {

            if (debit_account_type == "Bank" && group_type == "Direct Debit")
            {
                debit_bsb = this.model.get("debit_bank_bsb_no_c");
            }
            credit_bsb = this.model.get("credit_bank_bsb_no_c");
            //console.log("debit bsb value is " + debit_bsb + " and credit bsb value is " + credit_bsb);
            if ((this.prev_status == "ConvertedToMembership") && !this.hasRole(['Sales Manager'])) {            
                app.alert.show('show_error_for_quote_status', {
                    level: 'error',
                    messages: "Cannot edit as Lead already has been converted to Member",

                });
            } else
            {

                if (debit_bsb != "" || credit_bsb != "")
                {
                    self = this;
                    //console.log("in api calling if debit bsb value is " + debit_bsb + " and credit bsb value is " + credit_bsb);
                    app.alert.show('api_in_process', {
                        level: 'process',
                        title: 'Please wait...' //change title to modify display from 'Loading...'
                    });
                    app.api.call('GET', app.api.buildURL('mem_Membership/getBSBDetails?' + 'debit_bsb=' + debit_bsb + '&credit_bsb=' + credit_bsb + '&lead_id=' + lead_id_bsb_validation + '&brand_select=' + brand_select), null, {
                        success: _.bind(function (response) {
                            app.alert.dismiss('api_in_process');
                            //console.log("Response is ")
                            //console.log(response)
                            if (response.status == 'NoAction')
                            {



                            } else if (response.status == 'NoBrandSelected')
                            {
                                temp_msg = 'No Brand Selected, so cannot get BSB validation';
                                app.alert.show('error_no_lead_bean', {
                                    level: 'error',
                                    messages: temp_msg,

                                });
                            } else
                            {
                                if (response.debit_status == "OK")
                                {
                                    //console.log("debit is ok");
                                    self.model.set("debit_bank_bsb_name_c", response.debit_BsbName);
                                    self.model.set("debit_bank_name_c", response.debit_InstitutionName);
                                    self.model.set("debit_bank_address_c", response.debit_Address);
                                    self.model.set("debit_bank_state_c", response.debit_StateCode);
                                }
                                if (response.credit_status == "OK")
                                {
                                    //console.log("credit status is ok");
                                    self.model.set("credit_bank_bsb_name_c", response.credit_BsbName);
                                    self.model.set("credit_bank_name_c", response.credit_InstitutionName);
                                    self.model.set("credit_bank_address_c", response.credit_Address);
                                    self.model.set("credit_bank_state_c", response.credit_StateCode);
                                }

                                temp_msg = "";
                                if (response.debit_status == "ERROR" && response.credit_status == "ERROR")
                                {
                                    temp_msg = 'Not valid BSB for both Debit Bank Account and Credit Bank Account';

                                    //console.log("Bothe are eror");
                                    self.model.set("debit_bank_bsb_name_c", "");
                                    self.model.set("debit_bank_name_c", "");
                                    self.model.set("debit_bank_address_c", "");
                                    self.model.set("debit_bank_state_c", "");
                                    self.model.set("credit_bank_bsb_name_c", "");
                                    self.model.set("credit_bank_name_c", "");
                                    self.model.set("credit_bank_address_c", "");
                                    self.model.set("credit_bank_state_c", "");

                                    app.alert.show('error_both_bsb_information', {
                                        level: 'error',
                                        messages: temp_msg,

                                    });
                                } else
                                {
                                    if (response.debit_status == "ERROR")
                                    {
                                        //console.log("only debit is error");
                                        temp_msg = "Not a valid BSB for Debit Bank Account";
                                        self.model.set("debit_bank_bsb_name_c", "");
                                        self.model.set("debit_bank_name_c", "");
                                        self.model.set("debit_bank_address_c", "");
                                        self.model.set("debit_bank_state_c", "");
                                        app.alert.show('error_debit_bsb_information', {
                                            level: 'error',
                                            messages: temp_msg,

                                        });
                                    }
                                    if (response.credit_status == "ERROR")
                                    {
                                        //console.log("only credit is error");
                                        temp_msg = "Not a valid BSB for Credit Bank Account";
                                        self.model.set("credit_bank_bsb_name_c", "");
                                        self.model.set("credit_bank_name_c", "");
                                        self.model.set("credit_bank_address_c", "");
                                        self.model.set("credit_bank_state_c", "");

                                        app.alert.show('error_credit_bsb_information', {
                                            level: 'error',
                                            messages: temp_msg,

                                        });
                                    }
                                }
                            }
                            self._super('handleSave');

                        }, this)
                    });

                } else
                {
                    this._super('handleSave');
                }
            }
        } else
        {
            this._super('handleSave');
        }


    },
    /* handleSave: function()
     {
     
     var primaryEmail="";; 
     var emailArray = this.model.get('email');
     if (!_.isEmpty(emailArray)) 
     {
     _.each(emailArray, function(email) 
     {
     if (email.primary_address) 
     {
     primaryEmail = email.email_address;
     
     }
     }, this);
     }
     
     phone_mobile=this.model.get("phone_mobile");
     lead_id=this.model.get("id");
     
     var self=this;
     
     if(primaryEmail !="" || phone_mobile!="")
     { ///leadid: lead_id , email: primaryEmail, mobile: phone_mobile
     app.api.call('GET', app.api.buildURL('Leads/duplicateLeadCheck?' + 'leadid=' + lead_id + '&email=' + primaryEmail + '&mobile=' + phone_mobile ), null , {
     success: _.bind(function (response) {
     console.log("Response is " + response.status);
     console.log(response)
     if (response.status == 'ERROR') {
     
     app.alert.show('show_error_for_duplicate', {
     level: 'error',
     messages: response.msg,
     
     });
     
     
     }
     else
     {
     
     self._super('handleSave');
     }
     
     }, this)
     });
     
     }
     else
     {
     this._super('handleSave');
     }
     
     
     
     }, */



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

    /**
     * Remove id, status and converted fields
     * (including associations created during conversion) when duplicating a Lead
     * @param prefill
     */
    setupDuplicateFields: function (prefill) {
        var duplicateBlackList = ['id', 'status', 'converted', 'account_id', 'opportunity_id', 'contact_id'];
        _.each(duplicateBlackList, function (field) {
            if (field && prefill.has(field)) {
                //set blacklist field to the default value if exists
                if (!_.isUndefined(prefill.fields[field]) && !_.isUndefined(prefill.fields[field].default)) {
                    prefill.set(field, prefill.fields[field].default);
                } else {
                    prefill.unset(field);
                }
            }
        });
    },

    /**
     * function to convert leads into membership
     *
     */

    convert_to_membership_func: function () {

        self = this;
        //console.log(self.model);

        var ready_to_convert = this.model.get('ready_to_convert_c');
        const last14date = Date.parse(new Date()) - (14 * 24 * 60 * 60 * 1000);
        const join_date_now = Date.parse(this.model.get('join_date_c'));
        const includesAppSupport = App.user.get('my_teams').some(item => item.name === 'App Support Staff');
         if(!includesAppSupport) {
             this.model.set('user_id_c', app.user.id);
             this.model.save();
         }
        // case 31405 : if linked rq_rate_quote is "Inactive" then don't allow to convert lead to membership
        if (this.model.get('rq_rate_quote_id_c')) {
            app.api.call('GET', app.api.buildURL('RQ_Rate_Quote/' + this.model.get('rq_rate_quote_id_c')), null, {
                success: _.bind(function (response) {
                    if (response.status == 'ERROR') {
                        app.alert.show('not ready to convert', {
                            level: 'error',
                            messages: 'Selected Quote Total to convert Record not found in Final Quote',
                        });
                    }
                    else {
                        console.log(response);
                        console.log(response.status_c);
                        
                        if (response.status_c == "Invalid") {
                            app.alert.show('not ready to convert', {
                                level: 'error',
                                messages: "Final quote is inactive",
                            });
                            return;
                        }
                        else {
                            this.convert_to_membership();
                        }
        
                    }
                }, this)
            });
        }
        // end of case 31405
        
        if (app.user.get('type') == 'admin' && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership') {
        } else {
            if (typeof ready_to_convert == "undefined")
            {
                //console.log("value uis " + ready_to_convert);
                app.alert.show('not ready to convert',
                        {
                            level: 'error',
                            messages: 'The lead is not ready to convert, please check missing information',
                            autoClose: true
                        }
                );
                return;
            } else if (!ready_to_convert)
            {
                app.alert.show('not ready to convert',
                        {
                            level: 'error',
                            messages: 'The lead is not ready to convert, please check missing information',
                            autoClose: true
                        }
                );
                return;
            }
        }
        /***** get credit card input *****/
        //$.MessageBox("A plain MessageBox can replace Javascript's window.alert(), and it looks definitely better...");


        /***** end of get credit card input *****/
        
    },
    convert_to_membership: function() {
        var button = this.$el.find('[name=convert_to_membership]');
        
        var params = {
            campaign_id: this.model.get('campaign_id'),
            lead_id: this.model.get('id'),

        };
        app.api.call('create', app.api.buildURL('Leads/ConvertToMemberShipCheck/'), params, {
            success: _.bind(function (data) {
                // Allow admin to convert lead even if join date is upto 14 days prior to today
                const last14date = Date.parse(new Date()) - (14 * 24 * 60 * 60 * 1000);
                const join_date_now = Date.parse(this.model.get('join_date_c'));
                if ((data['extra_field'] == 0 && data['user_in_team'] && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership') || (data['extra_field'] == 0 && app.user.get('type') == 'admin' && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership') || (data['extra_field'] == 0 && !data['user_in_team'] && join_date_now > last14date && this.model.get('status') != 'ConvertedToMembership' && data['campaign_field_found'] == 0)) {
                    self = this;
                    if (!self.model.get('mem_membership_leadsmem_membership_ida'))
                    {
                        var lead_id = self.model.get('id');
                        app.alert.show('sharing_process', {
                            level: 'process',
                            title: 'Please wait...',
                            autoClose: false
                        });
                        if (!_.isEmpty(button)) {
                            button.addClass('disabled');
                        }
                        app.api.timeout = 180000;
                        app.api.call('GET', app.api.buildURL('Leads/postMembershipDetails/' + lead_id), null, {
                            success: _.bind(function (response) {
                                //response comes back from your api, maybe you want to set some value on your model or alter a response?

                                if (response.status == "Error")
                                {
                                    if (!_.isEmpty(button)) {
                                        button.removeClass('disabled');
                                    }
                                    app.alert.dismiss('sharing_process');

                                    app.alert.show('failed_response',
                                            {
                                                level: 'error',
                                                messages: response.error_msg
                                                        //autoClose: true
                                            }
                                    );

                                } else
                                {

                                    app.alert.dismiss('sharing_process');

                                    app.alert.show('user_created_successfully',
                                            {
                                                level: 'success',
                                                messages: response.success_msg
                                            }
                                    );

                                    self.model.fetch(); //refreshes the lead record view
                                }


                            }, this)
                        });

                    } else if(self.model.get('status') == 'ConvertedToMembership')
                    {
                        app.alert.show('already_converted',
                                {
                                    level: 'error',
                                    messages: 'The lead is already associated/coverted with a membership ',
                                    autoClose: true
                                }
                        );
                    }
                }
            }, this)
        });
    },

    generate_quote: function ()
    {

        //console.log(this.model);


        var state = "";
        var membershipclass = "";
        var hospitalcode = "";
        var ancillarycode = "";
        var rebatelevel = "";
        var groupcode = "";
        var frequency = "";

        var state = this.model.get("primary_address_state");
        var membershipclass = this.model.get("membership_class_c");
        var hospitalcode = this.model.get("hospital_setcode_c");
        var ancillarycode = this.model.get("ancillary_setcode_c");
        var rebatelevel = this.model.get("rebate_level_c");
        var groupcode = this.model.attributes.grp_group_leads_1grp_group_ida;
        var frequency = this.model.get("frequency_c");
        //console.log("group ID is " + groupcode);
        var flag = 0;
        var msg = "To generate Rate, following inputs are required which are missing till now:" + "<br>";
        if (state == "")
        {
            flag = 1;
            msg = msg + "Primary Address State <br>";
        }
        if (membershipclass == "")
        {
            flag = 1;
            msg = msg + "Membership Class <br>";
        }
        if (hospitalcode == "")
        {
            flag = 1;
            msg = msg + "Hospital Set Code <br>";
        }
        if (ancillarycode == "")
        {
            flag = 1;
            msg = msg + "Ancillary Set Code <br>";
        }
        if (rebatelevel == "")
        {
            flag = 1;
            msg = msg + "Rebate Level <br>";
        }
        if (groupcode == "" || typeof groupcode === 'undefined')
        {
            flag = 1;
            msg = msg + "Group <br>";
        }
        if (frequency == "")
        {
            flag = 1;
            msg = msg + "Frequency<br>";
        }

        if (flag == 1)
        {
            app.alert.show('show_error_for_quote_input_missing', {
                level: 'error',
                messages: msg,

            });
        } else
        {
            app.api.call('create', app.api.buildURL('Leads/getRateCodeQuote/'), {state: state, membershipclass: membershipclass, hospitalcode: hospitalcode, ancillarycode: ancillarycode, rebatelevel: rebatelevel, groupcode: groupcode, frequency: frequency}, {
                success: _.bind(function (response)
                {
                    //console.log("return value is " + response.current_date);  
                    //console.log(response);    
                    if (response.status == "OK")
                    {
                        app.alert.show('show_error_for_quote_api', {
                            level: 'success',
                            messages: response.msg,

                        });

                        this.model.set("rate_quote_date_c", response.current_date);
                        this.model.set("product_rate_code_c", response.product_rate_code);
                        this.model.set("product_rate_code_desc_c", response.product_rate_description);

                        this.model.set("total_gross_amount_c", response.total_gross);
                        this.model.set("total_discount_amount_c", response.total_discount);
                        this.model.set("total_lhc_loading_amount_c", response.total_lhcloading);
                        this.model.set("total_rebate_amount_c", response.total_rebate);
                        this.model.set("total_subsidy_amount_c", response.total_subsidy);
                        this.model.set("total_net_amount_c", response.total_net);

                        this.model.set("hospital_gross_amount_c", response.total_gross_hospital);
                        this.model.set("hospital_discount_amount_c", response.total_discount_hospital);
                        this.model.set("hospital_lhc_loading_amount_c", response.total_lhcloading_hospital);
                        this.model.set("hospital_rebate_amount_c", response.total_rebate_hospital);
                        this.model.set("hospital_subsidy_amount_c", response.total_subsidy_hospital);
                        this.model.set("hospital_net_amount_c", response.total_net_hospital);

                        this.model.set("ancillary_gross_amount_c", response.total_gross_ancillary);
                        this.model.set("ancillary_discount_amount_c", response.total_discount_ancillary);
                        this.model.set("ancillary_lhc_loading_amount_c", response.total_lhcloading_ancillary);
                        this.model.set("ancillary_rebate_amount_c", response.total_rebate_ancillary);
                        this.model.set("ancillary_subsidy_amount_c", response.total_subsidy_ancillary);
                        this.model.set("ancillary_net_amount_c", response.total_net_ancillary);


                        this.model.save();
                        //this.model.fetch();
                    } else
                    {
                        app.alert.show('show_error_for_quote_api', {
                            level: 'error',
                            messages: response.error,

                        });
                    }

                }, this)
            });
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
