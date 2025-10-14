<?php
// created: 2018-04-17 10:39:46
$dictionary["rq_rate_quote_activities_1_emails"] = array (
  'relationships' => 
  array (
    'rq_rate_quote_activities_1_emails' => 
    array (
      'lhs_module' => 'RQ_Rate_Quote',
      'lhs_table' => 'rq_rate_quote',
      'lhs_key' => 'id',
      'rhs_module' => 'Emails',
      'rhs_table' => 'emails',
      'relationship_role_column_value' => 'RQ_Rate_Quote',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'emails_beans',
      'join_key_rhs' => 'email_id',
      'join_key_lhs' => 'bean_id',
      'relationship_role_column' => 'bean_module',
    ),
  ),
  'fields' => '',
  'indices' => '',
  'table' => '',
);