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
    initialize: function(options) {
        this.plugins = _.union(this.plugins || [], ['HistoricalSummary']);
        this._super('initialize', [options]);
		this.context.on('button:embed_sign:click',this.embeddedSign,this);

    },

	embeddedSign:function(){
		
		
		app.api.call('GET', 'rest/v10/sec_SecuredSigning/generateDocuments',null,
		{  
		success: _.bind(function(response) {  
			// here is your success code  
			
			var key = response['signing_key'][0];
			var api = response['key'];
			var secret = response['secret'];
			window.open("https://crm.skyapp.co/embeddedSecuredSign.html?signing_key="+key+"&api="+api+"&secret="+secret,"mywindow");
			console.log("Response", response);
		}, this),  
		error: _.bind(function(error) {  
			// here is your error code  
			console.log("Error", error);
		}, this),  
	});  

	}
	
	
	
})
