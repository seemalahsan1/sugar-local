<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class generateDocuments extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
                'reqType' => 'GET',

                //endpoint path
                'path' => array('sec_SecuredSigning', 'generateDocuments'),

                //endpoint variables
                'pathVars' => array('', ''),
				//'jsonParams' => array('notes_array'),

                //method to call
                'method' => 'generateDocumentsFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'get Price Data',
            ),
        );
    }
 //function to make cURL request
  
    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
	public function generateDocumentsFunc($api, $args)
	{	
			
			$db = $GLOBALS['db'];
 	//Fetching the parameters needed in header for Authentication	
	$keySQL= "Select parameter_value from cp_configuration_parameters where name ='Secured Signing Key' and deleted = 0 ";
	$keyResult =  $db->query($keySQL);
	$keyRow = $keyResult->fetch_assoc();
	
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
	
	$sql= "SELECT * from sec_securedsigning sec INNER JOIN sec_securedsigning_cstm secc where status_c = 'Sent' and sec.deleted = 0";
	$res = $db->query($sql);
	 if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
			
			
			//updating the record status to In Progress
		$updateStatus = "Update sec_securedsigning_cstm set status_c = 'In Progress' where id_c = '".$row['id']."'  ";
		$updateRow = $db->query($updateStatus);
			
		require_once('include/upload_file.php');
		require_once('restconfig.php');				
			
			
			
		//	$data = json_decode($row['payload_c'], TRUE);
				//$parent_module = $row['payload_c']['parent_module'];
				//$parent_id = $row['payload_c']['parent_id'];
				//$notes_array =  $row['payload_c']['notes_array'];
				
				
		//getting the list of notes related with secured signing
		$notesSQL = "SELECT n.id,n.file_mime_type,n.filename,n.parent_id,n.parent_type from notes n
				   	 where n.parent_id = '".$row['id']."' and n.deleted = 0";
		$notesRes = $db->query($notesSQL);
		$signers_array = array();
			$file ='';
			$i=0;
			$docrefArray = array();
		while($notesRow = $notesRes->fetch_assoc())
			{		
		
				
					$signerSQL = "select signc.first_name_c, signc.last_name_c,signc.email_c from notes_sign_signatories_1_c nsign INNER JOIN sign_signatories_cstm signc
									ON nsign.notes_sign_signatories_1sign_signatories_idb = signc.id_c
									where nsign.notes_sign_signatories_1notes_ida = '".$notesRow['id']."' and nsign.deleted = 0
									order by signc.signature_order_c asc";
					$signerRes = $db->query($signerSQL);
					$k = 0;
					while($signerRow = $signerRes->fetch_assoc())
					{
						
						$signers_array[$k] = array(
								"FirstName"=>$signerRow['first_name_c'],
								"LastName"=>$signerRow['last_name_c'],
								"Email"=>$signerRow['email_c'],

						); 
						$k++;
					}
		
					$path = __DIR__ ."../../../../../../upload/".$notesRow['id'];
					$GLOBALS['log']->fatal('KUNAL file path'. $path);

					$file = array('file'=> curl_file_create(__DIR__ ."/../../../../../../upload/".$notesRow['id'],$notesRow['file_mime_type'],$notesRow['filename']));  //Replace here
					$GLOBALS['log']->fatal('KUNAL file file'. json_encode($file));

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


					$error = curl_error($process);
					$information = curl_getinfo($process);
					curl_close($process); 

					$docRef1= json_decode($body,true);
								
					$docrefArray[$i] =  $docRef1['Reference'];
						$GLOBALS['log']->fatal('KUNAL'.$docRef);
					
					
					if(!empty($docRef1['Reference']))
					{
						$updateNote = "Update notes_cstm set document_reference_c ='".$docRef1['Reference']."'  where id_c ='".$notesRow['id']."'";
						$updateNoteRes = $db->query($updateNote);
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
		
			
		
			$data = array(	
							"DocumentReferences" => $docrefArray,
							"Embedded" =>true,
							"DueDate"=>$row['expiry_date_c'],
							"NotifyUrl" =>$webhookRow['parameter_value']."?myid=".$row['id'],
							"Signers" =>$signers_array
						
						); //Replace here                                                               
			$data_string = json_encode($data);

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
	
			$GLOBALS['log']->fatal("FINAL REQUEST DATA".$data_string);		
			
			if(strpos($header,"200 OK")!==false)
			{
					$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Sent', failure_reason_c = '' where id_c = '".$row['id']."'  ";
					$updateRow = $db->query($updateStatus);
			
			}
			else
			{
				$updateStatus = "Update sec_securedsigning_cstm set status_c = 'Error', failure_reason_c = '".$body."' where id_c = '".$row['id']."'  ";
				$updateRow = $db->query($updateStatus);
			}
			
			$signers_key = json_decode($body,true);
			
			//get current logged in user.
			global $current_user;

			$User = new User();  //user object
			$User->retrieve($current_user->id); //retrieve user data
			$email_add = $User->email1; //get user email address
		//	return $email_add;
			
			
			$signers_key_array = array();
			//checking if currently logged in user is authorised to sign or not.
			foreach($signers_key as $key1)
			{
				foreach($key1 as $list)
				{
				
			//	$GLOBALS['log']->fatal("MYLIST".json_encode($list));
				
				
						$b = 0;
						foreach($list as $signer)
						{
				$GLOBALS['log']->fatal("MYLIST".json_encode($signer));



				
						if($signer['Email'] == $email_add)
							{
								$signers_key_array[$b]= $signer['SigningKey'];
								$b++;
							}
							
						}
						
					
					
				}
						
			}
			return array(
				"key"=> $key, //Replace here
				"secret"=> $secret,
				"signing_key" => $signers_key_array
			);
			
			
			//return $signers_key[0]['Signers'][0]['SigningKey'];
				
		}	
	 }
	 else
	 {
		 
		 return "No record in Pending State for Secured Signing";
		 $GLOBALS['log']->fatal('No record in Pending State for Secured Signing');

	 }
			
		
		
	
					
	}
							
}