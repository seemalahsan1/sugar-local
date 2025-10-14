<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class getRebatePercentage extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request POST
                'reqType' => 'POST',

                //endpoint path
                'path' => array('Leads', 'getRebatePercentage'),

                //endpoint variables
                'jsonParams' => array('filter'),

                //method to call
                'method' => 'getRebatePercentageFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'getRebatePercentage',
            ),
        );
    }

    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
    public function getRebatePercentageFunc($api, $args)
    {

			global $db;
			$birthdate = $args['birthdate'];
			$rebatetier = $args['rebatetier'];
			
			$GLOBALS['log']->fatal("Input Birthdate  is : " . $birthdate . " and rebate tier is  "  . $rebatetier);
		
			/******* Getting values from Configuration Module ******/
			
			$values =array('login_Url', 'GetRebatePercentage','Grant_Type', 'ClientID' , 'Client_Secret', 'User' , 'Password' , 'Basic' , 'PartyID','PostmanToken');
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
			
			$cmd_details ="curl -X " .  $set_url['GetRebatePercentage'] . "rebateTier=" . $rebatetier ."&birthDates=" . $birthdate . "'  -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] ."'";
			$GLOBALS['log']->fatal("Posting url for Getting Rebate Percentage detail : ".$cmd_details);
			exec($cmd_details,$rebate_details);
			$rebate_details = json_decode(implode(" ",$rebate_details));	
			$GLOBALS['log']->fatal("Response is " . json_encode($rebate_details));			
			if($rebate_details==null or $rebate_details == "")
			{
				$response['status']="Error";
				return $response;
			}
			
			$response['status']="OK";
			$response['rebate_level']=trim($rebate_details->{'CalculateRebatePercentageResponseMessage'}->{'RebateLevel'});
			$response['rebate_percentage']=trim($rebate_details->{'CalculateRebatePercentageResponseMessage'}->{'RebatePercentage'});
		
		
			return $response;   
		
			
	}


				



}