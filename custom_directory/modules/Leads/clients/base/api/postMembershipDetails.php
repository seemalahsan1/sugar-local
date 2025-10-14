<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

class postMembershipDetails extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request type
				'reqType' => 'GET',

				//endpoint path
				'path' => array('Leads', 'postMembershipDetails', '?'),

				//endpoint variables
				'pathVars' => array('', '', 'data'),

				//method to call
				'method' => 'postMembershipDetailsFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'postMembershipDetails',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function postMembershipDetailsFunc($api, $args)
	{

		global $db;
		global $current_user;
		$function_response["status"] = "Error";
		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

		$avantEmployee = array("8. Avant Employee");


		///// getting error code details in array



		$sql = "select name, B.hambs_text_c, A.description from ec_error_codes A, ec_error_codes_cstm B
				where A.id=B.id_c and A.deleted=0";

		$result_error = $db->query($sql);
		$errorcodes = array();
		while ($row = $result_error->fetch_assoc()) {
			$errorcodes[$row["name"]] =  $row["hambs_text_c"] . "<br>";
			if ($row["description"] <> null && $row["description"] <> "") {
				$errorcodes[$row["name"]] .= "Description: " . $row["description"];
			}
		}

		//// end of getting error code details in array
		$lead_id = $args['data'];

		///validating Lead ID input
		if (empty($lead_id)) {
			$function_response["status"] = "Error";
			$function_response["error_msg"] = "error:  No Lead ID input is there.";

			return $function_response;
		}

		$lead_bean_1 = BeanFactory::retrieveBean("Leads", $lead_id);

		if (empty($lead_bean_1)) {
			$function_response["status"] = "Error";
			$function_response["error_msg"] = "error:	Cannot get Lead Record for prodided Lead ID: $lead_id";
			return $function_response;
		}

		/// end of Validating Lead ID input

		//$sql1 = "select * from  leads l inner join leads_cstm lc on l.id  = lc.id_c where l.id ='".$lead_id."'";
		$sql1 = "select l.*,lc.*, concat(ifnull(u.first_name,''),' ', ifnull(u.last_name,'') ) as agent_name from  leads l inner join leads_cstm lc on l.id  = lc.id_c 
			left outer join users u on l.assigned_user_id=u.id and u.deleted=0
			where l.id ='" . $lead_id . "'";


		$result = $db->query($sql1);
		$pm_record = $result->fetch_assoc();

		/// Load Configuration Parameters


		$brand_select = $pm_record['brand_select_c'];
		$sql = "select loginurl_c,postmembershipurl_c,getmembershipurl_c,membershipgetbasic_c,basic_c, grant_type_c,client_id_c,client_secret_c,username_c,password_c,partyid_c,nab_xml_url_c,nab_client_id_c,nab_client_pwd_c,membershipidlength_c,membershipidrangecode_c,prev_health_fund_default_c,ownhealthfundcode_c,agentcode_c,retained_age_based_discount_c,isprospectiveflag_c
			from br_brand A, br_brand_cstm B
			where A.id=B.id_c and A.deleted=0 and B.brand_c='" . $brand_select . "' Limit 1";
		$result_brand_param = $GLOBALS['db']->query($sql);

		$row_brand_param = $result_brand_param->fetch_assoc();


		$set_url['login_Url'] = $row_brand_param['loginurl_c'];
		$set_url['postMembershipURL'] = $row_brand_param['postmembershipurl_c'];
		$set_url['GetMembershipURL'] = $row_brand_param['getmembershipurl_c'];
		$set_url['MembershipGetBasic'] = $row_brand_param['membershipgetbasic_c'];
		$set_url['Grant_Type'] = $row_brand_param['grant_type_c'];
		$set_url['ClientID'] = $row_brand_param['client_id_c'];
		$set_url['Client_Secret'] = $row_brand_param['client_secret_c'];
		$set_url['User'] = $row_brand_param['username_c'];
		$set_url['Password'] = $row_brand_param['password_c'];
		$set_url['Basic'] = $row_brand_param['basic_c'];
		$set_url['PartyID'] = $row_brand_param['partyid_c'];

		$set_url['NAB_XML_URL'] = $row_brand_param['nab_xml_url_c'];
		$set_url['NAB_CLIENT_ID'] = $row_brand_param['nab_client_id_c'];
		$set_url['NAB_CLIENT_PWD'] = $row_brand_param['nab_client_pwd_c'];
		$set_url['MembershipIDLength'] = $row_brand_param['membershipidlength_c'];
		$set_url['MembershipIDRangeCode'] = $row_brand_param['membershipidrangecode_c'];
		$set_url['Previous_HealthFund_Default_RateCode'] = $row_brand_param['prev_health_fund_default_c'];
		$set_url['Own_HealthFund_Code'] = $row_brand_param['ownhealthfundcode_c'];
		$set_url['AgentCode'] = $row_brand_param['agentcode_c'];
		$set_url['isprospectiveflag'] = ($row_brand_param['isprospectiveflag_c'] == 1 ? "true" : "false");
		$set_url['Retained Age Based Discount'] = $row_brand_param['retained_age_based_discount_c'];

		/// end of Configuration Parameters


		$membership_persons = array();
		/* $sql = "select * from  contacts c inner join leads_contacts_1_c lc on c.id  = lc.leads_contacts_1contacts_idb 
						left outer join contacts_cstm cc on c.id = cc.id_c where lc.leads_contacts_1leads_ida ='".$lead_id."' and c.deleted = 0 and lc.deleted=0"; */

		$sql = "select * from  contacts c inner join leads_contacts_1_c lc on c.id  = lc.leads_contacts_1contacts_idb 
						left outer join contacts_cstm cc on c.id = cc.id_c 
						left outer join email_addr_bean_rel B on c.id=B.bean_id and B.bean_module='Contacts' and B.primary_address=1 and B.deleted=0
						left outer join email_addresses D on B.email_address_id=D.id and D.deleted=0
						where lc.leads_contacts_1leads_ida ='" . $lead_id . "' and c.deleted = 0 and lc.deleted=0
						";


		$relatedContactsResult = $db->query($sql);
		$count = 0;

		//$GLOBALS['log']->fatal("got intial crn value " . $lead_bean_1->temp_crn_number_c);
		//$rate_code_bean=BeanFactory::retrieveBean("RC_Rate_Code", $lead_bean_1->rc_rate_code_leads_1rc_rate_code_ida);


		while ($relatedContactsResultRow =  $relatedContactsResult->fetch_assoc()) {


			$membership_persons[$count] = array(
				"effectiveDate" => $pm_record['join_date_c'],
				"relationshipCode" => $relatedContactsResultRow['relationship_code_c']
			);
			/// lhcentryage inclusion

			if (!empty($relatedContactsResultRow['lhc_age_c']) && intval($relatedContactsResultRow['lhc_age_c']) > 0) {

				$membership_persons[$count]["lhc"]["lhcEntryAge"] = $relatedContactsResultRow['lhc_age_c'];
			}

			/// end of lhc entry age inclusion
			if ($relatedContactsResultRow['previous_healthfund_c'] <> null && $relatedContactsResultRow['previous_healthfund_c'] <> '' && $relatedContactsResultRow['previous_healthfund_c'] <> 'None') {

				$membership_persons[$count]['previousHealthFunds'][0]['previousHealthFundCode'] = $relatedContactsResultRow['previous_healthfund_c'];
				if (!empty($relatedContactsResultRow['previous_healthfund_join_dat_c'])) {
					$membership_persons[$count]['previousHealthFunds'][0]['previousHealthFundJoinDate'] = $relatedContactsResultRow['previous_healthfund_join_dat_c'];
				}

				$membership_persons[$count]['previousHealthFunds'][0]['previousHealthFundRateCode'] = $set_url['Previous_HealthFund_Default_RateCode'];

				if (!empty($relatedContactsResultRow['previous_healthfund_mem_id_c'])) {
					$membership_persons[$count]['previousHealthFunds'][0]['previousHealthFundMembershipId'] = $relatedContactsResultRow['previous_healthfund_mem_id_c'];
				}
			}

			/****** checking whether member person is not student but between 21 and 31 and is dependent ******/
			if (($relatedContactsResultRow['age_c'] >= 21 && $relatedContactsResultRow['age_c'] <= 31) &&
				!in_array($relatedContactsResultRow['relationship_code_c'], array('Membr', 'Sps', 'Ptnr', 'Dfct', 'GFthr', 'GMthr', 'ExSp')) && $relatedContactsResultRow['full_time_student_c'] == 'No'
			) {

				if (in_array($pm_record['membership_class_c'], array('FamX', 'SPFaX'))) {
					$membership_persons[$count]['isChildDependant']	= "true";
				}
			}

			/****** end of checking whether member person is not student but between 21 and 24 and is dependent ******/

			/**** Setting Whether Membership Person has DisabilityOverride */
			if (in_array($pm_record['membership_class_c'], array('FamD', 'SPFaD')) && $relatedContactsResultRow['age_c'] > 21 && in_array($relatedContactsResultRow['relationship_code_c'], array('ASon', 'ADtr'))) {
				$membership_persons[$count]['isDisabilityOverride']	= "true";
			}
			if (in_array($relatedContactsResultRow['relationship_code_c'], array('ASon', 'ADtr'))) {
				$membership_persons[$count]['relationshipCode']	= "Other";
			}

			if ($relatedContactsResultRow['disability_override_c'] == 'Yes') {
				$membership_persons[$count]['isDisabilityOverride']	= 'true';
			} else {
				$membership_persons[$count]['isDisabilityOverride']	= 'false';
			}

			$membership_persons[$count]["person"]
				= array(
					"effectiveDate" => $pm_record['join_date_c'], //$relatedContactsResultRow['membership_effective_date_c'],
					"titleCode" => ($relatedContactsResultRow['salutation'] == null ? '' : $relatedContactsResultRow['salutation']),
					"givenName" =>  $relatedContactsResultRow['first_name'],
					"middleName" => ($relatedContactsResultRow['middle_name_c'] == null ? '' : $relatedContactsResultRow['middle_name_c']),
					"surname" =>  $relatedContactsResultRow['last_name'],
					"gender" =>  $relatedContactsResultRow['gender_c'],
					"birthDate" =>  $relatedContactsResultRow['birthdate'],
					/*
							"Addresses" => array(
								"Address"=> array(
										array(
											"AddressType" =>"Home",
											"EffectiveDate" =>$relatedContactsResultRow['home_address_effective_date_c'],
											"IsActive" =>$relatedContactsResultRow['is_home_active_c']?"true":"false", 
											"Line1" =>$relatedContactsResultRow['primary_address_street'], 
											"Suburb" => $relatedContactsResultRow['primary_address_city'],
											"StateCode" => $relatedContactsResultRow['primary_address_state'],
											"PostCode" =>$relatedContactsResultRow['primary_address_postalcode'],
											
										),
										array(
											"AddressType" =>"Postal",
											"EffectiveDate" =>$relatedContactsResultRow['postal_address_effectivedate_c'],
											"IsActive" =>$relatedContactsResultRow['is_postal_active_c']?"true":"false", 
											"Line1" =>$relatedContactsResultRow['alt_address_street'], 
											"Suburb" => $relatedContactsResultRow['alt_address_city'],
											"StateCode" => $relatedContactsResultRow['alt_address_state'],
											"PostCode" =>$relatedContactsResultRow['alt_address_postalcode'],
											
										),
								
								),
							
							),*/
				);

			/// adding Student detail 
			if ($relatedContactsResultRow['full_time_student_c'] == 'Yes') {
				$membership_persons[$count]["person"]["studentYear"] = date("Y");
				if (!empty($relatedContactsResultRow['university_name_c'])) {
					$membership_persons[$count]["person"]["studentInstitutionName"] = $relatedContactsResultRow['university_name_c'];
				}
			}


			//// adding medicare detail
			if ($relatedContactsResultRow['relationship_code_c'] == "Membr") {
				if ($pm_record['medicarecardnumber_c'] <> null && $pm_record['medicarecardnumber_c'] <> "") {
					$membership_persons[$count]["person"]["medicareCard"]["number"] = $pm_record['medicarecardnumber_c'];

					if ($pm_record['medicarecardreferencenumber_c'] <> null && $pm_record['medicarecardreferencenumber_c'] <> "") {
						$membership_persons[$count]["person"]["medicareCard"]["personReferenceNumber"] = $pm_record['medicarecardreferencenumber_c'];
					}

					if ($pm_record['medicarecardexpirymonth_c'] <> null && $pm_record['medicarecardexpirymonth_c'] <> "") {
						$membership_persons[$count]["person"]["medicareCard"]["expiryMonth"] = $pm_record['medicarecardexpirymonth_c'];
					}

					if ($pm_record['medicarecardexpiryyear_c'] <> null && $pm_record['medicarecardexpiryyear_c'] <> "") {
						$membership_persons[$count]["person"]["medicareCard"]["expiryYear"] = $pm_record['medicarecardexpiryyear_c'];
					}

					if ($pm_record['medicarecardgivenname_c'] <> null && $pm_record['medicarecardgivenname_c'] <> "") {
						$membership_persons[$count]["person"]["medicareCard"]["givenName"] = $pm_record['medicarecardgivenname_c'];
					}
					if (!empty($pm_record['medicarecardmiddlename_c'])) {
						$membership_persons[$count]["person"]["medicareCard"]["middleName"] = $pm_record['medicarecardmiddlename_c'];
					}
					if ($pm_record['medicarecardsurname_c'] <> null && $pm_record['medicarecardsurname_c'] <> "") {
						$membership_persons[$count]["person"]["medicareCard"]["surname"] = $pm_record['medicarecardsurname_c'];
					}
				}
			}


			//// remove salutation if it is empty
			if ($membership_persons[$count]["person"]["titleCode"] == '') {
				unset($membership_persons[$count]["person"]["titleCode"]);
			}


			/// removing Middle Name from Person if it empty
			if (empty($membership_persons[$count]["person"]["middleName"])) {
				unset($membership_persons[$count]["person"]["middleName"]);
			}


			/// adding email in membership person
			if ($relatedContactsResultRow['email_address'] <> null && $relatedContactsResultRow['email_address'] <> '') {
				$membership_persons[$count]["person"]["emailAddress"] =
					array(
						"isActive" => "true",
						"isConsentToMarketingEmail" => "true",
						"preferredFormat" => "Html",
						"emailAddress" => $relatedContactsResultRow['email_address'],

					);
			}

			/// adding mobile in membership person
			if ($relatedContactsResultRow['phone_mobile'] <> null && $relatedContactsResultRow['phone_mobile'] <> '') {
				$membership_persons[$count]["person"]["phoneNumbers"][] =
					array(
						"phoneNumberType" => "Mobile1",
						"isActive" => "true",
						"phoneNumber" => $relatedContactsResultRow['phone_mobile'],

					);
			}

			///////// adding abd entry age  
			if (strtolower($set_url['Retained Age Based Discount']) == "yes") {
				if (
					!empty($relatedContactsResultRow['retained_age_based_dis_age_c']) &&
					$relatedContactsResultRow['retained_age_based_dis_age_c'] >= 18 && $relatedContactsResultRow['retained_age_based_dis_age_c'] <= 29 &&
					$relatedContactsResultRow['retained_age_based_dis_age_c'] < $relatedContactsResultRow['age_c']
				) {
					$membership_persons[$count]["person"]["ageBasedDiscount"]["discountAge"] = $relatedContactsResultRow['retained_age_based_dis_age_c'];
					$membership_persons[$count]["person"]["ageBasedDiscount"]["discountEffectiveDate"] = date("Y-m-d");
				}
			}

			///////// end of adding abd entry age  


			$count++;
		}



		$result = array(
			"membership" => array(
				"membershipIdRangeCode" => $set_url['MembershipIDRangeCode'], //$pm_record['membership_id_range_code_c'],
				"isProspectiveMembership " => "false",
				"healthCover" => array(
					"rateCode" => $pm_record['product_rate_code_c'],
					"effectiveDate" => $pm_record['join_date_c'],   ['effective_date_c'],
					"joinDate" => $pm_record['join_date_c']
				),
				"contribution" => array(
					"debitOnDate" => $pm_record['direct_debit_start_date_c'],
					"frequency" => $pm_record['frequency_c']
				),
				"membershipPersons" => $membership_persons,

				"addresses" => array(
					array(
						"addressType" => "Home",
						"effectiveDate" => $pm_record['join_date_c'],
						"isActive" => "true",
						"line1" => $pm_record['primary_address_street'],
						"suburb" => $pm_record['primary_address_city'],
						"stateCode" => $pm_record['primary_address_state'],
						"postcode" => $pm_record['primary_address_postalcode'],

					),
					/* array(
											"AddressType" =>"Postal",
											"EffectiveDate" =>$pm_record['postaladdress_effective_date_c'],
											"IsActive" =>$pm_record['is_postal_address_active_c']?"true":"false", 
											"Line1" =>$pm_record['alt_address_street'], 
											"Suburb" => $pm_record['alt_address_city'],
											"StateCode" => $pm_record['alt_address_state'],
											"Postcode" =>$pm_record['alt_address_postalcode'],
											
										), */
				),
			),
		);

		if (empty($pm_record['direct_debit_start_date_c'])) {
			unset($result['membership']['contribution']['debitOnDate']);
		}

		if ($pm_record["is_rebate_applicant_c"] == "yes") {
			$result['membership']['contribution']['registerForRebate'] = true;
			$result['membership']['contribution']['isRebateDeclarationViewed'] = "true";
			$result['membership']['contribution']['rebateTier'] = ($pm_record['rebate_tier_c'] == 4 ? 0 : $pm_record['rebate_tier_c']);
			$result['membership']['contribution']['rebateTierEffectiveDate'] = $pm_record['join_date_c'];
		}
		/// checking if postal address is not duplicate from home address then add home address
		if (($pm_record['alt_address_street'] <> null && $pm_record['alt_address_street'] <> '') && ($pm_record['primary_address_street'] <> $pm_record['alt_address_street']
			||  $pm_record['primary_address_city'] <>  $pm_record['alt_address_city']
			|| $pm_record['primary_address_postalcode'] <> $pm_record['alt_address_postalcode']
			|| $pm_record['primary_address_state'] <> $pm_record['alt_address_state'])) {

			$result['membership']['addresses'][]
				= array(
					"addressType" => "Postal",
					"effectiveDate" => $pm_record['join_date_c'], //$pm_record['postaladdress_effective_date_c'],
					"isActive" => "true",
					"line1" => $pm_record['alt_address_street'],
					"suburb" => $pm_record['alt_address_city'],
					"stateCode" => $pm_record['alt_address_state'],
					"postcode" => $pm_record['alt_address_postalcode']
				);
		}



		/// adding email addresses if it is there

		if ($lead_bean_1->emailAddress->getPrimaryAddress($lead_bean_1) <> null && $lead_bean_1->emailAddress->getPrimaryAddress($lead_bean_1) <> '') {
			$result['membership']['emailAddress'] =
				array(
					"isActive" => "true",
					"isConsentToMarketingEmail" =>  "true",
					"preferredFormat" => "Html",
					"emailAddress" => $lead_bean_1->emailAddress->getPrimaryAddress($lead_bean_1)
				);
		} else {
			unset($result['membership']['emailAddress']);
		}
		/// end of adding email addresses if it is there

		/// adding mobile number if it is there
		if ($pm_record['phone_mobile'] <> '') {
			$result['membership']['phoneNumbers'][]  =
				array(
					"phoneNumberType" => "Mobile1",
					"isActive" => "true",
					"phoneNumber" => $pm_record['phone_mobile'],

				);
		}
		/// end of adding mobile number if it is there

		//// add home number if it is there
		if (!empty($pm_record['phone_work'])) {
			$result['membership']['phoneNumbers'][]  =
				array(
					"phoneNumberType" => "Home",
					"isActive" => "true",
					"phoneNumber" => $pm_record['phone_work'],

				);
		}

		if (count($result['membership']['phoneNumbers']) == 0) {
			unset($result['membership']['phoneNumbers']);
		}

		///// adding Bank information if debit account type is bank selected

		if ($pm_record['debit_account_type_c'] == "Bank" && $pm_record['group_type_c'] == "Direct Debit") {
			$result['membership']['debitAccount'] =
				array(
					"accountTypeCode" => 'Bank',
					"status" => "Active",
					"bankAccount" => array(
						"accountName" => $pm_record['debit_bank_account_name_c'],
						"bsbNumber" => $pm_record['debit_bank_bsb_no_c'],
						"accountNumber" => $pm_record['debit_bank_account_no_c']
					),
				);
		} else if ($pm_record['debit_account_type_c'] == "Credit Card" && $pm_record['group_type_c'] == "Direct Debit") {
			
			//Added for Case:36816 cardNumber, expiryMonth, expiryYear
			// Get it from CRD_CardToken
			$crd_sql = "select leads_crd_cardtoken_1crd_cardtoken_idb from leads_crd_cardtoken_1_c where leads_crd_cardtoken_1leads_ida ='".$pm_record['id']."' and deleted=0 ORDER BY date_modified DESC";
		    $GLOBALS['log']->fatal('Credit Card Query: ', $crd_sql);
            $crd_id = $GLOBALS['db']->getOne($crd_sql);
            $GLOBALS['log']->fatal('Credit Card ID: ', $crd_id);
            $crdBean = BeanFactory::getBean("CRD_CardToken",$crd_id);
            $card_no = $crdBean->cardno_c;
            $card_exp_month = $crdBean->expiry_month_c;
            $card_exp_year = $crdBean->expiry_year_c;
			
		    // $relatedCRDResult = $db->query($crd_sql);
			// while ($crd_row =  $relatedCRDResult->fetch_assoc()) 
			// {
			// 	$crd_id = $crd_row['leads_crd_cardtoken_1crd_cardtoken_idb'];
			// 	$crdBean = BeanFactory::getBean("CRD_CardToken",$crd_id);
			// 	$card_no = $crdBean->cardno_c;
			// 	$card_exp_month = $crdBean->expiry_month_c;
			// 	$card_exp_year = $crdBean->expiry_year_c;
				
				
			// }
			
			$result['membership']['debitAccount'] =
				array(
					"accountTypeCode" => $pm_record['card_type_c'],
					"status" => "Active",
					"chargeCard" => array(
						"cardHolderName" => $pm_record['card_holder_name_c'],
						"cardNumber" => $card_no, 
						"expiryMonth" => $card_exp_month,
 						"expiryYear"=>  $card_exp_year
					),

				);
			$GLOBALS['log']->fatal('Credit Card Details: ', $result['membership']['debitAccount']);
			$GLOBALS['log']->fatal('Credit Card Lead Fields: ', $pm_record['credit_card_no_c'], $pm_record['credit_card_expiry_month_c'], $pm_record['credit_card_expiry_year_c']);

		} else {
			unset($result['membership']['debitAccount']);
		}

		///// end of adding Bank information if debit account type is bank selected

		///// adding Bank information if credit account information is there 


		if ($pm_record['credit_bank_account_name_c'] <> '' && $pm_record['credit_bank_account_no_c'] <> '' && $pm_record['credit_bank_bsb_no_c'] <> '') {
			$result['membership']['creditAccount'] =
				array(
					"accountTypeCode" => 'CBank',
					"status" => "Active",
					"bankAccount" => array(
						"accountName" => $pm_record['credit_bank_account_name_c'],
						"bsbNumber" => $pm_record['credit_bank_bsb_no_c'],
						"accountNumber" => $pm_record['credit_bank_account_no_c']
					),
				);
		} else {
			unset($result['membership']['creditAccount']);
		}
		///// end adding Bank information if credit account information is there 

		$GLOBALS['log']->fatal('ELIGIBILITY REASON: ', $pm_record["is_partner_avant_member_c"]);
			
		// adding eligibility reason
		// for case Case 26896 		
		if (strtolower($pm_record['brand_select_c']) == "main") /// if it is doctor brand
		{
			$result['membership']['eligibility'] = array();
			if (in_array($pm_record['elidgability_c'], $avantEmployee)) {
				$result['membership']['eligibility']["reasonCode"] = "EmpAv";
			} 
			else if ($pm_record["is_partner_avant_member_c"] == 'Yes') {
				$GLOBALS['log']->fatal('In my condition ');
				$result['membership']['eligibility']["reasonCode"] = 'AvMem';
			}
			else {
				$result['membership']['eligibility']["reasonCode"] = $pm_record["avant_member_c"];
			}
		} else /// if it is other brands
		{
			$result['membership']['eligibility'] = array();
			$result['membership']['eligibility']["reasonCode"] = $pm_record['elidgability_c'];
		}
		// end of for case Case 26896 
		// end of adding eligibility reason

		/// adding Group Code if it is there
		if ($pm_record['group_code_c'] <> '') {
			$result['membership']['group'] =
				array(
					"groupCode" => $pm_record['group_code_c'],
				);
		} else {
			unset($result['membership']['group']);
		}
		/// end of adding Group Code if it is there


		/// addin agent 
		if (!empty($set_url["AgentCode"])) {
			$result['membership']['agent'] = array(
				"agentCode" => $set_url["AgentCode"]
			);
		}

		// end of adding agent
		/// adding branch
		if (!empty($pm_record['branch_selection_c'])) {
			$result['membership']['branch'] = array(
				"branchCode" => $pm_record['branch_selection_c']
			);
		}
		//

		// adding location and site code for multi brand
		if (!empty($pm_record['location_selection_c']) || !empty($pm_record['site_selection_c'])) {
			$result['membership']['site'] = array();
			if (!empty($pm_record['location_selection_c'])) {
				$result['membership']['site']['locationCode'] = $pm_record['location_selection_c'];
			}
			if (!empty($pm_record['site_selection_c'])) {
				$result['membership']['site']['siteCode'] = $pm_record['site_selection_c'];
			}
		}




		//// adding custom properties /////

		$custom_properties = array();

		// Update Ramsay payroll field
		if (strtolower($pm_record['brand_select_c']) == "rehc") {
			if (!empty($pm_record['payroll_id_c'])) {
				$custom_properties[] = array("propertyCode" => "RHCID", "value" => $pm_record['payroll_id_c']);
			}
		}

		if (!empty($pm_record['hdyh_c'])) {
			$custom_properties[] = array("propertyCode" => "How did you hear about us?", "value" => $pm_record['hdyh_c']);
		}
		//Added is_partner_avant_member_c validation to send Avant Spouse ID on 17-05-2023 - Case no:35147
		if ($pm_record["avant_member_c"] == "AvMem" or $pm_record["is_partner_avant_member_c"] == "Yes" or $pm_record["brand_select_c"] == "YDR2"  or $pm_record["brand_select_c"] == "LEC") {
			if (!empty($pm_record["avant_member_id_c"])) {
				$custom_properties[] = array("propertyCode" => "Avant Membership ID", "value" => $pm_record['avant_member_id_c']);
			}
			if (!empty($pm_record["avan_member_spouse_id_c"])) {
				$custom_properties[] = array("propertyCode" => "Avant Membership ID (Spouse)", "value" => $pm_record['avan_member_spouse_id_c']);
			}
		}
		if ($pm_record['previous_healthfund_c'] <> null && $pm_record['previous_healthfund_c'] <> '' && $pm_record['previous_healthfund_c'] <> 'None' && $pm_record['previous_healthfund_c'] <> "AMA") {
			if (!empty($pm_record['previous_fund_transfer_c'])) {
				$custom_properties[] = array("propertyCode" => "Previous Fund Transfer", "value" => $pm_record['previous_fund_transfer_c']);
			}
		}
		if (!empty($pm_record['association_c'])) {
			$custom_properties[] = array("propertyCode" => "Association Details", "value" => $pm_record['association_c']);
		}

		// Welcome Call post to HAMBS

		if (!empty($pm_record['welcome_call_c'])) {
			$custom_properties[] = array("propertyCode" => "Welcome Call", "value" => $pm_record['welcome_call_c']);
		}

		/*
			if($pm_record['covered_by_policy_c'])
			{
				$custom_properties[]=array("Key" => "Covered By Policy" , "Value" => "Yes");
			}
			else
			{
				$custom_properties[]=array("Key" => "Covered By Policy" , "Value" => "No");
			}
			*/


		if ($pm_record['authority_level_c'] == "Yes") {

			if (!empty($pm_record['additional_authority_c'])) {

				//$custom_properties[]=array("Key" => "Person Authorised on policy?" , "Value" => $pm_record['additional_authority_c']);
				$custom_properties[] = array("propertyCode" => "Authorised Person", "value" => $pm_record['additional_authority_c']);
			}
			if (!empty($pm_record['authority_relationship_c'])) {

				$custom_properties[] = array("propertyCode" => "Authorised Person Relation", "value" => $pm_record['authority_relationship_c']);
			}
		} else {
			//$custom_properties[]=array("Key" => "Person Authorised on policy?" , "Value" => $pm_record['authority_level_c']);
			$custom_properties[] = array("propertyCode" => "Authorised Person", "value" => $pm_record['authority_level_c']);
		}


		if (!empty($pm_record['agent_name'])) {
			$custom_properties[] = array("propertyCode" => "Agent Name", "value" => $pm_record['agent_name']);
		}

		if (!empty($pm_record['elidgability_c']) && !empty($pm_record['eligilibilty_detail_c'])) {
			$custom_properties[] = array("propertyCode" => $pm_record['elidgability_c'], "value" => $pm_record['eligilibilty_detail_c']);
		}


		/****** for case 22470 *********************/
		if (!empty($pm_record['join_date_c']) && !empty($pm_record['product_rate_code_c'])) {
			/****** for case 26528 ******************/
			if (!empty($pm_record['referrer_id_c']) && $pm_record['referred_by_existing_member_c']) {
				$custom_properties[] = array("propertyCode" => "MGM Referrers Code", "value" => $pm_record['referrer_id_c']);
			}
			/****** end of for case 26528 ******************/
			if (!empty($pm_record['selected_campaign_id_c'])) {
				$custom_properties[] = array("propertyCode" => "Promotion ID", "value" => $pm_record['selected_campaign_id_c']);

				if (!empty($pm_record['promotion_c'])) {
					$custom_properties[] = array("propertyCode" => "Choose your joining gift", "value" => $pm_record['promotion_c']);
				}
			}
		}

		//Case 37745 Create a dynamic field on lead
		if (!empty($pm_record['avant_employee_number_c'])) {
			$custom_properties[] = array("propertyCode" => "Avant Employee Number", "value" => $pm_record['avant_employee_number_c']);
		}
		/****** end for case 22470 *********************/

		$result['membership']['customProperties'] = $custom_properties;
		//// end of adding custom properties////


		//$GLOBALS['log']->fatal('get vakue ' . json_encode($result));	

		//generating the post request for membership record
		$newC = new CRMS_Hambs($brand_select);
		//$resp_post = $newC->addMembership(escapeshellarg(json_encode($result)));
		$resp_post = $newC->addMembership(json_encode($result));
		$newMemberid = $resp_post;


		$GLOBALS['log']->fatal("Posting membership request " . json_encode($result, 1));
		$GLOBALS['log']->fatal("Posting membership response " . json_encode($resp_post, 1));
		
		if (isset($resp_post['errors']) && isset($resp_post['errors'][0]) && isset($resp_post['errors'][0]['code']) && !empty($resp_post['errors'][0]['code'])) {
			$error_message;
			$error_message_full;
			foreach ($resp_post['errors'] as $errors) {
				$error_message .= $errors['code'] . ' - ' . $errors['message'];
				$error_message_full .= $errors['code'] . ' - ' . $errors['message'] . ' ' . $errors['detail'];
			}
			$function_response["status"] = "Error";
			$function_response["error_msg"] =  $error_message;
			log_integration_detail("API-HAMBS", "Error", "addMembership", "Null", "Null Response", "Getting null response from HAMBS for addMembership Request", json_encode($result), $error_message_full, "Leads", $pm_record['id']);

			return $function_response;
		}

		if ($resp_post == null || empty($resp_post)) {
			//$GLOBALS['log']->fatal("INSIDE IF"); 
			$function_response["status"] = "Error";
			$function_response["error_msg"] = "error:  Getting null response from HAMBS";
			log_integration_detail("API-HAMBS", "Error", "addMembership", "Null", "Null Response", "Getting null response from HAMBS for addMembership Request", json_encode($result), json_encode($resp_post), "Leads", $pm_record['id']);

			return $function_response;
		} else {
			$membership_details = $newC->getMembership($newMemberid);
			$GLOBALS['log']->fatal("Get membership response " . json_encode($membership_details, 1));
			/// if add membership is successful

			if ($membership_details['membership']['membershipId'] != null or !empty($membership_details['membership']['membershipId'])) {
				///common update
				$membershipbean = BeanFactory::newBean('mem_Membership');
				$lead_bean_1->status = 'ConvertedToMembership';
				$lead_bean_1->membership_converted_c = 1;
				// $user = BeanFactory::getBean('Users', $current_user->id);
				// if ($user->user_name == "amaweb") {
				// 	$lead_bean_1->user_id_c = $lead_bean_1->assigned_user_id;
				// } else {
				// 	$lead_bean_1->user_id_c = $current_user->id;
				// }

				// As a final check, if the sold by is blank, then set it to the assigned user id
				/*
				 *App Support Users list:
				 *Vamsheedar Sangala
				 *Sokhoeun Pheach
				 *Michael Rodrigues
				 *Harry Collins
				 */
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
					$lead_bean_1->user_id_c = $current_user->id;
					$GLOBALS['log']->fatal(" Sold By was blank, so applying assigned user ID - " .  $current_user->id);
				}
				// else {
				// 	$lead_bean_1->user_id_c = $lead_bean_1->assigned_user_id;
				// }
				if($lead_bean_1->lead_source == "Web Application") {
					$lead_bean_1->user_id_c = $lead_bean_1->assigned_user_id;
					$GLOBALS['log']->fatal(" User was created from Web application so applying assigned to -> sold by " . $lead_bean_1->assigned_user_id);
				}
				$GLOBALS['log']->fatal(" Sold By IS FINALLY SET AS - " .  $lead_bean_1->user_id_c);
				$lead_bean_1->mem_membership_leads_name = $membership_details['membership']['membershipId'];
				$lead_bean_1->membernumber_c = $membership_details['membership']['membershipId'];
				$lead_bean_1->membership_creation_datetime_c = gmdate("Y-m-d hh:mi:ss");

				$membershipbean->membership_id = $membership_details['membership']['membershipId'];
				$membershipbean->cover_status = "Active";
				$membershipbean->effective_date =  $pm_record['join_date_c'];
				$membershipbean->join_date = $pm_record['join_date_c'];
				$membershipbean->membership_frequency = $pm_record['frequency_c'];
				$membershipbean->membership_id_range_code = $set_url['MembershipIDRangeCode'];
				$membershipbean->product_rate_code_c = $lead_bean_1->product_rate_code_c;
				$membershipbean->product_rate_code_desc_c = $lead_bean_1->product_rate_code_desc_c;
				$membershipbean->brand_select_c = $lead_bean_1->brand_select_c;

				//CRM_KUNAL STARTS -- Changes to add the rebate fields filled from Leads on conversion to membership

				$membershipbean->home_address_street_c = $lead_bean_1->primary_address_street;
				$membershipbean->home_address_city_c = $lead_bean_1->primary_address_city;
				$membershipbean->home_address_postalcode_c = $lead_bean_1->primary_address_postalcode;
				$membershipbean->home_address_state_c = $lead_bean_1->primary_address_state;

				$membershipbean->postal_address_street_c = $lead_bean_1->alt_address_street;
				$membershipbean->postal_address_city_c = $lead_bean_1->alt_address_city;
				$membershipbean->postal_address_postalcode_c = $lead_bean_1->alt_address_postalcode;
				$membershipbean->postal_address_state_c = $lead_bean_1->alt_address_state;

				$membershipbean->mobile_phone_c = $lead_bean_1->phone_mobile;
				$membershipbean->office_phone_c = $lead_bean_1->phone_work;

				$membershipbean->send_visa_sms_c = $lead_bean_1->send_vis_sms_c;

				$membershipbean->medicare_card_type_c = $lead_bean_1->medicare_card_type_c;
				$membershipbean->medicare_expiry_day_c = $lead_bean_1->medicare_expiry_day_c;

				$membershipbean->medicare_card_number_c = $lead_bean_1->medicarecardnumber_c;
				$membershipbean->medicarecard_expiry_month_c = $lead_bean_1->medicarecardexpirymonth_c;
				$membershipbean->medicarecard_expiry_year_c = $lead_bean_1->medicarecardexpiryyear_c;

				$membershipbean->address_effective_date_c = $pm_record['join_date_c'];

				//CRM_KUNAL ENDS
				if ($lead_bean_1->is_rebate_applicant_c == "yes") {
					$membershipbean->flg_trigger_rebate_c = 1;
					$membershipbean->flg_rebate_process_status_c = 'Pending';
				}

				///end of common update

				$crn_reference_number = "";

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
					$crn_reference_number = $membership_details['membership']['debitAccount']['chargeCard']['referenceNumber'];
				} else {
					log_integration_detail("API-HAMBS", "Error", "addMembership", "Canno getMember after creation", $function_response["error_msg"], $function_response["error_msg"], json_encode($newMemberid), json_encode($membership_details), "Leads", $pm_record['id']);
				}

				$membershipbean->save();
				$lead_bean_1->mem_membership_leadsmem_membership_ida =  $membershipbean->id;


				///start of credit card block
				if ($lead_bean_1->temp_crn_number_c <> "" && $lead_bean_1->debit_account_type_c == 'Credit Card' && $lead_bean_1->group_type_c == "Direct Debit") {
					if (!empty($crn_reference_number)) {
						//$GLOBALS['log']->fatal("membership return CRN value is" . $crn_reference_number);
						$temp_final_crn = $crn_reference_number;
					} else {
						if($lead_bean_1->lead_source <> "Web Application")
						{
							$temp_final_crn = $this->getCRN($lead_bean_1->membernumber_c, $set_url['MembershipIDLength']);
						}
						else{
							$temp_final_crn = $lead_bean_1->temp_crn_number_c;
						}
					}

					$current_timestamp = gmdate('YmdHis') . '000' . '+600';
					$message_id = uniqid("", true);

					$arguments = '<?xml version="1.0" encoding="UTF-8"?> <NABTransactMessage> <MessageInfo> <messageID>' . $message_id . '</messageID> <messageTimestamp>' . $current_timestamp . '</messageTimestamp> <timeoutValue>60</timeoutValue> <apiVersion>spxml-4.2</apiVersion> </MessageInfo> <MerchantInfo> <merchantID>' . $set_url['NAB_CLIENT_ID'] . '</merchantID> <password>' . $set_url['NAB_CLIENT_PWD'] . '</password> </MerchantInfo> <RequestType>Periodic</RequestType> <Periodic> <PeriodicList count="1"> <PeriodicItem ID="1"> <actionType>editcrn</actionType> <periodicType>5</periodicType> <crn>' . $lead_bean_1->temp_crn_number_c . '</crn> <newcrn>' . $temp_final_crn . '</newcrn></PeriodicItem> </PeriodicList> </Periodic> </NABTransactMessage>';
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
					//$GLOBALS['log']->fatal("response against Editfor new card " . $result);

					if ($result == "") {
						$GLOBALS['log']->fatal("Not Getting any response from NAB against Fingerprint API :" . $lead_bean_1->id);

						log_integration_detail("API-NAB", "Error", "addMembership", "Null", "Null response from NAB", "Null response from NAB", $arguments, $result, "Leads", $pm_record['id']);
					} else {
						$xml = simplexml_load_string($result); ///or die("Error: Cannot create object");

						if ($xml->Periodic->PeriodicList->PeriodicItem->responseCode == "00" && $xml->Periodic->PeriodicList->PeriodicItem->successful == "yes") {
							//$GLOBALS['log']->fatal("it is successful:" . $xml->Periodic->PeriodicList->PeriodicItem->responseText);
							$lead_bean_1->crn_number_c = $temp_final_crn;
						} else {

							$GLOBALS['log']->fatal("Get Eror Resoponse Against editing CRN :" . $lead_bean_1->id);
							log_integration_detail("API-NAB", "Error", "addMembership", $xml->Periodic->PeriodicList->PeriodicItem->responseCode, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $xml->Periodic->PeriodicList->PeriodicItem->responseText, $arguments, $result, "Leads", $pm_record['id']);
						}
					}
				} ///end of credit card block

				/////////////////// end of code
				//Credit Card Empty after converted to membership code for the Case:36816

				//$GLOBALS['log']->fatal("Before Saving Lead Bean from Postmembership API");
				// $lead_bean_1->credit_card_no_c = '';
				// $lead_bean_1->credit_card_expiry_month_c = '' ; // Expiry Month
				// $lead_bean_1->credit_card_expiry_year_c = ''; 
				
				// $lead_bean_1->load_relationship('leads_crd_cardtoken_1');
				// $cardIds = $lead_bean_1->leads_crd_cardtoken_1->get();
				// foreach($cardIds as $cardId)
				// {
				// 	$cardBean = BeanFactory::retrieveBean('CRD_CardToken', $cardId);
				// 	$cardBean->lead_card_no_c ='';	
				// 	$cardBean->save();
				// }

				$lead_bean_1->save();

				$membershipbean->load_relationship('mem_membership_contacts');

				//adding relationships from leads to membership
				$sql = "select * from   leads_contacts_1_c lc  where lc.leads_contacts_1leads_ida ='" . $lead_id . "' and deleted = 0";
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


				log_integration_detail("API-HAMBS", "Error", "addMembership", 'CRMS Error', $error_msg, $error_msg, json_encode($membership_details), json_encode($membership_details), "Leads", $pm_record['id']);


				return $function_response;
			}   /// end of addmembership throw error

		}





		//  return json_encode($membership);
	}

	function getCRN($memberid, $length)
	{
		$memberid = $memberid . $this->calculate_luhn($memberid);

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
}
