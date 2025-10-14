<?php

    array_push($job_strings,'Invalidate_Old_Quotes');

    function Invalidate_Old_Quotes()
    {
		//register_shutdown_function('fatalErrorShutdownHandler_Invalidate_Old_Quotes');
		try
		{
			$GLOBALS['log']->fatal("Start of schedule job:  Invalidate_Old_Quotes job started at ".date('Y-m-d H:i:s'));
            global $db;
        
            //Check if Instance Running//
			$query_job_queue = "select count(*) as cnt from job_queue
								where
								deleted=0 and target='function::Invalidate_Old_Quotes'
								and status in('running')";
			$result_job_queue = $GLOBALS['db']->query($query_job_queue);
			$row_job_queue = $result_job_queue->fetch_assoc();
			if ($row_job_queue['cnt'] > 1) {
				$GLOBALS['log']->fatal("CRMS_Logging - Schedule job:  Invalidate_Old_Quotes aborted.  Another instance of Invalidate_Old_Quotes is currently running.");
				return true;
			}
			//Variables Declaration
			$quote_creation_date ='';
			$quote_effective_date ='';
			$SugarQuery = new SugarQuery();
			$SugarQuery->select(array('parameter_value','description'));
			$SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
			$SugarQuery->where()->equals('name','Invalidate_Old_Quotes');
			$rs_config = $SugarQuery->execute();
			//$GLOBALS['log']->fatal("Invalidate_Old_Quotes Config: " . json_encode($rs_config));
			
			foreach($rs_config as $result_one)
			{
				$description = $result_one['description'];
			}
			//Getting Configured Dates from Description JSON to Storing in Array
            // { "quote_creation_date":"02-03-2019", "quote_effective_date":"09-10-2022"}
			$description = json_decode($description, true);
			
			// Validation on the Parameter has been Set or empty
			if(isset($description['quote_creation_date'])){
				$qdate = $description['quote_creation_date'];
				$quote_creation_date = date('Y-m-d', strtotime($qdate));
				//$GLOBALS['log']->fatal("quote_creation_date: " . $description['quote_creation_date']." Converted Date:".$quote_creation_date );
			}
			if(isset($description['quote_effective_date'])){
				$edate = $description['quote_effective_date'];
				$quote_effective_date = date('Y-m-d', strtotime($edate));
				//$GLOBALS['log']->fatal("quote_effective_date".$description['quote_effective_date']." Converted Date:".$quote_effective_date);
			}
			
			if(isset($quote_creation_date) and isset($quote_effective_date))
			{
                /*
                    1.	For the main brand and YDR2 brand, we want to invalidate all quotes on leads with any status other than "converted to membership." 
                    2.	For the main brand and YDR2 brand, for leads with the status "converted to membership" in these brands, we want to invalidate all quotes except for those with a "used" status. "Used" quotes should remain unchanged, so that we know that was the quote used when converted to membership.
                    3.	For leads in the LEC brand, we want to invalidate all quotes regardless of the lead's status.
                */
				$bean_count=0;
                $success_count=0;
                $failure_count=0;
				$query_job = "SELECT rq.id from rq_rate_quote rq
                                inner join rq_rate_quote_cstm rqc on rq.id =rqc.id_c and rq.deleted = 0
                                inner join leads_rq_rate_quote_1_c lrq on lrq.leads_rq_rate_quote_1rq_rate_quote_idb = rq.id and lrq.deleted = 0
                                inner join leads l on l.id = lrq.leads_rq_rate_quote_1leads_ida and l.deleted = 0
                                inner join leads_cstm lc on lc.id_c = l.id
                                where ( lc.brand_select_c = 'LEC'
                                    or ( lc.brand_select_c in ('Main','YDR2') and not(l.status = 'ConvertedToMembership' and rqc.status_c = 'Used'))
                                )
                                and (rq.date_entered <'".$quote_creation_date."' OR rqc.effective_date_c <'".$quote_effective_date."') and rqc.status_c!='Invalid'
                                order by rq.date_entered asc limit 2000;";
                $result_job = $GLOBALS['db']->query($query_job);
				//$GLOBALS['log']->fatal("Invalidate_Old_Quotes - Query: " . $query_job);
				//$GLOBALS['log']->fatal("Rate Query Count: " . count($result_job));
				if ($result_job->num_rows > 0){
					while($row = $GLOBALS['db']->fetchByAssoc($result_job) )
					{
						$RQBean = BeanFactory::getBean("RQ_Rate_Quote", $row['id']);
						$status = $RQBean->status_c;
						//$lead_id = $RQBean->leads_rq_rate_quote_1leads_ida;
						$lead_bean=BeanFactory::retrieveBean('Leads' , $RQBean->leads_rq_rate_quote_1leads_ida);
						$lead_status =$lead_bean->status ?? '';
						//$GLOBALS['log']->fatal("Invalidate_Old_Quotes - Rate Quote ID: " . $row['id']." Status: ".$status." Lead Status: ".$lead_status);

                        // Rate Quote Save logic hook doing this check - will block save Rate Quote when dont have Lead, so doing this check here
                        if(!empty($lead_bean))
						{
                            $RQBean->status_c = 'Invalid';
                            $RQBean->save();
                            $success_count++;
                            //$GLOBALS['log']->fatal("Invalidate_Old_Quotes (Updated to Invalid) - SuccessCnt #".$success_count." Rate Quote ID: " . $row['id']." Old RQ_Status: ".$status." Lead_Status: ".$lead_status);
						} else {
                            $failure_count++;
                            //$GLOBALS['log']->fatal("Invalidate_Old_Quotes (Lead not found) - FailureCnt #".$failure_count." Rate Quote ID: " . $row['id']." Old RQ_Status: ".$status);
                        }
                        $bean_count++;						
					}
				}
                $GLOBALS['log']->fatal("Invalidate_Old_Quotes - Total Rate Quotes Processed: " . $bean_count." SuccessCnt #".$success_count." FailureCnt #".$failure_count);

			}
			
		}
		catch (Throwable $e) 
		{
			$msg = "CRMS Error - Process Invalidate Old Quotes job threw an exception (outer catch): ".$e->getMessage(). ". File: ".$e->getFile()." on line ".$e->getLine();
			$GLOBALS['log']->fatal($msg);	
		
		}
		$GLOBALS['log']->fatal("CRMS Logging - Scheduled job Process Invalidate Old Quotes - Finished at ".date('Y-m-d H:i:s'));
		return true;
    }