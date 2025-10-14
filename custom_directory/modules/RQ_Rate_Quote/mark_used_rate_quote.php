<?php

class Mark_Used_Rate_Quote
{
    static $already_ran = false;
    static $already_ran_for_id = 0;

	
	function do_mark_used_rate_quote($bean, $events, $arguments)
    {
    	if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
                $GLOBALS['log']->fatal('Already run');
                return true;
            }
        self::$already_ran = true;
         
		self::$already_ran_for_id = $bean->id;
		
		$GLOBALS['log']->fatal("in Rate Quotes Logic hook for ID:" . $bean->id . ", arguments " . json_encode($arguments) . " , events" .  json_encode($events).  ", Session :" . json_encode($_SESSION) . ",platform " . $_SESSION['platform'] );
		
		//// fixing Rate Quotes Name for the insert time only
		if($bean->from_itself==1)
		{
			$GLOBALS['log']->fatal("Called internally so return" );
			return;
		}
		
		///////
		
		$lead_bean=BeanFactory::retrieveBean('Leads' , $bean->leads_rq_rate_quote_1leads_ida);
		if(empty($lead_bean))
		{
			$GLOBALS['log']->fatal("Cannot get lead id for Rate Quote Bean :" . $bean->id);
			throw new SugarApiExceptionInvalidParameter	('Cannot get lead id for Rate Quote Bean');
		}
		
		if($lead_bean->membership_converted_c==1 && 1==2)
		{
			$GLOBALS['log']->fatal("LEad is already Converted, so no rate quote operation :" );
			throw new SugarApiExceptionInvalidParameter	('Lead already has been converted to membership, so no changes are allowed');
		}
		
		
		$primary_email_ins = $lead_bean->emailAddress->getPrimaryAddress($lead_bean);
		if($primary_email_ins <>"")
		{
			
			
			$current_primary=$bean->emailAddress->getPrimaryAddress($bean);
			if($current_primary=="")
			{
				$bean->emailAddress->addAddress($primary_email_ins,true,false,false,false,null);
				$bean->emailAddress->save($bean->id,"RQ_Rate_Quote");
			} 
			
			
		}					
		
