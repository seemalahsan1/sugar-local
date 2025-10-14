<?php
/**
 * SR-38278:Introduce a new field to capture the date and time in show more
 */
$dictionary['Lead']['fields']['new_date_modified'] =  array(
    'labelValue' => 'Agent Date Modified',
    'name' => 'new_date_modified',
    'vname' => 'LBL_NEW_DATE_MODIFIED',
    'type' => 'datetime',
    'massupdate' => true,
    'hidemassupdate' => false,
    'no_default' => false,
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'size' => '20',
    'enable_range_search' => false,
    'readonly' => true,
);