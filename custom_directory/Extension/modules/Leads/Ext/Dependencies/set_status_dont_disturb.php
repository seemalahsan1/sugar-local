<?php
/**
 * SR-40517 : Marketo-Sugar Integration: Sync Unsubscribe to "Do Not Disturb" status in Sugar
 */
/*
$dependencies['Leads']['set_status_dont_disturb'] = array(
    'hooks' => array("all"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('mrkto2_unsubscribed_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'SetValue', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'status',
                'value' => 'ifElse(and(equal($mrkto2_unsubscribed_c, "true"),not(isInList($status,createList("New","Recycled") ))), "DNC", $status)'
            ),
        ),
    ),
);*/