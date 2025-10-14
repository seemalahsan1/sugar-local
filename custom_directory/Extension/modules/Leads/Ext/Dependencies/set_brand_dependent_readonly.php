<?php


//$dependencies['Leads']['Leads_Brand_Readonly'] = array(
//    'hooks' => array("edit"),
//    //Trigger formula for the dependency. Defaults to 'true'.
//    'triggerFields' => array('brand_select_c'),
//    'onload' => true,
//    //Actions is a list of actions to fire when the trigger is true
//    'actions' => array(
//        array(
//            'name' => 'ReadOnly', //Action type
//            //The parameters passed in depend on the action type
//            'params' => array(
//                'target' => 'brand_select_c',
//                'value' => 'not(equal($badge_brand_c, ""))', //Formula
//            ),
//        ),
//    ),
//);

$dependencies['Leads']['Freq_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('frequency_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'frequency_c',
                'value' => 'not(equal($brand_select_c, ""))', //Formula
            ),
        ),
    ),
);

$dependencies['Leads']['Anc_Readonly'] = array(
    'hooks' => array("edit"),
    //Trigger formula for the dependency. Defaults to 'true'.
    'triggerFields' => array('ancillary_setcode_c'),
    'onload' => true,
    //Actions is a list of actions to fire when the trigger is true
    'actions' => array(
        array(
            'name' => 'ReadOnly', //Action type
            //The parameters passed in depend on the action type
            'params' => array(
                'target' => 'ancillary_setcode_c',
                'value' => 'not(equal($brand_select_c, ""))', //Formula
            ),
        ),
    ),
);
