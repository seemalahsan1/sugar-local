<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Administration/Ext/Administration/socialStats.php


    $admin_option_defs = array();
    $admin_option_defs['Administration']['socialStats'] = array(
        //Icon name. Available icons are located in ./themes/default/images
        'Layout',
        
        //Link name label 
        'SM_LBL_LINK_NAME', //'Configuration'
        
        //Link description label
        'SM_LBL_LINK_DESCRIPTION', //'Set the access tokens to Twitter, Google, Bing, etc.', 
        
        //Link URL
        //'./#bwc/index.php?module=SO_Messages&action=smconfig',
        'index.php?module=Administration&action=smconfig',
    );

    $admin_group_header[] = array(
        //Section header label
        'SM_LBL_SECTION_HEADER', //'Social Media Monitoring & Analysis',
        
        //$other_text parameter for get_form_header()
        '',
        
        //$show_help parameter for get_form_header()
        false,
        
        //Section links
        $admin_option_defs, 
        
        //Section description label
        'SM_LBL_SECTION_DESCRIPTION', //'Social Media dashlet configuration',
    );


?>
<?php
// Merged from custom/Extension/modules/Administration/Ext/Administration/DefaultSetting.php


$admin_option_defs = array();
$admin_option_defs['Administration']['DefaultSetting'] = array(
    //Icon name. Available icons are located in ./themes/default/images
    'Administration',

    //Link name label
    'LBL_LINK_NAME',

    //Link description label
    'LBL_LINK_DESCRIPTION',

    //Link URL - For Sidecar modules
//    'javascript:parent.SUGAR.App.router.navigate("Accounts/create", {trigger: true});',

    //Alternatively, if you are linking to BWC modules
    './index.php?module=Administration&action=DefaultSetting',
);

$admin_group_header[] = array(
    //Section header label
    'LBL_SECTION_HEADER',

    //$other_text parameter for get_form_header()
    '',

    //$show_help parameter for get_form_header()
    false,

    //Section links
    $admin_option_defs,

    //Section description label
    'LBL_SECTION_DESCRIPTION'
);
?>
<?php
// Merged from custom/Extension/modules/Administration/Ext/Administration/crms_admin_configuration.php


    $admin_option_defs = array();
    $admin_option_defs['Administration']['CRMS_Configuration_Parameters'] = array(
        'Administration',
        'LBL_CONFIGURATION_PARAMETERS',
        'LBL_CONFIGURATION_PARAMETERS_DESC',
        'javascript:parent.SUGAR.App.router.navigate("CP_Configuration_Parameters", {trigger: true});',
    );
    $admin_option_defs['Administration']['CRMS_Brand_Configuration'] = array(
        'CreateAccounts',
        'LBL_BRAND_CONFIGURATION',
        'LBL_BRAND_CONFIGURATION_DESC',
        'javascript:parent.SUGAR.App.router.navigate("BR_Brand", {trigger: true});',
    );
	/*
    $admin_option_defs['Administration']['CRMS_Custom_Query'] = array(
        'icon_Connectors',
        'LBL_CUSTOM_QUERY',
        'LBL_CUSTOM_QUERY_DESC',
        '#bwc/index.php?module=CustomQueries&action=EditView&return_module=Administration&return_action=index',
    );*/
    $admin_group_header[] = array(
        'LBL_CRMS_ADMIN_SECTION_HEADER',
        '',
        false,
        $admin_option_defs, 
        'LBL_CRMS_ADMIN_SECTION_DESC'
    );
?>
<?php
// Merged from custom/Extension/modules/Administration/Ext/Administration/crms_user_pref_settings.php


    $admin_option_defs = array();
    $admin_option_defs['Administration']['CRMS_User_Pref_Setting'] = array(
        'Administration',
        'LBL_CRMS_USER_PREF_SETTING',
        'LBL_CRMS_USER_PREF_SETTING_DESC',
        'javascript:parent.SUGAR.App.router.navigate("Accounts/layout/crms-user-pref-settings", {trigger: true});',
    );

    $admin_group_header[] = array(
        'LBL_CRMS_UTILS_ADMIN_SECTION_HEADER',
        '',
        false,
        $admin_option_defs, 
        'LBL_CRMS_UTILS_ADMIN_SECTION_DESC'
    );
?>
<?php
// Merged from custom/Extension/modules/Administration/Ext/Administration/Marketo.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/
$admin_option_defs = array();
$admin_option_defs['Administration']['info'] =
    array(
        'ActivityLogs',
        'LBL_MARKETO_INFO_TITLE',
        'LBL_MARKETO_INFO_DESC',
        'javascript:parent.SUGAR.App.router.navigate("ActivityLogs/layout/marketo-information", {trigger: true});'
    );

$admin_option_defs['Administration']['schema'] =
    array(
        'ActivityLogs',
        'LBL_MARKETO_SCHEMA_TITLE',
        'LBL_MARKETO_SCHEMA_DESC',
        'javascript:parent.SUGAR.App.router.navigate("ActivityLogs/layout/marketo-schema", {trigger: true});'
    );

$admin_option_defs['Administration']['marketo_config'] =
    array(
        'ActivityLogs',
        'LBL_MARKETO_TITLE',
        'LBL_MARKETO_DESC',
        'javascript:parent.SUGAR.App.router.navigate("ActivityLogs/layout/marketo-reset", {trigger: true});'
    );

$exists = false;
$count = 0;
foreach ($admin_group_header as $header) {
    if ($header[0] == 'LBL_MARKETO_CONFIG_TITLE') {
        $exists = true;
        break;
    }
    $count++;
}

$admin_group_header[($exists) ? $count : ""] = array('LBL_MARKETO_CONFIG_TITLE', '', false, $admin_option_defs);

?>
