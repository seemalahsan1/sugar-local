<?php

array_push($job_strings,'deleteCallsAndTasksForLeads');

function deleteCallsAndTasksForLeads()
{
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('inside deleteCallsAndTasksForLeads');
	
	
	$leadsSQL = "Select * from leads l inner join leads_cstm lc ON l.id = lc.id_c where l.status in('Dead','Merged','NotEligible','ConvertedToMembership','Not Interested') and l.deleted = 0
				and lc.lead_status_changed_date_c is not null and ( lc.lead_status_changed_date_c between CAST(NOW() - INTERVAL 1 DAY AS DATE) AND CAST(NOW() AS DATE)) ";
	$leadRes  = $db->query($leadsSQL);
	
	if ($leadRes->num_rows > 0) {
	
		while($leadRow = $leadRes->fetch_assoc())
		{
		

			$leadBean = BeanFactory::retrieveBean('Leads',$leadRow['id']);
		    $GLOBALS['log']->fatal('inside deleteCallsAndTasksForLeads'.$leadBean->id);
		 
			$callSelect = "Select * from calls where id in(select call_id from calls_leads where lead_id = '".$leadRow['id']."' and deleted = 0) and deleted = 0";
			$callRes = $db->query($callSelect);
			if($callRes->num_rows > 0)
			{
				while($callRow = $callRes->fetch_assoc())
				{
		
					$callBean = BeanFactory::retrieveBean('Calls',$callRow['id']);
									
										
					   $startDate = strtotime($callRow['date_start']);
					   $updateDate =strtotime($leadRow['lead_status_changed_date_c']);
		
		
						if(!empty($startDate) and !empty($updateDate)){
						   
						   $GLOBALS['log']->fatal("Call Start Date ".json_encode($startDate)." UPDATE DATE". $updateDate);
						   
						  
							if($startDate >= $updateDate)
							{
								$GLOBALS['log']->fatal("calls start date greateer than update date");
								$updateCall = "update calls set deleted = 1 where id ='".$callBean->id."'";
								$updateRes= $db->query($updateCall);
								
							}
						}
					
				}
			}
				 	
					
			
			 
			$taskSelect = "Select * from tasks where parent_id = '".$leadRow['id']."'  and parent_type= 'Leads' and deleted = 0";
			$taskRes = $db->query($taskSelect);
			if($taskRes->num_rows > 0)
			{
				while($taskRow = $taskRes->fetch_assoc())
				{
		
						$taskBean = BeanFactory::retrieveBean('Tasks',$taskRow['id']);

					   $startDate = strtotime($taskRow['date_start']);
					   $updateDate =strtotime($leadRow['lead_status_changed_date_c']);
					
					   $GLOBALS['log']->fatal("TASKS Start Date ".json_encode($startDate)." UPDATE DATE". $updateDate);

					   	if(!empty($startDate) and !empty($updateDate)){
						   
							if($startDate >= $updateDate)
							{
								$GLOBALS['log']->fatal("tasks start date greateer than update date");
								$updateTasks = "update tasks set deleted = 1 where id ='".$taskBean->id."'";
								$updateRes= $db->query($updateTasks);
								
							}
						}
				   }

			}
			
		}
	

	}
	
	
    return true;
}
