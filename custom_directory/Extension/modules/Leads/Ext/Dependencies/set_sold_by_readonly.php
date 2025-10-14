<?php
$dependencies['Leads']['Sold_By_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('status'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'sold_by_c',
                //'value' => 'equal($status, "ConvertedToMembership")', //Formula
                'value' => 'and(equal($status, "ConvertedToMembership"), not(hasRole(createList("Sales Manager"))))'
            ),
        ),
    ),
);
