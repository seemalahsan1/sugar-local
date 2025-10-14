<?php
// created: 2023-11-14 12:00:13
$dictionary["escalations_escalations_1"] = array (
  'true_relationship_type' => 'many-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'escalations_escalations_1' => 
    array (
      'lhs_module' => 'Escalations',
      'lhs_table' => 'escalations',
      'lhs_key' => 'id',
      'rhs_module' => 'Escalations',
      'rhs_table' => 'escalations',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'escalations_escalations_1_c',
      'join_key_lhs' => 'escalations_escalations_1escalations_ida',
      'join_key_rhs' => 'escalations_escalations_1escalations_idb',
    ),
  ),
  'table' => 'escalations_escalations_1_c',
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
    'escalations_escalations_1escalations_ida' => 
    array (
      'name' => 'escalations_escalations_1escalations_ida',
      'type' => 'id',
    ),
    'escalations_escalations_1escalations_idb' => 
    array (
      'name' => 'escalations_escalations_1escalations_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_escalations_escalations_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_escalations_escalations_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'escalations_escalations_1escalations_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_escalations_escalations_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'escalations_escalations_1escalations_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'escalations_escalations_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'escalations_escalations_1escalations_ida',
        1 => 'escalations_escalations_1escalations_idb',
      ),
    ),
  ),
);