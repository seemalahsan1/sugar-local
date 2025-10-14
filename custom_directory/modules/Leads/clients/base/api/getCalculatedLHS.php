<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getCalculatedLHS extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
                'reqType' => 'GET',

                //endpoint path
                'path' => array('Leads', 'getCalculatedLHS', '?'),

                //endpoint variables
                'pathVars' => array('', '', 'data'),

                //method to call
                'method' => 'getCalculatedLHSFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getCalculatedLHS',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getCalculatedLHSFunc($api, $args)
    {

			global $db;
			$birthdate = $args['data'];
			
			$GLOBALS['log']->fatal("Input Birthdate  is : " . $birthdate);
		
			/******* Getting values from Configuration Module ******/
			
			$values =array('login_Url', 'GetCalculatedLHS','Grant_Type', 'ClientID' , 'Client_Secret', 'User' , 'Password' , 'Basic' , 'PartyID','PostmanToken');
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
			
			
			//generating the token
		
			/* $cmd="curl -X POST  " . $set_url['login_Url']  . "   -H 'cache-control: no-cache'   -H 'content-type: application/x-www-form-urlencoded'   -H 'partyid:". $set_url['PartyID'] ."'     -d 'grant_type=" .  $set_url['Grant_Type'] ."&client_id=" . $set_url['ClientID'] . "&client_secret=" . $set_url['Client_Secret'] ."&username=" . $set_url['User'] . "&password=". $set_url['Password'] ."'";
			exec($cmd,$resp);

			$resp1 = json_decode(implode(" ",$resp));			
			$GLOBALS['log']->fatal("Getting access token".$resp1->{'access_token'}); 
 */
			
			$cmd_details ="curl -X " .  $set_url['GetCalculatedLHS'] . "birthDate=" . $birthdate . "'  -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] ."'";
			$GLOBALS['log']->fatal("Posting url for Getting LHS Percentage detail : ".$cmd_details);
			exec($cmd_details,$lhc_details);
			$lhc_details = json_decode(implode(" ",$lhc_details));	
			$GLOBALS['log']->fatal("Response is " . json_encode($lhc_details));			
			if($lhc_details==null or $lhc_details == "")
			{
				$response['status']="Error";
				return $response;
			}
			
			$response['status']="OK";
			$response['LhcPercentage']=trim($lhc_details->{'CalculateLhcResponseMessage'}->{'LhcPercentage'});
			
		
		
			return $response;   
		
			
	}


				



}