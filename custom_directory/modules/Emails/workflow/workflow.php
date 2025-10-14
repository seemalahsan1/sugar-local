<?php

use Sugarcrm\Sugarcrm\Util\Arrays\ArrayFunctions\ArrayFunctions;
include_once("include/workflow/alert_utils.php");
include_once("include/workflow/action_utils.php");
include_once("include/workflow/time_utils.php");
include_once("include/workflow/trigger_utils.php");
//BEGIN WFLOW PLUGINS
include_once("include/workflow/custom_utils.php");
//END WFLOW PLUGINS
	class Emails_workflow {
	function process_wflow_triggers(& $focus){
		include("custom/modules/Emails/workflow/triggers_array.php");
		include("custom/modules/Emails/workflow/alerts_array.php");
		include("custom/modules/Emails/workflow/actions_array.php");
		include("custom/modules/Emails/workflow/plugins_array.php");
		
 if( (
 	 ( 
 		$focus->fetched_row['have_read_needs_reply_c'] === false ||
 		$focus->fetched_row['have_read_needs_reply_c'] === 'false' ||
 		$focus->fetched_row['have_read_needs_reply_c'] === 'off' ||
 		$focus->fetched_row['have_read_needs_reply_c'] === 0 ||
 		$focus->fetched_row['have_read_needs_reply_c'] === '0'
 	 )  
)&& 
 (
 	 ( 
 		isset($focus->have_read_needs_reply_c) && $focus->have_read_needs_reply_c === true ||
 		isset($focus->have_read_needs_reply_c) && $focus->have_read_needs_reply_c === 'true' ||
 		isset($focus->have_read_needs_reply_c) && $focus->have_read_needs_reply_c === 'on' ||
 		isset($focus->have_read_needs_reply_c) && $focus->have_read_needs_reply_c === 1 ||
 		isset($focus->have_read_needs_reply_c) && $focus->have_read_needs_reply_c === '1'
 	 )  
)){ 
 

	 //Frame Secondary 

	 $secondary_array = array(); 
	 //Secondary Triggers 

	global $triggeredWorkflows;
	if (!isset($triggeredWorkflows['0580e396_1116_11f0_a2a6_005056b849ac'])){
		$triggeredWorkflows['0580e396_1116_11f0_a2a6_005056b849ac'] = true;
		$action_meta_array['Emails0_action0']['trigger_id'] = '0580e396_1116_11f0_a2a6_005056b849ac';
	$action_meta_array['Emails0_action0']['action_id'] = '8b65569c-24b5-11eb-b144-005056b849ac';
	 $action_meta_array['Emails0_action0']['workflow_id'] = '1d7ab9a4-24b2-11eb-9fb0-005056b849ac';
	 process_workflow_actions($focus, $action_meta_array['Emails0_action0']); 
 	$_SESSION['WORKFLOW_ALERTS'] = isset($_SESSION['WORKFLOW_ALERTS']) && ArrayFunctions::is_array_access($_SESSION['WORKFLOW_ALERTS']) ? $_SESSION['WORKFLOW_ALERTS'] : array();
		$_SESSION['WORKFLOW_ALERTS']['Emails'] = isset($_SESSION['WORKFLOW_ALERTS']['Emails']) && ArrayFunctions::is_array_access($_SESSION['WORKFLOW_ALERTS']['Emails']) ? $_SESSION['WORKFLOW_ALERTS']['Emails'] : array();
		$_SESSION['WORKFLOW_ALERTS']['Emails'] = ArrayFunctions::array_access_merge($_SESSION['WORKFLOW_ALERTS']['Emails'],array ());	}
 

	 //End Frame Secondary 

	 unset($secondary_array); 
 

 //End if trigger is true 
 } 


	//end function process_wflow_triggers
	}

	//end class
	}

?>