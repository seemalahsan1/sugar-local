<?php


$viewdefs['EmailTemplates']['base']['filter']['basic']['filters'][] = array(
	'id' => 'YDR2',
	'name' => 'YDR2 Brand EmailTemplates',
	'filter_definition' => array(
		array(
			'brand_c' => array(
				'$in' => array('YDR2'),
			),
		),
	),
	'editable' => false,
	'is_template' => false,
);
