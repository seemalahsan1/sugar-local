({
    extendsFrom: 'RelateField',
    initialize: function(options) {
        this._super('initialize', [options]);
    },
    openSelectDrawer: function() {
		
		
         var filterOptions = new app.utils.FilterOptions()
         .config({
             'initial_filter': 'filterforactivecampigns',
             'initial_filter_label': 'Related Campaigns',
             'filter_populate': {
//                 'referral_campaign_c': (this.model.get('referred_by_existing_member_c')?1:0) ,
				 'actual_end_date_c': this.model.get('join_date_c')
			}
         })
         .format();
		 
		
		var filterOptionsgroup = new app.utils.FilterOptions()
         .config({
             'initial_filter': 'filterforbrand',
             'initial_filter_label': 'Related Group',
             'filter_populate': {
                 'brand_select_c': [this.model.get('brand_select_c')],
             }
         })
         .format();
		 
		
		
		if(this.getSearchModule() == "Campaigns")
			filterOptions = filterOptions ;
		else if(this.getSearchModule() == "GRP_Group")
			filterOptions = filterOptionsgroup ;
		else
			filterOptions = this.getFilterOptions();

		
		
		
        app.drawer.open({
            layout: 'selection-list',
            context: {
                module: this.getSearchModule(),
                fields: this.getSearchFields(),
                filterOptions: filterOptions,
            }
        }, _.bind(this.setValue, this));
		
		
	
   
    },
	  
	
})
	
