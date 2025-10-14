<?php

    array_push($job_strings,'update_cover_status_reasons');

    function update_cover_status_reasons()
    {
        $GLOBALS['log']->fatal("In Update Cover Status Reasons");
		$values =array('getCoverStatusReasons' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['getCoverStatusReasons'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$cover_status_reasons);
		$GLOBALS['log']->fatal("Cover Status Reasons from response: "  . $cover_status_reasons);
		$cover_status_reasons = json_decode(implode(" ",$cover_status_reasons));	
		$GLOBALS['log']->fatal(json_encode($cover_status_reasons));	
		
		$cover_status_reason_array=array();
		foreach($cover_status_reasons->{'GetCoverStatusReasonsResponseMessage'}->{'CoverStatusReasons'}->{'CoverStatusReason'} as $cover_status_reason)
		{
			$GLOBALS['log']->fatal(" In Cover status easons Loop, code : " . trim($cover_status_reason->{'CoverStatusReasonCode'}) , " , values : " .  trim($cover_status_reason->{'Description'}));
			$cover_status_reason_array[trim($cover_status_reason->{'CoverStatusReasonCode'})]= trim($cover_status_reason->{'Description'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("cover status reasons Array " . json_encode($cover_status_reason_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'cover_status_reasons_list';
		$count = 0;
		
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($cover_status_reason_array as $key=>$value)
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