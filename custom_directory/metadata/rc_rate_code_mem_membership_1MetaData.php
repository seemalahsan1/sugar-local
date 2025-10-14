<?php
// created: 2017-09-01 13:18:26
$dictionary["rc_rate_code_mem_membership_1"] = array (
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
);