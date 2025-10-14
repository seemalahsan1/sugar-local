<?php
// WARNING: The contents of this file are auto-generated.




$viewdefs['Emails']['base']['filter']['basic']['filters'][]= array(
    'id'                => 'filter_emails_not_assigned',
    'name'              => 'Emails Not Assigned',
    'filter_definition' => array(
      
		array(
			'assigned_user_id' => "d9dd588c-11a2-11ea-9e3e-782bcb2d6ea1" 	
		),
       
    ),
    'editable' => false,
	'is_template' => false
);






$viewdefs['Emails']['base']['filter']['basic']['filters'][]= array(
    'id'                => 'filter_my_unread_emails',
    'name'              => 'My Unread Emails',
    'filter_definition' => array(
        array(
            '$owner' => '',
        ),
		array(
			'type' => "inbound" 	
		),
        array(
			'have_read_c' => false 	
		),
    ),
    'editable' => false,
	'is_template' => false
);


