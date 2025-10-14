<?php
// created: 2019-03-07 19:42:27
$dictionary["mem_membership_notes_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'mem_membership_notes_1' => 
    array (
      'lhs_module' => 'mem_Membership',
      'lhs_table' => 'mem_membership',
      'lhs_key' => 'id',
      'rhs_module' => 'Notes',
      'rhs_table' => 'notes',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'mem_membership_notes_1_c',
      'join_key_lhs' => 'mem_membership_notes_1mem_membership_ida',
      'join_key_rhs' => 'mem_membership_notes_1notes_idb',
    ),
  ),
  'table' => 'mem_membership_notes_1_c',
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
    'mem_membership_notes_1mem_membership_ida' => 
    array (
      'name' => 'mem_membership_notes_1mem_membership_ida',
      'type' => 'id',
    ),
    'mem_membership_notes_1notes_idb' => 
    array (
      'name' => 'mem_membership_notes_1notes_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_mem_membership_notes_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_mem_membership_notes_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'mem_membership_notes_1mem_membership_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_mem_membership_notes_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'mem_membership_notes_1notes_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'mem_membership_notes_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'mem_membership_notes_1notes_idb',
      ),
    ),
  ),
);