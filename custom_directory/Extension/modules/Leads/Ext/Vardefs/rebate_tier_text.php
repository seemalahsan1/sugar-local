<?php
/*
 *CASE 36521: Rebate income threshold is displaying incorrectly
 */

$dictionary["Lead"]["fields"]['rebate_tier_text'] = array(
  'name' => 'rebate_tier_text',
  'vname' => 'LBL_REBATE_TIER',
  'type' => 'text',
  'help' => '',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'readonly' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'default' => '',
  'full_text_search' => 
  array (
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => false,
);