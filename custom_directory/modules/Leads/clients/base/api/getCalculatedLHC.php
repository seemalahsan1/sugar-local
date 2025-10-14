<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');


class getCalculatedLHC extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request type
				'reqType' => 'GET',

				//endpoint path
				'path' => array('Leads', 'getCalculatedLHC'),

				//endpoint variables
				'pathVars' => array('', ''),

				//method to call
				'method' => 'getCalculatedLHCFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'getCalculatedLHC',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function getCalculatedLHCFunc($api, $args)
	{

		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
		$brand_select = $args['brand'];
		$birthdate = $args['birthdate'];
		$birthd = array("birthDate" => $birthdate);
		$post_parameters['criteriaList'] = array($birthd);

		$newD = new CRMS_Hambs($brand_select);
		$lhc_details = $newD->getCalculatedLHC(json_encode($post_parameters));

		if ($lhc_details == null or $lhc_details == "") {
			log_integration_detail("API-HAMBS", "Error", "calculateLHC", "Null", "Null Response", "Getting null response from HAMBS for caculateLHC Request", json_encode($post_parameters), json_encode($lhc_details), "Quote Widget", "");

			$response['status'] = "ERROR";
			return $response;
		}

		$response['status'] = "OK";
		$response['LhcPercentage'] = trim($lhc_details['lhcPercentage']);
		$response['LhcPercentage'] = (int)$response['LhcPercentage'];
		if ($response['LhcPercentage'] > 0) {
			$lhc_entry_age = $this->getLHCEntryAge($birthdate);
			$response['LhcEntryAge'] = 30 + ($response['LhcPercentage'] / 2);
			if ($response['LhcPercentage'] == 70 && $lhc_entry_age > $response['LhcEntryAge']) {
				$response['LhcEntryAge'] = $lhc_entry_age;
			}
		} else {
			$response['LhcEntryAge'] = 0;
		}

		return $response;
	}

	public function getLHCEntryAge($birthdate)
	{
		$lhc_entry_age = 0;
		if (empty($birthdate)) {
			return $lhc_entry_age;
		}
		$birthdate = explode("-", $birthdate);
		$birth_year = $birthdate[0];
		$birth_month = $birthdate[1];
		$birth_day = $birthdate[2];

		$current_year = date("Y");
		$current_month = date("m");
		$current_day = date("d");

		$compare_month = 7;
		$compare_day = 1;
		$compare_year = $current_year;
		if (($current_month < 7) || ($current_month == 7 && $current_day == 1)) {
			$compare_year = $compare_year - 1;
		}

		if ($compare_year > $birth_year) {

			$lhc_entry_age = $compare_year - $birth_year;
			if ($compare_month < $birth_month || ($compare_month == $birth_month && $compare_day < $birth_day)) {
				$lhc_entry_age--;
			}
		}
		return $lhc_entry_age;
	}
}
