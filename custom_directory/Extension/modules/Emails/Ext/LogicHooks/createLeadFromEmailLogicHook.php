<?php
/**
 * From an Email text create a Record in Custom Module
 */
if (!isset($hook_array)) {
    $hook_array = array();
}

if (!isset($hook_array['before_save'])) {
    $hook_array['before_save'] = array();
}

$hook_array['before_save'][] = array(
    count($hook_array['before_save']),
    'From an Email text create a Record in Custom Module',
    'custom/modules/Emails/createLeadFromEmail.php',
    'createLeadFromEmail',
    'createLeadFromEmailFunc'
);

