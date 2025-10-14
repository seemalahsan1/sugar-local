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
  'leads_rq_rate_quote_1' => 
  array (
    'name' => 'leads_rq_rate_quote_1',
    'true_relationship_type' => 'one-to-many',
    'from_studio' => true,
    'relationships' => 
    array (
      'leads_rq_rate_quote_1' => 
      array (
        'lhs_module' => 'Leads',
        'lhs_table' => 'leads',
        'lhs_key' => 'id',
        'rhs_module' => 'RQ_Rate_Quote',
        'rhs_table' => 'rq_rate_quote',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'leads_rq_rate_quote_1_c',
        'join_key_lhs' => 'leads_rq_rate_quote_1leads_ida',
        'join_key_rhs' => 'leads_rq_rate_quote_1rq_rate_quote_idb',
      ),
    ),
    'table' => 'leads_rq_rate_quote_1_c',
    'fields' => 
    array (
      'id' => 
      array (
        'name' => 'id',
        'type' => 'id',
      ),
      'date_modified' => 
      array (
        'name' => 'date_modified',
        'type' => 'datetime',
      ),
      'deleted' => 
      array (
        'name' => 'deleted',
        'type' => 'bool',
        'default' => 0,
      ),
      'leads_rq_rate_quote_1leads_ida' => 
      array (
        'name' => 'leads_rq_rate_quote_1leads_ida',
        'type' => 'id',
      ),
      'leads_rq_rate_quote_1rq_rate_quote_idb' => 
      array (
        'name' => 'leads_rq_rate_quote_1rq_rate_quote_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_leads_rq_rate_quote_1_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_leads_rq_rate_quote_1_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'leads_rq_rate_quote_1leads_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_leads_rq_rate_quote_1_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'leads_rq_rate_quote_1rq_rate_quote_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'leads_rq_rate_quote_1_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'leads_rq_rate_quote_1rq_rate_quote_idb',
        ),
      ),
    ),
    'lhs_module' => 'Leads',
    'lhs_table' => 'leads',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'leads_rq_rate_quote_1_c',
    'join_key_lhs' => 'leads_rq_rate_quote_1leads_ida',
    'join_key_rhs' => 'leads_rq_rate_quote_1rq_rate_quote_idb',
    'readonly' => true,
    'relationship_name' => 'leads_rq_rate_quote_1',
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'rq_rate_quote_modified_user' => 
  array (
    'name' => 'rq_rate_quote_modified_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'modified_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_modified_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_created_by' => 
  array (
    'name' => 'rq_rate_quote_created_by',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'created_by',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_created_by',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_activities' => 
  array (
    'name' => 'rq_rate_quote_activities',
    'lhs_module' => 'RQ_Rate_Quote',
    'lhs_table' => 'rq_rate_quote',
    'lhs_key' => 'id',
    'rhs_module' => 'Activities',
    'rhs_table' => 'activities',
    'rhs_key' => 'id',
    'rhs_vname' => 'LBL_ACTIVITY_STREAM',
    'relationship_type' => 'many-to-many',
    'join_table' => 'activities_users',
    'join_key_lhs' => 'parent_id',
    'join_key_rhs' => 'activity_id',
    'relationship_role_column' => 'parent_type',
    'relationship_role_column_value' => 'RQ_Rate_Quote',
    'fields' => 
    array (
      'id' => 
      array (
        'name' => 'id',
        'type' => 'id',
        'len' => 36,
        'required' => true,
      ),
      'activity_id' => 
      array (
        'name' => 'activity_id',
        'type' => 'id',
        'len' => 36,
        'required' => true,
      ),
      'parent_type' => 
      array (
        'name' => 'parent_type',
        'type' => 'varchar',
        'len' => 100,
      ),
      'parent_id' => 
      array (
        'name' => 'parent_id',
        'type' => 'id',
        'len' => 36,
      ),
      'fields' => 
      array (
        'name' => 'fields',
        'type' => 'json',
        'dbType' => 'longtext',
        'required' => true,
      ),
      'date_modified' => 
      array (
        'name' => 'date_modified',
        'type' => 'datetime',
      ),
      'deleted' => 
      array (
        'name' => 'deleted',
        'vname' => 'LBL_DELETED',
        'type' => 'bool',
        'default' => '0',
      ),
    ),
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_activities',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_following' => 
  array (
    'name' => 'rq_rate_quote_following',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'subscriptions',
    'join_key_lhs' => 'created_by',
    'join_key_rhs' => 'parent_id',
    'relationship_role_column' => 'parent_type',
    'relationship_role_column_value' => 'RQ_Rate_Quote',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_following',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_favorite' => 
  array (
    'name' => 'rq_rate_quote_favorite',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'sugarfavorites',
    'join_key_lhs' => 'modified_user_id',
    'join_key_rhs' => 'record_id',
    'relationship_role_column' => 'module',
    'relationship_role_column_value' => 'RQ_Rate_Quote',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_favorite',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_assigned_user' => 
  array (
    'name' => 'rq_rate_quote_assigned_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'RQ_Rate_Quote',
    'rhs_table' => 'rq_rate_quote',
    'rhs_key' => 'assigned_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'rq_rate_quote_assigned_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'rq_rate_quote_activities_1_calls' => 
  array (
    'rhs_label' => 'Activities',
    'lhs_label' => 'Rate_Quotes',
    'rhs_subpanel' => 'Default',
    'lhs_module' => 'RQ_Rate_Quote',
    'rhs_module' => 'Calls',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => true,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'rq_rate_quote_activities_1_calls',
  ),
  'rq_rate_quote_activities_1_meetings' => 
  array (
    'rhs_label' => 'Activities',
    'lhs_label' => 'Rate_Quotes',
    'rhs_subpanel' => 'Default',
    'lhs_module' => 'RQ_Rate_Quote',
    'rhs_module' => 'Meetings',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => true,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'rq_rate_quote_activities_1_meetings',
  ),
  'rq_rate_quote_activities_1_notes' => 
  array (
    'rhs_label' => 'Activities',
    'lhs_label' => 'Rate_Quotes',
    'rhs_subpanel' => 'Default',
    'lhs_module' => 'RQ_Rate_Quote',
    'rhs_module' => 'Notes',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => true,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'rq_rate_quote_activities_1_notes',
  ),
  'rq_rate_quote_activities_1_tasks' => 
  array (
    'rhs_label' => 'Activities',
    'lhs_label' => 'Rate_Quotes',
    'rhs_subpanel' => 'Default',
    'lhs_module' => 'RQ_Rate_Quote',
    'rhs_module' => 'Tasks',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => true,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'rq_rate_quote_activities_1_tasks',
  ),
  'rq_rate_quote_activities_1_emails' => 
  array (
    'rhs_label' => 'Activities',
    'lhs_label' => 'Rate_Quotes',
    'rhs_subpanel' => 'Default',
    'lhs_module' => 'RQ_Rate_Quote',
    'rhs_module' => 'Emails',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => true,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'rq_rate_quote_activities_1_emails',
  ),
);