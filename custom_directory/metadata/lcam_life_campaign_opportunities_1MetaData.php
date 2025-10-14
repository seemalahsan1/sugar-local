<?php
// created: 2023-12-07 16:56:07
$dictionary["lcam_life_campaign_opportunities_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'lcam_life_campaign_opportunities_1' => 
    array (
      'lhs_module' => 'LCAM_Life_Campaign',
      'lhs_table' => 'lcam_life_campaign',
      'lhs_key' => 'id',
      'rhs_module' => 'Opportunities',
      'rhs_table' => 'opportunities',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'lcam_life_campaign_opportunities_1_c',
      'join_key_lhs' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
      'join_key_rhs' => 'lcam_life_campaign_opportunities_1opportunities_idb',
    ),
  ),
  'table' => 'lcam_life_campaign_opportunities_1_c',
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
    'lcam_life_campaign_opportunities_1lcam_life_campaign_ida' => 
    array (
      'name' => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
      'type' => 'id',
    ),
    'lcam_life_campaign_opportunities_1opportunities_idb' => 
    array (
      'name' => 'lcam_life_campaign_opportunities_1opportunities_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_lcam_life_campaign_opportunities_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_lcam_life_campaign_opportunities_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'lcam_life_campaign_opportunities_1lcam_life_campaign_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_lcam_life_campaign_opportunities_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'lcam_life_campaign_opportunities_1opportunities_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'lcam_life_campaign_opportunities_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'lcam_life_campaign_opportunities_1opportunities_idb',
      ),
    ),
  ),
);