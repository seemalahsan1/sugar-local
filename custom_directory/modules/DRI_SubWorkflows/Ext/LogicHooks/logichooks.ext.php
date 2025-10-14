<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/DRI_SubWorkflows/Ext/LogicHooks/start_next_jrny_hook.php


$hook_array['after_save'][] = array (
    50,
    'DRI_SubWorkflows_Stage_StageHooks::startNextJourneyOnStageComplete',
    'modules/DRI_SubWorkflows/StageHooks.php',
    'DRI_SubWorkflows_Stage_StageHooks',
    'startNextJourneyOnStageComplete'
);

?>
<?php
// Merged from modules/DRI_SubWorkflows/Ext/LogicHooks/license_check.php


$hook_array['before_retrieve'][] = array (
    1,
    'DRI_Workflows\ConnectorHelper::checkLicense',
    'modules/DRI_Workflows/ConnectorHelper.php',
    'DRI_Workflows\ConnectorHelper',
    'checkLicenseBeanHook'
);

$hook_array['before_save'][] = array (
    1,
    'DRI_Workflows\ConnectorHelper::checkLicense',
    'modules/DRI_Workflows/ConnectorHelper.php',
    'DRI_Workflows\ConnectorHelper',
    'checkLicenseBeanHook'
);

$hook_array['before_delete'][] = array (
    1,
    'DRI_Workflows\ConnectorHelper::checkLicense',
    'modules/DRI_Workflows/ConnectorHelper.php',
    'DRI_Workflows\ConnectorHelper',
    'checkLicenseBeanHook'
);

?>
<?php
// Merged from modules/DRI_SubWorkflows/Ext/LogicHooks/logic_hooks.php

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

$hook_array['after_save'][] = [
    1,
    'Sugarcrm\Sugarcrm\CustomerJourney\Bean\Stage\StageHooks::afterSave',
    null,
    \Sugarcrm\Sugarcrm\CustomerJourney\Bean\Stage\StageHooks::class,
    'afterSave',
];

?>
