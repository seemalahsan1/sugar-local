<?php
// created: 2023-12-07 10:36:00
$dictionary["opportunities_cons_consent_management_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'opportunities_cons_consent_management_1' => 
    array (
      'lhs_module' => 'Opportunities',
      'lhs_table' => 'opportunities',
      'lhs_key' => 'id',
      'rhs_module' => 'Cons_Consent_Management',
      'rhs_table' => 'cons_consent_management',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'opportunities_cons_consent_management_1_c',
      'join_key_lhs' => 'opportunities_cons_consent_management_1opportunities_ida',
      'join_key_rhs' => 'opportunitf2eeagement_idb',
    ),
  ),
  'table' => 'opportunities_cons_consent_management_1_c',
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
    'opportunities_cons_consent_management_1opportunities_ida' => 
    array (
      'name' => 'opportunities_cons_consent_management_1opportunities_ida',
      'type' => 'id',
    ),
    'opportunitf2eeagement_idb' => 
    array (
      'name' => 'opportunitf2eeagement_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_opportunities_cons_consent_management_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_opportunities_cons_consent_management_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'opportunities_cons_consent_management_1opportunities_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_opportunities_cons_consent_management_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'opportunitf2eeagement_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'opportunities_cons_consent_management_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'opportunitf2eeagement_idb',
      ),
    ),
  ),
);