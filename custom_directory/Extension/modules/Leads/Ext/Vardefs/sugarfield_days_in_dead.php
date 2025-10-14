<?php
/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['days_in_dead'] =  array(
  'labelValue' => 'Days in Dead',
  'full_text_search' =>
  array(
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => 'true',
  'formula' => 'abs(daysUntil($date_of_dead))',
  'enforced' => 'true',
  'name' => 'days_in_dead',
  'vname' => 'LBL_DAYS_IN_DEAD',
  'type' => 'int',
  'duplicate_merge' => 'disabled',
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'len' => 11,
  'size' => '20',
  'enable_range_search' => false,
  'disable_num_format' => NULL,
  'min' => false,
  'max' => false,
  'readonly' => true,
);