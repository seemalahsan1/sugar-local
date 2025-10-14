<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

class getMembershipDetails extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request type
				'reqType' => 'GET',

				//endpoint path
				'path' => array('mem_Membership', 'getMembershipDetails', '?'),

				//endpoint variables
				'pathVars' => array('', '', 'data'),

				//method to call
				'method' => 'getMembershipDetailFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'Get Member Ship Detail and refresh information',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function getMembershipDetailFunc($api, $args)
	{

		global $db;
		$id = $args['data'];
		$membership_bean = BeanFactory::retrieveBean("mem_Membership", $id);

		if (!empty($membership_bean) && $membership_bean->membership_id <> '') {
			$brand_select = $membership_bean->brand_select_c;
			$membership_id = $membership_bean->membership_id;
			$GLOBALS['log']->fatal("Input Membership Id is : " . $membership_id);
			$newC = new CRMS_Hambs($brand_select);
			$membership_details = $newC->getMembership($membership_id);
			$communication_group_details = $newC->getMembershipCommGrp('Membership');
			$personal_communication_group_details = $newC->getMembershipCommGrp('Person');
			$membership_communication_array = array();
			if (is_array($communication_group_details) && is_array($communication_group_details['communicationGroups'])) {
				foreach ($communication_group_details['communicationGroups'] as $member_comm_grup) {
					$membership_communication_array[$member_comm_grup['communicationGroupId']]['Description'] = $member_comm_grup['description'];
					if (
						is_array($member_comm_grup) && is_array($member_comm_grup['communicationGroupMedia'])
						&& is_array($member_comm_grup['communicationGroupMedia']['communicationMedium'])
					) {
						foreach ($member_comm_grup['communicationGroupMedia']['communicationMedium']  as $member_comm_medium) {
							$membership_communication_array[$member_comm_grup['communicationGroupId']][$member_comm_medium['communicationMediumId']]['Description'] = $member_comm_medium['description'];
						}
					}
				}
			}
			$GLOBALS['log']->fatal("Membership Communication Array Result "  . json_encode($membership_communication_array));
			$GLOBALS['log']->fatal(json_encode($personal_communication_group_details));
			$personal_communication_array = array();
			if (is_array($personal_communication_group_details) && is_array($personal_communication_group_details['communicationGroups'])) {
				foreach ($personal_communication_group_details['communicationGroups'] as $person_comm_grup) {
					$personal_communication_array[$person_comm_grup['communicationGroupId']]['Description'] = $person_comm_grup['description'];
					if (
						is_array($person_comm_grup) && is_array($person_comm_grup['communicationGroupMedia'])
						&& is_array($person_comm_grup['communicationGroupMedia']['communicationMedium'])
					) {
						foreach ($person_comm_grup['communicationGroupMedia']['communicationMedium']  as $person_comm_medium) {
							$personal_communication_array[$person_comm_grup['communicationGroupId']][$person_comm_medium['communicationMediumId']]['Description'] = $person_comm_medium['description'];
						}
					}
				}
			}
			$GLOBALS['log']->fatal("Person Communication Array Result "  . json_encode($personal_communication_array));


			/*******End of  to get person communication group information and formulize that *******/

			if (!empty($membership_details['membership']['membershipId'])) {
				$GLOBALS['log']->fatal("Getting Parameters");
				$membership_bean->isprospectivemembership_c = $membership_details['membership']['isProspectiveMembership'];

				$membership_bean->cover_status = $membership_details['membership']['healthCover']['coverStatus'];
				$membership_bean->effective_date =  $membership_details['membership']['healthCover']['effectiveDate'];
				$membership_bean->join_date = $membership_details['membership']['healthCover']['joinDate'];
				
				$membership_bean->due_date = $membership_details['membership']['contribution']['dueDate'];
				$membership_bean->debit_on_date_c = $membership_details['membership']['contribution']['debitOnDate'];
				$membership_bean->paid_to_date = $membership_details['membership']['contribution']['paidToDate'];
				$membership_bean->membership_frequency = $membership_details['membership']['contribution']['frequency'];
				$membership_bean->frequencyeffectivedate_c = $membership_details['membership']['contribution']['frequencyEffectiveDate'];
				$membership_bean->isrebatedeclarationviewed_c = $membership_details['membership']['contribution']['isRebateDeclarationViewed'];
				$membership_bean->rebatestatus_c = $membership_details['membership']['contribution']['rebateStatus'];
				$membership_bean->rebatestatuseffectivedate_c = $membership_details['membership']['contribution']['rebateStatusEffectiveDate'];
				$membership_bean->rebatepercentage_c = $membership_details['membership']['contribution']['rebatePercentage'];
				if (is_array($membership_details) && is_array($membership_details['membership']) && is_array($membership_details['membership']['addresses'])) {
					foreach ($membership_details['membership']['addresses'] as $address) {
						if ($address['addressType'] == "Home") {
							$membership_bean->home_address_street_c	= $address['line1'];
							$membership_bean->home_address_city_c	= $address['suburb'];
							$membership_bean->home_address_country_c	= $address['countryCode'];
							$membership_bean->home_address_state_c	= $address['stateCode'];
							$membership_bean->home_address_postalcode_c	= $address['postCode'];
							$membership_bean->home_address_effective_date_c	= $address['effectiveDate'];
							$membership_bean->ishomeaddressactive_c	= $address['isActive'];
						} else if ($address['addressType'] == "Postal") {
							$membership_bean->postal_address_street_c	= $address['line1'];
							$membership_bean->postal_address_city_c	= $address['suburb'];
							$membership_bean->postal_address_country_c	= $address['countryCode'];
							$membership_bean->postal_address_state_c	= $address['stateCode'];
							$membership_bean->postal_address_postalcode_c	= $address['postCode'];
							$membership_bean->post_address_effective_date_c	= $address['effectiveDate'];
							$membership_bean->ispostaladdressactive_c	= $address['isActive'];
						}
					}
				}
				if (is_array($membership_details) && is_array($membership_details['membership']) && is_array($membership_details['membership']['phoneNumbers'])) {
					foreach ($membership_details['membership']['phoneNumbers'] as $phone_number) {
						if ($phone_number['phoneNumberType'] == 'Home') {
							$membership_bean->home_phone_c = $phone_number['phoneNumber'];
							$membership_bean->ishomephoneactive_c = $phone_number['isActive'];
						} else if ($phone_number['phoneNumberType'] == 'Work1') {
							$membership_bean->work_phone_c = $phone_number['phoneNumber'];
							$membership_bean->isworkphoneactive_c = $phone_number['isActive'];
						} else if ($phone_number['phoneNumberType'] == 'Mobile1') {
							$membership_bean->mobile_phone_c = $phone_number['phoneNumber'];
							$membership_bean->ismobilephoneactive_c = $phone_number['isActive'];
						}
					}
				}
				$temp_custom = "";
				if (is_array($membership_details) && is_array($membership_details['membership']) && is_array($membership_details['membership']['customProperties'])) {
					foreach ($membership_details['membership']['customProperties'] as $custom_property) {
						$temp_custom = $temp_custom . $custom_property['key'] . " : " . $custom_property['value'] . "\n";
					}
				}
				$membership_bean->custom_property_c = $temp_custom;

				if (is_array($membership_details) && is_array($membership_details['membership']) && is_array($membership_details['membership']['communicationPreferences'])) {
					foreach ($membership_details['membership']['communicationPreferences'] as $communicationpreference) {
						$temp_grp_id =  $communicationpreference['communicationGroupId'];
						$temp_medium_id = $communicationpreference['communicationMediumId'];

						$query = "SELECT A.id FROM cp_communicationpreference A, cp_communicationpreference_cstm B,
												mem_membership_cp_communicationpreference_1_c C, mem_membership D
												where
												A.id=B.id_c
												and
												A.id=C.mem_member8be8ference_idb
												and
												C.mem_membership_cp_communicationpreference_1mem_membership_ida=D.id
												and
												D.id='" . $membership_bean->id . "'
												and
												B.communicationgroupid_c='" . $temp_grp_id . "' 
												and
												B.communicationmediumid_c='" .  $temp_medium_id . "'  limit 1";

						$res = $GLOBALS['db']->query($query);
						$row = $res->fetch_assoc();
						if ($row['id'] <> null and $row['id'] <> '') {
							$preference_bean = BeanFactory::retrieveBean("CP_CommunicationPreference", $row['id']);
							$preference_bean->isparticipating_c = $communicationpreference['isParticipating'];
							$preference_bean->groupid_description_c =  (isset($membership_communication_array[$temp_grp_id]['Description']) ? $membership_communication_array[$temp_grp_id]['Description'] : "");
							$preference_bean->mediumid_description_c = (isset($membership_communication_array[$temp_grp_id][$temp_medium_id]['Description']) ? $membership_communication_array[$temp_grp_id][$temp_medium_id]['Description'] : "");
						} else {
							$preference_bean = BeanFactory::newBean("CP_CommunicationPreference");
							$preference_bean->name = $membership_bean->name . "-" . $temp_grp_id . "-" . $temp_medium_id;
							$preference_bean->communicationgroupid_c = $temp_grp_id;
							$preference_bean->communicationmediumid_c = $temp_medium_id;
							$preference_bean->isparticipating_c = $communicationpreference['isParticipating'];
							$preference_bean->groupid_description_c =  (isset($membership_communication_array[$temp_grp_id]['Description']) ? $membership_communication_array[$temp_grp_id]['Description'] : "");
							$preference_bean->mediumid_description_c = (isset($membership_communication_array[$temp_grp_id][$temp_medium_id]['Description']) ? $membership_communication_array[$temp_grp_id][$temp_medium_id]['Description'] : "");
						}
						if (!empty($preference_bean)) {
							$preference_bean->save();
							if ($membership_bean->load_relationship('mem_membership_cp_communicationpreference_1')) {
								$membership_bean->mem_membership_cp_communicationpreference_1->add($preference_bean->id);
							}
						}
					}
				}

				$membership_bean->groupcodeeffectivedate_c = $membership_details['membership']['group']['effectiveDate'];
				$membership_bean->groupcode_c = $membership_details['membership']['group']['groupCode'];
				$membership_bean->agentcode_c = $membership_details['membership']['agent']['agentCode'];
				$membership_bean->agentcodeeffectivedate_c = $membership_details['membership']['agent']['effectiveDate'];
				$membership_bean->branchcode_c = $membership_details['membership']['branch']['branchCode'];
				$membership_bean->branchcodeeffectivedate_c = $membership_details['membership']['branch']['effectiveDate'];
				$membership_bean->locationcode_c = $membership_details['membership']['site']['locationCode'];
				$membership_bean->sitecode_c = $membership_details['membership']['site']['siteCode'];
				$membership_bean->siteeffectivedate_c = $membership_details['membership']['site']['effectiveDate'];
				$membership_bean->lastclaimid_c = $membership_details['membership']['lastClaim']['claimId'];
				$membership_bean->lastclaimreceivedate_c = $membership_details['membership']['lastClaim']['receivedDate'];
				$membership_bean->lastclaimstatuscode = $membership_details['membership']['lastClaim']['claimStatusCode'];
				$membership_bean->lastclaimstatuseffectivedate = $membership_details['membership']['lastClaim']['claimStatusEffectiveDate'];
				$membership_bean->lastcontributionreceiptid_c = $membership_details['membership']['lastContributionReceipt']['receiptId'];
				$membership_bean->lastcontributionreceiptamt_c = $membership_details['membership']['lastContributionReceipt']['amount'];
				$membership_bean->lastcontributionrceiveddate = $membership_details['membership']['lastContributionReceipt']['receivedDate'];
				$membership_bean->lastcontributionprcesseddate = $membership_details['membership']['lastContributionReceipt']['processedDate'];

				/******* Adding relation to Group Bean with Membership ********/
				$query = " Select id_c from grp_group_cstm where group_code_c ='" . $membership_bean->groupcode_c . "'";
				$res = $GLOBALS['db']->query($query);
				$row = $res->fetch_assoc();
				if ($row['id_c'] <> null and $row['id_c'] <> '') {
					$membership_bean->load_relationship('grp_group_mem_membership_1');
					$membership_bean->grp_group_mem_membership_1->add($row['id_c']);
				}

				/*******End of  Adding relation to Group Bean with Membership ********/

				$temp_membership_details = $membership_details['membership']['membershipPersons'];
				if (is_array($temp_membership_details)) {
					foreach ($temp_membership_details as $member_persons) {
						if (isset($member_persons['person'])) {
							$givenname = $member_persons['person']['givenName'];
							$surname = $member_persons['person']['surname'];
							$personid = $member_persons['person']['personId'];


							$getContactSql = "Select A.id, B.personid_c from contacts A, contacts_cstm B , mem_membership C, 	
						mem_membership_contacts_c D
						where 
						A.id=B.id_c
						and
						A.id=D.mem_membership_contactscontacts_idb
						and
						D.mem_membership_contactsmem_membership_ida=C.id
						and A.deleted=0 and C.deleted=0 and D.deleted=0 and 
						C.id=? 
						and
						(B.personid_c =? or (lcase(first_name)=lcase(?)  
						and lcase(last_name)=lcase(?)))";

							$GLOBALS['log']->fatal("matching Contact query " . $getContactSql);
							$getContactRes = $GLOBALS['db']->getConnection()->executeQuery($getContactSql, array($membership_bean->id, $personid, $givenname, $surname));

							$row = $getContactRes->fetch();
							if ($row['id'] <> null and $row['id'] <> '') {
								$contact_bean = BeanFactory::retrieveBean("Contacts", $row['id']);

								$contact_bean->membership_effective_date_c =	$member_persons['effectiveDate'];
								$contact_bean->membership_joining_date_c =	$member_persons['joinDate'];
								$contact_bean->relationship_code_c =	trim($member_persons['relationshipCode']);
								$contact_bean->membership_person_status_c =	$member_persons['membershipPersonStatus'];
								$contact_bean->membershippersonstatusreason_c =	trim($member_persons['membershipPersonStatusReasonCode']);
								$contact_bean->lhcisentryageexempt_c =	$member_persons['lhcIsEntryAgeExempt'];
								$contact_bean->lhcisoverride_c =	$member_persons['lhcIsOverride'];
								$contact_bean->lhcprevioushealthfundpaidhos_c =	$member_persons['lhcPreviousHealthFundPaidHospitalDays'];
								$contact_bean->endstudentdate_c =	$member_persons['endStudentDate'];
								$contact_bean->endchilddate_c =	$member_persons['endChildDate'];
								$contact_bean->isrebateapplicant_c =	$member_persons['isRebateApplicant'];
								$contact_bean->ischilddependant =	$member_persons['isChildDependant'];

								$contact_bean->ispreexistingailmentoverride_c =	$member_persons['isPreexistingAilmentOverride'];
								$contact_bean->isancillarycovervariation_c =	$member_persons['isAncillaryCoverVariation'];
								$contact_bean->ishospitalcovervariation_c =	$member_persons['isHospitalCoverVariation'];
								$contact_bean->isdisabilityoverride_c =	$member_persons['isDisabilityOverride'];


								if ($row['personid_c'] == null or $row['personid_c'] == '') {
									$contact_bean->personid_c =	$member_persons['person']['personId'];
								}

								$contact_bean->personeffectivedate_c =	$member_persons['person']['effectiveDate'];
								$contact_bean->middlename_c =	$member_persons['person']['middleName'];
								$contact_bean->gender_c =	$member_persons['person']['gender'];
								$contact_bean->birthdate =	$member_persons['person']['birthDate'];
								$contact_bean->medicarecardnumber_c =	$member_persons['person']['medicareCardNumber'];
								if (is_array($member_persons) && is_array($member_persons['person']) && is_array($member_persons['person']['emailAddresses'])) {
									foreach ($member_persons['person']['emailAddresses'] as $emailaddress) {
										$GLOBALS['log']->fatal("in email address   loop" . json_encode($emailaddress));
										$GLOBALS['log']->fatal("in email address   loop try 1 " . $emailaddress['emailAddressType']);

										if ($emailaddress['emailAddressType'] == 'Personal') {

											$contact_bean->ispersonalemailactive_c = $emailaddress['isActive'];
											$contact_bean->ispersonalemailconsent_c = $emailaddress['isConsentToEmail'];
											$contact_bean->personalemailpreferredformat_c = $emailaddress['preferredFormat'];
											$contact_bean->personal_email_c = $emailaddress['emailAddress'];
										}
									}
								}
								if (is_array($member_persons) && is_array($member_persons['person']) && is_array($member_persons['person']['phoneNumbers'])) {
									foreach ($member_persons['person']['phoneNumbers'] as $phonenumber) {
										$GLOBALS['log']->fatal("in phone number loop" . json_encode($phonenumber));
										$GLOBALS['log']->fatal("in phone number  loop try 1 " . $phonenumber['phoneNumberType']);

										if ($phonenumber['phoneNumberType'] == 'Home') {
											$contact_bean->phone_home = $phonenumber['phoneNumber'];
											$contact_bean->isphonehomeactive_c = $phonenumber['isActive'];
										} else if ($phonenumber['phoneNumberType'] == 'Work1') {
											$contact_bean->phone_work = $phonenumber['phoneNumber'];
											$contact_bean->isphoneworkactive_c = $phonenumber['isActive'];
										} else if ($phonenumber['phoneNumberType'] == 'Mobile1') {
											$contact_bean->phone_mobile = $phonenumber['phoneNumber'];
											$contact_bean->ismobileactive_c = $phonenumber['isActive'];
										}
									}
								}
								if (is_array($member_persons) && is_array($member_persons['membershipCards'])){
									foreach ($member_persons['membershipCards'] as $membershipcard) {
										$GLOBALS['log']->fatal("in membershipcard loop" . json_encode($membershipcard));
										$GLOBALS['log']->fatal("in membershipcard  loop try 1 " . $membershipcard['cardNumber']);

										$contact_bean->card_number_c = $membershipcard['cardNumber'];
										$contact_bean->expiry_month_c = $membershipcard['expiryMonth'];
										$contact_bean->expiry_year_c = $membershipcard['expiryYear'];
										$contact_bean->issue_date_c = $membershipcard['issueDate'];
										$contact_bean->issue_number_c = $membershipcard['issueNumber'];
										$contact_bean->card_status_c = $membershipcard['cardStatus'];
										$contact_bean->cardstatuseffectivedate_c = $membershipcard['cardStatusEffectiveDate'];
									}
								}

								if (is_array($member_persons) && is_array($member_persons['person']) && is_array($member_persons['person']['communicationPreferences'])) {
									foreach ($member_persons['person']['communicationPreferences'] as $communicationpreference) {
										$GLOBALS['log']->fatal("in communicationpreference loop" . json_encode($communicationpreference));
										$GLOBALS['log']->fatal("in communicationpreference  loop try 1 " . $communicationpreference['communicationGroupId']);

										$temp_grp_id =  $communicationpreference['communicationGroupId'];
										$temp_medium_id = $communicationpreference['communicationMediumId'];

										$query = "SELECT A.id FROM cp_communicationpreference A, cp_communicationpreference_cstm B,
												contacts_cp_communicationpreference_1_c C, contacts D
												where
												A.id=B.id_c
												and
												A.id=C.contacts_ce1dbference_idb
												and
												C.contacts_cp_communicationpreference_1contacts_ida=D.id
												and
												D.id='" . $contact_bean->id . "'
												and
												B.communicationgroupid_c='" . $temp_grp_id . "' 
												and
												B.communicationmediumid_c='" .  $temp_medium_id . "'  limit 1";

										$res = $GLOBALS['db']->query($query);
										$row = $res->fetch_assoc();
										if ($row['id'] <> null and $row['id'] <> '') {
											$preference_bean = BeanFactory::retrieveBean("CP_CommunicationPreference", $row['id']);
											$preference_bean->isparticipating_c = $communicationpreference['isParticipating'];
											$preference_bean->groupid_description_c =  (isset($personal_communication_array[$temp_grp_id]['Description']) ? $personal_communication_array[$temp_grp_id]['Description'] : "");
											$preference_bean->mediumid_description_c = (isset($personal_communication_array[$temp_grp_id][$temp_medium_id]['Description']) ? $personal_communication_array[$temp_grp_id][$temp_medium_id]['Description'] : "");
										} else {
											$preference_bean = BeanFactory::newBean("CP_CommunicationPreference");
											$preference_bean->name = $contact_bean->name . "-" . $temp_grp_id . "-" . $temp_medium_id;
											$preference_bean->communicationgroupid_c = $temp_grp_id;
											$preference_bean->communicationmediumid_c = $temp_medium_id;
											$preference_bean->isparticipating_c = $communicationpreference['isParticipating'];
											$preference_bean->groupid_description_c =  (isset($personal_communication_array[$temp_grp_id]['Description']) ? $personal_communication_array[$temp_grp_id]['Description'] : "");
											$preference_bean->mediumid_description_c = (isset($personal_communication_array[$temp_grp_id][$temp_medium_id]['Description']) ? $personal_communication_array[$temp_grp_id][$temp_medium_id]['Description'] : "");
										}
										if (!empty($preference_bean)) {
											$preference_bean->save();
											if ($contact_bean->load_relationship('contacts_cp_communicationpreference_1')) {
												$contact_bean->contacts_cp_communicationpreference_1->add($preference_bean->id);
											}
										}
									}
								}

								$contact_bean->save();
							}
						}
					}
				}

				$membership_bean->save();
				$GLOBALS['log']->fatal("After saving all " . $membership_details['membership']['membershipId']);
				$response['status'] = 'OK';
				$response['membership_id'] = $membership_details['membership']['membershipId'];
			} else {
				$GLOBALS['log']->fatal("Error, Cannot process Membership id" . $membership_id);
				$response['status'] = 'NOTOK';
				$response['err_msg'] = "Error, Cannot process Membership id" . $membership_id;
			}
		} else {
			$GLOBALS['log']->fatal("There is no membership bean for Membership id" . $id);
			$response['status'] = 'NOTOK';
			$response['err_msg'] = "There is no membership bean for Membership id" . $id;
		}

		return $response;
	}
}
