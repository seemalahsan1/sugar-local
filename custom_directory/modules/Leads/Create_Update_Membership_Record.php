<?php
/**
 * Case 36290: DHF: Q4 Promotions - 1. Proposal / Estimate
 */
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
class Create_Update_Membership_Record
{
	static $already_ran = false;
	static $already_ran_for_id = 0;

	function func_do_create_update(&$bean, $event, $argument)
	{

		$GLOBALS['log']->fatal('In Leads func_do_create_update');
		global $db;
		if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
			$GLOBALS['log']->fatal('Already run func_do_create_update');
			return true;
		}
		self::$already_ran = true;
		self::$already_ran_for_id = $bean->id;

		$id = $bean->id;

		$bean->error_module_name = 'Leads';

        // Check if the error checkbox is checked
        if ($bean->error && (!isset($bean->fetched_row['error']) || !$bean->fetched_row['error'])) {
            // If 'error' is checked now and was not checked before, update error_date
            $bean->error_date = date('Y-m-d H:i:s');
        }

		/// merged bean handling as it is coming from merged event  no need to execute full logic hook.
		if (isset($bean->from_merged_bean) && $bean->from_merged_bean == 100) {
			$GLOBALS['log']->fatal("From merged bean so don't continue");
			return;
		}

		//from_webhook_ss
		/// end of merged bean handling


		//// if lead is already converted ----- no change is possible

		/* if($bean->fetched_row['membership_converted_c']==1)
			{
				$GLOBALS['log']->fatal("Lead is already Converted, so no Change:" );
				throw new SugarApiExceptionInvalidParameter	('Lead already has been converted to membership, so no changes are allowed');
			} */

		//// end of if lead is already converted ----- no change is possible

		/************Loading Configuration Parameter ******/
		$sql = "select name, parameter_value from cp_configuration_parameters where name in ('PromoCode_Tracking') and deleted=0";
		$result_config_param = $GLOBALS['db']->query($sql);
		if (mysqli_num_rows($result_config_param) > 0) {
			$config_param = array();
			while ($row = $result_config_param->fetch_assoc()) {
				$config_param[$row['name']] = $row['parameter_value'];
			}
		}
		/************End of Loading Configuration Parameter ******/

		/****** badge initialization ****/
		$bean->badge_brand_c = $bean->brand_select_c;
		if (empty($bean->reference_no_c)){
			$bean->reference_no_c = 'DHF-' . time() . chr(rand(65, 90));
		}

		////// For Insert Lead 

		if (empty($bean->medicarecardgivenname_c) && empty($bean->medicarecardsurname_c)) {
			$bean->medicarecardgivenname_c = $bean->first_name;
			$bean->medicarecardsurname_c = $bean->last_name;
		}

		if (empty($bean->medicarecardmiddlename_c)) {
			if (!empty($bean->middle_name_c)) {
				$bean->medicarecardmiddlename_c = substr($bean->middle_name_c, 0, 1);
			}
		}

		if($bean->lead_source == 'Web Quote') {
			$bean->agent_lead_score_c = $bean->agent_lead_score_c ?? 'Hot';
		}

		$source_warm = array("Web Contact Form", "Conference");
		
		if(in_array($bean->lead_source, $source_warm)) {
			$bean->agent_lead_score_c = $bean->agent_lead_score_c ?? 'Warm';

		}

		$source_neutral = array("Social Media", "Web Application");
		
		if(in_array($bean->lead_source, $source_neutral)) {
			$bean->agent_lead_score_c = $bean->agent_lead_score_c ?? 'Neutral';

		}

		if (!empty($bean->join_date_c)) {
			$bean->home_address_effective_date_c = $bean->join_date_c;
			$bean->postaladdress_effective_date_c = $bean->join_date_c;
		}

		$bean->cover_status_c = 'Active';
		$bean->is_primary_address_active_c = 1;
		$bean->is_postal_address_active_c = 1;
		$bean->lead_priority_copy_c = $bean->lead_priority_c;   // Added by CRM_Kunal 21/03  -  Highlight field needed in dashlets and reports

		$sea = new SugarEmailAddress;
		$primary_email = $sea->getPrimaryAddress($bean);


		if (empty($bean->fetched_row['id'])) {
			$GLOBALS['log']->fatal('In Leads .... for insert record only');

			/***** for creating main member person ******/

			$contact = BeanFactory::getBean("Contacts");
		} else if (!empty($bean->fetched_row['id']) && $bean->status <> 'ConvertedToMembership') {
			$match_flag = 0;

			$sql_check_lead = "SELECT A.id,relationship_code_c,age_c,full_time_student_c FROM contacts A, contacts_cstm C, leads_contacts_1_c B	where A.id=B.leads_contacts_1contacts_idb and B.leads_contacts_1leads_ida='" . $bean->id . "' and A.id=C.id_c and A.deleted=0 and B.deleted=0 and relationship_code_c='Membr'";

			$result_check_lead = $GLOBALS['db']->query($sql_check_lead);
			if (mysqli_num_rows($result_check_lead) > 0) {
				$row_check_lead = $result_check_lead->fetch_assoc();
				$GLOBALS['log']->fatal('In Leads .... Checking lead exist ' . $row_check_lead['relationship_code_c']);
				$GLOBALS['log']->fatal('In Leads .... Checking lead exist ' . $row_check_lead['id']);
				if ($row_check_lead['relationship_code_c'] == 'Membr') {
					/******* Got Matched *******/
					$GLOBALS['log']->fatal('In Leads .... for update record ... got matched');
					$match_flag = 1;
					$contact = BeanFactory::retrieveBean("Contacts", $row_check_lead['id']);
				}
			}
			// foreach ($bean->leads_contacts_1->getBeans() as $contact) {
			// 	$GLOBALS['log']->fatal('In Leads .... Checking lead exist');
			// 	//if(strtolower($contact->first_name)==strtolower($bean->first_name) &&  strtolower($contact->last_name)==strtolower($bean->last_name))

			// 	if ($contact->relationship_code_c == 'Membr') {
			// 		/******* Got Matched *******/
			// 		$GLOBALS['log']->fatal('In Leads .... for update record ... got matched');
			// 		$match_flag = 1;
			// 		break;
			// 	}
			// }


			if ($match_flag == 0) {
				/****** if no match create new contact *****/
				$GLOBALS['log']->fatal('In Leads .... for update record ... for creating Contact bean as there is no match');
				unset($contact);
				$contact = BeanFactory::getBean("Contacts");
			}
		}
		$GLOBALS['log']->fatal('In Leads .... lead to update ' . $contact->id);
		if (!empty($contact)) {

			/***** for creating or updating main member person ******/


			$contact->salutation = $bean->salutation;
			$contact->first_name = $bean->first_name;
			$contact->last_name = $bean->last_name;

			$GLOBALS['log']->fatal('In Lead , BirthDate is ' . $bean->birthdate);

			$contact->birthdate = $bean->birthdate;

			$contact->relationship_code_c = 'Membr';


			$contact->phone_home = $bean->phone_home;
			$contact->phone_mobile = $bean->phone_mobile;
			$contact->phone_work = $bean->phone_work;

			$contact->primary_address_street = $bean->primary_address_street;
			$contact->primary_address_city = $bean->primary_address_city;
			$contact->primary_address_state = $bean->primary_address_state;
			$contact->primary_address_country = $bean->primary_address_country;
			$contact->primary_address_postalcode = $bean->primary_address_postalcode;

			$contact->alt_address_city = $bean->alt_address_city;
			$contact->alt_address_street = $bean->alt_address_street;
			$contact->alt_address_country = $bean->alt_address_country;
			$contact->alt_address_state = $bean->alt_address_state;
			$contact->alt_address_postalcode = $bean->alt_address_postalcode;

			$contact->previous_healthfund_c = $bean->previous_healthfund_c;
			$contact->previous_healthfund_mem_id_c = $bean->previous_healthfund_mem_id_c;
			$contact->previous_healthfund_join_dat_c = $bean->previous_healthfund_join_dat_c;

			$contact->current_fund_c = $bean->current_fund_c;

			$contact->since_31st_age_c = $bean->since_31st_age_c;

			$contact->gender_c = $bean->gender_c;

			/*******LHC HAMBS related change *******/
			if ($bean->fetched_row["lhc_percentage_c"] <> $bean->lhc_percentage_c) {
				$contact->lhc_c = $bean->lhc_percentage_c;
			} else if (($bean->fetched_row["birthdate"] <> $bean->birthdate) || ($bean->fetched_row["since_31st_age_c"] <> $bean->since_31st_age_c)) {
				$bean->lhc_percentage_c = "";
				$contact->lhc_c = $bean->lhc_percentage_c;
			}
			/*******end of LHC HAMBS related change *******/

			$contact->retained_age_based_dis_age_c = $bean->retained_age_based_dis_age_c;
			/******LHC HAMBS related changes ************/
			$contact->leads_contacts_1leads_ida = $bean->id;
			/******end of LHC HAMBS related changes ************/

			$contact->email1 = "";
			if (!empty($primary_email)) {
				$contact->email1 = $primary_email;
			}

			$contact->middle_name_c = $bean->middle_name_c;
			$contact->medicarecard_middle_name_c = $bean->medicarecardmiddlename_c;

			if(!empty($contact->first_name) && !empty($contact->last_name)) {	
 				$contact_id = $contact->save();
			}

			/****** update join date ******/
			/*
				if($bean->fetched_row['join_date_c']<>$bean->join_date_c)
				{
					$bean->load_relationship('leads_contacts_1');
					foreach ($bean->leads_contacts_1->getBeans() as $contact_upd)
					{
					
						//if(strtolower($contact->first_name)==strtolower($bean->first_name) &&  strtolower($contact->last_name)==strtolower($bean->last_name))
							
						if($contact_upd->relationship_code_c<>'Membr') 
						{
							
							$contact_upd->save();
						}	
					}
				}
				*/
			//////////////////////////////////



		}