		if($bean->status_c=='Used')
		{
			if( !$arguments['isUpdate'] || $bean->fetched_row['status_c']<>'Used')
			{

				if($lead_bean->load_relationship('leads_rq_rate_quote_1'))
				{
						
					$all_rate_quotes=$lead_bean->leads_rq_rate_quote_1->getBeans();
					
					if(count($all_rate_quotes)>0)  ///earlier card is there 
					{
						
						
							foreach($all_rate_quotes as $rate_quote)  // going through zone list
							{
								if($rate_quote->id<>$bean->id && $rate_quote->status_c != 'Invalid')
								{
									$rate_quote->status_c='Draft';
									$rate_quote->from_itself=1;
									$rate_quote->save();
										
								}
							}
		
					}
					
					
								
				}
				else
				{
					$GLOBALS['log']->fatal("Cannot Load Lead Rate Quote Relationship :" . $bean->id);
					throw new SugarApiExceptionInvalidParameter	('Cannot Load Lead Rate Quote Relationship');
							
					
				}
			
			}
			
			
			
			$lead_bean->final_quote_c=$bean->id;
			$lead_bean->rq_rate_quote_id_c=$bean->id;
			
			
				
			$lead_bean->frequency_c=$bean->payment_frequency_c;
			$lead_bean->membership_class_c=$bean->membership_type_c;
			
			$lead_bean->ancillary_setcode_c=$bean->ancillary_setcode_c;
			$lead_bean->hospital_setcode_c=$bean->hospital_setcode_c;
			//$lead_bean->rebate_level_c=$bean->rebate_level_c;
			
			$lead_bean->product_rate_code_c=$bean->product_rate_code_c;
			$lead_bean->product_rate_code_desc_c=$bean->product_rate_code_desc_c;
			$lead_bean->rate_quote_date_c=date("Y-m-d");
			
			$lead_bean->ancillary_set_rate_c=$bean->ancillary_set_rate_c;
			$lead_bean->hospital_set_rate_c=$bean->hospital_set_rate_c;
			$lead_bean->total_rate_c=$bean->total_rate_c;
			
			$lead_bean->quote_state_c  = $bean->state_c;
			$lead_bean->oldest_age_c  = $bean->oldest_age_c;
			$lead_bean->rebate_tier_c=$bean->rebate_tier_c;
			$lead_bean->rebate_percentage_c  = $bean->rebate_percentage_c;
			//$lead_bean->lhc_percentage_c  = $bean->lhc_percentage_c;
			$lead_bean->est_lhc_amount_c  = $bean->est_lhc_amount_c;
			$lead_bean->total_with_lhc_c  = $bean->total_with_lhc_c;
			$lead_bean->hambs_effective_date_c=$bean->effective_date_c;
			$lead_bean->quote_lhc_percentage_c=$bean->lhc_percentage_c;
			$lead_bean->retained_age_based_discount_c=$bean->retained_age_based_discount_c;
			$lead_bean->final_quote_brand_c=$bean->brand_select_c;
			//$lead_bean->grp_group_leads_1grp_group_ida=$bean->grp_group_rq_rate_quote_1grp_group_ida;
			
			/// end of will be needed later
			$lead_bean->save();
			
		}
		$this->getAnnualPremium($bean->leads_rq_rate_quote_1leads_ida, $bean);
	}
	
	function getAnnualPremium($lead_id, &$rateQuoeteBean) {
		$date = new DateTime($rateQuoeteBean->policy_start_date_c);
		$formattedDate = $date->format('d\/m\/Y');
		$GLOBALS['log']->fatal("LHC", $rateQuoeteBean->lhc_percentage_c);
		$args = array(
			"policy_start_date"=> $formattedDate,
			"state_dropdown"=> $rateQuoeteBean->state_c,
			"class_dropdown"=> $rateQuoeteBean->membership_type_c,
			"hospital_dropdown"=> $rateQuoeteBean->hospital_setcode_c,
			"extra_dropdown"=> $rateQuoeteBean->ancillary_setcode_c,
			"rebate_tier_dropdown"=> $rateQuoeteBean->rebate_tier_c,
			"rebate_level_dropdown"=> $rateQuoeteBean->rebate_level_c,
			"lhc_percentage" => $rateQuoeteBean->lhc_percentage_c == 0 ? "0" : $rateQuoeteBean->lhc_percentage_c,
			"retained_age_based_discount_percentage"=> $rateQuoeteBean->retained_age_based_discount_c,
			"payment_frequency"=> 'Yearly',
			"is_discount_included"=> (bool) $rateQuoeteBean->is_discount_included_c,
			"max_age"=> $rateQuoeteBean->oldest_age_c,
			"lead_id" => $lead_id,

		);
		if($rateQuoeteBean->brand_select_c == 'LEC' || $rateQuoeteBean->brand_select_c == 'YDR2') {
			$args['product_rate_code'] =  $rateQuoeteBean->product_rate_code_c;
			$args['product_desc'] = $rateQuoeteBean->product_rate_code_desc_c;
			$args['anc_net_amount'] = $rateQuoeteBean->ancillary_set_rate_c;
			
			$eff_date = new DateTime($rateQuoeteBean->effective_date_c);
			$eff_formattedDate = $eff_date->format('d\/m\/Y');
			
			$args['effective_date'] = $eff_formattedDate;
			$args['product_rate_quote_detail_id'] = $rateQuoeteBean->pqd_productratequotedetail_id_c;
			$args['quote_information_id'] = $rateQuoeteBean->qi_quote_information_id_c;
			$args['product_rate_id'] = $rateQuoeteBean->pr_product_rates_id_c;

		}
		require_once("custom/modules/RQ_Rate_Quote/clients/base/api/getQuoteInformationAlternate.php");
		$quoteObj = new getQuoteInformationAlternate();
		$response = $quoteObj->getQuoteInformationAlternateFunc($api,$args);
		$netAmount = $this->getNetAmount($response, $rateQuoeteBean->product_rate_code_c);
		$rateQuoeteBean->total_annual_premium = $netAmount;
		$rateQuoeteBean->total_annual_premium_discounted = $netAmount;
		return $netAmount;
	}

	function getNetAmount($response, $product_rate_code) {
	    // Check if the 'current_product_output' key exists and is an array
	    if (isset($response['current_product_output']) && is_array($response['current_product_output'])) {
	        // Loop through each item in 'current_product_output'
	        foreach ($response['current_product_output'] as $product) {
	            // Check if 'product_rate_code' matches the desired value
	            if (isset($product['product_rate_code']) && $product['product_rate_code'] === $product_rate_code) {
	                // Check if 'output' exists and is an array
	                if (isset($product['output']) && is_array($product['output'])) {
	                    // Check if 'netamount_c' exists within 'output'
	                    if (isset($product['output']['netamount_c'])) {
	                        // Return the net amount
	                        return $product['output']['netamount_c'];
	                    } else {
	                        // Log error or handle the absence of 'netamount_c'
	                        $GLOBALS['log']->fatal("Net amount not found in the output for product_rate_code: $product_rate_code.");
	                        return null; // Return null or handle accordingly
	                    }
	                } else {
	                    // Log error or handle the absence of 'output'
	                    $GLOBALS['log']->fatal("Output array not found in the product data for product_rate_code: $product_rate_code.");
	                }
	            }
	        }
	    } else {
	        // Log error or handle the absence of 'current_product_output'
	        $GLOBALS['log']->fatal("Current product output not found or is not an array.");
	        return null; // Return null or handle accordingly
	    }
	    return null; // Return null if nothing found or errors occurred
	}

}
?>