<?php


class SearchLeadbyReferenceBasedonBasicAuth extends SugarApi
{

	private $bean_mapping = array(
		"lead_source" => "lead_source",
		"salutation" => "salutation",
		"first_name" => "first_name",
		"last_name" => "last_name",
		"email" => "email1",
		"mobile" => "phone_mobile",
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
		//"who_referred_you" =>"who_referred_you_c",
		"additional_authority_name" => "additional_authority_c",
		"additional_authority_relationship" => "authority_relationship_c",
		"group_code" => "group_code_c",
		"debit_account_type" => "debit_account_type_c",
		"direct_debit_start_date" => "direct_debit_start_date_c",
		"welcome_call" => "welcome_call_c",
		"assigned_user_id" => "assigned_user_id",
		"association_c" => "association_c",
		"benefit_bank_required_c" => "benefit_bank_required_c",
		"additional_authority_c" => "additional_authority_c",
		"colling_off_c" => "colling_off_c",
		"elidgability_c" => "elidgability_c",
		"pr_citizen_c" => "pr_citizen_c",
		"is_rebate_applicant_c" => "is_rebate_applicant_c",
		"waiting_periods_c" => "waiting_periods_c",
		"exclusive_restrict_c" => "exclusive_restrict_c",
		"lhc_c" => "lhc_c",
		"current_dhf_member_c" => "current_dhf_member_c",
		"rebate_gap_scheme_c" => "rebate_gap_scheme_c",
		"excess_c" => "excess_c",
		"status" => "status",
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
		"id" => "id",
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
			"since_31st_age" => "since_31st_age_c"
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
		"debit_bank_info" => array(
			"debit_bank_bsb" => "debit_bank_bsb_no_c",
			"debit_bank_account_no" => "debit_bank_account_no_c",
			"debit_bank_account_name" => "debit_bank_account_name_c",

		),
		"credit_bank_info" => array(
			"debit_bank_bsb" => "credit_bank_bsb_no_c",
			"debit_bank_account_no" => "credit_bank_account_no_c",
			"debit_bank_account_name" => "credit_bank_account_name_c",

		),
		"card_info" => array(
			"card_type" => "card_type_c",
			//"card_no" => "cardno_c",
			"card_holder_name" => "card_holder_name_c",
			"card_exp_month" => "expiry_month_c",
			"card_exp_year" => "expiry_year_c",
			"card_temp_crn" => "temp_crn_c",
			"card_status" => "card_status_c"
		),

		"brand_code" => "brand_select_c",

	);

	private $blockFields = array("home_address", "postal_address", "debit_bank_info", "credit_bank_info");


	private $relatedModuleBlocks = array(
		"other_members" =>
		array(
			"relationship" => "leads_contacts_1", "filter" => array("field" => "relationship_code_c", "values" => array("Membr"))
		),
		"quotes" =>
		array(
			"relationship" => "leads_rq_rate_quote_1", "filter" => array()
		),
		"card_info" =>
		array(
			"relationship" => "leads_crd_cardtoken_1", "filter" => array("field" => "card_status_c", "values" => array("Inactive"))
		),


	);



	public function registerApiRest()
	{
		return array(
			'SearchLeadbyReferenceBasedonBasicAuth' => array(
				'reqType' => ['GET', 'POST'],
				'path' => array('searchLeadbyReferenceNumberUsingBasicAuth'),
				'noLoginRequired' => true,
				'method' => 'getLeadbyReferenceNumberUsingBasicAuth',
				'shortHelp' => 'Search Lead by Reference number using Basic Auth supported API',
			),


		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function getLeadbyReferenceNumberUsingBasicAuth($api, $args)
	{
		require_once('custom/include/Helpers/AuthenticationHelperHambs.php');


		/// checking authentication
		$response_authentication_check = AuthenticationHelperHambs::check_authentication_based_on_client_id_secret();
		/*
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
		/// end of checking authentication

		$response = array("status" => "error", "error_code" => "", "error" => "", "error_message" => "", "leadID" => "", "leadDetail" => array());
		if (empty($args['reference_no'])) {
			$response["status"] = "error";
			$response["error_code"] = "reference_no_missing";
			$response["error"] = "reference_no_missing";
			$response["error_message"] = "reference_no input is missing";

			return $response;
		}


		$sql = "select id from leads, leads_cstm where id=id_c and deleted=0 and reference_no_c='{$args['reference_no']}' order by date_entered desc Limit 1";
		$result = $GLOBALS['db']->query($sql);

		if ($result->num_rows == 0) {
			$response["status"] = "error";
			$response["error_code"] = "no_lead_found";
			$response["error"] = "no_lead_found";
			$response["error_message"] = "No Lead Found against provided reference_no: {$args['reference_no']}";

			return $response;
		}
		$leadRow = $result->fetch_assoc();

		/// checking user to use for getting info in this API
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


		$leadBean = BeanFactory::retrieveBean("Leads", $leadRow["id"]);
		if (empty($leadBean)) {
			$response["status"] = "error";
			$response["error_code"] = "lead_loading_failed";
			$response["error"] = "lead_loading_failed";
			$response["error_message"] = "Technical Error: Found Lead data with Lead ID:{$leadRow["id"]} cannot be loaded against provided reference_no: {$args['reference_no']}";

			return $response;
		}

		$leadDetail = $this->getResponsePayload($leadBean);
		if (empty($leadDetail)) {
			$response["status"] = "error";
			$response["error_code"] = "lead_payload_building_failed";
			$response["error"] = "lead_payload_building_failed";
			$response["error_message"] = "Technical Error: Cannot build payload against Lead data with Lead ID:{$leadRow["id"]}  against provided reference_no: {$args['reference_no']}";

			return $response;
		}

		$response["status"] = "success";
		$response["leadID"] = $leadBean->id;
		$response["leadDetail"] = $leadDetail;
		$response["error_code"] = "";
		$response["error"] = "";
		$response["error_message"] = "";


		return $response;
	}

	function getResponsePayload($leadBean)
	{
		$leadPayload = array();

		foreach ($this->bean_mapping as $key => $val) {
			if (in_array($key, $this->blockFields)) {
				$leadPayload[$key] = array();
				if (is_array($val)) {
					foreach ($val as $subKey => $subVal) {
						$leadPayload[$key][$subKey] = $leadBean->$subVal;
					}
				}
			} else if (array_key_exists($key, $this->relatedModuleBlocks)) {


				$leadPayload[$key] = array();
				if ($leadBean->load_relationship($this->relatedModuleBlocks[$key]["relationship"])) {
					$relatedBeans = $leadBean->{$this->relatedModuleBlocks[$key]["relationship"]}->getBeans();
					if (!empty($relatedBeans) && count($relatedBeans) > 0) {
						foreach ($relatedBeans as $relatedBean) {
							if (count($this->relatedModuleBlocks[$key]["filter"]) > 0 && property_exists($relatedBean, $this->relatedModuleBlocks[$key]["filter"]["field"]) && in_array($relatedBean->{$this->relatedModuleBlocks[$key]["filter"]["field"]}, $this->relatedModuleBlocks[$key]["filter"]["values"])) {
								continue;
							}
							$relatedPayload = array();
							if (is_array($val)) {
								foreach ($val as $subkey => $subVal) {
									$relatedPayload[$subkey] = $relatedBean->$subVal;
								}
							}
							$leadPayload[$key][] = $relatedPayload;
						}
					}
				}
			} else {
				$leadPayload[$key] = $leadBean->$val;
			}
		}

		return $leadPayload;
	}
}