		// This is added because Workflow Delete Calls and Tasks not working for changesto below status -- KC13/03/2019 
		if ($bean->fetched_row['status'] != "ConvertedToMembership" and $bean->status == "ConvertedToMembership") {

			$bean->lead_status_changed_date_c = date("Y-m-d H:i:s", time() - date("Z"));
		}



		/// handling credit card info if required.
		$this->handleCreditCardMissingInfo($bean);



		/***** update ready_to_convert and description field *******/
		if ($bean->status <> 'ConvertedToMembership') {
			$temp = array();
			$dashlet = array();
			$final = json_decode($bean->description, true);


			$bean->ready_to_convert_c = 0;

			if ($bean->gender_c == '') {
				$temp['gender'] = 'Gender';
				$dashlet['1']['gender'] = 'Gender';
			}

			if ($bean->birthdate == '') {
				$temp['birthdate'] = 'Birth Date';
				$dashlet['1']['birthdate'] = 'Birth Date';
			} else if ($bean->birthdate > date("Y-m-d")) {
				$temp['earlier_birthdate_lead'] = 'Birthdate cannot be Future Date';
				$dashlet['1']['earlier_birthdate_lead'] = 'Birthdate cannot be Future Date';
			}
			if ($bean->primary_address_street == '') {
				$temp['primary_address_street'] = 'Home Address Street';
				$dashlet['1']['primary_address_street'] = 'Home Address Street';
			}
			if ($bean->primary_address_city == '') {
				$temp['primary_address_city'] = 'Home Address Suburb';
				$dashlet['1']['primary_address_city'] = 'Home Address Suburb';
			}
			if ($bean->primary_address_state == '') {
				$temp['primary_address_state'] = 'Home Address State';
				$dashlet['1']['primary_address_state'] = 'Home Address State';
			}
			if ($bean->primary_address_country == '') {
				$temp['primary_address_country'] = 'Home Address Country';
				$dashlet['1']['primary_address_state'] = 'Home Address Country';
			}
			if ($bean->primary_address_postalcode == '') {
				$temp['primary_address_postalcode'] =  'Home Address Postcode';
				$dashlet['1']['primary_address_postalcode'] = 'Home Address Postcode';
			}

			// Welcome Call added to Missing information

			if ($bean->welcome_call_c == 'Yes' || $bean->welcome_call_c == 'No') {
			} else {
				$temp['welcome_call'] =  'Welcome Call';
				$dashlet['8']['welcome_call'] = 'Welcome Call';
			}

			if ($bean->frequency_c == '') {
				$temp['frequency_c'] = 'Payment Frequency';
				$dashlet['4']['frequency_c'] = 'Payment Frequency';
			}

			if ($bean->join_date_c == '' || $bean->join_date_c == null) {
				$temp['join_date_c'] = 'Join Date';
				$dashlet['8']['join_date_c'] = 'Join Date';
			} else if ($bean->join_date_c < date("Y-m-d")) {
				$temp['earlier_lead_join_date'] = 'Join Date must be equal or greater than today';
				$dashlet['8']['earlier_lead_join_date'] = 'Join Date must be equal or greater than today';
			} ///added code by 26-10-2018
			else if ($bean->hambs_effective_date_c > $bean->join_date_c) {
				$temp['earlier_join_to_effective_date'] = 'Join Date must be equal or greater than effective date';
				$dashlet['8']['earlier_join_to_effective_date'] = 'Join Date must be equal or greater than effective date';
			}
			///end of added code by 26-10-2018
			if ($bean->group_code_c == '' || $bean->group_code_c == null) {
				$temp['group_c'] = 'Group';
			}


			if ($bean->previous_healthfund_c == null ||	$bean->previous_healthfund_c == "") {
				$temp['previous_health_fund'] = "Previous HealthFund Info";
				$dashlet['2']['previous_health_fund'] = 'Previous HealthFund Info';
			} else {
				if ($bean->previous_healthfund_c <> "None") {
					if ($bean->previous_healthfund_c != "AMA" && empty($bean->previous_fund_transfer_c)) {
						$temp['previous_fund_transfer_c'] = "Previous Fund Transfer";
						$dashlet['2']['previous_health_fund'] = 'Previous Fund Transfer';
					}

					if ($bean->previous_healthfund_join_dat_c >= date("Y-m-d")) {
						$temp['previous_healthfund_join_dat_c'] = 'Previous HealthFund Joining Date cannot be Today or Future Date';
						$dashlet['2']['previous_healthfund_join_dat_c'] = 'Previous HealthFund Joining Date cannot be Today or Future Date';
					}

					if (empty($bean->previous_healthfund_mem_id_c)) {
						$temp['previous_healthfund_mem_id_c'] = translate('LBL_PREVIOUS_HEALTHFUND_MEM_ID', 'Leads');
						$dashlet['2']['previous_healthfund_mem_id_c'] = translate('LBL_PREVIOUS_HEALTHFUND_MEM_ID', 'Leads');
					}
				}
			}
			
			//38375 Error with Group field on lead
			if ($bean->grp_group_leads_1grp_group_ida == "") {
				$temp['debit_account_type'] = 'Group';
				$dashlet['7']['debit_account_type'] = 'Group';
			}

			if ($bean->group_type_c == "Direct Debit" && ($bean->debit_account_type_c == null || $bean->debit_account_type_c == "")) {
				$temp['debit_account_type'] = 'Debit Account Type';
				$dashlet['7']['debit_account_type'] = 'Debit Account Type';
			}
			if (($bean->group_type_c == "" || $bean->group_type_c == null ) && $bean->debit_account_type_c != null) {
				$temp['debit_account_type'] = 'Debit Account Type';
				$dashlet['7']['debit_account_type'] = 'Debit Account Type';
			}
			if ($bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Bank" && $bean->debit_bank_account_name_c == "") {
				$temp['debit_bank_account_name'] = 'Debit Bank Account Name';
				$dashlet['7']['debit_bank_account_name'] = 'Debit Bank Account Name';
			}

			if ($bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Bank" && $bean->debit_bank_account_no_c == "") {
				$temp['debit_bank_account_no'] = 'Debit Bank Account No';
				$dashlet['7']['debit_bank_account_no'] = 'Debit Bank Account No';
			}
			if ($bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Bank" && $bean->debit_bank_bsb_no_c == "") {
				$temp['debit_bank_bsb_no'] = 'Debit Bank BSB No';
				$dashlet['7']['debit_bank_bsb_no'] = 'Debit Bank BSB No';
			}
			if (
				$bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Bank" && $bean->debit_bank_bsb_no_c <> ""
				&& $bean->debit_bank_bsb_name_c == ""
			) {
				$temp['debit_bank_bsb_no_valid'] = 'Debit Bank BSB is not Valid BSB';
				$dashlet['7']['debit_bank_bsb_no_valid'] = 'Debit Bank BSB is not Valid BSB';
			}
			if ($bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Credit Card" && (empty($bean->temp_crn_number_c) || empty($bean->card_type_c) || empty($bean->card_holder_name_c)))	 //&& $bean->temp_crn_number_c=="")
			{
				$temp['debit_credit_card'] = 'Credit Card Information Missing';
				$dashlet['7']['debit_credit_card'] = 'Credit Card Information Missing';
			}

			if ($bean->primary_address_state <> $bean->quote_state_c) {
				$temp['state_not_matched'] = 'Home Address State and Quote State need to be same';
				$dashlet['1']['state_not_matched'] = 'Home Address State and Quote State need to be same';
			}
			if ($bean->max_member_old_age_c <> $bean->oldest_age_c) {
				$temp['oldest_age_not_matched'] = 'Oldest age typed in final quote and oldest Member Person is not matching';
				$dashlet['1']['oldest_age_not_matched'] = 'Oldest age typed in final quote and oldest Member Person is not matching';
			}

			/****** case 24751 *********/
			// if ($bean->is_rebate_applicant_c || (!empty($bean->final_quote_c) && !empty($bean->rebate_tier_c) && $bean->rebate_tier_c <> 3)) {
				if ($bean->medicarecardnumber_c == null || $bean->medicarecardnumber_c == "") {
					$temp['medicare_card_no'] = "Medicare Card Number";
					$dashlet['3']['medicare_card_no'] = 'Medicare Card Number';
				}
			// }
			/****** end of case 24751 *********/

			if (empty($bean->assigned_user_id)) {
				$temp['assigned_user_id'] = "Assigned User Name";
				$dashlet['10']['assigned_user_id'] = 'Assigned User Name';
			}
			if ($bean->brand_select_c != "REHC") {
				if (empty($bean->association_c)) {
					$temp['association'] = translate('LBL_ASSOCIATION', 'Leads');
					$dashlet['6']['association'] = translate('LBL_ASSOCIATION', 'Leads');
				}
			}
			if (empty($bean->hdyh_c)) {
				$temp['how_did_you_hear'] = "How do you hear about us";
				$dashlet['1']['how_did_you_hear'] = "How do you hear about us";
			}

			/****** case 24751 *********/
			// if ($bean->is_rebate_applicant_c || (!empty($bean->final_quote_c) && !empty($bean->rebate_tier_c) && $bean->rebate_tier_c <> 3)) {
				// if ($bean->medicarecardnumber_c <> null && $bean->medicarecardnumber_c <> "") {
					if ($bean->medicare_card_type_c == "") {
						$temp['medicare_card_type_c'] = "Medicare Card Type";
						$dashlet['3']['medicare_card_type_c'] = "Medicare Card Type";
					}
					if ($bean->medicarecardreferencenumber_c == "") {
						$temp['medicare_card_ref_no'] = "Medicare Reference Number";
						$dashlet['3']['medicare_card_ref_no'] = "Medicare Reference Number";
					}
					if ($bean->medicarecardexpirymonth_c == "") {
						$temp['medicare_card_exp_month'] = "Medicare Expiry Month";
						$dashlet['3']['medicare_card_exp_month'] = "Medicare Expiry Month";
					}
					if ($bean->medicarecardexpiryyear_c == "") {
						$temp['medicare_card_exp_year'] = "Medicare Expiry Year";
						$dashlet['3']['medicare_card_exp_year'] = "Medicare Expiry Year";
					}
					if ($bean->medicarecardgivenname_c == "") {
						$temp['medicare_card_given_name'] = "Medicare Given Name";
						$dashlet['3']['medicare_card_given_name'] = "Medicare Given Name";
					}
					if ($bean->medicarecardsurname_c == "") {
						$temp['medicare_card_surname'] = "Medicare SurName";
						$dashlet['3']['medicare_card_surname'] = "Medicare SurName";
					}
					if($bean->all_people_hold_policy == '') {
						$dashlet['3']['medicare_card_all_people_hold_policy'] = "All people on the policy hold a Green/Blue Medicare Card?";
					}
					if($bean->all_people_hold_policy == 'No') {
						$dashlet['3']['medicare_card_all_people_hold_policy'] = "No is selected for all people hold policy and can't be pushed with NO";
					}
					if ($bean->medicare_card_type_c == "Blue" && empty($bean->medicare_expiry_day_c)) {
						$temp['medicare_expiry_day_c'] =  translate("LBL_MEDICARE_EXPIRY_DAY", "Leads");
						$dashlet['3']['medicare_expiry_day_c'] = translate("LBL_MEDICARE_EXPIRY_DAY", "Leads");
					}
				// }
			// }

			/****** end of case 24751 *********/

			/*******LHC HAMBS related changes *******/
			if (!empty($bean->lhc_percentage_c) && ($bean->lhc_percentage_c % 2) <> 0) {
				//$temp['lhc_percentage_c'] = "LHC % have to be even number";
			}
			/* $GLOBALS['log']->fatal("Lead LHC Percentage : " . $bean->lhc_percentage_c);	
			if (!empty($bean->since_31st_age_c) && $bean->final_quote_c != null || !empty($bean->rq_rate_quote_id_c)) {
				$GLOBALS['log']->fatal("Lead Quote Used: " . $bean->rq_rate_quote_id_c);	
				$RQ_Rate_Quote = BeanFactory::getBean("RQ_Rate_Quote",$bean->rq_rate_quote_id_c);
				$quote_lhc_percentage = $RQ_Rate_Quote->lhc_percentage_c;
				//$GLOBALS['log']->fatal("Lead Fetched Row: " . $bean->fetched_row['since_31st_age_c']);	
				if(!empty($quote_lhc_percentage) && $quote_lhc_percentage>0 && $bean->since_31st_age_c="yes"){
					//throw new SugarApiExceptionInvalidParameter('Final Quote had LHC and continuous cover was ticked');
					$temp['since_31st_age_c'] = "Final Quote had LHC and continuous cover was ticked";
				}
				if(empty($quote_lhc_percentage) && $bean->since_31st_age_c="no"){
					//throw new SugarApiExceptionInvalidParameter('Final Quote had no LHC and continuous cover was not ticked');
					$temp['since_31st_age_c'] = "Final Quote had no LHC and continuous cover was not ticked";
				}
			} */
			
			
			/*******end of LHC HAMBS related changes *******/

			//// for age based discount checking  ////////////////////////////
			if (!empty($bean->retained_age_based_dis_age_c) && ($bean->retained_age_based_dis_age_c < 18 ||
				$bean->retained_age_based_dis_age_c > 29)) {
				$temp['retained_age_based_discount_override'] = "Retained Age Based Discount Age Override Value has to be between 18 and 29";
				$dashlet['1']['retained_age_based_discount_override'] = "Retained Age Based Discount Age Override Value has to be between 18 and 29";
			}

			//// end of for age based discount checking  ////////////////////////////
			///// new code added 16-10-2018
			//$temp_quote=array();
			if ($bean->product_rate_code_c == '') {
				//$temp_quote['rc_rate_code_leads_1rc_rate_code_ida']= 'Rate Code';
				$temp['product_rate_code'] = 'Rate Code';
				$dashlet['4']['product_rate_code'] = "Rate Code";
			}

			if (!in_array($bean->membership_class_c, ['Sgl', 'Cpl']) && in_array($bean->hospital_setcode_c, ['SS5', 'SS7'])) {
				$dashlet['8']['membership_class_c_hospital_setcode_c'] = "Smart Starter Bronze Plus hospital cover is only available to Single and Couple policy classes.";
			}
			if (in_array($bean->membership_class_c, ['SPFam', 'Fam', 'FamX', 'SPFaX', 'FamD', 'SPFaD'])  && !empty($bean->ancillary_setcode_c) && empty($bean->hospital_setcode_c)) {
				$dashlet['8']['membership_class_c_ancillary_setcode_c_hospital_setcode_c'] = "Extras-only cover cannot be purchased as a standalone for your selected policy class";
			}
			if ($bean->ancillary_setcode_c == "B" &&  !in_array($bean->hospital_setcode_c, ['SS5', 'SS7'])) {
				$dashlet['8']['ancillary_setcode_c_hospital_setcode_c'] = "Starter Extras must be purchased with a Smart Starter Bronze Plus hospital cover.";
			}
			if ($bean->final_quote_c == null || $bean->final_quote_c == '') {
				//$temp_quote['final_quote_c']= 'Quote is not finalized. <br>Please generate a Quote using
				//Generate Quote Wizard.';
				$temp['final_quote_c'] = 'Quote is not finalized. <br>Please generate a Quote using
						Generate Quote Wizard.';
				$dashlet['4']['final_quote_c'] = "Quote is not finalized. <br>Please generate a Quote using
						Generate Quote Wizard.";
			}
			if (empty($primary_email)) {
				$temp['email_address'] = 'Email Address';
				$dashlet['1']['email_address'] = "Email Address";
			}

			/********** case 21542 related changes *********/

			/// Promo code Tracking
			/* if(!empty($config_param['PromoCode_Tracking']) && strtolower($config_param['PromoCode_Tracking'])=="yes")
					{
						if(empty($bean->promotion_c))
						{
							$temp['promotion_c']="Promo Code";
						}
					} */

			/// Benefit Bank Tracking 

			if (empty($bean->credit_bank_account_name_c)) {
				$temp['credit_bank_account_name'] = 'Benefit Bank Account Name';
				$dashlet['7']['credit_bank_account_name'] = "Benefit Bank Account Name";
			}

			if (empty($bean->credit_bank_account_no_c)) {
				$temp['credit_bank_account_no'] = 'Benefit Bank Account No';
				$dashlet['7']['credit_bank_account_no'] = "Benefit Bank Account No";
			}
			if (empty($bean->credit_bank_bsb_no_c)) {
				$temp['credit_bank_bsb_no'] = 'Benefit Bank BSB No';
				$dashlet['7']['credit_bank_bsb_no'] = "Benefit Bank BSB No";
			}
		
			if (!empty($bean->credit_bank_bsb_no_c) && empty($bean->credit_bank_bsb_name_c)) {
				$temp['credit_bank_bsb_no_valid'] = 'Benefit Bank BSB Name is not Valid BSB';
				$dashlet['7']['credit_bank_bsb_no_valid'] = "Benefit Bank BSB Name is not Valid BSB";
			}


			/****** case 24751 *********/
			if (!$bean->colling_off_c) {
				$temp['cooling_off'] = "Cooling off";
				$dashlet['2']['cooling_off'] = "Cooling off";
			}
			/****** end of case 24751 *********/

			//// Eligibility checking
			if (empty($bean->elidgability_c)) {
				$temp['eligibility'] = 'Eligibility';
				$dashlet['1']['eligibility'] = "Eligibility";
			}
			//// PR/Citizen checking
			if (empty($bean->pr_citizen_c)) {
				$temp['pr_citizen'] = 'PR/Citizen';
				$dashlet['1']['pr_citizen'] = "PR/Citizen";
			}

			//// Is Applicant claiming rebate checking
			if (empty($bean->is_rebate_applicant_c)) {
				$temp['is_rebate_applicant'] = 'Is Applicant claiming rebate?';
				$dashlet['3']['is_rebate_applicant'] = "Is Applicant claiming rebate?";
			}

			//// Mobile Tracking
			if (empty($bean->phone_mobile)) {
				$temp['phone_mobile'] = 'Mobile';
				$dashlet['1']['phone_mobile'] = "Mobile";
			}

			//// compliance tracking •	Hos waiting periods,Extras waiting periods,Exclusions / Restrictions,Rebate,LHC 

			if (!$bean->waiting_periods_c) {
				$temp['waiting_periods'] = "Compliance for Waiting Period";
				$dashlet['5']['waiting_periods'] = "Compliance for Waiting Period";
			}

			if (!$bean->exclusive_restrict_c) {
				$temp['exclusive_restrict'] = "Compliance for Exclusion/Restriction";
				$dashlet['5']['exclusive_restrict'] = "Compliance for Exclusion/Restriction";
			}

			if (!$bean->lhc_c) {
				$temp['lhc'] = "Compliance for LHC";
				$dashlet['5']['lhc'] = "Compliance for LHC";
			}

			if (!$bean->rebate_gap_scheme_c) {
				$temp['rebate_gap_scheme'] = "Compliance for Rebate";
				$dashlet['5']['rebate_gap_scheme'] = "Compliance for Rebate";
			}

			/****** case 24751 *********/

			if (!$bean->excess_c) {
				$temp['excess'] = "Compliance for Excess";
				$dashlet['5']['excess'] = "Compliance for Excess";
			}

			/****** end of case 24751 *********/

			/****** case 39761 - User Interface Migrate *********/

			if (!$bean->claiming_process_c) {
				$dashlet['8']['claiming_process'] = "Claiming Process";
				
			}
			if (!$bean->oms_registration_c) {
				$dashlet['8']['oms_registration'] = "OMS Registration";
			}

			/****** end of case 39761  *********/


			/********** end of case 21542 related changes *********/
			if ($bean->brand_select_c == "REHC") {
				if (empty($bean->payroll_id_c)) {
					$temp['ramsay_payroll_id'] = "Ramsay Payroll ID";
					$dashlet['10']['ramsay_payroll_id'] = "Compliance for ExcessRamsay Payroll ID";
				}
				if (!$bean->rhca_authorisation_provided_c) {
					$temp['rhca_authorisation_provided_c'] = "RHCA Authorisation";
					$dashlet['10']['rhca_authorisation_provided_c'] = "RHCA Authorisation";
				}
			}


			/********** case 22470   *****************/
			if (!empty($bean->product_rate_code_c) && !empty($bean->join_date_c)) {
				/****** case 24751 *********/
				/// for case 26528
				//Commented on 06-04-2023 as per the requirement from Client
				/* if ($bean->brand_select_c != "YDR2" and $bean->brand_select_c != "LEC") {
					if (self::get_count_of_active_campaign($bean->join_date_c, $bean->referred_by_existing_member_c) > 0 && empty($bean->campaign_id) && $bean->lead_source != "Web Application") {
						$temp['campaign_id_required'] = "Campaign need to be attached.";
					}
				} */


				/****** end of case 24751 *********/

				

				if ($bean->referred_by_existing_member_c) /// && !empty($bean->campaign_id)) 
				{
					if (empty($bean->referrer_id_c)) {
						$temp['referred_id_missing'] = "Referrer ID";
						$dashlet['8']['referred_id_missing'] = "Referrer ID";
					} else {
						if (strlen($bean->referrer_id_c) <> 9) {
							$temp['referred_id_format_error'] = "Referrer ID value is not correct";
							$dashlet['8']['referred_id_format_error'] = "Referrer ID value is not correct";
						} else {
							if (!preg_match("/^MGM[0-9]{6}/", $bean->referrer_id_c)) {
								$temp['referred_id_format_error'] = "Referrer ID value is not correct";
								$dashlet['8']['referred_id_format_error'] = "Referrer ID value is not correct";
							}
						}
					}
				}

				if (!empty($bean->campaign_id)) {
					$campaign_bean = BeanFactory::retrieveBean("Campaigns", $bean->campaign_id);
					if ($campaign_bean) {
						global $current_user;
						$TimeDate_campaign = new TimeDate();

						$campaing_end_date = DateTime::createFromFormat("Y-m-d", $campaign_bean->end_date);
						if (empty($campaing_end_date)) {
							$campaing_end_date = DateTime::createFromFormat($TimeDate_campaign->get_date_format($current_user), $campaign_bean->end_date);
						}


						if ($bean->join_date_c > $campaing_end_date->format("Y-m-d")) {
							$temp['campaign_end_date_issue'] = "Selected Campaign will be ended before Join Date";
							$dashlet['8']['campaign_end_date_issue'] = "Selected Campaign will be ended before Join Date";
						}
						if ($campaign_bean->status <> "Active") {
							$temp['campaign_end_status_issue'] = "Selected Campaign is not Active";
							$dashlet['8']['campaign_end_status_issue'] = "Selected Campaign is not Active";
						}
						/// for case 26528
						/*
								if($bean->referred_by_existing_member_c <> $campaign_bean->referral_campaign_c)
								{
									$temp['wrong_campaign_selected']="Wrong Campaign Selected";
								}
								*/
					}
				}
			}
			/********** end of case 22470   *****************/

			////// start of case 26528
			if (empty($bean->since_31st_age_c)) {
				$temp['since_31st_age'] = "Have you had continuous private hospital cover since your 31st Birthday?";
				$dashlet['2']['since_31st_age'] = "Have you had continuous private hospital cover since your 31st Birthday?";
			}
			//LHC Question Case - 33224 - Start
			else{
				$member_age_31_flag = 0;
				if (!empty($bean->since_31st_age_c) ){
					$bean->load_relationship('leads_contacts_1');
					//Can now call methods on the relationship object:
					$mempersons = $bean->leads_contacts_1->get();
					foreach($mempersons as $mem_per_id){
						$contactBean =  BeanFactory::getBean("Contacts",$mem_per_id);
						$relation = $contactBean->relationship_code_c;
						$age = $contactBean->age_c;;
						$adult =0;
						if($age>=31 && $contactBean->since_31st_age_c == 'no') {
							$adult =1;
							$member_age_31_flag = 1;
						}
						$GLOBALS['log']->fatal("Lead Contacts - Has Spouse : " . $relation);
						if($relation=='Sps'){
							$spouse =1;
						}
					}

					$final_quote_id = $bean->rq_rate_quote_id_c;
					$finalQuoteBean = BeanFactory::getBean("RQ_Rate_Quote", $bean->rq_rate_quote_id_c);
					if($finalQuoteBean->lhc_percentage_c > 0 && $member_age_31_flag == 0) {
						$temp['continuous_coverage_since_31st_age'] = "Final Quote had LHC, and continuous cover was confirmed for all members.";
						$dashlet['2']['continuous_coverage_since_31st_age'] = "Final Quote had LHC, and continuous cover was confirmed for all members.";
					}
					else if ((!$finalQuoteBean->lhc_percentage_c || $finalQuoteBean->lhc_percentage_c == 0) && $member_age_31_flag == 1) {
						$temp['continuous_coverage_since_31st_age'] = "Final Quote has no LHC, and continuous cover was not confirmed for one or more members.";
						$dashlet['2']['continuous_coverage_since_31st_age'] = "Final Quote has no LHC, and continuous cover was not confirmed for one or more members.";
					}
				}
				
				/*if (!empty($bean->since_31st_age_c) && $bean->final_quote_c != null || !empty($bean->rq_rate_quote_id_c)) {
					$GLOBALS['log']->fatal("Lead Quote Used: " . $bean->rq_rate_quote_id_c);	
					$RQ_Rate_Quote = BeanFactory::getBean("RQ_Rate_Quote",$bean->rq_rate_quote_id_c);
					$quote_lhc_percentage = $RQ_Rate_Quote->lhc_percentage_c;
					//$GLOBALS['log']->fatal("Lead Fetched Row: " . $bean->fetched_row['since_31st_age_c']);	
					if(!empty($quote_lhc_percentage) && $quote_lhc_percentage>0 && $bean->since_31st_age_c=="yes"){
						//throw new SugarApiExceptionInvalidParameter('Final Quote had LHC and continuous cover was ticked');
						$temp['since_31st_age_c'] = "Final Quote had LHC and continuous cover was ticked";
					}
					if(empty($quote_lhc_percentage) && $bean->since_31st_age_c=="no"){
						//throw new SugarApiExceptionInvalidParameter('Final Quote had no LHC and continuous cover was not ticked');
						$temp['since_31st_age_c'] = "Final Quote had no LHC and continuous cover was not ticked";
					}
				}*/ 
			}
			//LHC Question Case - 33224 - End
			//// end of case 26528

			////// start of case 26896
			if (in_array($bean->elidgability_c, array("1. Medical Practitioner")) && empty($bean->avant_member_c)) {
				$temp['avant_member_c'] = translate('LBL_AVANT_MEMBER', 'Leads');
				$dashlet['6']['avant_member_c'] = translate('LBL_AVANT_MEMBER', 'Leads');
			}

			if ((in_array($bean->elidgability_c, array("1. Medical Practitioner")) && $bean->avant_member_c == "AvMem" && empty($bean->avant_member_id_c)) or ($bean->brand_select_c == "YDR2" && empty($bean->avant_member_id_c))) {
				$temp['avant_member_id_c'] = translate('LBL_AVANT_MEMBER_ID', 'Leads');
				$dashlet['6']['avant_member_id_c'] = translate('LBL_AVANT_MEMBER_ID', 'Leads');
			}

			if (in_array($bean->elidgability_c, array("1. Medical Practitioner")) && $bean->avant_member_c == "NonAv" && empty($bean->become_member_receive_info_c)) {
				$temp['become_member_receive_info'] = translate('LBL_BECOME_MEMBER_RECEIVE_INFO', 'Leads');
				$dashlet['6']['become_member_receive_info'] = translate('LBL_BECOME_MEMBER_RECEIVE_INFO', 'Leads');
			}

			if (in_array($bean->elidgability_c, array("1. Medical Practitioner")) && $bean->avant_member_c == "NonAv" && $bean->become_member_receive_info_c == "Yes" && empty($bean->member_receive_info_list_c)) {
				$temp['member_receive_info_list'] = translate('LBL_MEMBER_RECEIVE_INFO_LIST', 'Leads');
				$dashlet['6']['member_receive_info_list'] = translate('LBL_MEMBER_RECEIVE_INFO_LIST', 'Leads');
			}


			if (!empty($bean->product_rate_code_c) && !empty($bean->final_quote_c) && in_array($bean->membership_class_c, array("Cpl", "Fam", "FamX"))) {
				if (empty($bean->is_partner_avant_member_c)) {
					$temp['is_partner_avant_member'] = translate('LBL_IS_PARTNER_AVANT_MEMBER', 'Leads');
					$dashlet['6']['is_partner_avant_member'] = translate('LBL_IS_PARTNER_AVANT_MEMBER', 'Leads');
				}
				if ($bean->is_partner_avant_member_c == "Yes" && empty($bean->avan_member_spouse_id_c)) {
					$temp['is_partner_avant_member'] = translate('LBL_AVAN_MEMBER_SPOUSE_ID', 'Leads');
					$dashlet['6']['is_partner_avant_member'] = translate('LBL_AVAN_MEMBER_SPOUSE_ID', 'Leads');
				}
				if ($bean->is_partner_avant_member_c == "No" && empty($bean->become_partner_receive_info_c)) {
					$temp['become_partner_receive_info'] = translate('LBL_BECOME_PARTNER_RECEIVE_INFO', 'Leads');
					$dashlet['6']['become_partner_receive_info'] = translate('LBL_BECOME_PARTNER_RECEIVE_INFO', 'Leads');
				}
				if ($bean->is_partner_avant_member_c == "No" && $bean->become_partner_receive_info_c == "Yes" && empty($bean->partner_receive_info_list_c)) {
					$temp['partner_receive_info_list'] = translate('LBL_PARTNER_RECEIVE_INFO_LIST', 'Leads');
					$dashlet['6']['partner_receive_info_list'] = translate('LBL_PARTNER_RECEIVE_INFO_LIST', 'Leads');
				}
			}


			if (empty($bean->eligilibilty_detail_c)) {
				$temp['eligilibilty_detail'] = translate('LBL_ELIGILIBILTY_DETAIL', 'Leads');
				$dashlet['1']['eligilibilty_detail'] = translate('LBL_ELIGILIBILTY_DETAIL', 'Leads');
			}

			if (empty($bean->salutation)) {
				$temp['salutation'] = translate('LBL_SALUTATION', 'Leads');
				$dashlet['1']['salutation'] = translate('LBL_SALUTATION', 'Leads');
			}

			//SA/39040 Family Eligibility / Students start
			if($bean->membership_class_c == 'Fam') {		
				$bean->load_relationship('leads_contacts_1');
				$memberpersons = $bean->leads_contacts_1->get();
				$fulltimeCheck = 0;
				$fulltimeCheckError = 0;
				$exclude_relation = array('Sps', 'Ptnr', 'Dfct', 'ExSp', 'Membr');
				foreach ($memberpersons as $memberpersons_id) {
					$memberpersonsBean =  BeanFactory::getBean("Contacts",$memberpersons_id);
					$mempersonRelation = $memberpersonsBean->relationship_code_c;
					$age = $memberpersonsBean->age_c;
					if ($age >= 21 && $age <= 31) {
						$fulltimeCheck = 1;
						$GLOBALS['log']->fatal("Lead Contacts - Has Member Age > 21 : " . $mempersonRelation);
						if(($memberpersonsBean->full_time_student_c == 'No' || $memberpersonsBean->university_name_c == '') && !in_array($mempersonRelation,$exclude_relation)) {
							$fulltimeCheckError = 1;
						}
					}
				}
			}
			
			if ($fulltimeCheckError == 1) {
				$dashlet['1']['fulltimeCheckError'] = 'Dependent over 21 without full-time status. Select full-time or change to extended family';
			}

			//SA/39040 Family Eligibility / Students End



			//SA/41771 DHF: Disability Leads Conversion from Sugar to HAMBS
			$disability_arr = ['FamD', 'SPFaD'];
			if(in_array($bean->membership_class_c, $disability_arr)) {		
				$bean->load_relationship('leads_contacts_1');
				$memberpersons = $bean->leads_contacts_1->get();
				$disabilityfulltimeCheck = 0;
				foreach ($memberpersons as $memberpersons_id) {
					$memberpersonsBean =  BeanFactory::getBean("Contacts",$memberpersons_id);
					if ($memberpersonsBean->disability_override_c == 'Yes') {
						$disabilityfulltimeCheck = 1;
						$GLOBALS['log']->fatal("Lead Contacts - Has Member with Disability Checked : " . $mempersonRelation);
					}
				}
				if ($disabilityfulltimeCheck == 0) {
					$dashlet['5']['disabilityCheckError'] = 'Disability product is selected on the final quote. Yes is not selected for Dependent Disabled on any dependent.';
				}
			}
			
			if(!in_array($bean->membership_class_c, $disability_arr)) {		
				$bean->load_relationship('leads_contacts_1');
				$memberpersons = $bean->leads_contacts_1->get();
				$disabilityfulltimeCheckYes = 0;
				foreach ($memberpersons as $memberpersons_id) {
					$memberpersonsBean =  BeanFactory::getBean("Contacts",$memberpersons_id);
					if ($memberpersonsBean->disability_override_c == 'Yes') {
						$disabilityfulltimeCheckYes = 1;
						$GLOBALS['log']->fatal("Lead Contacts - Has Member with Disability Checked : " . $mempersonRelation);
					}
				}
				if ($disabilityfulltimeCheckYes == 1) {
					$dashlet['5']['disabilityfulltimeCheckYes'] = 'Yes is selected for Dependent Disabled. Please select a Disability product.';
				}
			}
			

			//SA/41771 DHF: Disability Leads Conversion from Sugar to HAMBS

			//If Avant Membership if Not Selected making Avant Membership ID Empty
			if($bean->avant_member_c=="NonAv" && !empty($bean->avant_member_id_c) && $bean->brand_select_c =="Main")
			{
				$bean->avant_member_id_c ="";
			}

			if (empty($bean->promotion_c) && !empty($bean->campaign_id)) {
				$campaignsBean =  BeanFactory::getBean("Campaigns",$bean->campaign_id);
				$dashlet['8']['promogift'] =  $campaignsBean->choose_joining_gift_c;
			}
			
			// Jan Campaign by Seemal

			$non_avant_camp_name = 'FY26SEPOCT';
			$avant_camp_name = 'FY26SEPOCTAVANT';
			//Start of case 39502 by Seemal
			$active_campaign_count = self::get_count_of_active_campaign($bean->join_date_c, $bean->referred_by_existing_member_c);
			$non_avant_camp = self::get_count_of_active_non_avant_campaign($bean->join_date_c, $non_avant_camp_name);
			$avant_camp = self::get_count_of_active_avant_campaign($bean->join_date_c, $avant_camp_name);
			$hospital_set_rate = $bean->hospital_setcode_c;
			$ancillary_set_rate = $bean->ancillary_setcode_c;
			$not_eligible_users = array("Intern", "Resident");
			if(empty($bean->campaign_id) && !empty($bean->join_date_c) && $active_campaign_count>0) {
				$dashlet['8']['campaign_id'] = 'Campaign must be selected';
			}
			if($active_campaign_count>0 && empty($bean->campaign_id)) {
				if(!empty($hospital_set_rate) || !empty($ancillary_set_rate)) {
					$dashlet['8']['campaign_id'] = 'Campaign must be selected';
				}
				if (!in_array($bean->eligilibilty_detail_c, $not_eligible_users) && $bean->elidgability_c !="3. Studying Medicine or Health") {
					$dashlet['8']['campaign_id'] = 'Campaign must be selected';
				}
			}

			if (!empty($bean->campaign_id)) {
				$campaignsBean =  BeanFactory::getBean("Campaigns",$bean->campaign_id);
				$campaign_name = $campaignsBean->name;
				$campaign_status = $campaignsBean->status;
				$error_avant_camp = $campaignsBean->avant_campaign_c;
				$error_non_avant_camp = $campaignsBean->nonavant_campaign_c;
				$error_avant_weeks_free = $campaignsBean->avant_free_gift_c;
				$error_non_avant_weeks = $campaignsBean->non_avant_free_gift_c;
				$error_not_eligible = $campaignsBean->eligible_for_joining_gift_c;
				$error_choose_gift = $campaignsBean->choose_joining_gift_c;
				$spouse = 0;
				//Check For Spouse Contact
				//Load the relationship
				$bean->load_relationship('leads_contacts_1');
				//Can now call methods on the relationship object:
				$contactIds = $bean->leads_contacts_1->get();
				foreach($contactIds as $contactId) {
					$contactBean =  BeanFactory::getBean("Contacts",$contactId);
					$relation = $contactBean->relationship_code_c;
					$GLOBALS['log']->fatal("Lead Contacts - Has Spouse : " . $relation);
					if($relation=='Ptnr' || $relation=='Sps') {
						$spouse =1;
					}
				}
				if(empty($bean->promotion_c)) {
					$dashlet['8']['promogift'] = $error_choose_gift;
				}
				if ((empty($hospital_set_rate) || empty($ancillary_set_rate)) && $bean->join_date_c > $campaing_end_date->format("Y-m-d") && $campaign_name != $non_avant_camp_name) {
					$dashlet['8']['promogift'] = $error_non_avant_camp;
				}
				if ((empty($hospital_set_rate) || empty($ancillary_set_rate)) && $bean->join_date_c > $campaing_end_date->format("Y-m-d") && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
					$dashlet['8']['promogift'] = $error_not_eligible;
				}
				//Scenario - 1
				if(empty($hospital_set_rate) || empty($ancillary_set_rate)) {
					if($non_avant_camp==1) {
						if($campaign_name != $non_avant_camp_name && $active_campaign_count > 0) {
							$dashlet['8']['promogift'] = $error_non_avant_camp;
						}
						if($campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
							$dashlet['8']['promogift'] = $error_not_eligible;
						}
						if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name != $non_avant_camp_name && $active_campaign_count > 0) {
							$dashlet['8']['promogift'] = $error_non_avant_camp;
						}
						if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
							$dashlet['8']['promogift'] = $error_not_eligible;
						}
					}
				}

				//Scenario 2
				if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count == 0 && $campaign_name != $non_avant_camp_name) {
					$dashlet['8']['promogift'] = $error_non_avant_camp;
				}
				else if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count == 0 && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
					$dashlet['8']['promogift'] = $error_not_eligible;
				}
				else if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count>0 && $bean->brand_select_c == "Main") {
					if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name != $non_avant_camp_name ) {
						$dashlet['8']['promogift'] = $error_non_avant_camp;
					}
					else if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name == $non_avant_camp_name  && $bean->promotion_c != 'Not Eligible' ) {
						$dashlet['8']['promogift'] = $error_not_eligible;
					}
					//Scenarios where application is eligible for FY25RR campaign
					else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse == 0 && $bean->avant_member_c != "AvMem" && empty($bean->avant_member_id_c) && $campaign_name != $non_avant_camp_name && $campaign_status == 'Active') {
						$dashlet['8']['promogift'] = $error_non_avant_camp;
					}
					else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse == 0 && $bean->avant_member_c != "AvMem" && empty($bean->avant_member_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != '8 Weeks Free') {
						$dashlet['8']['promogift'] = $error_non_avant_weeks;
					}
					else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse==1 && ($bean->avant_member_c != "AvMem" && $bean->is_partner_avant_member_c == "No") && empty($bean->avan_member_spouse_id_c) && $campaign_name != $non_avant_camp_name  && $campaign_status == 'Active') {
						$dashlet['8']['promogift'] = $error_non_avant_camp;
					}
					else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse==1 && ($bean->avant_member_c != "AvMem" && $bean->is_partner_avant_member_c == "No") && empty($bean->avan_member_spouse_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != '8 Weeks Free') {
						$dashlet['8']['promogift'] = $error_non_avant_weeks;
					}
					//Scenarios where application is eligible for FY25AVANTRR campaign:
					//Either member or partner || Avant Membership ID is set
					else if ($bean->avant_member_c == "AvMem" || $bean->is_partner_avant_member_c == "Yes") {
						if($spouse==1 && empty($bean->avant_member_id_c) && empty($bean->avan_member_spouse_id_c)) {
							$dashlet['6']['avant_membership_id'] = 'Please select the Avant ID for Lead/Partner';
						}
						if($spouse==0 && empty($bean->avant_member_id_c)) {
							$dashlet['6']['avant_membership_id'] = 'Please select the Avant ID for Lead';
						}
						if($bean->elidgability_c == "3. Studying Medicine or Health" && $campaign_name != $non_avant_camp_name ) {
							$dashlet['8']['promogift'] = $error_non_avant_camp;
						}
						if($bean->elidgability_c == "3. Studying Medicine or Health" && $campaign_name == $non_avant_camp_name && $bean->promotion_c != '8 Weeks Free') {
							$dashlet['8']['promogift'] = $error_non_avant_weeks;
						}
						if((($bean->elidgability_c != '3. Studying Medicine or Health' && !empty($bean->eligilibilty_detail_c) && $bean->eligilibilty_detail_c !="Intern" && $bean->eligilibilty_detail_c !="Resident") || (in_array($bean->elidgability_c, array("1. Medical Practitioner")) && $bean->eligilibilty_detail_c !="Intern" && $bean->eligilibilty_detail_c !="Resident")) && (!empty($bean->avant_member_id_c) || !empty($bean->avan_member_spouse_id_c)) && $campaign_name != $avant_camp_name ) {
							$dashlet['8']['promogift'] = $error_avant_camp;
						}
						if((($bean->elidgability_c != '3. Studying Medicine or Health' && !empty($bean->eligilibilty_detail_c) && $bean->eligilibilty_detail_c !="Intern" && $bean->eligilibilty_detail_c !="Resident") || (in_array($bean->elidgability_c, array("1. Medical Practitioner")) && $bean->eligilibilty_detail_c !="Intern" && $bean->eligilibilty_detail_c !="Resident")) && (!empty($bean->avant_member_id_c) || !empty($bean->avan_member_spouse_id_c)) && $campaign_name == $avant_camp_name && $bean->promotion_c != '10 weeks free') {
							$dashlet['8']['promogift'] = $error_avant_weeks_free;
						}
						if(in_array($bean->elidgability_c, array("1. Medical Practitioner")) && ($bean->eligilibilty_detail_c =="Intern" || $bean->eligilibilty_detail_c =="Resident") && $campaign_name != $non_avant_camp_name) {
							$dashlet['8']['promogift'] = $error_non_avant_camp;
						}
						if(in_array($bean->elidgability_c, array("1. Medical Practitioner")) && ($bean->eligilibilty_detail_c =="Intern" || $bean->eligilibilty_detail_c =="Resident") && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
							$dashlet['8']['promogift'] = $error_not_eligible;
						}
					}
				}
			}
			//Additional Eligibility Criteria
			//Scenario YDR
			if($bean->brand_select_c == "YDR2" && ($bean->elidgability_c == 'AVRMO' || $bean->elidgability_c == 'AVINT') && ($bean->eligilibilty_detail_c == 'Avant RMO' || $bean->eligilibilty_detail_c == 'Avant Intern') && $active_campaign_count>0 && $campaign_name != 'EOFY24' && !empty($bean->avant_member_id_c)) {
				$dashlet['8']['promogift'] = $error_non_avant_camp;
			}

			if($bean->brand_select_c == "YDR2" && ($bean->elidgability_c == 'AVRMO' || $bean->elidgability_c == 'AVINT') && ($bean->eligilibilty_detail_c == 'Avant RMO' || $bean->eligilibilty_detail_c == 'Avant Intern') && $bean->promotion_c != 'Not Eligible' && $active_campaign_count>0 && $campaign_name == 'EOFY24' && $campaign_status == 'Active' && !empty($bean->avant_member_id_c)) {
				$dashlet['8']['promogift'] = $error_not_eligible;
			}

			//End of case 39502 by Seemal


			//SUPER charge Campaign by seemal

			// $sc_hospital_set_rate = $bean->hospital_setcode_c;
			// $sc_ancillary_set_rate = $bean->ancillary_setcode_c;
			// $sc_eligiblity_detail_grp_1 = array("CMO", "General Practitioner", "Other", "Retired Doctor", "Specialist", "Dental", "Medical Radiation", "Occupational Therapy", "Optometry", "Physiotherapy", "Psychology");
			// $sc_eligiblity_id = array("1. Medical Practitioner", "2. Health Practitioner");

			// if(!empty($sc_hospital_set_rate) || (!empty($ancillary_set_rate) && !empty($sc_hospital_set_rate))) {
			// 	$GLOBALS['log']->fatal('i am here 11', $bean->modified_by_name);
			// 	if(in_array($bean->elidgability_c, $sc_eligiblity_id) && in_array($bean->eligilibilty_detail_c, $sc_eligiblity_detail_grp_1)) {
			// 		$GLOBALS['log']->fatal('i am here 22');
			// 		if((!empty($bean->avant_member_id_c) && $bean->avant_member_c == "AvMem") || ($bean->is_partner_avant_member_c == 'Yes' && !empty($bean->avan_member_spouse_id_c))) {
			// 			$GLOBALS['log']->fatal('i am here 33');
			// 			if (isset($bean->product_rate_code_c)) {
			// 			    $productRateCode = $bean->product_rate_code_c;

			// 			    // Check if the product_rate_code_c starts with 'ASC' or 'ACS'
			// 			    if ($bean->lead_source == 'Web Application' && $bean->modified_by_name == 'amaweb') {
			// 			        // Perform actions if the product_rate_code_c starts with 'ASC' or 'ACS'
			// 			        $GLOBALS['log']->fatal("Product rate code starts with 'SCA' or 'SCA': " . $productRateCode);
			// 			        $dashlet['8']['webscpromoalert'] = "Website application – May be eligible for Supercharge, please check.";
								
			// 			        // Add your custom logic here
			// 			        // For example, let's say we want to modify a field or trigger a special action
			// 			        // $bean->special_field = 'Some value';
			// 			    } 

			// 			    else if (substr($productRateCode, 0, 3) != 'SCA') {
			// 			        $GLOBALS['log']->fatal("Product rate code does not start with 'SCA' or 'SCA': " . $productRateCode);
			// 			        $dashlet['8']['scpromoalert'] = "They may be eligible for the Supercharge offer – please check.";
			// 			    }
			// 			}
			// 		}
			// 	}
			// }

			// END supercharge campaign

			
			// April Campaign by Seemal

			// $non_avant_camp_name = 'FY25EOFY';
			// $active_campaign_count = self::get_count_of_active_campaign($bean->join_date_c, $bean->referred_by_existing_member_c);
			// $non_avant_camp = self::get_count_of_active_non_avant_campaign($bean->join_date_c, 'FY25EOFY');
			// $hospital_set_rate = $bean->hospital_setcode_c;
			// $ancillary_set_rate = $bean->ancillary_setcode_c;
			// $not_eligible_users = array("Intern", "Resident");
			// if(empty($bean->campaign_id) && !empty($bean->join_date_c) && $active_campaign_count>0) {
			// 	$dashlet['8']['campaign_id'] = 'Campaign must be selected';
			// }
			// if($active_campaign_count>0 && empty($bean->campaign_id)) {
			// 	if(!empty($hospital_set_rate) || !empty($ancillary_set_rate)) {
			// 		$dashlet['8']['campaign_id'] = 'Campaign must be selected';
			// 	}
			// 	if (!in_array($bean->eligilibilty_detail_c, $not_eligible_users) && $bean->elidgability_c !="3. Studying Medicine or Health") {
			// 		$dashlet['8']['campaign_id'] = 'Campaign must be selected';
			// 	}
			// }

			// if (!empty($bean->campaign_id)) {
			// 	$campaignsBean =  BeanFactory::getBean("Campaigns",$bean->campaign_id);
			// 	$campaign_name = $campaignsBean->name;
			// 	$campaign_status = $campaignsBean->status;
			// 	$error_avant_camp = $campaignsBean->avant_campaign_c;
			// 	$error_non_avant_camp = $campaignsBean->nonavant_campaign_c;
			// 	$error_avant_weeks_free = $campaignsBean->avant_free_gift_c;
			// 	$error_non_avant_weeks = $campaignsBean->non_avant_free_gift_c;
			// 	$error_not_eligible = $campaignsBean->eligible_for_joining_gift_c;
			// 	$error_choose_gift = $campaignsBean->choose_joining_gift_c;
			// 	$spouse = 0;
			// 	//Check For Spouse Contact
			// 	//Load the relationship
			// 	$bean->load_relationship('leads_contacts_1');
			// 	//Can now call methods on the relationship object:
			// 	$contactIds = $bean->leads_contacts_1->get();
			// 	foreach($contactIds as $contactId) {
			// 		$contactBean =  BeanFactory::getBean("Contacts",$contactId);
			// 		$relation = $contactBean->relationship_code_c;
			// 		$GLOBALS['log']->fatal("Lead Contacts - Has Spouse : " . $relation);
			// 		if($relation=='Ptnr' || $relation=='Sps') {
			// 			$spouse =1;
			// 		}
			// 	}
			// 	if(empty($bean->promotion_c)) {
			// 		$dashlet['8']['promogift'] = $error_choose_gift;
			// 	}
			// 	if ((empty($hospital_set_rate) || empty($ancillary_set_rate)) && $bean->join_date_c > $campaing_end_date->format("Y-m-d") && $campaign_name != $non_avant_camp_name) {
			// 		$GLOBALS['log']->fatal('1111111');
			// 		$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 	}
			// 	if ((empty($hospital_set_rate) || empty($ancillary_set_rate)) && $bean->join_date_c > $campaing_end_date->format("Y-m-d") && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
			// 		$dashlet['8']['promogift'] = $error_not_eligible;
			// 	}
			// 	//Scenario - 1
			// 	if(empty($hospital_set_rate) || empty($ancillary_set_rate)) {
			// 		if($non_avant_camp==1) {
			// 			if($campaign_name != $non_avant_camp_name && $active_campaign_count == 0) {
			// 				$GLOBALS['log']->fatal('22222');
			// 				$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 			}
			// 			if($campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
			// 				$dashlet['8']['promogift'] = $error_not_eligible;
			// 			}
			// 			if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name != $non_avant_camp_name && $active_campaign_count == 0) {
			// 				$GLOBALS['log']->fatal('3333333');
			// 				$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 			}
			// 			if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
			// 				$dashlet['8']['promogift'] = $error_not_eligible;
			// 			}
			// 		}
			// 	}

			// 	//Scenario 2
			// 	if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count == 0 && $campaign_name != $non_avant_camp_name) {
			// 		$GLOBALS['log']->fatal('444444');
			// 		$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 	}
			// 	else if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count == 0 && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible') {
			// 		$dashlet['8']['promogift'] = $error_not_eligible;
			// 	}
			// 	else if(!empty($hospital_set_rate) && !empty($ancillary_set_rate) && $active_campaign_count>0 && $bean->brand_select_c == "Main") {
			// 		if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name != $non_avant_camp_name ) {
			// 			$GLOBALS['log']->fatal('555555');
			// 			$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 		}
			// 		else if($bean->elidgability_c == "1. Medical Practitioner" && in_array($bean->eligilibilty_detail_c, $not_eligible_users) && !empty($bean->avant_member_id_c) && $bean->avant_member_c == "AvMem" && $campaign_name != $non_avant_camp_name ) {
			// 			$GLOBALS['log']->fatal('77777776');
			// 			$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 		}
			// 		else if($bean->elidgability_c == "1. Medical Practitioner" && in_array($bean->eligilibilty_detail_c, $not_eligible_users) && !empty($bean->avant_member_id_c) && $bean->avant_member_c == "AvMem" && $campaign_name == $non_avant_camp_name  && $bean->promotion_c != 'Not Eligible') {
			// 			$dashlet['8']['promogift'] = $error_not_eligible;
			// 		}
			// 		//added here
			// 		else if(($bean->elidgability_c == "1. Medical Practitioner" || $bean->elidgability_c == "2. Health Practitioner") && !in_array($bean->eligilibilty_detail_c, $not_eligible_users) && !empty($bean->avant_member_id_c) && $bean->avant_member_c == "AvMem" && $campaign_name == $non_avant_camp_name  && $bean->promotion_c != 'Not Eligible' && substr($bean->product_rate_code_c, 0, 3) == 'SCA') {
			// 			$dashlet['8']['promogift'] = $error_not_eligible;
			// 		}
			// 		else if(($bean->elidgability_c == "1. Medical Practitioner" || $bean->elidgability_c == "2. Health Practitioner") && !in_array($bean->eligilibilty_detail_c, $not_eligible_users) && !empty($bean->avant_member_id_c) && $bean->avant_member_c == "AvMem" && $campaign_name == $non_avant_camp_name  && $bean->promotion_c != '8 Weeks Free' && substr($bean->product_rate_code_c, 0, 3) != 'SCA') {
			// 			$GLOBALS['log']->fatal('hhehe1');
			// 			$dashlet['8']['promogift'] = $error_non_avant_weeks;
			// 		}
			// 		else if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $campaign_name == $non_avant_camp_name  && $bean->promotion_c != 'Not Eligible' ) {
			// 			$dashlet['8']['promogift'] = $error_not_eligible;
			// 		}
			// 		//Scenarios where application is eligible for AUGOCTFY25 campaign
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse == 0 && $bean->avant_member_c != "AvMem" && empty($bean->avant_member_id_c) && $campaign_name != $non_avant_camp_name && $campaign_status == 'Active') {
			// 			$GLOBALS['log']->fatal('66666666');
			// 			$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 		}
			// 		//added here
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse == 0 && $bean->avant_member_c != "AvMem" && empty($bean->avant_member_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible' && substr($bean->product_rate_code_c, 0, 3) == 'SCA') {
			// 			$dashlet['8']['promogift'] = $error_not_eligible;
			// 		}
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse == 0 && $bean->avant_member_c != "AvMem" && empty($bean->avant_member_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != '8 Weeks Free' && substr($bean->product_rate_code_c, 0, 3) != 'SCA') {
			// 			$GLOBALS['log']->fatal('hehe2');
			// 			$dashlet['8']['promogift'] = $error_non_avant_weeks;
			// 		}
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse==1 && ($bean->avant_member_c != "AvMem" && $bean->is_partner_avant_member_c == "No") && empty($bean->avan_member_spouse_id_c) && $campaign_name != $non_avant_camp_name  && $campaign_status == 'Active') {
			// 			$GLOBALS['log']->fatal('7777777');
			// 			$dashlet['8']['promogift'] = $error_non_avant_camp;
			// 		}
			// 		//added here
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse==1 && ($bean->avant_member_c != "AvMem" && $bean->is_partner_avant_member_c == "No") && empty($bean->avan_member_spouse_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != 'Not Eligible' && substr($bean->product_rate_code_c, 0, 3) == 'SCA') {
			// 			$dashlet['8']['promogift'] = $error_not_eligible;
			// 		}
			// 		else if($bean->elidgability_c != "8. Avant Employee" && !empty($bean->eligilibilty_detail_c) && $spouse==1 && ($bean->avant_member_c != "AvMem" && $bean->is_partner_avant_member_c == "No") && empty($bean->avan_member_spouse_id_c) && $campaign_name == $non_avant_camp_name && $bean->promotion_c != '8 Weeks Free' && substr($bean->product_rate_code_c, 0, 3) != 'SCA') {
			// 			$GLOBALS['log']->fatal('hhehe3');
			// 			$dashlet['8']['promogift'] = $error_non_avant_weeks;
			// 		}
			// 	}
			// }

			// End of April Campaign by Seemal
			


			//Case 37745 Create a dynamic field on lead
			if ($bean->elidgability_c == "8. Avant Employee" && $bean->eligilibilty_detail_c == 'Avant Employee' && $bean->avant_employee_number_c == '') {
				$dashlet['1']['avant_employee_number_c'] = 'Avant Employee Number';
			}

			/// case 27075
			if (empty($bean->authority_level_c)) {
				$temp['authority_level_c'] = translate('LBL_AUTHORITY_LEVEL', 'Leads');
				$dashlet['8']['authority_level_c'] = translate('LBL_AUTHORITY_LEVEL', 'Leads');
			}

			if (!empty($bean->direct_debit_start_date_c) && !empty($bean->join_date_c) && $bean->join_date_c > $bean->direct_debit_start_date_c) {
				$temp['direct_debit_start_date_c'] = translate('LBL_DIRECT_DEBIT_START_DATE', 'Leads') . " cannot be prior to " . translate('LBL_JOIN_DATE', 'Leads');
				$dashlet['7']['direct_debit_start_date_c'] = translate('LBL_DIRECT_DEBIT_START_DATE', 'Leads') . " cannot be prior to " . translate('LBL_JOIN_DATE', 'Leads');
			}
			if (!empty($bean->direct_debit_start_date_c) && !empty($bean->join_date_c)) {
				$daysDifference = self::getDaysDifferenceBetweenTwoDates($bean->direct_debit_start_date_c, $bean->join_date_c);

				if ($daysDifference > 30) {
					$temp['direct_debit_start_date_c_more_than_30'] = translate('LBL_DIRECT_DEBIT_START_DATE', 'Leads') . " cannot be more than 30 days in advance from " . translate('LBL_JOIN_DATE', 'Leads');
					$dashlet['7']['direct_debit_start_date_c_more_than_30'] = translate('LBL_DIRECT_DEBIT_START_DATE', 'Leads') . " cannot be more than 30 days in advance from " . translate('LBL_JOIN_DATE', 'Leads');
				}
			}

			//// Additional Authority Tracking
			if ($bean->authority_level_c == "Yes") {
				if (empty($bean->additional_authority_c)) {
					$temp['additional_authority_c'] = translate('LBL_ADDITIONAL_AUTHORITY', 'Leads');
					$dashlet['8']['additional_authority_c'] = translate('LBL_ADDITIONAL_AUTHORITY', 'Leads');
				}
				if (empty($bean->authority_relationship_c)) {
					$temp['authority_relationship_c'] = translate('LBL_AUTHORITY_RELATIONSHIP', 'Leads');
					$dashlet['8']['authority_relationship_c'] = translate('LBL_AUTHORITY_RELATIONSHIP', 'Leads');
				}
			}

			/// end of case 27075

			$temp_allowed_count = explode(",", $bean->allowed_no_of_members_c);
			if (!empty($bean->membership_class_c)) {
				if ($bean->no_of_members_c < $temp_allowed_count[0]) {
					$temp['minimum_member_allowed'] = "Minimum " . $temp_allowed_count[0] . " member person need to be there";
					$dashlet['4']['minimum_member_allowed'] = "Minimum " . $temp_allowed_count[0] . " member person need to be there";
				}
				if ($bean->no_of_members_c > $temp_allowed_count[1]) {
					$temp['maximum_member_allowed'] = "Maximum " . $temp_allowed_count[1] . " member person allowed";
					$dashlet['4']['maximum_member_allowed'] = "Maximum " . $temp_allowed_count[1] . " member person allowed";
				}
			}

			$sql = "SELECT A.id,relationship_code_c,age_c,full_time_student_c FROM contacts A, contacts_cstm C, leads_contacts_1_c B
							where
							A.id=B.leads_contacts_1contacts_idb
							and
							B.leads_contacts_1leads_ida='" . $bean->id . "'
							and
							A.id=C.id_c
							and
							A.deleted=0
							and
							B.deleted=0";

			$result = $GLOBALS['db']->query($sql);
			//$GLOBALS['log']->fatal("contact information array ssql put is " . mysqli_num_rows($result));		
			$contact_information_array = array();

			//$no_of_adult=0;
			while ($row = $result->fetch_assoc()) {
				$contact_information_array[$row['id']] = array('age' => $row['age_c'], 'relation' => $row['relationship_code_c']);

				/*
						if($row['age_c']>=$config_param['Adult_Age'] && !$row['full_time_student'])
						{
							$no_of_adult++;
						}
						*/
			}
			//$GLOBALS['log']->fatal("contact information array is " . json_encode($contact_information_array));
			foreach ($final['Contact'] as $key => $value) {
				//$GLOBALS['log']->fatal("id is " . $key);
				if (!isset($contact_information_array[$key])) {
					//$GLOBALS['log']->fatal("Going to unset " . json_encode($final['Contact'][$key]));
					unset($final['Contact'][$key]);
				}
			}

			/* if($no_of_adult>2)
					{
						$temp['maximum2_adult_allowed']="Maximum 2 Adult (18 years and above) allowed";
					} */

			///// end of new code aded 16-10-2018
			ksort($dashlet);
			$final['Lead'] = $dashlet;
			//$final['Quote']=$temp_quote;
			//$GLOBALS['log']->fatal('In Leads in if clause checking ready to convert ' . json_encode($final));

			if (!isset($final['Lead'])) {
			    $final['Lead'] = [];
			}

			if (!isset($final['Contact'])) {
			    $final['Contact'] = [];
			}
			
			if (count($final['Lead']) == 0 && count($final['Contact']) == 0) {
				//$GLOBALS['log']->fatal('Got everything alright in update record of Lead in if clause');
				$bean->ready_to_convert_c = 1;
			}



			//$GLOBALS['log']->fatal('In Leads checking in else clause ready to convert ' . json_encode($final));
			$bean->description = json_encode($final);

			//}
			/***** update ready_to_convert and description field *******/
		}


		///// handling lead merge thing  ////		
		//$GLOBALS['log']->fatal("Start of In if of merged" . $bean->want_to_merge_c . ", " . $bean->lead_id_c);
		if ($bean->want_to_merge_c && !empty($bean->lead_id_c) && $bean->status <> 'ConvertedToMembership') {
			//$GLOBALS['log']->fatal("In if of merged");
			if (($bean->fetched_row['want_to_merge_c'] <> $bean->want_to_merge_c)
				|| ($bean->fetched_row['lead_id_c'] <> $bean->lead_id_c)
			) {
				//$GLOBALS['log']->fatal("In nested if of merged");
				$merged_lead_bean = BeanFactory::retrieveBean('Leads', $bean->lead_id_c);
				if ($merged_lead_bean) {
					$bean->status = "Merged";
					$merged_lead_bean->lead_id1_c = $bean->id;
					$merged_lead_bean->already_merged_c = 1;
					$merged_lead_bean->from_merged_bean = 100;
					//$GLOBALS['log']->fatal("MErge situation, so goinf to save another bean");
					$merged_lead_bean->save();
				}
			}
		}

		///// end of handling lead merge thing  ////

	}



	function get_count_of_active_campaign($join_date_c, $referral_campaign_c)
	{
		if (!$referral_campaign_c) {
			$referral_campaign_c = 0;
		}
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0"; // and ifnull(referral_campaign_c,0)=$referral_campaign_c";
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		return $row['cnt'];
	}

	function get_count_of_active_EOFYcampaign($join_date_c)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%EOFY%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}
	function get_count_of_active_OCTDECFY24campaign($join_date_c)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%OCTDECFY%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}
	function get_count_of_active_AVANTFY24campaign($join_date_c)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%AVANTFY%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}
	function get_count_of_active_RRFY24campaign($join_date_c)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%RRFY24%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}
	function get_count_of_active_AVANTRR24campaign($join_date_c)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%AVANTRR24%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}

	function get_campaign_details($name)
	{
		$sql = "SELECT * FROM campaigns WHERE deleted = 0 AND name = '{$name}'";
		$result = $GLOBALS['db']->query($sql);

		while($row = $GLOBALS['db']->fetchByAssoc($result) )
		{
			//Use $row['id'] to grab the id fields value
			$id = $row['id'];
			$name = $row['name'];
		}
		return ["id" => $id, "name" => $name];
	}

	function getDaysDifferenceBetweenTwoDates($startDate, $endDate)
	{
		$datetime1 = date_create($startDate);
		$datetime2 = date_create($endDate);

		$interval = date_diff($datetime1, $datetime2);

		return $interval->format("%a");
	}

	function handleCreditCardMissingInfo($bean)
	{
		if ($bean->group_type_c == "Direct Debit" && $bean->debit_account_type_c == "Credit Card" && (empty($bean->temp_crn_number_c) || empty($bean->card_type_c) || empty($bean->card_holder_name_c))) {
			//$GLOBALS['log']->fatal("execyuting handleCreditCardMissingInfo");
			$sql = "select B.id, C.card_type_c, C.temp_crn_c, C.card_holder_name_c from leads_crd_cardtoken_1_c A
						inner join crd_cardtoken B on A.leads_crd_cardtoken_1crd_cardtoken_idb= B.id and A.deleted=0
						inner join crd_cardtoken_cstm C on B.id=C.id_c and B.deleted=0
						where
						A.leads_crd_cardtoken_1leads_ida='{$bean->id}' and C.card_status_c='Active' order by date_entered desc Limit 1 ";
			$result = $GLOBALS['db']->query($sql);
			if ($result->num_rows == 1) {
				$row = $result->fetch_assoc();
				if (empty($bean->temp_crn_number_c)) {
					$bean->temp_crn_number_c = $row["temp_crn_c"];
				}
				if (empty($bean->card_type_c)) {
					$bean->card_type_c = $row["card_type_c"];
				}
				if (empty($bean->card_holder_name_c)) {
					$bean->card_holder_name_c = $row["card_holder_name_c"];
				}
			}
		} else {
			//$GLOBALS['log']->fatal("not execyuting handleCreditCardMissingInfo");
		}

		$allowedStatus = array("New", "Follow up");
		//if status is change from convert to membership to something else then empty the temp CRN number field
		if($bean->fetched_row['status'] == 'ConvertedToMembership' && in_array($bean->status, $allowedStatus)) {
			$this->deleteCreditCardRecord($bean->temp_crn_number_c);
			$bean->temp_crn_number_c = '';
			$bean->save();
		}

	}
	public function deleteCreditCardRecord($temp_crn_number_c) {

		$delete_sql = "DELETE c, cc
               FROM crd_cardtoken c
               JOIN crd_cardtoken_cstm cc ON c.id = cc.id_c
               WHERE cc.temp_crn_c = '{$temp_crn_number_c}'";
		$GLOBALS['db']->query($delete_sql);
	}
    /**
     * after_save logic hook method
     * @param $bean
     * @param $event
     * @param $arguments
     * @throws SugarApiExceptionNotFound
     * @throws SugarQueryException
     */
    public function after_save_method($bean, $event, $arguments)
    {
        global $app_list_strings;
        $conn = $GLOBALS['db']->getConnection();
        
 //Case Start 38035
        if($bean->agent_lead_score_c || $bean->brand_select_c) {
            $callsQuery = "UPDATE calls_cstm
                INNER JOIN calls ON calls.id = calls_cstm.id_c
                SET calls_cstm.agent_lead_score_c = '{$bean->agent_lead_score_c}',
                calls_cstm.brand_c = '{$bean->brand_select_c}'
                WHERE calls.parent_id = '{$bean->id}'
                AND calls.parent_type = 'Leads'";
            $rowCount = $conn->executeStatement($callsQuery);
            
            $tasksQuery = "UPDATE tasks_cstm
                INNER JOIN tasks ON tasks.id = tasks_cstm.id_c
                SET tasks_cstm.agent_lead_score_c = '{$bean->agent_lead_score_c}',
                tasks_cstm.brand_c = '{$bean->brand_select_c}'
                WHERE tasks.parent_id = '{$bean->id}'
                AND tasks.parent_type = 'Leads'";
            $rowCount = $conn->executeStatement($tasksQuery);

            $emailsQuery = "UPDATE emails_cstm
                INNER JOIN emails ON emails.id = emails_cstm.id_c
                SET emails_cstm.agent_lead_score_c = '{$bean->agent_lead_score_c}',
                emails_cstm.brand_c = '{$bean->brand_select_c}'
                WHERE emails.parent_id = '{$bean->id}'
                AND emails.parent_type = 'Leads'";
            $rowCount = $conn->executeStatement($emailsQuery);
        
        }

        //Case End 38035
        
        $query = 'UPDATE leads SET rebate_tier_text = ? WHERE id = ? AND deleted = 0';
            
        if($bean->membership_class_c == '') {
            return;
        }
        if($bean->membership_class_c == 'Sgl') {
            $rowCount = $conn->executeStatement($query, [$app_list_strings['rebate_tier_list'][$bean->rebate_tier_c], $bean->id]);
        }
        else {
            $rowCount = $conn->executeStatement($query, [$app_list_strings['rebate_family_custom_list'][$bean->rebate_tier_c], $bean->id]);
        }
        
    }

    function get_count_of_active_avant_campaign($join_date_c, $campaign_name)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%" . $campaign_name . "%' "; 
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}

	function get_count_of_active_non_avant_campaign($join_date_c, $campaign_name)
	{
		$res = 0;
	
		$sql = "select count(*) as cnt from campaigns
				inner join campaigns_cstm on id=id_c
				where '$join_date_c' between start_date and end_date
				and status='Active'  and deleted = 0 and name like '%" . $campaign_name . "%' "; 	
		$result = $GLOBALS['db']->query($sql);
		$row = $result->fetch_assoc();
		if($row['cnt']>0){
			$res = 1;
		}
		return $res;
		
	}
}
