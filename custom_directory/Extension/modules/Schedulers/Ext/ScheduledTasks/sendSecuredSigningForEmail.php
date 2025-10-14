<?php

array_push($job_strings,'sendSecuredSigningForEmail');


function sendSecuredSigningForEmail()
{



	$errors =  array(
		
	'file_not_found' => 'Unable able to upload the document / Unable to read the file as it is not found or has errors.',
	'metadata_issue' => 'Error sending the metadata for the document. Please check',
	'delete_issue' => 'Unable to delete the document'
	);
	
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('Inside ');
	
	
 
 	//Fetching the parameters needed in header for Authentication	
	$keySQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Key' and deleted = 0 ";
	$keyResult =  $db->query($keySQL);
	$keyRow = $keyResult->fetch_assoc();
	
	$iLogSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Integration Logs' and deleted = 0 ";
	$iLogResult =  $db->query($iLogSQL);
	$iLogRow = $iLogResult->fetch_assoc();
	
	$expiryDaysSQL= "Select parameter_value from cp_configuration_parameters where name ='SS Rebate Expiry Days' and deleted = 0 ";
	$expiryDaysResult =  $db->query($expiryDaysSQL);
	$expiryDaysRow = $expiryDaysResult->fetch_assoc();
	
	
	$webhookSQL= "Select parameter_value from cp_configuration_parameters where name ='Webhook URL' and deleted = 0 ";
	$webhookResult =  $db->query($webhookSQL);
	$webhookRow = $webhookResult->fetch_assoc();
	
	$secretSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Secret' and deleted = 0";
	$secretResult =  $db->query($secretSQL);
	$secretRow = $secretResult->fetch_assoc();
			
	$apiurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing API URL' and deleted = 0 ";
	$apiurlResult =  $db->query($apiurlSQL);
	$apiurlRow = $apiurlResult->fetch_assoc();
					
	$referralurlSQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Referral URL' and deleted = 0 ";
	$referralurlResult =  $db->query($referralurlSQL);
	$referralurlRow = $referralurlResult->fetch_assoc();
	
	$sql= "SELECT * from sec_securedsigning sec INNER JOIN sec_securedsigning_cstm secc ON sec.id = secc.id_c where secc.status_c = 'Pending' and sec.deleted = 0";
	$res = $db->query($sql);
	 if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
			
			
			//updating the record status to In Progress
		$updateStatus = "Update sec_securedsigning_cstm set status_c = 'In Progress' where id_c = '".$row['id']."'  ";
		$updateRow = $db->query($updateStatus);
			
		require_once('include/upload_file.php');
		require_once('restconfig.php');				

		require_once('custom/modules/CRM_Integration_Log/log_integration_detail.php');				
	
		//	$data = json_decode($row['payload_c'], TRUE);
				//$parent_module = $row['payload_c']['parent_module'];
				//$parent_id = $row['payload_c']['parent_id'];
				//$notes_array =  $row['payload_c']['notes_array'];
				
				
		//getting the list of notes related with secured signing
		$notesSQL = "SELECT n.id,n.file_mime_type,n.filename,n.parent_id,n.parent_type, nc.ss_metadata_c from notes n inner join notes_cstm nc ON n.id = nc.id_c
				   	 where n.parent_id = '".$row['id']."' and n.deleted = 0 and nc.documenttype_c = 'Rebate Form' and nc.note_status_c = 'Active'";
		$notesRes = $db->query($notesSQL);
		$signers_array = array();
		$mySignatories =  array();
			$file ='';
			$i=0;
			$docrefArray = array();
			$listItems =  array();
		while($notesRow = $notesRes->fetch_assoc())
			{		
		
				
					$signerSQL = "select signc.first_name_c, signc.last_name_c,signc.email_c,signc.id_c from notes_sign_signatories_1_c nsign INNER JOIN sign_signatories_cstm signc
									ON nsign.notes_sign_signatories_1sign_signatories_idb = signc.id_c
									where nsign.notes_sign_signatories_1notes_ida = '".$notesRow['id']."' and nsign.deleted = 0
									order by signc.signature_order_c asc";
					$signerRes = $db->query($signerSQL);
					$k = 0;
					while($signerRow = $signerRes->fetch_assoc())
					{
						
						$mySignatories[$k] = array(
							"sugarid" => $signerRow['id_c'],
							"FirstName"=>$signerRow['first_name_c'],
							"LastName"=>$signerRow['last_name_c'],
							"Email"=>$signerRow['email_c'],
						);
						$signers_array[$k] = array(
								"FirstName"=>$signerRow['first_name_c'],
								"LastName"=>$signerRow['last_name_c'],
								"Email"=>$signerRow['email_c'],

						); 
						$k++;
					}
		

					$file = array('file'=> curl_file_create(__DIR__ ."/../../../../../upload/".$notesRow['id'],$notesRow['file_mime_type'],$notesRow['filename']));  //Replace here

				
						/********* Uploading the document(s) to Secured Signing **********/
				
					$url = $apiurlRow['parameter_value']."/Document/uploader";
				
					$GLOBALS['log']->fatal($url);
					$date = new DateTime(date('Y-m-d H:i:s', time()));
					$timestamp = $date->getTimestamp();
					$key = $keyRow['parameter_value'] ;  //Replace here
					$secret = $secretRow['parameter_value'];  //Replace here
					$nonce = uniqid();
					$string = "$key\n$timestamp\n$nonce";
					$signature = hash_hmac('sha256', $string, $secret,TRUE);
					$signature = base64_encode($signature);
					$refer =$referralurlRow['parameter_value'];
					$header = array(
									"Content-Type:multipart/form-data",
									"X-CUSTOM-API-KEY:$key", 
									"X-CUSTOM-SIGNATURE:$signature", 
									"X-CUSTOM-DATE:$timestamp", 
									"X-CUSTOM-NONCE:$nonce",
									"Referer:$refer" ,
									);		
				
					
					 
					$process = curl_init($url);

					curl_setopt($process, CURLOPT_HTTPHEADER, $header);
					curl_setopt($process, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($process, CURLOPT_HEADER, 1);
					curl_setopt($process,CURLOPT_USERAGENT, "Secured Signing SDK 1.4");
					curl_setopt($process, CURLOPT_TIMEOUT, 30);
					curl_setopt($process, CURLOPT_POST, 1);
					curl_setopt($process, CURLOPT_POSTFIELDS, $file);
					curl_setopt($process, CURLOPT_RETURNTRANSFER, 1);



					$docRef = curl_exec($process);
					$header_size = curl_getinfo($process, CURLINFO_HEADER_SIZE);
					$header = substr($docRef, 0, $header_size);
					$body = substr($docRef, $header_size);

					$responsePayload = $docRef;
					$error = curl_error($process);
					$information = curl_getinfo($process);
					curl_close($process); 

					$docRef1= json_decode($body,true);
								
					$docrefArray[$i] =  $docRef1['Reference'];
						$GLOBALS['log']->fatal('KUNAL'.json_encode($docRef));
							
							$GLOBALS['log']->fatal('LIST ITEMS'.$notesRow['ss_metadata_c']);

				
						$listItems = json_decode($notesRow['ss_metadata_c'],true);
				
				
					if(!empty($docRef1['Reference']))
					{
						$updateNote = "Update notes_cstm set document_reference_c ='".$docRef1['Reference']."'  where id_c ='".$notesRow['id']."'";
						$updateNoteRes = $db->query($updateNote);
					}
					else 
					{
													$GLOBALS['log']->fatal('EMPTY DOC REF'.$notesRow['ss_metadata_c']);

							$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Error', failure_reason_c = '".$errors['file_not_found']."' where id_c = '".$row['id']."'  ";
							$updateRow = $db->query($updateStatus);
							log_integration_detail("Secured Signing Integration Logs","error",'Secured Signing Document Upload','',$errors['file_not_found'],$errors['file_not_found'],'',json_encode($responsePayload),'Notes',$notesRow['id']);

							return true;
					}

					
						$i++;
			}
			
			
			/********************* SENDING THE DOCUMENTS FOR EMAIL ***********************/
			
						
			$url = $apiurlRow['parameter_value']."/smarttag/send";

			$date = new DateTime(date('Y-m-d H:i:s', time()));
			$timestamp = $date->getTimestamp();

			$nonce = uniqid();
			$string = "$key\n$timestamp\n$nonce";
			$signature = hash_hmac('sha256', $string, $secret,TRUE);
			$signature = base64_encode($signature);
			$refer =$referralurlRow['parameter_value'];

			$header = array(
							"Content-Type: application/json", 
							"Accept:application/json",
							"X-CUSTOM-API-KEY:$key", 
							"X-CUSTOM-SIGNATURE:$signature", 
							"X-CUSTOM-DATE:$timestamp", 
							"X-CUSTOM-NONCE:$nonce",
							"Referer:$refer" 
			);
			
			
			//getting the list of signers required for a note to sign.
			$expiryStr = "+".$expiryDaysRow['parameter_value']." days";
			
			$GLOBALS['log']->fatal("EXPIRYME AFTER". $expiryStr);
			$data = array(	
							"DocumentReferences" => $docrefArray,
						//	"DueDate"=>$row['expiry_date_c'],
							"DueDate"=>date('Y-m-d',strtotime($expiryStr)),
							"ListItems" =>$listItems ,
							"NotifyUrl" =>$webhookRow['parameter_value']."?myid=".$row['id'],
							"Signers" =>$signers_array
						 
						); //Replace here                                                               
			$data_string = json_encode($data);
			$GLOBALS['log']->fatal("EXPIRYME AFTER DATE".  date('Y-m-d',strtotime($expiryStr)));

			$process = curl_init($url);
			curl_setopt($process, CURLOPT_HTTPHEADER, $header);
			curl_setopt($process, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($process, CURLOPT_HEADER, 1);
			curl_setopt($process,CURLOPT_USERAGENT, "Secured Signing SDK 1.4"); //Replace here, so that we can know it's from you and easy to track the log'
			curl_setopt($process, CURLOPT_TIMEOUT, 30);
			curl_setopt($process, CURLOPT_POST, 1);
			curl_setopt($process, CURLOPT_POSTFIELDS, $data_string);
			curl_setopt($process, CURLOPT_RETURNTRANSFER, 1);
			$return = curl_exec($process);
			$error = curl_error($process);
			$information = curl_getinfo($process);
			$header_size = curl_getinfo($process, CURLINFO_HEADER_SIZE);

			$header =  substr($return, 0, $header_size);
			$body = substr($return, $header_size);

			
			
			
			curl_close($process); 
			$GLOBALS['log']->fatal("FINAL HEADER DATA".json_encode($header));		
				$GLOBALS['log']->fatal("FINAL RESPONSE".json_encode($body));		

			$GLOBALS['log']->fatal("FINAL REQUEST DATA".$data_string);		
			
			if(strpos($header,"200 OK")!==false)
			{
					$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Sent' , failure_reason_c = '' where id_c = '".$row['id']."'  ";
					$updateRow = $db->query($updateStatus);
			/*
					$signers_key = json_decode($body,true);
			
							$GLOBALS['log']->fatal("MYLIST0".json_encode($signers_key));

				//update the signing key
					foreach($signers_key as $key1)
					{
												$GLOBALS['log']->fatal("MYLIST1");

						foreach($key1 as $list)
						{			
						$GLOBALS['log']->fatal("MYLIST2");

								foreach($list as $signer)
								{
										$GLOBALS['log']->fatal("MYLIST".json_encode($signer));
															
										foreach($mySignatories as $mysigner){
											if($signer['Email'] == $mysigner['Email'])
											{
												$GLOBALS['log']->fatal("SIGNING KEY".$signer['SigningKey']. json_encode($signer));
												$updateStatus = "Update sign_signatories_cstm set document_url_c = 'http://10.90.90.81/SCM_DOCTORS_DEV/embeddedSecuredSign.html?signing_key=',signing_key_c ='' where id_c = '".$mysigner['id']."'  ";
												$updateRow = $db->query($updateStatus);
											}
										}
									
								}
								
							
							
						}
								
					}
				*/
			
			}
			else
			{
				
				//delete the document if anything fails
				
				
				foreach($docrefArray as $doc)
				{
					$GLOBALS['log']->fatal('Inside for each for delete document ref' .$doc );
					$url = $apiurlRow['parameter_value']."/Document/".$doc;
					$ch = curl_init();
					curl_setopt($ch, CURLOPT_URL, $url);
					curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					$result = curl_exec($ch);
				//	$result = json_decode($result);
					curl_close($ch);

					
				}
				$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Error', failure_reason_c = '".$body."' where id_c = '".$row['id']."'  ";
				$updateRow = $db->query($updateStatus);
				log_integration_detail("Secured Signing Integration Logs","error",'Secured Signing Document Upload','',$errors['metadata_issue'],$body,'','','','sec_SecuredSigning',$row['id']);
	

			}
				
		}	
	 }
	 else
	 {
		 
		 $GLOBALS['log']->fatal('No record in Pending State for Secured Signing');

	 }
    return true;
}
