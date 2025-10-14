<?php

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

