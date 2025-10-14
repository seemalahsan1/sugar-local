<?php

// CRM Strategy P/L
// Performs a beean save on payment methods of type card where the credit card is due to expire within x days.
// This allows workflow to check expiry date and notify customer as per current business policy.

array_push($job_strings, 'update_life_leads_consent_days_left_CRMS');


function update_life_leads_consent_days_left_CRMS()
{

	try
	{
		$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Starting.");
		global $db;

		// Check if another instance of this job is already running.

		$query_job_queue =  "select count(*) as c from job_queue where target = 'function::update_life_leads_consent_days_left_CRMS' 
							and deleted = 0 and status in ('running','queued')";							
		$result_job_queue = $db->query($query_job_queue);		
		$row_job_queue = $result_job_queue->fetch_assoc();	
		if ($row_job_queue['c'] > 1 ) {	
			$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Aborted. Another instance of this job is still running.");
			return true;	
		}

		//Get Life Leads where Consent Expiry Date is today or in future.

		$query_lifeLeads =  
			"select ll.id from ll_life_lead ll inner join ll_life_lead_cstm	llc on ll.id = llc.id_c and ll.deleted = 0 
			 where consent_expires_c is not null and consent_expires_c >= curdate()";		
		$result_lifeLeads = $db->query($query_lifeLeads);
					
		$process_count = 0;
		$unsuccessful_count = 0;

		while ($row_lifeLeads = $result_lifeLeads->fetch_assoc())
		{						
			try
			{	
				$GLOBALS['timedate']->clearCache();  	// Sugar Job Queue uses this object to get time but it is cached at the job start time, call clearCache() to reset it to current time 
														// so the job queue entries created by triggered workflows are queued in real time order.
				$process_count++;			
				$lifeLeadsBean = BeanFactory::getBean('LL_Life_Lead', $row_lifeLeads['id']);
				if(empty($lifeLeadsBean->id)){
					$msg = "Could not find Life Lead with id: ".$row_lifeLeads['id'].".";
					$unsuccessful_count++;
				} else {
					$lifeLeadsBean->save();
				}

				Sugarcrm\Sugarcrm\ProcessManager\Registry\Registry::getInstance()->drop('triggered_starts');  // Clear workflow tracking to ensure workflows can fire on every payment touched.
			}
			catch (Throwable $e) 
			{
				$msg = "CRMS Error - update_life_leads_consent_days_left_CRMS job threw an exception (inner catch): ".$e->getMessage(). ". File: ".$e->getFile(). 
						" on line ".$e->getLine()." while processing bean id: ".$row_lifeLeads['id'];
				$GLOBALS['log']->fatal($msg);	
				$unsuccessful_count++;
			}							
		}	

		
		$jobLog = "Processed: $process_count, Failed: $unsuccessful_count";
	

	}
	catch (Throwable $e) 
	{
		$msg = "CRMS Error - update_life_leads_consent_days_left_CRMS job threw an exception (outer catch): ".$e->getMessage(). ". File: ".$e->getFile(). 
				" on line ".$e->getLine();
		$GLOBALS['log']->fatal($msg);	
	}
	$GLOBALS['log']->fatal("CRMS Logging - Scheduled job 'Update Life Lead Consent Days Left' - Finished. $jobLog");
	return true;
}

?>