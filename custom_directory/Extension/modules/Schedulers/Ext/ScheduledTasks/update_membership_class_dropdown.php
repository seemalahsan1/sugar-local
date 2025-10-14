<?php

    array_push($job_strings,'update_membership_class_dropdown');

    function update_membership_class_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Membership Class DropDown");
		$values =array('GetMembershipClassURL' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['GetMembershipClassURL'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$membership_class_detail);
		$GLOBALS['log']->fatal("Membership Class Details from response: "  . $membership_class_detail . ", " . json_encode($membership_class_detail));
		$membership_class_detail = json_decode(implode(" ",$membership_class_detail));	
		$GLOBALS['log']->fatal("what is it" . json_encode($membership_class_detail));	
		
		$membership_class_array=array();
		foreach($membership_class_detail->{'GetMembershipClassesResponseMessage'}->{'MembershipClasses'}->{'MembershipClass'} as $membership_class)
		{
			//$GLOBALS['log']->fatal(" In RelationShip Array, code : " . trim($relationship->{'RelationshipCode'}) , " , values : " .  trim($relationship->{'Description'}));
			if($membership_class->{'IsActive'})
			{
				$membership_class_array[trim($membership_class->{'MembershipClassCode'})]= trim($membership_class->{'Description'}) ;
			}
			
		}
		
		
		$GLOBALS['log']->fatal("Membership Class Content Array " . json_encode($membership_class_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'membership_class_c_list';
		$count = 0;
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($membership_class_array as $key=>$value)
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