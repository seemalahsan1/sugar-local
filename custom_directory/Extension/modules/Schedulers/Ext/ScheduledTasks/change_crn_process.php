<?php
require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

array_push($job_strings, 'change_crn_process');

function change_crn_process()
{
	$GLOBALS['log']->fatal("In CRN Schedule  Process");
	$sql = "SELECT 
			A.id
		FROM
			leads A
				LEFT JOIN
			leads_cstm B ON A.id = B.id_c
				LEFT JOIN
			mem_membership_leads_c C ON C.mem_membership_leadsleads_idb = A.id
				AND C.deleted = 0
				LEFT JOIN
			mem_membership D ON D.id = C.mem_membership_leadsmem_membership_ida
				AND D.deleted = 0
		WHERE
			A.deleted = 0
				AND A.status = 'ConvertedToMembership'
				AND B.membernumber_c IS NOT NULL
				AND B.membernumber_c != ''
				AND (D.id IS NULL OR D.id = '')
				limit 0 , 100 ";

	$lead_result = $GLOBALS['db']->query($sql);
	$GLOBALS['log']->fatal("Sql is " . $sql . " and number of rows is " . mysqli_num_rows($lead_result));

	if (mysqli_num_rows($lead_result) > 0) {
		while ($row = $lead_result->fetch_assoc()) {
			try {
				$GLOBALS['log']->fatal("in while loop " .  json_encode($row));
				$lead_bean = "";
				$lead_bean = BeanFactory::retrieveBean("Leads", $row['id']);
				$GLOBALS['log']->fatal($lead_bean->id . " lead : start");
				if (!empty($lead_bean)) {
					$GLOBALS['log']->fatal("in while loop, Got lead bean  " .  $lead_bean->id);
					$res = remainingLeadConversionProcess($lead_bean);
					if ($res["status"] == 'Ok') {
						$GLOBALS['log']->fatal($lead_bean->id . " lead : processed");
					}
				}
			} catch (Exception $e) {
				$GLOBALS['log']->fatal("Error while running job change_crn_process for bean :" . $lead_bean->id, $e->getMessage(), $e->getTraceAsString());
			}
		}
	}

	return true;
}

