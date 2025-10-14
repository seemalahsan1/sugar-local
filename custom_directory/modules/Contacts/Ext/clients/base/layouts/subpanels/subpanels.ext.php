<?php
// WARNING: The contents of this file are auto-generated.


// created: 2017-11-22 16:31:02
$viewdefs['Contacts']['base']['layout']['subpanels']['components'][] = array (
  'layout' => 'subpanel',
  'label' => 'LBL_CONTACTS_CP_COMMUNICATIONPREFERENCE_1_FROM_CP_COMMUNICATIONPREFERENCE_TITLE',
  'context' => 
  array (
    'link' => 'contacts_cp_communicationpreference_1',
  ),
);

// created: 2018-05-24 17:13:07
$viewdefs['Contacts']['base']['layout']['subpanels']['components'][] = array (
  'layout' => 'subpanel',
  'label' => 'LBL_CONTACTS_LEADS_1_FROM_LEADS_TITLE',
  'context' => 
  array (
    'link' => 'contacts_leads_1',
  ),
);

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/
$viewdefs['Contacts']['base']['layout']['subpanels']['components'][] =
    array(
        'layout' => 'subpanel',
        'label' => 'LBL_ACTIVITY_LOGS_TITLE',
        'context' => array(
            'link' => 'activity_logs',
            'override_subpanel_list_view' => 'subpanel-for-leads',
        ),
    );


//auto-generated file DO NOT EDIT
$viewdefs['Contacts']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'opportunities',
  'view' => 'subpanel-for-contacts-opportunities',
);
