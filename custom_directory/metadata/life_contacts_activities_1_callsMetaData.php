<?php
// created: 2023-12-07 17:10:15
$dictionary["life_contacts_activities_1_calls"] = array (
  'relationships' => 
  array (
    'life_contacts_activities_1_calls' => 
    array (
      'lhs_module' => 'Life_Contacts',
      'lhs_table' => 'life_contacts',
      'lhs_key' => 'id',
      'rhs_module' => 'Calls',
      'rhs_table' => 'calls',
      'relationship_role_column_value' => 'Life_Contacts',
      'rhs_key' => 'parent_id',
      'relationship_type' => 'one-to-many',
      'relationship_role_column' => 'parent_type',
    ),
  ),
  'fields' => '',
  'indices' => '',
  'table' => '',
);