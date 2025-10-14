<?php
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