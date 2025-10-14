<?php

class CustomBrandNameApi extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'Brand_name' => array(
                'reqType' => 'GET',
                'path' => array('getBrandFrom','?'),
                'pathVars' => array('','brand_name'),
                'method' => 'getBrand',
                'shortHelp' => 'Retrieves the users grouped by roles and teams',
                'longHelp' => '',
            ),           
        );
    }

    function getBrand($api, $args)
    {
        $response = array();
        
		
		$brand_name = $args['brand_name'];
		
        $brandUserSql = "SELECT email_from_name_c FROM br_brand_cstm  WHERE brand_c = '$brand_name'";		
		
		$brandUserQuery = $GLOBALS['db']->query($brandUserSql);
       
        $row = $GLOBALS['db']->fetchByAssoc($brandUserQuery);
		$brand_name_email = $row['email_from_name_c'];
		
		$outboundEmailUserSql = "SELECT id FROM outbound_email  WHERE name = '$brand_name_email'";		
		
		$outboundEmailUserQuery = $GLOBALS['db']->query($outboundEmailUserSql);
       
        $row = $GLOBALS['db']->fetchByAssoc($outboundEmailUserQuery);
		$response = $row['id'];
        return $response;
    }
	
}