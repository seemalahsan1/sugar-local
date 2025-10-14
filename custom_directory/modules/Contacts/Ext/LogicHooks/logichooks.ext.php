<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/Contacts/Ext/LogicHooks/RelationshipHook.php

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

$hook_array['after_relationship_delete'][] = [
    1,
    'afterRelationshipDelete',
    'modules/Contacts/ContactsHooks.php',
    'ContactsHooks',
    'afterRelationshipDelete',
];

?>
<?php
// Merged from modules/Contacts/Ext/LogicHooks/UpdateMarketoWithChanges.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$hook_array['before_save'][] = array(
    9999,
    'Contact change listener',
    'include/externalAPI/Marketo/LogicHookController.php',
    'LogicHookController',
    'SugarBeanListener',
);
$hook_array['after_delete'][] = array(
    9999,
    'Contact deleted listener',
    'include/externalAPI/Marketo/LogicHookController.php',
    'LogicHookController',
    'SugarBeanListener',
);

$hook_array['before_relationship_delete'][] = array(
    9999,
    'Handle removal of Contacts from an Opportunity',
    'include/externalAPI/Marketo/LogicHookController.php',
    'LogicHookController',
    'DeleteOpportunityPersonRole',
);
?>
<?php
// Merged from modules/Contacts/Ext/LogicHooks/SaveHook.php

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
    'afterSave',
    'modules/Contacts/ContactsHooks.php',
    'ContactsHooks',
    'afterSave',
];

?>
