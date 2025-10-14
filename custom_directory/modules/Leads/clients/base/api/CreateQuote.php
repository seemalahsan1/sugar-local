<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class CreateQuote extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'CreateQuote' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'CreateQuote'),

                //endpoint variables
                'jsonParams' => array("filter"),

                //method to call
                'method' => 'getCreateQuoteFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getCreateQuoteFunc',
            ),
        );
    }
	public function getCreateQuoteFunc($api, $args)
	{
		
		$lead_id=$args['lead_id'];
	
		
		if(empty($lead_id))
		{
			return "Cannot get Lead ID. Please try again.";
		}
		$lead_bean=BeanFactory::retrieveBean("Leads", $lead_id);
		if(empty($lead_bean))
		{
			return "Cannot Load Lead Info. Please try again";
		}
		global $current_user;
		$brand_select = $lead_bean->brand_select_c;
		if($lead_bean->status=='ConvertedToMembership')
		{
			return "The Lead is already converted to Member"; 
					
		}
		
		/*****Loading configuration options *****/
		$sql= " select retained_age_based_discount_c, abd_percentage_calculation_c from br_brand A, br_brand_cstm B where A.id=B.id_c and A.deleted=0 and B.brand_c='$brand_select' limit 1";

		$result_config_param=$GLOBALS["db"]->query($sql);
		if($result_config_param->num_rows>0)
		{
			$config_param=array();
			$row = $result_config_param->fetch_assoc();
			
			$config_param['Retained Age Based Discount']=$row['retained_age_based_discount_c'];
			$config_param['ABD Percentage Calculation']=$row['abd_percentage_calculation_c'];
			
		}
		else
		{
			return "Cannot Load Brand($brand_select) related configuration."; 
		}
		/*****end of Loading configuration options *****/

		/***** loading allowed combination related configuration options ******/

		$sql="select fields_to_be_hidden_c from  ac_allowed_combination A,			
				ac_allowed_combination_cstm B where A.id=B.id_c and A.deleted=0 and B.brand_select_c ='$brand_select'  Limit 1";
		$result_fields_to_be_hidden=$GLOBALS["db"]->query($sql);

		if($result_fields_to_be_hidden->num_rows>0)
		{

			$row = $result_fields_to_be_hidden->fetch_assoc();
			if(!empty($row['fields_to_be_hidden_c']))
			{
				 
				$fields_to_be_hidden=str_replace("^","",$row['fields_to_be_hidden_c']);
				$fields_to_be_hidden=explode(",", $fields_to_be_hidden);
				
			}
		}
		else
		{
			return "Cannot Load Allowed Combination($brand_select) related configuration."; 
		}
		if(empty($fields_to_be_hidden))
		{
			$fields_to_be_hidden=array();
		}
		$policy_start_date=date("Y/m/d");

		$multi_brand_flag=1;



		$state_dropdown=json_decode($args['state_values'], true);
		$class_dropdown=json_decode($args['membership_class_values'], true);
		$hospital_dropdown=json_decode($args['hospital_values'], true);
		$extra_dropdown=json_decode($args['ancillary_values'], true);
		$brand_dropdown=json_decode($args['brand_values'], true);

		$brand_select_label = $brand_dropdown[$brand_select];

		
		
		$rebate_tier_dropdown=json_decode($args['rebate_tier_values'], true);
		$rebate_level_dropdown=json_decode($args['rebate_level_values'], true);
		$payment_frequency=json_decode($args['frequency_values'], true);

		
		
		//// for defaulting Oldest and Youngest Birtdate field 
		
		$lead_bithdate=$lead_bean->birthdate;
		$other_person_birthdate = "";
		$sql="select  B.birthdate from leads_contacts_1_c A 
            inner join contacts B on A.leads_contacts_1contacts_idb = B.id and B.deleted=0  
            inner join contacts_cstm C on B.id=C.id_c and C.relationship_code_c in ('Sps', 'Ptnr','Dfct')
            where
            A.leads_contacts_1leads_ida='" .  $lead_bean->id . "' and A.deleted=0 Limit 1";
		$result_birthdate = $GLOBALS['db']->query($sql);
		if($result_birthdate->num_rows==1)
		{
			$row_bithdate = $result_birthdate->fetch_assoc();
			$other_person_birthdate = $row_bithdate['birthdate'];
		}
		$youngest_birthdate="";
		$oldest_birthdate="";
		
		if(!empty($lead_bithdate) && !empty($other_person_birthdate))
		{
			if(strtotime($lead_bithdate) < strtotime($other_person_birthdate))
			{
				$youngest_birthdate=$other_person_birthdate;
				$oldest_birthdate=$lead_bithdate;
			}
			else
			{
				$youngest_birthdate=$lead_bithdate;
				$oldest_birthdate=$other_person_birthdate;
			}
		}
		else
		{
			$oldest_birthdate = (!empty($lead_bithdate))? $lead_bithdate : $other_person_birthdate;
		}
		
		if(!empty($oldest_birthdate))
		{
			$oldest_birthdate = date("d/m/Y" , strtotime($oldest_birthdate)) ;
		}
		if(!empty($youngest_birthdate))
		{
			$youngest_birthdate = date("d/m/Y" , strtotime($youngest_birthdate)) ;
		}
		 
		
		//// end for defaulting Oldest and Youngest Birtdate field 

	
		
		$return_html="";
		
		$return_html .=
		<<<EOQ
		
		<script type="text/javascript">
			$(document).ready(function(){
				change_rebate_tier();
				change_hospital_level();
				change_extra_level();
			});
			$.fn.datepicker.defaults.format = 'dd/mm/yyyy';
			$( '#policy_start_date' ).datepicker({
			 endDate: new Date(),
			 altFormat: "yyyy/mm/dd",
			 autoclose: true,
				}).on('changeDate', function(ev){
				
				
				 $(this).change();
			});
			temp_date = new Date();
			var current_date="";
			var tt="";
			tt=tt + temp_date.getDate();
			tt=tt.padStart(2,"0");
			current_date =tt +"/" ;
			tt="";
			tt=tt + (temp_date.getMonth()+1);
			tt=tt.padStart(2,"0");
			current_date = current_date + tt +"/" ;
			tt="";
			tt=tt + temp_date.getFullYear();
			current_date = current_date + tt;
			$( '#policy_start_date' ).val(current_date);
			
			//$( '#youngest_birthdate' ).datepicker({'dateFormat':'dd-mm-yyyy'});
			$('#youngest_birthdate').datepicker({
			 endDate: new Date(),
			 altFormat: "yyyy/mm/dd",
			 autoclose: true,
				}).on('changeDate', function(ev){
				
				
				 $(this).change();
			});
			
			$('#oldest_birthdate').datepicker({
			 endDate: new Date(),
			 altFormat: "yyyy/mm/dd",
			 autoclose: true,
				}).on('changeDate', function(ev){
				
				 $(this).change();
			});
			
			
			calculate_max_age_and_lhc();
			calculate_rebate_level();
			
	
		function check_policy_start_date()
		{
				policy_start_date=$('#policy_start_date').val();
				policy_start_date=policy_start_date.split("/");
				policy_start_date=policy_start_date[2]+"/"+policy_start_date[1]+"/"+policy_start_date[0];
				
				policy_Date= new Date(policy_start_date);
				current_Date= new Date();
				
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
					$('#policy_start_date').val("");
				}
				else
				{
					$('#policy_start_date').removeClass('edit error');
				} 
		}
 
		//Changing the rebate tier dropdown dynamically based on the selected class  CRM_KUNAL Starts
		 
		 $('#class_dropdown').on('change',function(){
			change_rebate_tier();
			change_hospital_level();
		 });
		 
		 $('#hospital_dropdown').on('change',function(){	
			change_extra_level();
		 });
 
		 function change_rebate_tier(){
			 var class_dropdown=$('#class_dropdown').val();
			if(['SPFam' , 'Fam' , 'FamX', 'SPFaX','FamD' ,'SPFaD',''].includes(class_dropdown) && $('#hospital_dropdown').val() == "" )
			{	
				 $("#extra_dropdown").closest("tr").hide();
			}
			else
			{
				 $("#extra_dropdown").closest("tr").show();
			}
			if(class_dropdown == "Sgl")
			{
				$("#rebate_tier_dropdown").empty();

				//var y = SUGAR.App.lang.getAppListStrings('rebate_tier_list');
				
				if(SUGAR.App.controller.context.get('model').fields.rebate_tier_c.visibility_grid=="")
				{
					y = SUGAR.App.lang.getAppListStrings(SUGAR.App.controller.context.get('model').fields.rebate_tier_c.options);
				}
				else
				{
					y = SUGAR.App.controller.context.get('model').fields.rebate_tier_c.options;
				}
				
				var result = Object.keys(y).map(function(key) {
				  return [Number(key), y[key]];
				});

				result.forEach(function(res){
					if(res[0]==4)
					{
						$("#rebate_tier_dropdown").append("<option value="+res[0]+" selected>"+res[1]+"</option>");
					}
					else
					{
						$("#rebate_tier_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					}	
				});
			
			}
			else
			{
				$("#rebate_tier_dropdown").empty();

				var y = SUGAR.App.lang.getAppListStrings('rebate_family_custom_list');
				var result = Object.keys(y).map(function(key) {
				  return [Number(key), y[key]];
				});

				result.forEach(function(res){
					
					if(res[0]==4)
					{
						$("#rebate_tier_dropdown").append("<option value="+res[0]+" selected>"+res[1]+"</option>");
					}
					else
					{
						$("#rebate_tier_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					}	
						
				});
			
			}
		 }
		//CRM_KUNAL ENDS

		function change_hospital_level(){
			var class_dropdown=$('#class_dropdown').val();
			
			$("#hospital_dropdown").empty();

			//var y = SUGAR.App.lang.getAppListStrings('hospital_setcode_list');	
			
			if(SUGAR.App.controller.context.get('model').fields.hospital_setcode_c.visibility_grid=="")
			{
				y = SUGAR.App.lang.getAppListStrings(SUGAR.App.controller.context.get('model').fields.hospital_setcode_c.options);
			}
			else
			{
				y = SUGAR.App.controller.context.get('model').fields.hospital_setcode_c.options;
			}
			
			var result = Object.keys(y).map(function(key) {
			  return [(key), y[key]];
			});

			result.forEach(function(res){
				
				//$("#hospital_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
				 switch (class_dropdown) {
					/*
					case  "Sgl":
					if (res[0]=='SC1' || res[0]=='PF1') { } else {
						$("#hospital_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					}
					break;
					case  "Cpl":
					if (res[0]=='SS5' || res[0]=='PS5') { } else {
						$("#hospital_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					}
					break;*/
					case  "Fam":
					case  "SPFam":
					case  "FamX":
					case  "SPFaX":
					case  "FamD":	
					case  "SPFaD":	
					if (res[0]=='SS5' || res[0]=='SS7') { } else {
						$("#hospital_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					}
					break;
					default:
					$("#hospital_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
					break;
				} 
				
				
					
			});
			if(['SPFam' , 'Fam' , 'FamX', 'SPFaX','FamD' ,'SPFaD',''].includes(class_dropdown) && $('#hospital_dropdown').val() == "" )
			{	
				 $("#extra_dropdown").closest("tr").hide();
			}
			else
			{
				 $("#extra_dropdown").closest("tr").show();
			}

		}	
		 
		function change_extra_level(){
			var hosp_dropdown=$('#hospital_dropdown').val();
			$("#extra_dropdown").empty();

				//var y = SUGAR.App.lang.getAppListStrings('ancillary_setcode_list');
				
				if(SUGAR.App.controller.context.get('model').fields.ancillary_setcode_c.visibility_grid=="")
				{
					y = SUGAR.App.lang.getAppListStrings(SUGAR.App.controller.context.get('model').fields.ancillary_setcode_c.options);
				}
				else
				{
					y = SUGAR.App.controller.context.get('model').fields.ancillary_setcode_c.options;
				}
				
				var result = Object.keys(y).map(function(key) {
				  return [(key), y[key]];
				});

				result.forEach(function(res){
					$("#extra_dropdown").append("<option value="+res[0]+">"+res[1]+"</option>");
						
				});
			
			
			if(hosp_dropdown == "SS5" || hosp_dropdown == "SC1" || hosp_dropdown=="SS7")
			{ 
			} 
			else {
				$("#extra_dropdown option[value='B']").remove();				
			}

			if(['SPFam' , 'Fam' , 'FamX', 'SPFaX','FamD' ,'SPFaD',''].includes($('#class_dropdown').val()) && $('#hospital_dropdown').val() == "" )
			{	
				 $("#extra_dropdown").closest("tr").hide();
			}
			else
			{
				 $("#extra_dropdown").closest("tr").show();
			}
			
		} 
		 
		function set_tab_completed_color()
		 {
			 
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
			payment_frequency=$('#payment_frequency').val();
			brand_select=$('#brand_select').val();
		
			if(policy_start_date!="" && state_dropdown!="" && class_dropdown!="" && (["Sgl","Cpl"].includes(class_dropdown) && (hospital_dropdown!="" || extra_dropdown!=""))
			|| (['SPFam' , 'Fam' , 'FamX', 'SPFaX','FamD' ,'SPFaD'].includes(class_dropdown) && (hospital_dropdown!="" && extra_dropdown!="")))
			
			{
				$("a[href$='#product']").css("background-color","lightgreen");
			}
			else
			{
				$("a[href$='#product']").css("background-color","transparent");
			}
			
			
			if((youngest_birthdate!="" || oldest_birthdate!="") && max_age!="")
			{
				$("a[href$='#dates']").css("background-color","lightgreen");
			}
			else
			{
				$("a[href$='#dates']").css("background-color","transparent");
			}
			
			if(rebate_tier_dropdown!="" && rebate_level_dropdown!="" && payment_frequency!="" && payment_frequency!="")
			{
				$("a[href$='#rebates']").css("background-color","lightgreen");
			}
			else
			{
				$("a[href$='#rebates']").css("background-color","transparent");
			}
			
		   
		 }
		 
		 function calculate_rebate_level(evt)		
		 {
			 set_tab_completed_color();
			 //console.log("in calcaute rebate level function");
			 rebate_tier_dropdown="";
			 max_age="";
			 rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
			 max_age=$('#max_age').val();
			 if(max_age=="" && rebate_tier_dropdown=="")
			 {
				 $('#rebate_level_dropdown').val("");
			 }
			 else
			 {
				 if(rebate_tier_dropdown==4)
				 {
					 if(max_age<65)
					 {
						 $('#rebate_level_dropdown').val("30");
					 }
					 else if(max_age>=65 && max_age<=69)
					 {
						 $('#rebate_level_dropdown').val("35");
					 }
					 else if(max_age>=70)
					 {
						 $('#rebate_level_dropdown').val("40");
					 }
					 
				 }
				 else if(rebate_tier_dropdown==1)
				 {
					 if(max_age<65)
					 {
						 $('#rebate_level_dropdown').val("20");
					 }
					 else if(max_age>=65 && max_age<=69)
					 {
						 $('#rebate_level_dropdown').val("25");
					 }
					 else if(max_age>=70)
					 {
						 $('#rebate_level_dropdown').val("30");
					 }
				 }
				else if(rebate_tier_dropdown==2)
				 {
					 if(max_age<65)
					 {
						 $('#rebate_level_dropdown').val("10");
					 }
					 else if(max_age>=65 && max_age<=69)
					 {
						 $('#rebate_level_dropdown').val("15");
					 }
					 else if(max_age>=70)
					 {
						 $('#rebate_level_dropdown').val("20");
					 }
				 }
				else if(rebate_tier_dropdown==3)
				 {
					 if(max_age<65)
					 {
						 $('#rebate_level_dropdown').val("0");
					 }
					 else if(max_age>=65 && max_age<=69)
					 {
						 $('#rebate_level_dropdown').val("0");
					 }
					 else if(max_age>=70)
					 {
						 $('#rebate_level_dropdown').val("0");
					 }
				 }

			 }
			 calculate_rebate_percentage();
		 }
		  function calculate_rebate_percentage(evt)		
		 {
				 set_tab_completed_color();
				 //console.log("in calcaute rebate percentage function");
				 rebate_tier_dropdown="";
				 max_age="";
				 rebate_tier_dropdown=$('#rebate_tier_dropdown').val();
				 max_age=$('#max_age').val();	 
				 $('#rebate_percenatge_dropdown').val("");
				 if(max_age=="" && rebate_tier_dropdown=="")
				 {
					 $('#rebate_percenatge_dropdown').val("");
				 }
				 else
				 {
					 if(rebate_tier_dropdown==3)
					 {
						 $('#rebate_percenatge_dropdown').val("0.000");
					 }
					 else if(rebate_tier_dropdown==4)
					 {
						 if(max_age<65)
						 {
							 $('#rebate_percenatge_dropdown').val("24.288");
						 }
						 else if(max_age>=65 && max_age<=69)
						 {
							 $('#rebate_percenatge_dropdown').val("28.337");
						 }
						 else if(max_age>=70)
						 {
							 $('#rebate_percenatge_dropdown').val("32.385");
						 }
					 }
					else if(rebate_tier_dropdown==1)
					 {
						 if(max_age<65)
						 {
							 $('#rebate_percenatge_dropdown').val("16.192");
						 }
						 else if(max_age>=65 && max_age<=69)
						 {
							 $('#rebate_percenatge_dropdown').val("20.240");
						 }
						 else if(max_age>=70)
						 {
							 $('#rebate_percenatge_dropdown').val("24.288");
						 }
					 }
					else if(rebate_tier_dropdown==2)
					 {
						 if(max_age<65)
						 {
							 $('#rebate_percenatge_dropdown').val("8.095");
						 }
						 else if(max_age>=65 && max_age<=69)
						 {
							 $('#rebate_percenatge_dropdown').val("12.143");
						 }
						 else if(max_age>=70)
						 {
							 $('#rebate_percenatge_dropdown').val("16.192");
						 }
					 }

				 }
			 }
			 function calculate_age(birthdate)
			 {
						//console.log("input birthdate " +  birthdate);
						birthdate=birthdate.split("/");
						birthdate=birthdate[2]+"/"+birthdate[1]+"/"+birthdate[0];
						var d = new Date(birthdate)
						//console.log("in age calculation");
						//console.log(d);
						
						var year = d.getFullYear();
						var month = d.getMonth();
						var day = d.getDate();
						var today = new Date();
						var age = today.getFullYear() - year;
						if (today.getMonth() < month || (today.getMonth() == month && today.getDate() < day)) {
						  age--;
						}
						
						return age;
			 }
			 
			  /********LHC HAMBS related change *********/
			 function calculate_lhc_percentage(age,birthdate,flag_30)
			 {
					birthdate=birthdate.split("/");
					birthdate=birthdate[2]+"-"+birthdate[1]+"-"+birthdate[0];
					brand_select=$('#brand_select').val();
					
					
					lhc_percentage="";
					
					if(flag_30)
					{
						lhc_percentage=0;
						return lhc_percentage;
					}
					
				
					SUGAR.App.api.call('GET', SUGAR.App.api.buildURL('Leads/getCalculatedLHC?brand=' + brand_select+'&birthdate=' + birthdate), null,{
							success: _.bind(function (response) {
								//console.log("Response is ")
								//console.log(response)
								if (response.status == 'ERROR') {
									
											SUGAR.App.alert.show('non_lhc_information', {
											level: 'error',
											messages: 'Cannot get LHC % from HAMBS',
											
										});
										
																
									
								}
								else
								{
									
									lhc_percentage=	response.LhcPercentage;
									
								}
								
								
							},  this), error: _.bind(function () {
								SUGAR.App.alert.show('non_lhc_information', {
											level: 'error',
											messages: 'Cannot get LHC % from HAMBS',
											
										});
										
							}),
						},{async: false});	
					
					return lhc_percentage;
					
			 }
			 
			 /********LHC HAMBS related change *********/

			function calculate_abd_discount_perc(age)
			{
				if(age>=18 && age <=25)
				{
					return 10;
				}
				else if (age==26)
				{
					return 8;
				}
				else if (age==27)
				{
					return 6;
				}
				else if (age==28)
				{
					return 4;
				}
				else if (age==29)
				{
					return 2;
				}
				else 
				{
					return 0;
				}
				return 0;
			}
			function calculate_retained_age_based_discount_percentage(old, young, flag, young_birthdate, old_birthdate)
			{
				//console.log("old  " + old +"young " + young + "flag " + flag + "youngest birthe" + young_birthdate + "oldest" + old_birthdate);
				if(flag=="average")
				{
					if(young_birthdate!="" && old_birthdate!="")
					{
						avg = (calculate_abd_discount_perc(old) + calculate_abd_discount_perc(young))/2;
						if(avg>=0 && avg <=10)
						{
							return avg;
						}
						else
						{
							return 0;
						}
					}
					else if (young_birthdate!="")
					{
						avg = calculate_abd_discount_perc(young);
						if(avg>=0 && avg <=10)
						{
							return avg;
						}
						else
						{
							return 0;
						}
					}
					else if(old_birthdate!="")
					{
						avg = calculate_abd_discount_perc(old);
						if(avg>=0 && avg <=10)
						{
							return avg;
						}
						else
						{
							return 0;
						}
					}
					else
					{
						return 0;
					}
				}
				else if(flag=="youngest")
				{
					if (young_birthdate!="")
					{
						avg = calculate_abd_discount_perc(young);
						if(avg>=0 && avg <=10)
						{
							return avg;
						}
						else
						{
							return 0;
						}
					}
					else
					{
						return 0;
					}
				}
				else if(flag=="oldest")
				{
					if(old_birthdate!="")
					{
						avg = calculate_abd_discount_perc(old);
						if(avg>=0 && avg <=10)
						{
							return avg;
						}
						else
						{
							return 0;
						}
					}
					else
					{
						return 0;
					}
				}
				
				return 0;
			}

			function check_abd_percentage_val()
			{
				retained_age_based_discount_percentage = $('#retained_age_based_discount_percentage').val();
				if(retained_age_based_discount_percentage<0 || retained_age_based_discount_percentage>10)
				{
					$('#retained_age_based_discount_percentage').val("");
				}
			}
			 function calculate_max_age_and_lhc(event)
			 {
				 set_tab_completed_color();	
				 //console.log("in calculate_max_age_and_lhc function");
				 youngest_birthdate="";
				 oldest_birthdate="";
				 oldest_age=0;
				 youngest_age=0;
				 lhc_old=0;
				 lhc_young=0;
				 youngest_birthdate=$('#youngest_birthdate').val();
				 oldest_birthdate=$('#oldest_birthdate').val();
				 flag_retained_age_based_discount_percentage=$('#flag_retained_age_based_discount_percentage').val();
				 flag_abd_percentage_calculation=$('#flag_abd_percentage_calculation').val();
				 
					 
				
				 
				//console.log("yougesn " + youngest_birthdate + "oldest " + oldest_birthdate);
				 if(youngest_birthdate=="" && oldest_birthdate=="")
				 {
					 //console.log("Retrun");
					 $('#max_age').val("");
					 $('#lhc_percentage').val("");
					 $('#retained_age_based_discount_percentage').val("");
					 return;
				 }
				 
				 youngest_30th_question = document.getElementById("youngest_30th_question").checked;
				 oldest_30th_question = document.getElementById("oldest_30th_question").checked;
				 //console.log("check boox output " + $('#youngest_30th_question').checked + "," +  oldest_30th_question);
				 if(oldest_birthdate !="")
				 {
					oldest_age=calculate_age(oldest_birthdate);
					lhc_old=calculate_lhc_percentage(oldest_age,oldest_birthdate,oldest_30th_question);	
					//console.log("Oldest age " + oldest_age + "oldest lhc_percentage" + lhc_old);
				 }
				 
				 if(youngest_birthdate !="")
				 {
					 youngest_age=calculate_age(youngest_birthdate);
					 lhc_young=calculate_lhc_percentage(youngest_age,youngest_birthdate,youngest_30th_question);	
					 //console.log("Youngest age " + youngest_age + "lhc  youngest" + lhc_young);
				 }
				 
				  //console.log("yougesn " + youngest_birthdate + "oldest " + oldest_birthdate + "yougest age" + youngest_age + "oldest age"+oldest_age);
				 
				 ////// max age calculation////
				 if(oldest_age> 0 || youngest_age > 0)
				 {
					 max_age=oldest_age;
					 if(youngest_age > oldest_age)
					 {
						 max_age=youngest_age;
					 }
					 $('#max_age').val(max_age);
					 $('#max_age').trigger("onchange");
				 }
				 else
				 {
					 $('#max_age').val("");
				 }
				 
				 //// LHC calculation
				 lhc_percentage=0;
				 /*********LHC HAMBS related changes **************/
				 if(oldest_birthdate !="" && youngest_birthdate !="")
				 {
					
					lhc_percentage=(lhc_old +lhc_young)/2 ;
							
				 }
				 else if(oldest_birthdate !="" )
				 {
					 
					 lhc_percentage=lhc_old;
				 }
				 else if(youngest_birthdate !="")
				 {
					 
					 lhc_percentage=lhc_young;
				 }
				 $('#lhc_percentage').val(lhc_percentage);
				/*********end of LHC HAMBS related changes **************/
				
				
				
				/// retained age based discount percentage calculation
				
				flag_retained_age_based_discount_percentage, flag_abd_percentage_calculation
				if(flag_retained_age_based_discount_percentage=="yes")
				{
					retained_age_based_discount_percentage= calculate_retained_age_based_discount_percentage(oldest_age, youngest_age,flag_abd_percentage_calculation,youngest_birthdate,oldest_birthdate);
					$('#retained_age_based_discount_percentage').val(retained_age_based_discount_percentage); 
				}
			 }	 
			</script>
EOQ;
		$return_html .= 	
			'<!DOCTYPE html>
			<html>
			<head>
				<meta charset="utf-8">
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<title>Generate Quote</title>
			</head>
			<body >

			<div class="container-fluid" style="height:350px;width:500px;overflow:scroll;">
			<ul class="nav nav-tabs">
				<li class="active" ><a data-toggle="tab" href="#product" >Product</a></li>
				<li><a data-toggle="tab" href="#dates">Age</a></li>
				<li><a data-toggle="tab" href="#rebates">Financial</a></li>
				<li><a data-toggle="tab" href="#finalquote">Final Quote</a></li>
				<!---- new tab added for Quote revamp -->
				<li><a data-toggle="tab" href="#existingquotes">Saved Quotes</a></li>
			</ul>

			<div class="tab-content" >
				<div id="product" class="tab-pane active" >
				<br>
				<table style="margin-left:10px;margin-right:10px">
						
						<tr>	
							<td style="padding-right:30px;"><b>Brand</b> </td>
							<td>		
								
								<strong>'
								
								 . $brand_select_label . 
								
								'</strong>	
								
								
							</td>
						</tr>
						<tr>	
							<td style="padding-right:30px;"><b>Policy Start Date</b> </td>
							<td>		
								<input type="text"  id="policy_start_date" style="width:100px;margin-bottom:8px;margin-top:6px;" placeholder="dd/mm/yyyy" onchange="check_policy_start_date();set_tab_completed_color();"></input>
							</td>
						</tr>
						
						<tr>	
							<td style="padding-right:100px;"><b>State </b></td>
							<td>		
								<select id="state_dropdown" onchange="set_tab_completed_color()">';
								
		foreach($state_dropdown as $key=>$val)
		{
		
			$return_html .='<option value= "' . $key . '" ';
			$return_html .=($key==$lead_bean->primary_address_state)?"selected":"";
			$return_html .= '>' . $val . '</option>';
		
		}
		$return_html .=
								'</select>
							</td>
						</tr>
						<tr>	
							<td style="padding-right:100px;"><b>Class</b> </td>
							<td>		
								<select id="class_dropdown" onchange="set_tab_completed_color()">';
		
		foreach($class_dropdown as $key=>$val)
		{
			$return_html .=	'<option value= "' .  $key . '" >' . $val . '</option>';
		
		}
		
		$return_html .=									
								'</select>
							</td>
						</tr>
						
						<tr>	
							<td style="padding-right:100px;"><b>Hospital</b> </td>
							<td>		
								<select id="hospital_dropdown" onchange="set_tab_completed_color()">';
		
		foreach($hospital_dropdown as $key=>$val)
		{
		
			$return_html .= '<option value= "' . $key . '" >' . $val . '</option>';
		}
		
		$return_html .=
		
								'</select>
							</td>
						</tr>
						
						<tr>	
							<td style="padding-right:100px;"><b>Extras </b></td>
							<td>		
								<select id="extra_dropdown" onchange="set_tab_completed_color()">';
								
		foreach($extra_dropdown as $key=>$val)
		{
			$return_html .='<option value= "' . $key . '" >' .  $val . '</option>';
		}
		$return_html .=
		
								'</select>
							</td>
						</tr>
						
					  </table>
				</div>
				<div id="dates" class="tab-pane fade">
				<br>
						<table style="margin-left:10px;margin-right:10px">
							<tr>	
								<td style="padding-right:30px;"><b>Oldest Birthdate</b></td>
								<td>		
									<input type="text"  id="oldest_birthdate" style="width:100px;" placeholder="dd/mm/yyyy" onfocusout="calculate_max_age_and_lhc(event)" value="' . $oldest_birthdate . '"></input>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:30px;"></td>
								<td>		
									<input type="checkbox"  id="oldest_30th_question" onchange="calculate_max_age_and_lhc(event)"> Continous cover since 30th birthday?</input>
								</td>
							</tr>

							<tr>	
								<td style="padding-right:30px;"><b>Youngest Birthdate <b/></td>
								<td>		
									<input type="text"  id="youngest_birthdate" style="width:100px;" placeholder="dd/mm/yyyy" onfocusout="calculate_max_age_and_lhc(event)" value="' . $youngest_birthdate . '"></input>
								</td>
							</tr>
							
							<tr>	
								
								<td style="padding-right:30px;"></td>
								<td>		
									<input type="checkbox"  id="youngest_30th_question" onchange="calculate_max_age_and_lhc(event)"> Continous cover since 30th birthday?</input>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:30px;"><b> Max Age</b></td>
								<td>		
									<input type="text"  id="max_age" style="width:100px;margin-top:8px" maxlength="3" onkeypress="return event.charCode >= 48 && event.charCode <= 57" onchange="calculate_rebate_level(event)" readonly></input>
								</td>  
							</tr>
							
						</table>
				</div>';
		
		
		$return_html .=		
				'<div id="rebates" class="tab-pane fade">
				<br>
					<table style="margin-left:10px;margin-right:10px">
							<tr>	
								<td style="padding-right:30px;" ><b>Rebate Tier</b></td>
								<td>		
									<select id="rebate_tier_dropdown" onchange="calculate_rebate_level(event)">';
		
		foreach($rebate_tier_dropdown as $key=>$val)
		{
			$return_html .= '<option value= "' . $key . '" ';
			$return_html .= ($key==4)?"selected":"";
			$return_html .= '>' . $val . '</option>';

		}
		
		$return_html .=
		
									'</select>
								</td>
							</tr>';

		if(in_array("rebate_level",$fields_to_be_hidden))
		{
			$return_html .=	'<input type="hidden"  id="rebate_level_dropdown" style="width:60px;margin-bottom:8px" maxlength="3" onchange="set_tab_completed_color()" readonly></input>';
			
		} 
		else 
		{
			$return_html .=	
							'<tr>	
								<td style="padding-right:30px;"><b>Rebate Level </b></td>
								
								<td>		
									<input type="text"  id="rebate_level_dropdown" style="width:60px;margin-bottom:8px" maxlength="3" onchange="set_tab_completed_color()" readonly></input>
								</td>  
							</tr>';
			
		
		}
		$return_html .=	
						'<tr>	
								<td style="padding-right:30px;"><b>Rebate Percentage </b></td>
								
								<td>		
									<input type="text"  id="rebate_percenatge_dropdown" style="width:60px;margin-bottom:8px" maxlength="3" onchange="set_tab_completed_color()" readonly></input>
								</td>  
							</tr>
							<tr>	
								<td style="padding-right:30px;"><b>LHC %</b></td>
								<td>		
									<input type="text"  id="lhc_percentage" style="width:60px;margin-bottom:8px" maxlength="5" onchange="set_tab_completed_color()"></input>
								</td>
							</tr>';
		
		

		if(strtolower($config_param['Retained Age Based Discount']) == "yes")
		{
			
			$return_html .=	
							'<tr>	
								<td style="padding-right:30px;"><b>Age Based Discount %</b></td>
								<td>		
									<input type="text"  id="retained_age_based_discount_percentage" style="width:60px;margin-bottom:8px" maxlength="2" onkeypress="return event.charCode >= 48 && event.charCode <= 57" onchange="check_abd_percentage_val();set_tab_completed_color()"></input>
								</td>
							</tr>
							
							<input type="hidden" id="flag_retained_age_based_discount_percentage" value="' . "yes" . '" ></input>
							<input type="hidden" id="flag_abd_percentage_calculation" value="' . $config_param['ABD Percentage Calculation'] .'"  ></input>';
							
		
		}
		
		
		$return_html .=	
		
							'<tr>	
								<td style="padding-right:30px;"><b>Payment Frequency </b></td>
								<td>		
									<select id="payment_frequency" onchange="set_tab_completed_color()">';
		
		foreach($payment_frequency as $key=>$val)
		{
			$return_html .=	'<option value="' . $key . '" >' .  $val . '</option>';
		
		}
		
	
		$return_html .=	
									
									'</select>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:30px;"></td>
								<td>		
									<input type="checkbox"  id="is_discount_included" checked> Is Discount Included?</input>
								</td>
							</tr>
							<tr>	
								<td colspan="2"><br></td>
							</tr>
							<tr>
									 <td colspan="2" style="text-align:center"> <input type="button" id="calculate_quote" value="Calculate" style="width:200px; font-weight:bold"></input></td>

							<tr>
							
						</table>';
					
						
						/*
						<!--input type="hidden" id="eligibility_reasoncode" value= <?php //echo $eligibility_reasoncode; ?>  ></input>
						<input type="hidden" id="eligibility_subreasoncode" value=<?php //echo $eligibility_subreasoncode; ?>  ></input>
						<input type="hidden" id="group_code" value=<?php// echo $group_code; ?>  ></input>
						<input type="hidden" id="agency_code" value=<?php //echo $agency_code; ?>  ></input>
						<input type="hidden" id="branch_code" value=<?php //echo $branch_code; ?>  ></input>
						<input type="hidden" id="location_code" value=<?php //echo $location_code; ?>  ></input>
						<input type="hidden" id="site_code" value=<?php //echo $site_code; ?>  ></input>
						<input type="hidden" id="email_address" value=<?php //echo $email_address; ?>  ></input-->*/
						
		$return_html .=					
						'<input type="hidden" id="multi_brand_flag" value="' . $multi_brand_flag . '"></input>
						<input type="hidden" id="brand_select" value="' . $brand_select . '"></input>
						<input type="hidden" id="save_1_product_rate_detail_id" value=""  ></input>
						<input type="hidden" id="save_1_quote_information_id" value="" ></input>
						<input type="hidden" id="save_1_product_rate_id" value=""  ></input>
						<input type="hidden" id="save_1_effective_date" value=""  ></input>
						<input type="hidden" id="save_1_net_amount" value=""  ></input>
						<input type="hidden" id="save_1_lhc_loading_amount" value=""  ></input>
						<input type="hidden" id="save_1_rebate_amoumt" value=""  ></input>
						<input type="hidden" id="save_1_discount_amount" value=""  ></input>
						<input type="hidden" id="save_1_subsidy" value=""  ></input>
						<input type="hidden" id="save_1_gross_amount" value=""  ></input>
						<input type="hidden" id="save_1_hos_net_amount" value=""  ></input>
						<input type="hidden" id="save_1_anc_net_amount" value=""  ></input>
						<input type="hidden" id="save_1_hos_abd_amount" value=""  ></input>
						<input type="hidden" id="save_1_anc_abd_amount" value=""  ></input>
						<input type="hidden" id="save_1_abd_amount" value=""  ></input>
						<input type="hidden" id="save_1_product" value=""  ></input>
						<input type="hidden" id="save_1_product_desc" value=""  ></input>
						<input type="hidden" id="save_2_product_rate_detail_id" value=""  ></input>
						<input type="hidden" id="save_2_quote_information_id" value=""  ></input>
						<input type="hidden" id="save_2_product_rate_id" value=""  ></input>
						<input type="hidden" id="save_2_effective_date" value=""  ></input>
						<input type="hidden" id="save_2_net_amount" value=""  ></input>
						<input type="hidden" id="save_2_lhc_loading_amount" value=""  ></input>
						<input type="hidden" id="save_2_rebate_amoumt" value=""  ></input>
						<input type="hidden" id="save_2_discount_amount" value=""  ></input>
						<input type="hidden" id="save_2_subsidy" value=""  ></input>
						<input type="hidden" id="save_2_gross_amount" value=""  ></input>
						<input type="hidden" id="save_2_hos_net_amount" value=""  ></input>
						<input type="hidden" id="save_2_anc_net_amount" value=""  ></input>
						<input type="hidden" id="save_2_hos_abd_amount" value=""  ></input>
						<input type="hidden" id="save_2_anc_abd_amount" value=""  ></input>
						<input type="hidden" id="save_2_abd_amount" value=""  ></input>
						<input type="hidden" id="save_2_product_desc" value=""  ></input>
						<input type="hidden" id="save_2_product" value=""  ></input>
						
				</div>
				<div id="finalquote" class="tab-pane fade">
				<br>
						<table style="margin-left:10px;margin-right:10px">
							<tr>	
								<td style="padding-right:10px;"><b>Product</b></td>
								<td style="padding-right:10px;">		
									<span id="current_product_desc"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_product_desc"></span>
								</td>
								
							</tr>
							<tr>	
								<td style="padding-right:10px;"><b>Rate Effective from</b></td>
								<td style="padding-right:10px;">		
									<span id="current_effective_date"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_effective_date"></span>
								</td>
								
							</tr>
						
							<tr>	
								<td style="padding-right:10px;"><b>Payment / Period</b></td>
								<td style="padding-right:10px;">		
									<span id="current_payment_period"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_payment_period"></span>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:10px;"><b>Frequency</b></td>
								<td style="padding-right:10px;">		
									<span id="current_frequency_selected"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_frequency_selected"></span>
								</td>
							</tr>
							<!--<tr>	
								<td style="padding-right:10px;"><b>LHC</b></td>
								<td style="padding-right:10px;">		
									<span id="current_lhc"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_lhc"></span>
								</td>
							</tr> -->
							<tr>	
								<td style="padding-right:10px;"><b>LHC %</b></td>
								<td style="padding-right:10px;">		
									<span id="current_lhc_percent"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_lhc_percent"></span>
								</td>
							</tr> 
							<tr>	
								<td style="padding-right:10px;"><b>Less Discounts</b></td>
								<td style="padding-right:10px;">		
								</td>
								<td style="padding-right:10px;">		
								</td>
							</tr>
							<!-- <tr>	
								<td style="padding-right:10px;"><b>Rebate</b></td>
								<td style="padding-right:10px;">		
									<span id="current_rebate"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_rebate"></span>
								</td>
							</tr> -->
							<tr>	
								<td style="padding-right:10px;"><b>Rebate Tier</b></td>
								<td style="padding-right:10px;">		
									<span id="current_rebate_level"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_rebate_level"></span>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:10px;"><b>Discount</b></td>
								<td style="padding-right:10px;">		
									<span id="current_discount"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_discount"></span>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:10px;"><b>Subsidy</b></td>
								<td style="padding-right:10px;">		
									<span id="current_subsidy"></span>
								</td>
								<td style="padding-right:10px;">		
									<span id="future_subsidy"></span>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:10px;"><br></td>
								<td style="padding-right:10px;">		
									<br>
								</td>
								<td style="padding-right:10px;">		
									<br>
								</td>
							</tr>
							<tr>	
								<td style="padding-right:10px;"></td>
								<td style="padding-right:10px;">		
									<input type="button" id="save_1" value="Save" style="width:80px; font-weight:bold; display: none"></input>
								</td>
								<td style="padding-right:10px;">		
									<input type="button" id="save_2" value="Save" style="width:80px; font-weight:bold; display: none"></input>
								</td>
							</tr>
						</table>
				</div>
				<!---- new tab detail for Quote revamp -->
				<div id="existingquotes" class="tab-pane fade">
					<br />
				</div>

				
			</div>

			</div>

			</body>
			</html>';
			
	
					
		return $return_html;

	}
	
}

?>

