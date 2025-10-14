<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');


class getBSBDetails extends SugarApi
{
	public function registerApiRest()
	{
		return array(
			//GET
			'MyGetEndpoint' => array(
				//request type
				'reqType' => 'GET',

				//endpoint path
				'path' => array('mem_Membership', 'getBSBDetails'),

				//endpoint variables
				'pathVars' => array('', '', 'debit_bsb'),

				//method to call
				'method' => 'getBSBDetailFunc',

				//short help string to be displayed in the help documentation
				'shortHelp' => 'Get BSB Detail',
			),
		);
	}

	/**
	 * Method to be used for my MyEndpoint/GetExample endpoint
	 */
	public function getBSBDetailFunc($api, $args)
	{

		global $db;
		$debit_bsb = $args['debit_bsb'];
		$credit_bsb = $args['credit_bsb'];
		$lead_id = $args['lead_id'];
		$brand_select = $args['brand_select'];
		//$GLOBALS['log']->fatal("Input BSB number is : " . $debit_bsb . " , " . $credit_bsb);


		$response['status'] = "Combined";
		if ($debit_bsb == "" && $credit_bsb == "") {
			$response['status'] = "NoAction";
			return $response;
		}
		/*** loading lead bean ****/

		if (empty($brand_select)) {
			$response['status'] = "NoBrandSelected";
			return $response;
		}


		/******* Getting values from Configuration Module ******/

		$sql = "select getbsburl_c, basic_c, partyid_c,brand_c from br_brand A, br_brand_cstm B
					where A.id=B.id_c and A.deleted=0 and B.brand_c='$brand_select' Limit 1";
		$result = $GLOBALS['db']->query($sql);

		$row = $result->fetch_assoc();
		$set_url = array();
		$set_url['GetBSBURL'] = $row['getbsburl_c'];
		$set_url['Basic'] = $row['basic_c'];
		$set_url['PartyID'] = $row['partyid_c'];

		require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");

		if ($debit_bsb <> "") {


			//$cmd_details ="curl -X " .  $set_url['GetBSBURL'] . "bsbNumber={" . $debit_bsb . "}'  -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'" ;

			//$GLOBALS['log']->fatal("Posting url for Getting BSB detail : ".$cmd_details);
			//exec($cmd_details,$bsb_details);
			$newC = new CRMS_Hambs($brand_select);
			$bsb_details = $newC->getBSBDetails($debit_bsb);
			//$bsb_details = json_decode(implode(" ",$bsb_details));	
			//$GLOBALS['log']->fatal(json_encode($bsb_details));			
			if ($bsb_details == null || $bsb_details == "" || !empty($bsb_details['Fault'])) {
				$response['debit_status'] = "ERROR";
				log_integration_detail("API-HAMBS", "Error", "getBSBDetails", "Null", "Null Response from HAMBS", "Null Response from HAMBS", $cmd_details, json_encode($bsb_details), "Leads", $lead_id);
			} else {
				$response['debit_status'] = "OK";
				$response['debit_bsb_number'] = $debit_bsb;
				$response['debit_BsbName'] = trim($bsb_details['bsbName']);
				$response['debit_InstitutionName'] = trim($bsb_details['institutionName']);
				$response['debit_Address'] = trim($bsb_details['address']['line1']);
				$response['debit_Address'] = $response['debit_Address'] . " " . trim($bsb_details['address']['line2']);
				$response['debit_StateCode'] = trim($bsb_details['address']['stateCode']);
			}
		} else {
			$response['debit_status'] = "Debit_NoAction";
		}

		if ($credit_bsb <> "") {


			//$cmd_details ="curl -X " .  $set_url['GetBSBURL'] . "bsbNumber={" . $credit_bsb . "}'  -H 'authorization: Basic " . $set_url['Basic'] ."'     -H 'cache-control: no-cache'  -H 'partyid: " . $set_url['PartyID'] . "'";
			//$GLOBALS['log']->fatal("Posting url for Getting BSB detail : ".$cmd_details);
			//exec($cmd_details,$bsb_details);
			$newC = new CRMS_Hambs($brand_select);
			$bsb_details = $newC->getBSBDetails($credit_bsb);
			//$bsb_details = json_decode(implode(" ",$bsb_details));	
			//$GLOBALS['log']->fatal(json_encode($bsb_details));			
			if ($bsb_details == null || $bsb_details == "") {
				$response['credit_status'] = "ERROR";
				log_integration_detail("API-HAMBS", "Error", "getBSBDetails", "Null", "Null Response from HAMBS", "Null Response from HAMBS", $cmd_details, json_encode($bsb_details), "Leads", $lead_id);
			} else {
				$response['credit_status'] = "OK";
				$response['credit_bsb_number'] = $credit_bsb;
				$response['credit_BsbName'] = trim($bsb_details['bsbName']);
				$response['credit_InstitutionName'] = trim($bsb_details['institutionName']);
				$response['credit_Address'] = trim($bsb_details['address']['line1']);
				$response['credit_Address'] = $response['credit_Address'] . " " . trim($bsb_details['address']['line2']);
				$response['credit_StateCode'] = trim($bsb_details['address']['stateCode']);
				// $response['debit_BsbName'] = trim($bsb_details['bsbName']);
				// $response['debit_InstitutionName'] = trim($bsb_details['institutionName']);
				// $response['debit_Address'] = trim($bsb_details['address']['line1']);
				// $response['debit_Address'] = $response['debit_Address'] . " " . trim($bsb_details['address']['line2']);
				// $response['debit_StateCode'] = trim($bsb_details['address']['stateCode']);
			}
		} else {
			$response['credit_status'] = "Credit_NoAction";
		}



		//$GLOBALS['log']->fatal("HOLA Response BSB".json_encode($response));

		return $response;
	}
}
