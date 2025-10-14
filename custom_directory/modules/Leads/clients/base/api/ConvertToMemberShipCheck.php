<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class ConvertToMemberShipCheck extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'ConvertToMemberShipCheck' => array (
                'reqType' => 'POST',
                'path' => array('Leads', 'ConvertToMemberShipCheck'),
                'method' => 'enableConvertToMemBtn',
                'shortHelp' => 'enableConvertToMemBtn',
            ),
        );
    }
	public function enableConvertToMemBtn($api, $args)
	{
		global $current_user;
		$campaignBean = BeanFactory::getBean("Campaigns",$args['campaign_id']);
		$leadBean = BeanFactory::getBean("Leads",$args['lead_id']);
		$campaign_messages_allowed = array($campaignBean->avant_campaign_c,
			$campaignBean->choose_joining_gift_c,
			$campaignBean->non_avant_free_gift_c,
			$campaignBean->eligible_for_joining_gift_c,
			$campaignBean->nonavant_campaign_c,
			$campaignBean->avant_free_gift_c,
			'Campaign must be selected',
			'Join Date must be equal or greater than today',
			'Please Select FY26SEPOCT Campaign',
			'Lead is not Eligible for a Joining Gift',
			'Please Choose 8 Weeks Free as Joining Gift',
			'Please Select FY26SEPOCTAVANT Campaign',
			'Please Choose 10 Weeks Free as Gift',
			'Please Choose 10 weeks free as Gift',
			'Choose Your Joining Gift',
			'Selected Campaign will be ended before Join Date',
			'Selected Campaign is not Active',
			// 'They may be eligible for the Supercharge offer – please check.',
		);
		$dashlet = json_decode($leadBean->description, true)['Lead'];
		$query = 'SELECT parameter_value FROM cp_configuration_parameters WHERE name = "App Support Staff" AND deleted = 0';
		$teamName = $GLOBALS['db']->getOne($query);
		$query = new SugarQuery();
		$query->from(BeanFactory::newBean('Teams'), ['alias' => 't']);
		$query->joinTable('team_memberships', ['alias' => 'tm'])->on()->equalsField("t.id", "tm.team_id");
		$query->select(array('tm.user_id'));
		$query->where()->equals('t.name', $teamName)->equals('t.deleted', 0)->equals('tm.deleted', 0);
		$result = $query->execute();
		$usersIds = array_column($result, 'user_id');
		$enable_convert_to_mem_btn = 0;
		$campaign_field_found = 0;
		foreach($dashlet as $key=>$val) {
			foreach($val as $field) {
				if(!in_array($field, $campaign_messages_allowed)) {
					$enable_convert_to_mem_btn = 1;
				}
				else {
					$campaign_field_found = 1;
				}
			}
		}
		return ['extra_field' => $enable_convert_to_mem_btn,
				'campaign_field_found' => $campaign_field_found, 
			'user_in_team' => in_array($current_user->id, $usersIds)
		];
	}
	
}
