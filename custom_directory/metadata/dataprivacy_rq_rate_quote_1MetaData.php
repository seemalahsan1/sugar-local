<?php
// created: 2020-03-07 11:17:36
$dictionary["dataprivacy_rq_rate_quote_1"] = array (
  'true_relationship_type' => 'many-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'dataprivacy_rq_rate_quote_1' => 
    array (
      'lhs_module' => 'DataPrivacy',
      'lhs_table' => 'data_privacy',
      'lhs_key' => 'id',
      'rhs_module' => 'RQ_Rate_Quote',
      'rhs_table' => 'rq_rate_quote',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'dataprivacy_rq_rate_quote_1_c',
      'join_key_lhs' => 'dataprivacy_rq_rate_quote_1dataprivacy_ida',
      'join_key_rhs' => 'dataprivacy_rq_rate_quote_1rq_rate_quote_idb',
    ),
  ),
  'table' => 'dataprivacy_rq_rate_quote_1_c',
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
    'dataprivacy_rq_rate_quote_1dataprivacy_ida' => 
    array (
      'name' => 'dataprivacy_rq_rate_quote_1dataprivacy_ida',
      'type' => 'id',
    ),
    'dataprivacy_rq_rate_quote_1rq_rate_quote_idb' => 
    array (
      'name' => 'dataprivacy_rq_rate_quote_1rq_rate_quote_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_dataprivacy_rq_rate_quote_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_dataprivacy_rq_rate_quote_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'dataprivacy_rq_rate_quote_1dataprivacy_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_dataprivacy_rq_rate_quote_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'dataprivacy_rq_rate_quote_1rq_rate_quote_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'dataprivacy_rq_rate_quote_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'dataprivacy_rq_rate_quote_1dataprivacy_ida',
        1 => 'dataprivacy_rq_rate_quote_1rq_rate_quote_idb',
      ),
    ),
  ),
);