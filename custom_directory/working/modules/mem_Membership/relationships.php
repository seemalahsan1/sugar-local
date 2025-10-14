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
  'mem_membership_contacts' => 
  array (
    'name' => 'mem_membership_contacts',
    'true_relationship_type' => 'one-to-many',
    'relationships' => 
    array (
      'mem_membership_contacts' => 
      array (
        'lhs_module' => 'mem_Membership',
        'lhs_table' => 'mem_membership',
        'lhs_key' => 'id',
        'rhs_module' => 'Contacts',
        'rhs_table' => 'contacts',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'mem_membership_contacts_c',
        'join_key_lhs' => 'mem_membership_contactsmem_membership_ida',
        'join_key_rhs' => 'mem_membership_contactscontacts_idb',
      ),
    ),
    'table' => 'mem_membership_contacts_c',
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
      'mem_membership_contactsmem_membership_ida' => 
      array (
        'name' => 'mem_membership_contactsmem_membership_ida',
        'type' => 'id',
      ),
      'mem_membership_contactscontacts_idb' => 
      array (
        'name' => 'mem_membership_contactscontacts_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_mem_membership_contacts_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_mem_membership_contacts_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_membership_contactsmem_membership_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_mem_membership_contacts_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_membership_contactscontacts_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'mem_membership_contacts_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'mem_membership_contactscontacts_idb',
        ),
      ),
    ),
    'lhs_module' => 'mem_Membership',
    'lhs_table' => 'mem_membership',
    'lhs_key' => 'id',
    'rhs_module' => 'Contacts',
    'rhs_table' => 'contacts',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'mem_membership_contacts_c',
    'join_key_lhs' => 'mem_membership_contactsmem_membership_ida',
    'join_key_rhs' => 'mem_membership_contactscontacts_idb',
    'readonly' => true,
    'relationship_name' => 'mem_membership_contacts',
    'rhs_subpanel' => 'ForMem_membershipMem_membership_contacts',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'from_studio' => false,
  ),
  'mem_membership_cp_communicationpreference_1' => 
  array (
    'name' => 'mem_membership_cp_communicationpreference_1',
    'true_relationship_type' => 'one-to-many',
    'from_studio' => true,
    'relationships' => 
    array (
      'mem_membership_cp_communicationpreference_1' => 
      array (
        'lhs_module' => 'mem_Membership',
        'lhs_table' => 'mem_membership',
        'lhs_key' => 'id',
        'rhs_module' => 'CP_CommunicationPreference',
        'rhs_table' => 'cp_communicationpreference',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'mem_membership_cp_communicationpreference_1_c',
        'join_key_lhs' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
        'join_key_rhs' => 'mem_member8be8ference_idb',
      ),
    ),
    'table' => 'mem_membership_cp_communicationpreference_1_c',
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
      'mem_membership_cp_communicationpreference_1mem_membership_ida' => 
      array (
        'name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
        'type' => 'id',
      ),
      'mem_member8be8ference_idb' => 
      array (
        'name' => 'mem_member8be8ference_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_mem_membership_cp_communicationpreference_1_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_mem_membership_cp_communicationpreference_1_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_mem_membership_cp_communicationpreference_1_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_member8be8ference_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'mem_membership_cp_communicationpreference_1_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'mem_member8be8ference_idb',
        ),
      ),
    ),
    'lhs_module' => 'mem_Membership',
    'lhs_table' => 'mem_membership',
    'lhs_key' => 'id',
    'rhs_module' => 'CP_CommunicationPreference',
    'rhs_table' => 'cp_communicationpreference',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'mem_membership_cp_communicationpreference_1_c',
    'join_key_lhs' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
    'join_key_rhs' => 'mem_member8be8ference_idb',
    'readonly' => true,
    'relationship_name' => 'mem_membership_cp_communicationpreference_1',
    'rhs_subpanel' => 'default',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'rc_rate_code_mem_membership_1' => 
  array (
    'name' => 'rc_rate_code_mem_membership_1',
    'true_relationship_type' => 'one-to-many',
    'from_studio' => true,
    'relationships' => 
    array (
      'rc_rate_code_mem_membership_1' => 
      array (
        'lhs_module' => 'RC_Rate_Code',
        'lhs_table' => 'rc_rate_code',
        'lhs_key' => 'id',
        'rhs_module' => 'mem_Membership',
        'rhs_table' => 'mem_membership',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'rc_rate_code_mem_membership_1_c',
        'join_key_lhs' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
        'join_key_rhs' => 'rc_rate_code_mem_membership_1mem_membership_idb',
      ),
    ),
    'table' => 'rc_rate_code_mem_membership_1_c',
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
      'rc_rate_code_mem_membership_1rc_rate_code_ida' => 
      array (
        'name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
        'type' => 'id',
      ),
      'rc_rate_code_mem_membership_1mem_membership_idb' => 
      array (
        'name' => 'rc_rate_code_mem_membership_1mem_membership_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_rc_rate_code_mem_membership_1_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_rc_rate_code_mem_membership_1_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_rc_rate_code_mem_membership_1_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'rc_rate_code_mem_membership_1mem_membership_idb',
          1 => 'deleted',
        ),
      ),
      3 => 
      array (
        'name' => 'rc_rate_code_mem_membership_1_alt',
        'type' => 'alternate_key',
        'fields' => 
        array (
          0 => 'rc_rate_code_mem_membership_1mem_membership_idb',
        ),
      ),
    ),
    'lhs_module' => 'RC_Rate_Code',
    'lhs_table' => 'rc_rate_code',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-many',
    'join_table' => 'rc_rate_code_mem_membership_1_c',
    'join_key_lhs' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
    'join_key_rhs' => 'rc_rate_code_mem_membership_1mem_membership_idb',
    'readonly' => true,
    'relationship_name' => 'rc_rate_code_mem_membership_1',
    'rhs_subpanel' => 'ForRc_rate_codeRc_rate_code_mem_membership_1',
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
  ),
  'mem_membership_leads' => 
  array (
    'name' => 'mem_membership_leads',
    'true_relationship_type' => 'one-to-one',
    'relationships' => 
    array (
      'mem_membership_leads' => 
      array (
        'lhs_module' => 'mem_Membership',
        'lhs_table' => 'mem_membership',
        'lhs_key' => 'id',
        'rhs_module' => 'Leads',
        'rhs_table' => 'leads',
        'rhs_key' => 'id',
        'relationship_type' => 'many-to-many',
        'join_table' => 'mem_membership_leads_c',
        'join_key_lhs' => 'mem_membership_leadsmem_membership_ida',
        'join_key_rhs' => 'mem_membership_leadsleads_idb',
      ),
    ),
    'table' => 'mem_membership_leads_c',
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
      'mem_membership_leadsmem_membership_ida' => 
      array (
        'name' => 'mem_membership_leadsmem_membership_ida',
        'type' => 'id',
      ),
      'mem_membership_leadsleads_idb' => 
      array (
        'name' => 'mem_membership_leadsleads_idb',
        'type' => 'id',
      ),
    ),
    'indices' => 
    array (
      0 => 
      array (
        'name' => 'idx_mem_membership_leads_pk',
        'type' => 'primary',
        'fields' => 
        array (
          0 => 'id',
        ),
      ),
      1 => 
      array (
        'name' => 'idx_mem_membership_leads_ida1_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_membership_leadsmem_membership_ida',
          1 => 'deleted',
        ),
      ),
      2 => 
      array (
        'name' => 'idx_mem_membership_leads_idb2_deleted',
        'type' => 'index',
        'fields' => 
        array (
          0 => 'mem_membership_leadsleads_idb',
          1 => 'deleted',
        ),
      ),
    ),
    'lhs_module' => 'mem_Membership',
    'lhs_table' => 'mem_membership',
    'lhs_key' => 'id',
    'rhs_module' => 'Leads',
    'rhs_table' => 'leads',
    'rhs_key' => 'id',
    'relationship_type' => 'one-to-one',
    'join_table' => 'mem_membership_leads_c',
    'join_key_lhs' => 'mem_membership_leadsmem_membership_ida',
    'join_key_rhs' => 'mem_membership_leadsleads_idb',
    'readonly' => true,
    'relationship_name' => 'mem_membership_leads',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'is_custom' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'from_studio' => false,
  ),
  'mem_membership_modified_user' => 
  array (
    'name' => 'mem_membership_modified_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'modified_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'mem_membership_modified_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_created_by' => 
  array (
    'name' => 'mem_membership_created_by',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'created_by',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'mem_membership_created_by',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_activities' => 
  array (
    'name' => 'mem_membership_activities',
    'lhs_module' => 'mem_Membership',
    'lhs_table' => 'mem_membership',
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
    'relationship_role_column_value' => 'mem_Membership',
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
    'relationship_name' => 'mem_membership_activities',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_following' => 
  array (
    'name' => 'mem_membership_following',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'subscriptions',
    'join_key_lhs' => 'created_by',
    'join_key_rhs' => 'parent_id',
    'relationship_role_column' => 'parent_type',
    'relationship_role_column_value' => 'mem_Membership',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'mem_membership_following',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_favorite' => 
  array (
    'name' => 'mem_membership_favorite',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'id',
    'relationship_type' => 'many-to-many',
    'join_table' => 'sugarfavorites',
    'join_key_lhs' => 'modified_user_id',
    'join_key_rhs' => 'record_id',
    'relationship_role_column' => 'module',
    'relationship_role_column_value' => 'mem_Membership',
    'user_field' => 'created_by',
    'readonly' => true,
    'relationship_name' => 'mem_membership_favorite',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_assigned_user' => 
  array (
    'name' => 'mem_membership_assigned_user',
    'lhs_module' => 'Users',
    'lhs_table' => 'users',
    'lhs_key' => 'id',
    'rhs_module' => 'mem_Membership',
    'rhs_table' => 'mem_membership',
    'rhs_key' => 'assigned_user_id',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'relationship_name' => 'mem_membership_assigned_user',
    'rhs_subpanel' => NULL,
    'lhs_subpanel' => NULL,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => false,
  ),
  'mem_membership_notes_1' => 
  array (
    'rhs_label' => 'Notes',
    'lhs_label' => 'Memberships',
    'rhs_subpanel' => 'default',
    'lhs_module' => 'mem_Membership',
    'rhs_module' => 'Notes',
    'relationship_type' => 'one-to-many',
    'readonly' => true,
    'deleted' => false,
    'relationship_only' => false,
    'for_activities' => false,
    'is_custom' => false,
    'from_studio' => true,
    'relationship_name' => 'mem_membership_notes_1',
  ),
);