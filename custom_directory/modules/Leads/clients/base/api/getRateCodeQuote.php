<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getRateCodeQuote extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'getRateCodeQuote'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'getRateCodeQuoteFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getRateCodeQuote',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getRateCodeQuoteFunc($api, $args)
    {

			global $db;
			$state = $args['state'];
			$membershipclass = $args['membershipclass'];
			$hospitalcode = $args['hospitalcode'];
			$ancillarycode = $args['ancillarycode'];
			$rebatelevel= $args['rebatelevel'];
			$current_date=date("Y-m-d");
			$group_id = $args['groupcode'];
			$frequency=$args['frequency'];
			$leadid=$args['leadid'];
			
			
			$lead_bean = BeanFactory::retrieveBean("Leads", $leadid);
			if(empty($lead_bean))
			{
				$response['status']='ERROR';
				$response['error']="cannot get Lead Record";
				return $response;
			}
			
			$group_bean = BeanFactory::retrieveBean("GRP_Group", $group_id);
			
			if(empty($group_bean))
			{
				$response['status']='ERROR';
				$response['error']="cannot get Group Record";
				return $response;
			}
			else
			{
				if($group_bean->group_code_c=="")
				{
					$response['status']='ERROR';
					$response['error']="cannot get Group Record";
					return $response;
				}
				else
				{
					$groupcode=$group_bean->group_code_c;
				}
			}
			
			$GLOBALS['log']->fatal("Input Argenments are : " . json_encode($args));
		
			/******* Getting values from Configuration Module ******/
			
			$values =array('login_Url', 'GetrateQuotes','GetEligibleProductRates' ,'Grant_Type', 'ClientID' , 'Client_Secret', 'User' , 'Password' , 'Basic' , 'PartyID','PostmanToken');
			$SugarQuery = new SugarQuery();
			$SugarQuery->select(array('parameter_value','name'));
			$SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
			$SugarQuery->where()->in('name',$values);
			$result = $SugarQuery->execute();
			$GLOBALS['log']->fatal("Return from Sugar Query: " . json_encode($result));
			
			foreach($result as $result_one)
			{
				$set_url[$result_one['name']]=$result_one['parameter_value'];
			}
			
			
			$response['status']='ERROR';
			
			$cmd_details ="curl -X " .  $set_url['GetEligibleProductRates'] . "state=" . $state ."&membershipClassCode=" . $membershipclass . '&hospitalSetCode=' .  $hospitalcode . '&ancillarySetCode=' . $ancillarycode . "' -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] ."'";
			$GLOBALS['log']->fatal("Posting url for Getting Elible Product Rate : ".$cmd_details);
			exec($cmd_details,$eligible_product_rate);
			$eligible_product_rate = json_decode(implode(" ",$eligible_product_rate));	
			$GLOBALS['log']->fatal("Response is " . json_encode($eligible_product_rate));			
			
			if($eligible_product_rate==null or $eligible_product_rate == "")
			{
				$response['status']="Error";
				$response['error']="Cannot get Product Rates from HAMBS Application";
				return $response;
			}
			if(trim($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}->{'ProductRateCode'})=="")
			{
				$response['status']="Error";
				$response['error']="Cannot get Product Rate from HAMBS Application";
				return $response;
			}
			else
			{
				$response['product_rate_code']=trim($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}->{'ProductRateCode'});
				$response['product_rate_description']=trim($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}->{'Description'});
				
				$cmd_details ="curl -X " .  $set_url['GetrateQuotes'] . "asAtDate=" . $current_date ."&groupCode=" . $groupcode . '&rebateLevel=' .  $rebatelevel . '&healthRateCodes=' . $response['product_rate_code'] . "' -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] ."'";
				$GLOBALS['log']->fatal("Posting url for Getting Rate Quote : ".$cmd_details);
				exec($cmd_details,$rate_quote);
				$rate_quote = json_decode(implode(" ",$rate_quote));	
				$GLOBALS['log']->fatal("Response is " . json_encode($rate_quote));	
				if($rate_quote==null or $rate_quote == "")
				{
					$response['status']="Error";
					$response['error']="Cannot get Rate Quote from HAMBS Application";
					return $response;
				}
				else
				{
					foreach($rate_quote->{'GetRateQuotesResponseMessage'}->{'HealthRates'}->{'HealthRate'}->{'FrequencyQuotes'}->{'FrequencyQuote'} as $frequency_quote)
					{
						if(trim($frequency_quote->{'Frequency'})==$frequency)
						{
							$response['status']="OK";
							$response['msg']="Rate Quote information has been populated. Please check Quote TAB.";
							
							$response['total_gross']=$frequency_quote->{'GrossAmount'};
							$response['total_discount']=$frequency_quote->{'DiscountAmount'};
							$response['total_lhcloading']=$frequency_quote->{'LhcLoadingAmount'};
							$response['total_rebate']=$frequency_quote->{'RebateAmount'};
							$response['total_subsidy']=$frequency_quote->{'SubsidyAmount'};
							$response['total_net']=$frequency_quote->{'NetAmount'};
							
							
							foreach($frequency_quote->{'FundDissections'}->{'FundDissection'} as $dissection)
							{
								
								
								if( trim($dissection->{'FundType'})=="Hospital")
								{
									$response['total_gross_hospital']=$dissection->{'GrossAmount'};
									$response['total_discount_hospital']=$dissection->{'DiscountAmount'};
									$response['total_lhcloading_hospital']=$dissection->{'LhcLoadingAmount'};
									$response['total_rebate_hospital']=$dissection->{'RebateAmount'};
									$response['total_subsidy_hospital']=$dissection->{'SubsidyAmount'};
									$response['total_net_hospital']=$dissection->{'NetAmount'};
								}
								else if(trim($dissection->{'FundType'})=="Ancillary")
								{
									$response['total_gross_ancillary']=$dissection->{'GrossAmount'};
									$response['total_discount_ancillary']=$dissection->{'DiscountAmount'};
									$response['total_lhcloading_ancillary']=$dissection->{'LhcLoadingAmount'};
									$response['total_rebate_ancillary']=$dissection->{'RebateAmount'};
									$response['total_subsidy_ancillary']=$dissection->{'SubsidyAmount'};
									$response['total_net_ancillary']=$dissection->{'NetAmount'};
								}
							}
							break;
						}
							
					}
				}
				
			}
			
			
			
		
			$GLOBALS['log']->fatal("Api response is " . json_encode($response));
			/*
			if($response['status']=="OK")
			{
				$lead_bean->rate_quote_date_c=date("Y-m-d");
				
				
				$lead_bean->product_rate_code_c = $response['product_rate_code'];
				$lead_bean->product_rate_code_desc_c = $response['product_rate_description'];
				
				$lead_bean->total_gross_amount_c = $response['total_gross'];
				$lead_bean->total_discount_amount_c = $response['total_discount'];
				$lead_bean->total_lhc_loading_amount_c = $response['total_lhcloading'];
				$lead_bean->total_rebate_amount_c = $response['total_rebate'];
				$lead_bean->total_subsidy_amount_c = $response['total_subsidy'];
				$lead_bean->total_net_amount_c = $response['total_net'];
				
				
				$lead_bean->hospital_gross_amount_c = $response['total_gross_hospital'];
				$lead_bean->hospital_discount_amount_c = $response['total_discount_hospital'];
				$lead_bean->hospital_lhc_loading_amount_c = $response['total_lhcloading_hospital'];
				$lead_bean->hospital_rebate_amount_c = $response['total_rebate_hospital'];
				$lead_bean->hospital_subsidy_amount_c = $response['total_subsidy_hospital'];
				$lead_bean->hospital_net_amount_c = $response['total_net_hospital'];
				
				
				$lead_bean->ancillary_gross_amount_c = $response['total_gross_ancillary'];
				$lead_bean->ancillary_discount_amount_c = $response['total_discount_ancillary'];
				$lead_bean->ancillary_lhc_loading_amount_c = $response['total_lhcloading_ancillary'];
				$lead_bean->ancillary_rebate_amount_c = $response['total_rebate_ancillary'];
				$lead_bean->ancillary_subsidy_amount_c = $response['total_subsidy_ancillary'];
				$lead_bean->ancillary_net_amount_c = $response['total_net_ancillary'];
				
				$lead_bean->save();
			}
			*/
			if($response['status']=="OK")
			{
				$response['current_date']=$current_date;
			}
			return $response;   
		
			
	}


				



}