<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_debit_account_type_dropdown.php


    array_push($job_strings,'update_debit_account_type_dropdown');

    function update_debit_account_type_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Debit Account Type");
		$values =array('getDebitAccountType' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['getDebitAccountType'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$debit_account_type);
		$GLOBALS['log']->fatal("Debit Account type from response: "  . $debit_account_type);
		$debit_account_type = json_decode(implode(" ",$debit_account_type));	
		$GLOBALS['log']->fatal(json_encode($debit_account_type));	
		
		$debit_account_type_array=array();
		foreach($debit_account_type->{'GetDebitAccountTypesResponseMessage'}->{'AccountTypes'}->{'AccountType'} as $account_type)
		{
			//$GLOBALS['log']->fatal(" In Cover status easons Loop, code : " . trim($account_type->{'AccountTypeCode'}) , " , values : " .  trim($account_type->{'Description'}));
			$debit_account_type_array[trim($account_type->{'AccountTypeCode'})]= trim($account_type->{'Description'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("cover status reasons Array " . json_encode($debit_account_type_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'Debit_Account_Type';
		$count = 0;
		
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($debit_account_type_array as $key=>$value)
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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_relationship_dropdown.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_group_module.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_membership_class_dropdown.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_cover_status_reasons.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_title_dropdown.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_healthfunds_dropdown.php


    array_push($job_strings,'update_healthfunds_dropdown');

    function update_healthfunds_dropdown()
    {
        $GLOBALS['log']->fatal("In Update HealthFund DropDown");
		$values =array('getHealthFunds' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['getHealthFunds'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$healthfunds);
		$GLOBALS['log']->fatal("Health Funds from response: "  . $healthfunds);
		$healthfunds = json_decode(implode(" ",$healthfunds));	
		$GLOBALS['log']->fatal(json_encode($healthfunds));	
		
		$healthfund_array=array();
		foreach($healthfunds->{'GetHealthFundsResponseMessage'}->{'HealthFunds'}->{'HealthFund'} as $healthfund)
		{
			//$GLOBALS['log']->fatal(" In Cover status easons Loop, code : " . trim($account_type->{'AccountTypeCode'}) , " , values : " .  trim($account_type->{'Description'}));
			$healthfund_array[trim($healthfund->{'HealthFundCode'})]= trim($healthfund->{'Name'}) ;
			
		}
		
		
		$GLOBALS['log']->fatal("HealthFunds Array " . json_encode($healthfund_array));	
		
		
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'healthFunds_list';
		$count = 0;
		
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($healthfund_array as $key=>$value)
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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_product_set_dropdown.php


    array_push($job_strings,'update_product_set_dropdown');

    function update_product_set_dropdown()
    {
        $GLOBALS['log']->fatal("In Update Product Set DropDown");
		$values =array('GetProductSetURL' , 'Basic' , 'PartyID','PostmanToken');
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
		
		$cmd_details = "curl -X " .  $set_url['GetProductSetURL'] ."  -H 'authorization: Basic " .  $set_url['Basic']  . "'     -H 'cache-control: no-cache'  -H 'partyid: " .  $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
        $GLOBALS['log']->fatal("Posting url". $cmd_details);
		exec($cmd_details,$product_set_detail);
		$GLOBALS['log']->fatal("Product Set Details from response: "  . $product_set_detail . ", " . json_encode($product_set_detail));
		$product_set_detail = json_decode(implode(" ",$product_set_detail));	
		$GLOBALS['log']->fatal("what is it" . json_encode($product_set_detail));	
		
		$product_set_array=array();
		$hopital_set_array=array();
		$ancillary_set_array=array();
		foreach($product_set_detail->{'GetProductSetsResponseMessage'}->{'ProductSets'}->{'ProductSet'} as $product_set)
		{
			//$GLOBALS['log']->fatal(" In RelationShip Array, code : " . trim($relationship->{'RelationshipCode'}) , " , values : " .  trim($relationship->{'Description'}));
			$product_set_array[trim($product_set->{'ProductSetCode'})]= trim($product_set->{'Description'}) ;
			if(trim($product_set->{'ProductSetTypeCode'})=='Hos')
			{
				$hopital_set_array[trim($product_set->{'ProductSetCode'})]= trim($product_set->{'Description'}) ;
			}
			elseif(trim($product_set->{'ProductSetTypeCode'})=='Anc')
			{
				$ancillary_set_array[trim($product_set->{'ProductSetCode'})]= trim($product_set->{'Description'}) ;
			}
			
			
		}
		
		
		$GLOBALS['log']->fatal("Product Set Content Array " . json_encode($product_set_array). ", " . json_encode($hopital_set_array) . " , " . json_encode($ancillary_set_array));	
		
		///hospital_setcode_list, ancillary_setcode_list
		
		
		//// For all product Set code /////
		$dropdownHelper = new DropDownHelper();
		$parameters = array();
		$parameters['dropdown_name'] = 'product_set_list';
		$count = 0;
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($product_set_array as $key=>$value)
		{
			$parameters['slot_'. $count] = $count;
			$parameters['key_'. $count] = $key;
			$parameters['value_'. $count] = $value;
			//set 'use_push' to true to update/add values while keeping old values
			$parameters['use_push'] = true;
			$count++;
			
			//$GLOBALS['log']->fatal("In drop down setting loop, Key : " . $key . ", value:" . $value);
		}
		
			
		///$GLOBALS['log']->fatal("Parameters Array " . json_encode($parameters));
		$dropdownHelper->saveDropDown($parameters);
		
		
		
		//// For all hospitality Set code /////
		
		
		$parameters = array();
		$parameters['dropdown_name'] = 'hospital_setcode_list';
		$count = 0;
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($hopital_set_array as $key=>$value)
		{
			$parameters['slot_'. $count] = $count;
			$parameters['key_'. $count] = $key;
			$parameters['value_'. $count] = $value;
			//set 'use_push' to true to update/add values while keeping old values
			$parameters['use_push'] = true;
			$count++;
			
			//$GLOBALS['log']->fatal("In drop down setting loop, Key : " . $key . ", value:" . $value);
		}
		
			///$GLOBALS['log']->fatal("Parameters Array " . json_encode($parameters));
		$dropdownHelper->saveDropDown($parameters);
		
		
		//// For all Ancillary Set code /////
		
		
		$parameters = array();
		$parameters['dropdown_name'] = 'ancillary_setcode_list';
		$count = 0;
		$parameters['slot_'. $count] = $count;
		$parameters['key_'. $count] = "";
		$parameters['value_'. $count] = "";
		//set 'use_push' to true to update/add values while keeping old values
		$parameters['use_push'] = true;
		
		$count++;
		foreach ($ancillary_set_array as $key=>$value)
		{
			$parameters['slot_'. $count] = $count;
			$parameters['key_'. $count] = $key;
			$parameters['value_'. $count] = $value;
			//set 'use_push' to true to update/add values while keeping old values
			$parameters['use_push'] = true;
			$count++;
			
			//$GLOBALS['log']->fatal("In drop down setting loop, Key : " . $key . ", value:" . $value);
		}
			///$GLOBALS['log']->fatal("Parameters Array " . json_encode($parameters));
		$dropdownHelper->saveDropDown($parameters);
		
		
		
		return true;
    }
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_credit_account_type_dropdown.php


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
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/sendEmailToMemberonExpiry.php


array_push($job_strings,'sendEmailToMemberonExpiry');

function sendEmailToMemberonExpiry()
{
    $db = $GLOBALS['db'];

	 
	 $leadArray = array();
		$readsql= "
			Select n.id as note_id, cc.id_c as contact_id from notes n inner join notes_cstm nc on n.id  = nc.id_c
			INNER JOIN mem_membership_notes_1_c  mmn ON n.id = mmn.mem_membership_notes_1notes_idb
			INNER JOIN mem_membership mm ON mm.id = mmn.mem_membership_notes_1mem_membership_ida
			INNER JOIN mem_membership_contacts_c mmc ON mm.id  = mmc.mem_membership_contactsmem_membership_ida
			INNER JOIN contacts_cstm cc ON mmc.mem_membership_contactscontacts_idb = cc.id_c
			where nc.note_status_c = 'Active' and nc.signing_status_c = 'Expired' and n.deleted = 0 and mmn.deleted = 0 and mmc.deleted = 0 
			and cc.relationship_code_c = 'Membr' ";
		$res = $db->query($readsql);
		
		while($row = $res->fetch_assoc())
		{
		
				
			$contactBean = BeanFactory::retrieveBean('Contacts',$row['contact_id']);
			if($contactBean->expiry_email_sent_c != 0 ){
				$contactBean->expiry_email_sent_c = 1;			
				$contactBean->save();
			}
		}
    return true;
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/processMembershipForRebate.php


array_push($job_strings,'processMembershipForRebate');


function processMembershipForRebate()
{
 


	$errors =  array(
		
	'file_not_found' => 'Unable able to upload the document / Unable to read the file as it is not found or has errors.',
	'metadata_issue' => 'Error sending the metadata for the document. Please check',
	'delete_issue' => 'Unable to delete the document'
	);
	
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('Inside process Membership for Rebate');
	
	
		require_once('include/utils.php');

 	//Fetching the parameters needed in header for Authentication	
	$keySQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Key' and deleted = 0 ";
	$keyResult =  $db->query($keySQL);
	$keyRow = $keyResult->fetch_assoc();
	
	$iLogSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Integration Logs' and deleted = 0 ";
	$iLogResult =  $db->query($iLogSQL);
	$iLogRow = $iLogResult->fetch_assoc();
	
	$expiryDaysSQL= "Select parameter_value from cp_configuration_parameters where name ='SS Rebate Expiry Days' and deleted = 0 ";
	$expiryDaysResult =  $db->query($expiryDaysSQL);
	$expiryDaysRow = $expiryDaysResult->fetch_assoc();
	
	
	$webhookSQL= "Select parameter_value from cp_configuration_parameters where name ='Webhook URL' and deleted = 0 ";
	$webhookResult =  $db->query($webhookSQL);
	$webhookRow = $webhookResult->fetch_assoc();
	
	$secretSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Secret' and deleted = 0";
	$secretResult =  $db->query($secretSQL);
	$secretRow = $secretResult->fetch_assoc();
			
	$apiurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing API URL' and deleted = 0 ";
	$apiurlResult =  $db->query($apiurlSQL);
	$apiurlRow = $apiurlResult->fetch_assoc();
					
	$referralurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Referral URL' and deleted = 0 ";
	$referralurlResult =  $db->query($referralurlSQL);
	$referralurlRow = $referralurlResult->fetch_assoc();
	
	$sql= "SELECT * from mem_membership mem INNER JOIN mem_membership_cstm memc ON mem.id = memc.id_c where memc.flg_trigger_rebate_c = 1 and mem.deleted = 0 and memc.flg_rebate_process_status_c = 'Pending'   ";
	$res = $db->query($sql);
	 if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {

		//updating the record status to In Progress
			$updateStatus = "Update mem_membership_cstm set flg_rebate_process_status_c = 'In Progress' where id_c = '".$row['id']."'";
			$updateRow = $db->query($updateStatus);
			
			$memberShipBean = BeanFactory::retrieveBean('mem_Membership',$row['id']);
			$leadBean = BeanFactory::retrieveBean('Leads',$memberShipBean->mem_membership_leadsleads_idb);
			
			try{
			// Creating the Secured Signing Record and link it to memberShip
			
			$id= create_guid();
			$insertSecSQL = "Insert into sec_securedsigning(id,name,date_entered,date_modified,assigned_user_id,team_id) values('$id','$memberShipBean->name',now(),now(),1,1)";
			$insertSecRow = $db->query($insertSecSQL);

			$expiryDaysSQL= "Select parameter_value from cp_configuration_parameters where name ='SS Rebate Expiry Days' and deleted = 0 ";
			$expiryDaysResult =  $db->query($expiryDaysSQL);
			$expiryDaysRow = $expiryDaysResult->fetch_assoc();
	
			$expiryStr = "+".$expiryDaysRow['parameter_value']." days";
			
			$insertSecSQL = "Insert into sec_securedsigning_cstm(id_c,status_c,expiry_date_c) values('$id','Pending','".date('Y-m-d',strtotime($expiryStr))."')";
			$insertSecRow = $db->query($insertSecSQL);
			
			$insertSecSQL = "Insert into mem_membership_sec_securedsigning_1_c(id,date_modified,mem_membership_sec_securedsigning_1mem_membership_ida, mem_membership_sec_securedsigning_1sec_securedsigning_idb,deleted)values(uuid(),now(),'$memberShipBean->id','$id',0)";
			$insertSecRow = $db->query($insertSecSQL);
			
			$metadata = '[';

				$relatedBeans = '';
				$signid= '';
				$primaryMemberGender = '';
				$GLOBALS['log']->fatal("GETTING MEMBERSHIP PERSON");
			
			$mainMemberBean = null;
				
			//GET ALL THE Membership persons for Membership
				if($memberShipBean->load_relationship('mem_membership_contacts'))
				{
						$relatedBeans = $memberShipBean->mem_membership_contacts->getBeans();	
							
						foreach($relatedBeans as $person)
						{
							$GLOBALS['log']->fatal("GETTING MEMBERSHIP PERSON".$person->relationship_code_c);
							
							//create primary person as signatory only
							if($person->relationship_code_c == 'Membr'){
									
									//CREATE SIGNATORY Record
									$mainMemberBean = $person;
									
									$primaryMemberGender = $person->gender_c;
									$primaryMemberGender = substr($primaryMemberGender,0,1);
									$signid= create_guid();
									$insertSignSQL = "Insert into sign_signatories(id,date_entered,date_modified,name,deleted,assigned_user_id,team_id) values ('$signid',now(),now(),concat('$person->first_name','$person->last_name'),0,1,1)";
									$GLOBALS['log']->fatal($insertSignSQL);
									$insertSignRow = $db->query($insertSignSQL);
									
									$insertSignSQL = "Insert into sign_signatories_cstm(id_c,email_c,first_name_c,last_name_c,signature_order_c) values ('$signid','$person->email1','$person->first_name','$person->last_name',1)";
									$GLOBALS['log']->fatal($insertSignSQL);
									$insertSignRow = $db->query($insertSignSQL);
													
							}
							$dependant = 'N';
							if($person->ischilddependant_c)
								$dependant = 'Y';
							
							$gender = $person->gender_c;
							$gender = substr($gender,0,1);
							$metadata.='{"ClientField":"fname_'.$person->id.'", "Item":"'.$person->first_name.'","Value":"'.$person->first_name.'"},
										{"ClientField":"lname_'.$person->id.'", "Item":"'.$person->last_name.'","Value":"'.$person->last_name.'"},
										{"ClientField":"dob_'.$person->id.'", "Item":"'.$person->birthdate.'","Value":"'.$person->birthdate.'"},									
										{"ClientField":"gender_'.$person->id.'", "Item":"'.$gender.'","Value":"'.$gender.'"},
										{"ClientField":"dependant_'.$person->id.'", "Item":"'.$dependant.'","Value":"'.$dependant.'"},

							';
							
						}
						
						
						
						
				}
				
				
				//Delete the existing note / set them inactive of note type rebate form
				
				if($memberShipBean->load_relationship('mem_membership_notes_1'))
				{
					
					$relatedBeans = $memberShipBean->mem_membership_notes_1->getBeans();	
							
					if(!empty($relatedBeans)){
						foreach($relatedBeans as $note)
							{
								$note->note_status_c = 'Inactive';
								$note->save();
							}
				
					}
					
					//Create Metadata for Note

					$name = $mainMemberBean->first_name." ".$mainMemberBean->last_name;
				
					$home_address = $memberShipBean->home_address_street_c;
					$postal_address = $memberShipBean->postal_address_street_c;
				
					$medicarenumber = $memberShipBean->medicare_card_number_c;
					
					
					$GLOBALS['log']->fatal("Testing date format KC".$memberShipBean->join_date);
					
					$medicare_expiry = '';
					if($memberShipBean->medicare_card_type_c == "Blue")
					{
						
						$medicare_expiry = $memberShipBean->medicare_expiry_day_c."/".$memberShipBean->medicarecard_expiry_month_c."/".$memberShipBean->medicarecard_expiry_year_c;

					}else{
							
						$medicare_expiry = $memberShipBean->medicarecard_expiry_month_c."/".$memberShipBean->medicarecard_expiry_year_c;
					}
					
					$joinDateSQL= "Select join_date from mem_membership where id = '".$memberShipBean->id."' and deleted = 0 ";
					$joinDateResult =  $db->query($joinDateSQL);
					$joinDateRow = $joinDateResult->fetch_assoc();
	
					
					if(!empty($memberShipBean->mobile_phone_c) and empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 {"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->mobile_phone_c.'","Value":"'.$memberShipBean->mobile_phone_c.'"},
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},

					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					else if(empty($memberShipBean->mobile_phone_c) and !empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 [{"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->office_phone_c.'","Value":"'.$memberShipBean->office_phone_c.'"},							
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},
					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					else if(!empty($memberShipBean->mobile_phone_c) and !empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 [{"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->mobile_phone_c.'","Value":"'.$memberShipBean->mobile_phone_c.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->office_phone_c.'","Value":"'.$memberShipBean->office_phone_c.'"},							
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},
					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					

				
					//Create a new note of note type rebate form and attach a signatory to it.
					$noteBean = BeanFactory::newBean('Notes');
					$noteBean->parent_type= 'sec_SecuredSigning';
					$noteBean->parent_id = $id;
					$noteBean->name = 'Government_Rebate_Form_'.$mainMemberBean->first_name."_".$mainMemberBean->last_name; 
					$noteBean->note_status_c = 'Active';
					$noteBean->file_mime_type ='application/pdf';
					$noteBean->ss_metadata_c = $metadata;
					$noteBean->filename = $noteBean->name.".pdf";
					$noteBean->documenttype_c = 'Rebate Form';
					$noteBean->save();
					
					if($noteBean->load_relationship('notes_sign_signatories_1'))
					{
						$noteBean->notes_sign_signatories_1->add($signid);
					}
					
					$memberShipBean->mem_membership_notes_1->add($noteBean->id);
				
				
					
					
					//CREATING AN attached for note FOR REBATE FORM
					
					$pdfTemplateSQL = "Select * from pdfmanager where name ='Government Rebate Form' and deleted = 0";
					$pdfTemplateResult = $db->query($pdfTemplateSQL);
					$pdfTemplateRow = $pdfTemplateResult->fetch_assoc();
					
					require_once('include/Sugarpdf/SugarpdfFactory.php');
					$_REQUEST['pdf_template_id'] = $pdfTemplateRow['id'];
											
			//	require_once('custom/modules/mem_Membership/sugarpdf/sugarpdf.pdfmanager.php');
				require_once('custom/include/Sugarpdf/sugarpdf/sugarpdf.pdfmanager2.php');
					
					
					
					//$sugarpdfBean = new mem_MembershipSugarpdfPdfmanager($memberShipBean, array());
					$sugarpdfBean = new SugarpdfPdfmanager2($memberShipBean, array());
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT");
					
					$sugarpdfBean->process();
					$cachefile = "upload/".$noteBean->id;
					$temp2 =  $sugarpdfBean->Output('','S');
					
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT");
					
						$fp = fopen($cachefile, 'w');
						fwrite($fp, $temp2);
						fclose($fp);
					
						if($fp == null)
						throw new Exception('Cannot Create a note');
					
					
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT CLOSED");
					
					ob_end_flush();
				
				}

				
				//update the membership record to processed 
			$updateStatus1 = "Update mem_membership_cstm set flg_rebate_process_status_c = 'Processed' where id_c = '".$row['id']."' ";
			$updateRow1 = $db->query($updateStatus1);
			
			$memberShipBean->flg_rebate_process_status_c = 'Processed';

			
			}
			catch(Exception $e)
			{
							$memberShipBean->flg_rebate_process_status_c = 'Error';

			}
		}	

	 }
	 else
	 {
		 
		 $GLOBALS['log']->fatal('No membership records found for Secured Signing (Rebate)');

	 }
	
	     return true;

}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/sendSecuredSigningForEmail.php


array_push($job_strings,'sendSecuredSigningForEmail');


function sendSecuredSigningForEmail()
{



	$errors =  array(
		
	'file_not_found' => 'Unable able to upload the document / Unable to read the file as it is not found or has errors.',
	'metadata_issue' => 'Error sending the metadata for the document. Please check',
	'delete_issue' => 'Unable to delete the document'
	);
	
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('Inside ');
	
	
 
 	//Fetching the parameters needed in header for Authentication	
	$keySQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Key' and deleted = 0 ";
	$keyResult =  $db->query($keySQL);
	$keyRow = $keyResult->fetch_assoc();
	
	$iLogSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Integration Logs' and deleted = 0 ";
	$iLogResult =  $db->query($iLogSQL);
	$iLogRow = $iLogResult->fetch_assoc();
	
	$expiryDaysSQL= "Select parameter_value from cp_configuration_parameters where name ='SS Rebate Expiry Days' and deleted = 0 ";
	$expiryDaysResult =  $db->query($expiryDaysSQL);
	$expiryDaysRow = $expiryDaysResult->fetch_assoc();
	
	
	$webhookSQL= "Select parameter_value from cp_configuration_parameters where name ='Webhook URL' and deleted = 0 ";
	$webhookResult =  $db->query($webhookSQL);
	$webhookRow = $webhookResult->fetch_assoc();
	
	$secretSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Secret' and deleted = 0";
	$secretResult =  $db->query($secretSQL);
	$secretRow = $secretResult->fetch_assoc();
			
	$apiurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing API URL' and deleted = 0 ";
	$apiurlResult =  $db->query($apiurlSQL);
	$apiurlRow = $apiurlResult->fetch_assoc();
					
	$referralurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Referral URL' and deleted = 0 ";
	$referralurlResult =  $db->query($referralurlSQL);
	$referralurlRow = $referralurlResult->fetch_assoc();
	
	$sql= "SELECT * from sec_securedsigning sec INNER JOIN sec_securedsigning_cstm secc ON sec.id = secc.id_c where secc.status_c = 'Pending' and sec.deleted = 0";
	$res = $db->query($sql);
	 if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
			
			
			//updating the record status to In Progress
		$updateStatus = "Update sec_securedsigning_cstm set status_c = 'In Progress' where id_c = '".$row['id']."'  ";
		$updateRow = $db->query($updateStatus);
			
		require_once('include/upload_file.php');
		require_once('restconfig.php');				

		require_once('custom/modules/CRM_Integration_Log/log_integration_detail.php');				
	
		//	$data = json_decode($row['payload_c'], TRUE);
				//$parent_module = $row['payload_c']['parent_module'];
				//$parent_id = $row['payload_c']['parent_id'];
				//$notes_array =  $row['payload_c']['notes_array'];
				
				
		//getting the list of notes related with secured signing
		$notesSQL = "SELECT n.id,n.file_mime_type,n.filename,n.parent_id,n.parent_type, nc.ss_metadata_c from notes n inner join notes_cstm nc ON n.id = nc.id_c
				   	 where n.parent_id = '".$row['id']."' and n.deleted = 0 and nc.documenttype_c = 'Rebate Form' and nc.note_status_c = 'Active'";
		$notesRes = $db->query($notesSQL);
		$signers_array = array();
		$mySignatories =  array();
			$file ='';
			$i=0;
			$docrefArray = array();
			$listItems =  array();
		while($notesRow = $notesRes->fetch_assoc())
			{		
		
				
					$signerSQL = "select signc.first_name_c, signc.last_name_c,signc.email_c,signc.id_c from notes_sign_signatories_1_c nsign INNER JOIN sign_signatories_cstm signc
									ON nsign.notes_sign_signatories_1sign_signatories_idb = signc.id_c
									where nsign.notes_sign_signatories_1notes_ida = '".$notesRow['id']."' and nsign.deleted = 0
									order by signc.signature_order_c asc";
					$signerRes = $db->query($signerSQL);
					$k = 0;
					while($signerRow = $signerRes->fetch_assoc())
					{
						
						$mySignatories[$k] = array(
							"sugarid" => $signerRow['id_c'],
							"FirstName"=>$signerRow['first_name_c'],
							"LastName"=>$signerRow['last_name_c'],
							"Email"=>$signerRow['email_c'],
						);
						$signers_array[$k] = array(
								"FirstName"=>$signerRow['first_name_c'],
								"LastName"=>$signerRow['last_name_c'],
								"Email"=>$signerRow['email_c'],

						); 
						$k++;
					}
		

					$file = array('file'=> curl_file_create(__DIR__ ."/../../../../../upload/".$notesRow['id'],$notesRow['file_mime_type'],$notesRow['filename']));  //Replace here

				
						/********* Uploading the document(s) to Secured Signing **********/
				
					$url = $apiurlRow['parameter_value']."/Document/uploader";
				
					$GLOBALS['log']->fatal($url);
					$date = new DateTime(date('Y-m-d H:i:s', time()));
					$timestamp = $date->getTimestamp();
					$key = $keyRow['parameter_value'] ;  //Replace here
					$secret = $secretRow['parameter_value'];  //Replace here
					$nonce = uniqid();
					$string = "$key\n$timestamp\n$nonce";
					$signature = hash_hmac('sha256', $string, $secret,TRUE);
					$signature = base64_encode($signature);
					$refer =$referralurlRow['parameter_value'];
					$header = array(
									"Content-Type:multipart/form-data",
									"X-CUSTOM-API-KEY:$key", 
									"X-CUSTOM-SIGNATURE:$signature", 
									"X-CUSTOM-DATE:$timestamp", 
									"X-CUSTOM-NONCE:$nonce",
									"Referer:$refer" ,
									);		
				
					
					 
					$process = curl_init($url);

					curl_setopt($process, CURLOPT_HTTPHEADER, $header);
					curl_setopt($process, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($process, CURLOPT_HEADER, 1);
					curl_setopt($process,CURLOPT_USERAGENT, "Secured Signing SDK 1.4");
					curl_setopt($process, CURLOPT_TIMEOUT, 30);
					curl_setopt($process, CURLOPT_POST, 1);
					curl_setopt($process, CURLOPT_POSTFIELDS, $file);
					curl_setopt($process, CURLOPT_RETURNTRANSFER, 1);



					$docRef = curl_exec($process);
					$header_size = curl_getinfo($process, CURLINFO_HEADER_SIZE);
					$header = substr($docRef, 0, $header_size);
					$body = substr($docRef, $header_size);

					$responsePayload = $docRef;
					$error = curl_error($process);
					$information = curl_getinfo($process);
					curl_close($process); 

					$docRef1= json_decode($body,true);
								
					$docrefArray[$i] =  $docRef1['Reference'];
						$GLOBALS['log']->fatal('KUNAL'.json_encode($docRef));
							
							$GLOBALS['log']->fatal('LIST ITEMS'.$notesRow['ss_metadata_c']);

				
						$listItems = json_decode($notesRow['ss_metadata_c'],true);
				
				
					if(!empty($docRef1['Reference']))
					{
						$updateNote = "Update notes_cstm set document_reference_c ='".$docRef1['Reference']."'  where id_c ='".$notesRow['id']."'";
						$updateNoteRes = $db->query($updateNote);
					}
					else 
					{
													$GLOBALS['log']->fatal('EMPTY DOC REF'.$notesRow['ss_metadata_c']);

							$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Error', failure_reason_c = '".$errors['file_not_found']."' where id_c = '".$row['id']."'  ";
							$updateRow = $db->query($updateStatus);
							log_integration_detail("Secured Signing Integration Logs","error",'Secured Signing Document Upload','',$errors['file_not_found'],$errors['file_not_found'],'',json_encode($responsePayload),'Notes',$notesRow['id']);

							return true;
					}

					
						$i++;
			}
			
			
			/********************* SENDING THE DOCUMENTS FOR EMAIL ***********************/
			
						
			$url = $apiurlRow['parameter_value']."/smarttag/send";

			$date = new DateTime(date('Y-m-d H:i:s', time()));
			$timestamp = $date->getTimestamp();

			$nonce = uniqid();
			$string = "$key\n$timestamp\n$nonce";
			$signature = hash_hmac('sha256', $string, $secret,TRUE);
			$signature = base64_encode($signature);
			$refer =$referralurlRow['parameter_value'];

			$header = array(
							"Content-Type: application/json", 
							"Accept:application/json",
							"X-CUSTOM-API-KEY:$key", 
							"X-CUSTOM-SIGNATURE:$signature", 
							"X-CUSTOM-DATE:$timestamp", 
							"X-CUSTOM-NONCE:$nonce",
							"Referer:$refer" 
			);
			
			
			//getting the list of signers required for a note to sign.
			$expiryStr = "+".$expiryDaysRow['parameter_value']." days";
			
			$GLOBALS['log']->fatal("EXPIRYME AFTER". $expiryStr);
			$data = array(	
							"DocumentReferences" => $docrefArray,
						//	"DueDate"=>$row['expiry_date_c'],
							"DueDate"=>date('Y-m-d',strtotime($expiryStr)),
							"ListItems" =>$listItems ,
							"NotifyUrl" =>$webhookRow['parameter_value']."?myid=".$row['id'],
							"Signers" =>$signers_array
						 
						); //Replace here                                                               
			$data_string = json_encode($data);
			$GLOBALS['log']->fatal("EXPIRYME AFTER DATE".  date('Y-m-d',strtotime($expiryStr)));

			$process = curl_init($url);
			curl_setopt($process, CURLOPT_HTTPHEADER, $header);
			curl_setopt($process, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($process, CURLOPT_HEADER, 1);
			curl_setopt($process,CURLOPT_USERAGENT, "Secured Signing SDK 1.4"); //Replace here, so that we can know it's from you and easy to track the log'
			curl_setopt($process, CURLOPT_TIMEOUT, 30);
			curl_setopt($process, CURLOPT_POST, 1);
			curl_setopt($process, CURLOPT_POSTFIELDS, $data_string);
			curl_setopt($process, CURLOPT_RETURNTRANSFER, 1);
			$return = curl_exec($process);
			$error = curl_error($process);
			$information = curl_getinfo($process);
			$header_size = curl_getinfo($process, CURLINFO_HEADER_SIZE);

			$header =  substr($return, 0, $header_size);
			$body = substr($return, $header_size);

			
			
			
			curl_close($process); 
			$GLOBALS['log']->fatal("FINAL HEADER DATA".json_encode($header));		
				$GLOBALS['log']->fatal("FINAL RESPONSE".json_encode($body));		

			$GLOBALS['log']->fatal("FINAL REQUEST DATA".$data_string);		
			
			if(strpos($header,"200 OK")!==false)
			{
					$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Sent' , failure_reason_c = '' where id_c = '".$row['id']."'  ";
					$updateRow = $db->query($updateStatus);
			/*
					$signers_key = json_decode($body,true);
			
							$GLOBALS['log']->fatal("MYLIST0".json_encode($signers_key));

				//update the signing key
					foreach($signers_key as $key1)
					{
												$GLOBALS['log']->fatal("MYLIST1");

						foreach($key1 as $list)
						{			
						$GLOBALS['log']->fatal("MYLIST2");

								foreach($list as $signer)
								{
										$GLOBALS['log']->fatal("MYLIST".json_encode($signer));
															
										foreach($mySignatories as $mysigner){
											if($signer['Email'] == $mysigner['Email'])
											{
												$GLOBALS['log']->fatal("SIGNING KEY".$signer['SigningKey']. json_encode($signer));
												$updateStatus = "Update sign_signatories_cstm set document_url_c = 'http://10.90.90.81/SCM_DOCTORS_DEV/embeddedSecuredSign.html?signing_key=',signing_key_c ='' where id_c = '".$mysigner['id']."'  ";
												$updateRow = $db->query($updateStatus);
											}
										}
									
								}
								
							
							
						}
								
					}
				*/
			
			}
			else
			{
				
				//delete the document if anything fails
				
				
				foreach($docrefArray as $doc)
				{
					$GLOBALS['log']->fatal('Inside for each for delete document ref' .$doc );
					$url = $apiurlRow['parameter_value']."/Document/".$doc;
					$ch = curl_init();
					curl_setopt($ch, CURLOPT_URL, $url);
					curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					$result = curl_exec($ch);
				//	$result = json_decode($result);
					curl_close($ch);

					
				}
				$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Error', failure_reason_c = '".$body."' where id_c = '".$row['id']."'  ";
				$updateRow = $db->query($updateStatus);
				log_integration_detail("Secured Signing Integration Logs","error",'Secured Signing Document Upload','',$errors['metadata_issue'],$body,'','','','sec_SecuredSigning',$row['id']);
	

			}
				
		}	
	 }
	 else
	 {
		 
		 $GLOBALS['log']->fatal('No record in Pending State for Secured Signing');

	 }
    return true;
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/deleteCallsAndTasksForLeads.php


array_push($job_strings,'deleteCallsAndTasksForLeads');

function deleteCallsAndTasksForLeads()
{
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('inside deleteCallsAndTasksForLeads');
	
	
	$leadsSQL = "Select * from leads l inner join leads_cstm lc ON l.id = lc.id_c where l.status in('Dead','Merged','NotEligible','ConvertedToMembership','Not Interested') and l.deleted = 0
				and lc.lead_status_changed_date_c is not null and ( lc.lead_status_changed_date_c between CAST(NOW() - INTERVAL 1 DAY AS DATE) AND CAST(NOW() AS DATE)) ";
	$leadRes  = $db->query($leadsSQL);
	
	if ($leadRes->num_rows > 0) {
	
		while($leadRow = $leadRes->fetch_assoc())
		{
		

			$leadBean = BeanFactory::retrieveBean('Leads',$leadRow['id']);
		    $GLOBALS['log']->fatal('inside deleteCallsAndTasksForLeads'.$leadBean->id);
		 
			$callSelect = "Select * from calls where id in(select call_id from calls_leads where lead_id = '".$leadRow['id']."' and deleted = 0) and deleted = 0";
			$callRes = $db->query($callSelect);
			if($callRes->num_rows > 0)
			{
				while($callRow = $callRes->fetch_assoc())
				{
		
					$callBean = BeanFactory::retrieveBean('Calls',$callRow['id']);
									
										
					   $startDate = strtotime($callRow['date_start']);
					   $updateDate =strtotime($leadRow['lead_status_changed_date_c']);
		
		
						if(!empty($startDate) and !empty($updateDate)){
						   
						   $GLOBALS['log']->fatal("Call Start Date ".json_encode($startDate)." UPDATE DATE". $updateDate);
						   
						  
							if($startDate >= $updateDate)
							{
								$GLOBALS['log']->fatal("calls start date greateer than update date");
								$updateCall = "update calls set deleted = 1 where id ='".$callBean->id."'";
								$updateRes= $db->query($updateCall);
								
							}
						}
					
				}
			}
				 	
					
			
			 
			$taskSelect = "Select * from tasks where parent_id = '".$leadRow['id']."'  and parent_type= 'Leads' and deleted = 0";
			$taskRes = $db->query($taskSelect);
			if($taskRes->num_rows > 0)
			{
				while($taskRow = $taskRes->fetch_assoc())
				{
		
						$taskBean = BeanFactory::retrieveBean('Tasks',$taskRow['id']);

					   $startDate = strtotime($taskRow['date_start']);
					   $updateDate =strtotime($leadRow['lead_status_changed_date_c']);
					
					   $GLOBALS['log']->fatal("TASKS Start Date ".json_encode($startDate)." UPDATE DATE". $updateDate);

					   	if(!empty($startDate) and !empty($updateDate)){
						   
							if($startDate >= $updateDate)
							{
								$GLOBALS['log']->fatal("tasks start date greateer than update date");
								$updateTasks = "update tasks set deleted = 1 where id ='".$taskBean->id."'";
								$updateRes= $db->query($updateTasks);
								
							}
						}
				   }

			}
			
		}
	

	}
	
	
    return true;
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/ReadMembershipFileNightlyBatch.php


array_push($job_strings,'ReadMembershipFileNightlyBatch');

function csv_content_parser($content) {
  foreach (explode("\n", $content) as $line) {
    // Generator saves state and can be resumed when the next value is required.
    yield str_getcsv($line);
  }
}


function ReadMembershipFileNightlyBatch()
{
   	register_shutdown_function('fatalErrorShutdownHandler');

	require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
	
	//Check if  the environment would be Multi Brand or Single Brand.

	$multi_brand = 0;
	$existing_ID_count = 0;
	$new_ID_count = 0;
	$file_count = 0;
	
	$sql = "Select parameter_value from cp_configuration_parameters where name = 'Multi_Brand' and deleted = 0";
	$res = $GLOBALS['db']->query($sql);
	if($res->num_rows > 0)
	{
		while($row = $res->fetch_assoc())
		{
			$multi_brand = $row['parameter_value'];
		}
	}
	$GLOBALS['log']->fatal("Starting scheduled job 'ReadMembershipFileNightlyBatch'.");

	if($multi_brand == 0)
	{
	// This is Single Brand scenario
		$filepathSql = "Select parameter_value from cp_configuration_parameters where name = 'Nightly Update File Import Directory' and deleted = 0";
		$filepathRes = $GLOBALS['db']->query($filepathSql);
	
		if( $filepathRes->num_rows > 0 )
		{
			//reading all the files in the directory and if successful, move them to processed folder.
			$filepathRow = $filepathRes->fetch_assoc();
			
			if(!empty($filepathRow['parameter_value']))
			{
				$dir  = $filepathRow['parameter_value'];
				$files = scandir($dir);
				foreach($files as $val){
					
					$filepath = $dir."/".$val;
					$pathinfo = pathinfo($filepath);
					
					//checking if file exists and the type is csv and filename matches the required pattern
					if(file_exists($filepath) and $pathinfo['extension'] == "csv")
					{
						$batchBean = BeanFactory::newBean('ba_Batches');
						$batchBean->filename_c = $val;
						$batchBean->date_processed_c =  date('d/m/Y');
						$batchBean->save();							
						$data = array();
					
						// Get content from csv file.
						$content = file_get_contents($filepath);
						// Create one array from csv file's lines.
						$data = array();
						foreach (csv_content_parser($content) as $fields) {
							if(!empty($fields[0]) and trim($fields[0],'\"') !=null)
								array_push($data, trim($fields[0],'\"'));
						}
						
						$batchBean->count_total_c = count($data);
						$batchBean->save();
						
						$existing_ID_count = 0;
						$new_ID_count = 0;
						foreach($data as $id)
						{											
							$findMemSql = "Select id,name from mem_membership where membership_id  = '".$id."' and deleted = 0";
							$findMemRes = $GLOBALS['db']->query($findMemSql); 
							if($findMemRes->num_rows > 0)
							{
								//membership with that id exist
								$findMemRow = $findMemRes->fetch_assoc();
								$memBean = BeanFactory::retrieveBean('mem_Membership',$findMemRow['id']);
								$memBean->nightly_process_check_c = 1;
								$memBean->nightly_process_status_c = "Pending";
								$memBean->generation_source_c = "File Import";
								$memBean->save();
								
								if($batchBean->load_relationship('ba_batches_mem_membership_1'))
								{
									$batchBean->ba_batches_mem_membership_1->add($memBean->id);
								}
								$existing_ID_count ++;
							}
							else
							{
								$memBean = BeanFactory::newBean('mem_Membership');
								$memBean->membership_id = $id;
								$memBean->nightly_process_check_c = 1;
								$memBean->nightly_process_status_c = "Pending";
								$memBean->generation_source_c = "File Import";
								$memBean->save();
								
								if($batchBean->load_relationship('ba_batches_mem_membership_1'))
								{
									$batchBean->ba_batches_mem_membership_1->add($memBean->id);
								}
								$new_ID_count ++;
							}
						}
					
						$newfilepath = $dir."/Processed/".$val;
						if (copy($filepath,$newfilepath)) {
							unlink($filepath);
						}
						$file_count ++;
						$GLOBALS['log']->fatal("Scheduled job 'ReadMembershipFileNightlyBatch': Processed file '$filepath', Existing Ids: $existing_ID_count, New IDs: $new_ID_count");
					}
					else
					{
						if ($val != "." and $val != ".." and $val != "Processed") {
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: Ignoring file - ".$filepath. " - not a csv file.");
						}
						//log_integration_detail("Read Membership File Nightly Batch", "Nightly update file","Error","ReadMembershipFileNightlyBatch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch",null,"ba_Batches","");
					}
			
				}//close for for loop 
			} // Close for if parameter_value is not empty		
		}
	}
	else
	{
		// This is Multi Brand scenario
		
		$brandSql = "SELECT b.name,bc.brand_c,bc.file_import_directory_c from br_brand b INNER JOIN br_brand_cstm bc ON b.id = bc.id_c WHERE b.deleted = 0 ";
		$brandRes = $GLOBALS['db']->query($brandSql);
		if($brandRes->num_rows > 0)
		{
			while($brandRow = $brandRes->fetch_assoc())
			{
				$dir=$brandRow['file_import_directory_c'];
				$files = scandir($dir);
				foreach($files as $val)
				{
					$filename = $dir."/".$val;
					$pathinfo = pathinfo($filename);
					
					//checking if file exists and the type is csv and filename matches the required pattern
					if(file_exists($filename) and $pathinfo['extension'] == "csv")
					{				
				
				
				
						//Check if batch already executed for today
						$batchSql = "Select * from ba_batches_cstm  bbc inner join ba_batches bb on bbc.id_c = bb.id where bbc.filename_c =  '".$val."' and bb.deleted = 0 limit 1";
						$GLOBALS['log']->fatal("Batch SQL".$batchSql);
					
						$batchRes = $GLOBALS['db']->query($batchSql);
						if($batchRes->num_rows > 0)
						{
							$batchRow = $batchRes->fetch_assoc();	
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: File already Processed and batch created with id - ".$batchRow['id_c']);
						}
						else
						{
					
							//Create a Batch Record for today												
							$batchBean = BeanFactory::newBean('ba_Batches');
							$batchBean->filename_c = $val;
							$batchBean->date_processed_c =  date('d/m/Y');
							$batchBean->save();
							$data = array();
						
							// Get content from csv file.
							$content = file_get_contents($filename);
							// Create one array from csv file's lines.
							$data = array();
							foreach (csv_content_parser($content) as $fields) {
								if(!empty($fields[0]) and trim($fields[0],'\"') !=null)
									array_push($data, trim($fields[0],'\"'));
							}
						
							$batchBean->count_total_c = count($data);
							$batchBean->save();
							
							$existing_ID_count = 0;
							$new_ID_count = 0;

							foreach($data as $id)
							{
								$findMemSql = "Select id,name from mem_membership where membership_id  = '".$id."' and deleted = 0";
								$findMemRes = $GLOBALS['db']->query($findMemSql); 
								if($findMemRes->num_rows > 0)
								{
									//membership with that id exist
									$findMemRow = $findMemRes->fetch_assoc();
									$memBean = BeanFactory::retrieveBean('mem_Membership',$findMemRow['id']);
									$memBean->brand_select_c = $brandRow['brand_c'];
									$memBean->nightly_process_check_c = 1;
									$memBean->nightly_process_status_c = "Pending";
									$memBean->generation_source_c = "File Import";
									$memBean->save();
									
									if($batchBean->load_relationship('ba_batches_mem_membership_1'))
									{
										$batchBean->ba_batches_mem_membership_1->add($memBean->id);
									}
									$existing_ID_count ++;
								}
								else
								{
									$memBean = BeanFactory::newBean('mem_Membership');
									$memBean->membership_id = $id;
									$memBean->brand_select_c = $brandRow['brand_c'];
									$memBean->nightly_process_check_c = 1;
									$memBean->nightly_process_status_c = "Pending";
									$memBean->generation_source_c = "File Import";
									$memBean->save();
									
									if($batchBean->load_relationship('ba_batches_mem_membership_1'))
									{
										$batchBean->ba_batches_mem_membership_1->add($memBean->id);
									}
									$new_ID_count ++;
								}
							}
							$newfilepath = $dir."/Processed/".$val;
							if (copy($filename,$newfilepath)) {
								unlink($filename);
							}
							$file_count ++;
							$GLOBALS['log']->fatal("Scheduled job 'ReadMembershipFileNightlyBatch': Processed file '$filename', Existing Ids: $existing_ID_count, New IDs: $new_ID_count");
							
						}
					}
					else
					{
						if ($val != "." and $val != ".." and $val != "Processed") {
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: Ignoring file - ".$filename. " - not a csv file.");
						}
						//log_integration_detail("Read Membership File Nightly Batch", "Nightly update file","Error","ReadMembershipFileNightlyBatch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch",null,"ba_Batches","");
					}
					
				}
				
			}//while
		}//if
	}
	$GLOBALS['log']->fatal("Finished scheduled job 'ReadMembershipFileNightlyBatch', processed $file_count files.");
    return true;
}
function fatalErrorShutdownHandler()
{
  $last_error = error_get_last();
  if ($last_error['type'] === E_ERROR) {
	// fatal error
	$GLOBALS['log']->fatal("ReadMembershipFileNightlyBatch job threw an exception: ".$last_error['message']. " File: ".$last_error['file']." Line: ". $last_error['line']);
	 // log_integration_detail("Nighty update Fetch membership", "Error","Fetch Membership details",$last_error['message'],$last_error['message'],$last_error['message'],null,"Schedule Job");

//	update_custom_logging($result,trim($outcome),$process_count,$unsuccessful_count,$warning_count,$custom_logging_id,$journal); 	
  }
}
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_age_group_for_all_leads.php


    array_push($job_strings,'update_age_group_for_all_leads');

    function update_age_group_for_all_leads()
    {
		register_shutdown_function('fatalErrorShutdownHandler_update_age_grp_for_all');

		$query_job_queue =  "select count(*) as c from job_queue where target = 'function::update_age_group_for_all_leads' 
							and deleted = 0 and status = 'running'";							
		$result_job_queue = $GLOBALS['db']->query($query_job_queue);		
		$row_job_queue = $result_job_queue->fetch_assoc();	
		
		if ($row_job_queue['c'] > 1 ) {	
			$GLOBALS['log']->fatal('Another instance of the update_age_group_for_all_leads job is still running.  Terminating job.'); 	
			return true;	
		}

		$date_query_block="";
		$sql="select parameter_value from cp_configuration_parameters where deleted=0 and name='Age_Group_Update_From_Date'";
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==1)
		{
			$row=$result->fetch_assoc();
			if(!empty($row['parameter_value']))
			{
				$start_date = gmdate("Y-m-d H:i:s", strtotime($row['parameter_value']));
				if(!empty($start_date))
				{
					$date_query_block=" and date_entered>='$start_date'";
				}
			}
		}
		

		$sql="select id from leads where deleted=0" . $date_query_block;
		$GLOBALS['log']->fatal("sql is $sql");
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==0)
		{
			$GLOBALS['log']->fatal("No Lead record to process");
			return true;
		}

		$count=0;
		while($row=$result->fetch_assoc())
		{
			Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts'); // Clear workflow tracking to ensure workflows can fire on every bean touched.		
			$lead_bean = BeanFactory::retrieveBean('Leads', $row["id"]);
			if(!empty($lead_bean))
			{
				$lead_bean->save();
				$count++;
			}
		
		}
		$GLOBALS['log']->fatal("Total $count number of Leads record processed");



		$sql="select id from contacts where deleted=0" . $date_query_block;
		$GLOBALS['log']->fatal("sql is $sql");
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==0)
		{
			$GLOBALS['log']->fatal("No Contact record to process");
			return true;
		}

		$count=0;
		while($row=$result->fetch_assoc())
		{
			Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts'); // Clear workflow tracking to ensure workflows can fire on every bean touched.		
			$contact_bean = BeanFactory::retrieveBean('Contacts', $row["id"]);
			if(!empty($contact_bean))
			{
				$contact_bean->save();
				$count++;
			}
		
		}
		$GLOBALS['log']->fatal("Total $count number of Contacts record processed");

		return true;
	}
	
	function fatalErrorShutdownHandler_update_age_grp_for_all()
	{
		$last_error = error_get_last();
		if ($last_error['type'] === E_ERROR) {
			// fatal error
			$GLOBALS['log']->fatal("CRMS_Error - PHP shutdown error - update_age_group_for_all_leads job threw an exception: ".$last_error['message']. " File: ".$last_error['file']." Line: ". $last_error['line']); 	
		}
	}
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/record_updater_config.php


    array_push($job_strings,'record_updater_config');
	use Sugarcrm\Sugarcrm\ProcessManager\Registry;

    function record_updater_config()
    {
        $GLOBALS['log']->fatal("In Record Updater Config - CRMS Marketo Sync Checkbox Job");
		try
		{
			$SugarQuery = new SugarQuery();
			$SugarQuery->select(array('parameter_value','description'));
			$SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
			$SugarQuery->where()->equals('name','Record Updater Config');
			$rs_config = $SugarQuery->execute();
			$GLOBALS['log']->fatal("Return from Sugar Query: " . json_encode($rs_config));
			$filter_text ='';
			$query_text = '';
			$filter_array =	array();
			$field_array = array();
			$limit = 10;
			foreach($rs_config as $result_one)
			{
				$json_data_desc=$result_one['description'];
			}
			$config_data = json_decode($json_data_desc, TRUE);// Getting JSON Object of Module and Field Names, Values to Update
			
			foreach($config_data as $module_config){
				$GLOBALS['log']->fatal("Result Data  " .print_r($result,true));
				$module = $module_config["module"];
				if(isset($module_config["limit"])){
					$limit = $module_config["limit"];
				}
				//if($module_config["module"]=="Leads"){
				$GLOBALS['log']->fatal("Module:  " .$module_config["module"]);
				$GLOBALS['log']->fatal("Filter:  " .$module_config["filter"]);
				foreach($module_config["filter"] as $filter){
					$filter_operator =	$filter["operator"];
					$filter_name	=	$filter["field_name"];
					$filter_value 	=	$filter["value"];
					$GLOBALS['log']->fatal("Filter Value:  " .$filter_operator.": Filter  Array: ".print_r($filter,true));
					
					$filter_array[] =array(
						"filter_operator"=>$filter_operator,
						"filter_name" => $filter_name,
						"filter_value" => $filter_value,
						
					);
					
				}
				foreach($module_config["fields_to_update"] as $field){
					//$GLOBALS['log']->fatal("Field Name:  " .$field["name"]);
					//$GLOBALS['log']->fatal("Field Value:  " .$field["value"].": Field Array: ".print_r($field,true));
					$field_name =$field["name"];
					$field_value =$field["value"];
					$old_value =$field["old_value"];
					//'Not Eligible ','Do Not Contact'
					//$values= array('Dead','Not Eligible','Do Not Contact'); //For Production
					//$values= array('Dead');//For DEV
					//$query_text = '("'".$field_name."'",$old_value)';
					$field_array[] =array(
						"field_name"=>$field_name,
						"field_value" => $field_value,
						"old_value" => $old_value

					);
					
				}
				unset($field);
				$SugarQuery = new SugarQuery();
				$SugarQuery->select('id');
				$SugarQuery->from(BeanFactory::newBean($module));
				//Fields Query
				//$GLOBALS['log']->fatal("Field Array: " . print_r($field_array,1));
				$SugarQuery->where()->equals('deleted',0);
				foreach($field_array as $field_q){
					$fieldname =$field_q["field_name"];
					$fieldvalue = $field_q["old_value"];
					
					/*if(is_numeric($fieldvalue)){
						$fieldvalue = (int)$fieldvalue;
					}
					if(is_array($fieldvalue)){
						
						$fieldvalue = $field_q["old_value"];
						
					}
					if(is_string($fieldvalue)){
						$fieldvalue = "'".$fieldvalue."'";
					}*/
					$SugarQuery->where()->equals($fieldname,$fieldvalue);
					//$GLOBALS['log']->fatal("Fields Results: " . $fieldname."Value:".$fieldvalue);
				}
				
				//Filters Query
				//$GLOBALS['log']->fatal("Filter Array: " . print_r($filter_array,1));
				foreach($filter_array as $filter_q){
					$operator = $filter_q["filter_operator"];
					$field_str = $filter_q["filter_name"];
					$value_str = $filter_q["filter_value"];
					if(is_numeric($value_str)){
						$value_str = (int)$value_str;
					}
					if(is_array($value_str)){
						//$GLOBALS['log']->fatal("In Array Filter Value");
						
						//$SugarQuery->where()->in($field_str,$val_str);
						$value_str = $filter_q["filter_value"];
					}
					/*else{
						$value_str = "'".$value_str."'";
					}*/
					
					if($operator =='in'){
						$SugarQuery->where()->in($filter_q["filter_name"],$value_str);
						$GLOBALS['log']->fatal("In Array Operator Filter Value Field:". $field_str);
					}
					if($operator =='notIn'){
						$SugarQuery->where()->notIn($field_str,$value_str);
					}
					if($operator =='isNotEmpty'){
						$SugarQuery->where()->isNotEmpty($field_str);
					}
					if($operator =='isEmpty'){
						$SugarQuery->where()->isEmpty($field_str);
					}
					if($operator =='isNull'){
						$SugarQuery->where()->isNull($field_str);
					}
					if($operator =='notNull'){
						$SugarQuery->where()->notNull($field_str);
					}
					if($operator =='contains'){
						$SugarQuery->where()->contains($field_str,$value_str);
					}
					if($operator =='notContains'){
						$SugarQuery->where()->notContains($field_str,$value_str);
					}
					
				}
				$SugarQuery->limit($limit);
				$SugarQuery->orderBy('date_modified','DESC');

				$results = $SugarQuery->execute();
				$bean_count=0;
				$GLOBALS['log']->fatal("Lead Results: " . count($results));
				$GLOBALS['log']->fatal("Lead Result ID Array:".print_r($results,1));
				foreach($results as $result)
				{
					//if($bean_count==0){
					//$GLOBALS['log']->fatal("Lead Result ID".$result['id']);
					$moduleBean = BeanFactory::getBean($module,$result['id']);
					foreach($field_array as $field){
						if(!empty($field)){
							$field_name =$field['field_name'];
							$field_value  = $field['field_value'];
							$filed_old_value = $field['old_value'];
						
						}
						//$GLOBALS['log']->fatal("LeadBean Field Value:".$moduleBean->$field_name."Email Address:".$moduleBean->email." Status : ".$moduleBean->status);
						
						if($moduleBean->$field_name == $filed_old_value) {
							$moduleBean->$field_name = $field_value;
							$moduleBean->save();
							Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts'); // Clear workflow tracking to ensure workflows can fire on every record that is touched.
					
							$GLOBALS['log']->fatal("Lead Field New Value for".$field['field_name'].": ".$field['field_value']."Lead Id:".$moduleBean->id);
						}
					}
					
					//$GLOBALS['log']->fatal("Lead Field New Value: Lead Id:".$moduleBean->id);
					//}
					//$bean_count++;
					
				}
				//}
				unset($field_array);unset($filter_array);
			}
		}
		catch(Throwable $e){
			$msg = "Test Error Log";
			//$msg = "CRMS Error - Record Updater Config job threw an exception: ".$e->getMessage(). ". File: ".$e->getFile()." on line ".$e->getLine();
			
			$GLOBALS['log']->fatal($msg);
		}
		return true;
    }
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/save_for_later_cron.php


array_push($job_strings, 'save_for_later_cron');

function save_for_later_cron()
{

	date_default_timezone_set('Australia/Melbourne');

	$now = new DateTime();
	$mins = $now->getOffset() / 60;
	$sgn = ($mins < 0 ? -1 : 1);
	$mins = abs($mins);
	$hrs = floor($mins / 60);
	$mins -= $hrs * 60;
	$offset = sprintf('%+d:%02d', $hrs * $sgn, $mins);
	$result = $GLOBALS['db']->query('SET time_zone = "' . $offset . '"');
	//$GLOBALS['log']->fatal("TimeNOW - ".$offset);
	//$GLOBALS['log']->fatal("TimeNOW2 - ".'SET time_zone = "'.$offset.'"');


	$query = "select id_c from leads_cstm where next_email_reminder_for_send_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->reminder_application_maf_c = 1;
				$program_bean->save();
			}
		}
	}

	$query = "select id_c from leads_cstm where next_email_reminder_for_two_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->schedule_agent_call_c = 1;
				$program_bean->save();
			}
		}
	}

	$query = "select id_c from leads_cstm where reminder_14_days_c = curdate()";
	$result = $GLOBALS['db']->query($query);

	if (mysqli_num_rows($result) > 0) {
		while ($row = $result->fetch_assoc()) {
			$program_bean = BeanFactory::retrieveBean("Leads", $row['id_c']);
			if ($program_bean) {
				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');
				$program_bean->reminder_completed_c = 1;
				$program_bean->save();
			}
		}
	}
	return true;
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/NightlyUpdateFetchMembershipDetails.php

if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');
array_push($job_strings, 'NightlyUpdateFetchMembershipDetails');


function NightlyUpdateFetchMembershipDetails()
{
    register_shutdown_function('fatalErrorShutdownHandlerForReadNightlyUpdate');


    //Check if  the environment would be Multi Brand or Single Brand.
    require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
    $sql = "select parameter_value  from cp_configuration_parameters where name='Multi_Brand' Limit 1";
    $result_multi_brand = $GLOBALS['db']->query($sql);
    $row_multi_brand = $result_multi_brand->fetch_assoc();
    $multi_bran_flag = $row_multi_brand['parameter_value'];

    $set_urls = array();
    if ($multi_bran_flag == 0) {
        $values     = array(
            'login_Url',
            'GetMembershipURL',
            'GetMembershipCommGrpURL',
            'GetPersonalCommGrpURL',
            'Grant_Type',
            'ClientID',
            'Client_Secret',
            'User',
            'Password',
            'MembershipGetBasic',
            'Basic',
            'PartyID',
            'PostmanToken'
        );
        $SugarQuery = new SugarQuery();
        $SugarQuery->select(array(
            'parameter_value',
            'name'
        ));
        $SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
        $SugarQuery->where()->in('name', $values);
        $result = $SugarQuery->execute();
        //                   $GLOBALS['log']->fatal("Return from Sugar Query: " . json_encode($result));

        foreach ($result as $result_one) {
            $set_urls[$result_one['name']] = $result_one['parameter_value'];
        }


        /******* End of Getting values from Configuration Module ******/
    } else {
        $sql = "select brand_c as brand,loginurl_c as login_Url, getmembershipurl_c as GetMembershipURL,getmembershipcommgrpurl_c as GetMembershipCommGrpURL ,getpersonalcommgrpurl_c as GetPersonalCommGrpURL,grant_type_c as Grant_Type, client_id_c as ClientID,client_secret_c as Client_Secret,username_c as User, password_c as Password, membershipgetbasic_c as MembershipGetBasic, basic_c as Basic,partyid_c as PartyID  from br_brand A, br_brand_cstm B where A.id=B.id_c and A.deleted=0 Limit 100";
        $result_brand = $GLOBALS['db']->query($sql);
        while ($row_brand = $result_brand->fetch_assoc()) {
            $set_urls[$row_brand['brand']] =
                array(
                    'login_Url' => $row_brand['login_Url'],
                    'GetMembershipURL' => $row_brand['GetMembershipURL'],
                    'GetMembershipCommGrpURL' => $row_brand['GetMembershipCommGrpURL'],
                    'GetPersonalCommGrpURL' => $row_brand['GetPersonalCommGrpURL'],
                    'Grant_Type' => $row_brand['Grant_Type'],
                    'ClientID' => $row_brand['ClientID'],
                    'Client_Secret' => $row_brand['Client_Secret'],
                    'User' => $row_brand['User'],
                    'Password' => $row_brand['Password'],
                    'MembershipGetBasic' => $row_brand['MembershipGetBasic'],
                    'Basic' => $row_brand['Basic'],
                    'PartyID' => $row_brand['PartyID'],
                );
        }
    }



    $sql = "SELECT * FROM mem_membership mm inner join mem_membership_cstm mmc ON mm.id  = mmc.id_c 
            WHERE mmc.nightly_process_check_c = 1 and mmc.nightly_process_status_c = 'Pending' and mm.deleted = 0 ";

    $res = $GLOBALS['db']->query($sql);

    global $db;

    global $current_user;
    $timedate = new TimeDate($current_user);
    // returns current date/time in the user's timezone

    //	$db->beginTransaction();
    $GLOBALS['log']->fatal("CRMS Debug - " . $res->num_rows);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $id = $row['id'];
            $membership_bean = BeanFactory::retrieveBean("mem_Membership", $id);

            $batchBean = null;
            $batchSQL = "SELECT *,bb.id as batch_id FROM ba_batches_mem_membership_1_c bbm
			INNER JOIN mem_membership mm ON bbm.ba_batches_mem_membership_1mem_membership_idb = mm.id 
			INNER JOIN ba_batches bb ON bbm.ba_batches_mem_membership_1ba_batches_ida = bb.id 
			where mm.id = '" . $membership_bean->id . "' and bb.deleted = 0 and bbm.deleted = 0 order by bb.date_modified desc limit 1";


            $batchRes = $GLOBALS['db']->query($batchSQL);
            if ($batchRes->num_rows > 0) {
                $batchRow = $batchRes->fetch_assoc();
                $batchBean = BeanFactory::retrieveBean('ba_Batches', $batchRow['batch_id']);
            }



            $membership_id = $membership_bean->membership_id;

            try {

                if (!empty($membership_bean) and $membership_bean->membership_id <> '' and !empty($batchBean)) {

                    $set_url = null;
                    $set_url = array();
                    if ($multi_bran_flag == 0) {
                        $set_url = $set_urls;
                    } else {
                        $set_url = $set_urls[$membership_bean->brand_select_c];
                    }

                    $newC = new CRMS_Hambs($membership_bean->brand_select_c);
                    $membership_details = $newC->getMembership($membership_id);

                    if (empty($membership_details['membership']['membershipId'])) {
                        $api_response["status"]    = "Error";
                        $api_response["error_msg"] = json_encode($membership_details);
                        log_integration_detail("Nighty update Fetch membership", "Error", "getMembership", "Null", "Null Response", "Getting null response from HAMBS for getMembership Request", $membership_id, json_encode($membership_details),  "ba_Batches", $batchBean->id);
                        $batchBean->error_count_c =  $batchBean->error_count_c  + 1;
                        $batchBean->save();

                        $membership_bean->error_message_c = json_encode($membership_details);
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $timedate->getNow(true);
                        $membership_bean->save();
                        continue;
                    }

                    if (!empty($membership_details['membership']['membershipId'])) {

                        $membership_bean->isprospectivemembership_c = $membership_details['membership']['isProspectiveMembership'];
                        $membership_bean->product_rate_code_c  = $membership_details['membership']['healthCover']['rateCode'];
                        $membership_bean->cover_status   = $membership_details['membership']['healthCover']['coverStatus'];
                        $membership_bean->effective_date = $membership_details['membership']['healthCover']['effectiveDate'];
                        $membership_bean->join_date      = $membership_details['membership']['healthCover']['joinDate'];

                        $membership_bean->due_date                    = $membership_details['membership']['contribution']['dueDate'];
                        $membership_bean->debit_on_date_c             = $membership_details['membership']['contribution']['debitOnDate'];
                        $membership_bean->paid_to_date                = $membership_details['membership']['contribution']['paidToDate'];
                        $membership_bean->membership_frequency        = $membership_details['membership']['contribution']['frequency'];
                        $membership_bean->frequencyeffectivedate_c    = $membership_details['membership']['contribution']['frequencyEffectiveDate'];
                        $membership_bean->isrebatedeclarationviewed_c = $membership_details['membership']['contribution']['isRebateDeclarationViewed'];
                        $membership_bean->rebatestatus_c              = $membership_details['membership']['contribution']['rebateStatus'];
                        $membership_bean->rebate_tier_c              = $membership_details['membership']['contribution']['rebateTier'];
                        $membership_bean->rebate_tier_effective_date_c = $membership_details['membership']['contribution']['rebateTierEffectiveDate'];
                        $membership_bean->rebatestatuseffectivedate_c = $membership_details['membership']['contribution']['rebateStatusEffectiveDate'];
                        $membership_bean->rebatepercentage_c          = $membership_details['membership']['contribution']['rebatePercentage'];


                        foreach ($membership_details['membership']['addresses'] as $address) {
                            if ($address['addressType'] == "Home") {
                                $membership_bean->home_address_street_c         = $address['line1'];
                                $membership_bean->home_address_city_c           = $address['suburb'];
                                $membership_bean->home_address_country_c        = $address['countryCode'];
                                $membership_bean->home_address_state_c          = $address['stateCode'];
                                $membership_bean->home_address_postalcode_c     = $address['postCode'];
                                $membership_bean->home_address_effective_date_c = $address['effectiveDate'];
                                $membership_bean->ishomeaddressactive_c         = $address['isActive'];
                            } else if ($address['addressType'] == "Postal") {
                                $membership_bean->postal_address_street_c       = $address['line1'];
                                $membership_bean->postal_address_city_c         = $address['suburb'];
                                $membership_bean->postal_address_country_c      = $address['countryCode'];
                                $membership_bean->postal_address_state_c        = $address['stateCode'];
                                $membership_bean->postal_address_postalcode_c   = $address['postCode'];
                                $membership_bean->post_address_effective_date_c = $address['effectiveDate'];
                                $membership_bean->ispostaladdressactive_c       = $address['isActive'];
                            }
                        }

                        /***************** Credit Account Details *****************/
                        foreach ($membership_details['membership']['creditAccounts'] as $credit_account) {
                            $membership_bean->credit_account_id_c         = $credit_account['accountId'];
                            $membership_bean->credit_account_name_c           = $credit_account['accountName'];
                            $membership_bean->credit_account_type_code_c        = $credit_account['accountTypeCode'];
                            $membership_bean->credit_isactive_c          = $credit_account['isActive'];
                            if (!empty($credit_account['bankAccount'])) {
                                $membership_bean->credit_bsbnumber_c     = $credit_account['bankAccount']['bsbNumber'];
                                $membership_bean->credit_account_number_c =  $credit_account['bankAccount']['accountNumber'];
                            }
                        }

                        /***************** Debit Account Details *****************/

                        foreach ($membership_details['membership']['debitAccounts'] as $debit_account) {
                            $membership_bean->debit_account_id_c         = $debit_account['accountId'];
                            $membership_bean->debit_account_name_c           = $debit_account['accountName'];
                            $membership_bean->debit_account_type_code_c        = $debit_account['accountTypeCode'];
                            $membership_bean->debit_isactive_c          = $debit_account['isActive'];
                            if (!empty($debit_account['bankAccount'])) {
                                $membership_bean->debit_bsbnumber_c     = $debit_account['bankAccount']['bsbNumber'];
                                $membership_bean->debit_account_number_c =  $debit_account['bankAccount']['accountNumber'];
                            }
                            if (!empty($debit_account['chargeCard'])) {
                                $membership_bean->debit_reference_number_c     = $debit_account['chargeCard']['referenceNumber'];
                            }
                        }

                        if (!empty($membership_details['membership']['eligibility'])) {
                            $membership_bean->eligibility_reason_code_c = $membership_details['membership']['eligibility']['reasonCode'];
                        }

                        foreach ($membership_details['person']['phoneNumbers'] as $phone_number) {
                            if ($phone_number['phoneNumberType'] == 'Home') {
                                $membership_bean->home_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->ishomephoneactive_c = $phone_number['isActive'];
                            } else if ($phone_number['phoneNumberType'] == 'Work1') {
                                $membership_bean->work_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->isworkphoneactive_c = $phone_number['isActive'];
                            } else if ($phone_number['phoneNumberType'] == 'Mobile1') {
                                $membership_bean->mobile_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->ismobilephoneactive_c = $phone_number['isActive'];
                            }
                        }

                        $temp_custom = "";
                        foreach ($membership_details['membership']['customProperties'] as $custom_property) {

                            $temp_custom = $temp_custom . $custom_property['propertyCode'] . " : " . $custom_property['value'] . "\n";
                            //$membership_bean->custom_key_c = $custom_property['Key'];
                            //$membership_bean->custom_value_c = $custom_property['Value'];
                            //$membership_bean->custom_token = $custom_property['ConcurrencyToken'];
                        }

                        $membership_bean->custom_property_c = $temp_custom;

                        $membership_bean->groupcodeeffectivedate_c     =   $membership_bean->groupcodeeffectivedate_c = $membership_details['membership']['group']['effectiveDate'];
                        $membership_bean->groupcode_c = $membership_details['membership']['group']['groupCode'];
                        $membership_bean->agentcode_c = $membership_details['membership']['agent']['agentCode'];
                        $membership_bean->agentcodeeffectivedate_c = $membership_details['membership']['agent']['effectiveDate'];
                        $membership_bean->branchcode_c = $membership_details['membership']['branch']['branchCode'];
                        $membership_bean->branchcodeeffectivedate_c = $membership_details['membership']['branch']['effectiveDate'];
                        $membership_bean->locationcode_c = $membership_details['membership']['site']['locationCode'];
                        $membership_bean->sitecode_c = $membership_details['membership']['site']['siteCode'];
                        $membership_bean->siteeffectivedate_c = $membership_details['membership']['site']['effectiveDate'];
                        $membership_bean->lastclaimid_c                =    $membership_bean->lastclaimid_c = $membership_details['membership']['lastClaim']['claimId'];
                        $membership_bean->lastclaimreceivedate_c = $membership_details['membership']['lastClaim']['receivedDate'];
                        $membership_bean->lastclaimstatuscode = $membership_details['membership']['lastClaim']['claimStatusCode'];
                        $membership_bean->lastclaimstatuseffectivedate = $membership_details['membership']['lastClaim']['claimStatusEffectiveDate'];
                        $membership_bean->lastcontributionreceiptid_c = $membership_details['membership']['lastContributionReceipt']['receiptId'];
                        $membership_bean->lastcontributionreceiptamt_c = $membership_details['membership']['lastContributionReceipt']['amount'];
                        $membership_bean->lastcontributionrceiveddate = $membership_details['membership']['lastContributionReceipt']['receivedDate'];
                        $membership_bean->lastcontributionprcesseddate = $membership_details['membership']['lastContributionReceipt']['processedDate'];

                        /******* Adding relation to Group Bean with Membership ********/
                        $query = " Select id_c from grp_group_cstm where group_code_c ='" . $membership_bean->groupcode_c . "'";
                        //    $GLOBALS['log']->fatal("the group query is " . $query); 
                        $resgc   = $GLOBALS['db']->query($query);
                        $rowgc   = $resgc->fetch_assoc();
                        if ($rowgc['id_c'] <> null and $rowgc['id_c'] <> '') {
                            $membership_bean->load_relationship('grp_group_mem_membership_1');
                            $membership_bean->grp_group_mem_membership_1->add($rowgc['id_c']);
                        }

                        /*******End of  Adding relation to Group Bean with Membership ********/

                        $temp_membership_details = $membership_details['membership']['membershipPersons'];

                        /***************** Getting the credit accounts **************************/

                        $memgivenname = '';
                        $memlastname = '';

                        foreach ($temp_membership_details as $member_persons) {

                            if (isset($member_persons['relationshipCode']) and $member_persons['relationshipCode'] == "Membr") {
                                $memgivenname = $member_persons['person']['givenName'];
                                $memlastname   = $member_persons['person']['surname'];
                            }

                            if (isset($member_persons['person'])) {
                                $givenname = $member_persons['person']['givenName'];
                                $surname   = $member_persons['person']['surname'];
                                $personid  = $member_persons['person']['personId'];

                                /*** Check if person already exist with same person ID then update it ***/

                                $getContactSql  = "Select * from contacts_cstm cc inner join contacts c ON cc.id_c = c.id where personid_c = '" . $personid . "' and c.deleted = 0 limit 1 ";
                                $getContactRes = $GLOBALS['db']->query($getContactSql);
                                $contact_bean = null;
                                if ($getContactRes->num_rows > 0) {
                                    $getContactRow = $getContactRes->fetch_assoc();
                                    $contact_bean = BeanFactory::retrieveBean("Contacts", $getContactRow['id']);
                                } else {
                                    $contact_bean = BeanFactory::newBean("Contacts");
                                    $contact_bean->brand_select_c = $membership_bean->brand_select_c;
                                }
                                $contact_bean->brand_select_c  = $membership_bean->brand_select_c;
                                $contact_bean->first_name  = $givenname;
                                $contact_bean->last_name = $surname;
                                $contact_bean->membership_effective_date_c =    $member_persons['effectiveDate'];
                                $contact_bean->membership_joining_date_c =    $member_persons['joinDate'];
                                $contact_bean->relationship_code_c =    trim($member_persons['relationshipCode']);
                                $contact_bean->membership_person_status_c =    $member_persons['membershipPersonStatus'];
                                $contact_bean->membershippersonstatusreason_c =    trim($member_persons['membershipPersonStatusReasonCode']);
                                $contact_bean->lhcisentryageexempt_c =    $member_persons['lhcIsEntryAgeExempt'];
                                $contact_bean->lhcisoverride_c =    $member_persons['lhcIsOverride'];
                                $contact_bean->lhcprevioushealthfundpaidhos_c =    $member_persons['lhcPreviousHealthFundPaidHospitalDays'];
                                $contact_bean->previous_healthfund_rate_cod_c = $member_persons['previousHealthFundRateCode'];
                                $contact_bean->previous_healthfund_join_dat_c = $member_persons['previousHealthFundJoinDate'];
                                $contact_bean->previous_healthfund_c = $member_persons['previousHealthFundCode'];
                                $contact_bean->previous_healthfund_mem_id_c   = $member_persons['previousHealthFundMembershipId'];
                                $contact_bean->endstudentdate_c =    $member_persons['endStudentDate'];
                                $contact_bean->endchilddate_c =    $member_persons['endChildDate'];
                                $contact_bean->isrebateapplicant_c =    $member_persons['isRebateApplicant'];
                                $contact_bean->ischilddependant =    $member_persons['isChildDependant'];
                                $contact_bean->personid_c =    $member_persons['person']['personId'];
                                $contact_bean->personeffectivedate_c =    $member_persons['person']['effectiveDate'];
                                $contact_bean->middlename_c =    $member_persons['person']['middleName'];
                                $contact_bean->gender_c =    $member_persons['person']['gender'];
                                $contact_bean->birthdate =    $member_persons['person']['birthDate'];
                                $contact_bean->medicarecardnumber_c =    $member_persons['person']['medicareCardNumber'];
                                $contact_bean->medicarecard_ref_number_c  = $member_persons['person']['medicareCardReferenceNumber'];
                                $contact_bean->medicare_expiry_month_c  = $member_persons['person']['medicareCardExpiryMonth'];
                                $contact_bean->medicarecard_expiry_year_c  = $member_persons['person']['medicareCardExpiryYear'];
                                $contact_bean->medicarecard_given_name_c  = $member_persons['person']['medicareCardGivenName'];
                                $contact_bean->medicarecard_middle_name_c  = $member_persons['person']['medicareCardMiddleName'];
                                $contact_bean->medicarecard_surname_c  = $member_persons['person']['medicareCardSurname'];

                                if (isset($member_persons['person']['emailAddresses'])) {
                                    foreach ($member_persons['person']['emailAddresses'] as $emailaddress) {
                                        if ($emailaddress['emailAddressType'] == 'Personal') {
                                            $contact_bean->ispersonalemailactive_c = $emailaddress['isActive'];
                                            $contact_bean->ispersonalemailconsent_c = $emailaddress['isConsentToEmail'];
                                            $contact_bean->personalemailpreferredformat_c = $emailaddress['preferredFormat'];
                                            $contact_bean->personal_email_c = $emailaddress['emailAddress'];
                                            $contact_bean->email1               = $emailaddress['emailAddress'];
                                        }
                                    }
                                }

                                if (isset($member_persons['person']['phoneNumbers'])) {
                                    foreach ($member_persons['person']['phoneNumbers'] as $phonenumber) {
                                        if ($phonenumber['phoneNumberType'] == 'Home') {
                                            $contact_bean->phone_home = $phonenumber['phoneNumber'];
                                            $contact_bean->isphonehomeactive_c = $phonenumber['isActive'];
                                        } else if ($phonenumber['phoneNumberType'] == 'Work1') {
                                            $contact_bean->phone_work = $phonenumber['phoneNumber'];
                                            $contact_bean->isphoneworkactive_c = $phonenumber['isActive'];
                                        } else if ($phonenumber['phoneNumberType'] == 'Mobile1') {
                                            $contact_bean->phone_mobile = $phonenumber['phoneNumber'];
                                            $contact_bean->ismobileactive_c = $phonenumber['isActive'];
                                        }
                                    }
                                }

                                if (isset($member_persons['membershipCards'])) {
                                    foreach ($member_persons['membershipCards'] as $membershipcard) {
                                        $GLOBALS['log']->fatal("in membershipcard loop" . json_encode($membershipcard));
                                        $GLOBALS['log']->fatal("in membershipcard  loop try 1 " . $membershipcard['cardNumber']);

                                        $contact_bean->card_number_c = $membershipcard['cardNumber'];
                                        $contact_bean->expiry_month_c = $membershipcard['expiryMonth'];
                                        $contact_bean->expiry_year_c = $membershipcard['expiryYear'];
                                        $contact_bean->issue_date_c = $membershipcard['issueDate'];
                                        $contact_bean->issue_number_c = $membershipcard['issueNumber'];
                                        $contact_bean->card_status_c = $membershipcard['cardStatus'];
                                        $contact_bean->cardstatuseffectivedate_c = $membershipcard['cardStatusEffectiveDate'];
                                    }
                                }

                                $contact_bean->save();

                                if ($membership_bean->load_relationship('mem_membership_contacts')) {
                                    $membership_bean->mem_membership_contacts->add($contact_bean->id);
                                }
                            }
                        }


                        $fetchMembershipIdRangeCodeSql = "Select parameter_value from cp_configuration_parameters where name = 'MembershipIDRangeCode' and deleted = 0 limit 1";
                        $fetchMembershipIdRangeCodeRes = $GLOBALS['db']->query($fetchMembershipIdRangeCodeSql);
                        $fetchMembershipIdRangeCodeRow = $fetchMembershipIdRangeCodeRes->fetch_assoc();

                        if ($membership_bean->rebatestatus_c   == "Registered") {
                            $membership_bean->flg_trigger_rebate_c = true;
                        }
                        $date = new DateTime();

                        $membership_bean->membership_id_range_code = $fetchMembershipIdRangeCodeRow['parameter_value'];

                        $membership_bean->nightly_process_status_c = "Processed";
                        $membership_bean->last_updated_c =  $date->format('d/m/Y H:i');
                        $membership_bean->nightly_process_check_c = false;
                        $membership_bean->save();

                        $fullname = $membership_bean->membership_id . "-" . $memgivenname . " " . $memlastname;
                        $updateMem = "update mem_membership set name = '" . $fullname . "' where id  = '" . $membership_bean->id . "'";
                        $updateRes = $GLOBALS['db']->query($updateMem);

                        $batchBean->success_count_c = $batchBean->success_count_c + 1;
                        $batchBean->save();


                        $response['status']        = 'OK';
                        $response['membership_id'] = $membership_details['membership']['membershipId'];
                    } else {

                        $date = new DateTime();

                        $membership_bean->error_message_c = "Error, Cannot process Membership id" . $membership_id;
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $date->format('d/m/Y H:i');
                        $membership_bean->save();

                        //$batchBean->description = "CUpdateFetchMembershipDetails scheduler job" . $e->getMessage();
                        $batchBean->error_count_c = $batchBean->error_count_c + 1;

                        $batchBean->save();

                        $GLOBALS['log']->fatal("Scheduled Job NightlyUpdateFetchMembershipDetails: Error, Cannot process Membership id" . $membership_id);
                        $response['status']   = 'Error';
                        $response['err_msg']  = "Error, Cannot process Membership id" . $membership_id;
                        $response['err_code'] = "Error, Cannot process Membership id" . $membership_id;
                    }
                } else {
                    if (!empty($membership_bean)) {
                        $membership_bean->error_message_c = "There is no membership bean for Membership id" . $membership_id;
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $timedate->getNow(true);
                        $membership_bean->save();
                    }
                    if (!empty($batchBean)) {

                        $batchBean->error_count_c = $batchBean->error_count_c + 1;
                        $batchBean->save();
                    }

                    $GLOBALS['log']->fatal("CRMS error msg. Scheduled Job NightlyUpdateFetchMembershipDetails: There is no membership bean for Membership id" . $membership_id);
                    $response['status']  = 'Error';
                    $response['err_msg'] = "There is no membership bean for Membership id" . $membership_id;
                }
            } catch (Exception $e) {

                $batchBean->description = "Caught Exception in NightlyUpdateFetchMembershipDetails scheduler job" . $e->getMessage() . " while processing member id: " . $membership_id;
                $batchBean->save();
                $response['status']  = 'Error';
                $response['err_msg'] = "Caught Exception in NightlyUpdateFetchMembershipDetails scheduler job" . $e->getMessage() . " while processing member id: " . $membership_id;
                $GLOBALS['log']->fatal("Exception in scheduled job 'NightlyUpdateFetchMembershipDetails '" . $response['err_msg'] . "'.");
            }

            $GLOBALS['log']->fatal("CRMS log msg. Scheduled Job NightlyUpdateFetchMembershipDetails: Finished Updating Member - " . $membership_bean->name);
        } //while

    } //if for multi brand check

    return true;
}
function fatalErrorShutdownHandlerForReadNightlyUpdate()
{
    $last_error = error_get_last();
    if ($last_error['type'] === E_ERROR) {
        // fatal error
        $GLOBALS['log']->fatal("Nightly update fetch membership details job threw an exception: " . $last_error['message'] . " File: " . $last_error['file'] . " Line: " . $last_error['line']);
        log_integration_detail("Nighty update Fetch membership", "Error", "Fetch Membership details", "Null", "Null Response", "Getting null response from HAMBS for getMembership Request", "", "",  "ba_Batches", $batchBean->id);

        //	update_custom_logging($result,trim($outcome),$process_count,$unsuccessful_count,$warning_count,$custom_logging_id,$journal); 	
    }
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/CreateMembershipFileNightlyBatch.php

if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

array_push($job_strings, 'CreateMembershipFileNightlyBatch');


function CreateMembershipFileNightlyBatch()
{

	register_shutdown_function('fatalErrorShutdownHandlerforCreateMembershipFileNightlyBatch');
	require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

	// This is Multi Brand scenario

	$sql = "select parameter_value from cp_configuration_parameters where name='SearchMembershipAPI_SingleInstance'";
	$config_param_result = $GLOBALS['db']->query($sql);
	if ($config_param_result->num_rows == 0) {
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job cannot get config param SearchMembershipAPI_SingleInstance");
		return true;
	}

	$config_param = $config_param_result->fetch_assoc();

	$brandSql = "SELECT b.name,bc.brand_c,bc.file_import_directory_c,searchmembershipurl_c,basic_c, 
				 partyid_c,number_of_days_to_fetch_c,client_id_c,partyid_c,membershipgetbasic_c, getmembershipurl_c	
				from br_brand b INNER JOIN br_brand_cstm bc ON b.id = bc.id_c WHERE b.deleted = 0 ";
	$brandRes = $GLOBALS['db']->query($brandSql);

	if ($brandRes->num_rows == 0) {
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job cannot get Brand records");
		return true;
	}


	if (strtolower($config_param['parameter_value']) == "yes") {
		$loop_run_flag = 0;
		$final_membership_ids = array();
		while ($brandRow = $brandRes->fetch_assoc()) {
			if ($loop_run_flag == 0) {
				$loop_run_flag = 1;

				$post_parameters['membersJoinedWithinDays'] = $brandRow['number_of_days_to_fetch_c'];
				$newC = new CRMS_Hambs($brandRow['brand_c']);
				$search_details = $newC->searchMemberships(json_encode($post_parameters));
				if (empty($search_details)) {
					log_integration_detail("API-HAMBS", "Error", "searchMembership", "Null", "Null Response", "Getting null response from HAMBS for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");

					return true;
				}
				if (count($search_details['membershipIds']) == 0) {
					log_integration_detail("API-HAMBS", "Error", "searchMembership", "0", "0 ID", "No ID found for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");
					return true;
				}
				$lead_bean = BeanFactory::getBean("Leads");
				if (empty($lead_bean)) {
					$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot load Lead Bean");
					return true;
				}


				foreach ($search_details['membershipIds'] as $memberid) {

					$membership_details = $newC->getMembership($memberid);

					//$GLOBALS['log']->fatal("Posting membership respeee id is : ".$membership_details->GetMembershipResponseMessage->Membership->MembershipId);
					if (isset($membership_details['membership']['site']['siteCode'])) {
						$get_member_site_code = $membership_details['membership']['site']['siteCode'];
						$return_brand = getBrandforCreateMembershipFileNightlyBatch($lead_bean, $get_member_site_code);
						if (!empty($return_brand)) {
							$final_membership_ids[$return_brand][] = $memberid;
						} else {
							$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot get brand value membershiup id: $memberid which has site code configured as $get_member_site_code");
						}
					} else {
						$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot get site code value for membershiup id: $memberid");
					}
				}
			}

			/// common task for each brand.

			$filename = $brandRow['file_import_directory_c'] . "/" . $brandRow['brand_c'] . date("YmdHis") . ".csv";
			$file_content = "";
			foreach ($final_membership_ids[$brandRow['brand_c']] as $memberid) {
				$file_content .= $memberid . PHP_EOL;
			}
			if (!empty($file_content)) {
				file_put_contents($filename, $file_content);
			}
		}  // end of while loop




	} else {


		while ($brandRow = $brandRes->fetch_assoc()) {

			$post_parameters['membersJoinedWithinDays'] = $brandRow['number_of_days_to_fetch_c'];
			$newC = new CRMS_Hambs($brandRow['brand_c']);
			$search_details = $newC->searchMemberships(json_encode($post_parameters));
			$GLOBALS['log']->fatal("Response is " . json_encode($search_details));
			if (empty($search_details)) {
				log_integration_detail("API-HAMBS", "Error", "searchMembership", "Null", "Null Response", "Getting null response from HAMBS for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");

				return true;
			}
			if (count($search_details['membershipIds']) == 0) {
				log_integration_detail("API-HAMBS", "Error", "searchMembership", "0", "0 ID", "No ID found for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");
				continue;
			} else {
				$filename = $brandRow['file_import_directory_c'] . "/" . $brandRow['brand_c'] . date("YmdHis") . ".csv";
				$file_content = "";
				foreach ($search_details['membershipIds'] as $memberid) {
					$file_content .= $memberid . PHP_EOL;
				}
				if (!empty($file_content)) {
					file_put_contents($filename, $file_content);
				}
			}
		} //while

	}


	$GLOBALS['log']->fatal("Finished scheduled job 'CreateMembershipFileNightlyBatch'");
	return true;
}

function getBrandforCreateMembershipFileNightlyBatch($lead_bean, $search_site_code)
{

	foreach ($lead_bean->field_defs['site_selection_c']['visibility_grid']['values'] as $key => $val) {
		foreach ($val as $site) {
			if ($site == $search_site_code) {
				return $key;
			}
		}
	}

	return "";
}

function fatalErrorShutdownHandlerforCreateMembershipFileNightlyBatch()
{
	$last_error = error_get_last();
	if ($last_error['type'] === E_ERROR) {
		// fatal error
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job threw an exception: " . $last_error['message'] . " File: " . $last_error['file'] . " Line: " . $last_error['line']);
	}
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/Invalidate_Old_Quotes.php


    array_push($job_strings,'Invalidate_Old_Quotes');

    function Invalidate_Old_Quotes()
    {
		//register_shutdown_function('fatalErrorShutdownHandler_Invalidate_Old_Quotes');
		try
		{
			$GLOBALS['log']->fatal("Start of schedule job:  Invalidate_Old_Quotes job started at ".date('Y-m-d H:i:s'));
            global $db;
        
            //Check if Instance Running//
			$query_job_queue = "select count(*) as cnt from job_queue
								where
								deleted=0 and target='function::Invalidate_Old_Quotes'
								and status in('running')";
			$result_job_queue = $GLOBALS['db']->query($query_job_queue);
			$row_job_queue = $result_job_queue->fetch_assoc();
			if ($row_job_queue['cnt'] > 1) {
				$GLOBALS['log']->fatal("CRMS_Logging - Schedule job:  Invalidate_Old_Quotes aborted.  Another instance of Invalidate_Old_Quotes is currently running.");
				return true;
			}
			//Variables Declaration
			$quote_creation_date ='';
			$quote_effective_date ='';
			$SugarQuery = new SugarQuery();
			$SugarQuery->select(array('parameter_value','description'));
			$SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
			$SugarQuery->where()->equals('name','Invalidate_Old_Quotes');
			$rs_config = $SugarQuery->execute();
			//$GLOBALS['log']->fatal("Invalidate_Old_Quotes Config: " . json_encode($rs_config));
			
			foreach($rs_config as $result_one)
			{
				$description = $result_one['description'];
			}
			//Getting Configured Dates from Description JSON to Storing in Array
            // { "quote_creation_date":"02-03-2019", "quote_effective_date":"09-10-2022"}
			$description = json_decode($description, true);
			
			// Validation on the Parameter has been Set or empty
			if(isset($description['quote_creation_date'])){
				$qdate = $description['quote_creation_date'];
				$quote_creation_date = date('Y-m-d', strtotime($qdate));
				//$GLOBALS['log']->fatal("quote_creation_date: " . $description['quote_creation_date']." Converted Date:".$quote_creation_date );
			}
			if(isset($description['quote_effective_date'])){
				$edate = $description['quote_effective_date'];
				$quote_effective_date = date('Y-m-d', strtotime($edate));
				//$GLOBALS['log']->fatal("quote_effective_date".$description['quote_effective_date']." Converted Date:".$quote_effective_date);
			}
			
			if(isset($quote_creation_date) and isset($quote_effective_date))
			{
                /*
                    1.	For the main brand and YDR2 brand, we want to invalidate all quotes on leads with any status other than "converted to membership." 
                    2.	For the main brand and YDR2 brand, for leads with the status "converted to membership" in these brands, we want to invalidate all quotes except for those with a "used" status. "Used" quotes should remain unchanged, so that we know that was the quote used when converted to membership.
                    3.	For leads in the LEC brand, we want to invalidate all quotes regardless of the lead's status.
                */
				$bean_count=0;
                $success_count=0;
                $failure_count=0;
				$query_job = "SELECT rq.id from rq_rate_quote rq
                                inner join rq_rate_quote_cstm rqc on rq.id =rqc.id_c and rq.deleted = 0
                                inner join leads_rq_rate_quote_1_c lrq on lrq.leads_rq_rate_quote_1rq_rate_quote_idb = rq.id and lrq.deleted = 0
                                inner join leads l on l.id = lrq.leads_rq_rate_quote_1leads_ida and l.deleted = 0
                                inner join leads_cstm lc on lc.id_c = l.id
                                where ( lc.brand_select_c = 'LEC'
                                    or ( lc.brand_select_c in ('Main','YDR2') and not(l.status = 'ConvertedToMembership' and rqc.status_c = 'Used'))
                                )
                                and (rq.date_entered <'".$quote_creation_date."' OR rqc.effective_date_c <'".$quote_effective_date."') and rqc.status_c!='Invalid'
                                order by rq.date_entered asc limit 2000;";
                $result_job = $GLOBALS['db']->query($query_job);
				//$GLOBALS['log']->fatal("Invalidate_Old_Quotes - Query: " . $query_job);
				//$GLOBALS['log']->fatal("Rate Query Count: " . count($result_job));
				if ($result_job->num_rows > 0){
					while($row = $GLOBALS['db']->fetchByAssoc($result_job) )
					{
						$RQBean = BeanFactory::getBean("RQ_Rate_Quote", $row['id']);
						$status = $RQBean->status_c;
						//$lead_id = $RQBean->leads_rq_rate_quote_1leads_ida;
						$lead_bean=BeanFactory::retrieveBean('Leads' , $RQBean->leads_rq_rate_quote_1leads_ida);
						$lead_status =$lead_bean->status ?? '';
						//$GLOBALS['log']->fatal("Invalidate_Old_Quotes - Rate Quote ID: " . $row['id']." Status: ".$status." Lead Status: ".$lead_status);

                        // Rate Quote Save logic hook doing this check - will block save Rate Quote when dont have Lead, so doing this check here
                        if(!empty($lead_bean))
						{
                            $RQBean->status_c = 'Invalid';
                            $RQBean->save();
                            $success_count++;
                            //$GLOBALS['log']->fatal("Invalidate_Old_Quotes (Updated to Invalid) - SuccessCnt #".$success_count." Rate Quote ID: " . $row['id']." Old RQ_Status: ".$status." Lead_Status: ".$lead_status);
						} else {
                            $failure_count++;
                            //$GLOBALS['log']->fatal("Invalidate_Old_Quotes (Lead not found) - FailureCnt #".$failure_count." Rate Quote ID: " . $row['id']." Old RQ_Status: ".$status);
                        }
                        $bean_count++;						
					}
				}
                $GLOBALS['log']->fatal("Invalidate_Old_Quotes - Total Rate Quotes Processed: " . $bean_count." SuccessCnt #".$success_count." FailureCnt #".$failure_count);

			}
			
		}
		catch (Throwable $e) 
		{
			$msg = "CRMS Error - Process Invalidate Old Quotes job threw an exception (outer catch): ".$e->getMessage(). ". File: ".$e->getFile()." on line ".$e->getLine();
			$GLOBALS['log']->fatal($msg);	
		
		}
		$GLOBALS['log']->fatal("CRMS Logging - Scheduled job Process Invalidate Old Quotes - Finished at ".date('Y-m-d H:i:s'));
		return true;
    }
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/update_life_leads_consent_days_left_CRMS.php


// CRM Strategy P/L
// Performs a beean save on payment methods of type card where the credit card is due to expire within x days.
// This allows workflow to check expiry date and notify customer as per current business policy.

array_push($job_strings, 'update_life_leads_consent_days_left_CRMS');


function update_life_leads_consent_days_left_CRMS()
{

	try
	{
		$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Starting.");
		global $db;

		// Check if another instance of this job is already running.

		$query_job_queue =  "select count(*) as c from job_queue where target = 'function::update_life_leads_consent_days_left_CRMS' 
							and deleted = 0 and status in ('running','queued')";							
		$result_job_queue = $db->query($query_job_queue);		
		$row_job_queue = $result_job_queue->fetch_assoc();	
		if ($row_job_queue['c'] > 1 ) {	
			$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Aborted. Another instance of this job is still running.");
			return true;	
		}

		//Get Life Leads where Consent Expiry Date is today or in future.

		$query_lifeLeads =  
			"select ll.id from ll_life_lead ll inner join ll_life_lead_cstm	llc on ll.id = llc.id_c and ll.deleted = 0 
			 where consent_expires_c is not null and consent_expires_c >= curdate()";		
		$result_lifeLeads = $db->query($query_lifeLeads);
					
		$process_count = 0;
		$unsuccessful_count = 0;

		while ($row_lifeLeads = $result_lifeLeads->fetch_assoc())
		{						
			try
			{	
				$GLOBALS['timedate']->clearCache();  	// Sugar Job Queue uses this object to get time but it is cached at the job start time, call clearCache() to reset it to current time 
														// so the job queue entries created by triggered workflows are queued in real time order.
				$process_count++;			
				$lifeLeadsBean = BeanFactory::getBean('LL_Life_Lead', $row_lifeLeads['id']);
				if(empty($lifeLeadsBean->id)){
					$msg = "Could not find Life Lead with id: ".$row_lifeLeads['id'].".";
					$unsuccessful_count++;
				} else {
					$lifeLeadsBean->save();
				}

				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');  // Clear workflow tracking to ensure workflows can fire on every payment touched.
			}
			catch (Throwable $e) 
			{
				$msg = "CRMS Error - update_life_leads_consent_days_left_CRMS job threw an exception (inner catch): ".$e->getMessage(). ". File: ".$e->getFile(). 
						" on line ".$e->getLine()." while processing bean id: ".$row_lifeLeads['id'];
				$GLOBALS['log']->fatal($msg);	
				$unsuccessful_count++;
			}							
		}	

		
		$jobLog = "Processed: $process_count, Failed: $unsuccessful_count";
	

	}
	catch (Throwable $e) 
	{
		$msg = "CRMS Error - update_life_leads_consent_days_left_CRMS job threw an exception (outer catch): ".$e->getMessage(). ". File: ".$e->getFile(). 
				" on line ".$e->getLine();
		$GLOBALS['log']->fatal($msg);	
	}
	$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Finished. $jobLog");
	return true;
}


?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/MarketoSchedulers.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$job_strings[] = 'marketoSync';
$job_strings[] = 'marketoActivityLogSync';
$job_strings[] = 'marketoPurgeOldJobs';

function marketoSync()
{
    require_once('include/externalAPI/Marketo/MarketoFactory.php');
    require_once('include/SugarQueue/jobs/SugarJobUpdateMarketo.php');

    if (MarketoFactory::getInstance(false)->isEnabled()) {
        try {
            $marketo = MarketoFactory::getInstance(true);

            try {
                $sugarJobUpdateMarketo = new SugarJobUpdateMarketo();
                $sugarJobUpdateMarketo->setJob(null);
                $sugarJobUpdateMarketo->run(null);
            } catch (Exception $e) {

            }

            $marketo->addMarketoUpdateScheduler();
            $marketo->pollMarketoForLeadChanges();
        } catch (Exception $e) {
            $GLOBALS['log']->fatal($e->getMessage());
        }
    }

    return true;
}


function marketoActivityLogSync()
{
    require_once('include/externalAPI/Marketo/MarketoFactory.php');
    if (MarketoFactory::getInstance(false)->isEnabled()) {
        try {
            $marketo = MarketoFactory::getInstance(true);
            $marketo->pollMarketoForLeadActivityChanges();
        } catch (Exception $e) {
            $GLOBALS['log']->fatal($e->getMessage());
        }
    }

    return true;
}

/**
 * Job for prune old deleted records from marketo queue table.
 *
 * @param \SchedulersJob $job
 *
 * @return bool
 */
function marketoPurgeOldJobs(\SchedulersJob $job)
{
    require_once 'include/SugarQueue/jobs/SugarJobPurgeOldMarketoJobs.php';
    try {
        $sugarJob = new SugarJobPurgeOldMarketoJobs();
        $sugarJob->setJob($job);
        $sugarJob->run(null);
    } catch (Exception $e) {
        $GLOBALS['log']->fatal($e->getMessage());
    }

    return true;
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/process_bounced_orphan_lead_emails.php

/**
 * SR/39760-Bounce back Email Handling Process
 */

use Sugarcrm\Sugarcrm\Security\Validator\Constraints\Guid;

array_push($job_strings, 'process_bounced_orphan_lead_emails');
function process_bounced_orphan_lead_emails()
{
    global $db;
    try {
        /*
         *  Get all the emails bounced back and process with empty parent.
         */
        $emails_to_process = "select id, name from emails where (parent_id is null or parent_id='') and ( name like '%Undeliver%' or name like '%Undeliverable%' or name like '%be delivered%' or name like '%been delivered%' or name like '%Delivery Status Notification%')";
        $response = $db->query($emails_to_process);
        while ($row = $db->fetchRow($response)) {
            $sql = "SELECT description AS eml_id FROM emails_text where email_id = '" . $row['id'] . "'";
            if ($row_note = $db->fetchOne($sql)) {
                $emailAddress = null;
                $string = json_encode($row_note['eml_id']);
                /**
                 * Four types of emails are being handled so far:
                 * 1- SN1NAM01FT059.mail.protection.outlook.com rejected your message to the following email addresses: Test 123 (test@123.com)
                 * 2- Delivery has failed to these recipients or groups: Test 123 (test@123.com)
                 * 3- The message you sent to test@123.com couldn't be delivered  
                 * 4- Your message to test@123.com couldn't be delivered.
                 */
                // Match email address using preg_match

                $emailAddress = extractEmailAddresses($string);
                $email_subject = $row['name'];
                if (!empty($emailAddress)) {
                    //Fetching lead detail linked to that email
                    $lead_query = 'SELECT 
                                        email_addr_bean_rel.bean_id as "lead_id" , leads.assigned_user_id as "lead_assignee"
                                    FROM
                                        email_addr_bean_rel
                                            INNER JOIN
                                        email_addresses ON email_addr_bean_rel.email_address_id = email_addresses.id
                                        inner join leads on email_addr_bean_rel.bean_id=leads.id
                                    WHERE
                                        email_addr_bean_rel.bean_module = "Leads"
                                            AND email_addresses.email_address = "' . trim($emailAddress) . '"
                                            AND email_addr_bean_rel.deleted = 0
                                            AND email_addresses.deleted = 0
                                    ORDER BY leads.date_modified DESC';

                    if ($lead_info = $db->fetchOne($lead_query)) {
                        // Updating  parent_id and assignee on email if its relevent to lead.
                        $lead_assignee = findAssignee($lead_info['lead_id'],$email_subject,$lead_info['lead_assignee']);
                        $email_update_query = 'UPDATE emails 
                                                SET 
                                                    parent_id = "' . $lead_info['lead_id'] . '",
                                                    parent_type = "Leads",
                                                    assigned_user_id = "' . $lead_assignee . '"
                                                WHERE
                                                    id = "' . $row['id'] . '"';                              
                        $db->query($email_update_query);
                        $random_id = create_guid();
                        $db->query("Replace into emails_beans(id,email_id,bean_id,bean_module,date_modified,deleted) VALUES ('".$random_id."','". $row['id']."','".$lead_info['lead_id']."','Leads',now(),0)");
                    }
                }
            }
        }
        return true;
    } catch (Exception $e) {
        $GLOBALS['log']->fatal('Error while running scheduler :: process_bounced_orphan_lead_emails:: ' . $e->getTraceAsString());
        return false;
    }
}

function extractEmailAddresses($string)
{
    $emailAddress = null;
    $string = str_replace('<br \/>', '', $string);
    $string = str_replace('\r\n' , '', $string);
    $string = str_replace('\n' , ' ', $string);
    // Define patterns to match different email-related phrases
    $patterns = array(
        '/\(([^()]+@[^()]+)\)/', // Match email addresses within parentheses
        '/rejected your message to the following email addresses:\s*([^()]+@[^()]+)/', // Match email addresses after specific phrase
        '/Delivery has failed to these recipients or groups:\s*([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+)/', // General pattern to match email addresses with a domain
        '/The following recipient\(s\) could not be reached:\s*([^<>\s]+)/',
        '/The message you sent to\s*([^@]+@[^ ]+)\s*couldn\'t be delivered/', // Match email addresses after specific phrase
        '/The message you sent to\s*([^@]+@[^ ]+)\s*hasn\'t been delivered/', // Match email addresses after specific phrase
        '/Your message to\s*([^@]+@[^ ]+)\s*couldn\'t be delivered/', // Match email addresses after specific phrase
        '/error occurred while trying to deliver the mail to the following recipients:\s*([^()]+@[^()]+)/',
        '/Delivery has failed to these recipients or groups:\s*([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+)/', // General pattern to match email addresses with a domain  
    );

    // Loop through each pattern and attempt to extract email addresses
    foreach ($patterns as $pattern) {
        preg_match($pattern, $string, $matches);
        if (!empty($matches[1])) {
            $emailAddress = filter_var($matches[1], FILTER_SANITIZE_EMAIL);
        }
    }
    return $emailAddress; // Return null if no email address is found
}

function findAssignee($lead_id, $email_subject, $lead_assignee)
{
    global $db;
    $assignee = null;
    // Find matching email using subject line
    $query =  'SELECT 
                    created_by as lead_assignee
                FROM
                    emails
                WHERE
                        deleted = 0 
                        AND TRIM("' . $email_subject . '") LIKE CONCAT("%", TRIM(name), "%")
                        AND parent_id = "' . $lead_id . '"
                        AND parent_type = "Leads"
                        AND TRIM(name) NOT LIKE "%Undeliver%"
                        AND TRIM(name) NOT LIKE "%be delivered%"
                        AND TRIM(name) NOT LIKE "%been delivered%"
                        AND TRIM(name) NOT LIKE "%Delivery Status Notification%"
                ORDER BY date_entered DESC
                LIMIT 0 , 1 ' ;
    $result = $db->query($query);
    while ($row = $db->fetchByAssoc($result)) {
        $assignee  = $row['lead_assignee'];
    }
    if ($assignee == null) {
        //Find the latest email related to lead
        $query =    "SELECT 
                        created_by as lead_assignee
                    FROM
                        emails
                    WHERE
                        deleted = 0 AND parent_id = '" . $lead_id . "'
                            AND parent_type = 'Leads'
                    ORDER BY date_entered DESC
                    LIMIT 0 , 1 ";
        $result = $db->query($query);
        while ($row = $db->fetchByAssoc($result)) {
            $assignee  = $row['lead_assignee'];
        }
    }
    if ($assignee == null) {
        //assignee leads assignee to email if above options doesnot work
        $assignee = $lead_assignee;
    }
    return $assignee;
}
?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/change_crn_process.php

require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

array_push($job_strings, 'change_crn_process');

function change_crn_process()
{
	$GLOBALS['log']->fatal("In CRN Schedule  Process");
	$sql = "SELECT 
			A.id
		FROM
			leads A
				LEFT JOIN
			leads_cstm B ON A.id = B.id_c
				LEFT JOIN
			mem_membership_leads_c C ON C.mem_membership_leadsleads_idb = A.id
				AND C.deleted = 0
				LEFT JOIN
			mem_membership D ON D.id = C.mem_membership_leadsmem_membership_ida
				AND D.deleted = 0
		WHERE
			A.deleted = 0
				AND A.status = 'ConvertedToMembership'
				AND B.membernumber_c IS NOT NULL
				AND B.membernumber_c != ''
				AND (D.id IS NULL OR D.id = '')
				limit 0 , 100 ";

	$lead_result = $GLOBALS['db']->query($sql);
	$GLOBALS['log']->fatal("Sql is " . $sql . " and number of rows is " . mysqli_num_rows($lead_result));

	if (mysqli_num_rows($lead_result) > 0) {
		while ($row = $lead_result->fetch_assoc()) {
			try {
				$GLOBALS['log']->fatal("in while loop " .  json_encode($row));
				$lead_bean = "";
				$lead_bean = BeanFactory::retrieveBean("Leads", $row['id']);
				$GLOBALS['log']->fatal($lead_bean->id . " lead : start");
				if (!empty($lead_bean)) {
					$GLOBALS['log']->fatal("in while loop, Got lead bean  " .  $lead_bean->id);
					$res = remainingLeadConversionProcess($lead_bean);
					if ($res["status"] == 'Ok') {
						$GLOBALS['log']->fatal($lead_bean->id . " lead : processed");
					}
				}
			} catch (Exception $e) {
				$GLOBALS['log']->fatal("Error while running job change_crn_process for bean :" . $lead_bean->id, $e->getMessage(), $e->getTraceAsString());
			}
		}
	}

	return true;
}

function remainingLeadConversionProcess($lead_bean)
{
	$function_response["status"] = "Error";
	global $db, $current_user;
	$brand_select = $lead_bean->brand_select_c;
	$member_id = $lead_bean->membernumber_c;
	$sql = "select nab_client_id_c, nab_xml_url_c, nab_client_pwd_c,membershipidlength_c,membershipidrangecode_c  from br_brand A, br_brand_cstm B
							where A.id=B.id_c and B.brand_c='$brand_select' Limit 1";
	$result_nab = $GLOBALS['db']->query($sql);

	$row_nab = $result_nab->fetch_assoc();

	$set_url = array();
	$set_url['NAB_XML_URL'] = $row_nab['nab_xml_url_c'];
	$set_url['NAB_CLIENT_ID'] = $row_nab['nab_client_id_c'];
	$set_url['NAB_CLIENT_PWD'] = $row_nab['nab_client_pwd_c'];
	$set_url['MembershipIDLength'] = $row_nab['membershipidlength_c'];
	$set_url['MembershipIDRangeCode'] = $row_nab['membershipidrangecode_c'];
	$newC = new CRMS_Hambs($brand_select);
	$membership_details = $newC->getMembership($member_id);
	$GLOBALS['log']->fatal("Get membership response " . json_encode($membership_details, 1));
	/// if add membership is successful
	if (!empty($membership_details) && !empty($membership_details['membership'])) {
		if ($membership_details['membership']['membershipId'] != null or !empty($membership_details['membership']['membershipId'])) {
			///common update
			$membershipbean = BeanFactory::newBean('mem_Membership');
			$lead_bean->status = 'ConvertedToMembership';
			$lead_bean->membership_converted_c = 1;

			$query = 'SELECT parameter_value FROM cp_configuration_parameters WHERE name = "App Support Staff" AND deleted = 0';
			$teamName = $GLOBALS['db']->getOne($query);
			$query = new SugarQuery();
			$query->from(BeanFactory::newBean('Teams'), ['alias' => 't']);
			$query->joinTable('team_memberships', ['alias' => 'tm'])->on()->equalsField("t.id", "tm.team_id");
			$query->select(array('tm.user_id'));
			$query->where()->equals('t.name', $teamName)->equals('t.deleted', 0)->equals('tm.deleted', 0);
			$result = $query->execute();
			$usersIds = array_column($result, 'user_id');
			if (!in_array($current_user->id, $usersIds)) {
				// $lead_bean->user_id_c = $current_user->id;
				$GLOBALS['log']->fatal(" Sold By was blank, so applying assigned user ID - " .  $current_user->id);
			}

			if ($lead_bean->lead_source == "Web Application") {
				// $lead_bean->user_id_c = $lead_bean->assigned_user_id;
				$GLOBALS['log']->fatal(" User was created from Web application so applying assigned to -> sold by " . $lead_bean->assigned_user_id);
			}
			$GLOBALS['log']->fatal(" Sold By IS FINALLY SET AS - " .  $lead_bean->user_id_c);
			$lead_bean->mem_membership_leads_name = $membership_details['membership']['membershipId'];
			$lead_bean->membernumber_c = $membership_details['membership']['membershipId'];
			$lead_bean->membership_creation_datetime_c = gmdate("Y-m-d hh:mi:ss");

			$membershipbean->membership_id = $membership_details['membership']['membershipId'];
			$membershipbean->cover_status = "Active";
			$membershipbean->effective_date =   $lead_bean->join_date_c;
			$membershipbean->join_date =  $lead_bean->join_date_c;
			$membershipbean->membership_frequency =  $lead_bean->frequency_c;
			$membershipbean->membership_id_range_code = $set_url['MembershipIDRangeCode'];
			$membershipbean->product_rate_code_c = $lead_bean->product_rate_code_c;
			$membershipbean->product_rate_code_desc_c = $lead_bean->product_rate_code_desc_c;
			$membershipbean->brand_select_c = $lead_bean->brand_select_c;

			//CRM_KUNAL STARTS -- Changes to add the rebate fields filled from Leads on conversion to membership

			$membershipbean->home_address_street_c = $lead_bean->primary_address_street;
			$membershipbean->home_address_city_c = $lead_bean->primary_address_city;
			$membershipbean->home_address_postalcode_c = $lead_bean->primary_address_postalcode;
			$membershipbean->home_address_state_c = $lead_bean->primary_address_state;

			$membershipbean->postal_address_street_c = $lead_bean->alt_address_street;
			$membershipbean->postal_address_city_c = $lead_bean->alt_address_city;
			$membershipbean->postal_address_postalcode_c = $lead_bean->alt_address_postalcode;
			$membershipbean->postal_address_state_c = $lead_bean->alt_address_state;

			$membershipbean->mobile_phone_c = $lead_bean->phone_mobile;
			$membershipbean->office_phone_c = $lead_bean->phone_work;

			$membershipbean->send_visa_sms_c = $lead_bean->send_vis_sms_c;

			$membershipbean->medicare_card_type_c = $lead_bean->medicare_card_type_c;
			$membershipbean->medicare_expiry_day_c = $lead_bean->medicare_expiry_day_c;

			$membershipbean->medicare_card_number_c = $lead_bean->medicarecardnumber_c;
			$membershipbean->medicarecard_expiry_month_c = $lead_bean->medicarecardexpirymonth_c;
			$membershipbean->medicarecard_expiry_year_c = $lead_bean->medicarecardexpiryyear_c;

			$membershipbean->address_effective_date_c =  $lead_bean->join_date_c;

			//CRM_KUNAL ENDS
			if ($lead_bean->is_rebate_applicant_c == "yes") {
				$membershipbean->flg_trigger_rebate_c = 1;
				$membershipbean->flg_rebate_process_status_c = 'Pending';
			}

			///end of common update


			//update lead record values if membership is created
			if (!empty($membership_details['membership']['membershipId'])) {
				$membershipbean->cover_status = $membership_details['membership']['healthCover']['coverStatus'];
				$membershipbean->effective_date =  $membership_details['membership']['healthCover']['effectiveDate'];
				$membershipbean->join_date = $membership_details['membership']['healthCover']['joinDate'];
				$membershipbean->due_date = $membership_details['membership']['contribution']['dueDate'];
				$membershipbean->membership_frequency = $membership_details['membership']['contribution']['frequency'];
				$membershipbean->product_rate_code_c =  $membership_details['membership']['healthCover']['rateCode'];
				$membershipbean->paid_to_date = $membership_details['membership']['contribution']['paidToDate'];
				// Vikram Check below is it special condition i.e. when credit card ?
			} else {
				$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process::addMembership", "Canno getMember after creation", $function_response["error_msg"], $function_response["error_msg"], json_encode($member_id), json_encode($membership_details), "Leads", $lead_bean->id);
			}

			$membershipbean->save();
			$lead_bean->mem_membership_leadsmem_membership_ida =  $membershipbean->id;

			if (!empty($lead_bean->temp_crn_number_c) && empty($lead_bean->crn_number_c) && $lead_bean->debit_account_type_c == 'Credit Card') {

				///start of credit card block
				$temp_final_crn = getCRN($lead_bean->membernumber_c, $set_url['MembershipIDLength']);

				$current_timestamp = gmdate('YmdHis') . '000' . '+600';
				$message_id = uniqid("", true);

				$arguments = '<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id . '</messageID> <messageTimestamp>' . $current_timestamp . '</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>' . $set_url['NAB_CLIENT_ID'] . '</merchantID> <password>' . $set_url['NAB_CLIENT_PWD'] . '</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>editcrn</actionType> <periodicType>5</periodicType> <crn>' . $lead_bean->temp_crn_number_c . '</crn> <newcrn>' . $temp_final_crn . '</newcrn></PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
				$curl_request = curl_init($set_url['NAB_XML_URL']);
				$returnHeaders = false;
				curl_setopt($curl_request, CURLOPT_POST, 1);
				//curl_setopt($curl_request, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
				curl_setopt($curl_request, CURLOPT_HTTPHEADER, array('Content-type: application/xml', 'Content-length: ' . strlen($arguments)));
				curl_setopt($curl_request, CURLOPT_SSL_VERIFYPEER, 0);
				curl_setopt($curl_request, CURLOPT_SSL_VERIFYHOST, 0);
				curl_setopt($curl_request, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl_request, CURLOPT_FOLLOWLOCATION, 0);
				curl_setopt($curl_request, CURLOPT_POSTFIELDS, $arguments);
				$result = curl_exec($curl_request);
				curl_close($curl_request);

				if ($result == "") {
					$GLOBALS['log']->fatal("Not Getting any response from NAB against Fingerprint API :" . $lead_bean->id);

					$GLOBALS['log']->fatal("API-NAB", "Error", "change_crn_process: addMembership", "Null", "Null response from NAB", "Null response from NAB", $arguments, $result, "Leads", $lead_bean->id);
				} else {
					$xml = simplexml_load_string($result); ///or die("Error: Cannot create object");

					if ($xml->Periodic->PeriodicList->PeriodicItem->responseCode == "00" && $xml->Periodic->PeriodicList->PeriodicItem->successful == "yes") {
						$lead_bean->crn_number_c = $temp_final_crn;
					} else {

						$GLOBALS['log']->fatal("Get Eror Resoponse Against editing CRN :" . $lead_bean->id);
						$GLOBALS['log']->fatal("API-NAB", "Error", "change_crn_process : addMembership", $xml->Periodic->PeriodicList->PeriodicItem->responseCode, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $arguments, $result, "Leads", $lead_bean->id);
					}
				}
			} ///end of credit card block


			$lead_bean->save();

			$membershipbean->load_relationship('mem_membership_contacts');

			//adding relationships from leads to membership
			$sql = "select * from   leads_contacts_1_c lc  where lc.leads_contacts_1leads_ida ='" . $lead_bean->id . "' and deleted = 0";
			$relatedContactsResult = $db->query($sql);

			while ($relatedContactsResultRow =  $relatedContactsResult->fetch_assoc()) {
				$membershipbean->mem_membership_contacts->add($relatedContactsResultRow['leads_contacts_1contacts_idb']);

				//CRM_KUNAL STARTS
				$membershipPerson = $membership_details['membership']['membershipPersons'];

				foreach ($membershipPerson as $memPerson) {
					$personBean = BeanFactory::retrieveBean('Contacts', $relatedContactsResultRow['leads_contacts_1contacts_idb']);

					if (
						$personBean->first_name == $memPerson['person']['givenName']
						and $personBean->last_name == $memPerson['person']['surname']
					) {

						$personBean->hambs_person_id_c = $memPerson['person']['personId'];
						$personBean->save();
					}
				}
				//CRM_KUNAL ENDS
			}

			$membershipbean->save();
			$function_response["status"] = "Ok";
			$function_response["success_msg"] = "The membership has been created with ID:" . $membership_details['membership']['membershipId'];
			if (empty($membership_details)) {
				$function_response["success_msg"] = $function_response["success_msg"] . ". However, cannot retrieve membership detail from HAMBS. Please check on HAMBS to make sure member has been created successully";
			}

			return $function_response;
		} // end of /// if addmembership return non null response 
		else  //// addmembership throw error
		{
			$error_msg = "error: ";
			$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process: addMembership", 'CRMS Error', $error_msg, $error_msg, json_encode($membership_details), json_encode($membership_details), "Leads", $lead_bean->id);
			return $function_response;
		}   /// end of addmembership throw error
	} else {
		$error_msg = "error: ";
		$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process: addMembership", 'CRMS Error', $error_msg, $error_msg, json_encode($membership_details), json_encode($membership_details), "Leads", $lead_bean->id);
		return $function_response;
	}
}

function getCRN($memberid, $length)
{
	$memberid = $memberid . calculate_luhn($memberid);

	if ($length > strlen($memberid)) {
		return str_pad($memberid, $length, "0", STR_PAD_LEFT);
	} else {
		return $memberid;
	}
}

function calculate_luhn($card_number)
{
	$digits = str_split($card_number);
	$n = count($digits);
	$sum = 0;
	$dbl = true;
	for ($i = $n - 1; $i >= 0; $i--) {
		$digit = $digits[$i];
		if ($dbl) {
			$digit = $digit * 2;
			if ($digit >= 10) $digit -= 9;
		}
		$dbl = !$dbl;
		$sum += $digit;
	}

	$sum = $sum * 9;
	return (int)substr($sum, -1, 1);
}

?>
<?php
// Merged from custom/Extension/modules/Schedulers/Ext/ScheduledTasks/UpdateAndDeleteLeadViaImport.php


if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

array_push($job_strings, 'UpdateAndDeleteLeadViaImport');

function UpdateAndDeleteLeadViaImport()
{
    $GLOBALS['log']->fatal("In CRN Schedule ImportLeadsScheduler");

    $filepathSql = "SELECT parameter_value FROM cp_configuration_parameters WHERE name = 'Update & Delete Leads via Import - File Path' AND deleted = 0";
    $filepathRes = $GLOBALS['db']->query($filepathSql);

    if ($filepathRes->num_rows > 0) {
        $filepathRow = $GLOBALS['db']->fetchByAssoc($filepathRes);
        if (!empty($filepathRow['parameter_value'])) {
            $filepath = $filepathRow['parameter_value'];
            $pathinfo = pathinfo($filepath);
            $GLOBALS['log']->fatal($filepath, 'path Reading CSV');

            if (file_exists($filepath) && $pathinfo['extension'] == "csv") {
                $content = file_get_contents($filepath);
                $uids = [];

                foreach (csv_content_parser($content) as $fields) {
                    if (!empty($fields[1]) && trim($fields[1], '\"') !== 'UID') {
                        $uid = trim($fields[1], '\"');
                        if (!in_array($uid, $uids)) {
                            $uids[] = $uid;
                        }
                    }
                }

                $GLOBALS['log']->fatal("Total UIDs found: " . count($uids));

                // Process in chunks of 100
                $chunks = array_chunk($uids, 100);
                foreach ($chunks as $chunkIndex => $chunk) {
                    $GLOBALS['log']->fatal("Processing chunk " . ($chunkIndex + 1));
                    foreach ($chunk as $UID) {
                        $get_lead_sql = "SELECT * FROM leads INNER JOIN leads_cstm ON id = id_c WHERE deleted = 0 AND uid_c = '$UID' ORDER BY date_entered ASC";
                        $get_lead_sql_result = $GLOBALS['db']->query($get_lead_sql);
                        $GLOBALS['log']->fatal($get_lead_sql);

                        $count = 0;
                        $parent_lead = null;

                        while ($row = $GLOBALS['db']->fetchByAssoc($get_lead_sql_result)) {
                            $count++;
                            if ($count == 1) {
                                $parent_lead = BeanFactory::getBean('Leads', $row['id']);
                                continue;
                            }

                            $copy_from_lead = BeanFactory::getBean('Leads', $row['id']);
                            foreach (array_keys($row) as $field) {
                                if (!empty($copy_from_lead->{$field}) && !in_array($field, ['id', 'id_c', 'deleted', 'date_entered', 'date_modified', 'modified_user_id', 'created_by'])) {
                                    $parent_lead->{$field} = $copy_from_lead->{$field};
                                }
                            }

                            $parent_lead->lead_copied_from_c = $copy_from_lead->id;
                            
                            // Set flag to prevent logic hooks from running during merge
                            $parent_lead->from_merged_bean = 100;
                            $parent_lead->save();
                            transferLinkedRecords($copy_from_lead, $parent_lead);
                            $copy_from_lead->deleted = 1;
                            // Set flag to prevent logic hooks from running during deletion
                            $copy_from_lead->from_merged_bean = 100;
                            $copy_from_lead->save();

                            $GLOBALS['db']->query("UPDATE leads_contacts_1_c SET deleted = 1 WHERE leads_contacts_1leads_ida = '{$copy_from_lead->id}'");
                            $GLOBALS['db']->query("UPDATE contacts
                                INNER JOIN leads_contacts_1_c ON contacts.id = leads_contacts_1_c.leads_contacts_1contacts_idb 
                                SET contacts.deleted = 0
                                WHERE leads_contacts_1_c.leads_contacts_1leads_ida = '{$copy_from_lead->id}'");
                        }
                    }
                }
            }
        }
    }

    return true;
}


function transferLinkedRecords($copied_from_lead, $parent_lead)
{
    // Define relationship table mappings for direct database updates
    $relationship_tables = [
        'calls' => [
            'table' => 'calls',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'tasks' => [
            'table' => 'tasks',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'notes' => [
            'table' => 'notes',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'emails' => [
            'table' => 'emails',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'leads_contacts_1' => [
            'table' => 'leads_contacts_1_c',
            'parent_id_field' => 'leads_contacts_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ],
        'leads_crd_cardtoken_1' => [
            'table' => 'leads_crd_cardtoken_1_c',
            'parent_id_field' => 'leads_crd_cardtoken_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ],
        'leads_rq_rate_quote_1' => [
            'table' => 'leads_rq_rate_quote_1_c',
            'parent_id_field' => 'leads_rq_rate_quote_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ]
    ];

    $GLOBALS['log']->fatal("Starting relationship transfer from Lead ID: {$copied_from_lead->id} to Lead ID: {$parent_lead->id}");

    foreach ($relationship_tables as $rel_name => $rel_config) {
        try {
            $table = $rel_config['table'];
            $parent_id_field = $rel_config['parent_id_field'];
            $parent_type_field = $rel_config['parent_type_field'];
            $parent_type_value = $rel_config['parent_type_value'];

            // Build the SQL update query
            if ($parent_type_field) {
                // For tables with parent_type field (calls, tasks, notes, emails)
                $update_sql = "UPDATE {$table} SET {$parent_id_field} = '{$parent_lead->id}' 
                              WHERE {$parent_id_field} = '{$copied_from_lead->id}' 
                              AND {$parent_type_field} = '{$parent_type_value}' 
                              AND deleted = 0";
            } else {
                // For relationship tables without parent_type field
                $update_sql = "UPDATE {$table} SET {$parent_id_field} = '{$parent_lead->id}' 
                              WHERE {$parent_id_field} = '{$copied_from_lead->id}' 
                              AND deleted = 0";
            }

            $GLOBALS['log']->fatal("Executing SQL for {$rel_name}: {$update_sql}");
            $result = $GLOBALS['db']->query($update_sql);
            
            if ($result) {
                $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
                $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} records for relationship: {$rel_name}");
            } else {
                $GLOBALS['log']->fatal("Failed to transfer records for relationship: {$rel_name}");
            }

        } catch (Exception $e) {
            $GLOBALS['log']->fatal("Error transferring relationship {$rel_name}: " . $e->getMessage());
        }
    }

    // Handle campaigns relationship separately (many-to-many)
    try {
        $campaign_sql = "UPDATE campaigns_leads SET lead_id = '{$parent_lead->id}' 
                        WHERE lead_id = '{$copied_from_lead->id}' 
                        AND deleted = 0";
        $GLOBALS['log']->fatal("Executing campaign transfer SQL: {$campaign_sql}");
        $result = $GLOBALS['db']->query($campaign_sql);
        
        if ($result) {
            $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
            $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} campaign relationships");
        }
    } catch (Exception $e) {
        $GLOBALS['log']->fatal("Error transferring campaign relationships: " . $e->getMessage());
    }

    // Handle activity_logs if it exists (check table structure first)
    try {
        $activity_log_sql = "UPDATE activity_logs SET parent_id = '{$parent_lead->id}' 
                           WHERE parent_id = '{$copied_from_lead->id}' 
                           AND parent_type = 'Leads' 
                           AND deleted = 0";
        $GLOBALS['log']->fatal("Executing activity log transfer SQL: {$activity_log_sql}");
        $result = $GLOBALS['db']->query($activity_log_sql);
        
        if ($result) {
            $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
            $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} activity log records");
        }
    } catch (Exception $e) {
        $GLOBALS['log']->fatal("Error transferring activity logs (table may not exist): " . $e->getMessage());
    }

    $GLOBALS['log']->fatal("Completed relationship transfer from Lead ID: {$copied_from_lead->id} to Lead ID: {$parent_lead->id}");
}

?>
