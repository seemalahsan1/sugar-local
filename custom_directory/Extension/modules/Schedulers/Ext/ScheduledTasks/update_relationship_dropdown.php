<?php

    array_push($job_strings,'update_relationship_dropdown');

    function update_relationship_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Relationship DropDown");
		$values =array('GetRelationshipURL' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['GetRelationshipURL'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$relationship_detail);
		$GLOBALS['log']->fatal("Relationship Details from response: "  . $relationship_detail);
		$relationship_detail = json_decode(implode(" ",$relationship_detail));	
		$GLOBALS['log']->fatal(json_encode($relationship_detail));	
		
		$relationship_array=array();
		foreach($relationship_detail->{'GetRelationshipsResponseMessage'}->{'Relationships'}->{'Relationship'} as $relationship)
		{
			//$GLOBALS['log']->fatal(" In RelationShip Array, code : " . trim($relationship->{'RelationshipCode'}) , " , values : " .  trim($relationship->{'Description'}));
			$relationship_array[trim($relationship->{'RelationshipCode'})]= trim($relationship->{'Description'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("Relaton Content Array " . json_encode($relationship_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'relationship_code_c_list';
		$count = 0;
		
		foreach ($relationship_array as $key=>$value)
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