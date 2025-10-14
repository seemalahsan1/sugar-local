<?php
$popupMeta = array (
    'moduleMain' => 'Opportunity',
    'varName' => 'OPPORTUNITY',
    'orderBy' => 'name',
    'whereClauses' => array (
  'name' => 'opportunities.name',
  'account_name' => 'accounts.name',
),
    'searchInputs' => array (
  0 => 'name',
  1 => 'account_name',
),
    'searchdefs' => array (
  0 => 'name',
  1 => 
  array (
    'name' => 'account_name',
    'displayParams' => 
    array (
      'hideButtons' => 'true',
      'size' => 30,
      'class' => 'sqsEnabled sqsNoAutofill',
    ),
  ),
  2 => 'opportunity_type',
  3 => 'sales_stage',
  4 => 'date_closed',
  5 => 
  array (
    'name' => 'assigned_user_id',
    'type' => 'enum',
    'label' => 'LBL_ASSIGNED_TO',
    'function' => 
    array (
      'name' => 'get_user_array',
      'params' => 
      array (
        0 => false,
      ),
    ),
  ),
  6 => 
  array (
    'name' => 'forecasted_likely',
    'comment' => 'Rollup of included RLIs on the Opportunity',
    'readonly' => true,
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'label' => 'LBL_FORECASTED_LIKELY',
    'span' => 6,
  ),
  7 => 
  array (
    'name' => 'commit_stage',
    'type' => 'enum-cascade',
    'disable_field' => 'closed_won_revenue_line_items',
    'disable_positive' => true,
    'related_fields' => 
    array (
      0 => 'probability',
      1 => 'closed_won_revenue_line_items',
    ),
    'span' => 6,
  ),
  8 => 
  array (
    'type' => 'currency',
    'readonly' => true,
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'label' => 'LBL_LOST',
    'currency_format' => true,
    'width' => 10,
    'name' => 'lost',
  ),
),
    'listviewdefs' => array (
  'NAME' => 
  array (
    'width' => 10,
    'label' => 'LBL_LIST_OPPORTUNITY_NAME',
    'link' => true,
    'default' => true,
    'name' => 'name',
  ),
  'ACCOUNT_NAME' => 
  array (
    'width' => 10,
    'label' => 'LBL_LIST_ACCOUNT_NAME',
    'id' => 'ACCOUNT_ID',
    'module' => 'Accounts',
    'default' => true,
    'sortable' => true,
    'ACLTag' => 'ACCOUNT',
    'name' => 'account_name',
  ),
  'AMOUNT' => 
  array (
    'type' => 'currency',
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'readonly' => false,
    'default' => true,
    'label' => 'LBL_LIKELY',
    'currency_format' => true,
    'width' => 10,
  ),
  'DATE_CLOSED' => 
  array (
    'width' => 10,
    'label' => 'LBL_DATE_CLOSED',
    'default' => true,
    'name' => 'date_closed',
  ),
  'SALES_STAGE' => 
  array (
    'width' => 10,
    'label' => 'LBL_LIST_SALES_STAGE',
    'default' => true,
    'name' => 'sales_stage',
  ),
  'SALES_PROCESS_C' => 
  array (
    'readonly_formula' => '',
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'label' => 'LBL_SALES_PROCESS',
    'width' => 10,
  ),
  'COMMIT_STAGE' => 
  array (
    'type' => 'enum',
    'related_fields' => 
    array (
    ),
    'studio' => true,
    'label' => 'LBL_COMMIT_STAGE_FORECAST',
    'width' => 10,
    'default' => true,
  ),
  'FORECASTED_LIKELY' => 
  array (
    'type' => 'currency',
    'readonly' => true,
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'label' => 'LBL_FORECASTED_LIKELY',
    'currency_format' => true,
    'width' => 10,
    'default' => true,
  ),
),
);
