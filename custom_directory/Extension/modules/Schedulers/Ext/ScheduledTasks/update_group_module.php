<?php

    array_push($job_strings,'update_group_module');

    function update_group_module()
    {
        $GLOBALS['log']->fatal("In Update Group Module");
		$values =array('GetGroupListURL' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['GetGroupListURL'] ."   -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$group_detail);
		$GLOBALS['log']->fatal("Group Details from response: "  . $group_detail);
		$group_detail = json_decode(implode(" ",$group_detail));	
		$GLOBALS['log']->fatal(json_encode($group_detail));	
		
		
		foreach($group_detail->{'GetGroupsResponseMessage'}->{'Groups'}->{'Group'} as $group)
		{
			if($group->IsActive==false)
			{
				continue;
			}
			//$GLOBALS['log']->fatal(" In Group Array, code : " . trim($group->{'GroupCode'}) , " , values : " .  trim($group->{'Description'}));
			$grp_code=trim($group->{'GroupCode'});
			
			$query = "Select id_c from grp_group_cstm A,grp_group B where 
			A.id_c=B.id and B.deleted=0 and group_code_c ='" . $grp_code . "'";
		//	$GLOBALS['log']->fatal("the group query is " . $query); 
			$res=$GLOBALS['db']->query($query);
			$row= $res->fetch_assoc();
			if($row['id_c']<>null and $row['id_c']<>'' )
			{
				$group_bean = BeanFactory::retrieveBean("GRP_Group", $row['id_c']);
				
				
			}
			else
			{
				$group_bean = BeanFactory::newBean("GRP_Group");
				$group_bean->group_code_c = $grp_code;
			}
			$group_bean->name = $group->{'GroupName'};

			$group_bean->isactive_c = $group->{'IsActive'};
			$group_bean->effective_date_c = $group->{'EffectiveDate'};
			$group_bean->group_type_c = $group->{'GroupType'};
			$group_bean->ispayrollnumberrequired_c = $group->{'IsPayrollNumberRequired'};
			$group_bean->payrollnumbertype_c = $group->{'PayrollNumberType'};
			$group_bean->isdefault_c = $group->{'IsDefault'};
			
			
			
			if(count($group->{'Frequencies'}->{'Frequency'})==1)
			{
				$frequencies = $group->{'Frequencies'};
			}
			else
			{
				$frequencies = $group->{'Frequencies'}->{'Frequency'};
			}	
			
			$temp="^";
			foreach($frequencies as $freq)
			{
				//$GLOBALS['log']->fatal(" In Frequency Loop: " . $freq);
				if($temp<>"^")
				{
					$temp = $temp . "^,^";
				}
				$temp = $temp . $freq ;
			}
			
			$temp=$temp . "^";
			
			//$GLOBALS['log']->fatal(" Frequencies are : " . $temp);
			
			$group_bean->frequencies_c = $temp;
						
			
			if(!empty($group_bean))
			{
				$group_bean->save();
			}
		}
		
		
		return true;
    }