<?php

$dictionary['Opportunity']['fields']['life_cover_premium_c'] = array(
    'labelValue' => 'Life Cover Premium',
    'dependency' => '',
    'related_fields' => 
    array (
        0 => 'currency_id',
        1 => 'base_rate',
  ),
    'required' => false,
    'name' => 'life_cover_premium_c',
    'vname' => 'LBL_LIFE_COVER_PREMIUM_C',
    // 'dbType' => 'currency',
    'type' => 'currency',
    'len' => '26,2',
    'massupdate' => false,
    'default' => NULL,
    'no_default' => false,
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => false,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'enable_range_search' => false,
    // 'precision' => 2,
    // 'len' => 5,
    // 'size' => '5',
    'enable_range_search' => false,
    'convertToBase' => true,
    'showTransactionalAmount' => true,
    // 'precision' => 2,
    
);