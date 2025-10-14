<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
class Update_Membership_Addresses
{
	static $already_ran = false;
	static $already_ran_for_id = 0;

	function func_do_update_addresses(&$bean, $event, $argument)
	{
		$GLOBALS['log']->fatal('In Contacts before save logic hook');
		global $db;
		if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) {
			$GLOBALS['log']->fatal('Already run In Contacts before save logic hook');
			return true;
		}
		self::$already_ran = true;
		self::$already_ran_for_id = $bean->id;

		$id = $bean->id;

		//			$GLOBALS['log']->fatal('In Contacts .... for insert & update record: ' . $bean->leads_contacts_1leads_ida . "for Contact " . $bean->id);

		if (empty($bean->leads_contacts_1leads_ida) || $bean->leads_contacts_1leads_ida == '') {
			//				$GLOBALS['log']->fatal('In Contacts .... there is no lead attached');
			return true;
		}

		$lead = BeanFactory::retrieveBean('Leads', $bean->leads_contacts_1leads_ida);

		/// adding brand to Contact bean
		$bean->brand_select_c = $lead->brand_select_c;


		//			$GLOBALS['log']->fatal('In Contacts .... Got Lead: ' . $lead->id);

		if ($bean->copy_lead_home_address_c == 1) {
			$bean->primary_address_street = $lead->primary_address_street;
			$bean->primary_address_city = $lead->primary_address_city;
			$bean->primary_address_state = $lead->primary_address_state;
			$bean->primary_address_country = $lead->primary_address_country;
			$bean->primary_address_postalcode = $lead->primary_address_postalcode;
		}
		if ($bean->copy_lead_postal_address_c == 1) {
			$bean->alt_address_city = $lead->alt_address_city;
			$bean->alt_address_street = $lead->alt_address_street;
			$bean->alt_address_country = $lead->alt_address_country;
			$bean->alt_address_state = $lead->alt_address_state;
			$bean->alt_address_postalcode = $lead->alt_address_postalcode;
		}


		/* $sql="select join_date_c from leads_cstm where id_c='" .$lead->id ."'"; 
			$result=$GLOBALS['db']->query($sql);
			$row=$result->fetch_assoc(); */

		global $current_user;
		$temp_datetime = $lead->join_date_c . " 00:00";
		$timedate = new TimeDate();
		$datetime = $timedate->fromUser($temp_datetime);

		//$GLOBALS['log']->fatal('In contact, join date asasa' . $datetime . ", acutal one " .$lead->join_date_c);
		if ($datetime == "") {
			$temp_datetime_arr = explode("/", $lead->join_date_c);
			if (count($temp_datetime_arr) > 0) {
				$temp_datetime = $temp_datetime_arr[0] . "-" . $temp_datetime_arr[1] . "-" . $temp_datetime_arr[2] . " 00:00";
				$datetime = $timedate->fromString($temp_datetime);
			}
		}
		//			$GLOBALS['log']->fatal('In contact, join date ' . $datetime . ", acutal one " .$lead->join_date_c . " string :" . $temp_datetime );




		if (!empty($datetime)) {
			$bean->membership_joining_date_c = $datetime->format("Y-m-d");
			$bean->membership_effective_date_c = $datetime->format("Y-m-d");
			$bean->home_address_effective_date_c = $datetime->format("Y-m-d");
			$bean->postal_address_effectivedate_c = $datetime->format("Y-m-d");
		}
		$bean->is_home_active_c = 1;
		$bean->is_postal_active_c = 1;



		/*******LHC from HAMBS related change *******/

		//$GLOBALS['log']->fatal("comparing values== Old birthdate " . $bean->fetched_row['birthdate'] . ", New birthdate " . $bean->birthdate  . ", old sincd 31st " . $bean->fetched_row['since_31st_age_c'] ." , new since 31st " .  $bean->since_31st_age_c . "Old lhc value " . $bean->fetched_row['lhc_c'] . ", new lhc value " . $bean->lhc_c );
		if (!empty($bean->birthdate) && ((!$argument["isUpdate"]) || (($bean->fetched_row['birthdate'] <> $bean->birthdate)
			|| ($bean->fetched_row['since_31st_age_c'] <> $bean->since_31st_age_c) || ($bean->fetched_row['lhc_c'] <> $bean->lhc_c  && $bean->lhc_c  !== "") || ($bean->lhc_c  == "" && $bean->fetched_row['lhc_c'] !== "")))) {
			//$GLOBALS['log']->fatal("in clauclating LHC block");
			$user_input_flag = 0;
			if ($bean->since_31st_age_c == "no") {
				$user_input_flag = 1;
			}
			if (($bean->fetched_row['birthdate'] <> $bean->birthdate) && $bean->fetched_row['lhc_c'] == $bean->lhc_c) {
				$user_input_flag = 0;
			}

			$response = $this->calculate_lhc_from_HAMBS($bean->birthdate, (($bean->since_31st_age_c == "yes") ? 1 : 0), $bean->lhc_c, $user_input_flag, $lead->brand_select_c);

			//$GLOBALS['log']->fatal("from function response1212121 " .  json_encode($response));
			$bean->lhc_c = $response[0];
			$bean->lhc_age_c = $response[1];
		}
		/******* end of LHC from HAMBS related change *******/

