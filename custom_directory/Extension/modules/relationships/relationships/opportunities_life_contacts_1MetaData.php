<?php
// created: 2023-12-07 10:44:48
$dictionary["opportunities_life_contacts_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'opportunities_life_contacts_1' => 
    array (
      'lhs_module' => 'Opportunities',
      'lhs_table' => 'opportunities',
      'lhs_key' => 'id',
      'rhs_module' => 'Life_Contacts',
      'rhs_table' => 'life_contacts',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'opportunities_life_contacts_1_c',
      'join_key_lhs' => 'opportunities_life_contacts_1opportunities_ida',
      'join_key_rhs' => 'opportunities_life_contacts_1life_contacts_idb',
    ),
  ),
  'table' => 'opportunities_life_contacts_1_c',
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
    'opportunities_life_contacts_1opportunities_ida' => 
    array (
      'name' => 'opportunities_life_contacts_1opportunities_ida',
      'type' => 'id',
    ),
    'opportunities_life_contacts_1life_contacts_idb' => 
    array (
      'name' => 'opportunities_life_contacts_1life_contacts_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_opportunities_life_contacts_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_opportunities_life_contacts_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'opportunities_life_contacts_1opportunities_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_opportunities_life_contacts_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'opportunities_life_contacts_1life_contacts_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'opportunities_life_contacts_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'opportunities_life_contacts_1life_contacts_idb',
      ),
    ),
  ),
);