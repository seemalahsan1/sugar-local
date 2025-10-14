<?php
// created: 2019-01-23 11:02:28
$dictionary["notes_sign_signatories_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'notes_sign_signatories_1' => 
    array (
      'lhs_module' => 'Notes',
      'lhs_table' => 'notes',
      'lhs_key' => 'id',
      'rhs_module' => 'sign_Signatories',
      'rhs_table' => 'sign_signatories',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'notes_sign_signatories_1_c',
      'join_key_lhs' => 'notes_sign_signatories_1notes_ida',
      'join_key_rhs' => 'notes_sign_signatories_1sign_signatories_idb',
    ),
  ),
  'table' => 'notes_sign_signatories_1_c',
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
    'notes_sign_signatories_1notes_ida' => 
    array (
      'name' => 'notes_sign_signatories_1notes_ida',
      'type' => 'id',
    ),
    'notes_sign_signatories_1sign_signatories_idb' => 
    array (
      'name' => 'notes_sign_signatories_1sign_signatories_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_notes_sign_signatories_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_notes_sign_signatories_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'notes_sign_signatories_1notes_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_notes_sign_signatories_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'notes_sign_signatories_1sign_signatories_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'notes_sign_signatories_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'notes_sign_signatories_1sign_signatories_idb',
      ),
    ),
  ),
);