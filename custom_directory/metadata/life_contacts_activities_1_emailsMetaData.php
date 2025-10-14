<?php
// created: 2023-12-07 17:10:34
$dictionary["life_contacts_activities_1_emails"] = array (
  'relationships' => 
  array (
    'life_contacts_activities_1_emails' => 
    array (
      'lhs_module' => 'Life_Contacts',
      'lhs_table' => 'life_contacts',
      'lhs_key' => 'id',
      'rhs_module' => 'Emails',
      'rhs_table' => 'emails',
      'relationship_role_column_value' => 'Life_Contacts',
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