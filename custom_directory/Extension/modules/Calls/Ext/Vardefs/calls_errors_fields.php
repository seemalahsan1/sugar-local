<?php

$dictionary["Call"]["fields"]["call_error"] = array(
    'required' => false,
    'name' => 'call_error',
    'vname' => 'LBL_ERROR',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => false,
    'calculated' => false,
);

$dictionary["Call"]["fields"]["call_error_description"] = array(
    'required' => false,
    'name' => 'call_error_description',
    'vname' => 'LBL_ERROR_DESCRIPTION',
    'type' => 'text',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'readonly' => false,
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
    'dependency' => 'equal($call_error, true)',
    'required' => true,
    'required_formula' => 'equal($call_error,true)',
);

$dictionary['Call']['fields']['error_module_name'] = array(
    'name' => 'error_module_name',
    'vname' => 'LBL_ERROR_MODULE_NAME',
    'type' => 'varchar',
    'len' => '255',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Field to identify the module type in reports'
);

$dictionary['Call']['fields']['error_date'] = array(
    'name' => 'error_date',
    'vname' => 'LBL_ERROR_DATE',
    'type' => 'datetime',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Date when an error was recorded'
);



