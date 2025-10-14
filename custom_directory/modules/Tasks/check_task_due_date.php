<?php

class check_task_due_date
{
    static $already_ran = false;
    static $already_ran_for_id = 0;

	
	function do_check_task_due_date($bean, $events, $arguments)
    {
		$GLOBALS['log']->fatal('in task due date handling logic hook');

		if(self::$already_ran == true && self::$already_ran_for_id == $bean->id)
            {
                $GLOBALS['log']->fatal('Already run');
                return true;
            }
            self::$already_ran = true;
            self::$already_ran_for_id = $bean->id;
			
		if(empty($bean->date_due))
		{
			return true;
		}
		global $current_user;
		$values =array('Office Time','Calls_Weekend_Consideration');
			
		
		$SugarQuery = new SugarQuery();
		$SugarQuery->select(array('parameter_value','name'));
		$SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
		$SugarQuery->where()->in('name',$values);
		$result = $SugarQuery->execute();
		$old_val = $bean->date_due;			
		foreach($result as $result_one)
		{
			if($result_one['name']=="Office Time")
			{
				$office_time = $result_one['parameter_value'];
			}
			else if($result_one['name']=="Calls_Weekend_Consideration")
			{
				$weekend_consideration = $result_one['parameter_value'];
			}
		}
		

		// Instantiate the TimeDate Class
		$timeDate = new TimeDate();

		//$dbDate = $bean->date_due; // Sample date saved in database
		// Call the function
		//$localDate = $timeDate->to_display_date_time($dbDate, true, true, $current_user);		

		//$GLOBALS['log']->fatal(" after convert " . print_r($localDate, true) . " where as actual is " . $bean->date_due);
		
		//$date1 = DateTime::createFromFormat('Y-m-d H:i:s', $bean->date_due);
		$unixtimestamp_as_user = $timeDate->asUserTs(DateTime::createFromFormat('Y-m-d H:i:s', $bean->date_due));
		$due_date_time_value = date("Y-m-d H:i:s" , $unixtimestamp_as_user);
		$due_day = date("D" , $unixtimestamp_as_user);
		$due_time = date("H:i" , $unixtimestamp_as_user);
		
		
		
		//$GLOBALS['log']->fatal("date time  " . $due_date_time_value . ", Day " . $due_day . " , time" . $due_time );
		
		
		if(( strtolower($due_day)=='sat' || strtolower($due_day)=='sun') && strtolower($weekend_consideration)=="no")
		{
			$going_to_be_due_date = new DateTime($due_date_time_value);
			$going_to_be_due_date->modify('next monday 08:30');
			$going_to_be_due_date->setTimeZone(new DateTimeZone('UTC'));
			//$GLOBALS['log']->fatal("sun mon date tuime  " .  print_r($going_to_be_due_date, true));
			$bean->date_due=$going_to_be_due_date->format("Y-m-d H:i:s");
		}
		else if(!empty($office_time))
		{
			//$GLOBALS['log']->fatal("office time value is " .  $office_time);
			$office_time = explode(",",$office_time);
			$office_start_time = trim($office_time[0]);
			$office_end_time = trim($office_time[1]);
			if($due_time<$office_start_time)
			{
				$going_to_be_due_date = new DateTime($due_date_time_value);
				$going_to_be_due_date->modify('08:30');
				$going_to_be_due_date->setTimeZone(new DateTimeZone('UTC'));
				//$GLOBALS['log']->fatal("office time less" .  print_r($going_to_be_due_date, true));	
				$bean->date_due=$going_to_be_due_date->format("Y-m-d H:i:s");
			}
			else if($due_time > $office_end_time)
			{
				$going_to_be_due_date = new DateTime($due_date_time_value);
				$going_to_be_due_date->modify('+1 day 08:30');
				//$GLOBALS['log']->fatal("office time over" .  print_r($going_to_be_due_date, true));	
				if((strtolower($going_to_be_due_date->format("D")) =="sun" || strtolower($going_to_be_due_date->format("D")) =="sat") &&  strtolower($weekend_consideration)=="no")
				{
					$going_to_be_due_date->modify('next monday 08:30');
		
				}
				$going_to_be_due_date->setTimeZone(new DateTimeZone('UTC'));
				//$GLOBALS['log']->fatal("office time over  " .  print_r($going_to_be_due_date, true));
				$bean->date_due=$going_to_be_due_date->format("Y-m-d H:i:s");

			}
		}
		if($old_val<>$bean->date_due)
		{
			$bean->date_start = $bean->date_due;
		}
		//$GLOBALS['log']->fatal("bean date due is after " .  $bean->date_due);

	}
	
	
}
?>