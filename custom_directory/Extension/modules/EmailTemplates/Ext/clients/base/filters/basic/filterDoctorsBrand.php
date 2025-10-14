<?php


$viewdefs['EmailTemplates']['base']['filter']['basic']['filters'][] = array(
    'id' => 'Main',
    'name' => 'All Doctors Brand EmailTemplates',
    'filter_definition' => array(
		array(
			'brand_c' => array(
				'$in' => array('Main'),
			),
		),
	),
    'editable' => false,
    'is_template' => false,
);