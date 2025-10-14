<?php

class CRN_GENERATION
{
    static $already_ran = false;
    static $already_ran_for_id = 0;

	
	function generate_crn($bean, $events, $arguments)
    {

		if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
                $GLOBALS['log']->fatal('Already run');
                return true;
            }
          self::$already_ran = true;
         
		self::$already_ran_for_id = $bean->id;
		
		$GLOBALS['log']->fatal("in Card Token Logic hook for ID:" . $bean->id . ", arguments " . json_encode($arguments) . " , " .  json_encode($events).  ", Session :" . json_encode($_SESSION) . ",platform " . $_SESSION['platform'] . ", Lead id is  "  . $bean->leads_crd_cardtoken_1leads_ida );
		
		$GLOBALS['log']->fatal("From Lead Flag" .  $bean->from_lead_c);
		
		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
	if(empty($bean->fetched_row['id']))
	{
			
		
		if($bean->leads_crd_cardtoken_1leads_ida<>"") /// Checking whether it is coming from Lead and bean has no membership id
		{
			$GLOBALS['log']->fatal("Lead is there:" . $bean->id);
			
			if($bean->expiry_year_c<date("Y"))
			{
				$GLOBALS['log']->fatal("Input Expiry Year is :" . $bean->expiry_year_c);
				throw new SugarApiExceptionInvalidParameter	("Expiry Year must be greater than or equl to current year (" . date("Y") .").");
			}
			else if($bean->expiry_year_c==date("Y") && $bean->expiry_month_c < date("m"))
			{
				$GLOBALS['log']->fatal("Input Expiry Year is :" . $bean->expiry_year_c .  " and  current month is " . $bean->expiry_month_c . ",". date("m"));
				throw new SugarApiExceptionInvalidParameter	("Expiry Month must be greater than or equl to current Month (" . date("M") .").");
			}
			
			$lead_bean=BeanFactory::getBean('Leads' , $bean->leads_crd_cardtoken_1leads_ida);
			////gettingh brand from lead_bean
			
			$brand_select=$lead_bean->brand_select_c;
			
			$sql="select nab_client_id_c, nab_xml_url_c, nab_client_pwd_c,membershipidlength_c  from br_brand A, br_brand_cstm B
					where A.id=B.id_c and B.brand_c='$brand_select' Limit 1";
			$result=$GLOBALS['db']->query($sql);
			
			$row=$result->fetch_assoc();
			
			$set_url=array();
			$set_url['NAB_XML_URL']=$row['nab_xml_url_c'];
			$set_url['NAB_CLIENT_ID']=$row['nab_client_id_c'];
			$set_url['NAB_CLIENT_PWD']=$row['nab_client_pwd_c'];
			$set_url['MembershipIDLength']=$row['membershipidlength_c'];
			
			
			
			
			
			$temp_last_name="";
			$temp_last_name=preg_replace("/[^a-zA-Z0-9]/", "", $lead_bean->last_name);
			$temp_crn_number= uniqid(substr($temp_last_name,0,6));
			$message_id= uniqid("",true);
			$current_timestamp=gmdate('YmdHis') .'000' . '+600';
			
			if($lead_bean->debit_account_type_c<>'Credit Card'  && !$bean->from_lead_c)
			{
				throw new SugarApiExceptionInvalidParameter	('Lead has Debit Account Type selected as ' . $lead_bean->debit_account_type_c);
			}
			if(empty($bean->fetched_row['id']))
			{
				
				
				if($lead_bean->load_relationship('leads_crd_cardtoken_1'))
				{
						
					$all_card_beans=$lead_bean->leads_crd_cardtoken_1->getBeans();
					
					if(count($all_card_beans)>0)  ///earlier card is there 
					{
						
						/******** Edit CRN ************/
						$temp_crn_number=$lead_bean->temp_crn_number_c;
						
						$arguments='<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id .'</messageID> <messageTimestamp>'. $current_timestamp .'</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>'.$set_url['NAB_CLIENT_ID'].'</merchantID> <password>'.$set_url['NAB_CLIENT_PWD'].'</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>editcrn</actionType> <periodicType>5</periodicType> <crn>'. $temp_crn_number .'</crn> <CreditCardInfo> <cardNumber>'. $bean->cardno_c . '</cardNumber> <expiryDate>' .$bean->expiry_month_c .'/' . substr($bean->expiry_year_c,2,2) .'</expiryDate> </CreditCardInfo> </PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
						
						
						$curl_request = curl_init($set_url['NAB_XML_URL']);
						$returnHeaders=false;
						
						curl_setopt($curl_request, CURLOPT_POST, 1);
						 //curl_setopt($curl_request, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
						curl_setopt($curl_request, CURLOPT_HTTPHEADER, array('Content-type: application/xml', 'Content-length: '. strlen($arguments)) );
						curl_setopt($curl_request, CURLOPT_SSL_VERIFYPEER, 0);
						curl_setopt($curl_request, CURLOPT_SSL_VERIFYHOST, 0);
						curl_setopt($curl_request, CURLOPT_RETURNTRANSFER, 1);
						curl_setopt($curl_request, CURLOPT_FOLLOWLOCATION, 0);
						curl_setopt($curl_request, CURLOPT_POSTFIELDS, $arguments);
						$result = curl_exec($curl_request);
						
						
						$GLOBALS['log']->fatal("response against Editfor new card id " . $lead_bean->id ."asas:" , $result);
						
						if($result=="")
						{
							$GLOBALS['log']->fatal("Not Getting any response from NAB against XML API :" . $bean->id);
							
							log_integration_detail("API-NAB", "Error","Update Credit Card","Null","Null response from NAB","Null response from NAB",$arguments,$result,"CRD_CardToken",$bean->id);
							
							throw new SugarApiExceptionInvalidParameter	('No response from NAB');
							
						}
						curl_close($curl_request);
						$xml=simplexml_load_string($result) or sugar_upgrade_die("Error: Cannot create object");
						
						if($xml->Periodic->PeriodicList->PeriodicItem->responseCode =="00" && $xml->Periodic->PeriodicList->PeriodicItem->successful=="yes")
						{
							$GLOBALS['log']->fatal("it is successful:" . $xml->Periodic->PeriodicList->PeriodicItem->responseText);
							foreach($all_card_beans as $card)  // going through zone list
							{
								if($card->id<>$bean->id)
								{
									$card->card_status_c='Inactive';
									$card->from_itself="Yes";
									$card->save();
										
								}
							}
						
						}
						else
						{
							$GLOBALS['log']->fatal("Get Eror Resoponse Against editing CRN :" . $bean->id);	
							log_integration_detail("API-NAB", "Error","Update Credit Card",$xml->Periodic->PeriodicList->PeriodicItem->responseCode,$xml->Periodic->PeriodicList->PeriodicItem->responseText,$xml->Periodic->PeriodicList->PeriodicItem->responseText,$arguments,$result,"CRD_CardToken",$bean->id);	
							throw new SugarApiExceptionInvalidParameter	('Got Error, Error Code: ' . $xml->Periodic->PeriodicList->PeriodicItem->responseCode  . ' and Error Description is:  '  . $xml->Periodic->PeriodicList->PeriodicItem->responseText);
						}		
						$lead_bean->card_holder_name_c = $bean->card_holder_name_c ;
						$lead_bean->card_type_c = $bean->card_type_c ;
						$lead_bean->temp_crn_number_c = $temp_crn_number;
						$lead_bean->credit_card_no_c = $bean->lead_card_no_c;
						$lead_bean->credit_card_expiry_month_c = $bean->expiry_month_c ;
						$lead_bean->credit_card_expiry_year_c = $bean->expiry_year_c ;
						$GLOBALS['log']->fatal("Glead bean saved:" . $bean->id, $temp_crn_number);	
						$lead_bean->save();
					}
					else  /// First Card info 
					{
						/****** Adding CRN *******/
				
						$arguments='<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id .'</messageID> <messageTimestamp>'. $current_timestamp .'</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>'.$set_url['NAB_CLIENT_ID'].'</merchantID> <password>'.$set_url['NAB_CLIENT_PWD'].'</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>addcrn</actionType> <periodicType>5</periodicType> <crn>'. $temp_crn_number .'</crn> <CreditCardInfo> <cardNumber>'. $bean->cardno_c . '</cardNumber> <expiryDate>' .$bean->expiry_month_c .'/' . substr($bean->expiry_year_c,2,2) .'</expiryDate> </CreditCardInfo> </PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
						
						$GLOBALS['log']->fatal("ADD EXML "  . $arguments);
						
						$curl_request = curl_init($set_url['NAB_XML_URL']);
						$returnHeaders=false;
						curl_setopt($curl_request, CURLOPT_POST, 1);
						 //curl_setopt($curl_request, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
						curl_setopt($curl_request, CURLOPT_HTTPHEADER, array('Content-type: application/xml', 'Content-length: '. strlen($arguments)) );
						curl_setopt($curl_request, CURLOPT_SSL_VERIFYPEER, 0);
						curl_setopt($curl_request, CURLOPT_SSL_VERIFYHOST, 0);
						curl_setopt($curl_request, CURLOPT_RETURNTRANSFER, 1);
						curl_setopt($curl_request, CURLOPT_FOLLOWLOCATION, 0);
						curl_setopt($curl_request, CURLOPT_POSTFIELDS, $arguments);
						$result = curl_exec($curl_request);
						$GLOBALS['log']->fatal("NAB-API : response against adding new card " . $result);
						
						if($result=="")
						{
							$GLOBALS['log']->fatal("Not Getting any response from NAB against XML API :" . $bean->id);
							log_integration_detail("API-NAB", "Error","Adding First Credit Card","Null","Null response from NAB","Null response from NAB",$arguments,$result,"CRD_CardToken",$bean->id);
							throw new SugarApiExceptionInvalidParameter	('No response from NAB');
							
						}
						curl_close($curl_request);
						$xml=simplexml_load_string($result) or sugar_upgrade_die("Error: Cannot create object");
						
						if($xml->Periodic->PeriodicList->PeriodicItem->responseCode =="00" && $xml->Periodic->PeriodicList->PeriodicItem->successful=="yes")
						{
							$GLOBALS['log']->fatal("it is successful:" . $xml->Periodic->PeriodicList->PeriodicItem->responseText);
						
						}
						else
						{		
							$GLOBALS['log']->fatal("Get Eror Resoponse Against Adding CRN :" . $bean->id);
							log_integration_detail("API-NAB", "Error","Adding First Credit Card",$xml->Periodic->PeriodicList->PeriodicItem->responseCode,$xml->Periodic->PeriodicList->PeriodicItem->responseText,$xml->Periodic->PeriodicList->PeriodicItem->responseText,$arguments,$result,"CRD_CardToken",$bean->id);
							throw new SugarApiExceptionInvalidParameter	('Got Error, Error Code: ' . $xml->Periodic->PeriodicList->PeriodicItem->responseCode  . ' and Error Description is:  '  . $xml->Periodic->PeriodicList->PeriodicItem->responseText);
					
						}
						
						
					}
					$bean->card_status_c='Active';				
				}
				else
				{
					$GLOBALS['log']->fatal("Cannot Load Lead Card Relationship :" . $bean->id);
					//throw new SugarApiExceptionInvalidParameter	('Cannot Load Lead Card Relationship');
				}
				
				$card_no = $bean->cardno_c;
				//Changes by Seemal - Start 
				$credit_card_no = $bean->cardno_c; 
				$card_length = strlen($credit_card_no); 
				if ($card_length >= 9) {
					$visible_start_digits = 6;
					$visible_end_digits = 3;
					$masked_digits = $card_length - ($visible_start_digits + $visible_end_digits);

					// Create a mask of asterisks with the same length as masked_digits
					$mask = str_repeat('*', $masked_digits);
					$card_no = substr($credit_card_no, 0, $visible_start_digits) . $mask . substr($credit_card_no, -$visible_end_digits);
				}
				$bean->cardno_c = $card_no;
				// $bean->cardno_c = substr($card_no,0,4).'****' . substr($card_no,-4);
				
				//Changes by Seemal - END 
				if ($lead_bean->lead_source == "Web Application") {

					$bean->temp_crn_c=$temp_crn_number;

					

					$lead_bean->temp_crn_number_c = $temp_crn_number;

				} else {

					$bean->temp_crn_c=$temp_crn_number;

					$lead_bean->temp_crn_number_c = $temp_crn_number;

				}
				
				$bean->temp_crn_c = $temp_crn_number;
				$bean->lead_card_no_c = $card_no;

				$lead_bean->temp_crn_number_c = $temp_crn_number;
				$lead_bean->card_holder_name_c = $bean->card_holder_name_c ;
				$lead_bean->card_type_c = $bean->card_type_c ;
				$lead_bean->credit_card_no_c = $bean->lead_card_no_c;
				$lead_bean->credit_card_expiry_month_c = $bean->expiry_month_c ;
				$lead_bean->credit_card_expiry_year_c = $bean->expiry_year_c ;

				if($bean->from_lead_c)
				{
				  $lead_bean->save();
				  $GLOBALS['log']->fatal("As it comes from Lead Record view, no need to save Lead Bean");
				}
				else
				{
					$lead_bean->save();
					$GLOBALS['log']->fatal("Credit Card Details Updated to the related Lead : ".$lead_bean->id);
				}
				
			}  /// End of --- if it is a new rcord creation
			
			
		} 
		else  
		{ 
				$GLOBALS['log']->fatal("Lead is not there :" . $bean->id);
				//throw new SugarApiExceptionInvalidParameter	('Lead is not attached');
		}
		
		
		/// End of Checking whether it is coming from Lead
			
	}  
	else   /// if it is edit
	{
			$GLOBALS['log']->fatal("from iteself " . $bean->from_itself);
			if($bean->from_itself=="Yes")
			{
			}
			else
			{
				//throw new SugarApiExceptionInvalidParameter	('Card Token Edit is not allowed');
			}
	}
}
	
	function getCRN($memberid, $length)
	{
		$memberid= $memberid . $this->calculate_luhn($memberid);
		
		if($length > strlen($memberid))
		{
			return str_pad($memberid,$length,"0",STR_PAD_LEFT);
		}
		else
		{
			return $memberid;
		}
	}
	
	 function calculate_luhn($card_number)
	{
			$digits = str_split($card_number);
			$n = count($digits);
			$sum = 0;
			$dbl = true;
			for($i = $n - 1; $i >= 0; $i--)
			{
				$digit = $digits[$i];
				if($dbl)
				{
					$digit = $digit * 2;
					if($digit >= 10) $digit -= 9;
				}
				$dbl = !$dbl;
				$sum += $digit;
			}
			
			$sum=$sum*9;
			return (int)substr($sum,-1,1);
			
	}

}
?>
