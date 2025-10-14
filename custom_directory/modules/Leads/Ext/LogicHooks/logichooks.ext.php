<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/LogicHooks/include_middle_name.php


    $hook_array['process_record'][] = Array(
        1,
        'process_record example',
        'custom/modules/Leads/ProcessLeadRecord.php',
        'ProcessLeadRecord',
        'processLeadRecord'
    );


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/LogicHooks/leadHook.php

/*
 *CASE 36521: Rebate income threshold is displaying incorrectly
 */
if (!isset($hook_array)) {
    $hook_array = array();
}


if (!isset($hook_array['after_save'])) {
    $hook_array['after_save'] = array();
}

$hook_array['after_save'][] = array(
    count($hook_array['after_save']),
    'Update Rebate Text Field',
    'custom/modules/Leads/Create_Update_Membership_Record.php',
    'Create_Update_Membership_Record',
    'after_save_method'
);
?>
<?php
// Merged from modules/Leads/Ext/LogicHooks/UpdateMarketoWithChanges.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$hook_array['before_save'][] = array(
    9999,
    'Lead change listener',
    'include/externalAPI/Marketo/LogicHookController.php',
    'LogicHookController',
    'SugarBeanListener',
);
$hook_array['after_delete'][] = array(
    9999,
    'Lead deleted listener',
    'include/externalAPI/Marketo/LogicHookController.php',
    'LogicHookController',
    'SugarBeanListener',
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/LogicHooks/change_assignee_of_re_cy_lead.php

/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */

if (!isset($hook_array)) {
    $hook_array = array();
}

if (!isset($hook_array['before_save'])) {
    $hook_array['before_save'] = array();
}
$hook_array['before_save'][] = array(
    1,
    'before_save example',
    'custom/modules/Leads/ChangeAssignee.php',
    'ChangeAssignee',
    'DoChangeAssignee'
);
?>
