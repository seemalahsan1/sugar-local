<?php


$viewdefs['Leads']['base']['filter']['basic']['filters'][] = array(
    'id' => 'filterDoctorsBrandLeads',
    'name' => 'All Doctors Brand Leads',
    'filter_definition' => array(
		array(
			'brand_select_c' => array(
				'$in' => array('Main'),
			),
		),
	),
    'editable' => false,
    'is_template' => false,
);