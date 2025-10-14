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
		var pathArray = window.location.href.split("/");
		//var url = site_url+'store/?id='+store_id+'&meeting_id='+meeting_id+'&user_id='+app.user.id;
		
		// console.log("app lang");
		// console.log(app.lang);
		
		
		//var brand_values = app.lang.getAppListStrings('brand_list');
		var brand_values = app.lang.getAppListStrings(this.model.fields.brand_select_c.options);
		// console.log(brand_values);
		

		
		//var rebate_tier_values = app.lang.getAppListStrings('rebate_tier_list');
		var rebate_tier_values = app.lang.getAppListStrings(this.model.fields.rebate_tier_c.options);
		// console.log(rebate_tier_values);
		
		var rebate_tier_family_values = app.lang.getAppListStrings('rebate_family_custom_list');
		// console.log(rebate_tier_family_values);
		
		
		//var state_values = app.lang.getAppListStrings('state_list');
		//console.log(state_values);
		//var state_values = this.model.fields.quote_state_c.options;
		
		if(this.model.fields.quote_state_c.visibility_grid=="")
		{
			var state_values = app.lang.getAppListStrings(this.model.fields.quote_state_c.options);
		}
		else
		{
			var state_values = this.model.fields.quote_state_c.options;
		}
		//console.log("State Values are")
		//console.log(state_values);
		
		/* var hospital_values = app.lang.getAppListStrings('hospital_setcode_list');
		console.log(hospital_values);
		console.log(JSON.stringify(hospital_values)); */
		
		//var hospital_values = this.model.fields.hospital_setcode_c.options;

		if(this.model.fields.hospital_setcode_c.visibility_grid=="")
		{
			var hospital_values = app.lang.getAppListStrings(this.model.fields.hospital_setcode_c.options);
		}
		else
		{
			var hospital_values = this.model.fields.hospital_setcode_c.options;	
		}
		// console.log(hospital_values);
		
		
		/* var ancillary_values = app.lang.getAppListStrings('ancillary_setcode_list');
		console.log(ancillary_values); */
		
		//var ancillary_values = this.model.fields.ancillary_setcode_c.options;
		if(this.model.fields.ancillary_setcode_c.visibility_grid=="")
		{
			var ancillary_values = app.lang.getAppListStrings(this.model.fields.ancillary_setcode_c.options);
			
		}
		else
		{
			var ancillary_values = this.model.fields.ancillary_setcode_c.options;
		}
		
		// console.log(ancillary_values);
		
		/* var membership_class_values = app.lang.getAppListStrings('membership_class_c_list');
		console.log(membership_class_values); */
		//var membership_class_values = this.model.fields.membership_class_c.options;
		if(this.model.fields.membership_class_c.visibility_grid=="")
		{
			var membership_class_values = app.lang.getAppListStrings(this.model.fields.membership_class_c.options);
			
		}
		else
		{
			var membership_class_values = this.model.fields.membership_class_c.options;
		}
		// console.log(membership_class_values);
		
		var rebate_level_values = app.lang.getAppListStrings('rebate_level_list');
		// console.log(rebate_level_values); 
		
		/* var frequency_values = app.lang.getAppListStrings('frequency_list');
		console.log(frequency_values); */
		
		//var frequency_values = this.model.fields.frequency_c.options;
		if(this.model.fields.frequency_c.visibility_grid=="")
		{
			var frequency_values = app.lang.getAppListStrings(this.model.fields.frequency_c.options);
			
		}
		else
		{
			var frequency_values = this.model.fields.frequency_c.options;
		}
		
		// console.log('frequency_values');
		
		// console.log("drop down");
		// console.log(this.context);
		// console.log(this.model);		
		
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
		
		app.api.call('create', app.api.buildURL('Leads/CreateQuote/'),
			{ 	lead_id: id,
				rebate_tier_values : JSON.stringify(rebate_tier_values),
				rebate_tier_family_values: JSON.stringify(rebate_tier_family_values),
				state_values: JSON.stringify(state_values),
				hospital_values: JSON.stringify(hospital_values),
				ancillary_values: JSON.stringify(ancillary_values),
				membership_class_values: JSON.stringify(membership_class_values),
				frequency_values: JSON.stringify(frequency_values),
				rebate_level_values: JSON.stringify(rebate_level_values),
				brand_values: JSON.stringify(brand_values)
			}, 
			{
				success: _.bind(function(data) {
					
					$('#quote_widget_main').html(data);
					///////added for new Quote Tab///////
					self1.refresh_current_quote_list();
					///////end of added for new Quote Tab/////
                    $('#calculate_quote').click(
					 function (event)
					{
						self1.calculate_quote();
					});	 		
					$('#save_1').click(
					 function (event)
					{
						self1.save_current_quote();
					});	
					$('#save_2').click(
					 function (event)
					{
						self1.save_future_quote();
					});	
					
                    //self1.render();

				}, this)
			}
		);

		/*
		 $.ajax({
                url: site_url+'/conversion/Create_Quote.php',
                type: 'POST',
                data : "stc="+id + "&rebate_tier_values="+JSON.stringify(rebate_tier_values)
							+"&rebate_tier_family_values="+JSON.stringify(rebate_tier_family_values)
							+ "&state_values="+JSON.stringify(state_values)
							+ "&hospital_values="+JSON.stringify(hospital_values)
							+ "&ancillary_values="+JSON.stringify(ancillary_values)
							+ "&membership_class_values="+JSON.stringify(membership_class_values)
							+ "&frequency_values="+JSON.stringify(frequency_values)
							+ "&rebate_level_values="+JSON.stringify(rebate_level_values)
							+ "&brand_values="+JSON.stringify(brand_values)
							,
                success: function(data){
                    //self1.main1 = data;
					$('#quote_widget_main').html(data);
					self1.refresh_current_quote_list();
                    $('#calculate_quote').click(
					 function (event)
					{
						self1.calculate_quote();
					});	 		
					$('#save_1').click(
					 function (event)
					{
						self1.save_current_quote();
					});	
					$('#save_2').click(
					 function (event)
					{
						self1.save_future_quote();
					});	
					
                    //self1.render();
                },
                error:function() {
                    ///alert('Error');
                },
                complete : function() {
                    // alert("finished");
                }
			});
			
			*/
       
    },
	
	/********get existing quote list */
	refresh_current_quote_list: function()
	{
		lead_id=this.model.get("id");
		var self1=this;
		$('#existingquotes').html("");
		app.api.call('GET', app.api.buildURL('Leads/getAllExistingQuote/'+ lead_id  ), null , {
			success: _.bind(function (response) {
                                formatted_quote_data = '<script type="text/javascript" src="drags/jquery-ui.js"></script>';
                            if (response.count > 0) 
				{
					formatted_quote_data= formatted_quote_data + '<br><table  id="tblLocations" style="margin-left:10px;margin-right:10px">';
					$.each( response.quote_info, function( index, value )
					{
						
						//formatted_quote_data= formatted_quote_data + '<tr><td style="padding-right:30px;"><b>' + value.quote_product_rate_code + ' - ' + value.quote_product_rate_code_desc + '<br>Total Premium: $' + value.quote_total + ' ' + value.quote_payment_frequency +'</b></td>';
						
						formatted_quote_data= formatted_quote_data + '<tr><td><input type="checkbox" name="existing_quotes_list[]"  value="' + value.quote_id + '" ' + ((value.quote_used_in_multi_quote_template==1)?"Checked":"") +'> </input></td>';
												
						formatted_quote_data= formatted_quote_data + '<td style="padding-left:10px;cursor: pointer;"><b>' + value.quote_product_rate_code + '</b> - ' + value.quote_product_rate_code_desc + ', <b>$' + value.quote_total + '</b> ' + value.quote_payment_frequency +'</td></tr>';
						
						
					});
					formatted_quote_data = formatted_quote_data + '</table>';				
					formatted_quote_data = formatted_quote_data + '<p align="center"><input type="button" id="quote_compose_email" value="Email Selected Quotes" style="width:150px; font-weight:bold;margin-left:auto;margin-right:auto;display:block;margin-top:4%;margin-bottom:0%"></input></p><br/>';
                                $('#existingquotes').html(formatted_quote_data);
                                $('#quote_compose_email').click(function (event){self1.open_email_composer();});
                                $("#tblLocations").sortable({
		                items: 'tr',
		                cursor: 'pointer',
		                axis: 'y',
		                dropOnEmpty: true,
		                start: function (e, ui) {
		                    ui.item.addClass("selected");
		                },
		                stop: function (e, ui) {
		                    ui.item.removeClass("selected");
		                    $(this).find("tr").each(function (index) {
		                        if (index > 0) {
		                            $(this).find("td").eq(2).html(index);
		                        }
		                    });
                                    
                            /*
                             * Saving the quotes orders in db
                             */
                            var quotes_ids = [];
                            $("#tblLocations tr input").each(function () {
                                quotes_ids.push(this.value);
                            });
                            app.api.call('create', app.api.buildURL('Leads/updateQuotesOrder/' + lead_id), {"quotes_ids":quotes_ids}, {
                                success: _.bind(function (response) {
                                    // Do something on respnnse
                                }, self1)
                            });
                            
                            
                            
		                }
		            });
				}
				
				
			}, this)
		});
	
	},

	/********end of get existing quote list */

	open_email_composer: function()
	{
		var selected_quote_array = [];
		lead_id=this.model.get("id");
		$("input[name='existing_quotes_list[]']:checked").each(function () {
		selected_quote_array.push($(this).val());
		});
		//console.log("value of checked" + selected_quote_array.length + ", " + selected_quote_array.size);
		//console.log(selected_quote_array);
		if(selected_quote_array.length>0)
		{
			var self=this;
			app.alert.show('opening_compose_email_drawer', {
			level: 'process',
			title: 'Opening Email Composer. Please Wait...' 
				});
			app.api.call('create', app.api.buildURL('Leads/markQuoteforEmail/'),{quote_list: selected_quote_array , lead_id:lead_id}, {
										success: _.bind(function(response) {
														app.alert.dismiss("opening_compose_email_drawer");
															
														console.log(response);	
														if(response.status=="OK")
														{
															self.refresh_specific_subpanel();
															$("[name=email_compose_button]" ).trigger( "click" );
															
														}
														else
														{
															app.alert.show('cannot_open_compose_email', {
																level: 'error',
																messages: response.msg,
																
																});
														}
						
										}, this)
									});
			
		}
		else
		{
			app.alert.show('no_quote_selected', {
															level: 'error',
															messages: "At least 1 Quote need to be selected",
															
															});
		}			
		
	},
	/***************** end of Open email composer*******/



	refresh_specific_subpanel: function() {
        var self=this;
		this.model.fetch(
		{  
		  success: function(data) {   
			
			var linkName = 'leads_rq_rate_quote_1';
			var subpanelCollection = self.model.getRelatedCollection(linkName);
			subpanelCollection.fetch({relate: true});
		  }
		});
    },

	validate_input_for_quote: function()
	{
		policy_start_date=$('#policy_start_date').val();
		policy_start_date=policy_start_date.split("/");
		policy_start_date=policy_start_date[2]+"/"+policy_start_date[1]+"/"+policy_start_date[0];
		
		state_dropdown=$('#state_dropdown').val();
		class_dropdown=$('#class_dropdown').val();
		hospital_dropdown=$('#hospital_dropdown').val();
		extra_dropdown=$('#extra_dropdown').val();
		youngest_birthdate=$('#youngest_birthdate').val();
		oldest_birthdate=$('#oldest_birthdate').val();
		max_age=$('#max_age').val();
		rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
		rebate_level_dropdown=$('#rebate_level_dropdown').val();
		lhc_percentage=$('#lhc_percentage').val();
		payment_frequency=$('#payment_frequency').val();
		is_discount_included=document.getElementById("is_discount_included").checked;
		if(is_discount_included)
		{
			is_discount_included=1;
		}
		else
		{
			is_discount_included=0;
		}
		//console.log("Disocunt value" + is_discount_included +"," + $('#is_discount_included').checked);
		
		eligibility_reasoncode=$('#eligibility_reasoncode').val();
		eligibility_subreasoncode=$('#eligibility_subreasoncode').val();
		group_code=$('#group_code').val();
		agency_code=$('#agency_code').val();
		branch_code=$('#branch_code').val();
		location_code=$('#location_code').val();
		site_code=$('#site_code').val();
		email_address=$('#email_address').val();
		multi_brand_flag=$('#multi_brand_flag').val();
		
		
		flag=0;
		//console.log("policy");
		//console.log(policy_start_date);
		msg="";
		
		if(policy_start_date=="")
		{
			flag=1;
			$('#policy_start_date').addClass('edit error');
			msg = msg + "Policy Start Date" + "<br>";
		}
		else
		{
			$('#policy_start_date').removeClass('edit error');
		}
		
		
		policy_Date= new Date(policy_start_date);
		current_Date= new Date();
		//console.log(policy_Date);
		//console.log(current_Date);
		current_Date.setHours(0);
		current_Date.setMinutes(0);
		current_Date.setSeconds(0);
		policy_Date.setHours(0);
		policy_Date.setMinutes(0);
		policy_Date.setSeconds(0);
		diff=policy_Date.getTime() - current_Date.getTime();
		
		diff=Math.ceil(diff / 86400000);
		
		if(diff < 0)
		{
			flag=1;
			$('#policy_start_date').addClass('edit error');
			msg = msg + "Policy Start Date has to be Today or Future Date" + "<br>";
		}
			
		
		if(state_dropdown=="")
		{
			flag=1;
			$('#state_dropdown').addClass('edit error');
			msg = msg + "State" + "<br>";
		}
		else
		{
			$('#state_dropdown').removeClass('edit error');
		}
		
		if(class_dropdown=="")
		{
			flag=1;
			$('#class_dropdown').addClass('edit error');
			msg = msg + "Membership Class" + "<br>";
		}
		else
		{
			$('#class_dropdown').removeClass('edit error');
		}
		
		if(hospital_dropdown=="" && extra_dropdown=="")
		{
			flag=1;
			$('#hospital_dropdown').addClass('edit error');
			$('#extra_dropdown').addClass('edit error');
			msg = msg + "Atleast Hospital set code or Extra set Code " + "<br>";
		}
		else
		{
			$('#hospital_dropdown').removeClass('edit error');
			$('#extra_dropdown').removeClass('edit error');

		}
		
				
		
		if(oldest_birthdate=="" && youngest_birthdate=="")
		{
			flag=1;
			$('#oldest_birthdate').addClass('edit error');
			$('#youngest_birthdate').addClass('edit error');
			msg = msg + "At least one Birthdate" + "<br>";
		}
		else
		{
			$('#oldest_birthdate').removeClass('edit error');
			$('#youngest_birthdate').removeClass('edit error');
		}
		
		
		if(max_age=="")
		{
			flag=1;
			$('#max_age').addClass('edit error');
			msg = msg + "Max Age" + "<br>";
		}
		else
		{
			$('#max_age').removeClass('edit error');
		}
		
		if(rebate_tier_dropdown=="")
		{
			flag=1;
			$('#rebate_tier_dropdown').addClass('edit error');
			msg = msg + "Rebate Tier" + "<br>";
		}
		else
		{
			$('#rebate_tier_dropdown').removeClass('edit error');
		}
		
		if(rebate_level_dropdown=="")
		{
			flag=1;
			$('#rebate_level_dropdown').addClass('edit error');
			msg = msg + "Rebate Level" + "<br>";
		}
		else
		{
			$('#rebate_level_dropdown').removeClass('edit error');
		}
		
		if(lhc_percentage=="")
		{
			flag=1;
			$('#lhc_percentage').addClass('edit error');
			msg = msg + "LHC Percentage" + "<br>";
		}
		else
		{
			$('#lhc_percentage').removeClass('edit error');
		}
		
		if(payment_frequency=="")
		{
			flag=1;
			$('#payment_frequency').addClass('edit error');
			msg = msg + "Payment Frequency" + "<br>";
		}
		else
		{
			$('#payment_frequency').removeClass('edit error');
		}
		
		/* if(is_discount_included=="")
		{
			flag=1;
			$('#is_discount_included').addClass('edit error');
			msg = msg + "Payment Frequency" + "<br>";
		}
		else
		{
			$('#is_discount_included').removeClass('edit error');
		} */
		
		/* eligibility_reasoncode=$('#eligibility_reasoncode').val();
		eligibility_subreasoncode=$('#eligibility_subreasoncode').val();
		group_code=$('#group_code').val();
		agency_code=$('#agency_code').val();
		branch_code=$('#branch_code').val();
		location_code=$('#location_code').val();
		site_code=$('#site_code').val();
		email_address=$('#email_address').val(); */
		/* if(eligibility_reasoncode=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Eligibility Reason at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Eligibility Reason at Conifguration Parameter" + "<br>";
			}
		}
		
		if(eligibility_subreasoncode=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Eligibility Sub Reason  at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Eligibility Sub Reason  at Conifguration Parameter" + "<br>";
			}
		} */
		/* if(group_code=="")
		{
			flag=1;
			msg = msg + "Group selection at Lead level" + "<br>";
		} */
		/* if(agency_code=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Agenct Code at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Agent Code at Conifguration Parameter" + "<br>";
			}
		}
		if(branch_code=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Branch Code at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Branch Code at Conifguration Parameter" + "<br>";
			}
		}
		if(location_code=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Location Code at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Location Code at Conifguration Parameter" + "<br>";
			}
		}
		if(site_code=="")
		{
			flag=1;
			if(multi_brand_flag==1)
			{
				msg = msg + "Site Code at Lead level" + "<br>";
			}
			else
			{
				msg = msg + "Site Code at Conifguration Parameter" + "<br>";
			}
		} */
		/* if(email_address=="")
		{
			flag=1;
			msg = msg + "Primary Email Address at Lead level" + "<br>";
			
		} */
		
		
		if(msg!="")
		{
			msg = "Quote cannot be calculated as following inputs are missing: <br> " + msg;
		}
		
		
		var response={};
		response.flag=flag;
		response.msg=msg;
		return response;
		
	},
	
	save_current_quote: function()
	{
		console.log("in saving current quote");
		product_rate_quote_detail_id=$('#save_1_product_rate_detail_id').val();
		quote_information_id=$('#save_1_quote_information_id').val();
		product_rate_id=$('#save_1_product_rate_id').val();
		effective_date=$('#save_1_effective_date').val();
		
		policy_start_date=$('#policy_start_date').val();
		policy_start_date=policy_start_date.split("/");
		policy_start_date=policy_start_date[2]+"/"+policy_start_date[1]+"/"+policy_start_date[0];
		
		state_dropdown=$('#state_dropdown').val();
		class_dropdown=$('#class_dropdown').val();
		hospital_dropdown=$('#hospital_dropdown').val();
		extra_dropdown=$('#extra_dropdown').val();
		youngest_birthdate=$('#youngest_birthdate').val();
		if(youngest_birthdate!="")
		{
			youngest_birthdate=youngest_birthdate.split("/");
			youngest_birthdate=youngest_birthdate[2]+"/"+youngest_birthdate[1]+"/"+youngest_birthdate[0];
		}
		oldest_birthdate=$('#oldest_birthdate').val();
		if(oldest_birthdate!="")
		{
			oldest_birthdate=oldest_birthdate.split("/");
			oldest_birthdate=oldest_birthdate[2]+"/"+oldest_birthdate[1]+"/"+oldest_birthdate[0];
		}
		max_age=$('#max_age').val();
		rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
		rebate_level_dropdown=$('#rebate_level_dropdown').val();
		
		
		
		lhc_percentage=$('#lhc_percentage').val();
		retained_age_based_discount_percentage=$('#retained_age_based_discount_percentage').val();
		
		payment_frequency=$('#payment_frequency').val();
		is_discount_included=document.getElementById("is_discount_included").checked;
		eligibility_reasoncode=$('#eligibility_reasoncode').val();
		eligibility_subreasoncode=$('#eligibility_subreasoncode').val();
		group_code=$('#group_code').val();
		agency_code=$('#agency_code').val();
		branch_code=$('#branch_code').val();
		location_code=$('#location_code').val();
		site_code=$('#site_code').val();
		email_address=$('#email_address').val();
		net_amount=$('#save_1_net_amount').val();
		lhc_amount=$('#save_1_lhc_loading_amount').val();
		rebate_amount=$('#save_1_rebate_amoumt').val();
		discount_amount=$('#save_1_discount_amount').val();
		subsidy_amount=$('#save_1_subsidy').val();
		gross_amount=$('#save_1_gross_amount').val();
		annual_fee = $('#save_1_annual_fee').val();
		hos_net_amount=$('#save_1_hos_net_amount').val();
		anc_net_amount=$('#save_1_anc_net_amount').val();
		
		/****** Abd related changes ******/
		hos_abd_amount=$('#save_1_hos_abd_amount').val();
		anc_abd_amount=$('#save_1_anc_abd_amount').val();
		abd_amount=$('#save_1_abd_amount').val();
		
		/****** end ABD related changes ****/
		
		product_desc=$('#save_1_product_desc').val();
		product_rate_code=$('#save_1_product').val();
		lead_id=this.model.get('id');
		
		if(effective_date=="" || lead_id=="" || product_rate_code=="")
		{
			app.alert.show('no_quote_to_save', {
															level: 'error',
															messages: "There is no Current Quote to save",
															
															});
			return;
		}
		
		app.alert.show('saving_current_quote', {
			level: 'process',
			title: 'Saving Current Quote. Please Wait...' 
		});
		var self=this;
		app.api.call('create', app.api.buildURL('RQ_Rate_Quote/saveQuoteInformation/'),{policy_start_date: policy_start_date , state_dropdown:state_dropdown, class_dropdown:class_dropdown ,hospital_dropdown:hospital_dropdown, extra_dropdown: extra_dropdown  , rebate_tier_dropdown: rebate_tier_dropdown, rebate_level_dropdown: rebate_level_dropdown, lhc_percentage:lhc_percentage, retained_age_based_discount_percentage: retained_age_based_discount_percentage, payment_frequency:payment_frequency, is_discount_included:is_discount_included, eligibility_reasoncode:eligibility_reasoncode, eligibility_subreasoncode:eligibility_subreasoncode, group_code:group_code, agency_code:agency_code, branch_code:branch_code,  location_code:location_code, site_code:site_code,
		product_rate_quote_detail_id:product_rate_quote_detail_id,quote_information_id:quote_information_id, product_rate_id:product_rate_id,effective_date:effective_date,net_amount:net_amount,lhc_amount:lhc_amount,rebate_amount:rebate_amount,discount_amount:discount_amount,subsidy_amount:subsidy_amount,gross_amount:gross_amount,annual_fee:annual_fee,hos_net_amount:hos_net_amount,anc_net_amount:anc_net_amount, lead_id:lead_id,product_desc:product_desc,email_address:email_address,product_rate_code:product_rate_code,max_age:max_age,youngest_birthdate:youngest_birthdate,oldest_birthdate:oldest_birthdate, hos_abd_amount:hos_abd_amount, anc_abd_amount:anc_abd_amount,abd_amount:abd_amount}, {
									success: _.bind(function(response) {
													app.alert.dismiss("saving_current_quote");
													//console.log("return value is ");	
													//console.log(response);	
													if(response.status=="OK")
													{
														app.alert.show('save_current_quote', {
															level: 'success',
															messages: response.msg,
														});
														self.refresh_specific_subpanel();
														self.refresh_current_quote_list();
													}
													else
													{
														app.alert.show('cannot_save_current_quote', {
															level: 'error',
															messages: response.msg,
															
															});
													}
					
									}, this)
								});
		
		
		
	},
	save_future_quote: function()
	{
		//console.log("In saving future quote");
		product_rate_quote_detail_id=$('#save_2_product_rate_detail_id').val();
		quote_information_id=$('#save_2_quote_information_id').val();
		product_rate_id=$('#save_2_product_rate_id').val();
		effective_date=$('#save_2_effective_date').val();
		
		policy_start_date=$('#policy_start_date').val();
		policy_start_date=policy_start_date.split("/");
		policy_start_date=policy_start_date[2]+"/"+policy_start_date[1]+"/"+policy_start_date[0];
		state_dropdown=$('#state_dropdown').val();
		class_dropdown=$('#class_dropdown').val();
		hospital_dropdown=$('#hospital_dropdown').val();
		extra_dropdown=$('#extra_dropdown').val();
		youngest_birthdate=$('#youngest_birthdate').val();
		if(youngest_birthdate!="")
		{
			youngest_birthdate=youngest_birthdate.split("/");
			youngest_birthdate=youngest_birthdate[2]+"/"+youngest_birthdate[1]+"/"+youngest_birthdate[0];
		}
		oldest_birthdate=$('#oldest_birthdate').val();
		if(oldest_birthdate!="")
		{
			oldest_birthdate=oldest_birthdate.split("/");
			oldest_birthdate=oldest_birthdate[2]+"/"+oldest_birthdate[1]+"/"+oldest_birthdate[0];
		}
		
		max_age=$('#max_age').val();
		rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
		rebate_level_dropdown=$('#rebate_level_dropdown').val();
		lhc_percentage=$('#lhc_percentage').val();
		retained_age_based_discount_percentage=$('#retained_age_based_discount_percentage').val();
		
		payment_frequency=$('#payment_frequency').val();
		is_discount_included=document.getElementById("is_discount_included").checked;
		eligibility_reasoncode=$('#eligibility_reasoncode').val();
		eligibility_subreasoncode=$('#eligibility_subreasoncode').val();
		group_code=$('#group_code').val();
		agency_code=$('#agency_code').val();
		branch_code=$('#branch_code').val();
		location_code=$('#location_code').val();
		site_code=$('#site_code').val();
		email_address=$('#email_address').val();
		net_amount=$('#save_2_net_amount').val();
		lhc_amount=$('#save_2_lhc_loading_amount').val();
		rebate_amount=$('#save_2_rebate_amoumt').val();
		discount_amount=$('#save_2_discount_amount').val();
		subsidy_amount=$('#save_2_subsidy').val();
		gross_amount=$('#save_2_gross_amount').val();
		annual_fee = $('#save_2_annual_fee').val();
		hos_net_amount=$('#save_2_hos_net_amount').val();
		anc_net_amount=$('#save_2_anc_net_amount').val();
		
		/****** abd related changes ***/		
			hos_abd_amount=$('#save_2_hos_abd_amount').val();		
			anc_abd_amount=$('#save_2_anc_abd_amount').val();		
			abd_amount=$('#save_2_abd_amount').val();		
		/****** end of abd related changes ***/
		
		product_desc=$('#save_2_product_desc').val();
		product_rate_code=$('#save_2_product').val();
		lead_id=this.model.get('id');
				
		if(effective_date=="" || lead_id=="" || product_rate_code=="")
		{
			app.alert.show('no_quote_to_save', {
															level: 'error',
															messages: "There is no Future Quote to save",
															
															});
			return;
		}
		
		app.alert.show('saving_future_quote', {
			level: 'process',
			title: 'Saving Future Quote. Please Wait...' 
		});
		var self=this;
		app.api.call('create', app.api.buildURL('RQ_Rate_Quote/saveQuoteInformation/'),{policy_start_date: policy_start_date , state_dropdown:state_dropdown, class_dropdown:class_dropdown ,hospital_dropdown:hospital_dropdown, extra_dropdown: extra_dropdown  , rebate_tier_dropdown: rebate_tier_dropdown, rebate_level_dropdown: rebate_level_dropdown, lhc_percentage:lhc_percentage,retained_age_based_discount_percentage: retained_age_based_discount_percentage, payment_frequency:payment_frequency, is_discount_included:is_discount_included, eligibility_reasoncode:eligibility_reasoncode, eligibility_subreasoncode:eligibility_subreasoncode, group_code:group_code, agency_code:agency_code, branch_code:branch_code,  location_code:location_code, site_code:site_code,
		product_rate_quote_detail_id:product_rate_quote_detail_id,quote_information_id:quote_information_id, product_rate_id:product_rate_id,effective_date:effective_date,net_amount:net_amount,lhc_amount:lhc_amount,rebate_amount:rebate_amount,discount_amount:discount_amount,subsidy_amount:subsidy_amount,gross_amount:gross_amount,annual_fee:annual_fee,hos_net_amount:hos_net_amount,anc_net_amount:anc_net_amount, lead_id:lead_id,product_desc:product_desc,email_address:email_address,product_rate_code:product_rate_code,max_age:max_age,youngest_birthdate:youngest_birthdate,oldest_birthdate:oldest_birthdate, hos_abd_amount: hos_abd_amount, anc_abd_amount:anc_abd_amount, abd_amount: abd_amount}, {
									success: _.bind(function(response) {
													app.alert.dismiss("saving_future_quote");
													//console.log("return value is ");	
													//console.log(response);	
													if(response.status=="OK")
													{
														app.alert.show('future_current_quote', {
															level: 'success',
															messages: response.msg,
														});
														self.refresh_specific_subpanel();
														self.refresh_current_quote_list();
													}
													else
													{
														app.alert.show('cannot_save_future_quote', {
															level: 'error',
															messages: response.msg,
															
															});
													}
					
									}, this)
								});
		
		
		
		
	},
	handle_multiple_current_product: function(response)
	{
		//console.log("in handling multiple current product function and response object is");
		//console.log(response);
		dialog='<div class="modal fade" id="myModal_current" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"> <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><h4 class="modal-title" id="myModalLabel">Select Product Rate Code for Current Quote from the following options:</h4></div><div class="modal-body">';
		
		confirmation_msg="";
		$.each( response.current_product_output, function( index, value ){
			//console.log("in loop");
				//	console.log("Current Index is " + index);
					//console.log("Value output");
					//console.log(value.output);
					//console.log(value);
					if(index!='no_of_products')
					{
						
						if(confirmation_msg==="")
						{
							confirmation_msg= confirmation_msg + '<select id="product_rate_code_selection">';
							confirmation_msg= confirmation_msg + 
							'<option value="' + index + '" data-name="' +  value.output.netamount_c + '" selected>'+ value.product_rate_code + '(' + value.output.product_rate_code_desc + ')' + '</option>';
							/* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '" checked="checked">'+ value.product_rate_description +'</input><br>'; */
						}
						else
						{
							confirmation_msg= confirmation_msg + '<option value="' + index + '" data-name="' +  
							 value.output.netamount_c + '">'+ value.product_rate_code + '(' + value.output.product_rate_code_desc + ')' + '</option>';
							/* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '">'+ value.product_rate_description +'</input><br>'; */
						}																
					}
												
				});
		confirmation_msg= confirmation_msg + '</select>';
		//console.log(confirmation_msg);
		dialog= dialog + confirmation_msg;
		
		
		dialog = dialog + '<br></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal" id="cofirmation_dialog_close_current">Close</button><button type="button" class="btn btn-primary" id="cofirmation_dialog_current" name="cofirmation_dialog">Save</button></div> </div><!-- /.modal-content -->     </div><!-- /.modal-dialog --> </div><!-- /.modal -->';
		
		
		//console.log(dialog);
		if($("#myModal_current").length)
		{
			//console.log("Already exist");
			$('#myModal_current').remove();
			$(".modal-backdrop").remove()
			$( "body" ).append(dialog);													
		}
		else
		{
			//console.log("does not exist, so append");
			$( "body" ).append(dialog);
		}
		$("#myModal_current").modal().addClass("in");
		$('#cofirmation_dialog_close_current').click(function (event) 
												{
													//console.log("in close button");
													$('#myModal_current').remove();
													$(".modal-backdrop").remove()
												});
		var self=this;
		
		$('#cofirmation_dialog_current').click(function (event) 
			{
				
				//console.log("in click event");
				
				
				
				
				/* selected_rate_code=$('input[name="product_rate_code_selection"]:checked').val(); */
				selected_index="";
				selected_index=document.getElementById('product_rate_code_selection').value;
				//console.log(document.getElementById('product_rate_code_selection').value);
				$('#myModal_current').modal('toggle');
				$('#myModal_current').remove();	
				$(".modal-backdrop").remove()
				if(typeof selected_index != "undefined" && selected_index!="")
				{
					self.set_current_quote(response.current_product_output[selected_index]);
				}
				else
				{
					self.unset_current_quote();
				}
			});
				
		
	},
	
	handle_multiple_future_product: function(response)
	{
		//console.log("in handling multiple future product function and response object is");
		//console.log(response);
		dialog='<div class="modal fade" id="myModal_future" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"> <div class="modal-header"><button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button><h4 class="modal-title" id="myModalLabel">Select Product Rate Code for future Quote from the following options:</h4></div><div class="modal-body">';
		
		confirmation_msg="";
		$.each( response.future_product_output, function( index, value ){
			//console.log("in loop");
				//	console.log(index);
					//console.log(value);
					if(index!='no_of_products')
					{
						if(confirmation_msg==="")
						{
							confirmation_msg= confirmation_msg + '<select id="future_product_rate_code_selection">';
							confirmation_msg= confirmation_msg + 
							'<option value="' + index + '" data-name="' +  value.output.netamount_c + '" selected>'+ value.product_rate_code + '(' + value.output.product_rate_code_desc + ')' + '</option>';
							/* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '" checked="checked">'+ value.product_rate_description +'</input><br>'; */
						}
						else
						{
							confirmation_msg= confirmation_msg + '<option value="' + index + '" data-name="' +  value.output.netamount_c + '">'+ value.product_rate_code + '(' + value.output.product_rate_code_desc + ')' + '</option>';
							/* confirmation_msg= confirmation_msg + '<input type="radio" name="product_rate_code_selection" value="' + value.product_rate_code +'" data-name="' + value.product_rate_description + '">'+ value.product_rate_description +'</input><br>'; */
						}																
					}
												
				});
		confirmation_msg= confirmation_msg + '</select>';
		//console.log(confirmation_msg);
		dialog= dialog + confirmation_msg;
		
		
		dialog = dialog + '<br></div><div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal" id="cofirmation_dialog_close_future">Close</button><button type="button" class="btn btn-primary" id="cofirmation_dialog_future" name="cofirmation_dialog">Save</button></div> </div><!-- /.modal-content -->     </div><!-- /.modal-dialog --> </div><!-- /.modal -->';
		
		
		//console.log(dialog);
		if($("#myModal_future").length)
		{
			//console.log("Already exist");
			$('#myModal_future').remove();
			$(".modal-backdrop").remove()
			$( "body" ).append(dialog);													
		}
		else
		{
			//console.log("does not exist, so append");
			$( "body" ).append(dialog);
		}
		$("#myModal_future").modal().addClass("in");
		$('#cofirmation_dialog_close_future').click(function (event) 
												{
													//console.log("in close button");
													$('#myModal_future').remove();
													$(".modal-backdrop").remove()
												});
		var self=this;
		
		$('#cofirmation_dialog_future').click(function (event) 
			{
				
				//console.log("in click event");
				
				
				
				
				/* selected_rate_code=$('input[name="product_rate_code_selection"]:checked').val(); */
				selected_index="";
				selected_index=document.getElementById('future_product_rate_code_selection').value;
				//console.log(document.getElementById('future_product_rate_code_selection').value);
				$('#myModal_future').modal('toggle');
				$('#myModal_future').remove();	
				$(".modal-backdrop").remove()
				if(typeof selected_index != "undefined" && selected_index!="")
				{
					self.set_future_quote(response.future_product_output[selected_index]);
				}
				else
				{
					self.unset_future_quote();
				}
			});
				
		
	},
	
	
	set_current_quote: function(response)
	{
		//console.log("in setting current quote function");
		$('#current_effective_date').text(response.output.effective_date);
		$('#current_payment_period').text("$"+response.output.netamount_c);
		$('#current_frequency_selected').text($('#payment_frequency').val());
		$('#current_rebate').text("$"+response.output.rebateamount_c);
		$('#current_lhc').text("$"+response.output.lhcloadingamount_c);
		$('#current_lhc_percent').text(parseInt(response.output.lhc_percentage*100)+"%");
		
		if(response.output.rebate_level == 4)
			$('#current_rebate_level').text("Base");
		else if(response.output.rebate_level == 1)
			$('#current_rebate_level').text("Tier 1");
		else if(response.output.rebate_level == 2)
			$('#current_rebate_level').text("Tier 2");
		else if(response.output.rebate_level == 3)
			$('#current_rebate_level').text("Tier 3");
		else
			$('#current_rebate_level').text("None");
	
		
		$('#current_discount').text("$"+response.output.discountamount_c);
		
		$('#current_subsidy').text("$"+response.output.subsidyamount_c);
		$('#current_product_desc').text(response.output.product_rate_code_desc);
		
		$('#save_1_product_rate_detail_id').val(response.output.product_detail_id );
		$('#save_1_quote_information_id').val(response.output.quote_information_id );
		$('#save_1_product_rate_id').val(response.output.product_rate_id);
		$('#save_1_effective_date').val(response.output.effective_date);
		
		$('#save_1_net_amount').val(response.output.netamount_c);
		$('#save_1_lhc_loading_amount').val(response.output.lhcloadingamount_c);
		$('#save_1_rebate_amoumt').val(response.output.rebateamount_c);
		$('#save_1_discount_amount').val(response.output.discountamount_c);
		$('#save_1_subsidy').val(response.output.subsidyamount_c);
		$('#save_1_gross_amount').val(response.output.grossamount_c);
		//$('#save_1_annual_fee').val(response.output.annual_fee);
		$('#save_1_hos_net_amount').val(response.output.hos_netamount_c);
		$('#save_1_anc_net_amount').val(response.output.anc_netamount_c);
		
		/****** ABD related changes *******/		
			$('#save_1_hos_abd_amount').val(response.output.hos_abdamount_c);		
			$('#save_1_anc_abd_amount').val(response.output.anc_abdamount_c);		
			$('#save_1_abd_amount').val(response.output.abdamount_c);		
		/****** end of ABD related changes *******/
		
		$('#save_1_product_desc').val(response.output.product_rate_code_desc);
		$('#save_1_product').val(response.output.product_rate_code);
		$('#save_1').show();
		
	},
	
	
	unset_current_quote: function()
	{
		//console.log("in unsetting current quote function");
		$('#current_effective_date').text("");
		$('#current_payment_period').text("");
		$('#current_frequency_selected').text("");
		$('#current_rebate').text("");
		$('#current_lhc').text("");
		$('#current_discount').text("");
		$('#current_subsidy').text("");
		$('#current_product_desc').text("");
		
		$('#save_1_product_rate_detail_id').val("");
		$('#save_1_quote_information_id').val("");
		$('#save_1_product_rate_id').val("");
		$('#save_1_effective_date').val("");
		$('#save_1_net_amount').val("");
		$('#save_1_lhc_loading_amount').val("");
		$('#save_1_rebate_amoumt').val("");
		$('#save_1_discount_amount').val("");
		$('#save_1_subsidy').val("");
		$('#save_1_gross_amount').val("");
		//$('#save_1_annual_fee').val("");
		$('#save_1_hos_net_amount').val("");
		$('#save_1_anc_net_amount').val("");
		$('#save_1_product_desc').val("");
		$('#save_1_product').val("");
		
		/****** ABD related changes *****/		
			$('#save_1_hos_abd_amount').val("");		
			$('#save_1_anc_abd_amount').val("");		
			$('#save_1_abd_amount').val("");		
		/****** end of ABD related changes *****/
		
		$('#save_1').hide();
		
	},
	set_future_quote: function(response)
	{
		//console.log("in setting future quote function" +  response.output.effective_date);
		//console.log(response);
		$('#future_effective_date').text(response.output.effective_date);
		$('#future_payment_period').text("$"+response.output.netamount_c);
		$('#future_frequency_selected').text($('#payment_frequency').val());
		$('#future_rebate').text("$"+response.output.rebateamount_c);
		$('#future_lhc').text("$"+response.output.lhcloadingamount_c);
		$('#future_discount').text("$"+response.output.discountamount_c);
		$('#future_subsidy').text("$"+response.output.subsidyamount_c);
		$('#future_product_desc').text(response.output.product_rate_code_desc);
		$('#future_lhc_percent').text(parseInt(response.output.lhc_percentage*100)+"%");
	//	$('#future_rebate_level').text(response.output.rebate_level);
	
			if(response.output.rebate_level == 4)
			$('#future_rebate_level').text("Base");
		else if(response.output.rebate_level == 1)
			$('#future_rebate_level').text("Tier 1");
		else if(response.output.rebate_level == 2)
			$('#future_rebate_level').text("Tier 2");
		else if(response.output.rebate_level == 3)
			$('#future_rebate_level').text("Tier 3");
		else
				$('#future_rebate_level').text("None");

		$('#save_2_product_rate_detail_id').val(response.output.product_detail_id );
		$('#save_2_quote_information_id').val(response.output.quote_information_id );
		$('#save_2_product_rate_id').val(response.output.product_rate_id);
		$('#save_2_effective_date').val(response.output.effective_date);
		
		$('#save_2_net_amount').val(response.output.netamount_c);
		$('#save_2_lhc_loading_amount').val(response.output.lhcloadingamount_c);
		$('#save_2_rebate_amoumt').val(response.output.rebateamount_c);
		$('#save_2_discount_amount').val(response.output.discountamount_c);
		$('#save_2_subsidy').val(response.output.subsidyamount_c);
		$('#save_2_gross_amount').val(response.output.grossamount_c);
		//$('#save_2_annual_fee').val(response.output.annual_fee);
		$('#save_2_hos_net_amount').val(response.output.hos_netamount_c);
		$('#save_2_anc_net_amount').val(response.output.anc_netamount_c);
		
		/********ABD related changes ******/		
			$('#save_2_hos_abd_amount').val(response.output.hos_abdamount_c);		
			$('#save_2_anc_abd_amount').val(response.output.anc_abdamount_c);		
			$('#save_2_abd_amount').val(response.output.abdamount_c);		
			/********end of ABD related changes ******/
		
		$('#save_2_product_desc').val(response.output.product_rate_code_desc);
		$('#save_2_product').val(response.output.product_rate_code);
		$('#save_2').show();
	},
	unset_future_quote: function()
	{
		//console.log("in unsetting future quote function");
		$('#future_effective_date').text("");
		$('#future_payment_period').text("");
		$('#future_frequency_selected').text("");
		$('#future_rebate').text("");
		$('#future_lhc').text("");
		$('#future_discount').text("");
		$('#future_subsidy').text("");
		$('#future_product_desc').text("");
		
		$('#save_2_product_rate_detail_id').val("");
		$('#save_2_quote_information_id').val("");
		$('#save_2_product_rate_id').val("");
		$('#save_2_effective_date').val("");
		$('#save_2_net_amount').val("");
		$('#save_2_lhc_loading_amount').val("");
		$('#save_2_rebate_amoumt').val("");
		$('#save_2_discount_amount').val("");
		$('#save_2_subsidy').val("");
		$('#save_2_gross_amount').val("");
		//$('#save_2_annual_fee').val("");
		$('#save_2_hos_net_amount').val("");
		$('#save_2_anc_net_amount').val("");
		$('#save_2_product_desc').val("");
		$('#save_2_product').val("");
		
				
			/****** ABD related changes ******/		
			$('#save_2_hos_abd_amount').val("");		
			$('#save_2_anc_abd_amount').val("");		
			$('#save_2_abd_amount').val("");		
			/****** end of ABD related changes ******/
		
		$('#save_2').hide();
	},
	calculate_quote: function()
	{
		//console.log("in calculate function");
		response =this.validate_input_for_quote();
		//console.log(response);
		//console.log(app.user.id);
		if(response.flag==1)
		{
			app.alert.show('show_error_for_quote_widget_input_missing', {
								level: 'error',
								messages: response.msg,
								
							});
			return;
		}
		
		
		policy_start_date=$('#policy_start_date').val();
		state_dropdown=$('#state_dropdown').val();
		class_dropdown=$('#class_dropdown').val();
		hospital_dropdown=$('#hospital_dropdown').val();
		extra_dropdown=$('#extra_dropdown').val();
		youngest_birthdate=$('#youngest_birthdate').val();
		oldest_birthdate=$('#oldest_birthdate').val();
		max_age=$('#max_age').val();
		rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
		rebate_level_dropdown=$('#rebate_level_dropdown').val();
		lhc_percentage=$('#lhc_percentage').val();
		
		retained_age_based_discount_percentage=$('#retained_age_based_discount_percentage').val();
		
		payment_frequency=$('#payment_frequency').val();
		is_discount_included=document.getElementById("is_discount_included").checked;
		lead_id=this.model.get("id");
		/* eligibility_reasoncode=$('#eligibility_reasoncode').val();
		eligibility_subreasoncode=$('#eligibility_subreasoncode').val();
		group_code=$('#group_code').val();
		agency_code=$('#agency_code').val();
		branch_code=$('#branch_code').val();
		location_code=$('#location_code').val();
		site_code=$('#site_code').val();
		email_address=$('#email_address').val(); */
		app.alert.show('quote_calculation_process', {
												level: 'process',
												title: 'Please wait for Quote Calculation...',
												autoClose: false
											});
		
		var self=this;
		app.api.call('create', app.api.buildURL('RQ_Rate_Quote/getQuoteInformationalternate/'),{policy_start_date: policy_start_date , state_dropdown:state_dropdown, class_dropdown:class_dropdown ,hospital_dropdown:hospital_dropdown, extra_dropdown: extra_dropdown  , rebate_tier_dropdown: rebate_tier_dropdown, rebate_level_dropdown: rebate_level_dropdown, lhc_percentage:lhc_percentage,retained_age_based_discount_percentage: retained_age_based_discount_percentage,  payment_frequency:payment_frequency, is_discount_included:is_discount_included,max_age:max_age /* eligibility_reasoncode:eligibility_reasoncode, eligibility_subreasoncode:eligibility_subreasoncode, group_code:group_code, agency_code:agency_code, branch_code:branch_code,  location_code:location_code, site_code:site_code */,lead_id:lead_id}, {
									success: _.bind(function(response) {
													app.alert.dismiss('quote_calculation_process');	
													//console.log("return value is ");	
													//console.log(response);	
													if(response.status=="OK")
													{
													   
														//// seeting future Quote 
													   if(response.future_product_count>0)
													   {
															if(response.future_product_count==1)
															{
																														
																
																self.set_future_quote(response.future_product_output[0]);
																
															} 
															else
															{
																self.handle_multiple_future_product(response);
																
															}	
														}
														else
														{
															self.unset_future_quote();
															
														}
														
													   //// Setting current Quote ////
														if(response.current_product_count==1)
														{
															
															
															self.set_current_quote(response.current_product_output[0]);
														}
														else if(response.current_product_count==0)
														{
															self.unset_current_quote();
														}
														else
														{
															self.handle_multiple_current_product(response);
															
														}
													   
													   
													   				
													   
														/// focusing on quote output TAB
														
															$("a[href$='#rebates']").parent().removeClass("active");
															$("#rebates").removeClass("active");
															
															
															$("a[href$='#finalquote']").parent().addClass("active");
															$("#finalquote").removeClass("fade");
															$("#finalquote").addClass("active"); 
													}
													else
													{
														self.unset_current_quote();
														self.unset_future_quote();
														
														
														
														app.alert.show('no_quote_found', {
															level: 'error',
															messages: response.msg,
															
															});
													}
					
									}, this)
								});		
		
	},
	
	_render: function(){
        $('.dashlet-content').css('max-height', 'none');
        $('.dashlet-content').children().css('max-height', 'none');
        var self = this;
		this.$el.css('max-height', 'none');
        // self.dashletConfig.view_panel[0].height = '1000px';
        // app.view.View.prototype._render.call(this);

		/*
		$('body').on('click', '[id^="sh-errors-"]', function(){alert('hi');
			$('div[id^="container-errors-"]').hide();
			var id = $(this).attr('id').replace('sh-', 'container-');
			if($(id).length > 0){
				$(id).show();
			}
		});
		*/
		
        self._super('_render');
    },
	_dispose: function()
	{
		var self = this;
		//clearInterval(this.mytime);
		
		self._super('_dispose');
	},

});