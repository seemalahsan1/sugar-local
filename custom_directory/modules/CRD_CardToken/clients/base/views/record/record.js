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
    extendsFrom: 'RecordView',

    initialize: function (options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this._super('initialize', [options]);
        app.error.errorName2Keys['required_error'] = 'Enter 4 digits for year';
        this.model.addValidationTask('check_expiry_year_c', _.bind(this._validateCreditCardExpiryYear, this));

    },

    _validateCreditCardExpiryYear: function (fields, errors, callback) {
        var expiryYear = this.model.get('expiry_year_c');
        
        if (expiryYear && expiryYear.toString().length < 4) {
            errors['expiry_year_c'] = errors['expiry_year_c'] || {};
            errors['expiry_year_c'].required_error = true;
        }

        callback(null, fields, errors);
    },
})
