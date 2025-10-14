<?php 
class AuthenticationHelperHambs {
	/********* cutom authentication check based on client id and client secret *********/

	public static function check_authentication_based_on_client_id_secret()
	{
		$headers = getallheaders();
		$GLOBALS['log']->fatal("CRMS -headers " . print_r($headers, true));
		$error_msg = "";
		if (empty($headers['client_id'])) {
			$error_msg .= "client_id parameter with value need to be there in Header" . "\n";
		}
		if (empty($headers['client_secret'])) {
			$error_msg .= "client_secret parameter with value need to be there in Header" . "\n";
		}

		$sql = "SELECT * FROM oauth_consumer where name='Website_Integration' and c_key=? and c_secret=? and deleted=0";
		$conn = $GLOBALS['db']->getConnection();
		$stmt = $conn->executeQuery($sql, array($headers['client_id'], $headers['client_secret']));

		if ($stmt->rowCount() <> 1) {
			$error_msg .= "No valid authentication for the API.";
		}

		return $error_msg;
	}

	/********* end of cutom authentication check based on client id and client secret *********/
}