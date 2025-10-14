<?php
// created: 2017-11-24 15:13:27
$dictionary["grp_group_mem_membership_1"] = array (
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
);