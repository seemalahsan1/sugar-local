<?php


$viewdefs['EmailTemplates']['base']['filter']['basic']['filters'][] = array(
	'id' => 'REHC',
	'name' => 'Ramsay Brand EmailTemplates',
	'filter_definition' => array(
		array(
			'brand_c' => array(
				'$in' => array('REHC'),
			),
		),
	),
	'editable' => false,
	'is_template' => false,
);
