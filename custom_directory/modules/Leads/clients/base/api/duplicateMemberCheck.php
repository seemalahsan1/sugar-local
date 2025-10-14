<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class duplicateMemberCheck extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            //GET
            'MyGetEndpoint' => array(
                //request type
               // 'reqType' => 'GET',

			    'reqType' => 'POST',
                //endpoint path
                'path' => array('Leads', 'duplicateMemberCheck'),

                //endpoint variables
                //'pathVars' => array(),
			

                //method to call
                'method' => 'duplicateMemberCheckFunc',

                //short help string to be displayed in the help documentation
                'shortHelp' => 'get Duplicate Url check',
            ),
        );
    }
 //function to make cURL request
  
    /**
     * Method to be used for my MyEndpoint/GetExample endpoint
     */
	public function duplicateMemberCheckFunc($api, $args)
	{	 
				global $db;
				
				$lead_id=$args['lead_id'];
				$contact_id="";
				if(isset($args['contact_id']))
				{
					$contact_id=$args['contact_id'];
				}
				
				$temp_query="";
				
				
					$sql="
							select D.first_name, D.last_name, B.relationship_code_c from leads A, contacts_cstm B, leads_contacts_1_c C, contacts D
							where
							B.id_c=D.id 
							and 
							A.id=C.leads_contacts_1leads_ida 
							and 
							C.leads_contacts_1contacts_idb = B.id_c 
							and 
							A.deleted=0 
							and
							C.deleted=0 
							and
							D.deleted=0 
							and
							B.relationship_code_c='Membr' 
							and 
							A.id='" . $lead_id ."' 
							and
							D.id <> '" . $contact_id."'
							limit 1";			
					
					////$GLOBALS['log']->fatal("In api of duplicate check for Vin or Reg " . $sql);
					$result = $db->query($sql);	
					
					if(isset($result))
					{
						$row=$result->fetch_assoc();
						if($row['relationship_code_c']=="")
						{  
							
							$response['status']="ok";	
						}
						else
						{
							$response['status']="notok";	 
							$temp_user_name;
							if($row['first_name']=="")
							{
								$temp_user_name=$row['last_name'];	 
							}
							else
							{
								$temp_user_name=$row['first_name'] . " " . $row['last_name'];	 	
								
							}
							$response['msg'] = "There is already one Membership Person: " . $temp_user_name . " who has Member as Relationship Code";
							
							
						}
					}
											
					else
					{
						
						$response['status']="ok";	
					}
					
					
					return $response;
        
    }

}