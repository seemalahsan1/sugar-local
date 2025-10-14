<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class duplicateLeadCheck extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
                'reqType' => 'GET',

                //endpoint path
                'path' => array('Leads', 'duplicateLeadCheck'),

                //endpoint variables
                'pathVars' => array('','','leadid'),
				
				//'jsonParams' => array('filter'),
                //method to call
                'method' => 'duplicateLeadCheckFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'duplicateLeadCheck',
            ),
        );
    }

	public function duplicateLeadCheckFunc($api, $args)
	{
	    global $db;
	    $GLOBALS['log']->fatal("global is " . json_encode($args));

	    $lead_id = $args['leadid'];
	    $email = $args['email'];
	    $mobile = $args['mobile'];
	    $first_name = $args['first_name'];
	    $last_name = $args['last_name'];

	    if ($first_name == 'undefined') {
	        $first_name = '';
	    }
	    if ($mobile == 'undefined') {
	        $mobile = '';
	    }
	    if ($last_name == 'undefined') {
	        $last_name = '';
	    }

	    $response['status'] = "OK";

	    if ($email == '' && $mobile == '' && $first_name == '' && $last_name == '') {
	        return $response;
	    }

	    $query = 'SELECT A.id, C.email_address, A.phone_mobile, E.mem_membership_contactsmem_membership_ida, A.first_name, A.last_name, F.leads_contacts_1leads_ida  
          FROM contacts A
          LEFT OUTER JOIN email_addr_bean_rel B ON A.id = B.bean_id AND B.bean_module = "Contacts" AND B.primary_address = 1 AND B.deleted = 0
          LEFT OUTER JOIN email_addresses C ON B.email_address_id = C.id AND C.deleted = 0
          LEFT OUTER JOIN mem_membership_contacts_c E ON E.mem_membership_contactscontacts_idb = A.id AND E.deleted = 0
          LEFT OUTER JOIN leads_contacts_1_c F ON F.leads_contacts_1contacts_idb = A.id AND F.deleted = 0
          WHERE A.deleted = 0
          AND (C.email_address = "' . $email . '"
          OR A.phone_mobile = "' . $mobile . '"
          OR (A.first_name = "' . $first_name . '" AND A.last_name = "' . $last_name . '"))
          AND F.leads_contacts_1leads_ida <> "' . $lead_id . '"
          ORDER BY date_entered
          LIMIT 1';
	     $GLOBALS['log']->fatal("QUERY IS " ,$query);
	    // Execute the query
	    $result = $GLOBALS['db']->query($query);

	    // Check for query execution errors
	    if (!$result) {
	        $GLOBALS['log']->fatal("Query failed: " . $query);
	        $response['status'] = "ERROR";
	        $response['msg'] = "Database query failed.";
	        return $response;
	    }

	    // Check if the result contains rows
	    if ($result && $result->num_rows > 0) {
	        $response['status'] = "ERROR";
	        $row = $result->fetch_assoc(); // Fetch the row

	        // Check membership status and provide message accordingly
	        if ($row['mem_membership_contactsmem_membership_ida'] == null || $row['mem_membership_contactsmem_membership_ida'] == '') {
	            $response['msg'] = "Already a lead <a href='#Leads/" . $row['leads_contacts_1leads_ida'] . "'>" . $row['first_name'] . " " . $row['last_name'] . "</a> exists with provided Email or Mobile or Name.";
	        } else {
	            $response['msg'] = "Already a Member <a href='#Contacts/" . $row['id'] . "'>" . $row['first_name'] . " " . $row['last_name'] . "</a> exists with provided Email or Mobile or Name.";
	        }
	    }

	    return $response;
	}

				



}