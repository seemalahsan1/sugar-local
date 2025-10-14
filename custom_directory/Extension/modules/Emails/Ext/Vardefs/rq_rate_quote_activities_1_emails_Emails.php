<?php
// created: 2018-04-17 10:39:46
$dictionary["Email"]["fields"]["rq_rate_quote_activities_1_emails"] = array (
  'name' => 'rq_rate_quote_activities_1_emails',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_emails',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_EMAILS_FROM_RQ_RATE_QUOTE_TITLE',
);


$dictionary["Email"]["relationships"]["rq_rate_quote_activities_1_emails"]
 = array(
            'lhs_module' => 'Emails',
            'lhs_table' => 'emails',
            'lhs_key' => 'id',
            'rhs_module' => 'RQ_Rate_Quote',
            'rhs_table' => 'rq_rate_quote',
            'rhs_key' => 'id',
            'relationship_type' => 'many-to-many',
            'join_table' => 'emails_beans',
            'join_key_lhs' => 'email_id',
            'join_key_rhs' => 'bean_id',
            'relationship_role_column' => 'bean_module',
            'relationship_role_column_value' => 'RQ_Rate_Quote',
        );