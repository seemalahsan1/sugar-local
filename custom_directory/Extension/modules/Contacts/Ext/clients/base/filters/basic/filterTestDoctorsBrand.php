<?php


$viewdefs['Contacts']['base']['filter']['basic']['filters'][] = array(
    'id' => 'filterTestDoctorsBrand',
    'name' => 'All Test Doctors Brand Contacts',
    'filter_definition' => array(
		array(
			'brand_select_c' => array(
				'$in' => array('Test'),
			),
		),
	),
    'editable' => false,
    'is_template' => false,
);