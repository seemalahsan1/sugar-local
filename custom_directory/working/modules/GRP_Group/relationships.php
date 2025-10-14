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
  'grp_group_mem_membership_1' => 
  array (
    'name' => 'grp_group_mem_membership_1',
    'true_relationship_type' => 'one-to-many',
    'from_studio' => true,
    'relationships' => 
    array (
      'grp_group_mem_membership_1' => 
      array (
        'lhs_module' => 'GRP_Group',
        'lhs_table' => 'grp_group',
        'lhs_key' => 'id',
        'rhs_module' => 'mem_Membership',
        'rhs_table' => 'mem_membership',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'grp_group_mem_membership_1_c',
        'join_key_lhs' => 'grp_group_mem_membership_1grp_group_ida',
        'join_key_rhs' => 'grp_group_mem_membership_1mem_membership_idb',
      ),
    ),
    'table' => 'grp_group_mem_membership_1_c',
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
      'grp_group_mem_membership_1grp_group_ida' => 
      array (
        'name' => 'grp_group_mem_membership_1grp_group_ida',
        'type' => 'id',
      ),
      'grp_group_mem_membership_1mem_membership_idb' => 
      array (
        'name' => 'grp_group_mem_membership_1mem_membership_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_grp_group_mem_membership_1_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_grp_group_mem_membership_1_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'grp_group_mem_membership_1grp_group_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_grp_group_mem_membership_1_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'grp_group_mem_membership_1mem_membership_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'grp_group_mem_membership_1_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'grp_group_mem_membership_1mem_membership_idb',
        ),
      ),
    ),
    'lhs_module' => 'GRP_Group',
    'lhs_table' => 'grp_group',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'grp_group_mem_membership_1_c',
    'join_key_lhs' => 'grp_group_mem_membership_1grp_group_ida',
    'join_key_rhs' => 'grp_group_mem_membership_1mem_membership_idb',
    'readonly' => true,
    'relationship_name' => 'grp_group_mem_membership_1',
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'grp_group_leads_1' => 
  array (
    'name' => 'grp_group_leads_1',
    'true_relationship_type' => 'one-to-many',
    'from_studio' => true,
    'relationships' => 
    array (
      'grp_group_leads_1' => 
      array (
        'lhs_module' => 'GRP_Group',
        'lhs_table' => 'grp_group',
        'lhs_key' => 'id',
        'rhs_module' => 'Leads',
        'rhs_table' => 'leads',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'grp_group_leads_1_c',
        'join_key_lhs' => 'grp_group_leads_1grp_group_ida',
        'join_key_rhs' => 'grp_group_leads_1leads_idb',
      ),
    ),
    'table' => 'grp_group_leads_1_c',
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
      'grp_group_leads_1grp_group_ida' => 
      array (
        'name' => 'grp_group_leads_1grp_group_ida',
        'type' => 'id',
      ),
      'grp_group_leads_1leads_idb' => 
      array (
        'name' => 'grp_group_leads_1leads_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_grp_group_leads_1_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_grp_group_leads_1_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'grp_group_leads_1grp_group_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_grp_group_leads_1_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'grp_group_leads_1leads_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'grp_group_leads_1_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'grp_group_leads_1leads_idb',
        ),
      ),
    ),
    'lhs_module' => 'GRP_Group',
    'lhs_table' => 'grp_group',
    'lhs_key' => 'id',
    'rhs_module' => 'Leads',
    'rhs_table' => 'leads',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'grp_group_leads_1_c',
    'join_key_lhs' => 'grp_group_leads_1grp_group_ida',
    'join_key_rhs' => 'grp_group_leads_1leads_idb',
    'readonly' => true,
    'relationship_name' => 'grp_group_leads_1',
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'grp_group_modified_user' => 
  array (
    'name' => 'grp_group_modified_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'GRP_Group',
    'rhs_table' => 'grp_group',
    'rhs_key' => 'modified_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'grp_group_modified_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_created_by' => 
  array (
    'name' => 'grp_group_created_by',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'GRP_Group',
    'rhs_table' => 'grp_group',
    'rhs_key' => 'created_by',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'grp_group_created_by',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_activities' => 
  array (
    'name' => 'grp_group_activities',
    'lhs_module' => 'GRP_Group',
    'lhs_table' => 'grp_group',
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
    'relationship_role_column_value' => 'GRP_Group',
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
    'relationship_name' => 'grp_group_activities',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_following' => 
  array (
    'name' => 'grp_group_following',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'GRP_Group',
    'rhs_table' => 'grp_group',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'subscriptions',
    'join_key_lhs' => 'created_by',
    'join_key_rhs' => 'parent_id',
    'relationship_role_column' => 'parent_type',
    'relationship_role_column_value' => 'GRP_Group',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'grp_group_following',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_favorite' => 
  array (
    'name' => 'grp_group_favorite',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'GRP_Group',
    'rhs_table' => 'grp_group',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'sugarfavorites',
    'join_key_lhs' => 'modified_user_id',
    'join_key_rhs' => 'record_id',
    'relationship_role_column' => 'module',
    'relationship_role_column_value' => 'GRP_Group',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'grp_group_favorite',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_assigned_user' => 
  array (
    'name' => 'grp_group_assigned_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'GRP_Group',
    'rhs_table' => 'grp_group',
    'rhs_key' => 'assigned_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'grp_group_assigned_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'grp_group_rq_rate_quote_1' => 
  array (
    'rhs_label' => 'Rate_Quotes',
    'lhs_label' => 'Groups',
    'rhs_subpanel' => 'default',
    'lhs_module' => 'GRP_Group',
    'rhs_module' => 'RQ_Rate_Quote',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'grp_group_rq_rate_quote_1',
  ),
);