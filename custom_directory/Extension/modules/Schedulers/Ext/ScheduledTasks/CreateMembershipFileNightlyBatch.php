<?php
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

array_push($job_strings, 'CreateMembershipFileNightlyBatch');


function CreateMembershipFileNightlyBatch()
{

	register_shutdown_function('fatalErrorShutdownHandlerforCreateMembershipFileNightlyBatch');
	require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

	// This is Multi Brand scenario

	$sql = "select parameter_value from cp_configuration_parameters where name='SearchMembershipAPI_SingleInstance'";
	$config_param_result = $GLOBALS['db']->query($sql);
	if ($config_param_result->num_rows == 0) {
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job cannot get config param SearchMembershipAPI_SingleInstance");
		return true;
	}

	$config_param = $config_param_result->fetch_assoc();

	$brandSql = "SELECT b.name,bc.brand_c,bc.file_import_directory_c,searchmembershipurl_c,basic_c, 
				 partyid_c,number_of_days_to_fetch_c,client_id_c,partyid_c,membershipgetbasic_c, getmembershipurl_c	
				from br_brand b INNER JOIN br_brand_cstm bc ON b.id = bc.id_c WHERE b.deleted = 0 ";
	$brandRes = $GLOBALS['db']->query($brandSql);

	if ($brandRes->num_rows == 0) {
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job cannot get Brand records");
		return true;
	}


	if (strtolower($config_param['parameter_value']) == "yes") {
		$loop_run_flag = 0;
		$final_membership_ids = array();
		while ($brandRow = $brandRes->fetch_assoc()) {
			if ($loop_run_flag == 0) {
				$loop_run_flag = 1;

				$post_parameters['membersJoinedWithinDays'] = $brandRow['number_of_days_to_fetch_c'];
				$newC = new CRMS_Hambs($brandRow['brand_c']);
				$search_details = $newC->searchMemberships(json_encode($post_parameters));
				if (empty($search_details)) {
					log_integration_detail("API-HAMBS", "Error", "searchMembership", "Null", "Null Response", "Getting null response from HAMBS for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");

					return true;
				}
				if (count($search_details['membershipIds']) == 0) {
					log_integration_detail("API-HAMBS", "Error", "searchMembership", "0", "0 ID", "No ID found for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");
					return true;
				}
				$lead_bean = BeanFactory::getBean("Leads");
				if (empty($lead_bean)) {
					$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot load Lead Bean");
					return true;
				}


				foreach ($search_details['membershipIds'] as $memberid) {

					$membership_details = $newC->getMembership($memberid);

					//$GLOBALS['log']->fatal("Posting membership respeee id is : ".$membership_details->GetMembershipResponseMessage->Membership->MembershipId);
					if (isset($membership_details['membership']['site']['siteCode'])) {
						$get_member_site_code = $membership_details['membership']['site']['siteCode'];
						$return_brand = getBrandforCreateMembershipFileNightlyBatch($lead_bean, $get_member_site_code);
						if (!empty($return_brand)) {
							$final_membership_ids[$return_brand][] = $memberid;
						} else {
							$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot get brand value membershiup id: $memberid which has site code configured as $get_member_site_code");
						}
					} else {
						$GLOBALS['log']->fatal("Schedule Job: CreateMembershipFileNightlyBatch, cannot get site code value for membershiup id: $memberid");
					}
				}
			}

			/// common task for each brand.

			$filename = $brandRow['file_import_directory_c'] . "/" . $brandRow['brand_c'] . date("YmdHis") . ".csv";
			$file_content = "";
			foreach ($final_membership_ids[$brandRow['brand_c']] as $memberid) {
				$file_content .= $memberid . PHP_EOL;
			}
			if (!empty($file_content)) {
				file_put_contents($filename, $file_content);
			}
		}  // end of while loop




	} else {


		while ($brandRow = $brandRes->fetch_assoc()) {

			$post_parameters['membersJoinedWithinDays'] = $brandRow['number_of_days_to_fetch_c'];
			$newC = new CRMS_Hambs($brandRow['brand_c']);
			$search_details = $newC->searchMemberships(json_encode($post_parameters));
			$GLOBALS['log']->fatal("Response is " . json_encode($search_details));
			if (empty($search_details)) {
				log_integration_detail("API-HAMBS", "Error", "searchMembership", "Null", "Null Response", "Getting null response from HAMBS for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");

				return true;
			}
			if (count($search_details['membershipIds']) == 0) {
				log_integration_detail("API-HAMBS", "Error", "searchMembership", "0", "0 ID", "No ID found for searchMembership Request", json_encode($post_parameters), json_encode($search_details), "Schedule Job", "");
				continue;
			} else {
				$filename = $brandRow['file_import_directory_c'] . "/" . $brandRow['brand_c'] . date("YmdHis") . ".csv";
				$file_content = "";
				foreach ($search_details['membershipIds'] as $memberid) {
					$file_content .= $memberid . PHP_EOL;
				}
				if (!empty($file_content)) {
					file_put_contents($filename, $file_content);
				}
			}
		} //while

	}


	$GLOBALS['log']->fatal("Finished scheduled job 'CreateMembershipFileNightlyBatch'");
	return true;
}

function getBrandforCreateMembershipFileNightlyBatch($lead_bean, $search_site_code)
{

	foreach ($lead_bean->field_defs['site_selection_c']['visibility_grid']['values'] as $key => $val) {
		foreach ($val as $site) {
			if ($site == $search_site_code) {
				return $key;
			}
		}
	}

	return "";
}

function fatalErrorShutdownHandlerforCreateMembershipFileNightlyBatch()
{
	$last_error = error_get_last();
	if ($last_error['type'] === E_ERROR) {
		// fatal error
		$GLOBALS['log']->fatal("CreateMembershipFileNightlyBatch job threw an exception: " . $last_error['message'] . " File: " . $last_error['file'] . " Line: " . $last_error['line']);
	}
}
