<?php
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
$relationships = array (
  'mem_membership_leads' => 
  array (
    'lhs_module' => 'mem_Membership',
    'rhs_module' => 'Leads',
    'relationship_type' => 'one-to-one',
    'readonly' => false,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
    'relationship_name' => 'mem_membership_leads',
  ),
  'mem_membership_contacts' => 
  array (
    'rhs_label' => 'Membership Persons',
    'lhs_label' => 'Memberships',
    'rhs_subpanel' => 'default',
    'lhs_module' => 'mem_Membership',
    'rhs_module' => 'Contacts',
    'relationship_type' => 'one-to-many',
    'readonly' => false,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
    'relationship_name' => 'mem_membership_contacts',
  ),
);