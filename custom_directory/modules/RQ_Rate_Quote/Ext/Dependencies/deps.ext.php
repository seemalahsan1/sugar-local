<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Dependencies/custom_dep.php


$dependencies['RQ_Rate_Quote']['readonly_leads_rq_rate_quote_1_name'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'leads_rq_rate_quote_1_name',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);


$dependencies['RQ_Rate_Quote']['readonly_used_in_multi_quote_template_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'used_in_multi_quote_template_c',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);


$dependencies['RQ_Rate_Quote']['readonly_status_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'status_c',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);


$dependencies['RQ_Rate_Quote']['readonly_email'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'email',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);


$dependencies['RQ_Rate_Quote']['readonly_assigned_user_name'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'assigned_user_name',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);
$dependencies['RQ_Rate_Quote']['readonly_team_name'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true',
    'triggerFields' => array('status_c'),
    'onload' => true,
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            'params' => array(
                'target' => 'team_name',
                'value' => 'equal($status_c,"Invalid")',
            ),
        ),
    ),
);


?>
