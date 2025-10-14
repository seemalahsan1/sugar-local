<?php

use Sugarcrm\Sugarcrm\Util\Arrays\ArrayFunctions\ArrayFunctions;
include_once("include/workflow/alert_utils.php");
include_once("include/workflow/action_utils.php");
include_once("include/workflow/time_utils.php");
include_once("include/workflow/trigger_utils.php");
//BEGIN WFLOW PLUGINS
include_once("include/workflow/custom_utils.php");
//END WFLOW PLUGINS
	class Leads_workflow {
	function process_wflow_triggers(& $focus){
		include("custom/modules/Leads/workflow/triggers_array.php");
		include("custom/modules/Leads/workflow/alerts_array.php");
		include("custom/modules/Leads/workflow/actions_array.php");
		include("custom/modules/Leads/workflow/plugins_array.php");
		
 if( (  (isset($focus->has_unread_email_c) && (empty($focus->fetched_row) || (array_key_exists('has_unread_email_c', $focus->fetched_row) && $focus->fetched_row['has_unread_email_c'] === $focus->has_unread_email_c))) || !isset($focus->has_unread_email_c) ) || ( isset($_SESSION['workflow_parameters']['380f6f44-24b2-11eb-9ce6-005056b849ac'])
		    && $_SESSION['workflow_parameters']['380f6f44-24b2-11eb-9ce6-005056b849ac'] == $focus->has_unread_email_c 
 && !empty($_SESSION['workflow_cron']) && $_SESSION['workflow_cron']=="Yes" ) ){ 
 

	 //Frame Secondary 

	 $secondary_array = array(); 
	 //Secondary Triggers 
	 //Secondary Trigger number #1
	 if( (
 	 ( 
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === true ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 'true' ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 'on' ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 1 ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === '1'
 	 )  
)	 ){ 
	 

	 $time_array['time_int'] = '14440';
	 $time_array['parameters'] = $focus->has_unread_email_c;
	 $time_array['time_int_type'] = 'normal';
	 $time_array['target_field'] = 'none';
	 $workflow_id = '380f6f44-24b2-11eb-9ce6-005056b849ac'; 

if(!empty($_SESSION["workflow_cron"]) && $_SESSION["workflow_cron"]=="Yes" &&
				!empty($_SESSION["workflow_id_cron"]) && ArrayFunctions::in_array_access($workflow_id, $_SESSION["workflow_id_cron"])){
				
	global $triggeredWorkflows;
	if (!isset($triggeredWorkflows['c6589f48_95cc_11ef_8af3_005056b849ac'])){
		$triggeredWorkflows['c6589f48_95cc_11ef_8af3_005056b849ac'] = true;
		$action_meta_array['Leads0_action0']['trigger_id'] = 'c6589f48_95cc_11ef_8af3_005056b849ac';
	$action_meta_array['Leads0_action0']['action_id'] = '0fbb22a0-24b6-11eb-b73c-005056b849ac';
	 $action_meta_array['Leads0_action0']['workflow_id'] = '380f6f44-24b2-11eb-9ce6-005056b849ac';
	 process_workflow_actions($focus, $action_meta_array['Leads0_action0']); 
 	$_SESSION['WORKFLOW_ALERTS'] = isset($_SESSION['WORKFLOW_ALERTS']) && ArrayFunctions::is_array_access($_SESSION['WORKFLOW_ALERTS']) ? $_SESSION['WORKFLOW_ALERTS'] : array();
		$_SESSION['WORKFLOW_ALERTS']['Leads'] = isset($_SESSION['WORKFLOW_ALERTS']['Leads']) && ArrayFunctions::is_array_access($_SESSION['WORKFLOW_ALERTS']['Leads']) ? $_SESSION['WORKFLOW_ALERTS']['Leads'] : array();
		$_SESSION['WORKFLOW_ALERTS']['Leads'] = ArrayFunctions::array_access_merge($_SESSION['WORKFLOW_ALERTS']['Leads'],array ());	}
}

 

	 //End Frame Secondary 

	 // End Secondary Trigger number #1
 	 } 

	 unset($secondary_array); 
 

 //End if trigger is true 
 } 

// Hack for skipping the check if field has changed, just check values
if (!empty($_SESSION['workflow_cron'])) {
	$saveWorkflowCron = $_SESSION['workflow_cron'];
}
$_SESSION['workflow_cron'] = 'Yes';
$secondary_array = array();$checkFields = array('for' => 'activity', 'excludeType' => array(), 'field_filter' => array('has_unread_email_c', 'has_unread_email_c'));
$dataChanged = $GLOBALS['db']->getDataChanges($focus, $checkFields);
if ((empty($focus->fetched_row) || !empty($dataChanged) ) && ( (
 	 ( 
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === true ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 'true' ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 'on' ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === 1 ||
 		isset($focus->has_unread_email_c) && $focus->has_unread_email_c === '1'
 	 )  
))) {
	 $time_array['time_int'] = '14440';
	 $time_array['parameters'] = $focus->has_unread_email_c;
	 $time_array['time_int_type'] = 'normal';
	 $time_array['target_field'] = 'none';
$workflow_id = '380f6f44-24b2-11eb-9ce6-005056b849ac'; 

		 check_for_schedule($focus, $workflow_id, $time_array); 

 }
// Revert to original value
if (!empty($saveWorkflowCron)) {
	$_SESSION['workflow_cron'] = $saveWorkflowCron;
} else {
	unset($_SESSION['workflow_cron']);
}

	//end function process_wflow_triggers
	}

	//end class
	}

?>