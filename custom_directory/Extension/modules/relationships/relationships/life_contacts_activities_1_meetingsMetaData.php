<?php
// created: 2023-12-07 17:10:19
$dictionary["life_contacts_activities_1_meetings"] = array (
  'relationships' => 
  array (
    'life_contacts_activities_1_meetings' => 
    array (
      'lhs_module' => 'Life_Contacts',
      'lhs_table' => 'life_contacts',
      'lhs_key' => 'id',
      'rhs_module' => 'Meetings',
      'rhs_table' => 'meetings',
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