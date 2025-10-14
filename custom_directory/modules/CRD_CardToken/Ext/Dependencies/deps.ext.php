<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/CRD_CardToken/Ext/Dependencies/set_card_token_readonly.php

    $dependencies['CRD_CardToken']['CardNo_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'cardno_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	$dependencies['CRD_CardToken']['Card_Holder_Name_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'card_holder_name_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	
	 $dependencies['CRD_CardToken']['Expiry_Month_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'expiry_month_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	
	$dependencies['CRD_CardToken']['Expiry_Year_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'expiry_year_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	
	$dependencies['CRD_CardToken']['Card_Type_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'card_type_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	
	$dependencies['CRD_CardToken']['Card_Status_Readonly'] = array(
        'hooks' => array("edit"),
        //Trigger formula for the dependency. Defaults to 'true'.
        'triggerFields' => array('temp_crn_c'),
        'onload' => true,
        //Actions is a list of actions to fire when the trigger is true
        'actions' => array(
            array(
                'name' => 'ReadOnly', //Action type
                //The parameters passed in depend on the action type
                'params' => array(
                    'target' => 'card_status_c',
                    'value' => 'not(equal($temp_crn_c, ""))', //Formula
                ),
            ),
        ),
    );
	
	
?>
