<?php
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