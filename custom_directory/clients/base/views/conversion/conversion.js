({
    /**
     * Copyright 2015 SugarCRM Inc.  Licensed by SugarCRM under the Apache 2.0 license. 
     */
    plugins: ['Dashlet'],

    /**
     * Record ID that is in context
     */
    record: undefined,

    /**
     * Module used 
     */
    moduleName: undefined,

	main1: undefined,

    /**
     * Base URL for iFrame (retrieved via config)
     */
    url: undefined,

    /**
     * Height for iFrame element
     */
    frameHeight: undefined,

    /**
     * Overriding initDashlet to setup values needed to render our contextual dashlet
     */
    initDashlet: function(view) {
        var ctx = this.context;
        var model = ctx.get("model");
		var self1 = this;
        if (!_.isEmpty(model)) {
            this.record = ctx.get("model").get("id");
        }
        this.moduleName = ctx.get("module");
        this.url = this.settings.get("url");
		//alert("module name"+this.moduleName);
		var serverInfo=app.metadata.getServerInfo();
		var a_url = window.location.origin; // http://localhost
		var b_url = window.location.pathname; // /sugar_dir/
		var f_url = a_url.concat(b_url); // http://localhost/sugar_dir/
		var myArray = f_url.split('/');
		var site_url = f_url; //a_url+"/"+myArray[3]+"/";
		
		
		
		
		
		
		
		var id ='';
        this.frameHeight = this.settings.get("frameHeight");
		
		if(this.moduleName == 'Leads')
		{
		
			id=this.model.get('id');
			if(typeof id == "undefined")
			{
				alert("This Dashlet is only for Lead Record View");
				return;
			}
		}
		else
		{
			alert("This Dashlet is only for Lead Record View");
			return;
		}
		
		app.api.call("GET" , app.api.buildURL('Leads/getMissingInformation/' + id ), null,
					{
						success: _.bind(function(response) 
						{
							self1.main1 = response;
							//  console.log(response);
							self1.render();
									
						}, this)
					
					}	
					);
		
		this.mytime=setInterval(function(){
			app.api.call("GET" , app.api.buildURL('Leads/getMissingInformation/' + id ),null,
					{
						success: _.bind(function(response) 
						{
							self1.main1 = response;
							//  console.log(response);
							self1.render();
									
						}, this)
					
					}	
					);	
			
		}, 2000);
		 /* $.ajax({
                url: final_url,
                type: 'GET',
                data : "stc="+id,
                success: function(data){
                    self1.main1 = data;
                    //  console.log(data);
                    self1.render();
                },
                error:function() {
                    ///alert('Error');
                },
                complete : function() {
                    // alert("finished");
                }
            });
        this.mytime=setInterval(function(){
            $.ajax({
                url: final_url,
                type: 'GET',
                data : "stc="+id,
                success: function(data){
                    self1.main1 = data;
                    //  console.log(data);
                    self1.render();
                },
                error:function() {
                    ///alert('Error');
                },
                complete : function() {
                    // alert("finished");
                }
            });
        }, 2000); */
    },
	_render: function(){
        $('.dashlet-content').css('max-height', 'none');
        $('.dashlet-content').children().css('max-height', 'none');
        var self = this;
       
		
        self._super('_render');
    },
	_dispose: function()
	{
		var self = this;
		clearInterval(this.mytime);
		
		self._super('_dispose');
	},

});