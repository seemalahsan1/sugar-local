<?php


$viewdefs['EmailTemplates']['base']['filter']['basic']['filters'][] = array(
	'id' => 'LEC',
	'name' => 'LEC Brand EmailTemplates',
	'filter_definition' => array(
		array(
			'brand_c' => array(
				'$in' => array('LEC'),
			),
		),
	),
	'editable' => false,
	'is_template' => false,
);
