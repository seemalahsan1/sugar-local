<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/Emails/Ext/LogicHooks/logic_hooks.php

/*
 * Your installation or use of this SugarCRM file is subject to the applicable
 * terms available at
 * http://support.sugarcrm.com/Resources/Master_Subscription_Agreements/.
 * If you do not agree to all of the applicable terms or do not have the
 * authority to bind the entity as an authorized representative, then do not
 * install or use this SugarCRM file.
 *
 * Copyright (C) SugarCRM Inc. All rights reserved.
 */

$hook_array['after_relationship_add'][] = array(
    1,
    'update_attachment_visibility',
    SugarAutoLoader::requireWithCustom('modules/Emails/EmailsHookHandler.php'),
    SugarAutoLoader::customClass('EmailsHookHandler'),
    'updateAttachmentVisibility',
);

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/LogicHooks/emailParentLink.php


$hook_array['before_save'][] = Array(
    1,
    'Set relation to parent based on email subject',
    'custom/modules/Emails/EmailParentLink.php',
    'EmailParentLink',
    'linkEmailToParent'
);

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/LogicHooks/createLeadFromEmailLogicHook.php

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


?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/LogicHooks/updateSoldByforMAFLink.php


$hook_array['after_save'][] = Array(
    1,
    'Update Sold By in Lead for MAF Save for Later Link email',
    'custom/modules/Emails/updateSoldByforMAFLink.php',
    'updateSoldByforMAFLink',
    'updateSoldBy'
);
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/LogicHooks/updateSoldBy.php


$hook_array['after_save'][] = Array(
    1,
    'Update Sold By in Lead for a specific email',
    'custom/modules/Emails/UpdateSoldByInLead.php',
    'UpdateSoldByInLead',
    'updateSoldBy'
);

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/LogicHooks/updateAgentLeadScore.php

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
    'Form lead bean copy agent lead score',
    'custom/modules/Emails/UpdateAgentLeadScore.php',
    'UpdateAgentLeadScore',
    'updateAgentLeadScoreFunc'
);

?>
