<?php

// Enrico Simonetti
// enricosimonetti.com
//
// 2017-04-27
// Tested on Sugar 7.8.2.0

if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

SugarAutoLoader::load('custom/modules/pmse_Project/AWFCustomActionLogic.php');

class CustomWorkflowActionApi extends SugarApi
{
    public function registerApiRest() {
        return array(
            array(
                'reqType' => 'GET',
                'path' => array('customv1', 'pmse_Project', 'CrmData', 'ProspectList','?'),
                'pathVars' => array('', '', '', '','id'),
                'method' => 'getProspectListName',
                'shortHelp' => 'customv1/pmse_Project/CrmData/ProspectList',
            ),
			 array(
                'reqType' => 'GET',
                'path' => array('customac', 'pmse_Project', 'CrmData', 'customer_journey_steps','?'),
                'pathVars' => array('', '', '', '','id'),
                'method' => 'getCustomerJourneySteps',
                'shortHelp' => 'customv1/pmse_Project/CrmData/customer_journey_steps',
            ),
			array(
                'reqType' => 'GET',
                'path' => array('customac', 'pmse_Project', 'CrmData', 'customer_journey_steps_1','?'),
                'pathVars' => array('', '', '', '','id'),
                'method' => 'getCustomerJourneySteps1',
                'shortHelp' => 'customv1/pmse_Project/CrmData/customer_journey_steps',
            ),
			array(
                'reqType' => 'GET',
                'path' => array('customac', 'pmse_Project', 'CrmData', 'customer_journey_steps_2','?'),
                'pathVars' => array('', '', '', '','id'),
                'method' => 'getCustomerJourneySteps2',
                'shortHelp' => 'customv1/pmse_Project/CrmData/customer_journey_steps',
            ),
           /*  array(
                'reqType' => 'GET',
                'path' => array('customv1', 'pmse_Project', 'CrmData', 'customWorkflowActions', '?'),
                'pathVars' => array('', '', '', '', 'module'),
                'method' => 'getAvailableApis',
                'shortHelp' => 'customv1/pmse_Project/CrmData/customWorkflowActions/:module',
            ), */
        );
    }
	
	public function getCustomerJourneySteps($api, $args) {

        if(empty($args['id'])) {
         //   return array('success' => false);
        }
		
		global $db;
		
		$output = array();
		
		$get_workflows = "select id,name from dri_workflow_templates";
        $result = $db->Query($get_workflows);
       // $usersData = $db->fetchByAssoc($result);

		while ( $user = $db->fetchByAssoc($result) ) {
		// foreach ($usersData as $user) {
				error_log("vikram44 - ".$user->id." - ".$user['id']);
                $userTmp = array();                
                $userFullName = $user['name'];
                $userTmp['text'] = $userFullName;
				$userTmp['value'] = $user['id'];

                $output[] = $userTmp;
            }

		 $output1 = array("success"=>true,"search"=>"Accounts","result"=>$output);

		return $output1;
       // $AWFCustomActionLogic = new AWFCustomActionLogic();
       // return $AWFCustomActionLogic->getAvailableApis($args['module']);
    }
	
	public function getCustomerJourneySteps1($api, $args) {

        if(empty($args['id'])) {
         //   return array('success' => false);
        }
		
		global $db;
		
		$output = array();
		
		$get_workflows = "select id,name from dri_subworkflow_templates where dri_workflow_template_id='".$args['id']."'";
        $result = $db->Query($get_workflows);
       // $usersData = $db->fetchByAssoc($result);

		while ( $user = $db->fetchByAssoc($result) ) {
		// foreach ($usersData as $user) {
				error_log("vikram44 - ".$user->id." - ".$user['id']);
                $userTmp = array();                
                $userFullName = $user['name'];
                $userTmp['text'] = $userFullName;
				$userTmp['value'] = $user['id'];

                $output[] = $userTmp;
            }

		 $output1 = array("success"=>true,"search"=>"Accounts","result"=>$output);

		return $output1;
       // $AWFCustomActionLogic = new AWFCustomActionLogic();
       // return $AWFCustomActionLogic->getAvailableApis($args['module']);
    }
	
	public function getCustomerJourneySteps2($api, $args) {

        if(empty($args['id'])) {
         //   return array('success' => false);
        }
		
		global $db;
		
		$output = array();
		
		$get_workflows = "select id,name from dri_workflow_task_templates where dri_subworkflow_template_id='".$args['id']."'";
        $result = $db->Query($get_workflows);
       // $usersData = $db->fetchByAssoc($result);

		$userTmp = array();  
		$userTmp['text'] = "";
		$userTmp['value'] = "";
		 $output[] = $userTmp;
	   
		while ( $user = $db->fetchByAssoc($result) ) {
		// foreach ($usersData as $user) {
				error_log("vikram44 - ".$user->id." - ".$user['id']);
                $userTmp = array();                
                $userFullName = $user['name'];
                $userTmp['text'] = $userFullName;
				$userTmp['value'] = $user['id'];

                $output[] = $userTmp;
            }

		 $output1 = array("success"=>true,"search"=>"Accounts","result"=>$output);

		return $output1;
       // $AWFCustomActionLogic = new AWFCustomActionLogic();
       // return $AWFCustomActionLogic->getAvailableApis($args['module']);
    }
	
	public function getProspectListName($api, $args) {

        if(empty($args['id'])) {
            return array('success' => false);
        }

		$ProspectList = BeanFactory::getBean('ProspectLists',$args['id']);
		return $ProspectList->name;
       // $AWFCustomActionLogic = new AWFCustomActionLogic();
       // return $AWFCustomActionLogic->getAvailableApis($args['module']);
    }

    public function getAvailableModulesApis($api, $args) {
        $AWFCustomActionLogic = new AWFCustomActionLogic();
        return $AWFCustomActionLogic->getAvailableModulesApis();
    }

    public function getAvailableApis($api, $args) {

        if(empty($args['module'])) {
            return array('success' => false);
        }

        $AWFCustomActionLogic = new AWFCustomActionLogic();
        return $AWFCustomActionLogic->getAvailableApis($args['module']);
    }
}
