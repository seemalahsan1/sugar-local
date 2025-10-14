<?php
// created: 2020-03-07 09:42:21
$dictionary["ba_batches_mem_membership_1"] = array (
  'true_relationship_type' => 'many-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'ba_batches_mem_membership_1' => 
    array (
      'lhs_module' => 'ba_Batches',
      'lhs_table' => 'ba_batches',
      'lhs_key' => 'id',
      'rhs_module' => 'mem_Membership',
      'rhs_table' => 'mem_membership',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ba_batches_mem_membership_1_c',
      'join_key_lhs' => 'ba_batches_mem_membership_1ba_batches_ida',
      'join_key_rhs' => 'ba_batches_mem_membership_1mem_membership_idb',
    ),
  ),
  'table' => 'ba_batches_mem_membership_1_c',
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
    'ba_batches_mem_membership_1ba_batches_ida' => 
    array (
      'name' => 'ba_batches_mem_membership_1ba_batches_ida',
      'type' => 'id',
    ),
    'ba_batches_mem_membership_1mem_membership_idb' => 
    array (
      'name' => 'ba_batches_mem_membership_1mem_membership_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_ba_batches_mem_membership_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_ba_batches_mem_membership_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ba_batches_mem_membership_1ba_batches_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_ba_batches_mem_membership_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ba_batches_mem_membership_1mem_membership_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'ba_batches_mem_membership_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ba_batches_mem_membership_1ba_batches_ida',
        1 => 'ba_batches_mem_membership_1mem_membership_idb',
      ),
    ),
  ),
);