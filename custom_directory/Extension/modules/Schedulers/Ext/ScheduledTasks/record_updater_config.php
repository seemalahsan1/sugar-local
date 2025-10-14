<?php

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