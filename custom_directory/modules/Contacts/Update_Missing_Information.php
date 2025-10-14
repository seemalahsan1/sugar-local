<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
class Update_Missing_Information
{
	static $already_ran = false;
	static $already_ran_for_id = 0;

	function func_do_update_missing_information(&$bean, $event, $argument)
	{
		$GLOBALS['log']->fatal('In Contacts after save logic hook: func_do_update_missing_information()');
		global $db;
		if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
			$GLOBALS['log']->fatal('Already run func_do_update_missing_information');
			return true;
		}
		self::$already_ran = true;
		self::$already_ran_for_id = $bean->id;

		$id = $bean->id;


		if (empty($bean->leads_contacts_1leads_ida) || $bean->leads_contacts_1leads_ida == '') {
			//				$GLOBALS['log']->fatal('In Contacts .... there is no lead attached');
			return true;
		}

		$lead = BeanFactory::retrieveBean('Leads', $bean->leads_contacts_1leads_ida);



		$GLOBALS['log']->fatal('In Contacts .... full_time_student_c: ' . $bean->full_time_student_c);



		if ($bean->relationship_code_c <> 'Membr') {
			/***** update ready_to_convert and description field of Lead *******/


			$temp = array();
			$final = json_decode($lead->description, true);

			$lead->ready_to_convert_c = 0;

			if ($bean->relationship_code_c == '') {
				$temp['relationship'] = 'Relationship Code';
			}
			if ($bean->gender_c == '') {
				$temp['gender_c'] = 'Gender';
			}
			//Test Fulltime student Value 
			$ft_student = $bean->full_time_student_c;
			$GLOBALS['log']->fatal('Full Time Student '.$ft_student);
			// Single Parent and Family
			$GLOBALS['log']->fatal('Contacts->Upd Missing Info: Condition outcome ='.($bean->age_c >= 21 && $bean->age_c <= 31 && ($lead->membership_class_c == "SPFam" || $lead->membership_class_c == "Fam" || $lead->membership_class_c == "FamX" || $lead->membership_class_c == "SPFamX") && ($bean->relationship_code_c == "Son" || $bean->relationship_code_c == "Dtr" || $bean->relationship_code_c == "FChld" || $bean->relationship_code_c == "StpS"  || $bean->relationship_code_c == "StpD"  || $bean->relationship_code_c == "GdnCh" || $bean->relationship_code_c == "ExchS" || $bean->relationship_code_c == "GrnCh")));
			$GLOBALS['log']->fatal('Contacts->Upd Missing Info: Condition params ='. print_r(['age_c'=>$bean->age_c, 'membership_class_c'=>$lead->membership_class_c, 'relationship_code_c'=>$bean->relationship_code_c], true));
			if($ft_student){
				// if ($bean->age_c >= 21 && $bean->age_c <= 31 && !empty($lead->membership_class_c) && ($lead->membership_class_c == "SPFam" || $lead->membership_class_c == "Fam" || $lead->membership_class_c == "FamX" || $lead->membership_class_c == "SPFamX") && ($bean->relationship_code_c == "Son" || $bean->relationship_code_c == "Dtr" || $bean->relationship_code_c == "FChld" || $bean->relationship_code_c == "StpS"  || $bean->relationship_code_c == "StpD"  || $bean->relationship_code_c == "GdnCh" || $bean->relationship_code_c == "ExchS" || $bean->relationship_code_c == "GrnCh")) {
				// 	$bean->full_time_student_c = 'Yes';
				// } else {
				// 	$bean->full_time_student_c = 'No';
				// 	$GLOBALS['log']->fatal('Fulltime Student Unticked');
				// }
	
				if ($bean->full_time_student_c == 'Yes' && empty($bean->university_name_c)) {
					$temp['university_name_c'] = 'University Name';
					$GLOBALS['log']->fatal('University Name');
				}
	
			}
			
			if ($bean->birthdate == '') {
				$temp['birthdate'] = 'Birth Date';
			} else if ($bean->birthdate > date("Y-m-d")) {
				$temp['earlier_birthdate'] = 'Birthdate cannot be Future Date';
			}


			if ($bean->previous_healthfund_c == null || $bean->previous_healthfund_c == "") {
				$temp['contact_previous_health_fund'] = "Previous HealthFund Info";
			} else {
				if ($bean->previous_healthfund_join_dat_c >= date("Y-m-d")) {
					$temp['contact_previous_healthfund_join_dat_c'] = 'Previous HealthFund Joining Date cannot be Today or Future Date';
				}
			}




			/*******LHC HAMBS related changes *******/
			if (!empty($bean->lhc_c) && ($bean->lhc_c % 2) <> 0) {
				$temp['lhc_c'] = "LHC % have to be even number";
			}

			/*******end of LHC HAMBS related changes *******/

			//// for age based discount checking  ////////////////////////////
			if (!empty($bean->retained_age_based_dis_age_c) && ($bean->retained_age_based_dis_age_c < 18 ||
				$bean->retained_age_based_dis_age_c > 29)) {
				$temp['retained_age_based_dis_age_c'] = "Retained Age Based Discount Age Override Value has to be between 18 and 29";
			}
			//// end of for age based discount checking  ////////////////////////////

			///// for case 26528
			if ((in_array($bean->relationship_code_c, array("Sps", "Ptnr", "Dfct"))) && empty($bean->since_31st_age_c)) {
				$temp['since_31st_age_c'] = "Have you had continuous private hospital cover since your 31st Birthday?";
			}

			///// end of for case 26528


			////// start of case 26896
			if (empty($bean->salutation)) {
				$temp['salutation'] = translate('LBL_SALUTATION', 'Contacts');
			}


			////// end of case 26896


			if (count($temp) == 0) {
				if (!is_array($final['Contact'])) {
				    $final['Contact'] = [];
				}
				if (!is_array($final['Lead'])) {
				    $final['Lead'] = [];
				}
				if (!is_array($final['Quote'])) {
				    $final['Quote'] = [];
				}
				if (isset($final['Contact'][$id])) {
					unset($final['Contact'][$id]);
				}

				$lead->description = json_encode($final);
				if (count($final['Lead']) == 0 && count($final['Contact']) == 0 && count($final['Quote']) == 0) {
					//							$GLOBALS['log']->fatal('Got everything alright in insert/ update record of Contact in if clause');
					$lead->ready_to_convert_c = 1;
				}
			} else {
				$temp['name'] = $bean->first_name . ' ' . $bean->last_name;

				//						$GLOBALS['log']->fatal('In Contacts checking in else before adding value clause for id' .  $id. 'ready to convert ' . json_encode($final));

				$final['Contact'][$id] = $temp;

				//						$GLOBALS['log']->fatal('In Contacts checking in else clause for id' .  $id. 'ready to convert ' . json_encode($final));
				$lead->description = json_encode($final);

				//						$GLOBALS['log']->fatal('For non Member only');
			}
			//}
			/***** end of update ready_to_convert and description field of Lead*******/

			$lead->save();
		} else {
			//				$GLOBALS['log']->fatal('For Member only');
		}
	}
}
