<?php
// created: 2020-03-07 11:16:11
$dictionary["dataprivacy_mem_membership_1"] = array (
  'true_relationship_type' => 'many-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'dataprivacy_mem_membership_1' => 
    array (
      'lhs_module' => 'DataPrivacy',
      'lhs_table' => 'data_privacy',
      'lhs_key' => 'id',
      'rhs_module' => 'mem_Membership',
      'rhs_table' => 'mem_membership',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'dataprivacy_mem_membership_1_c',
      'join_key_lhs' => 'dataprivacy_mem_membership_1dataprivacy_ida',
      'join_key_rhs' => 'dataprivacy_mem_membership_1mem_membership_idb',
    ),
  ),
  'table' => 'dataprivacy_mem_membership_1_c',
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
    'dataprivacy_mem_membership_1dataprivacy_ida' => 
    array (
      'name' => 'dataprivacy_mem_membership_1dataprivacy_ida',
      'type' => 'id',
    ),
    'dataprivacy_mem_membership_1mem_membership_idb' => 
    array (
      'name' => 'dataprivacy_mem_membership_1mem_membership_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_dataprivacy_mem_membership_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_dataprivacy_mem_membership_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'dataprivacy_mem_membership_1dataprivacy_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_dataprivacy_mem_membership_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'dataprivacy_mem_membership_1mem_membership_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'dataprivacy_mem_membership_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'dataprivacy_mem_membership_1dataprivacy_ida',
        1 => 'dataprivacy_mem_membership_1mem_membership_idb',
      ),
    ),
  ),
);