({
    extendsFrom: 'EmailsComposeEmailView',

    setSubject: true,
    render: function() {
        this._super('render');
        
        if (!_.isEmpty(this.model.get('parent_type')) && !_.isEmpty(this.model.get('parent_id'))
                && !_.isEmpty(this.context) && this.context.get('create') == true && !_.isEmpty(this.context.parent)
                && !_.isEmpty(this.context.parent.get('model')) && this.setSubject) {
            this.populateFromParent(this.context.parent.get('model'));
            this.setSubject = false;
        }
        this.setDefaultParentType();
        this.checkUserRoleAndSetVisibility();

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

    setDefaultParentType: function() {
        if (!this.model.get('parent_type')) {
            this.model.set('parent_type', 'Leads');
        }
    },
    
    populateFromParent: function(relatedModel) {
        if (relatedModel.get('_module') === 'LL_Life_Lead') {
            this._populateForLead(relatedModel);
        }
        if (relatedModel.get('_module') === 'Opportunities') {
            this._populateForOpportunities(relatedModel);
        }
    },
    
    _populateForLead: function(relatedModel) {
        var config = app.metadata.getConfig(),
            keyMacro = '%1',
            macro = config.inboundEmailLifeLeadSubjectMacro,
            subject = macro + ' ' + relatedModel.get('name');;

        subject = subject.replace(keyMacro, relatedModel.get('life_lead_number'));
        this.model.set('name', subject);
    },
    
    _populateForOpportunities: function(relatedModel) {
        var config = app.metadata.getConfig(),
            keyMacro = '%1',
            macro = config.inboundEmailOpportunitySubjectMacro,
            subject = macro + ' ' + relatedModel.get('name');

        subject = subject.replace(keyMacro, relatedModel.get('opportunity_number'));
        this.model.set('name', subject);
        if (!this.isFieldPopulated('to_addresses')) {
            // no addresses, attempt to populate from opportunities_ll_life_lead_1 relationship
            var life_leads = relatedModel.getRelatedCollection('opportunities_ll_life_lead_1');

            life_leads.fetch({
                relate: true,
                success: _.bind(function(data) {
                    var toAddresses = _.map(data.models, function(model) {
                        if(_.isUndefined(model)){
                            return [];
                        }
                        return  app.data.createBean('EmailParticipants', {
                            _link: 'to',
                            parent: {
                                _acl: model.get('_acl') || {},
                                _erased_fields: model.get('_erased_fields') || [],
                                type: model.module,
                                id: model.get('id'),
                                name: model.get('full_name')
                            },
                            parent_type: model.module,
                            parent_id: model.get('id'),
                            parent_name: model.get('full_name')
                        });
                  
                  
                    }, this);
                    this.model.set('to_collection',toAddresses);
                }, this),
                fields: ['id', 'full_name', 'email']
            });
        }
    },
    /**
     * Is this field populated?
     * @param {string} fieldName
     * @return {boolean}
     */
    isFieldPopulated: function(fieldName) {
        var value = this.model.get(fieldName);

        if (value instanceof Backbone.Collection) {
            return value.length !== 0;
        } else {
            return !_.isEmpty($.trim(value));
        }
    },

    send: function() {
        var confirmationMessages = [];
        var subject = this.model.get('name') || '';
        var text = this.model.get('description') || '';
        var html = this.model.get('description_html') || '';
        var fullContent = subject + ' ' + text + ' ' + html;
        var isSubjectEmpty = _.isEmpty(subject.trim());
        // When fetching tinyMCE content, convert to jQuery Object
        // and return only if text is not empty. By wrapping the value
        // in <div> tags we remove the error if the value contains
        // no HTML markup
        var isContentEmpty = _.isEmpty($('<div>' + html + '</div>').text().trim());

        var sendEmail = _.bind(function() {
            this.model.set('state', this.STATE_READY);
            this.save();
        }, this);

        this.disableButtons();

        if (this.model.get('to_collection').length === 0 &&
            this.model.get('cc_collection').length === 0 &&
            this.model.get('bcc_collection').length === 0
        ) {
            this.model.trigger('error:validation:to_collection');
            app.alert.show('send_error', {
                level: 'error',
                messages: 'LBL_EMAIL_COMPOSE_ERR_NO_RECIPIENTS'
            });
            this.enableButtons();
        } else {
            // to/cc/bcc filled out, check other fields
            if (isSubjectEmpty && isContentEmpty) {
                confirmationMessages.push(app.lang.get('LBL_NO_SUBJECT_NO_BODY_SEND_ANYWAYS', this.module));
            } else if (isSubjectEmpty) {
                confirmationMessages.push(app.lang.get('LBL_SEND_ANYWAYS', this.module));
            } else if (isContentEmpty) {
                confirmationMessages.push(app.lang.get('LBL_NO_BODY_SEND_ANYWAYS', this.module));
            }

            if (_.isEmptyValue(this.model.get('parent_id')) && this._hasVariablesRegex.test(fullContent)) {
                confirmationMessages.push(app.lang.get('LBL_NO_RELATED_TO_WITH_TEMPLATE_SEND_ANYWAYS', this.module));
            }

            if (confirmationMessages.length > 0) {
                app.alert.show('send_confirmation', {
                    level: 'confirmation',
                    messages: confirmationMessages.join('<br />'),
                    onConfirm: sendEmail,
                    onCancel: _.bind(this.enableButtons, this)
                });
            } else {
                // All checks pass, send the email
                sendEmail();
            }
        }
    },
})

