<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class checkNABHealth extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
                'reqType' => 'GET',

                //endpoint path
                'path' => array('mem_Membership', 'checkNABHealth'),

                //endpoint variables
                'pathVars' => array('', '', 'cardno'),

                //method to call
                'method' => 'checkNABHealthFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'Get BSB Detail',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function checkNABHealthFunc($api, $args)
    {

			global $db;
			$cardno="4444333322221111";
			
			
			//$GLOBALS['log']->fatal("Input card number is : " . $debit_bsb . " , " . $credit_bsb);
			
			$brand_temp	="";
			if(!empty($args['brand']))
			{
				$brand_temp = "and B.brand_c='" . $args['brand'] ."'";
			}
			
			
			$sql="select * from br_brand A, br_brand_cstm B
					where A.id=B.id_c and deleted=0 $brand_temp Limit 1";
			$result_config=$GLOBALS['db']->query($sql);
			
			$row=$result_config->fetch_assoc();
			$set_url=array();
			$set_url['NAB_XML_URL']=$row['nab_xml_url_c'];
			$set_url['NAB_CLIENT_ID']=$row['nab_client_id_c'];
			$set_url['NAB_CLIENT_PWD']=$row['nab_client_pwd_c'];
			
			//require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

			$current_timestamp=gmdate('YmdHis') .'000' . '+600';
			$message_id= uniqid("",true);
			$arguments='<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id .'</messageID> <messageTimestamp>'. $current_timestamp .'</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>'.$set_url['NAB_CLIENT_ID'].'</merchantID> <password>'.$set_url['NAB_CLIENT_PWD'].'</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>editcrn</actionType> <periodicType>5</periodicType> <crn>'. "asd".'</crn> <CreditCardInfo> <cardNumber>'. $cardno  . '</cardNumber> <expiryDate>' .'12' .'/' . '25' .'</expiryDate> </CreditCardInfo> </PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
			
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
			
			$start_time = TimeDate::getInstance()->getNow(true);
			
			$result = curl_exec($curl_request);
			
			$end_time = TimeDate::getInstance()->getNow(true);
				
			$tsdiff = $end_time->ts - $start_time->ts;
			//$GLOBALS['log']->fatal("start time: " . $start_time . " and end time " . $end_time);
	
			
			$response["time_taken"]=$tsdiff;
			
			
			$GLOBALS['log']->fatal("response against Editfor new card " . $result);
						
			if($result=="")
			{
				$GLOBALS['log']->fatal("Not Getting any response from NAB against Fingerprint API :" . $bean->id);
				$response['nab_status']="ERROR";	

			}
			else
			{
				$response['nab_status']="OK";
			}
			
			return $response;
	}


				



}