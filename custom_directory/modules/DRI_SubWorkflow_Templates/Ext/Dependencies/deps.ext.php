<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/DRI_SubWorkflow_Templates/Ext/Dependencies/sort_order_dep.php


$dependencies['DRI_SubWorkflow_Templates']['sort_order_dep'] = array (
    'hooks' => array ('edit'),
    'trigger' => 'true',
    'triggerFields' => array('trigger'),
    'onload' => true,
    'actions' => array (
        array (
            'name' => 'ReadOnly',
            'params' => array (
                'target' => 'sort_order',
                'value' => 'not(equal($id,""))',
            ),
        ),
    ),
);

?>
