<?php
// created: 2023-12-08 12:52:18
$dictionary["businesscenters_ll_life_lead_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'businesscenters_ll_life_lead_1' => 
    array (
      'lhs_module' => 'BusinessCenters',
      'lhs_table' => 'business_centers',
      'lhs_key' => 'id',
      'rhs_module' => 'LL_Life_Lead',
      'rhs_table' => 'll_life_lead',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'businesscenters_ll_life_lead_1_c',
      'join_key_lhs' => 'businesscenters_ll_life_lead_1businesscenters_ida',
      'join_key_rhs' => 'businesscenters_ll_life_lead_1ll_life_lead_idb',
    ),
  ),
  'table' => 'businesscenters_ll_life_lead_1_c',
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
    'businesscenters_ll_life_lead_1businesscenters_ida' => 
    array (
      'name' => 'businesscenters_ll_life_lead_1businesscenters_ida',
      'type' => 'id',
    ),
    'businesscenters_ll_life_lead_1ll_life_lead_idb' => 
    array (
      'name' => 'businesscenters_ll_life_lead_1ll_life_lead_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_businesscenters_ll_life_lead_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_businesscenters_ll_life_lead_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'businesscenters_ll_life_lead_1businesscenters_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_businesscenters_ll_life_lead_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'businesscenters_ll_life_lead_1ll_life_lead_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'businesscenters_ll_life_lead_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'businesscenters_ll_life_lead_1ll_life_lead_idb',
      ),
    ),
  ),
);