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
	    this.context.on('button:reload_membership:click', this.reload_membership_function, this);
    },
    
	
	
	/**
	 * function to Reload MemberShip Information 
	 *
	 */
	
	 reload_membership_function : function() {

        self = this;
		console.log(self.model);
		//Convert only if lead is already not converted to membership
	    
			if(self.model.get('membership_id'))
			{		
						var membership_id  = self.model.get('id');


								
						app.alert.show('sharing_process',{
							level: 'process',
							title: 'Please wait...',
							autoClose: false
						});

								app.api.call('GET', app.api.buildURL('mem_Membership/getMembershipDetails/'+ membership_id), null, {
									success: _.bind(function(response) {
										//response comes back from your api, maybe you want to set some value on your model or alter a response?
										console.log(response);		
										if(response.status != "OK" )
										{	

													app.alert.dismiss('sharing_process');
	
													app.alert.show('failed_response',
														{
															level: 'error',
															messages: 'Unable to load Membership id ->'+response
														}
													);




										}
										else
										{
												
												app.alert.dismiss('sharing_process');

													app.alert.show('success_response',
														{
															level: 'success',
															messages: 'The membership has been reloaded, please refresh the record ',
														}
													);
												self.model.fetch(); //refreshes the lead record view
										}


									}, this)
								});  	

			}
			else
				{
						app.alert.show('No_ValidMembershipID',
							{
								level: 'error',
								messages: 'There is no membership id',
								autoClose: true
							}
						);
				}
				
		
    },
})
