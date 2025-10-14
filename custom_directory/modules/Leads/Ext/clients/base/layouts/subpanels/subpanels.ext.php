<?php
// WARNING: The contents of this file are auto-generated.


// created: 2017-08-16 15:10:37
$viewdefs['Leads']['base']['layout']['subpanels']['components'][] = array (
  'layout' => 'subpanel',
  'label' => 'LBL_LEADS_CONTACTS_1_FROM_CONTACTS_TITLE',
  'context' => 
  array (
    'link' => 'leads_contacts_1',
  ),
);

// created: 2017-12-04 17:07:43
$viewdefs['Leads']['base']['layout']['subpanels']['components'][] = array (
  'layout' => 'subpanel',
  'label' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE',
  'context' => 
  array (
    'link' => 'leads_crd_cardtoken_1',
  ),
);

// created: 2018-04-17 10:12:03
$viewdefs['Leads']['base']['layout']['subpanels']['components'][] = array (
  'layout' => 'subpanel',
  'label' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE',
  'context' => 
  array (
    'link' => 'leads_rq_rate_quote_1',
  ),
);

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/
$viewdefs['Leads']['base']['layout']['subpanels']['components'][] =
    array(
        'layout' => 'subpanel',
        'label' => 'LBL_ACTIVITY_LOGS_TITLE',
        'context' => array(
            'link' => 'activity_logs',
            'override_subpanel_list_view' => 'subpanel-for-leads',
        ),
    );

//auto-generated file DO NOT EDIT
$viewdefs['Leads']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'archived_emails',
  'view' => 'subpanel-for-leads-archived_emails',
);


//auto-generated file DO NOT EDIT
$viewdefs['Leads']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'leads_contacts_1',
  'view' => 'subpanel-for-leads-leads_contacts_1',
);


//auto-generated file DO NOT EDIT
$viewdefs['Leads']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'leads_crd_cardtoken_1',
  'view' => 'subpanel-for-leads-leads_crd_cardtoken_1',
);


//auto-generated file DO NOT EDIT
$viewdefs['Leads']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'leads_rq_rate_quote_1',
  'view' => 'subpanel-for-leads-leads_rq_rate_quote_1',
);


//auto-generated file DO NOT EDIT
$viewdefs['Leads']['base']['layout']['subpanels']['components'][]['override_subpanel_list_view'] = array (
  'link' => 'opportunity',
  'view' => 'subpanel-for-leads-opportunity',
);
