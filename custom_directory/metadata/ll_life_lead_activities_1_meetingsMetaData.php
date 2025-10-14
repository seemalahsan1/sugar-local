<?php
// created: 2023-11-14 11:13:49
$dictionary["ll_life_lead_activities_1_meetings"] = array (
  'relationships' => 
  array (
    'll_life_lead_activities_1_meetings' => 
    array (
      'lhs_module' => 'LL_Life_Lead',
      'lhs_table' => 'll_life_lead',
      'lhs_key' => 'id',
      'rhs_module' => 'Meetings',
      'rhs_table' => 'meetings',
      'relationship_role_column_value' => 'LL_Life_Lead',
      'rhs_key' => 'parent_id',
      'relationship_type' => 'one-to-many',
      'relationship_role_column' => 'parent_type',
    ),
  ),
  'fields' => '',
  'indices' => '',
  'table' => '',
);