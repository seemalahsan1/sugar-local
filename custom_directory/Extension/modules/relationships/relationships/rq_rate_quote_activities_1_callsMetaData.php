<?php
// created: 2018-04-17 10:39:38
$dictionary["rq_rate_quote_activities_1_calls"] = array (
  'relationships' => 
  array (
    'rq_rate_quote_activities_1_calls' => 
    array (
      'lhs_module' => 'RQ_Rate_Quote',
      'lhs_table' => 'rq_rate_quote',
      'lhs_key' => 'id',
      'rhs_module' => 'Calls',
      'rhs_table' => 'calls',
      'relationship_role_column_value' => 'RQ_Rate_Quote',
      'rhs_key' => 'parent_id',
      'relationship_type' => 'one-to-many',
      'relationship_role_column' => 'parent_type',
    ),
  ),
  'fields' => '',
  'indices' => '',
  'table' => '',
);