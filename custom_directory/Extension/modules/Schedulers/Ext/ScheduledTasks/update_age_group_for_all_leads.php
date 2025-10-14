<?php

    array_push($job_strings,'update_age_group_for_all_leads');

    function update_age_group_for_all_leads()
    {
		register_shutdown_function('fatalErrorShutdownHandler_update_age_grp_for_all');

		$query_job_queue =  "select count(*) as c from job_queue where target = 'function::update_age_group_for_all_leads' 
							and deleted = 0 and status = 'running'";							
		$result_job_queue = $GLOBALS['db']->query($query_job_queue);		
		$row_job_queue = $result_job_queue->fetch_assoc();	
		
		if ($row_job_queue['c'] > 1 ) {	
			$GLOBALS['log']->fatal('Another instance of the update_age_group_for_all_leads job is still running.  Terminating job.'); 	
			return true;	
		}

		$date_query_block="";
		$sql="select parameter_value from cp_configuration_parameters where deleted=0 and name='Age_Group_Update_From_Date'";
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==1)
		{
			$row=$result->fetch_assoc();
			if(!empty($row['parameter_value']))
			{
				$start_date = gmdate("Y-m-d H:i:s", strtotime($row['parameter_value']));
				if(!empty($start_date))
				{
					$date_query_block=" and date_entered>='$start_date'";
				}
			}
		}
		

		$sql="select id from leads where deleted=0" . $date_query_block;
		$GLOBALS['log']->fatal("sql is $sql");
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==0)
		{
			$GLOBALS['log']->fatal("No Lead record to process");
			return true;
		}

		$count=0;
		while($row=$result->fetch_assoc())
		{
			Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts'); // Clear workflow tracking to ensure workflows can fire on every bean touched.		
			$lead_bean = BeanFactory::retrieveBean('Leads', $row["id"]);
			if(!empty($lead_bean))
			{
				$lead_bean->save();
				$count++;
			}
		
		}
		$GLOBALS['log']->fatal("Total $count number of Leads record processed");



		$sql="select id from contacts where deleted=0" . $date_query_block;
		$GLOBALS['log']->fatal("sql is $sql");
		$result=$GLOBALS['db']->query($sql);
		if($result->num_rows==0)
		{
			$GLOBALS['log']->fatal("No Contact record to process");
			return true;
		}

		$count=0;
		while($row=$result->fetch_assoc())
		{
			Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts'); // Clear workflow tracking to ensure workflows can fire on every bean touched.		
			$contact_bean = BeanFactory::retrieveBean('Contacts', $row["id"]);
			if(!empty($contact_bean))
			{
				$contact_bean->save();
				$count++;
			}
		
		}
		$GLOBALS['log']->fatal("Total $count number of Contacts record processed");

		return true;
	}
	
	function fatalErrorShutdownHandler_update_age_grp_for_all()
	{
		$last_error = error_get_last();
		if ($last_error['type'] === E_ERROR) {
			// fatal error
			$GLOBALS['log']->fatal("CRMS_Error - PHP shutdown error - update_age_group_for_all_leads job threw an exception: ".$last_error['message']. " File: ".$last_error['file']." Line: ". $last_error['line']); 	
		}
	}