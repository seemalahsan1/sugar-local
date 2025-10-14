<?php

array_push($job_strings,'processMembershipForRebate');


function processMembershipForRebate()
{
 


	$errors =  array(
		
	'file_not_found' => 'Unable able to upload the document / Unable to read the file as it is not found or has errors.',
	'metadata_issue' => 'Error sending the metadata for the document. Please check',
	'delete_issue' => 'Unable to delete the document'
	);
	
    $db = $GLOBALS['db'];
    $GLOBALS['log']->fatal('Inside process Membership for Rebate');
	
	
		require_once('include/utils.php');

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
	
	$sql= "SELECT * from mem_membership mem INNER JOIN mem_membership_cstm memc ON mem.id = memc.id_c where memc.flg_trigger_rebate_c = 1 and mem.deleted = 0 and memc.flg_rebate_process_status_c = 'Pending'   ";
	$res = $db->query($sql);
	 if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {

		//updating the record status to In Progress
			$updateStatus = "Update mem_membership_cstm set flg_rebate_process_status_c = 'In Progress' where id_c = '".$row['id']."'";
			$updateRow = $db->query($updateStatus);
			
			$memberShipBean = BeanFactory::retrieveBean('mem_Membership',$row['id']);
			$leadBean = BeanFactory::retrieveBean('Leads',$memberShipBean->mem_membership_leadsleads_idb);
			
			try{
			// Creating the Secured Signing Record and link it to memberShip
			
			$id= create_guid();
			$insertSecSQL = "Insert into sec_securedsigning(id,name,date_entered,date_modified,assigned_user_id,team_id) values('$id','$memberShipBean->name',now(),now(),1,1)";
			$insertSecRow = $db->query($insertSecSQL);

			$expiryDaysSQL= "Select parameter_value from cp_configuration_parameters where name ='SS Rebate Expiry Days' and deleted = 0 ";
			$expiryDaysResult =  $db->query($expiryDaysSQL);
			$expiryDaysRow = $expiryDaysResult->fetch_assoc();
	
			$expiryStr = "+".$expiryDaysRow['parameter_value']." days";
			
			$insertSecSQL = "Insert into sec_securedsigning_cstm(id_c,status_c,expiry_date_c) values('$id','Pending','".date('Y-m-d',strtotime($expiryStr))."')";
			$insertSecRow = $db->query($insertSecSQL);
			
			$insertSecSQL = "Insert into mem_membership_sec_securedsigning_1_c(id,date_modified,mem_membership_sec_securedsigning_1mem_membership_ida, mem_membership_sec_securedsigning_1sec_securedsigning_idb,deleted)values(uuid(),now(),'$memberShipBean->id','$id',0)";
			$insertSecRow = $db->query($insertSecSQL);
			
			$metadata = '[';

				$relatedBeans = '';
				$signid= '';
				$primaryMemberGender = '';
				$GLOBALS['log']->fatal("GETTING MEMBERSHIP PERSON");
			
			$mainMemberBean = null;
				
			//GET ALL THE Membership persons for Membership
				if($memberShipBean->load_relationship('mem_membership_contacts'))
				{
						$relatedBeans = $memberShipBean->mem_membership_contacts->getBeans();	
							
						foreach($relatedBeans as $person)
						{
							$GLOBALS['log']->fatal("GETTING MEMBERSHIP PERSON".$person->relationship_code_c);
							
							//create primary person as signatory only
							if($person->relationship_code_c == 'Membr'){
									
									//CREATE SIGNATORY Record
									$mainMemberBean = $person;
									
									$primaryMemberGender = $person->gender_c;
									$primaryMemberGender = substr($primaryMemberGender,0,1);
									$signid= create_guid();
									$insertSignSQL = "Insert into sign_signatories(id,date_entered,date_modified,name,deleted,assigned_user_id,team_id) values ('$signid',now(),now(),concat('$person->first_name','$person->last_name'),0,1,1)";
									$GLOBALS['log']->fatal($insertSignSQL);
									$insertSignRow = $db->query($insertSignSQL);
									
									$insertSignSQL = "Insert into sign_signatories_cstm(id_c,email_c,first_name_c,last_name_c,signature_order_c) values ('$signid','$person->email1','$person->first_name','$person->last_name',1)";
									$GLOBALS['log']->fatal($insertSignSQL);
									$insertSignRow = $db->query($insertSignSQL);
													
							}
							$dependant = 'N';
							if($person->ischilddependant_c)
								$dependant = 'Y';
							
							$gender = $person->gender_c;
							$gender = substr($gender,0,1);
							$metadata.='{"ClientField":"fname_'.$person->id.'", "Item":"'.$person->first_name.'","Value":"'.$person->first_name.'"},
										{"ClientField":"lname_'.$person->id.'", "Item":"'.$person->last_name.'","Value":"'.$person->last_name.'"},
										{"ClientField":"dob_'.$person->id.'", "Item":"'.$person->birthdate.'","Value":"'.$person->birthdate.'"},									
										{"ClientField":"gender_'.$person->id.'", "Item":"'.$gender.'","Value":"'.$gender.'"},
										{"ClientField":"dependant_'.$person->id.'", "Item":"'.$dependant.'","Value":"'.$dependant.'"},

							';
							
						}
						
						
						
						
				}
				
				
				//Delete the existing note / set them inactive of note type rebate form
				
				if($memberShipBean->load_relationship('mem_membership_notes_1'))
				{
					
					$relatedBeans = $memberShipBean->mem_membership_notes_1->getBeans();	
							
					if(!empty($relatedBeans)){
						foreach($relatedBeans as $note)
							{
								$note->note_status_c = 'Inactive';
								$note->save();
							}
				
					}
					
					//Create Metadata for Note

					$name = $mainMemberBean->first_name." ".$mainMemberBean->last_name;
				
					$home_address = $memberShipBean->home_address_street_c;
					$postal_address = $memberShipBean->postal_address_street_c;
				
					$medicarenumber = $memberShipBean->medicare_card_number_c;
					
					
					$GLOBALS['log']->fatal("Testing date format KC".$memberShipBean->join_date);
					
					$medicare_expiry = '';
					if($memberShipBean->medicare_card_type_c == "Blue")
					{
						
						$medicare_expiry = $memberShipBean->medicare_expiry_day_c."/".$memberShipBean->medicarecard_expiry_month_c."/".$memberShipBean->medicarecard_expiry_year_c;

					}else{
							
						$medicare_expiry = $memberShipBean->medicarecard_expiry_month_c."/".$memberShipBean->medicarecard_expiry_year_c;
					}
					
					$joinDateSQL= "Select join_date from mem_membership where id = '".$memberShipBean->id."' and deleted = 0 ";
					$joinDateResult =  $db->query($joinDateSQL);
					$joinDateRow = $joinDateResult->fetch_assoc();
	
					
					if(!empty($memberShipBean->mobile_phone_c) and empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 {"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->mobile_phone_c.'","Value":"'.$memberShipBean->mobile_phone_c.'"},
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},

					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					else if(empty($memberShipBean->mobile_phone_c) and !empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 [{"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->office_phone_c.'","Value":"'.$memberShipBean->office_phone_c.'"},							
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},
					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					else if(!empty($memberShipBean->mobile_phone_c) and !empty($memberShipBean->office_phone_c)){
					$metadata.= '
					 [{"ClientField":"name_'.$memberShipBean->id.'", "Item":"'.$name.'","Value":"'.$name.'"},
					  {"ClientField":"resi_address_'.$memberShipBean->id.'", "Item":"'.$home_address.'","Value":"'.$home_address.'"},
					  {"ClientField":"postal_address_'.$memberShipBean->id.'", "Item":"'.$postal_address.'","Value":"'.$postal_address.'"},
					  {"ClientField":"membershipno_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->membership_id.'","Value":"'.$memberShipBean->membership_id.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->mobile_phone_c.'","Value":"'.$memberShipBean->mobile_phone_c.'"},
					  {"ClientField":"contact_number_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->office_phone_c.'","Value":"'.$memberShipBean->office_phone_c.'"},							
					  {"ClientField":"dob_'.$memberShipBean->id.'", "Item":"'.$leadBean->birthdate.'","Value":"'.$leadBean->birthdate.'"},
					  {"ClientField":"resi_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_city_c.'","Value":"'.$memberShipBean->home_address_city_c.'"},
					  {"ClientField":"resi_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_state_c.'","Value":"'.$memberShipBean->home_address_state_c.'"},
					  {"ClientField":"resi_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->home_address_postalcode_c.'","Value":"'.$memberShipBean->home_address_postalcode_c.'"},
					  {"ClientField":"gender_'.$memberShipBean->id.'", "Item":"'.$primaryMemberGender.'","Value":"'.$primaryMemberGender.'"},

					  {"ClientField":"postal_suburb_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_city_c.'","Value":"'.$memberShipBean->postal_address_city_c.'"},
					  {"ClientField":"postal_state_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_state_c.'","Value":"'.$memberShipBean->postal_address_state_c.'"},
					  {"ClientField":"postal_postcode_'.$memberShipBean->id.'", "Item":"'.$memberShipBean->postal_address_postalcode_c.'","Value":"'.$memberShipBean->postal_address_postalcode_c.'"},
					  {"ClientField":"medicare_no_'.$memberShipBean->id.'", "Item":"'.$medicarenumber.'","Value":"'.$medicarenumber.'"},
					  {"ClientField":"join_date_'.$memberShipBean->id.'", "Item":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'","Value":"'.date('d/m/Y',strtotime($joinDateRow['join_date'])).'"},
					  {"ClientField":"medicare_validto_'.$memberShipBean->id.'", "Item":"'.$medicare_expiry.'","Value":"'.$medicare_expiry.'"}


					  ]';
					}
					

				
					//Create a new note of note type rebate form and attach a signatory to it.
					$noteBean = BeanFactory::newBean('Notes');
					$noteBean->parent_type= 'sec_SecuredSigning';
					$noteBean->parent_id = $id;
					$noteBean->name = 'Government_Rebate_Form_'.$mainMemberBean->first_name."_".$mainMemberBean->last_name; 
					$noteBean->note_status_c = 'Active';
					$noteBean->file_mime_type ='application/pdf';
					$noteBean->ss_metadata_c = $metadata;
					$noteBean->filename = $noteBean->name.".pdf";
					$noteBean->documenttype_c = 'Rebate Form';
					$noteBean->save();
					
					if($noteBean->load_relationship('notes_sign_signatories_1'))
					{
						$noteBean->notes_sign_signatories_1->add($signid);
					}
					
					$memberShipBean->mem_membership_notes_1->add($noteBean->id);
				
				
					
					
					//CREATING AN attached for note FOR REBATE FORM
					
					$pdfTemplateSQL = "Select * from pdfmanager where name ='Government Rebate Form' and deleted = 0";
					$pdfTemplateResult = $db->query($pdfTemplateSQL);
					$pdfTemplateRow = $pdfTemplateResult->fetch_assoc();
					
					require_once('include/Sugarpdf/SugarpdfFactory.php');
					$_REQUEST['pdf_template_id'] = $pdfTemplateRow['id'];
											
			//	require_once('custom/modules/mem_Membership/sugarpdf/sugarpdf.pdfmanager.php');
				require_once('custom/include/Sugarpdf/sugarpdf/sugarpdf.pdfmanager2.php');
					
					
					
					//$sugarpdfBean = new mem_MembershipSugarpdfPdfmanager($memberShipBean, array());
					$sugarpdfBean = new SugarpdfPdfmanager2($memberShipBean, array());
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT");
					
					$sugarpdfBean->process();
					$cachefile = "upload/".$noteBean->id;
					$temp2 =  $sugarpdfBean->Output('','S');
					
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT");
					
						$fp = fopen($cachefile, 'w');
						fwrite($fp, $temp2);
						fclose($fp);
					
						if($fp == null)
						throw new Exception('Cannot Create a note');
					
					
					$GLOBALS['log']->fatal("WAKANDA IN ATTACHMENT CLOSED");
					
					ob_end_flush();
				
				}

				
				//update the membership record to processed 
			$updateStatus1 = "Update mem_membership_cstm set flg_rebate_process_status_c = 'Processed' where id_c = '".$row['id']."' ";
			$updateRow1 = $db->query($updateStatus1);
			
			$memberShipBean->flg_rebate_process_status_c = 'Processed';

			
			}
			catch(Exception $e)
			{
							$memberShipBean->flg_rebate_process_status_c = 'Error';

			}
		}	

	 }
	 else
	 {
		 
		 $GLOBALS['log']->fatal('No membership records found for Secured Signing (Rebate)');

	 }
	
	     return true;

}
