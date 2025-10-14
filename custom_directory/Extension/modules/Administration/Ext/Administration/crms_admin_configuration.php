<?php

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