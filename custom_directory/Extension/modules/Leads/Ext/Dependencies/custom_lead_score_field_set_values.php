<?php

$dependencies['Leads']['custom_lead_score_field_set_values'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Web Quote"), "Hot", $agent_lead_score_c)',
            ),
        ),
    ),
);

$dependencies['Leads']['lead_score_field_set_values_2'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Save for Later"), "Warm", $agent_lead_score_c)',
            ),
        ),
    ),
);

$dependencies['Leads']['lead_score_field_set_values_3'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Web Application"), "Neutral", $agent_lead_score_c)',
            ),
        ),
    ),
);

$dependencies['Leads']['lead_score_field_set_values_4'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Social Media"), "Neutral", $agent_lead_score_c)',
            ),
        ),
    ),
);

$dependencies['Leads']['lead_score_field_set_values_5'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Web Contact Form"), "Warm", $agent_lead_score_c)',
            ),
        ),
    ),
);

$dependencies['Leads']['lead_score_field_set_values_6'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',  // Ensure it always triggers to check the condition
    'triggerFields' => array('lead_source'),
    'onload' => false,
    'actions' => array(
        array(
            'name' => 'SetValue',
            'params' => array(
                'target' => 'agent_lead_score_c',
                'value' => 'ifElse(equal($lead_source, "Conference"), "Warm", $agent_lead_score_c)',
            ),
        ),
    ),
);