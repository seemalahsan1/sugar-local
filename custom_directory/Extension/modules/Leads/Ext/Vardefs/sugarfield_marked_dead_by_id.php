<?php
/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['marked_dead_by_id'] = array(
    'required' => false,
    'readonly' => true,
    'name' => 'marked_dead_by_id',
    'vname' => 'LBL_MARKED_DEAD_BY_USER_ID',
    'type' => 'id',
    'massupdate' => false,
    'hidemassupdate' => false,
    'no_default' => false,
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'audited' => false,
    'reportable' => false,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'len' => 36,
    'size' => '20',
);