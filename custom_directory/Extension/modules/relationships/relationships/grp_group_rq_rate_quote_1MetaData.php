<?php
// created: 2018-04-18 13:10:33
$dictionary["grp_group_rq_rate_quote_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'grp_group_rq_rate_quote_1' => 
    array (
      'lhs_module' => 'GRP_Group',
      'lhs_table' => 'grp_group',
      'lhs_key' => 'id',
      'rhs_module' => 'RQ_Rate_Quote',
      'rhs_table' => 'rq_rate_quote',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'grp_group_rq_rate_quote_1_c',
      'join_key_lhs' => 'grp_group_rq_rate_quote_1grp_group_ida',
      'join_key_rhs' => 'grp_group_rq_rate_quote_1rq_rate_quote_idb',
    ),
  ),
  'table' => 'grp_group_rq_rate_quote_1_c',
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
    'grp_group_rq_rate_quote_1grp_group_ida' => 
    array (
      'name' => 'grp_group_rq_rate_quote_1grp_group_ida',
      'type' => 'id',
    ),
    'grp_group_rq_rate_quote_1rq_rate_quote_idb' => 
    array (
      'name' => 'grp_group_rq_rate_quote_1rq_rate_quote_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_grp_group_rq_rate_quote_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_grp_group_rq_rate_quote_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'grp_group_rq_rate_quote_1grp_group_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_grp_group_rq_rate_quote_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'grp_group_rq_rate_quote_1rq_rate_quote_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'grp_group_rq_rate_quote_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'grp_group_rq_rate_quote_1rq_rate_quote_idb',
      ),
    ),
  ),
);