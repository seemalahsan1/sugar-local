<?php
/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['date_of_dead'] =  array(
    'labelValue' => 'Date of Dead',
    'name' => 'date_of_dead',
    'vname' => 'LBL_DATE_OF_DEAD',
    'type' => 'date',
    'massupdate' => true,
    'hidemassupdate' => false,
    'no_default' => false,
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'size' => '20',
    'enable_range_search' => false,
    'readonly' => true,
);