<?php

    array_push($job_strings,'update_title_dropdown');

    function update_title_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Title DropDown");
		$values =array('GetTitleURL' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['GetTitleURL'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$title);
		$GLOBALS['log']->fatal("Title Details from response: "  . $title);
		$title = json_decode(implode(" ",$title));	
		$GLOBALS['log']->fatal(json_encode($title));	
		
		$title_array=array();
		foreach($title->{'GetTitlesResponseMessage'}->{'Titles'}->{'Title'} as $title)
		{
			$GLOBALS['log']->fatal(" In Title Loop, code : " . trim($title->{'TitleCode'}) , " , values : " .  trim($title->{'Description'}));
			$title_array[trim($title->{'TitleCode'})]= trim($title->{'Description'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("Title Content Array " . json_encode($title_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'salutation_dom';
		$count = 0;
		
		foreach ($title_array as $key=>$value)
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