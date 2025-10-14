<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Dependencies/set_status_readonly.php

    $dependencies['Leads']['Leads_Status_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('status'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'status',
                    //'value' => 'equal($status, "ConvertedToMembership")', //Formula
                    'value' => 'and(equal($status, "ConvertedToMembership"), not(hasRole(createList("Sales Manager"))))'
                ),
            ),
        ),
    );
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Dependencies/set_brand_dependent_readonly.php



//$dependencies['Leads']['Leads_Brand_Readonly'] = array(
//    'hooks' => array("edit"),
//    //Trigger formula for the dependency. Defaults to 'true'.
//    'triggerFields' => array('brand_select_c'),
//    'onload' => true,
//    //Actions is a list of actions to fire when the trigger is true
//    'actions' => array(
//        array(
//            'name' => 'ReadOnly', //Action type
//            //The parameters passed in depend on the action type
//            'params' => array(
//                'target' => 'brand_select_c',
//                'value' => 'not(equal($badge_brand_c, ""))', //Formula
//            ),
//        ),
//    ),
//);

$dependencies['Leads']['Freq_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('frequency_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'frequency_c',
                'value' => 'not(equal($brand_select_c, ""))', //Formula
            ),
        ),
    ),
);

$dependencies['Leads']['Anc_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('ancillary_setcode_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'ancillary_setcode_c',
                'value' => 'not(equal($brand_select_c, ""))', //Formula
            ),
        ),
    ),
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Dependencies/set_sold_by_readonly.php

$dependencies['Leads']['Sold_By_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('status'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'sold_by_c',
                //'value' => 'equal($status, "ConvertedToMembership")', //Formula
                'value' => 'and(equal($status, "ConvertedToMembership"), not(hasRole(createList("Sales Manager"))))'
            ),
        ),
    ),
);

?>
<?php
// Merged from modules/Leads/Ext/Dependencies/marketo_read_only.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$dependencies['Leads']['readonly_mrkto2_inferred_country_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_inferred_country_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_inferred_country_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mrkto2_anonymousip_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_anonymousip_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_anonymousip_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mrkto2_inferred_company_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_inferred_company_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_inferred_company_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mrkto2_unsubscribed_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_unsubscribed_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_unsubscribed_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mrkto2_unsubscribed_date_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_unsubscribed_date_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_unsubscribed_date_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mrkto2_invalid_email_date_c'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_invalid_email_date_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mrkto2_invalid_email_date_c',
                'value' => 'true',
            ),
        ),
    ),
);

$dependencies['Leads']['readonly_mkto_id'] = array(
    'hooks' => array("edit"),
    'trigger' => 'true', //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mkto_id'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mkto_id',
                'value' => 'true',
            ),
        ),
    ),
);
?>
<?php
// Merged from modules/Leads/Ext/Dependencies/mkto_sync.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$dependencies['Leads']['readonly_mkto_sync'] = array(
    'hooks' => array("edit"),
    'trigger' => 'or(not(equal($mkto_id, "")),not(equal($contact_id, "")))',
    //Optional, the trigger for the dependency. Defaults to 'true'.
    'triggerFields' => array('mkto_id', 'contact_id'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly',
            //The parameters passed in will depend on the action type set in 'name'
            'params' => array(
                'target' => 'mkto_sync',
                'value' => 'true',
            ),
        ),
    ),
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Dependencies/custom_lead_score_field_set_values.php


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
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Dependencies/set_status_dont_disturb.php

/**
 * SR-40517 : Marketo-Sugar Integration: Sync Unsubscribe to "Do Not Disturb" status in Sugar
 */
/*
$dependencies['Leads']['set_status_dont_disturb'] = array(
    'hooks' => array("all"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_unsubscribed_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'SetValue', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'status',
                'value' => 'ifElse(and(equal($mrkto2_unsubscribed_c, "true"),not(isInList($status,createList("New","Recycled") ))), "DNC", $status)'
            ),
        ),
    ),
);*/
?>
