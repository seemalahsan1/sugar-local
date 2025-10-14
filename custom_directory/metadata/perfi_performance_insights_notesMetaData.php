<?php
// created: 2018-05-01 16:26:48
$dictionary["perfi_performance_insights_notes"] = array (
  'true_relationship_type' => 'many-to-many',
  'relationships' => 
  array (
    'perfi_performance_insights_notes' => 
    array (
      'lhs_module' => 'PerfI_Performance_Insights',
      'lhs_table' => 'perfi_performance_insights',
      'lhs_key' => 'id',
      'rhs_module' => 'Notes',
      'rhs_table' => 'notes',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'perfi_performance_insights_notes_c',
      'join_key_lhs' => 'perfi_performance_insights_notesperfi_performance_insights_ida',
      'join_key_rhs' => 'perfi_performance_insights_notesnotes_idb',
    ),
  ),
  'table' => 'perfi_performance_insights_notes_c',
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
    'perfi_performance_insights_notesperfi_performance_insights_ida' => 
    array (
      'name' => 'perfi_performance_insights_notesperfi_performance_insights_ida',
      'type' => 'id',
    ),
    'perfi_performance_insights_notesnotes_idb' => 
    array (
      'name' => 'perfi_performance_insights_notesnotes_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_perfi_performance_insights_notes_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_perfi_performance_insights_notes_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'perfi_performance_insights_notesperfi_performance_insights_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_perfi_performance_insights_notes_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'perfi_performance_insights_notesnotes_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'perfi_performance_insights_notes_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'perfi_performance_insights_notesperfi_performance_insights_ida',
        1 => 'perfi_performance_insights_notesnotes_idb',
      ),
    ),
  ),
);