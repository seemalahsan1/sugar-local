<?php

class check_task_user
{
    static $already_ran = false;
    static $already_ran_for_id = 0;

	
	function do_check_task_user($bean, $events, $arguments)
    {

		if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
                $GLOBALS['log']->fatal('Already run');
                return true;
            }
            self::$already_ran = true;
            self::$already_ran_for_id = $bean->id;
			
		
		if($bean->is_customer_journey_activity)
		{
		   
		   $bean->assigned_user_id="1";	
		}
	}
}
?>