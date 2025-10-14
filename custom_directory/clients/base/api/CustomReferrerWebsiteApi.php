<?php
//crmupdate

include_once('custom/modules/mem_Membership/clients/base/api/getBSBDetails.php');
include_once('custom/modules/Leads/clients/base/api/postMembershipDetails.php');
include_once('custom/include/Helpers/AuthenticationHelperHambs.php');

class CustomReferrerWebsiteApi extends SugarApi
{

	private $attributes = array();
	private $validation_errors = array();

	public function registerApiRest()
	{
		return array(
			'CustomReferrerWebsitePost' => array(
				'reqType' => 'POST',
				'path' => array('saveDataToSugarcrm'),
				'noLoginRequired' => true,
				'method' => 'saveDataToSugarcrmFunc',
				'shortHelp' => 'Custom Api to create brand specific leads from their website',
			),


		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function saveDataToSugarcrmFunc($api, $args)
	{
		$GLOBALS['log']->fatal("CRMS -API has started execution Step 1 " . date("Y-m-d H:i:s"));
		// Check API Speed using $time_start
		$time_start = microtime(true);
		$headers = getallheaders();

		////// changes related to case 24520 (bypassing oauth 2///////

		global $current_user;
		$sql = "select parameter_value from cp_configuration_parameters where name='Website_Integration_User_ID'";
		$result_config_user = $GLOBALS['db']->query($sql);
		if ($result_config_user->num_rows == 0) {
			return array(
				"status" => "error",
				"error_code" => 1,
				"error_message" => "No Configuration Parameter record found as named Website_Integration_User_ID"
			);
		}
		$row_config_user = $result_config_user->fetch_assoc();
		if (empty($row_config_user['parameter_value'])) {
			return array(
				"status" => "error",
				"error_code" => 1,
				"error_message" => "No User ID defined for Website_Integration_User_ID configruation parameter"
			);
		}

		$userbean = BeanFactory::retrieveBean("Users", $row_config_user['parameter_value']);
		if (empty($userbean)) {
			return array(
				"status" => "error",
				"error_code" => 1,
				"error_message" => "Cannot Load user inforation for User id: " . $row_config_user['parameter_value']
			);
		}
		$current_user = $userbean;
		/*
		$response_authentication_check= AuthenticationHelperHambs::check_authentication_based_on_client_id_secret();
		if(!empty($response_authentication_check))
		{
			return array(
								"status" =>"error",
								"error_code" => "need_login",
								"error" => "need_login",
								"error_message" => $response_authentication_check
							);
		}
	*/

		////// end of changes related to case 24520 (bypassing oauth 2///////

		$GLOBALS['log']->fatal("CRMS -API has started execution Step 2 after auth check " . date("Y-m-d H:i:s"));

		$response = null;
		$lead_source = "Web Application";
		$this->attributes['lead_source'] = $lead_source;

		//error_log("mapbeans 22 - ".$this->attributes['lead_source']."  -   ".$this->attributes['association']);

		$has_missing_info = false;
		$missing_info_string = '';

		//Bean Field Mapping to the parameter mapping. Left side is received parameter name and right is the bean field 
		$bean_mapping = array(
			"lead_source" => "lead_source",
			"salutation" => "salutation",
			"first_name" => "first_name",
			"last_name" => "last_name",
			"email" => "email1",
			"mobile" => "phone_mobile",
			"phone_work" => "phone_work",
			"gender" => "gender_c",
			"dob" => "birthdate",
			"medicare_card_type" => "medicare_card_type_c",
			"medicare_card_no" =>  "medicarecardnumber_c",
			"medicare_card_ref_no" => "medicarecardreferencenumber_c",
			"medicare_card_exp_day" => "medicare_expiry_day_c",
			"medicare_card_exp_month" => "medicarecardexpirymonth_c",
			"medicare_card_exp_year" => "medicarecardexpiryyear_c",
			//crm
			"medicare_card_given_name" => "medicarecardgivenname_c",
			"medicare_card_surname" => "medicarecardsurname_c",
			"join_date" => "join_date_c",
			//crm
			"previous_health_fund" => "previous_healthfund_c",
			"previous_health_fund_mem_id" => "previous_healthfund_mem_id_c",
			"concession_card_type" => "concession_card_type_c",
			"concession_card_no" => "concession_card_number_c",
			"concession_card_exp_date" => "concession_card_expiry_date_c",
			"how_did_you_hear" => "hdyh_c",
			"promo_code" => "promo_c",
			"who_referred_you" => "who_referred_you_c",
			"additional_authority" => "additional_authority_c",
			"additional_authority_relationship" => "authority_relationship_c",
			"group_code" => "grp_group_leads_1grp_group_ida",
			"debit_account_type" => "debit_account_type_c",
			"direct_debit_start_date" => "direct_debit_start_date_c",
			"welcome_call" => "welcome_call_c",
			"assigned_user_id" => "assigned_user_id",
			"association" => "association_c",
			"benefit_bank_required" => "benefit_bank_required_c",
			"cooling_off" => "colling_off_c",
			"claiming_process_c" => "claiming_process_c",
			"oms_registration_c" => "oms_registration_c",
			"eligibility" => "elidgability_c",
			"pr_citizen" => "pr_citizen_c",
			"is_rebate_applicant" => "is_rebate_applicant_c",
			"waiting_periods" => "waiting_periods_c",
			"exclusive_restrict" => "exclusive_restrict_c",
			"lhc" => "lhc_c",
			"current_dhf_member_c" => "current_dhf_member_c",
			"all_people_hold_policy" => "all_people_hold_policy",
			"rebate_gap_scheme" => "rebate_gap_scheme_c",
			"excess" => "excess_c",
			"since_31st_age" => "since_31st_age_c",
			"referrer_id" => "referrer_id_c",
			"retained_age_based_discount_override" => "retained_age_based_dis_age_c",
			"become_member_receive_info" => "become_member_receive_info_c",
			"member_receive_info_list" => "member_receive_info_list_c",
			"is_partner_avant_member" => "is_partner_avant_member_c",
			"become_partner_receive_info" => "become_partner_receive_info_c",
			"partner_receive_info_list" => "partner_receive_info_list_c",
			"current_fund" => "current_fund_c",
			"eligilibilty_detail" => "eligilibilty_detail_c",
			"promotion" => "promotion_c",
			"membership_class" => "membership_class_c",
			"referred_by_existing_member" => "referred_by_existing_member_c",
			"previous_fund_transfer" => "previous_fund_transfer_c",
			"avant_member_id" => "avant_member_id_c",
			"avant_member_spouse_id" => "avan_member_spouse_id_c",
			"avant_member" => "avant_member_c",
			"lhc_percentage" => "lhc_percentage_c",
			"retained_age_based_discount" => "retained_age_based_discount_c",
			"campaign_id"	=> "campaign_id",
			"middle_name" => "middle_name_c",
			"medicarecardmiddlename" => "medicarecardmiddlename_c",
			"authority_level" => "authority_level_c",
			"home_address" => array(
				"street" => "primary_address_street",
				"suburb" => "primary_address_city",
				"state" => "primary_address_state",
				"postcode" => "primary_address_postalcode",
				"country" => "primary_address_country",

			),
			"postal_address" => array(
				"street" => "alt_address_street",
				"suburb" => "alt_address_city",
				"state" => "alt_address_state",
				"postcode" => "alt_address_postalcode",
				"country" => "alt_address_country",

			),
			"quotes" => array(
				"quote_state" => "state_c",
				"membership_class" => "membership_type_c",
				"hospital_cover" => "hospital_setcode_c",
				"extras_cover" => "ancillary_setcode_c",
				"oldest_age" => "oldest_age_c",
				"payment_frequency" => "payment_frequency_c",
				"rebate_tier" => "rebate_tier_c",
				"product_rate_code" => "product_rate_code_c",
				"product_rate_code_description" => "product_rate_code_desc_c",
				"total_premium" => "total_rate_c",
				"hospital_premium" => "hospital_set_rate_c",
				"extra_premium" => "ancillary_set_rate_c",
				"lhc_percentage" => "lhc_percentage_c",
				"hambs_effective_date" => "effective_date_c",
				"policy_start_date" => "policy_start_date_c",
				"quote_status" => "status_c",
				"retained_age_based_discount" => "retained_age_based_discount_c",
			),
			"other_members" => array(
				"relationship_code" => "relationship_code_c",
				"salutation" => "salutation",
				"first_name" => "first_name",
				"last_name" => "last_name",
				"mobile" => "phone_mobile",
				"email" => "email1",
				"gender" => "gender_c",
				"dob" => "birthdate",
				"medicare_card_type" => "medicare_card_type_c",
				"medicare_card_no" => "medicarecardnumber_c",
				"medicare_card_ref_no" => "medicarecardreferencenumber_c",
				"medicare_card_exp_day" => "",
				"medicare_card_exp_month" => "medicarecardexpirymonth_c",
				"medicare_card_exp_year" => "medicarecardexpiryyear_c",
				"previous_health_fund" => "previous_healthfund_c",
				"previous_health_fund_mem_id" => "previous_healthfund_mem_id_c",
				"concession_card_type" => "concession_card_type_c",
				"concession_card_no" => "concession_card_number_c",
				"concession_card_exp_date" => "concession_card_expiry_date_c",
				"full_time_student" => "full_time_student_c",
				"university_name" => "university_name_c",
				"lhc_entry_age" => "lhc_age_c",
				"current_fund" => "current_fund_c",
				"middle_name" => "middle_name_c",
				"lhc_percentage" => "lhc_c",
				"since_31st_age" => "since_31st_age_c",
				"pr_citizen" => "pr_citizen_c"
			),

			
			"debit_bank_info" => array(
				"debit_bank_bsb" => "debit_bank_bsb_no_c",
				"debit_bank_account_no" => "debit_bank_account_no_c",
				"debit_bank_account_name" => "debit_bank_account_name_c",
				"debit_bank_bsb_name" => "debit_bank_bsb_name_c"
			),
			"credit_bank_info" => array(
				"credit_bank_bsb" => "credit_bank_bsb_no_c",
				"credit_bank_account_no" => "credit_bank_account_no_c",
				"credit_bank_account_name" => "credit_bank_account_name_c",
				"credit_bank_bsb_name" => "credit_bank_bsb_name_c"
			),
			"card_info" => array(
				"card_type" => "card_type_c",
				"card_no" => "cardno_c",
				"card_holder_name" => "card_holder_name_c",
				"card_exp_month" => "expiry_month_c",
				"card_exp_year" => "expiry_year_c",
				"card_temp_crn" => "temp_crn_c"
			),

			"brand_code" => "brand_select_c",
			"rhca_authorisation_provided" => "rhca_authorisation_provided_c",
			"payroll_id" => "payroll_id_c",
			"send_save_for_later" => "send_save_for_later_c"
		);


		//Validation Mapping
		$validation_array = array(
			"lead_source" => "validateLeadSource",
			"first_name" => "validateFirstName",
			"last_name" => "validateLastName",
			"email" => "validateEmailAddress",
			"mobile" => "validateMobile",
			"dob" => "validateDOBDate",
			//"branch_code" => "validateLeadSource",
			"gender" => "validateGender",
			"group_code" => "validateGroupCode",

			"medicare_card_ref_no" => "validateMedicareCardRefNo",
			//"medicare_card_exp_day" => "validateMedicareExpDay",
			"medicare_card_exp_month" => "validateMedicareExpMonth",
			"medicare_card_exp_year" => "validateMedicareExpYear",
			"previous_health_fund_mem_id" => "validatePreviousHealthFundID",
			"concession_card_type" => "validateConcessionCard",
			"concession_card_exp_date" => "validateConcessionCard",
			"concession_card_no" => "validateConcessionCard",
			"promo_code" => "validatePromoCode",
			"who_referred_you" => "validateWhoReferredYou",
			"additional_authority_name" => "validateAdditionalAuthorityName",
			//"claiming_process" =>"validateClaimingProcess",
			//"oms_registration" >"validateOMSRegistration",
			"home_address" => "validateHomeAddress",
			"postal_address" => "validatePostalAddress",
			"debit_account_type" => "validateDebitAccountType",
			"direct_debit_start_date" => "validateDirectDebitStartDate",
			//"debit_bank_info" => "validateDebitBankInfo",
			//"credit_bank_info" => "validateCreditBankInfo",
			"card_info" => "validateCreditCardInfo",
			"quotes" => "validateQuoteInfo",
			"other_members" => "validateOtherMembersInfo",
			//"brand_code" => "validateBrandCode"

		);

		$GLOBALS['log']->fatal("CRMS -API has started execution Step 3" . date("Y-m-d H:i:s"));

		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
		$GLOBALS['log']->fatal("CRMS -tryin hto log");
		$GLOBALS['log']->fatal("CRMS SPEED - Before log_integration_detail " . (microtime(true) - $time_start));
		log_integration_detail("Custom Referrer Website Api", "Error", "My custom API", "Null", "Null Response", "TESTING custom API", "", "", "Leads", "");
		$GLOBALS['log']->fatal("CRMS SPEED - After log_integration_detail " . (microtime(true) - $time_start));
		$GLOBALS['log']->fatal("CRMS -tryin hto afetr log");
		// decoding the arguments received


		//code to map the data submitted and create private variables in class to store information

		$data_submitted = null;

		$GLOBALS['log']->fatal("CRMS -Before sql 1");

		$data_submitted = $args['data_submitted'];

		$GLOBALS['log']->fatal("CRMS -Before sql 2 ");

		// Check if Lead exists by email address
		$check_lead_sql = "SELECT l.id,l.status,lc.lead_id_c, ea.email_address,bean_id,bean_module,primary_address FROM email_addr_bean_rel eabr
		INNER JOIN email_addresses ea ON eabr.email_address_id = ea.id
        INNER JOIN leads l on l.id = eabr.bean_id
		INNER JOIN leads_cstm lc on l.id = lc.id_c
		where l.deleted = 0 and eabr.deleted = 0 and bean_module ='Leads' and email_address_caps ='" . $args['email'] . "';";

		$GLOBALS['log']->fatal("CRMS -Lead check sql " . $check_lead_sql);

		$check_lead_query = $GLOBALS['db']->query($check_lead_sql);

		$row_cnt = mysqli_num_rows($check_lead_query);

		$row_lead = $GLOBALS['db']->fetchByAssoc($check_lead_query);

		$GLOBALS['log']->fatal("CRMS SPEED - After Lead Enquiry using Email " . (microtime(true) - $time_start));

		if ($row_cnt > 0) {

			$args['id'] = $row_lead['id'];
		} else {
			// Try using reference number
			if (!empty($args['reference_no'])) {
				$check_lead_sql = "SELECT l.id,l.status,lc.lead_id_c, ea.email_address,bean_id,bean_module,primary_address FROM email_addr_bean_rel eabr
				INNER JOIN email_addresses ea ON eabr.email_address_id = ea.id
				INNER JOIN leads l on l.id = eabr.bean_id
				INNER JOIN leads_cstm lc on l.id = lc.id_c
				where l.deleted = 0 and eabr.deleted = 0 and bean_module ='Leads' and reference_no_c ='" . $args['reference_no'] . "';";

				$GLOBALS['log']->fatal("CRMS -Lead reference no check sql " . $check_lead_sql);

				$check_lead_query = $GLOBALS['db']->query($check_lead_sql);

				$row_cnt = mysqli_num_rows($check_lead_query);

				$row_lead = $GLOBALS['db']->fetchByAssoc($check_lead_query);
				if ($row_cnt > 0) {

					$args['id'] = $row_lead['id'];
				}
				$GLOBALS['log']->fatal("CRMS SPEED - After Lead Enquiry using Reference no" . (microtime(true) - $time_start));
			}
		}




		/* return array(
						"status" =>$row_lead['status'],
						"error_code" => $row_cnt,
						"error_message" => $row_lead['bean_id']
					);
		
		
		while ($row_lead = $GLOBALS['db']->fetchByAssoc($check_lead_query))
		{
			return array(
						"status" =>"errorlead",
						"error_code" => $row_cnt,
						"error_message" => $row_lead['id']
					);
			
		} */





		if (!empty($data_submitted)) {

			$data_submitted = explode(",", $data_submitted);
			foreach ($data_submitted as $val) {
				// error_log("CRMA 1 - ".$val);
				// error_log("CRMA 2 - ".json_encode($args,1));
				//error_log("CRMA 2 - ".$args[$val]);
				$this->parseArray($this->attributes[$val], $args[$val], $this);
				//error_log("CRMA 33 - ".$val." ".$this->attributes[$val]);
			}
		}
		global $db;
		$username = 'amaweb';

		// Build the query
		$query = "SELECT id FROM users WHERE user_name = '{$username}' AND deleted = 0";

		// Execute the query
		$result = $db->query($query);
		if ($row = $db->fetchByAssoc($result)) {
		    $userId = $row['id'];
		}

		$lead_bean = null;
		$existing_followup_lead = false;

		//checking for Lead ID
		if (empty($args['id'])) {
			//new lead
			$GLOBALS['log']->fatal("CRMS -For new Lead " . "timestamp:" . date("Y-m-d H:i:s"));
			//Required Params Validations for the first time creation

			//if($this->validateFirstName() and $this->validateLastName() and $this->validateEmailAddress() and $this->validateMobile() and $this->validateLeadSource() and $this->validateBrandCode())
			// if($this->validateFirstName() and $this->validateLastName() and $this->validateEmailAddress() and $this->validateMobile() and $this->validateLeadSource() )	
			if ($this->validateLastName() and $this->validateEmailAddress()) {	//Create the lead bean

				$lead_bean = BeanFactory::newBean("Leads");
				//$lead_bean->reference_no_c = 'DHF-'.time() . rand(10*45, 100*98);
				$lead_bean->reference_no_c = 'DHF-' . time() . chr(rand(65, 90));
				// get the fields from data submitted and put the values in the bean. Using the bean mapping to get the variable name dynamically 
				// as  the received fields can vary
				$lead_bean->assigned_user_id = $userId;
				if (!empty($this->attributes['convert_to_member']) && $this->attributes['convert_to_member'] == true) {
					$lead_bean->user_id_c = $userId;
				}
				
			} else {

				return array(
					"status" => "error",
					"error_code" => 1,
					"error_message" => $this->validation_errors
				);
			}
		} else {
			//existing lead

			//get the lead bean
			$lead_bean = BeanFactory::retrieveBean("Leads", $args['id']);
			$GLOBALS['log']->fatal("CRMS -For existing Lead " . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));
			if (!empty($this->attributes['convert_to_member']) && $this->attributes['convert_to_member'] == true) {
				$lead_bean->user_id_c = $userId;
			}
			
			if ($lead_bean == null) {
				return array(
					"status" => "error",
					"error_code" => 1,
					"error_message" => "Invalid lead"
				);
			} else if ($lead_bean->status == 'ConvertedToMembership') {
				return array(
					"status" => "error",
					"id" => $lead_bean->id,
					"error_code" => 1,
					"error_message" => "Lead has already been converted to membership"
				);
			}

			$GLOBALS['log']->fatal("CRMS - Followup Lead check: " . ($lead_bean->status == 'Follow up'));

			if ($lead_bean->status == 'Merged') {

				$lead_bean = BeanFactory::retrieveBean("Leads", $row_lead['lead_id_c']);
			}

			if (in_array($lead_bean->status, ['Dead', 'Not Interested', 'Opportunity', 'DNC'])) {
				$lead_bean->status = 'New';
			}
			else if ($lead_bean->status == 'NotEligible') {
				$GLOBALS['log']->fatal("CRMS - Seemal Assigning NotEligible to Recycled " . $lead_bean->id);
				$lead_bean->status = 'Recycled';
			}
			else if ($lead_bean->status == 'Follow up') {
				$GLOBALS['log']->fatal("CRMS - Existing Followup Lead " . $lead_bean->id);
				$existing_followup_lead = true;
			}
			// else 
			// {
			// 	return array(
			// 		"status" =>$row_lead['status'],
			// 		"id" => $lead_bean->id,
			// 		"error_code" => 13,
			// 		"error_message" =>"No update done"
			// 	);
			// }


		}


		//Do all the Validations
		foreach ($data_submitted as $val) {
			if (array_key_exists($val, $validation_array)) {

				$x = $validation_array[$val];
				[$this, $x]();
			}
		}



		/* $this->validateLeadDropDowns($lead_bean,$args['brand_code'],$args,$bean_mapping);
		$this->validateMembershipPersonsDropDowns($args['brand_code'],$args,$bean_mapping);
		$this->validateQuotesDropDowns($args['brand_code'],$args,$bean_mapping); */
		$GLOBALS['log']->fatal("CRMS -For existing Lead validation done for " . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));

		if (empty($this->validation_errors)) {
			try {
				//Code to do all the validation checks before proceeding to save the bean. If passed then save otherwise throw an error
				$GLOBALS['log']->fatal("CRMS SPEED - Before Lead Code " . (microtime(true) - $time_start));
				if (!empty($lead_bean)) {
					
					$GLOBALS['log']->fatal("CRMS SPEED - Mapping: All attr " . print_r($this->attributes, true));

					$other_members =  false;
					$quotes = false;
					$card_info = false;
					foreach ($data_submitted as $val) {

						if ($val == "other_members") {
							$other_members =  true;
							$GLOBALS['log']->fatal("CRMS - Mapping: Other Members_ Payload: " .print_r($this->attributes[$val], true));
							// If other members are passwd delete existing members and insert new ones
							if (!empty($args["id"])) {
								$delete_membership_sql = "update contacts c 
									left join contacts_cstm cs on c.id = cs.id_c
									left join leads_contacts_1_c lc on c.id=lc.leads_contacts_1contacts_idb 
									set c.deleted=1
									where lc.leads_contacts_1leads_ida = '" . $args["id"] . "' and cs.relationship_code_c<>'Membr' 
									and c.deleted=0 and lc.deleted=0";
								$delete_membership_query = $GLOBALS['db']->query($delete_membership_sql);
							}
						} else if ($val == "quotes") {
							$quotes =  true;
						} else if ($val == "card_info") {
							$card_info = true;
						} else if (!empty($lead_bean->id) && $val == 'lead_source' && (!empty($this->attributes['convert_to_member']) && $this->attributes['convert_to_member'] == true)) {
							// skipping lead_source for maf submission
						}
						else {
							$GLOBALS['log']->fatal("CRMS - Mapping: attributes: " . $this->attributes[$val] . " bean_mapping:" . $bean_mapping[$val]);
							// error_log("mapbeans - ".$bean_mapping[$val]."  -   ".$this->attributes[$val]);
							$this->mapParametersToBean($this->attributes[$val], $lead_bean, $bean_mapping[$val], $this);
						}
					}
					//setting location selection and site selection specifically as they are not passed as parameters in the request.
					//So need to hardcode set them. They are brand specific so picking the right value based on brand from fielddefs
					if (!empty($this->attributes['brand_code'])) {
						$brand_code = $this->attributes['brand_code'];

						$lead_bean->location_selection_c = $lead_bean->field_defs['location_selection_c']['visibility_grid']['values'][$brand_code][0];
						$lead_bean->site_selection_c = $lead_bean->field_defs['site_selection_c']['visibility_grid']['values'][$brand_code][0];
					}
					$GLOBALS['log']->fatal("CRMS -For existing Lead, Lead bean save" . $lead_bean->id . " timestamp:" . date("Y-m-d H:i:s"));

					$GLOBALS['log']->fatal("CRMS -attributesss " . print_r($this->attributes['convert_to_member'], true));
					if (!empty($this->attributes['convert_to_member']) and $this->attributes['convert_to_member'] == true) {
						$lead_bean->waiting_periods_c = 1;
						$lead_bean->lhc_c = 1;
						$lead_bean->exclusive_restrict_c = 1;
						$lead_bean->rebate_gap_scheme_c = 1;
						$lead_bean->benefit_limits_c = 1;
						$lead_bean->colling_off_c = 1;
						$lead_bean->transfer_consent_c = 1;
						$lead_bean->joint_partner_policy_c = 1;
					}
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
					
					$GLOBALS['log']->fatal("CRMS - Lead Source " . $this->attributes['lead_source'] . " timestamp:" . date("Y-m-d H:i:s"));
					$GLOBALS['log']->fatal("CRMS - Existing FU Lead?: " . $existing_followup_lead);
					if ($this->attributes['lead_source'] == "Web Quote") {
					}
					else if (!empty($this->attributes['convert_to_member']) && $this->attributes['convert_to_member'] == true) {
					}
					else if ($existing_followup_lead) {
						if (!in_array($current_user->id, $usersIds)) {
							$lead_bean->user_id_c = $current_user->id;
						}
						$lead_bean->assigned_user_id = $current_user->id;
						if($lead_bean->lead_source == "Web Application") {
							$lead_bean->user_id_c = $lead_bean->assigned_user_id;
							$GLOBALS['log']->fatal(" User was created from Web application so applying assigned to -> sold by " . $lead_bean->assigned_user_id);
						}
						$GLOBALS['log']->fatal("CRMS - Existing FU Lead so sold by is assigned user: sold_by_c/user_id_c=" . $lead_bean->user_id_c .' <==> assigned_user_id='. $lead_bean->assigned_user_id);
					}
					else {
						$lead_bean->assigned_user_id = $current_user->id;
					}
					
					$lead_bean->description = '';

					$getBSBarray = array(
						"debit_bsb" => $this->attributes['debit_bank_info']['debit_bank_bsb'],
						"credit_bsb" => $this->attributes['credit_bank_info']['debit_bank_bsb'],
						"lead_id" => $lead_bean->id,
						"brand_select" => $this->attributes['brand_code'],
						//"brand_select" => $this->attributes['brand_code']
					);
					
					$crms_hambs = new getBSBDetails();
					$response_bsb = $crms_hambs->getBSBDetailFunc($api, $getBSBarray);
					//error_log(json_encode($response_bsb));

					if ($response_bsb['debit_status'] == "OK") {

						$this->attributes['debit_bank_bsb_name'] = $response_bsb['debit_BsbName'];
						$this->attributes['debit_bank_name_c'] =  $response_bsb['debit_InstitutionName'];
						$this->attributes['debit_bank_address_c'] =  $response_bsb['debit_Address'];
						$this->attributes['debit_bank_state_c'] = $response_bsb['debit_StateCode'];
					}
					if ($response_bsb['credit_status'] == "OK") {

						$this->attributes['credit_bank_bsb_name'] = $response_bsb['credit_BsbName'];
						$this->attributes['credit_bank_name_c'] = $response_bsb['credit_InstitutionName'];
						$this->attributes['credit_bank_address_c'] =  $response_bsb['credit_Address'];
						$this->attributes['credit_bank_state_c'] =  $response_bsb['credit_StateCode'];
					}

					$GLOBALS['log']->fatal("CRMS - send_save_for_later_c=" . $lead_bean->send_save_for_later_c);

					$lead_bean->save();
					$GLOBALS['log']->fatal("CRMS - Existing FU Lead After Save Check: sold_by_c=" . $lead_bean->sold_by_c .' <==> assigned_user_id='. $lead_bean->assigned_user_id);


					$GLOBALS['log']->fatal("CRMS SPEED - After Lead Save 1 " . (microtime(true) - $time_start));



					$GLOBALS['log']->fatal("CRMS -For existing Lead, Lead bean save" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));

					if ($quotes) {
						$this->mapParametersToRelatedBean($this->attributes["quotes"], $lead_bean, $bean_mapping["quotes"], $this, "RQ_Rate_Quote", null);
						$GLOBALS['log']->fatal("CRMS -For existing Lead, Quotes save" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));
					}
					if ($other_members) {
						$this->mapParametersToRelatedBean($this->attributes["other_members"], $lead_bean, $bean_mapping["other_members"], $this, "Contacts", null);
						$GLOBALS['log']->fatal("CRMS -For existing Lead, Other members bean save" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));
					}

					
					if ($card_info) {
						//error_log("CRMA 2 - CARD INFO");
						//error_log("CRMA 4 -".json_encode($this->attributes["card_info"],1));		
						//error_log("CRMA 4 -".json_encode($bean_mapping["card_info"],1));
						$this->mapParametersToRelatedBean($this->attributes["card_info"], $lead_bean, $bean_mapping["card_info"], $this, "CRD_CardToken", null);

						$GLOBALS['log']->fatal("CRMS -For existing Lead, Card save" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));
					}
					$GLOBALS['log']->fatal("CRMS SPEED - After Related record save " . (microtime(true) - $time_start));
				}
				$GLOBALS['log']->fatal("CRMS -CCMS Before final Lead save");

				Create_Update_Membership_Record::$already_ran = false;
				$lead_bean->fetched_row['id'] = $lead_bean->id;

				// $lead_bean = BeanFactory::retrieveBean("Leads", $lead_bean->id);

				$GLOBALS['log']->fatal("CRMS JSON " . json_encode($lead_bean->id, 1));
				$GLOBALS['log']->fatal("CRMS JSON 1 " . json_encode($lead_bean->promotion_c, 1));
				$GLOBALS['log']->fatal("CRMS JSON 2 " . json_encode($lead_bean->campaign_name, 1));
				$GLOBALS['log']->fatal("CRMS JSON 3 " . json_encode($lead_bean->selected_campaign_dropdown_c, 1));

				$campaign_bean = BeanFactory::retrieveBean("Campaigns", $args['campaign_id']);
				$lead_bean->selected_campaign_dropdown_c = $campaign_bean->promotion_id_c;




				if (!empty($this->attributes['debit_bank_bsb_name'])) {

					$lead_bean->debit_bank_bsb_name_c = $this->attributes['debit_bank_bsb_name'];
					$lead_bean->debit_bank_name_c = $this->attributes['debit_bank_name_c'];
					$lead_bean->debit_bank_address_c = $this->attributes['debit_bank_address_c'];
					$lead_bean->debit_bank_state_c = $this->attributes['debit_bank_state_c'];
				}


				if (!empty($this->attributes['credit_bank_bsb_name'])) {

					$lead_bean->credit_bank_bsb_name_c = $this->attributes['credit_bank_bsb_name'];
					$lead_bean->credit_bank_name_c = $this->attributes['credit_bank_name_c'];
					$lead_bean->credit_bank_address_c = $this->attributes['credit_bank_address_c'];
					$lead_bean->credit_bank_state_c = $this->attributes['credit_bank_state_c'];
				}
				//Automatically ticks the Claiming Process and OMS Registration from MAF Website
				// if (empty($this->attributes['claiming_process'])) {

				// 	$lead_bean->claiming_process_c = true;
				// }
				// if (empty($this->attributes['oms_registration'])) {

				// 	$lead_bean->oms_registration_c = true;
				// }

				$lead_bean->save();
				$GLOBALS['log']->fatal("CRMS SPEED - After Lead Save 2 " . (microtime(true) - $time_start));
				$GLOBALS['log']->fatal("CRMS -After final Lead save");
				$missing_info = json_decode($lead_bean->description, true);
				//checking if we have any missing information
				if ((isset($missing_info['Lead']) and safeCount($missing_info['Lead']) > 0) || (isset($missing_info['Contact']) and safeCount($missing_info['Contact']) > 0)) {
					$has_missing_info =  true;
				}

				if ($has_missing_info) {
					return array(
						"status" => "success",
						"id" => $lead_bean->id,
						"reference_no" => $lead_bean->reference_no_c,

						"missing_information" => json_decode($lead_bean->description, true)
					);
				} else {
					//code of updating the hambs membership

					if (!empty($this->attributes['convert_to_member']) and $this->attributes['convert_to_member'] == true and $lead_bean->status != 'ConvertedToMembership') {
						try {

							//error_log("inside conversion".$base_url."  ". $oauth2_token_response->access_token );
							//calling posting membership API		
							$GLOBALS['log']->fatal("CRMS -For existing Lead, trying to convert" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));

							$postMemberArray = array(
								"data" => $lead_bean->id,
							);
							$GLOBALS['log']->fatal("CRMS SPEED - Before HAMBS Posting " . (microtime(true) - $time_start));
							$post_mem_det = new postMembershipDetails();
							$resp = $post_mem_det->postMembershipDetailsFunc($api, $postMemberArray);
							$GLOBALS['log']->fatal("CRMS SPEED - After HAMBS Posting " . (microtime(true) - $time_start));
							$GLOBALS['log']->fatal("CRMS -For existing Lead, after calling conversion api" . $lead_bean->id . "timestamp:" . date("Y-m-d H:i:s"));


							if ($resp['status'] == 'Error') {
								return array(
									"status" => "error",
									"id" => $lead_bean->id,
									"reference_no" => $lead_bean->reference_no_c,

									"error_code" => 1,
									"error_message" => $resp['error_msg']
								);
							} elseif ($resp['status'] == 'Ok') {
								return array(
									"status" => "success",
									"reference_no" => $lead_bean->reference_no_c,
									"membership_id" => $resp['success_msg'],

								);
							}
						} catch (Exception $e) {
							return array(
								"status" => "error",
								"id" => $lead_bean->id,
								"reference_no" => $lead_bean->reference_no_c,

								"error_code" => 1,
								"error_message" => $e->getMessage()
							);
						}
					} else {
						if ($lead_bean->status == 'ConvertedToMembership') {
							return array(
								"status" => "error",
								"id" => $lead_bean->id,
								"reference_no" => $lead_bean->reference_no_c,

								"error_code" => 1,
								"error_message" => "Lead already converted to membership"
							);
						} else {
							return array(
								"status" => "success",
								"reference_no" => $lead_bean->reference_no_c

							);
						}
					}
				}
			} catch (Exception $e) {
				return array(
					"status" => "error",
					"id" => $lead_bean->id,
					"reference_no" => $lead_bean->reference_no_c,

					"error_code" => 1,
					"error_message" => $e->getMessage()
				);
			}
		} else {
			return array(
				"status" => "error",
				"error_code" => 1,
				"error_message" => $this->validation_errors
			);
		}
	}

	/***************** Recursive function to map the data submitted to class variables ***********/

	function parseArray(&$thisObj, &$argsObj, $thisRef)
	{
		if (is_array($argsObj)) {

			foreach ($argsObj as $k => $v) {
				$thisRef->parseArray($thisObj[$k], $argsObj[$k], $thisRef);
			}
		} else {
			$thisObj = $argsObj;
		}
	}


	/***************** Recursive function to map the bean values to the local class attributes ****************/




	function mapParametersToBean(&$thisObj, &$beanObj, $beanMapArr, $thisRef)
	{
		if (is_array($thisObj)) {

			foreach ($thisObj as $key => $v) {
				if ($beanMapArr[$key] != "") {
					$thisRef->mapParametersToBean($thisObj[$key], $beanObj, $beanMapArr[$key], $thisRef);
				}
			}
		} else {
			if ($beanMapArr != "") {
				$beanObj->{$beanMapArr} = $thisObj;
				$GLOBALS['log']->fatal("CRMS -mapping bean function : $ beanObj->{$beanMapArr}=" . $thisObj .  " <==> value set as =" . $beanObj->{$beanMapArr});
			}
		}
	}



	function mapParametersToRelatedBean(&$thisObj, &$parentBeanObj, $beanMapArr, $thisRef, $type, $relatedBeanObj)
	{
		if (is_array($thisObj)) {
			for ($i = 0; $i < sizeof($thisObj); $i++) {

				$relatedBeanObj = BeanFactory::newBean($type);

				$arr = $thisObj[$i];
				foreach ($arr as $key => $v) {
					if ($beanMapArr[$key] != "") {
						//error_log("CRMA - ".$type);
						//error_log("CRMA - ".$beanMapArr[$key]);

						$thisRef->mapParametersToRelatedBean($arr[$key], $parentBeanObj, $beanMapArr[$key], $thisRef, $type, $relatedBeanObj);
					}
				}


				if ($type == "Contacts") {
					$relatedBeanObj->leads_contacts_1leads_ida = $parentBeanObj->id;
					$relatedBeanObj->save();
					if ($parentBeanObj->load_relationship('leads_contacts_1')) {

						$parentBeanObj->leads_contacts_1->add($relatedBeanObj);
					}
				} else if ($type == "RQ_Rate_Quote") {
					/* $relatedBeanObj->brand_select_c = $parentBeanObj->brand_select_c; // mapping brand_code as bean save is not getting the brand code at quote level
										$relatedBeanObj->badge_brand_c = $parentBeanObj->badge_brand_c; // mapping brand_code as bean save is not getting the brand code at quote level */

					$relatedBeanObj->leads_rq_rate_quote_1leads_ida = $parentBeanObj->id;
					$relatedBeanObj->brand_select_c = $parentBeanObj->brand_select_c;
					$relatedBeanObj->save();

					if ($parentBeanObj->load_relationship('leads_rq_rate_quote_1')) {

						$parentBeanObj->leads_rq_rate_quote_1->add($relatedBeanObj);
					}
				} else if ($type == "CRD_CardToken") {
					//error_log("CRMA relationship - ".$parentBeanObj->id);
					//error_log("CRMA relationship - ".$relatedBeanObj->id);
					$relatedBeanObj->leads_crd_cardtoken_1leads_ida = $parentBeanObj->id;
					$relatedBeanObj->save();

					//error_log("CRMA CRMA relationship - ".$relatedBeanObj->id);

					if ($parentBeanObj->load_relationship('leads_crd_cardtoken_1')) {

						$parentBeanObj->leads_crd_cardtoken_1->add($relatedBeanObj);
					}
				}
			}
		} else {
			if ($beanMapArr != "" && is_string($beanMapArr)) {
				if($beanMapArr == 'email1' && $type == 'Contacts') {
					$relatedBeanObj->save();
					$this->set_bean_field($relatedBeanObj, 'email_address', $thisObj);
				}
				else {
					$relatedBeanObj->{$beanMapArr} = $thisObj;	
				}
			}
		}
	}


	private function set_bean_field (&$bean, $sugar_field_name, $value) {
		$bean->emailAddress->dontLegacySave = true;
        switch ($sugar_field_name) {
            case 'email_address':
	            $email_addresses = explode(';', $value);
                $existingEmails = $bean->emailAddress->addresses;
                foreach ($existingEmails as $email) {
                    $bean->emailAddress->removeAddress($email['email_address']); // Unset primary email
                    if (!in_array($email['email_address'], $email_addresses)) {
                        $email_addresses[] = $email['email_address'];
                    }
                }
                // Now, add the new emails
                $i = 0;
                foreach ($email_addresses as $email_address) {
                    $primary = false;
                    if ($i == 0) { // First email will be primary
                        $primary = true;
                    }
                    if ($bean->emailAddress->isValidEmail($email_address)) {
                    	$bean->emailAddress->addAddress($email_address, $primary);
                    }
                    $i++;
                }
                $bean->emailAddress->save($bean->id, $bean->module_dir);
                break;
            default:
                $bean->$sugar_field_name = $value;
        }
 
        return;
    }

	/*************************** Validation Functions ************************************/


	private function validateFirstName()
	{

		//The first name  is mandatory and of size 16 
		$resp = true;

		if (empty($this->attributes['first_name']) || !isset($this->attributes['first_name']) || strlen($this->attributes['first_name']) > 16) {
			$resp = false;
			$this->validation_errors['first_name'] = "Invalid first name. Please check the length should not be greater than 16";
		}

		return $resp;
	}

	private function validateLastName()
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($this->attributes['last_name']) || !isset($this->attributes['last_name']) || strlen($this->attributes['last_name']) > 25) {
			$resp = false;
			$this->validation_errors['last_name'] = "Invalid last name. Please check the length should not be greater than 25";
		}

		return $resp;
	}
	private function validateEmailAddress()
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($this->attributes['email']) || !isset($this->attributes['email']) || !filter_var($this->attributes['email'], FILTER_VALIDATE_EMAIL) || strlen($this->attributes['email']) > 100) {

			$resp = false;
			$this->validation_errors['email'] = "Invalid email address. Please check the format and length should not be greater than 100";
		}

		return $resp;
	}
	private function validateLeadSource()
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($this->attributes['lead_source']) || !isset($this->attributes['lead_source'])) {

			$resp = false;
			$this->validation_errors['email'] = "Invalid lead source";
		}

		return true;
	}

	private function validateMobile()
	{
		$resp = true;

		if (empty(preg_match('/^[0-9]{10}+$/', $this->attributes['mobile']))) {
			$resp = false;
			$this->validation_errors['mobile'] = "Invalid mobile number";
		}
		return $resp;
	}

	private function validateGender()
	{

		$genderArray = array("Male", "Female", "Unknown");
		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($this->attributes['gender'])) {

			$resp = false;
			$this->validation_errors['gender'] = "Gender is required";
		}
		if (!in_array($this->attributes['gender'], $genderArray, true) and ($this->attributes['gender'] != ucfirst("male") or $this->attributes['gender'] != ucfirst("female") or $this->attributes['gender'] != ucfirst("Unknown"))) {

			$resp = false;
			$this->validation_errors['gender'] = "The acceptable values of gender are Male/Female/Unknown and is case sensitive";
		}
		return $resp;
	}

	private function validateGroupCode()
	{
		if (!empty($this->attributes['group_code'])) {
			$sq = new SugarQuery();
			$sq->select(array('id', 'name'));
			$sq->from(BeanFactory::getBean('GRP_Group'))->where()->equals('group_code_c', $this->attributes['group_code']);
			$sq->limit(1);
			$beans = $sq->execute();
			if (safeCount($beans) > 0) {
				foreach ($beans as $bean) {
					$this->attributes['group_code'] = $bean['id'];
				}
			} else {
				$this->validation_errors['group_code'] = "Provided group code does not exist.";
			}
		} else {
			$this->validation_errors['group_code'] = "Group Code is blank.";
		}
	}


	private function validateDOBDate()
	{

		$format = 'Y-m-d';

		$d = DateTime::createFromFormat($format, $this->attributes['dob']);
		// The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
		if ($d and  $d->format($format) === $this->attributes['dob']) {
		} else {
			$this->validation_errors['dob'] = "Invalid DOB. Please check the format (yyyy-mm-dd) and value";
		}
	}

	private function validateMedicareCardType()
	{

		//The first name  is mandatory and of size 16 

		return true;
	}

	private function validateMedicareCardRefNo()
	{

		if (!empty($this->attributes['medicare_card_ref_no'])) {

			if (empty(preg_match('/^[0-9]{1,1}$/', $this->attributes['medicare_card_ref_no']))) {
				$this->validation_errors['medicare_card_ref_no'] = "Invalid medicare card reference number";
			}
		}
	}

	private function validateMedicareExpDay()
	{

		if (!empty($this->attributes['medicare_card_type']) and empty($this->attributes['medicare_card_exp_day']) and $this->attributes['medicare_card_type'] == "Green") {
			$this->validation_errors['medicare_card_exp_day'] = "Medicare card expiry day is mandatory";
		}

		if (!empty($this->attributes['medicare_card_exp_day'])) {

			if (empty(preg_match('/^[0-9]{1,2}$/', $this->attributes['medicare_card_exp_day']))) {
				$this->validation_errors['medicare_card_exp_day'] = "Invalid medicare card day. Must be numeric and length must be two digits";
			} else if ($this->attributes['medicare_card_exp_day'] < 1 or $this->attributes['medicare_card_exp_day'] > 31) {

				$this->validation_errors['medicare_card_exp_day'] = "Medicare card expiry day must be between 1 and 31";
			} else if (empty($this->attributes['medicare_card_exp_month']) or empty($this->attributes['medicare_card_exp_year'])) {

				$this->validation_errors['medicare_card_exp_day'] = "Medicare card month and year cannot be blank";
			} else if (!empty($this->attributes['medicare_card_exp_month']) and !empty($this->attributes['medicare_card_exp_year'])) {

				$date = $this->attributes['medicare_card_exp_year'] . '-' . $this->attributes['medicare_card_exp_month'] . '-' . $this->attributes['medicare_card_exp_day'];

				if ($this->validateDate($date) == false) {
					$this->validation_errors['medicare_card_exp_day'] = "Medicare card expiry date is invalid. Please provide correct medicare card expiry day";
				}
			}
		}
	}

	private function validateMedicareExpMonth()
	{

		if (!empty($this->attributes['medicare_card_exp_month'])) {

			if (empty(preg_match('/^[0-9]{2,2}$/', $this->attributes['medicare_card_exp_month']))) {
				$this->validation_errors['medicare_card_exp_month'] = "Invalid medicare card expiry month. Must be numeric and length must be two digits";
			} else if ($this->attributes['medicare_card_exp_month'] < 1 or $this->attributes['medicare_card_exp_month'] > 12) {

				$this->validation_errors['medicare_card_exp_month'] = "Medicare card expiry month must be between 1 and 12";
			} else if (!empty($this->attributes['medicare_card_exp_year'])) {
				$currentYear  = date('Y');

				if ($currentYear == $this->attributes['medicare_card_exp_year']) {
					if ($this->attributes['medicare_card_exp_month'] < date('m')) {

						$this->validation_errors['medicare_card_exp_month'] = "Medicare card expiry month must be greater than or equal to current month if year is the same as current year";
					}
				}
			}
		}
	}

	private function validateMedicareExpYear()
	{

		if (!empty($this->attributes['medicare_card_exp_year'])) {

			if (empty(preg_match('/^[0-9]{4,4}$/', $this->attributes['medicare_card_exp_year']))) {
				$this->validation_errors['medicare_card_exp_year'] = "Invalid medicare card expiry year. Must be 'YYYY' format. Example- 2019";
			} else {
				$currentYear  = date('Y');

				if ($currentYear > $this->attributes['medicare_card_exp_year']) {


					$this->validation_errors['medicare_card_exp_year'] = "Medicare care card expiry year must be greater or equal to current year";
				}
			}
		}
	}


	private function validatePreviousHealthFundID()
	{
		if (!empty($this->attributes['previous_health_fund_mem_id']) and strlen($this->attributes['previous_health_fund_mem_id']) > 100) {
			$this->validation_errors['previous_health_fund_mem_id'] = "Medicare care card expiry year must be greater or equal to current year";
		}
	}

	private function validateConcessionCard()
	{
		$arr = array("concession_card_type", "concession_card_no", "concession_card_exp_date");
		$r = 2;
		$n = sizeof($arr);

		//This will check if any of the parameter is blank as if any concession card param is provided, we need all three information	
		$this->printCombination($arr, $n, $r, $this);

		if (!empty($this->attributes['concession_card_exp_date']) and $this->validateDate($this->attributes['concession_card_exp_date']) == false) {
			$this->validation_errors['concession_card_exp_date'] = "Invalid Concession card expiry date";
		} else if (!empty($this->attributes['concession_card_no']) and  strlen($this->attributes['concession_card_no']) > 30) {
			$this->validation_errors['concession_card_no'] = "Invalid Concession card number. Length must not be more than 30";
		} else if (!empty($this->attributes['home_address']['state']) and !empty($this->validation_errors['concession_card_exp_date'])) {

			$state = $this->attributes['home_address']['state'];

			if ($state != 'NSW' and $state != 'ACT') {
				$this->validation_errors['concession_card_type'] = "Concession card not applicable. Please check home address state (should be ACT/NSW)";
			}
		}
	}

	private function validatePromoCode()
	{
		if (!empty($this->attributes['promo_code']) and strlen($this->attributes['promo_code']) > 150) {
			$this->validation_errors['promo_code'] = "Promo code length must be less than 150";
		}
	}

	private function validateWhoReferredYou()
	{

		if (!empty($this->attributes['who_referred_you']) and strlen($this->attributes['who_referred_you']) > 255) {
			$this->validation_errors['who_referred_you'] = " 'Who referred you' length must be less than 256";
		}
	}
	private function validateAdditionalAuthorityName()
	{

		if (!empty($this->attributes['additional_authority_name']) and strlen($this->attributes['additional_authority_name']) > 255) {
			$this->validation_errors['additional_authority_name'] = " 'Additional Authority Name' length must be less than 256";
		}
	}

	private function validateHomeAddress()
	{

		$state_array =  array('VIC', 'NSW', 'NT', 'SA', 'WA', 'ACT', 'TAS', 'QLD');
		//Only checking for field size and state validation
		if (sizeof($this->attributes['home_address']) > 0) {
			if (!empty($this->attributes['home_address']['state']) and !in_array($this->attributes['home_address']['state'], $state_array))
				$this->validation_errors['home_address'] = " Home address state must be one of " . json_encode($state_array);
			else if (!empty($this->attributes['home_address']['suburb']) and strlen($this->attributes['home_address']['suburb']) > 100)
				$this->validation_errors['home_address'] = " Home address suburb length should be less than 100";
			else if (!empty($this->attributes['home_address']['postcode']) and strlen($this->attributes['home_address']['postcode']) > 20)
				$this->validation_errors['home_address'] = " Home address postcode length should be less than 20";
			else if (!empty($this->attributes['home_address']['country']) and strlen($this->attributes['home_address']['country']) > 255)
				$this->validation_errors['home_address'] = " Home address country length should be less than 255";
		}
	}
	private function validatePostalAddress()
	{

		$state_array =  array('VIC', 'NSW', 'NT', 'SA', 'WA', 'ACT', 'TAS', 'QLD');
		//Only checking for field size and state validation
		if (sizeof($this->attributes['postal_address']) > 0) {
			if (!empty($this->attributes['postal_address']['state']) and !in_array($this->attributes['postal_address']['state'], $state_array))
				$this->validation_errors['postal_address'] = " Postal address state must be one of " . json_encode($state_array);
			else if (!empty($this->attributes['postal_address']['suburb']) and strlen($this->attributes['postal_address']['suburb']) > 100)
				$this->validation_errors['postal_address'] = " Postal address suburb length should be less than 100";
			else if (!empty($this->attributes['postal_address']['postcode']) and strlen($this->attributes['postal_address']['postcode']) > 20)
				$this->validation_errors['postal_address'] = " Postal address postcode length should be less than 20";
			else if (!empty($this->attributes['postal_address']['country']) and strlen($this->attributes['postal_address']['country']) > 255)
				$this->validation_errors['postal_address'] = " Postal address country length should be less than 255";
		}
	}

	private function validateDebitAccountType()
	{
		$typeArray = array("Bank", "Credit Card");

		if (!empty($this->attributes['debit_account_type']) and !in_array($this->attributes['debit_account_type'], $typeArray)) {
			$this->validation_errors['debit_account_type'] = "Invalid debit account type";
		}
	}

	private function validateDirectDebitStartDate()
	{
		if (!empty($this->attributes['direct_debit_start_date']) and $this->validateDate($this->attributes['direct_debit_start_date']) ==  false) {
			$this->validation_errors['direct_debit_start_date'] = "Invalid direct debit date. Please check format (yyyy-mm-dd)";
		}
	}

	private function validateCreditCardInfo()
	{

		if ($this->attributes['debit_account_type'] == "Credit Card") {

			foreach ($this->attributes['card_info']  as $card) {

				if (empty($card['card_no']) or empty($card['card_holder_name'])  or empty($card['card_exp_month']) or empty($card['card_exp_year'])) {
					$this->validation_errors['card_info'] = "Please provide Credit Card details ( Number, Name, Expiry Month, Expiry Year)";
				}


				if (!empty($card['card_exp_month'])) {

					if (empty(preg_match('/^[0-9]{2,2}$/', $card['card_exp_month']))) {
						$this->validation_errors['card_info'] = "Invalid credit card expiry month. Must be numeric and length must be two digits";
					} else if ($card['card_exp_month'] < 1 or $card['card_exp_month'] > 12) {

						$this->validation_errors['card_info'] = "Credit card expiry month must be between 1 and 12";
					} else if (!empty($card['card_exp_year'])) {
						$currentYear  = date('Y');

						if ($currentYear == $card['card_exp_month']) {
							if ($card['card_exp_month'] < date('m')) {

								$this->validation_errors['card_info'] = "Credit card expiry month must be greater than or equal to current month if year is the same as current year";
							}
						}
					}
				}


				if (!empty($card['card_exp_year'])) {

					if (empty(preg_match('/^[0-9]{4,4}$/', $card['card_exp_year']))) {
						$this->validation_errors['card_info'] = "Invalid credit card expiry year. Must be 'YYYY' format. Example- 2019";
					} else {
						$currentYear  = date('Y');

						if ($currentYear > $card['card_exp_year']) {
							$this->validation_errors['card_info'] = "Credit care card expiry year must be greater or equal to current year";
						}
					}
				}
			}
		} else {
			if (!empty($this->attributes['card_info']['card_no']) or !empty($this->attributes['card_info']['card_holder_name'])  or !empty($this->attributes['card_info']['card_exp_month']) or !empty($this->attributes['card_info']['card_exp_year'])) {
				$this->validation_errors['card_info'] = "Debit Account type is Bank. Please remove the credit card information.";
			}
		}
	}




	private function validateQuoteInfo()
	{
		$state_array =  array('VIC', 'NSW', 'NT', 'SA', 'WA', 'ACT', 'TAS', 'QLD');

		if (is_array($this->attributes) && is_array($this->attributes['quotes']) && safeCount($this->attributes['quotes']) > 0) {
			$usedCount = 0;
			foreach ($this->attributes['quotes'] as $quote) {
				if (!empty($quote['oldest_age']) and !is_numeric($quote['oldest_age'])) {
					$this->validation_errors['quotes'] = "Oldest age in the quote must be numeric";
				} else if (!empty($quote['rebate_tier']) and !is_numeric($quote['rebate_tier'])) {
					if (empty(preg_match('/^[0-9]{1,1}$/', $quote['rebate_tier']))) {
						$this->validation_errors['quotes'] = "Invalid rebate tier";
					}
				} else if (!empty($quote['product_rate_code']) and strlen($quote['product_rate_code']) > 100) {

					$this->validation_errors['quotes'] = "Length of product rate code must be less than 100 characters";
				} else if (!empty($quote['product_rate_code_description']) and strlen($quote['product_rate_code_description']) > 255) {

					$this->validation_errors['quotes'] = "Length of product rate code description must be less than 255 characters";
				} else if (!empty($quote['hambs_effective_date']) and $this->validateDate($quote['hambs_effective_date']) ==  false) {

					$this->validation_errors['quotes'] = "Invalid HAMBS effective date";
				} else if (!empty($quote['policy_start_date']) and $this->validateDate($quote['policy_start_date']) ==  false) {

					$this->validation_errors['quotes'] = "Invalid policy start date";
				} else if (!empty($quote['quote_status']) and !in_array($quote['quote_status'], array('Used', 'Draft'))) {

					$this->validation_errors['quotes'] = "Invalid quote status. Accepted Values are Draft / Used";
				} else if (!empty($quote['quote_state']) and !in_array($quote['quote_state'], $state_array)) {

					$this->validation_errors['quotes'] = " Quote state must be one of " . json_encode($state_array);
				}
			}
		}
	}

	private function validateOtherMembersInfo()
	{
		if (is_array($this->attributes) && is_array($this->attributes['other_members']) && safeCount($this->attributes['other_members']) > 0) {
			foreach ($this->attributes['other_members'] as $member) {
				$this->validateOtherMembersFirstName($member);
				$this->validateOtherMembersLastName($member);
				$this->validateOtherMembersEmailAddress($member);
				$this->validateOtherMembersMobile($member);
				$this->validateOtherMembersGender($member);
				$this->validateOtherMembersDOBDate($member);
				$this->validateOtherMembersMedicareCardType($member);
				$this->validateOtherMembersMedicareCardRefNo($member);
				$this->validateOtherMembersMedicareExpDay($member);
				$this->validateOtherMembersMedicareExpMonth($member);
				$this->validateOtherMembersMedicareExpYear($member);
				$this->validateOtherMembersPreviousHealthFundID($member);
				$this->validateOtherMembersConcessionCard($member);
			}
		}
	}


	private function validateBrandCode()
	{
		$resp = true;

		if (!isset($this->attributes['brand_code']) or empty($this->attributes['brand_code'])) {

			$resp = false;

			$this->validation_errors['brand_code'] = "B1rand code is mandatory. Please provide brand code";
		} else {
			//check if brand code is a valid code
			global $app_list_strings;

			$val = $app_list_strings['brand_list'];

			if (empty($this->attributes['brand_code'])) {
				$this->validation_errors['brand_code'] = "B2rand code is mandatory. Please provide brand code";
				$resp = false;
			} else if (!empty($this->attributes['brand_code']) and !array_key_exists($this->attributes['brand_code'], $val)) {

				$resp = false;

				$this->validation_errors['brand_code'] = "Invalid brand code";
			}
		}

		return $resp;
	}


	private function validateLeadDropDowns($lead_bean, $brand_code, $args, $bean_mapping)
	{
		$fieldArray =  array("salutation", "previous_healthfund_c", "concession_card_type_c", "hdyh_c", "authority_relationship_c", "quote_state_c");
		global $app_list_strings;

		foreach ($fieldArray as $field) {

			$fieldDef = $lead_bean->field_defs[$field]['visibility_grid']['values'][$brand_code];
			$key = array_search($field, $bean_mapping);

			if (isset($args[$key])) {
				if (empty($fieldDef) or $fieldDef == '') {
					//This is normal drop down and not a brand code based Dependant dropdown
					//	if(array_key_exists($args[$key], )


					if (!array_key_exists($args[$key], $app_list_strings[$lead_bean->field_defs[$field]['options']])) {
						$this->validation_errors[$key] = "Value '" . $args[$key] . "' doesnt exist in the HAMBS";
					}
				} else {
					//This is brand code based dependant dropdown

					if (!in_array($args[$key], $fieldDef)) {
						$this->validation_errors[$key] = "Value '" . $args[$key] . "' doesnt exist in the HAMBS";
					}
				}
			}
		}
	}

	private function validateMembershipPersonsDropDowns($brand_code, $args, $bean_mapping)
	{
		$contact_bean = BeanFactory::retrieveBean('Contacts');
		$fieldArray =  array("relationship_code_c", "concession_card_type_c", "previous_healthfund_c");
		global $app_list_strings;

		foreach ($fieldArray as $field) {


			$fieldDef = $contact_bean->field_defs[$field]['visibility_grid']['values'][$brand_code];
			$key = array_search($field, $bean_mapping['other_members']);

			if (isset($args['other_members'])) {
				foreach ($args['other_members'] as $member) {
					if (isset($member[$key])) {
						if (empty($fieldDef) or $fieldDef == '') {
							//This is normal drop down and not a brand code based Dependant dropdown
							//	if(array_key_exists($args[$key], )

							if (!array_key_exists($member[$key], $app_list_strings[$contact_bean->field_defs[$field]['options']])) {
								$this->validation_errors['other_members'] = "Value '" . $member[$key] . "' doesnt exist in the HAMBS";
							}
						} else {
							//This is brand code based dependant dropdown

							if (!in_array($member[$key], $fieldDef)) {
								$this->validation_errors['other_members'] = "Value '" . $member[$key] . "' doesnt exist in the HAMBS" . json_encode($fieldDef);
							}
						}
					}
				}
			}
		}
	}


	private function validateQuotesDropDowns($brand_code, $args, $bean_mapping)
	{
		$quote_bean = BeanFactory::retrieveBean('RQ_Rate_Quote');
		$fieldArray =  array("membership_type_c", "hospital_setcode_c", "ancillary_setcode_c", "payment_frequency_c", "state_c");
		global $app_list_strings;
		if (isset($args['quotes'])) {

			foreach ($fieldArray as $field) {


				$fieldDef = $quote_bean->field_defs[$field]['visibility_grid']['values'][$brand_code];
				$key = array_search($field, $bean_mapping['quotes']);

				foreach ($args['quotes'] as $quote) {
					if (isset($quote[$key])) {

						if ($key == "quote_state") {

							$leadBean = BeanFactory::retrieveBean('Leads');
							$leadQuoteStateFieldDef = $leadBean->field_defs['quote_state_c']['visibility_grid']['values'][$brand_code];

							if (!in_array($quote[$key], $leadQuoteStateFieldDef)) {
								$this->validation_errors['quotes'] = "Quote state Value '" . $quote[$key] . "' doesnt exist in the HAMBS" . json_encode($leadQuoteStateFieldDef);
							}
						} else {
							if (empty($fieldDef) or $fieldDef == '') {
								//This is normal drop down and not a brand code based Dependant dropdown
								//	if(array_key_exists($args[$key], )


								if (!array_key_exists($quote[$key], $app_list_strings[$quote_bean->field_defs[$field]['options']])) {
									$this->validation_errors['quotes'] = "Value '" . $quote[$key] . "' doesnt exist in the HAMBS";
								}
							} else {
								//This is brand code based dependant dropdown

								if (!in_array($quote[$key], $fieldDef)) {
									$this->validation_errors['quotes'] = "Value '" . $quote[$key] . "' doesnt exist in the HAMBS" . json_encode($fieldDef);
								}
							}
						}
					}
				}
			}
		}
	}


	/********************** HELPER FUNCTIONS **********************/

	private  function validateOtherMembersFirstName($member)
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($member['first_name']) || !isset($member['first_name']) || strlen($member['first_name']) > 16) {
			$resp = false;
			$this->validation_errors['other_members'] = "Invalid first name - " . $member['first_name'] . ".Please check the length should not be greater than 16";
		}

		return $resp;
	}

	private  function validateOtherMembersLastName($member)
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($member['last_name']) || !isset($member['last_name']) || strlen($member['last_name']) > 25) {
			$resp = false;
			$this->validation_errors['other_members'] = "Invalid last name- " . $member['last_name'] . " Please check the length should not be greater than 25";
		}

		return $resp;
	}
	private  function validateOtherMembersEmailAddress($member)
	{

		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($member['email']) || !isset($member['email']) || !filter_var($member['email'], FILTER_VALIDATE_EMAIL) || strlen($member['email']) > 100) {

			$resp = false;
			$this->validation_errors['other_members'] = "Invalid email address - " . $member['last_name'] . ".Please check the format and length should not be greater than 100";
		}

		return $resp;
	}



	private  function validateOtherMembersMobile($member)
	{
		$resp = true;

		if (empty(preg_match('/^[0-9]{10}+$/', $member['mobile']))) {
			$resp = false;
			$this->validation_errors['other_members'] = "Invalid mobile number" . $member['mobile'];
		}
		return $resp;
	}

	private  function validateOtherMembersGender($member)
	{

		$genderArray = array("Male", "Female", "Unknown");
		//The first name  is mandatory and of size 16 
		$resp = true;
		if (empty($member['gender'])) {

			$resp = false;
			$this->validation_errors['gender'] = "Gender is required";
		}
		if (!in_array($member['gender'], $genderArray, true) and ($member['gender'] != ucfirst("male") or $member['gender'] != ucfirst("female") or $member['gender'] != ucfirst("unknown"))) {

			$resp = false;
			$this->validation_errors['other_members'] = "The acceptable values of gender are Male/Female/ Unknown and is case sensitive";
		}
		return $resp;
	}



	private  function validateOtherMembersDOBDate($member)
	{

		$format = 'Y-m-d';

		$d = DateTime::createFromFormat($format, $member['dob']);
		// The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
		if ($d and  $d->format($format) === $member['dob']) {
		} else {
			$this->validation_errors['other_members'] = "Invalid DOB - " . $member['dob'] . ". Please check the format (yyyy-mm-dd) and value";
		}
	}

	private  function validateOtherMembersMedicareCardType($member)
	{

		//The first name  is mandatory and of size 16 

		return true;
	}

	private  function validateOtherMembersMedicareCardRefNo($member)
	{

		if (!empty($member['medicare_card_ref_no'])) {

			if (empty(preg_match('/^[0-9]{1,1}$/', $member['medicare_card_ref_no']))) {
				$this->validation_errors['other_members'] = "Invalid medicare card reference number";
			}
		}
	}

	private  function validateOtherMembersMedicareExpDay($member)
	{

		if (!empty($member['medicare_card_type']) and empty($member['medicare_card_exp_day']) and $member['medicare_card_type'] == "Green") {
			$this->validation_errors['other_members'] = "Medicare card expiry day is mandatory";
		}

		if (!empty($member['medicare_card_exp_day'])) {

			if (empty(preg_match('/^[0-9]{1,2}$/', $member['medicare_card_exp_day']))) {
				$this->validation_errors['other_members'] = "Invalid medicare card day. Must be numeric and length must be two digits";
			} else if ($member['medicare_card_exp_day'] < 1 or $member['medicare_card_exp_day'] > 31) {

				$this->validation_errors['other_members'] = "Medicare card expiry day must be between 1 and 31";
			} else if (empty($member['medicare_card_exp_month']) or empty($member['medicare_card_exp_year'])) {

				$this->validation_errors['other_members'] = "Medicare card month and year cannot be blank";
			} else if (!empty($member['medicare_card_exp_month']) and !empty($member['medicare_card_exp_year'])) {

				$date = $member['medicare_card_exp_year'] . '-' . $member['medicare_card_exp_month'] . '-' . $member['medicare_card_exp_day'];

				if ($this->validateDate($date) == false) {
					$this->validation_errors['other_members'] = "Medicare card expiry date is invalid. Please provide correct medicare card expiry day";
				}
			}
		}
	}

	private  function validateOtherMembersMedicareExpMonth($member)
	{

		if (!empty($member['medicare_card_exp_month'])) {

			if (empty(preg_match('/^[0-9]{2,2}$/', $member['medicare_card_exp_month']))) {
				$this->validation_errors['other_members'] = "Invalid medicare card expiry month. Must be numeric and length must be two digits";
			} else if ($member['medicare_card_exp_month'] < 1 or $member['medicare_card_exp_month'] > 12) {

				$this->validation_errors['other_members'] = "Medicare card expiry month must be between 1 and 12";
			} else if (!empty($member['medicare_card_exp_year'])) {
				$currentYear  = date('Y');

				if ($currentYear == $member['medicare_card_exp_year']) {
					if ($member['medicare_card_exp_month'] < date('m')) {

						$this->validation_errors['other_members'] = "Medicare card expiry month must be greater than or equal to current month if year is the same as current year";
					}
				}
			}
		}
	}

	private  function validateOtherMembersMedicareExpYear($member)
	{

		if (!empty($member['medicare_card_exp_year'])) {

			if (empty(preg_match('/^[0-9]{4,4}$/', $member['medicare_card_exp_year']))) {
				$this->validation_errors['other_members'] = "Invalid medicare card expiry year. Must be 'YYYY' format. Example- 2019";
			} else {
				$currentYear  = date('Y');

				if ($currentYear > $member['medicare_card_exp_year']) {


					$this->validation_errors['other_members'] = "Medicare care card expiry year must be greater or equal to current year";
				}
			}
		}
	}


	private  function validateOtherMembersPreviousHealthFundID($member)
	{
		if (!empty($member['previous_health_fund_mem_id']) and strlen($member['previous_health_fund_mem_id']) > 100) {
			$this->validation_errors['other_members'] = "Medicare care card expiry year must be greater or equal to current year";
		}
	}


	private function validateOtherMembersConcessionCard($member)
	{
		$arr = array("concession_card_type", "concession_card_no", "concession_card_exp_date");
		$r = 2;
		$n = sizeof($arr);

		//This will check if any of the parameter is blank as if any concession card param is provided, we need all three information	
		$this->printOtherMembersCombination($arr, $n, $r, $this, $member);

		if (!empty($member['concession_card_exp_date']) and $this->validateDate($member['concession_card_exp_date']) == false) {
			$this->validation_errors['other_members'] = "Invalid Concession card expiry date";
		} else if (!empty($member['concession_card_no']) and strlen($member['concession_card_no']) > 30) {
			$this->validation_errors['other_members'] = "Invalid Concession card number. Length must not be more than 30";
		} else if (!empty($this->attributes['home_address']['state'])) {

			$state = $this->attributes['home_address']['state'];

			if (($state != 'NSW' and $state != 'ACT') and (!empty($member['concession_card_no']) or !empty($member['concession_card_exp_date']) or !empty($member['concession_card_type']))) {
				$this->validation_errors['other_members']   = "Concession card not applicable. Please check home address state (should be ACT/NSW)";
			}
		}
	}

	private function validateDate($date, $format = 'Y-m-d')
	{
		$d = DateTime::createFromFormat($format, $date);
		// The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
		return $d && $d->format($format) === $date;
	}
	/* New - User Interface Migrate Validation on Claiming Process and OMS Registration - Starts */
	private function validateClaimingProcess()
	{

		//The Claiming Process  is mandatory  
		$resp = true;

		if (empty($this->attributes['claiming_process_c']) || !isset($this->attributes['claiming_process_c'])) {
			$resp = false;
			$this->validation_errors['claiming_process_c'] = "Please select Claiming Process";
		}

		return $resp;
	}
	private function validateOMSRegistration()
	{

		//The OMSRegistration  is mandatory 
		$resp = true;

		if (empty($this->attributes['oms_registration_c']) || !isset($this->attributes['oms_registration_c'])) {
			$resp = false;
			$this->validation_errors['oms_registration_c'] = "Please select OMS Registration";
		}

		return $resp;
	}
	/* New - User Interface Migrate Validation on Claiming Process and OMS Registration - ENDS*/
	private function printOtherMembersCombination($arr, $n, $r, &$thisRef, $member)
	{
		// A temporary array to store 
		// all combination one by one 
		$data = array();

		// Print all combination using 
		// temprary array 'data[]' 
		$this->combinationUtil($arr, $n, $r, 0, $data, 0, $thisRef, $member);

		// return $data;
	}


	private function combinationUtil($arr, $n, $r, $index, &$data, $i, &$thisRef)
	{

		if ($index == $r) {
			for ($j = 0; $j < $r - 1; $j++) {
				$k = $j + 1;

				if ((empty($data[$j]) and !empty($data[$k])) or (empty($data[$k]) and !empty($data[$j]))) {
					$thisRef->validation_errors['concession_card_exp_date'] = "Please provide all information for concession card";
				}
			}
			return;
		}

		// When no more elements are  
		// there to put in data[] 
		if ($i >= $n)
			return;

		// current is included, put 
		// next at next location
		//error_log(json_encode( $arr[$i]));
		$dd = $arr[$i];
		$data[$index] = $this->attributes[$dd];
		$this->combinationUtil($arr, $n, $r, $index + 1, $data, $i + 1, $thisRef);

		// current is excluded, replace  
		// it with next (Note that i+1  
		// is passed, but index is not changed) 
		$this->combinationUtil($arr, $n, $r, $index, $data, $i + 1, $thisRef);
	}



	private function printCombination($arr, $n, $r, &$thisRef)
	{
		// A temporary array to store 
		// all combination one by one 
		$data = array();

		// Print all combination using 
		// temprary array 'data[]' 
		$this->combinationUtil($arr, $n, $r, 0, $data, 0, $thisRef);

		// return $data;
	}


	private function otherMemberscombinationUtil($arr, $n, $r, $index, &$data, $i, &$thisRef, $member)
	{

		if ($index == $r) {
			for ($j = 0; $j < $r - 1; $j++) {
				$k = $j + 1;

				if ((empty($data[$j]) and !empty($data[$k])) or (empty($data[$k]) and !empty($data[$j]))) {
					$thisRef->validation_errors['other_members'] = "Please provide all information for concession card";
				}
			}
			return;
		}

		// When no more elements are  
		// there to put in data[] 
		if ($i >= $n)
			return;

		// current is included, put 
		// next at next location
		//error_log(json_encode( $arr[$i]));
		$dd = $arr[$i];
		$data[$index] = $member[$dd];
		$this->otherMemberscombinationUtil($arr, $n, $r, $index + 1, $data, $i + 1, $thisRef, $member);

		// current is excluded, replace  
		// it with next (Note that i+1  
		// is passed, but index is not changed) 
		$this->otherMemberscombinationUtil($arr, $n, $r, $index, $data, $i + 1, $thisRef, $member);
	}
}