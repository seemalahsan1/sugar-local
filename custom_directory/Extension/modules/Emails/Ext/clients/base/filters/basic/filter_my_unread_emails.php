<?php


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


