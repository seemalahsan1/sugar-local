<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
Class Email_User_Asignment{
	static $already_ran = false;
	static $already_ran_for_id = 0;

	function do_email_user_assignment(&$bean, $event, $argument){
		$GLOBALS['log']->fatal('In Email user assignment logic Hook');

		if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
			$GLOBALS['log']->fatal('Already run');
			return true;
		}
		self::$already_ran = true;
		self::$already_ran_for_id = $bean->id;	
        $GLOBALS['log']->fatal('11111111111');  
		if($bean->type=="inbound" && !$argument["isUpdate"] && !$this->is_life_lead_inbox($bean->mailbox_id)){
			$GLOBALS['log']->fatal('2222222222222222');
			$from_addr_name = $bean->from_addr_name;
			if(strpos($bean->from_addr_name,"<")!==false && strpos($bean->from_addr_name,">")!==false)
				{
				$from_addr_name= substr($from_addr_name, (strpos($bean->from_addr_name,"<") +1), (strpos($bean->from_addr_name,">") - strpos($bean->from_addr_name,"<") -1 ));
			}
			$sql = "select C.id, C.assigned_user_id from email_addresses A
						inner join email_addr_bean_rel B on A.id= B.email_address_id and B.deleted=0 and B.bean_module = 'Leads'
						inner join leads C on C.id = B.bean_id and C.deleted=0
						where
						lower(A.email_address) = lower('" . $from_addr_name ."')
						and
						A.deleted=0 order by C.date_entered desc Limit 1";

			$result = $GLOBALS['db']->query($sql);
			if($result->num_rows ==1)
				{
				$row=$result->fetch_assoc();
				if(!empty($row['assigned_user_id']))
					{
					$bean->assigned_user_id= $row['assigned_user_id'];
					if(empty($bean->parent_type) && empty($bean->parent_id))
						{
						$bean->parent_type="Leads";
						$bean->parent_id=$row['id'];
					}
				}
					else
					{
					$this->assign_to_not_assigned($bean);
				}
			}
				else
				{
				$this->assign_to_not_assigned($bean);
			}
		}
	}

	function assign_to_not_assigned($bean)
	{
		global $db;
		$doctors_primary_team_id = '';
		$doctors_primary_team = '';
		$doctors_primary_team = $db->getOne("SELECT parameter_value FROM cp_configuration_parameters where name = 'DHF Default Team'");
		if (!empty($doctors_primary_team)) {
			$doctors_primary_team_id = $db->getOne("select id from teams where lower(name) = lower('" . $doctors_primary_team . "')");
		}
		if (!empty($doctors_primary_team_id) && $bean->team_id == $doctors_primary_team_id) {
			$sql = "select id from users where user_name='Not_Assigned'";
			$result = $GLOBALS['db']->query($sql);
			if($result->num_rows==1)
			{
				$row=$result->fetch_assoc();
				if(!empty($row["id"]))
				{
					$bean->assigned_user_id = $row["id"];
				}
			}
		}
	}

	/**
	 * SR-42068 - Email assigned to Admin Website
	 * function to check if email not came on lifelead inbox, to omit it from the doctors assignment process.
	 */
	function is_life_lead_inbox($bean_mailbox_id)
	{
		global $db;
		$ll_inbound_mailbox_name = '';
		$bean_mailbox_name = '';
		$ll_inbound_mailbox_name = $db->getOne("select parameter_value from cp_configuration_parameters where name= 'Life Lead Inbound' ");
		$GLOBALS['log']->fatal('4444444444', $ll_inbound_mailbox_name, $bean_mailbox_id);
		if (!empty($bean_mailbox_id)) {
			$GLOBALS['log']->fatal('333333333333');
			$bean_mailbox_name = $db->getOne("Select name from inbound_email where id = '" . $bean_mailbox_id . "' and deleted = 0 ");
			$GLOBALS['log']->fatal('666666666', $bean_mailbox_name, !empty($bean_mailbox_name) && !empty($ll_inbound_mailbox_name) && strtolower($bean_mailbox_name) == strtolower($ll_inbound_mailbox_name));
		}

		return (!empty($bean_mailbox_name) && !empty($ll_inbound_mailbox_name) && strtolower($bean_mailbox_name) == strtolower($ll_inbound_mailbox_name));
	}
}
