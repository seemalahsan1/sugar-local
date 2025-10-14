<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class saveQuoteInformation extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('RQ_Rate_Quote', 'saveQuoteInformation'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'saveQuoteInformationFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'saveQuoteInformation',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function saveQuoteInformationFunc($api, $args)
    {

			
			global $current_user;
			$response=array();
			$response['status']="Error";
			$response['msg']="";
			
			$GLOBALS['log']->fatal("Current user is  " .  $current_user->first_name);
			$GLOBALS['log']->fatal("api argument parameter  " .  json_encode($args));
			
			$policy_start_date=$args['policy_start_date'];
			
			$state_dropdown=$args['state_dropdown'];
			$class_dropdown=$args['class_dropdown'];
			$hospital_dropdown=$args['hospital_dropdown'];
			$extra_dropdown=$args['extra_dropdown'];
			$max_age=$args['max_age'];
			$rebate_tier_dropdown=$args['rebate_tier_dropdown'];
			$rebate_level_dropdown=$args['rebate_level_dropdown'];
			$lhc_percentage=$args['lhc_percentage'];
			$payment_frequency=$args['payment_frequency'];
			$is_discount_included=$args['is_discount_included'];
			$eligibility_reasoncode=$args['eligibility_reasoncode'];
			$eligibility_subreasoncode=$args['eligibility_subreasoncode'];
			$group_code=$args['group_code'];
			$branch_code=$args['branch_code'];
			$location_code=$args['location_code'];
			$branch_code=$args['branch_code'];
			$location_code=$args['location_code'];
			$site_code=$args['site_code'];
			$agency_code=$args['agency_code'];
			
			$net_amount=$args['net_amount'];
			$lhc_amount=$args['lhc_amount'];
			$rebate_amount=$args['rebate_amount'];
			$discount_amount=$args['discount_amount'];
			$subsidy_amount=$args['subsidy_amount'];
			$gross_amount=$args['gross_amount'];
			//$annual_fee=$args['annual_fee'];
			$hos_net_amount=$args['hos_net_amount'];
			$anc_net_amount=$args['anc_net_amount'];
			
			$hos_abd_amount=$args['hos_abd_amount'];
			$anc_abd_amount=$args['anc_abd_amount'];
			$abd_amount=$args['abd_amount'];
			
			$lead_id=$args['lead_id'];
			$product_desc=$args['product_desc'];
			$email_address=$args['email_address'];
			$product_rate_code=$args['product_rate_code'];
			
			$product_rate_quote_detail_id=$args['product_rate_quote_detail_id'];
			$quote_information_id=$args['quote_information_id'];
			$product_rate_id=$args['product_rate_id'];
			$effective_date=$args['effective_date'];
			
			$youngest_birthdate=$args['youngest_birthdate'];
			$oldest_birthdate=$args['oldest_birthdate'];
			$retained_age_based_discount_percentage=$args['retained_age_based_discount_percentage'];
			$GLOBALS['log']->fatal("in save abd perc value us  " .  $retained_age_based_discount_percentage);
			$lead_bean=BeanFactory::retrieveBean("Leads", $lead_id);
			if(empty($lead_bean))
			{
				$response['status']="Error";
				$response['msg']="Lead record cannot be fetached. Please try again.";
				return $response;
			}
			
			$new_rate_quote_bean = BeanFactory::getBean("RQ_Rate_Quote");
					
			if(empty($new_rate_quote_bean))
			{
				$response['status']="Error";
				$response['msg']="New Quote Bean cannot be cerated. Please try again.";
				return $response;
			}				
			
			$new_rate_quote_bean->rebate_tier_c=$rebate_tier_dropdown;
			$new_rate_quote_bean->hospital_setcode_c=$hospital_dropdown;
			$new_rate_quote_bean->ancillary_setcode_c=$extra_dropdown;
			$new_rate_quote_bean->state_c=$state_dropdown;
			
			$new_rate_quote_bean->payment_frequency_c=$payment_frequency;
			$new_rate_quote_bean->membership_type_c=$class_dropdown;
			
			$new_rate_quote_bean->oldest_age_c=$max_age;
			
			$new_rate_quote_bean->rebate_level_c=$rebate_level_dropdown;
			
			$new_rate_quote_bean->product_rate_code_c=$product_rate_code;
			
			$new_rate_quote_bean->product_rate_code_desc_c=$product_desc;
			$new_rate_quote_bean->policy_start_date_c= date("d/m/Y",strtotime($policy_start_date));
			
			$GLOBALS['log']->fatal("NEW quote join date " .  $new_rate_quote_bean->policy_start_date_c."  ".$policy_start_date);
			
			$new_rate_quote_bean->effective_date_c=$effective_date;
			
			$new_rate_quote_bean->pqd_productratequotedetail_id_c=$product_rate_quote_detail_id;
			
			
			$new_rate_quote_bean->qi_quote_information_id_c=$quote_information_id;
			$new_rate_quote_bean->pr_product_rates_id_c=$product_rate_id;
			
			$new_rate_quote_bean->est_lhc_amount_c=$lhc_amount;
			
			$new_rate_quote_bean->total_rate_c=$net_amount
			;
			//$new_rate_quote_bean->total_annually_c=$annual_fee;
			$new_rate_quote_bean->hospital_set_rate_c=$hos_net_amount;
			$new_rate_quote_bean->ancillary_set_rate_c=$anc_net_amount;
			$new_rate_quote_bean->lhc_percentage_c=$lhc_percentage;
			$new_rate_quote_bean->discount_factor_c=$discount_amount;
			$new_rate_quote_bean->is_discount_included_c=$is_discount_included;
			
			$new_rate_quote_bean->total_gross_amount_c=$gross_amount;
			$new_rate_quote_bean->total_rebate_amount_c=$rebate_amount;
			$new_rate_quote_bean->total_subsidy_amount_c=$subsidy_amount;
			$new_rate_quote_bean->hos_abd_amount_c=$args['hos_abd_amount'];
			$new_rate_quote_bean->anc_abd_amount_c=$args['anc_abd_amount'];
			$new_rate_quote_bean->abd_amount_c=$args['abd_amount'];
			
			
			$new_rate_quote_bean->youngest_birthdate_c=$youngest_birthdate;
			$new_rate_quote_bean->oldest_birthdate_c=$oldest_birthdate;
			$new_rate_quote_bean->retained_age_based_discount_c =$retained_age_based_discount_percentage;
			
			$GLOBALS['log']->fatal("in save abd perc value ussss  " .  $retained_age_based_discount_percentage. "," . $new_rate_quote_bean->retained_age_based_discount_c);
			
			$new_rate_quote_bean->status_c='Used';
			$new_rate_quote_bean->brand_select_c=$lead_bean->brand_select_c;
			$new_rate_quote_bean->badge_brand_c=$lead_bean->brand_select_c;
			$new_rate_quote_bean->leads_rq_rate_quote_1leads_ida=$lead_id;
			$new_rate_quote_bean->assigned_user_id=$current_user->id;
			
			$new_rate_quote_bean->save();

			if(empty($new_rate_quote_bean->id))
			{
				$response['status']="Error";
				if($policy_start_date >= $effective_date)
				{
					$response['msg']="Cannot create Current Quote Record. Please try again.";
				}
				else
				{
					$response['msg']="Cannot create Future Quote Record. Please try again.";
				}
			}
			else
			{
				$response['status']="OK";
				
				if($policy_start_date >= $effective_date)
				{
					$response['msg']="Current Quote Record has been created successfully.";
				}
				else
				{
					$response['msg']="Future Quote Record has been created successfully.";
				}
			}
			return $response;
			
			
			
		
			
	}


				



}