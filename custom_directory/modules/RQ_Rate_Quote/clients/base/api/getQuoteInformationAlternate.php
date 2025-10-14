<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

class getQuoteInformationAlternate extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request POST
				'reqType' => 'POST',

				//endpoint path
				'path' => array('RQ_Rate_Quote', 'getQuoteInformationalternate'),

				//endpoint variables
				'jsonParams' => array('filter'),

				//method to call
				'method' => 'getQuoteInformationAlternateFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'getQuoteInformationAlternate',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function getQuoteInformationAlternateFunc($api, $args)
	{

		$avantEmployee = array("8. Avant Employee");

		global $current_user;
		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
		$response = array();
		$response['status'] = "Error";
		$response['msg'] = "";

		$GLOBALS['log']->fatal("Current user is  " .  $current_user->first_name);
		$GLOBALS['log']->fatal("api argument parameter  " .  json_encode($args));

		$policy_start_date = $args['policy_start_date'];
		$policy_start_date = explode("/", $policy_start_date);
		$policy_start_date = $policy_start_date[2] . "/" . $policy_start_date[1] . "/" . $policy_start_date[0];
		$current_effective_date = explode("/", $args['policy_start_date']);
		$current_effective_date = $current_effective_date[2] . "-" . $current_effective_date[1] . "-" . $current_effective_date[0];
		//$state_dropdown=$args['state_dropdown'];
		//$class_dropdown=$args['class_dropdown'];
		//$hospital_dropdown=$args['hospital_dropdown'];
		//$extra_dropdown=$args['extra_dropdown'];
		$max_age = $args['max_age'];
		$rebate_tier_dropdown = $args['rebate_tier_dropdown'];
		//$rebate_level_dropdown=$args['rebate_level_dropdown'];
		$lhc_percentage = $args['lhc_percentage'];
		$retained_age_based_discount_percentage = $args['retained_age_based_discount_percentage'];
		$payment_frequency = $args['payment_frequency'];
		# Case 37020 - Depricated "6 Monthly", "6 months" to "SixMonthly"
		$payment_frequency = (in_array($payment_frequency, ["6 Monthly", "6 months"])) ? "SixMonthly" : $payment_frequency;
		$is_discount_included = $args['is_discount_included'];
		$lead_id = $args["lead_id"];
		if (!empty($lead_id)) {

			$lead_bean = BeanFactory::retrieveBean('Leads', $lead_id);

			if (empty($lead_bean)) {
				$response['status'] = "Error";
				$response['msg'] = "Lead Record Cannot be fectched. Pleas try again";
				return $response;
			}
			if (strtolower($lead_bean->brand_select_c) == "main") // if it is Doctors Brand
			{
				if (property_exists($lead_bean, "avant_member_c")) {
					$eligibility_reasoncode = $lead_bean->avant_member_c;
					if($lead_bean->is_partner_avant_member_c == 'Yes') {
						$eligibility_reasoncode = 'AvMem';	
					}
					$GLOBALS['log']->fatal("Eligibility_reasoncode " .  $eligibility_reasoncode);
					if (in_array($lead_bean->elidgability_c, $avantEmployee)) {
						$eligibility_reasoncode = "EmpAv";
					}
				}
			} else // for other Brands
			{
				$eligibility_reasoncode = $lead_bean->elidgability_c;
			}

			if (property_exists($lead_bean, "eligilibilty_detail_c")) {
				$eligibility_subreasoncode = $lead_bean->avant_member_c;
			}




			$group_code = $lead_bean->group_code_c;
			$branch_code = $lead_bean->branch_selection_c;
			$location_code = $lead_bean->location_selection_c;
			$site_code = $lead_bean->site_selection_c;
			$agency_code = $lead_bean->agent_selection_c;
			$brand_select = $lead_bean->brand_select_c;
		} else {
			$eligibility_reasoncode = $args['eligibility_reasoncode'];
			$eligibility_subreasoncode = $args['eligibility_subreasoncode'];
			$group_code = $args['group_code'];
			$branch_code = $args['branch_code'];
			$location_code = $args['location_code'];
			$site_code = $args['site_code'];
			$agency_code = $args['agency_code'];
			$brand_select = $args['brand_select'];
		}
		if($lead_bean->is_partner_avant_member_c == 'Yes') {
			$eligibility_reasoncode = 'AvMem';	
		}
		$not_eligible_users = array("Intern", "Resident", "Registrar");
		if (in_array($lead_bean->eligilibilty_detail_c, $not_eligible_users) && $lead_bean->elidgability_c == "1. Medical Practitioner") {
			$eligibility_reasoncode = 'NonAV';
		}
		//$GLOBALS['log']->fatal("printy abd per value received " .  $retained_age_based_discount_percentage);


		///loading configuration params

		$sql = " select retained_age_based_discount_c,abd_percentage_calculation_c,partyid_c,geteligibleproductrates_c,getratequotes_c,basic_c,future_effective_date_c,product_rate_code_desc_sel_c   from br_brand A, br_brand_cstm B where A.id=B.id_c and A.deleted=0 and B.brand_c='$brand_select' limit 1";
		$result_config_param = $GLOBALS['db']->query($sql);
		if (mysqli_num_rows($result_config_param) > 0) {
			$config_param = array();
			$row = $result_config_param->fetch_assoc();

			$config_param['Retained Age Based Discount'] = $row['retained_age_based_discount_c'];
			$config_param['ABD Percentage Calculation'] = $row['abd_percentage_calculation_c'];
			$config_param['Basic'] = $row['basic_c'];
			$config_param['PartyID'] = $row['partyid_c'];
			$config_param['GetEligibleProductRates'] = $row['geteligibleproductrates_c'];
			$config_param['GetrateQuotes'] = $row['getratequotes_c'];
			$config_param['future_effective_date'] = $row['future_effective_date_c'];
			$config_param['product_rate_code_desc_selection'] = $row['product_rate_code_desc_sel_c'];
		}


		/// end of loading configuration params

		//$email_address=$lead_bean->emailAddress->getPrimaryAddress($lead_bean);



		///// Brand related change					

		$sql = "select fields_can_be_ignored_c, fields_can_be_ignored_curr_c from ac_allowed_combination A, ac_allowed_combination_cstm B
					where A.id=B.id_c and A.deleted=0 and brand_select_c='$brand_select' Limit 1";


		///// end of Brand related change

		$result = $GLOBALS['db']->query($sql);
		if (mysqli_num_rows($result) == 0) {
			$response['status'] = "Error";
			$response['msg'] = "No Allowed Combination Record Found, Please check.";
			return $response;
		}
		if (mysqli_num_rows($result) > 1) {
			$response['status'] = "Error";
			$response['msg'] = "Found more than 1 record : " . mysqli_num_rows($result) . " in Allowed Combination which is not acceptable. There should be only 1 record to process";
			return $response;
		}
		$row = $result->fetch_assoc();
		$fields_can_be_ignored = $row['fields_can_be_ignored_c'];
		$fields_can_be_ignored = str_replace("^", "", $fields_can_be_ignored);
		$fields_can_be_ignored = explode(",", $fields_can_be_ignored);

		$fields_can_be_ignored_current = $row['fields_can_be_ignored_curr_c'];
		$fields_can_be_ignored_current = str_replace("^", "", $fields_can_be_ignored_current);
		$fields_can_be_ignored_current = explode(",", $fields_can_be_ignored_current);
		/**********Some more validation *********/

		$GLOBALS['log']->fatal("ignoreed current is " . json_encode($fields_can_be_ignored_current));

		$input_validation_flag = 0;
		$input_validation_msg = "";




		/* if(empty($email_address))
			{
				$input_validation_flag=1;
				$input_validation_msg .= "Email Address at Lead Level <br>";
			} */



		if (empty($policy_start_date)) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Policy Start Date <br>";
		} else if ($policy_start_date < date("Y/m/d")) {
			$GLOBALS['log']->fatal("Polci Staty date $policy_start_date");
			$input_validation_flag = 1;
			$input_validation_msg .= "Policy Start Date has to be Today or Future Date <br>";
		}


		if (empty($args['state_dropdown'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "State <br>";
		}

		//$GLOBALS['log']->fatal("asasasa:$is_discount_included"); 
		/* if($is_discount_included=="")
			{
				$input_validation_flag=1;
				$input_validation_msg .= "is Discount Included<br>";
				
			} */

		if (empty($args['class_dropdown'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Membership Class <br>";
		}


		if (empty($args['hospital_dropdown']) && empty($args['extra_dropdown'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Atleast Hospital set code or Extra set Code <br>";
		}


		if (empty($args['max_age'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Max Age <br>";
		}

		if (empty($args['rebate_tier_dropdown'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Rebate Tier <br>";
		}


		if ($args['rebate_level_dropdown'] == "") {
			$input_validation_flag = 1;
			$input_validation_msg .= "Rebate Level <br>";
		}

		if ($args['lhc_percentage'] == "") {
			$input_validation_flag = 1;
			$input_validation_msg .= "LHC Percentage <br>";
		} else if ($args['lhc_percentage'] > 70 || $args['lhc_percentage']  < 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "LHC Percentage value allowed from 0 to 70 <br>";
		}

		if (strtolower($config_param['Retained Age Based Discount']) == "yes" && $args['retained_age_based_discount_percentage'] == "") {
			$input_validation_flag = 1;
			$input_validation_msg .= "Retained Age Based Discount Percentage <br>";
		}

		if (empty($args['payment_frequency'])) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Payment Frequency <br>";
		}





		if (!in_array("flag_eligibilityReasonCode", $fields_can_be_ignored_current) && strlen($eligibility_reasoncode) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Eligibility Reason Code at Lead Level <br>";
		}
		if (!in_array("flag_SubEligibilityReasonCode", $fields_can_be_ignored_current) && strlen($eligibility_subreasoncode) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Eligibility Sub Reason Code at Lead Level <br>";
		}
		if (!in_array("flag_branchCode", $fields_can_be_ignored_current) && strlen($branch_code) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Branch Code at Lead Level <br>";
		}
		if (!in_array("flag_locationCode", $fields_can_be_ignored_current) && strlen($location_code) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Location Code at Lead Level <br>";
		}
		if (!in_array("flag_siteCode", $fields_can_be_ignored_current) && strlen($site_code) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Site Code at Lead Level <br>";
		}
		if (!in_array("flag_agencyCode", $fields_can_be_ignored_current) && strlen($agency_code) == 0) {
			$input_validation_flag = 1;
			$input_validation_msg .= "Agency Code at Lead Level <br>";
		}


		if ($input_validation_flag) {
			$response['status'] = "Error";
			$response['msg'] = "Quote cannot be calculated as following inputs are missing: <br>" . $input_validation_msg;
			return $response;
		}

		/*********Getting Current Quote *****************************************************/


		$state_dropdown = in_array("flag_state", $fields_can_be_ignored_current) ? "ALL" : $args['state_dropdown'];
		$class_dropdown = in_array("flag_membershipClassCode", $fields_can_be_ignored_current) ? "ALL" : $args['class_dropdown'];
		$hospital_dropdown = in_array("flag_combinedSetCode", $fields_can_be_ignored_current) ? "ALL" : $args['hospital_dropdown'];
		$extra_dropdown = in_array("flag_combinedSetCode", $fields_can_be_ignored_current) ? "ALL" : $args['extra_dropdown'];
		$rebate_level_dropdown = in_array("flag_rebate_level", $fields_can_be_ignored_current) ? "ALL" : $args['rebate_level_dropdown'];
		$retained_age_based_discount_percentage = in_array("flag_retained_age_based_discount", $fields_can_be_ignored_current) ? "0" : $args['retained_age_based_discount_percentage'];

		$current_eligibility_reasoncode = in_array("flag_eligibilityReasonCode", $fields_can_be_ignored_current) ? "ALL" : $eligibility_reasoncode;


		$current_eligibility_subreasoncode = in_array("flag_SubEligibilityReasonCode", $fields_can_be_ignored_current) ? "ALL" : $eligibility_subreasoncode;

		$GLOBALS['log']->fatal("in arrauy result " . (in_array("flag_SubEligibilityReasonCode", $fields_can_be_ignored_current) ? "ALL" : $eligibility_subreasoncode));

		$current_group_code = in_array("flag_groupCode", $fields_can_be_ignored_current) ? "ALL" : $group_code;
		$current_branch_code = in_array("flag_branchCode", $fields_can_be_ignored_current) ? "ALL" : $branch_code;
		$current_location_code = in_array("flag_locationCode", $fields_can_be_ignored_current) ? "ALL" : $location_code;
		$current_site_code = in_array("flag_siteCode", $fields_can_be_ignored_current) ? "ALL" : $site_code;
		$current_agency_code = in_array("flag_agencyCode", $fields_can_be_ignored_current) ? "ALL" : $agency_code;


		///formulate Command for get eligibile Product////////////////////

		$current_response = $this->get_product_rate_code_and_rates($config_param, $brand_select, $class_dropdown, $hospital_dropdown, $extra_dropdown, $state_dropdown, $rebate_level_dropdown, $is_discount_included, $current_eligibility_reasoncode, $current_eligibility_subreasoncode, $current_group_code, $current_agency_code, $current_branch_code, $current_location_code, $current_site_code, $retained_age_based_discount_percentage, $current_effective_date, $payment_frequency, $lhc_percentage, $rebate_tier_dropdown, $lead_id);

		$final_response['current_product_count'] = count($current_response);
		$final_response['current_product_output'] = $current_response;



		/*****************End of getting Current Quote********************/

		/********* Getting Future Quote ************************************************/
		//$GLOBALS['log']->fatal("future ignore " . json_encode($fields_can_be_ignored));		



		$state_dropdown = in_array("flag_state", $fields_can_be_ignored) ? "ALL" : $args['state_dropdown'];
		$class_dropdown = in_array("flag_membershipClassCode", $fields_can_be_ignored) ? "ALL" : $args['class_dropdown'];
		$hospital_dropdown = in_array("flag_combinedSetCode", $fields_can_be_ignored) ? "ALL" : $args['hospital_dropdown'];
		$extra_dropdown = in_array("flag_combinedSetCode", $fields_can_be_ignored) ? "ALL" : $args['extra_dropdown'];
		$rebate_level_dropdown = in_array("flag_rebate_level", $fields_can_be_ignored) ? "ALL" : $args['rebate_level_dropdown'];
		$retained_age_based_discount_percentage = in_array("flag_retained_age_based_discount", $fields_can_be_ignored) ? "0" : $args['retained_age_based_discount_percentage'];

		$future_eligibility_reasoncode = in_array("flag_eligibilityReasonCode", $fields_can_be_ignored) ? "ALL" : $eligibility_reasoncode;
		$future_eligibility_subreasoncode = in_array("flag_SubEligibilityReasonCode", $fields_can_be_ignored) ? "ALL" : $eligibility_subreasoncode;
		$future_group_code = in_array("flag_groupCode", $fields_can_be_ignored) ? "ALL" : $group_code;
		$future_branch_code = in_array("flag_branchCode", $fields_can_be_ignored) ? "ALL" : $branch_code;
		$future_location_code = in_array("flag_locationCode", $fields_can_be_ignored) ? "ALL" : $location_code;
		$future_site_code = in_array("flag_siteCode", $fields_can_be_ignored) ? "ALL" : $site_code;
		$future_agency_code = in_array("flag_agencyCode", $fields_can_be_ignored) ? "ALL" : $agency_code;



		if (!empty($config_param['future_effective_date']) && $config_param['future_effective_date'] > date("Y-m-d")) {
			$future_response = $this->get_product_rate_code_and_rates($config_param, $brand_select, $class_dropdown, $hospital_dropdown, $extra_dropdown, $state_dropdown, $rebate_level_dropdown, $is_discount_included, $future_eligibility_reasoncode, $future_eligibility_subreasoncode, $future_group_code, $future_agency_code, $future_branch_code, $future_location_code, $future_site_code, $retained_age_based_discount_percentage, $config_param['future_effective_date'], $payment_frequency, $lhc_percentage, $rebate_tier_dropdown, $lead_id);

			$final_response['future_product_count'] = count($future_response);
			$final_response['future_product_output'] = $future_response;
		}

		/*****************End of getting Future Quote********************/

		$temp_current_product_array = array();
		foreach ($final_response['current_product_output'] as $temp_current_product) {
			$temp_current_product_array[$temp_current_product['output']['product_rate_code']] = $temp_current_product['output']['effective_date'];
		}



		foreach ($final_response['future_product_output'] as $future_key => $future_val) {
			if (
				isset($temp_current_product_array[$future_val['output']['product_rate_code']])
				&& ($temp_current_product_array[$future_val['output']['product_rate_code']] == $future_val['output']['effective_date'])
			) {
				unset($final_response['future_product_output'][$future_key]);
				$final_response['future_product_count'] = $final_response['future_product_count'] - 1;
			}
		}

		$final_response['future_product_output'] = (is_array($final_response['future_product_output']))? array_values($final_response['future_product_output']) : $final_response['future_product_output'];

		//$GLOBALS['log']->fatal("Final response right after values " .  json_encode($final_response['future_product_output']));

		if ($final_response['current_product_count'] == 0 && $final_response['future_product_count'] == 0) {
			$final_response['status'] = "Error";
			$final_response['msg'] = "Found No Current or Future Product Against the given input, please check your inputs and try again";
		} else {
			$final_response['status'] = "OK";
		}




		return $final_response;
	}

	function get_product_rate_code_and_rates($set_url, $brand_select, $class_dropdown, $hospital_dropdown, $extra_dropdown, $state_dropdown, $rebate_level_dropdown, $is_discount_included, $eligibility_reasoncode, $eligibility_subreasoncode, $group_code, $agency_code, $branch_code, $location_code, $site_code, $retained_age_based_discount_percentage, $effective_date, $payment_frequency, $lhc_percentage, $rebate_tier_dropdown, $lead_id = "")
	{


		/**** initializing all command line variables *****/
		$selected_combined_setcode = "";
		$selected_eligibility_reason = "";
		$selected_eligibility_subreason = "";
		$selected_group_code = "";
		$selected_agency_code = "";
		$selected_branch_code = "";
		$selected_location_code = "";
		$response = array();
		/******* setting hospital and ancillary set code *****/

		if (!empty($hospital_dropdown) && !empty($extra_dropdown)) {
			$selected_combined_setcode = "&hospitalSetCode=" . $hospital_dropdown . "&ancillarySetCode=" . $extra_dropdown;
		} else if (!empty($hospital_dropdown)) {
			$selected_combined_setcode = "&hospitalSetCode=" . $hospital_dropdown;
		} else if (!empty($extra_dropdown)) {
			$selected_combined_setcode = "&ancillarySetCode=" . $extra_dropdown;
		}

		/******* end of setting hospital and ancillary set code *****/

		if (!empty($eligibility_reasoncode) && strtolower($eligibility_reasoncode) <> "all") {
			$selected_eligibility_reason = 	"&eligibilityReasonCode=" . $eligibility_reasoncode;
		}

		if (!empty($eligibility_subreasoncode) && strtolower($eligibility_subreasoncode) <> "all") {
			$selected_eligibility_subreason = 	"&eligibilitySubReasonCode=" . $eligibility_subreasoncode;
		}
		if (!empty($group_code) && strtolower($group_code) <> "all") {
			$selected_group_code = 	"&groupCode=" . $group_code;
		}
		if (!empty($agency_code) && strtolower($agency_code) <> "all") {
			$selected_agency_code = 	"&agencyCode=" . $agency_code;
		}
		if (!empty($branch_code) && strtolower($branch_code) <> "all") {
			$selected_branch_code = 	"&branchCode=" . $branch_code;
		}
		if (!empty($location_code) && strtolower($location_code) <> "all") {
			$selected_location_code = 	"&locationCode=" . $location_code;
		}
		if (!empty($site_code) && strtolower($site_code) <> "all") {
			$selected_site_code = 	"&siteCode=" . $site_code;
		}
		$e_parameters = "stateCode=$state_dropdown&membershipClassCode=$class_dropdown$selected_combined_setcode$selected_eligibility_reason$selected_eligibility_subreason$selected_group_code$selected_agency_code$selected_branch_code$selected_location_code$selected_site_code&asAtDate=$effective_date";

		$GLOBALS['log']->fatal("Request is:" . json_encode($e_parameters));
		$newC = new CRMS_Hambs($brand_select);
		$eligible_product_rate = $newC->getEligibleProductRates($e_parameters);
		$GLOBALS['log']->fatal("Response is:" . json_encode($eligible_product_rate));

		/******* if HAMBS return null Error******/
		if (empty($eligible_product_rate)) {
			log_integration_detail("API-HAMBS", "Error", "getEligibleRateCode", "Null", "Null Response", "Getting null response from HAMBS for getEligibleRateCode Request", $e_parameters, json_encode($eligible_product_rate), "Leads", $lead_id);
			return $response;
		} else {
			$product_list = $this->get_product_rate_codes($eligible_product_rate, $hospital_dropdown, $extra_dropdown, $set_url['product_rate_code_desc_selection'], $lead_id, $e_parameters);

			/******* no eligble product found Error *******/
			if (count($product_list) == 0) {
				return $response;
			} else {

				$response = $this->get_rates($brand_select, $set_url, $product_list, $retained_age_based_discount_percentage, $effective_date, $payment_frequency, $lhc_percentage, $rebate_level_dropdown, $is_discount_included, $group_code, $rebate_tier_dropdown, $lead_id);

				/****** no rate found ERROR ******/
				if (count($response) == 0) {
					return $response;
				} else {
					return $response;
				}
			}
		}
	}

	function get_product_rate_codes($eligible_product_rate, $hospital_dropdown, $extra_dropdown, $product_rate_code_desc_selection, $lead_id = "", $cmd_details)
	{

		$response = array();

		if (!isset($eligible_product_rate['productRates']) || count($eligible_product_rate['productRates']) == 0) {
			log_integration_detail("API-HAMBS", "Error", "getEligibleRateCode", "No Product Found", "No Product Found", "No Product Found for getEligibleRateCode Request", $cmd_details, json_encode($eligible_product_rate), "Leads", $lead_id);
			return $response;
		}

		if (count($eligible_product_rate['productRates']) > 0) {
			$i = 0;
			foreach ($eligible_product_rate['productRates'] as $product_rate) {
				$GLOBALS['log']->fatal("result of product rate code 3 " . $hospital_dropdown . " - " . $extra_dropdown);
				if (!empty($hospital_dropdown) && !empty($extra_dropdown)) {
					if (isset($product_rate['product']['hospitalSetCode'])  && isset($product_rate['product']['ancillarySetCode']) && $product_rate['isActive']) {
						$response[$i]['product_rate_code'] = trim($product_rate['productRateCode']);

						if (strtolower($product_rate_code_desc_selection) == "from product rate code description") {
							$response[$i]['product_rate_description'] = trim($product_rate['description']);
						} else {
							$response[$i]['product_rate_description'] = trim($product_rate['product']['name']);
						}

						$response[$i]['hambs_effective_date'] = trim($product_rate['effectiveDate']);
						$i++;
					}
				} elseif (!empty($hospital_dropdown) && empty($extra_dropdown)) {
					if (isset($product_rate['product']['hospitalSetCode'])  && !isset($product_rate['product']['ancillarySetCode']) && $product_rate['isActive']) {
						$response[$i]['product_rate_code'] = trim($product_rate['productRateCode']);

						if (strtolower($product_rate_code_desc_selection) == "from product rate code description") {
							$response[$i]['product_rate_description'] = trim($product_rate['description']);
						} else {
							$response[$i]['product_rate_description'] = trim($product_rate['product']['name']);
						}

						$response[$i]['hambs_effective_date'] = trim($product_rate['effectiveDate']);
						$i++;
					}
				} else {
					if (!isset($product_rate['product']['hospitalSetCode'])  && isset($product_rate['product']['ancillarySetCode']) && $product_rate['isActive']) {

						$response[$i]['product_rate_code'] = trim($product_rate['productRateCode']);

						if (strtolower($product_rate_code_desc_selection) == "from product rate code description") {
							$response[$i]['product_rate_description'] = trim($product_rate['description']);
						} else {
							$response[$i]['product_rate_description'] = trim($product_rate['product']['name']);
						}

						$response[$i]['hambs_effective_date'] = trim($product_rate['effectiveDate']);
						$i++;
					}
				}
				/*$response[$i]['product_rate_code'] = trim($product_rate['productRateCode']);

				if (strtolower($product_rate_code_desc_selection) == "from product rate code description") {
					$response[$i]['product_rate_description'] = trim($product_rate['description']);
				} else {
					$response[$i]['product_rate_description'] = trim($product_rate['product']['name']);
				}

				$response[$i]['hambs_effective_date'] = trim($product_rate['effectiveDate']);
				$i++;*/
			}
			return $response;
		}
		return $response;
	}

	function get_rates($brand_select, $set_url, $product_list, $retained_age_based_discount_percentage, $effective_date, $payment_frequency, $lhc_percentage, $rebate_level_dropdown, $is_discount_included, $group_code, $rebate_tier_dropdown, $lead_id = "")
	{
		/****** initialization *****/
		$rate_output_array = array();

		/****** setting product rate code list *****/
		$post_parameters = array();
		$product_rate_code_param = "";
		$total_product_cound = count($product_list);
		$product_rate_code_array = array();
		$healthratecodes = array();
		foreach ($product_list as $product) {
			array_push($healthratecodes, $product['product_rate_code']);
			$product_rate_code_array[$product['product_rate_code']] = $product['product_rate_description'];

			// if ($product_rate_code_param == "") {
			// 	$product_rate_code_param = "&healthRateCodes=" . $product['product_rate_code'];
			// } else {
			// 	$product_rate_code_param = $product_rate_code_param . ";" . $product['product_rate_code'];
			// }
			// $product_rate_code_array[$product['product_rate_code']] = $product['product_rate_description'];
		}
		$post_parameters['healthRateCodes'] = $healthratecodes;

		/****** end of setting product rate code list *****/

		if ($rebate_level_dropdown == "" || strtoupper($rebate_level_dropdown) == "ALL") {
			$rebatelevel_param = "";
		} else {
			$rebatelevel_param = "&rebateLevel=" .  $rebate_level_dropdown;
			$post_parameters['rebateLevel'] = $rebate_level_dropdown;
		}

		if (empty($group_code) || strtoupper($group_code) == "ALL") {
			$groupcode_param = "";
		} else {
			$groupcode_param = "&groupCode=" . $group_code;
			$post_parameters['groupCodes'] = $group_code;
		}
		if ($is_discount_included) {
			$post_parameters['isIncludeDiscount'] = true;
		} else {
			$post_parameters['isIncludeDiscount'] = false;
		}
		if ($retained_age_based_discount_percentage == 0) {
			$abd_percentage_param = "";
		} else {
			$abd_percentage_param = "&abdPercentage=" . $retained_age_based_discount_percentage;
			$post_parameters['abdPercentage'] = $retained_age_based_discount_percentage;
		}

		$post_parameters['lhcPercentage'] = $lhc_percentage;
		$post_parameters['asAtDate'] = $effective_date;

		$newD = new CRMS_Hambs($brand_select);
		$GLOBALS['log']->fatal("Rate Quotes Request is:" . json_encode($post_parameters));
		$rate_quote = $newD->getRateQuotes(json_encode($post_parameters));
		$GLOBALS['log']->fatal("Rate Quotes Response is:" . json_encode($rate_quote));
		/******* null response from HAMBS ERROR ****/
		if (empty($rate_quote)) {
			log_integration_detail("API-HAMBS", "Error", "getRateQuote", "Null", "Null Response", "Getting null response from HAMBS for getRateQuote Request", json_encode($post_parameters), json_encode($rate_quote), "Leads", $lead_id);

			return $rate_output_array;
		} else {
			$product_count = 0;
			$looping_rate_quote = $rate_quote['rateQuotes'];
			foreach ($looping_rate_quote as $health_rate_code) {
				$quote_response = array();
				$quote_response['effective_date'] = $health_rate_code['effectiveDate'];
				$quote_response['effective_date'] = date('d/m/Y', strtotime($quote_response['effective_date']));
				$quote_response['product_rate_code'] = trim($health_rate_code['healthRateCode']);

				if (isset($product_rate_code_array[$quote_response['product_rate_code']])) {
					$quote_response['product_rate_code_desc'] = $product_rate_code_array[$quote_response['product_rate_code']];
				} else {
					continue;
				}

				foreach ($health_rate_code['frequencyQuotes'] as $frequency_quote) {
					if (strtolower(trim($frequency_quote['frequency'])) == strtolower($payment_frequency)) {

						$quote_response['frequency'] = trim($frequency_quote['frequency']);
						$quote_response['grossamount_c'] = $frequency_quote['grossAmount'];
						$quote_response['discountamount_c'] = $frequency_quote['discountAmount'];
						$quote_response['lhcloadingamount_c'] = $frequency_quote['lhcLoadingAmount'];
						$quote_response['rebateamount_c'] = $frequency_quote['rebateAmount'];
						$quote_response['subsidyamount_c'] = $frequency_quote['subsidyAmount'];
						$quote_response['netamount_c'] = $frequency_quote['netAmount'];

						///initialize with 0
						$quote_response['hos_grossamount_c'] = 0;
						$quote_response['hos_discount_amount_c'] = 0;
						$quote_response['hos_lhcloadingamount_c'] = 0;
						$quote_response['hos_rebateamount_c'] = 0;
						$quote_response['hos_subsidyamount_c'] = 0;
						$quote_response['hos_netamount_c'] = 0;
						$quote_response['anc_grossamount_c'] = 0;
						$quote_response['anc_discountamount_c'] = 0;
						$quote_response['anc_lhcloadingamount_c'] = 0;
						$quote_response['anc_rebateamount_c'] = 0;
						$quote_response['anc_subsidyamount_c'] = 0;
						$quote_response['anc_netamount_c'] = 0;
						$quote_response['rebate_level'] = $rebate_tier_dropdown;
						//$quote_response['lhc_percentage'] = number_format(($lhc_percentage / 100), 2);
						$quote_response['lhc_percentage'] = ($lhc_percentage / 100);
						/*****ABD related changes ******/
						$quote_response['hos_abdamount_c'] = 0;
						$quote_response['anc_abdamount_c'] = 0;
						$quote_response['abdamount_c'] = 0;
						/*****end of ABD related changes ******/

						//// end of initialization

						if (count($frequency_quote['fundDissections']) > 0) {
							foreach ($frequency_quote['fundDissections'] as $dissection) {

								if (trim($dissection['fundType']) == "Hospital") {
									$quote_response['hos_grossamount_c'] = $dissection['grossAmount'];
									$quote_response['hos_discount_amount_c'] = $dissection['discountAmount'];
									$quote_response['hos_lhcloadingamount_c'] = $dissection['lhcLoadingAmount'];
									$quote_response['hos_rebateamount_c'] = $dissection['rebateAmount'];
									$quote_response['hos_subsidyamount_c'] = $dissection['subsidyAmount'];
									$quote_response['hos_netamount_c'] = $dissection['netAmount'];
									/*****ABD related changes ******/
									$quote_response['hos_abdamount_c'] = $dissection['AbdAmount'];
									$quote_response['abdamount_c'] = $dissection['AbdAmount'];
									/*****end of ABD related changes ******/
								} else if (trim($dissection['fundType']) == "Ancillary") {
									$quote_response['anc_grossamount_c'] = $dissection['grossAmount'];
									$quote_response['anc_discountamount_c'] = $dissection['discountAmount'];
									$quote_response['anc_lhcloadingamount_c'] = $dissection['lhcLoadingAmount'];
									$quote_response['anc_rebateamount_c'] = $dissection['rebateAmount'];
									$quote_response['anc_subsidyamount_c'] = $dissection['subsidyAmount'];
									$quote_response['anc_netamount_c'] = $dissection['netAmount'];
									/*****ABD related changes ******/
									$quote_response['anc_abdamount_c'] = $dissection['AbdAmount'];
									/*****end of ABD related changes ******/
								}
							}
						} else {
							$dissection = $frequency_quote['fundDissections'];
							if (trim($dissection['fundType']) == "Hospital") {
								$quote_response['hos_grossamount_c'] = $dissection['grossAmount'];
								$quote_response['hos_discount_amount_c'] = $dissection['discountAmount'];
								$quote_response['hos_lhcloadingamount_c'] = $dissection['lhcLoadingAmount'];
								$quote_response['hos_rebateamount_c'] = $dissection['rebateAmount'];
								$quote_response['hos_subsidyamount_c'] = $dissection['subsidyAmount'];
								$quote_response['hos_netamount_c'] = $dissection['netAmount'];
								/*****Vikram Pending ABD related changes ******/
								// $quote_response['hos_abdamount_c'] = $dissection->{'AbdAmount'};
								// $quote_response['abdamount_c'] = $dissection->{'AbdAmount'};
								/*****end of ABD related changes ******/
							} else if (trim($dissection['fundType']) == "Ancillary") {
								$quote_response['anc_grossamount_c'] = $dissection['grossAmount'];
								$quote_response['anc_discountamount_c'] = $dissection['discountAmount'];
								$quote_response['anc_lhcloadingamount_c'] = $dissection['lhcLoadingAmount'];
								$quote_response['anc_rebateamount_c'] = $dissection['rebateAmount'];
								$quote_response['anc_subsidyamount_c'] = $dissection['subsidyAmount'];
								$quote_response['anc_netamount_c'] = $dissection['netAmount'];
								/*****Vikram Pending ABD related changes ******/
								// $quote_response['anc_abdamount_c'] = $dissection->{'AbdAmount'};
								/*****end of ABD related changes ******/
							}
						}
					} else {
						continue;
					}
				}

				$rate_output_array[$product_count]['output'] = $quote_response;
				$rate_output_array[$product_count]['product_rate_code'] = $quote_response['product_rate_code'];
				$product_count++;
			}
		}

		return $rate_output_array;
	}
}
