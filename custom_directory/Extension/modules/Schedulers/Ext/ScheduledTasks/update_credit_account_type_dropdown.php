<?php

    array_push($job_strings,'update_credit_account_type_dropdown');

    function update_credit_account_type_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Credit Account Type");
		$values =array('getCreditAccountTypes' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['getCreditAccountTypes'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$credit_account_type);
		$GLOBALS['log']->fatal("Credit Account type from response: "  . $credit_account_type);
		$credit_account_type = json_decode(implode(" ",$credit_account_type));	
		$GLOBALS['log']->fatal(json_encode($credit_account_type));	
		
		$credit_account_type_array=array();
		foreach($credit_account_type->{'GetCreditAccountTypesResponseMessage'}->{'AccountTypes'}->{'AccountType'} as $account_type)
		{
			//$GLOBALS['log']->fatal(" In Cover status easons Loop, code : " . trim($account_type->{'AccountTypeCode'}) , " , values : " .  trim($account_type->{'Description'}));
			$credit_account_type_array[trim($account_type->{'AccountTypeCode'})]= trim($account_type->{'Description'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("cover status reasons Array " . json_encode($credit_account_type_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'Credit_Account_Type_list';
		$count = 0;
		
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($credit_account_type_array as $key=>$value)
		{
			$parameters['slot_'. $count] = $count;
			$parameters['key_'. $count] = $key;
			$parameters['value_'. $count] = $value;
			//set 'use_push' to true to update/add values while keeping old values
			$parameters['use_push'] = true;
			$count++;
			
			//$GLOBALS['log']->fatal("In drop down setting loop, Key : " . $key . ", value:" . $value);
		}
		
		//$GLOBALS['log']->fatal("Parameters Array " . json_encode($parameters));
		$dropdownHelper->saveDropDown($parameters);
		
		return true;
    }