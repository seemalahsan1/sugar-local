<?php

require_once 'modules/pmse_Inbox/engine/PMSEElements/PMSEElement.php';
//SugarAutoLoader::load('custom/modules/pmse_Project/AWFCustomActionLogic.php');
SugarAutoLoader::load('modules/pmse_Inbox/engine/PMSEElements/PMSEScriptTask.php');

/**
* 
*/

class PMSECustomerJourneyStatus extends PMSEScriptTask
//class CustomPMSECapitalizeName extends PMSEElement implements PMSERunnable
{
     
     public function run($flowData, $bean=null, $externalAction = '', $arguments = array())
     {
		  $bpmnElement = $this->retrieveDefinitionData($flowData['bpmn_id']);
		 //error_log("vikram  -- ".json_encode($bpmnElement));
			//error_log("vikram  ---- ".json_encode($bpmnElement['act_assignment_method'])."---".json_encode($flowData));
			error_log("vikram  ---- ".json_encode($bpmnElement['act_value_based_assignment']));
		  $method = $bpmnElement['act_assign_user'];
			if(!empty($method)) {
				if ($bpmnElement['act_value_based_assignment'] == "assign_target_list") { $this->assigntargetlistName($bean,$method); }
				if ($bpmnElement['act_value_based_assignment'] == "remove_target_list") { $this->removetargetlistName($bean,$method); }
				if ($bpmnElement['act_value_based_assignment'] == "customer_journey_status") { $this->customerJourneyStatus($bean,$method); }
			}
          $flowAction = $externalAction === 'RESUME_EXECUTION' ? 'UPDATE' : 'CREATE';
          return $this->prepareResponse($flowData, 'ROUTE', $flowAction);
     }
	 
	 public function customerJourneyStatus($bean,$method)
     {
		 //error_log("vikram  -- ".json_encode($method));
                //Change the field name according to your module
          //$bean->name = strtoupper($bean->name);
		global $db;
		$get_workflows = "select id,name,activity_type from dri_workflow_task_templates where id='".$method."'";
		$result = $db->Query($get_workflows);
		$act_type_res = $db->fetchByAssoc($result);
		$act_type = $act_type_res['activity_type'];
		//error_log("vikram111 - ".$act_type);
		if ($act_type=='Tasks') {
			//$get_activity = "select id from tasks where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$update_activity = "update tasks set status='Completed' where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$result_act = $db->Query($update_activity);
			
			$update_activity = "select id from tasks where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			$result_act = $db->Query($update_activity);
			$result_act_res = $db->fetchByAssoc($result_act);
			$bean_res = BeanFactory::getBean("Tasks",$result_act_res['id']);
			//error_log("vikram111 - ".$update_activity.$bean_res->id);
			$bean_res->status='Completed';
			$bean_res->save();
			
			//error_log("vikram111 - ".$update_activity);
			//$result_act = $db->Query($get_activity);
			//$act_row = $db->fetchByAssoc($result_act);			
		}
		if ($act_type=='Calls') {
			//$get_activity = "select id from calls where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$update_activity = "update calls set status='Held' where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$result_act = $db->Query($update_activity);
			$update_activity = "select id from calls where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			$result_act = $db->Query($update_activity);
			$result_act_res = $db->fetchByAssoc($result_act);
			$bean_res = BeanFactory::getBean("Calls",$result_act_res['id']);
			//error_log("vikram111 - ".$update_activity.$bean_res->id);
			$bean_res->status='Held';
			$bean_res->save();
			//$result_act = $db->Query($get_activity);
			//$act_row = $db->fetchByAssoc($result_act);
		}
		if ($act_type=='Meetings') {
			//$get_activity = "select id from meetings where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$update_activity = "update meetings set status='Held' where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			//$result_act = $db->Query($update_activity);
			
			$update_activity = "select id from meetings where dri_workflow_task_template_id='".$method."' and parent_id='".$bean->id."'";
			$result_act = $db->Query($update_activity);
			$result_act_res = $db->fetchByAssoc($result_act);
			$bean_res = BeanFactory::getBean("Meetings",$result_act_res['id']);
			//error_log("vikram111 - ".$update_activity.$bean_res->id);
			$bean_res->status='Held';
			$bean_res->save();
			
			
			//$result_act = $db->Query($get_activity);
			//$act_row = $db->fetchByAssoc($result_act);
		}		  
     }

     public function assigntargetlistName($bean,$method)
     {
		 //error_log("vikram  -- ".json_encode($method));
                //Change the field name according to your module
          //$bean->name = strtoupper($bean->name);
		  $ProspectList = BeanFactory::getBean('ProspectLists',$method);
		  $modulename = strtolower($bean->getModuleName());
		  //error_log("vikram  ---- ".json_encode($bean->getModuleName())."---".json_encode($ProspectList->name));
		  if ($modulename == 'contacts' || $modulename == 'leads' || $modulename == 'prospects' || $modulename == 'users' || $modulename == 'accounts' ) {
				  $ProspectList->load_relationship($modulename);
				  $ProspectList->$modulename->add($bean->id);
				 // $bean->description=$bean->name."  -**  ".$method;
				  $bean->save();
		  }
     }
	 
	 public function removetargetlistName($bean,$method)
     {
		 error_log("vikram remove -- ".json_encode($method));
                //Change the field name according to your module
          //$bean->name = strtoupper($bean->name);
		  $ProspectList = BeanFactory::getBean('ProspectLists',$method);
		  $modulename = strtolower($bean->getModuleName());
		  //error_log("vikram  ---- ".json_encode($bean->getModuleName())."---".json_encode($ProspectList->name));
		  if ($modulename == 'contacts' || $modulename == 'leads' || $modulename == 'prospects' || $modulename == 'users' || $modulename == 'accounts' ) {
				  $ProspectList->load_relationship($modulename);
				  $ProspectList->$modulename->delete($bean->id);
				 // $bean->description=$bean->name."  -**  ".$method;
				  $bean->save();
		  }
     }
}