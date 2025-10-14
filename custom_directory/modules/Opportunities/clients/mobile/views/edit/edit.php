<?php
// created: 2024-04-23 18:35:56
$viewdefs['Opportunities']['mobile']['view']['edit'] = array (
  'templateMeta' => 
  array (
    'maxColumns' => '1',
    'widths' => 
    array (
      0 => 
      array (
        'label' => '10',
        'field' => '30',
      ),
    ),
  ),
  'panels' => 
  array (
    0 => 
    array (
      'label' => 'LBL_PANEL_DEFAULT',
      'name' => 'LBL_PANEL_DEFAULT',
      'columns' => '1',
      'labelsOnTop' => 1,
      'placeholders' => 1,
      'fields' => 
      array (
        0 => 
        array (
          'name' => 'name',
          'displayParams' => 
          array (
            'required' => true,
            'wireless_edit_only' => true,
          ),
        ),
        1 => 'amount',
        2 => 'account_name',
        3 => 
        array (
          'name' => 'date_closed',
        ),
        4 => 'assigned_user_name',
        5 => 'team_name',
        6 => 'tag',
        7 => 'sales_stage',
        8 => 'probability',
        9 => 
        array (
          'name' => 'commit_stage',
          'comment' => 'Forecast commit ranges: Include, Likely, Omit etc.',
          'related_fields' => 
          array (
            0 => 'probability',
            1 => 'closed_won_revenue_line_items',
          ),
          'studio' => true,
          'label' => 'LBL_COMMIT_STAGE_FORECAST',
          'type' => 'enum-cascade',
          'disable_field' => 'closed_won_revenue_line_items',
          'disable_positive' => true,
        ),
        10 => 'forecasted_likely',
        11 => 'lost',
      ),
    ),
  ),
);