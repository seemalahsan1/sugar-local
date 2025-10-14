<?php

 function log_integration_detail($integration_name,$log_type,$category,$error_code,$error,$error_details,$request_payload,$response_payload,$related_module,$related_record_id)
 {
	
	$sql="
			select parameter_value as value from cp_configuration_parameters
			where
			name='$integration_name'
			and
			deleted=0";
	$result=$GLOBALS['db']->query($sql);
	if($result)
	{
		$row=$result->fetch_assoc();
	}
	if(!empty($row['value']))
	{
		$integration_bean = BeanFactory::getBean("CRM_Integration_Log");
		$integration_bean->integration_name_c=$integration_name;
		$integration_bean->integration_key_c=$row['value'];
		$integration_bean->log_type_c=$log_type;
		$integration_bean->category_c=$category;
		$integration_bean->error_code_c=$error_code ;
		$integration_bean->error_c=$error ;
		$integration_bean->error_details_c=$error_details ;
		$integration_bean->response_payload_c=$response_payload ;
		$integration_bean->request_payload_c=$request_payload ;
		$integration_bean->related_module_c=$related_module ;
		$integration_bean->related_record_id_c=$related_record_id ;	
		$integration_bean->assigned_user_id="1" ;	

		$integration_bean->save();
	}
	else
	{
		$GLOBALS['log']->fatal("incorrect integration name, please check conifguration param for correct name");
	}
		
 }
?>