		$lead->membership_person_fm_c = $this->membership_persons_template_formatter($lead->id);
	}

	function calculate_lhc($birthdate, $age, $flag_30, $lhc, $user_input_flag)
	{
		$birthdate = explode("-", $birthdate);
		$year = $birthdate[0];
		$month = $birthdate[1];
		$day = $birthdate[2];
		$lhc_percentage = 0;
		if ($user_input_flag && $lhc > 0) {
			$lhc_percentage = $lhc;
		} else {
			if ($age < 31) {
				$lhc_percentage = 0;
			} else if ($age == 31) {
				if ($month < 7) {
					$lhc_percentage = 2;
				} else {
					$lhc_percentage = 0;
				}
			} else {

				$lhc_percentage = ($age - 30) * 2;
				if ($month > 7 || ($month == 7 && $day > 1 && $lhc_percentage >= 2)) {

					$lhc_percentage = $lhc_percentage - 2;
				}

				if ($lhc_percentage > 70) {
					$lhc_percentage = 70;
				}
				if ($year <= 1934) {
					if ($month < 7) {
						$lhc_percentage = 0;
					} else if ($month == 7 && $day == 1) {
						$lhc_percentage = 0;
					}
				}
			}
		}

		$lhc_entryage = 0;
		if ($age >= 31 && $flag_30 && $lhc_percentage > 0) {
			$lhc_percentage = 0;
			$lhc_entryage = 30;
		}

		if ($lhc_percentage > 0) {
			$lhc_entryage = 30 + ($lhc_percentage / 2);
		}
		$response = array($lhc_percentage, $lhc_entryage);
		return $response;
	}

	/*******LHC from HAMBS related change *******/

	function calculate_lhc_from_HAMBS($birthdate, $flag_30, $lhc, $user_input_flag, $brand)
	{
		//$GLOBALS['log']->fatal("in new function");

		$lhc_percentage = 0;
		$lhc_entryage = 0;
		//$GLOBALS['log']->fatal("lhc input value is " . $user_input_flag);

		require_once("custom/modules/Leads/clients/base/api/getCalculatedLHC.php");
		$args = array("brand" => $brand, "birthdate" => $birthdate);
		$lhc_calc = new getCalculatedLHC();
		$lhc_array = $lhc_calc->getCalculatedLHCFunc("", $args);
		//$GLOBALS['log']->fatal("lhc array is  " . json_encode($lhc_array));

		if ($lhc_array['status'] <> "Error") {
			//$GLOBALS['log']->fatal("in value assigngn");
			$lhc_percentage = $lhc_array['LhcPercentage'];
			$lhc_entryage = $lhc_array['LhcEntryAge'];
		}
		if ($flag_30 && $lhc_percentage > 0) {
			//$GLOBALS['log']->fatal("in flag 30 checking");
			$lhc_percentage = 0;
			$lhc_entryage = 30;
		} else if ($user_input_flag && $lhc > 0 && $lhc_percentage > 0) {
			//$GLOBALS['log']->fatal("in user input checking $lhc_percentage, $lhc");
			if ($lhc < 70) {
				$lhc_entryage = 30 + ($lhc / 2);
			}
			$lhc_percentage = $lhc;
		}

		//$GLOBALS['log']->fatal("before ginving repose $lhc_percentage,$lhc_entryage" );	
		$response = array($lhc_percentage, $lhc_entryage);
		return $response;
	}
	/*******end of LHC from HAMBS related change *******/

	function membership_persons_template_formatter($lead_id)
	{
		$sql = "
			SELECT c.id FROM contacts c left join contacts_cstm cc on c.id = cc.id_c left join leads_contacts_1_c lc on lc.leads_contacts_1contacts_idb=c.id where lc.leads_contacts_1leads_ida='$lead_id' and c.deleted=0 and lc.deleted=0;";
		$result = $GLOBALS['db']->query($sql);

		if (mysqli_num_rows($result) == 0) {
			return "";
		}
		// #ff6347

		//$append_para="<p>&nbsp;</p><p>&nbsp;</p>";


		$once_header = 0;
		while ($row = $result->fetch_assoc()) {
			$contact_bean = BeanFactory::getBean('Contacts', $row['id']);
			if ($once_header == 0) {
				$td_style = '<td style="font-family: Arial; font-size: small;">';
				$format = '<br><table  style="border: 1px solid #0055A2;font-family:arial;font-size: 10pt;" border="1" cellspacing="2" cellpadding="2" align="left" width="100%">
						<tbody>
						<tr>'
					. $td_style . '<strong>Name:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</strong></td>'
					. $td_style . '<strong>Date of birth:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</strong></td>'
					. $td_style . '<strong>Email address:&nbsp; &nbsp;</strong></td>'
					. $td_style . '<strong>Have you had continuous private<br> hospital cover since your 31st Birthday?:</strong></td>'
					. $td_style . '<strong>LHC Entry Age:</strong></td>'
					. $td_style . '<strong>Mobile:</strong></td>'
					. $td_style . '<strong>Previous Health Fund:</strong></td>'
					. $td_style . '<strong>Previous Health Fund Member Number:</strong></td>'
					. $td_style . '<strong>Retained Age Based Discount:</strong></td>'
					. $td_style . '<strong>University:</strong></td>
						</tr>';

				$once_header = 1;
			}
			// $temp_frequency = "";
			// $temp_rebate = "";

			// $temp_frequency = $GLOBALS['app_list_strings']['frequency_list'][$row['payment_frequency_c']];
			// if (strpos($temp_frequency, "ly")) {
			// 	$temp_frequency = substr($temp_frequency, 0, strpos($temp_frequency, "ly"));
			// }
			// $temp_frequency = strtolower($temp_frequency) . "*";


			// $temp_rebate = $row['rebate_tier_text_c'];
			// if (strpos($row['rebate_tier_text_c'], ">")) {
			// 	$temp_rebate = substr($temp_rebate, 0, strpos($row['rebate_tier_text_c'], ">"));
			// }

			// $temp_rebate = trim($temp_rebate); //. " (" . $row['rebate_percentage_c'] . '%)';


			$format .= '<tr>';
			//$format .= '<td>' . $GLOBALS['app_list_strings']['membership_class_c_list'][$row['membership_type_c']].'</td>';
			$format .= $td_style . $contact_bean->salutation . ' ' . $contact_bean->first_name . ' ' . $contact_bean->last_name . '</td>';
			$format .= $td_style . date('d-m-Y', strtotime($contact_bean->birthdate)) . '</td>';
			$format .= $td_style . $contact_bean->email1 . '</td>';
			$format .= $td_style . $contact_bean->since_31st_age_c . '</td>';
			$format .= $td_style . $contact_bean->lhc_age_c . '</td>';
			$format .= $td_style . $contact_bean->phone_mobile . '</td>';
			$format .= $td_style . $GLOBALS['app_list_strings']['healthFunds_list'][$contact_bean->previous_healthfund_c] . '</td>';
			$format .= $td_style . $contact_bean->previous_healthfund_mem_id_c . '</td>';
			$format .= $td_style . $contact_bean->retained_age_based_dis_age_c . '</td>';
			$format .= $td_style . $contact_bean->university_name_c . '</td>';
			// $format .= $td_style . $GLOBALS['app_list_strings']['hospital_setcode_list'][$row['hospital_setcode_c']] . '</td>';
			// $format .= $td_style . $GLOBALS['app_list_strings']['ancillary_setcode_list'][$row['ancillary_setcode_c']] . '</td>';
			//$format .= '<td>' . $row['product_rate_code_c'] . '(' . $row['product_rate_code_desc_c']  .')'.'</td>';
			// $format .= "$td_style $temp_rebate</td>";
			// if ($row['brand_select_c'] == 'YDR2' || $row['brand_select_c'] == 'LEC') {
			// 	$format .= "$td_style$" . number_format($row['total_rate_c'] + $row['total_subsidy_amount_c'], 2) . " per $temp_frequency</td>";
			// 	$format .= "$td_style$" . number_format($row['total_subsidy_amount_c'], 2) . " per $temp_frequency</td>";
			// } else {
			// 	$format .= "$td_style$" . number_format($row['hospital_set_rate_c'], 2) . " per $temp_frequency</td>";
			// 	$format .= "$td_style$" . number_format($row['ancillary_set_rate_c'], 2) . " per $temp_frequency</td>";
			// }

			// $format .= "$td_style$" . number_format($row['total_rate_c'], 2) .  " per $temp_frequency</td>";
			$format .= '</tr>';
			//$append_para .="<p>&nbsp;</p><p>&nbsp;</p";

		}


		$format .= '</tbody></table>'; // . $append_para;


		///$GLOBALS['log']->fatal("froat value is $format");

		return $format;
	}
}
