<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');

class checkHambsHealth extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request type
				'reqType' => 'GET',

				//endpoint path
				'path' => array('mem_Membership', 'checkHambsHealth'),

				//endpoint variables
				'pathVars' => array('', '', 'debit_bsb'),

				//method to call
				'method' => 'checkHambsHealthFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'Get BSB Detail',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function checkHambsHealthFunc($api, $args)
	{

		global $db;
		$debit_bsb = "062-692";

		$brand_temp	= "";
		if (!empty($args['brand'])) {
			$brand_temp = "and B.brand_c='" . $args['brand'] . "'";
		}


		$sql = "select * from br_brand A, br_brand_cstm B
					where A.id=B.id_c and deleted=0 $brand_temp Limit 1";
		$result_config = $GLOBALS['db']->query($sql);

		$row = $result_config->fetch_assoc();
		$set_url = array();
		$set_url['login_Url'] = $row['loginurl_c'];
		$set_url['GetBSBURL'] = $row['getmembershipurl_c'];
		$set_url['Grant_Type'] = $row['grant_type_c'];
		$set_url['ClientID'] = $row['client_id_c'];
		$set_url['Client_Secret'] = $row['client_secret_c'];
		$set_url['User'] = $row['username_c'];
		$set_url['Password'] = $row['password_c'];
		$set_url['Basic'] = $row['basic_c'];
		$set_url['PartyID'] = $row['partyid_c'];




		//require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

		if ($debit_bsb <> "") {

			$start_time = TimeDate::getInstance()->getNow(true);

			// $cmd_details = "curl -s -X " .  $set_url['GetBSBURL'] . "bsbNumber={" . $debit_bsb . "}'  -H 'authorization: Basic " . $set_url['Basic'] . "'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'   -H 'postman-token: " . $set_url['PostmanToken'] . "'";
			// $GLOBALS['log']->fatal("Posting url for Getting BSB detail : " . $cmd_details);
			// exec($cmd_details, $bsb_details);
			// $bsb_details = json_decode(implode(" ", $bsb_details));

			$newC = new CRMS_Hambs($row['brand_c']);
			$bsb_details = $newC->getBSBDetails($debit_bsb);

			$end_time = TimeDate::getInstance()->getNow(true);

			$tsdiff = $end_time->ts - $start_time->ts;
			$GLOBALS['log']->fatal("start time: " . $start_time . " and end time " . $end_time);

			$response["time_taken"] = $tsdiff;

			$GLOBALS['log']->fatal(json_encode($bsb_details));
			if ($bsb_details == null || $bsb_details == "" || !empty($bsb_details['Fault'])) {
				$response['hambs_status'] = "ERROR";
				///log_integration_detail("Doctors Health Fund-DEV-API-HAMBS", "Error","getBSBDetails","Null","Null Response from HAMBS" ,"Null Response from HAMBS",$cmd_details,json_encode($bsb_details),"Leads","API");

			} else {
				$response['hambs_status'] = "OK";
				$response['debit_bsb_number'] = $debit_bsb;
				$response['debit_BsbName'] = trim($bsb_details['bsbName']);
				$response['debit_InstitutionName'] = trim($bsb_details['institutionName']);
				$response['debit_Address'] = trim($bsb_details['address']['line1']);
				$response['debit_Address'] = $response['debit_Address'] . " " . trim($bsb_details['address']['line2']);
				$response['debit_StateCode'] = trim($bsb_details['address']['stateCode']);
			}
		}
		return $response;
	}
}
