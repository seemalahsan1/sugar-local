<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getRateCode extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'getRateCode'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'getRateCodeFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getRateCode',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getRateCodeFunc($api, $args)
    {

			global $db;
			$state = $args['state'];
			$membershipclass = $args['membershipclass'];
			$hospitalcode = $args['hospitalcode'];
			$ancillarycode = $args['ancillarycode'];
			$leadid=$args['leadid'];
			
			
			$lead_bean = BeanFactory::retrieveBean("Leads", $leadid);
			if(empty($lead_bean))
			{
				$response['status']='ERROR';
				$response['error']="cannot get Lead Record";
				return $response;
			}
			
			require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

			
			$GLOBALS['log']->fatal("Input Argenments are : " . json_encode($args) ." API is ". json_encode($api));
		
			/******* Getting values from Configuration Module ******/
			
			$values =array('login_Url', 'GetEligibleProductRates' ,'Grant_Type', 'ClientID' , 'Client_Secret', 'User' , 'Password' , 'Basic' , 'PartyID','PostmanToken' , 'Multi_Product_Rate_Code_Allowed');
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
			$Multi_Product_Rate_Code_Allowed=false;
			if(strtolower($set_url['Multi_Product_Rate_Code_Allowed'])=='yes')
			{
				$Multi_Product_Rate_Code_Allowed=true;
			}
			
			$url_arg="";
			
			if( $hospitalcode <>"" )
			{
				$url_arg = '&hospitalSetCode=' .  $hospitalcode;
			}

		    if($ancillarycode <> "")
			{
				$url_arg = $url_arg . '&ancillarySetCode=' . $ancillarycode;
			}				
			$cmd_details ="curl -X " .  $set_url['GetEligibleProductRates'] . "state=" . $state ."&membershipClassCode=" . $membershipclass . $url_arg  . "' -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] ."'";
			
			
			
			$GLOBALS['log']->fatal("Posting url for Getting Elible Product Rate : ".$cmd_details);
			exec($cmd_details,$eligible_product_rate);
			
			$eligible_product_rate = json_decode(implode(" ",$eligible_product_rate));	
			$GLOBALS['log']->fatal("Response is " . json_encode($eligible_product_rate));			
			
			
			
			if($eligible_product_rate==null or $eligible_product_rate == "")
			{
				$response['status']="Error";
				$response['error']="Cannot get Product Rates from HAMBS Application";
				log_integration_detail("API-HAMBS", "Error","getRateCode","Null","Null Response from HAMBS" ,"Null Response from HAMBS",$cmd_details,json_encode($eligible_product_rate),"RQ_Rate_Quote","API");
				return $response;
			}
			
			$GLOBALS['log']->fatal("Count is " . count($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}));
			
			
		
			if(count($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'})==0)
			{
				$response['status']="Error";
				$response['error']="Cannot get Product Rate from HAMBS Application";
				log_integration_detail("API-HAMBS", "Error","getRateCode","No Rate Code return","For given combination HAMBS return no Rate Code" ,"For given combination HAMBS return no Rate Code",$cmd_details,json_encode($eligible_product_rate),"RQ_Rate_Quote","API");
				
				return $response;
			}
			else
			{
				if(count($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'})==1 && !empty($hospitalcode) && !empty($ancillarycode))
				{
					
						$response['status']="OK";
						$response['count']=1;
						$response['rate_code'][0]['product_rate_code']=trim($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}->{'ProductRateCode'});
						$response['rate_code'][0]['product_rate_description']=trim($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'}->{'Description'});
					
				}
				else if(count($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'})>1)
				{
					//$GLOBALS['log']->fatal("before loop start");
					$response['count']=0;
					$product_count=0;
					foreach($eligible_product_rate->{'GetEligibleProductRatesResponseMessage'}->{'ProductRates'}->{'ProductRate'} as $product_rate)
					{
						$GLOBALS['log']->fatal("product rate object " . json_encode($product_rate));
						
						if(!empty($hospitalcode) && !empty($ancillarycode))
						{
							if(isset($product_rate->{'Product'}->{'HospitalSetCode'})  && isset($product_rate->{'Product'}->{'AncillarySetCode'}) && $product_rate->{'IsActive'})
							{
								if($Multi_Product_Rate_Code_Allowed)
								{
									$response['status']="OK";
									$response['count']=$product_count+1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									$product_count++;
								}
								else
								{
									$response['status']="OK";
									$response['count']=1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									break;
								}
								
								

							}
							
						}
						else if(!empty($hospitalcode) && empty($ancillarycode))
						{
							if(isset($product_rate->{'Product'}->{'HospitalSetCode'})  && !isset($product_rate->{'Product'}->{'AncillarySetCode'}) && $product_rate->{'IsActive'})
							{
								if($Multi_Product_Rate_Code_Allowed)
								{
									$response['status']="OK";
									$response['count']=$product_count+1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									$product_count++;
								}
								else
								{
									$response['status']="OK";
									$response['count']=1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									break;
								}
								
								

							}
						}
						else
						{
							if(!isset($product_rate->{'Product'}->{'HospitalSetCode'})  && isset($product_rate->{'Product'}->{'AncillarySetCode'}) && $product_rate->{'IsActive'})
							{
								if($Multi_Product_Rate_Code_Allowed)
								{
									$response['status']="OK";
									$response['count']=$product_count+1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									$product_count++;
								}
								else
								{
									$response['status']="OK";
									$response['count']=1;
									$response['rate_code'][$product_count]['product_rate_code']=trim($product_rate->{'ProductRateCode'});
									$response['rate_code'][$product_count]['product_rate_description']=trim($product_rate->{'Description'});
									break;
								}
							}
						}
						
					}
					
				}
				
			}	
				
		
			
			 if(!isset($response['status']) && !isset($response['error']))
			{
				$GLOBALS['log']->fatal("at the end if error");
				$response['status']="Error";
				$response['error']="Cannot get Product Rate from HAMBS Application";
				log_integration_detail("API-HAMBS", "Error","getRateCode","No Rate Code return","For given combination HAMBS return no Rate Code" ,"For given combination HAMBS return no Rate Code",$cmd_details,json_encode($eligible_product_rate),"RQ_Rate_Quote","API");
			} 
			
			$GLOBALS['log']->fatal("Api response is " . json_encode($response));
			return $response;   
		
			
	}


				



}