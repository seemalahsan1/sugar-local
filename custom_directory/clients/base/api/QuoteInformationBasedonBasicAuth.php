<?php

class QuoteInformationBasedonBasicAuth extends SugarApi
{
	
	private $attributes = array();
	private $validation_errors = array();
	
    public function registerApiRest()
    {
        return array(
            'QuoteInformationBasedonBasicAuth' => array(
                'reqType' => 'POST',
                'path' => array('getQuoteInformationUsingBasicAuth'),
				'noLoginRequired' => true,
				
                'method' => 'getQuoteInformationUsingBasicAuth',               
                'shortHelp' => 'get Quote information using Basic Auth supported API',
            ),
            
           
        );
    }
	
	 /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getQuoteInformationUsingBasicAuth($api, $args)
    {
		require_once('custom/include/Helpers/AuthenticationHelperHambs.php');
		
		
		
		$response_authentication_check = AuthenticationHelperHambs::check_authentication_based_on_client_id_secret();
		if(!empty($response_authentication_check))
		{
			return array(
								"status" =>"error",
								"error_code" => "need_login",
								"error" => "need_login",
								"error_message" => $response_authentication_check
							);
		}
		
		require_once("custom/modules/RQ_Rate_Quote/clients/base/api/getQuoteInformationAlternate.php");
		$quoteObj = new getQuoteInformationAlternate();
		$response = $quoteObj->getQuoteInformationAlternateFunc($api,$args);
		return $response;
	}
}