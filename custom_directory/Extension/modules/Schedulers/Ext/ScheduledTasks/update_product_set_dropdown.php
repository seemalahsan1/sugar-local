<?php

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