<?php
// created: 2023-12-07 10:43:28
$dictionary["ll_life_lead_cons_consent_management_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'll_life_lead_cons_consent_management_1' => 
    array (
      'lhs_module' => 'LL_Life_Lead',
      'lhs_table' => 'll_life_lead',
      'lhs_key' => 'id',
      'rhs_module' => 'Cons_Consent_Management',
      'rhs_table' => 'cons_consent_management',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'll_life_lead_cons_consent_management_1_c',
      'join_key_lhs' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
      'join_key_rhs' => 'll_life_lef909agement_idb',
    ),
  ),
  'table' => 'll_life_lead_cons_consent_management_1_c',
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
    'll_life_lead_cons_consent_management_1ll_life_lead_ida' => 
    array (
      'name' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
      'type' => 'id',
    ),
    'll_life_lef909agement_idb' => 
    array (
      'name' => 'll_life_lef909agement_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_ll_life_lead_cons_consent_management_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_ll_life_lead_cons_consent_management_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_ll_life_lead_cons_consent_management_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'll_life_lef909agement_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'll_life_lead_cons_consent_management_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'll_life_lef909agement_idb',
      ),
    ),
  ),
);