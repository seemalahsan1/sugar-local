<?php
// WARNING: The contents of this file are auto-generated.


$viewdefs['Campaigns']['base']['filter']['basic']['filters'][] = array(
'id' => 'filterforactivecampigns',
'name' => 'Related Campaigns',
'filter_definition' => 
array(
	
			array('status'  => array
				   (
							'$in' => array('Active'),
				   ),
			),
			array('actual_end_date_c'  => array
				   (
							'$gt' => '',
				   ),
			)
			
			
		
),
'editable' => true,
'is_template' => true,);





