<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/CJ_Forms/Ext/Dependencies/populate_fields_dependency.php


$dependencies['CJ_Forms']['populate_fields_dependency'] = array(
    'hooks' => array ('edit'),
    'trigger' => 'true',
    'triggerFields' => array('action_type'),
    'onload' => true,
    'actions' => array (
        array(
            'name' => 'SetVisibility',
            'params' => array(
                'target' => 'cj_populate_fields',
                'value' => 'or(equal($action_type,"create_record"),equal($action_type,"update_record"))',
            ),
        ),
    ),
);

?>
