<?php

class CustomFromNameApi extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'Brand_name' => array(
                'reqType' => 'GET',
                'path' => array('getFromEmail'),
                //'pathVars' => array('','brand_name'),
                'method' => 'getFromEmail',
                'shortHelp' => 'Retrieves from email address as per configuration parameter',
                'longHelp' => '',
            ),           
        );
    }

    function getFromEmail($api, $args)
    {
        $response = array();
		
		
		
        $sql = "SELECT parameter_value FROM cp_configuration_parameters  WHERE name = 'FromEmailName' limit 1";
		
		//error_log('vikram2 - '.$roleUserSql);
		
		$result = $GLOBALS['db']->query($sql);
       
        $row = $result->fetch_assoc();
		$response = $row['parameter_value'];
        return $response;
    }
	
}