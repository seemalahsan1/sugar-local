<?php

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