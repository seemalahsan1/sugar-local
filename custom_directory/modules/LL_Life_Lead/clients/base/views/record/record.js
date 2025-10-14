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
    initialize: function (options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this._super('initialize', [options]);
        this.context.on('button:convert_av_lead_button:click', this.convert_AV_Lead_Func, this);
        this.model.on('data:sync:complete', this.updateConvertToLeadButton, this);
        
        
    },

    updateConvertToLeadButton: function () {
        if(this.model && this.model.get('status_c') && this.model.get('status_c') == 'ConvertedToMembership') {
            $('[name="convert_av_lead_button"]').addClass("disabled");
        }
        else {
            $('[name="convert_av_lead_button"]').removeClass("disabled");
        }
    },

    convert_AV_Lead_Func: function (event) {
        console.log('convert clickeddd ');
        app.alert.show('converting_lead', {
            level: 'process',
            title: app.lang.get('LBL_CONVERTING_LEAD', this.module),
            autoClose: false
        });
        var params = {
            av_lead_id: this.model.get('id'),
        };
        var url = app.api.buildURL('convertAvLead', null, null, params);
        app.api.call('read', url, null, {
            success: _.bind(function(response) {
                console.log('11111111111100', response);
                app.alert.dismiss("converting_lead");
                app.alert.show('converting_lead', {
                    level: 'success',
                    title: app.lang.get('LBL_CONVERTING_LEAD_SUCCESSFUL', this.module),
                    autoClose: true,
                    autoCloseDelay: 5000,
                });
                this.$('[name="convert_av_lead_button"]').addClass("disabled");
                // this.model.set('sales_process_c', 'Converted to Opp');
                // this.model.set('status_c', 'ConvertedToMembership');
                // this.model.save();
                // setTimeout(this.model.save(), 1000);

                var route = app.router.buildRoute('Opportunities', response['opportunity_id']);
                app.router.navigate(route, {trigger: true, replace: true});
            }, this),
            error: function(error) {
                app.alert.show('error', {
                    level: 'error',
                    messages: error.message,
                    autoClose: true,
                    autoCloseDelay: 5000,
                });
            }
        });
    },

    // redirectToOpportunity: function($module, $id) {

    // },

})