function remainingLeadConversionProcess($lead_bean)
{
	$function_response["status"] = "Error";
	global $db, $current_user;
	$brand_select = $lead_bean->brand_select_c;
	$member_id = $lead_bean->membernumber_c;
	$sql = "select nab_client_id_c, nab_xml_url_c, nab_client_pwd_c,membershipidlength_c,membershipidrangecode_c  from br_brand A, br_brand_cstm B
							where A.id=B.id_c and B.brand_c='$brand_select' Limit 1";
	$result_nab = $GLOBALS['db']->query($sql);

	$row_nab = $result_nab->fetch_assoc();

	$set_url = array();
	$set_url['NAB_XML_URL'] = $row_nab['nab_xml_url_c'];
	$set_url['NAB_CLIENT_ID'] = $row_nab['nab_client_id_c'];
	$set_url['NAB_CLIENT_PWD'] = $row_nab['nab_client_pwd_c'];
	$set_url['MembershipIDLength'] = $row_nab['membershipidlength_c'];
	$set_url['MembershipIDRangeCode'] = $row_nab['membershipidrangecode_c'];
	$newC = new CRMS_Hambs($brand_select);
	$membership_details = $newC->getMembership($member_id);
	$GLOBALS['log']->fatal("Get membership response " . json_encode($membership_details, 1));
	/// if add membership is successful
	if (!empty($membership_details) && !empty($membership_details['membership'])) {
		if ($membership_details['membership']['membershipId'] != null or !empty($membership_details['membership']['membershipId'])) {
			///common update
			$membershipbean = BeanFactory::newBean('mem_Membership');
			$lead_bean->status = 'ConvertedToMembership';
			$lead_bean->membership_converted_c = 1;

			$query = 'SELECT parameter_value FROM cp_configuration_parameters WHERE name = "App Support Staff" AND deleted = 0';
			$teamName = $GLOBALS['db']->getOne($query);
			$query = new SugarQuery();
			$query->from(BeanFactory::newBean('Teams'), ['alias' => 't']);
			$query->joinTable('team_memberships', ['alias' => 'tm'])->on()->equalsField("t.id", "tm.team_id");
			$query->select(array('tm.user_id'));
			$query->where()->equals('t.name', $teamName)->equals('t.deleted', 0)->equals('tm.deleted', 0);
			$result = $query->execute();
			$usersIds = array_column($result, 'user_id');
			if (!in_array($current_user->id, $usersIds)) {
				// $lead_bean->user_id_c = $current_user->id;
				$GLOBALS['log']->fatal(" Sold By was blank, so applying assigned user ID - " .  $current_user->id);
			}

			if ($lead_bean->lead_source == "Web Application") {
				// $lead_bean->user_id_c = $lead_bean->assigned_user_id;
				$GLOBALS['log']->fatal(" User was created from Web application so applying assigned to -> sold by " . $lead_bean->assigned_user_id);
			}
			$GLOBALS['log']->fatal(" Sold By IS FINALLY SET AS - " .  $lead_bean->user_id_c);
			$lead_bean->mem_membership_leads_name = $membership_details['membership']['membershipId'];
			$lead_bean->membernumber_c = $membership_details['membership']['membershipId'];
			$lead_bean->membership_creation_datetime_c = gmdate("Y-m-d hh:mi:ss");

			$membershipbean->membership_id = $membership_details['membership']['membershipId'];
			$membershipbean->cover_status = "Active";
			$membershipbean->effective_date =   $lead_bean->join_date_c;
			$membershipbean->join_date =  $lead_bean->join_date_c;
			$membershipbean->membership_frequency =  $lead_bean->frequency_c;
			$membershipbean->membership_id_range_code = $set_url['MembershipIDRangeCode'];
			$membershipbean->product_rate_code_c = $lead_bean->product_rate_code_c;
			$membershipbean->product_rate_code_desc_c = $lead_bean->product_rate_code_desc_c;
			$membershipbean->brand_select_c = $lead_bean->brand_select_c;

			//CRM_KUNAL STARTS -- Changes to add the rebate fields filled from Leads on conversion to membership

			$membershipbean->home_address_street_c = $lead_bean->primary_address_street;
			$membershipbean->home_address_city_c = $lead_bean->primary_address_city;
			$membershipbean->home_address_postalcode_c = $lead_bean->primary_address_postalcode;
			$membershipbean->home_address_state_c = $lead_bean->primary_address_state;

			$membershipbean->postal_address_street_c = $lead_bean->alt_address_street;
			$membershipbean->postal_address_city_c = $lead_bean->alt_address_city;
			$membershipbean->postal_address_postalcode_c = $lead_bean->alt_address_postalcode;
			$membershipbean->postal_address_state_c = $lead_bean->alt_address_state;

			$membershipbean->mobile_phone_c = $lead_bean->phone_mobile;
			$membershipbean->office_phone_c = $lead_bean->phone_work;

			$membershipbean->send_visa_sms_c = $lead_bean->send_vis_sms_c;

			$membershipbean->medicare_card_type_c = $lead_bean->medicare_card_type_c;
			$membershipbean->medicare_expiry_day_c = $lead_bean->medicare_expiry_day_c;

			$membershipbean->medicare_card_number_c = $lead_bean->medicarecardnumber_c;
			$membershipbean->medicarecard_expiry_month_c = $lead_bean->medicarecardexpirymonth_c;
			$membershipbean->medicarecard_expiry_year_c = $lead_bean->medicarecardexpiryyear_c;

			$membershipbean->address_effective_date_c =  $lead_bean->join_date_c;

			//CRM_KUNAL ENDS
			if ($lead_bean->is_rebate_applicant_c == "yes") {
				$membershipbean->flg_trigger_rebate_c = 1;
				$membershipbean->flg_rebate_process_status_c = 'Pending';
			}

			///end of common update


			//update lead record values if membership is created
			if (!empty($membership_details['membership']['membershipId'])) {
				$membershipbean->cover_status = $membership_details['membership']['healthCover']['coverStatus'];
				$membershipbean->effective_date =  $membership_details['membership']['healthCover']['effectiveDate'];
				$membershipbean->join_date = $membership_details['membership']['healthCover']['joinDate'];
				$membershipbean->due_date = $membership_details['membership']['contribution']['dueDate'];
				$membershipbean->membership_frequency = $membership_details['membership']['contribution']['frequency'];
				$membershipbean->product_rate_code_c =  $membership_details['membership']['healthCover']['rateCode'];
				$membershipbean->paid_to_date = $membership_details['membership']['contribution']['paidToDate'];
				// Vikram Check below is it special condition i.e. when credit card ?
			} else {
				$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process::addMembership", "Canno getMember after creation", $function_response["error_msg"], $function_response["error_msg"], json_encode($member_id), json_encode($membership_details), "Leads", $lead_bean->id);
			}

			$membershipbean->save();
			$lead_bean->mem_membership_leadsmem_membership_ida =  $membershipbean->id;

			if (!empty($lead_bean->temp_crn_number_c) && empty($lead_bean->crn_number_c) && $lead_bean->debit_account_type_c == 'Credit Card') {

				///start of credit card block
				$temp_final_crn = getCRN($lead_bean->membernumber_c, $set_url['MembershipIDLength']);

				$current_timestamp = gmdate('YmdHis') . '000' . '+600';
				$message_id = uniqid("", true);

				$arguments = '<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id . '</messageID> <messageTimestamp>' . $current_timestamp . '</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>' . $set_url['NAB_CLIENT_ID'] . '</merchantID> <password>' . $set_url['NAB_CLIENT_PWD'] . '</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>editcrn</actionType> <periodicType>5</periodicType> <crn>' . $lead_bean->temp_crn_number_c . '</crn> <newcrn>' . $temp_final_crn . '</newcrn></PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
				$curl_request = curl_init($set_url['NAB_XML_URL']);
				$returnHeaders = false;
				curl_setopt($curl_request, CURLOPT_POST, 1);
				//curl_setopt($curl_request, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
				curl_setopt($curl_request, CURLOPT_HTTPHEADER, array('Content-type: application/xml', 'Content-length: ' . strlen($arguments)));
				curl_setopt($curl_request, CURLOPT_SSL_VERIFYPEER, 0);
				curl_setopt($curl_request, CURLOPT_SSL_VERIFYHOST, 0);
				curl_setopt($curl_request, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl_request, CURLOPT_FOLLOWLOCATION, 0);
				curl_setopt($curl_request, CURLOPT_POSTFIELDS, $arguments);
				$result = curl_exec($curl_request);
				curl_close($curl_request);

				if ($result == "") {
					$GLOBALS['log']->fatal("Not Getting any response from NAB against Fingerprint API :" . $lead_bean->id);

					$GLOBALS['log']->fatal("API-NAB", "Error", "change_crn_process: addMembership", "Null", "Null response from NAB", "Null response from NAB", $arguments, $result, "Leads", $lead_bean->id);
				} else {
					$xml = simplexml_load_string($result); ///or die("Error: Cannot create object");

					if ($xml->Periodic->PeriodicList->PeriodicItem->responseCode == "00" && $xml->Periodic->PeriodicList->PeriodicItem->successful == "yes") {
						$lead_bean->crn_number_c = $temp_final_crn;
					} else {

						$GLOBALS['log']->fatal("Get Eror Resoponse Against editing CRN :" . $lead_bean->id);
						$GLOBALS['log']->fatal("API-NAB", "Error", "change_crn_process : addMembership", $xml->Periodic->PeriodicList->PeriodicItem->responseCode, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $arguments, $result, "Leads", $lead_bean->id);
					}
				}
			} ///end of credit card block


			$lead_bean->save();

			$membershipbean->load_relationship('mem_membership_contacts');

			//adding relationships from leads to membership
			$sql = "select * from   leads_contacts_1_c lc  where lc.leads_contacts_1leads_ida ='" . $lead_bean->id . "' and deleted = 0";
			$relatedContactsResult = $db->query($sql);

			while ($relatedContactsResultRow =  $relatedContactsResult->fetch_assoc()) {
				$membershipbean->mem_membership_contacts->add($relatedContactsResultRow['leads_contacts_1contacts_idb']);

				//CRM_KUNAL STARTS
				$membershipPerson = $membership_details['membership']['membershipPersons'];

				foreach ($membershipPerson as $memPerson) {
					$personBean = BeanFactory::retrieveBean('Contacts', $relatedContactsResultRow['leads_contacts_1contacts_idb']);

					if (
						$personBean->first_name == $memPerson['person']['givenName']
						and $personBean->last_name == $memPerson['person']['surname']
					) {

						$personBean->hambs_person_id_c = $memPerson['person']['personId'];
						$personBean->save();
					}
				}
				//CRM_KUNAL ENDS
			}

			$membershipbean->save();
			$function_response["status"] = "Ok";
			$function_response["success_msg"] = "The membership has been created with ID:" . $membership_details['membership']['membershipId'];
			if (empty($membership_details)) {
				$function_response["success_msg"] = $function_response["success_msg"] . ". However, cannot retrieve membership detail from HAMBS. Please check on HAMBS to make sure member has been created successully";
			}

			return $function_response;
		} // end of /// if addmembership return non null response 
		else  //// addmembership throw error
		{
			$error_msg = "error: ";
			$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process: addMembership", 'CRMS Error', $error_msg, $error_msg, json_encode($membership_details), json_encode($membership_details), "Leads", $lead_bean->id);
			return $function_response;
		}   /// end of addmembership throw error
	} else {
		$error_msg = "error: ";
		$GLOBALS['log']->fatal("API-HAMBS", "Error", "change_crn_process: addMembership", 'CRMS Error', $error_msg, $error_msg, json_encode($membership_details), json_encode($membership_details), "Leads", $lead_bean->id);
		return $function_response;
	}
}

function getCRN($memberid, $length)
{
	$memberid = $memberid . calculate_luhn($memberid);

	if ($length > strlen($memberid)) {
		return str_pad($memberid, $length, "0", STR_PAD_LEFT);
	} else {
		return $memberid;
	}
}

function calculate_luhn($card_number)
{
	$digits = str_split($card_number);
	$n = count($digits);
	$sum = 0;
	$dbl = true;
	for ($i = $n - 1; $i >= 0; $i--) {
		$digit = $digits[$i];
		if ($dbl) {
			$digit = $digit * 2;
			if ($digit >= 10) $digit -= 9;
		}
		$dbl = !$dbl;
		$sum += $digit;
	}

	$sum = $sum * 9;
	return (int)substr($sum, -1, 1);
}
