<?php

array_push($job_strings,'ReadMembershipFileNightlyBatch');

function csv_content_parser($content) {
  foreach (explode("\n", $content) as $line) {
    // Generator saves state and can be resumed when the next value is required.
    yield str_getcsv($line);
  }
}


function ReadMembershipFileNightlyBatch()
{
   	register_shutdown_function('fatalErrorShutdownHandler');

	require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
	
	//Check if  the environment would be Multi Brand or Single Brand.

	$multi_brand = 0;
	$existing_ID_count = 0;
	$new_ID_count = 0;
	$file_count = 0;
	
	$sql = "Select parameter_value from cp_configuration_parameters where name = 'Multi_Brand' and deleted = 0";
	$res = $GLOBALS['db']->query($sql);
	if($res->num_rows > 0)
	{
		while($row = $res->fetch_assoc())
		{
			$multi_brand = $row['parameter_value'];
		}
	}
	$GLOBALS['log']->fatal("Starting scheduled job 'ReadMembershipFileNightlyBatch'.");

	if($multi_brand == 0)
	{
	// This is Single Brand scenario
		$filepathSql = "Select parameter_value from cp_configuration_parameters where name = 'Nightly Update File Import Directory' and deleted = 0";
		$filepathRes = $GLOBALS['db']->query($filepathSql);
	
		if( $filepathRes->num_rows > 0 )
		{
			//reading all the files in the directory and if successful, move them to processed folder.
			$filepathRow = $filepathRes->fetch_assoc();
			
			if(!empty($filepathRow['parameter_value']))
			{
				$dir  = $filepathRow['parameter_value'];
				$files = scandir($dir);
				foreach($files as $val){
					
					$filepath = $dir."/".$val;
					$pathinfo = pathinfo($filepath);
					
					//checking if file exists and the type is csv and filename matches the required pattern
					if(file_exists($filepath) and $pathinfo['extension'] == "csv")
					{
						$batchBean = BeanFactory::newBean('ba_Batches');
						$batchBean->filename_c = $val;
						$batchBean->date_processed_c =  date('d/m/Y');
						$batchBean->save();							
						$data = array();
					
						// Get content from csv file.
						$content = file_get_contents($filepath);
						// Create one array from csv file's lines.
						$data = array();
						foreach (csv_content_parser($content) as $fields) {
							if(!empty($fields[0]) and trim($fields[0],'\"') !=null)
								array_push($data, trim($fields[0],'\"'));
						}
						
						$batchBean->count_total_c = count($data);
						$batchBean->save();
						
						$existing_ID_count = 0;
						$new_ID_count = 0;
						foreach($data as $id)
						{											
							$findMemSql = "Select id,name from mem_membership where membership_id  = '".$id."' and deleted = 0";
							$findMemRes = $GLOBALS['db']->query($findMemSql); 
							if($findMemRes->num_rows > 0)
							{
								//membership with that id exist
								$findMemRow = $findMemRes->fetch_assoc();
								$memBean = BeanFactory::retrieveBean('mem_Membership',$findMemRow['id']);
								$memBean->nightly_process_check_c = 1;
								$memBean->nightly_process_status_c = "Pending";
								$memBean->generation_source_c = "File Import";
								$memBean->save();
								
								if($batchBean->load_relationship('ba_batches_mem_membership_1'))
								{
									$batchBean->ba_batches_mem_membership_1->add($memBean->id);
								}
								$existing_ID_count ++;
							}
							else
							{
								$memBean = BeanFactory::newBean('mem_Membership');
								$memBean->membership_id = $id;
								$memBean->nightly_process_check_c = 1;
								$memBean->nightly_process_status_c = "Pending";
								$memBean->generation_source_c = "File Import";
								$memBean->save();
								
								if($batchBean->load_relationship('ba_batches_mem_membership_1'))
								{
									$batchBean->ba_batches_mem_membership_1->add($memBean->id);
								}
								$new_ID_count ++;
							}
						}
					
						$newfilepath = $dir."/Processed/".$val;
						if (copy($filepath,$newfilepath)) {
							unlink($filepath);
						}
						$file_count ++;
						$GLOBALS['log']->fatal("Scheduled job 'ReadMembershipFileNightlyBatch': Processed file '$filepath', Existing Ids: $existing_ID_count, New IDs: $new_ID_count");
					}
					else
					{
						if ($val != "." and $val != ".." and $val != "Processed") {
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: Ignoring file - ".$filepath. " - not a csv file.");
						}
						//log_integration_detail("Read Membership File Nightly Batch", "Nightly update file","Error","ReadMembershipFileNightlyBatch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch",null,"ba_Batches","");
					}
			
				}//close for for loop 
			} // Close for if parameter_value is not empty		
		}
	}
	else
	{
		// This is Multi Brand scenario
		
		$brandSql = "SELECT b.name,bc.brand_c,bc.file_import_directory_c from br_brand b INNER JOIN br_brand_cstm bc ON b.id = bc.id_c WHERE b.deleted = 0 ";
		$brandRes = $GLOBALS['db']->query($brandSql);
		if($brandRes->num_rows > 0)
		{
			while($brandRow = $brandRes->fetch_assoc())
			{
				$dir=$brandRow['file_import_directory_c'];
				$files = scandir($dir);
				foreach($files as $val)
				{
					$filename = $dir."/".$val;
					$pathinfo = pathinfo($filename);
					
					//checking if file exists and the type is csv and filename matches the required pattern
					if(file_exists($filename) and $pathinfo['extension'] == "csv")
					{				
				
				
				
						//Check if batch already executed for today
						$batchSql = "Select * from ba_batches_cstm  bbc inner join ba_batches bb on bbc.id_c = bb.id where bbc.filename_c =  '".$val."' and bb.deleted = 0 limit 1";
						$GLOBALS['log']->fatal("Batch SQL".$batchSql);
					
						$batchRes = $GLOBALS['db']->query($batchSql);
						if($batchRes->num_rows > 0)
						{
							$batchRow = $batchRes->fetch_assoc();	
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: File already Processed and batch created with id - ".$batchRow['id_c']);
						}
						else
						{
					
							//Create a Batch Record for today												
							$batchBean = BeanFactory::newBean('ba_Batches');
							$batchBean->filename_c = $val;
							$batchBean->date_processed_c =  date('d/m/Y');
							$batchBean->save();
							$data = array();
						
							// Get content from csv file.
							$content = file_get_contents($filename);
							// Create one array from csv file's lines.
							$data = array();
							foreach (csv_content_parser($content) as $fields) {
								if(!empty($fields[0]) and trim($fields[0],'\"') !=null)
									array_push($data, trim($fields[0],'\"'));
							}
						
							$batchBean->count_total_c = count($data);
							$batchBean->save();
							
							$existing_ID_count = 0;
							$new_ID_count = 0;

							foreach($data as $id)
							{
								$findMemSql = "Select id,name from mem_membership where membership_id  = '".$id."' and deleted = 0";
								$findMemRes = $GLOBALS['db']->query($findMemSql); 
								if($findMemRes->num_rows > 0)
								{
									//membership with that id exist
									$findMemRow = $findMemRes->fetch_assoc();
									$memBean = BeanFactory::retrieveBean('mem_Membership',$findMemRow['id']);
									$memBean->brand_select_c = $brandRow['brand_c'];
									$memBean->nightly_process_check_c = 1;
									$memBean->nightly_process_status_c = "Pending";
									$memBean->generation_source_c = "File Import";
									$memBean->save();
									
									if($batchBean->load_relationship('ba_batches_mem_membership_1'))
									{
										$batchBean->ba_batches_mem_membership_1->add($memBean->id);
									}
									$existing_ID_count ++;
								}
								else
								{
									$memBean = BeanFactory::newBean('mem_Membership');
									$memBean->membership_id = $id;
									$memBean->brand_select_c = $brandRow['brand_c'];
									$memBean->nightly_process_check_c = 1;
									$memBean->nightly_process_status_c = "Pending";
									$memBean->generation_source_c = "File Import";
									$memBean->save();
									
									if($batchBean->load_relationship('ba_batches_mem_membership_1'))
									{
										$batchBean->ba_batches_mem_membership_1->add($memBean->id);
									}
									$new_ID_count ++;
								}
							}
							$newfilepath = $dir."/Processed/".$val;
							if (copy($filename,$newfilepath)) {
								unlink($filename);
							}
							$file_count ++;
							$GLOBALS['log']->fatal("Scheduled job 'ReadMembershipFileNightlyBatch': Processed file '$filename', Existing Ids: $existing_ID_count, New IDs: $new_ID_count");
							
						}
					}
					else
					{
						if ($val != "." and $val != ".." and $val != "Processed") {
							$GLOBALS['log']->fatal("Scheduled Job ReadMembershipFileNightlyBatch: Ignoring file - ".$filename. " - not a csv file.");
						}
						//log_integration_detail("Read Membership File Nightly Batch", "Nightly update file","Error","ReadMembershipFileNightlyBatch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch","No file exist to process in Read Membership File Nightly Batch",null,"ba_Batches","");
					}
					
				}
				
			}//while
		}//if
	}
	$GLOBALS['log']->fatal("Finished scheduled job 'ReadMembershipFileNightlyBatch', processed $file_count files.");
    return true;
}
function fatalErrorShutdownHandler()
{
  $last_error = error_get_last();
  if ($last_error['type'] === E_ERROR) {
	// fatal error
	$GLOBALS['log']->fatal("ReadMembershipFileNightlyBatch job threw an exception: ".$last_error['message']. " File: ".$last_error['file']." Line: ". $last_error['line']);
	 // log_integration_detail("Nighty update Fetch membership", "Error","Fetch Membership details",$last_error['message'],$last_error['message'],$last_error['message'],null,"Schedule Job");

//	update_custom_logging($result,trim($outcome),$process_count,$unsuccessful_count,$warning_count,$custom_logging_id,$journal); 	
  }
}