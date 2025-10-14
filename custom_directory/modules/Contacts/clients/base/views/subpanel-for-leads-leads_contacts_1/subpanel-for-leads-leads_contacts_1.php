<?php
// created: 2021-10-28 17:36:43
$viewdefs['Contacts']['base']['view']['subpanel-for-leads-leads_contacts_1'] = array (
  'panels' => 
  array (
    0 => 
    array (
      'name' => 'panel_header',
      'label' => 'LBL_PANEL_1',
      'fields' => 
      array (
        0 => 
        array (
          'name' => 'full_name',
          'type' => 'fullname',
          'fields' => 
          array (
            0 => 'salutation',
            1 => 'first_name',
            2 => 'last_name',
          ),
          'link' => true,
          'label' => 'LBL_LIST_NAME',
          'enabled' => true,
          'default' => true,
        ),
        1 => 
        array (
          'name' => 'gender_c',
          'label' => 'LBL_GENDER',
          'enabled' => true,
          'default' => true,
        ),
        2 => 
        array (
          'name' => 'relationship_code_c',
          'label' => 'LBL_RELATIONSHIP_CODE',
          'enabled' => true,
          'default' => true,
        ),
        3 => 
        array (
          'name' => 'birthdate',
          'label' => 'LBL_BIRTHDATE',
          'enabled' => true,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'phone_mobile',
          'label' => 'LBL_MOBILE_PHONE',
          'enabled' => true,
          'default' => true,
        ),
        5 => 
        array (
          'name' => 'age_c',
          'label' => 'LBL_AGE',
          'enabled' => true,
          'default' => true,
        ),
        6 => 
        array (
          'name' => 'lhc_age_c',
          'label' => 'LBL_LHC_AGE',
          'enabled' => true,
          'default' => true,
        ),
        7 => 
        array (
          'name' => 'previous_healthfund_c',
          'label' => 'LBL_PREVIOUS_HEALTHFUND',
          'enabled' => true,
          'readonly' => false,
          'default' => true,
        ),
        8 => 
        array (
          'name' => 'date_modified',
          'label' => 'LBL_DATE_MODIFIED',
          'enabled' => true,
          'readonly' => true,
          'default' => true,
        ),
        9 => 
        array (
          'name' => 'date_entered',
          'label' => 'LBL_DATE_ENTERED',
          'enabled' => true,
          'readonly' => true,
          'default' => true,
        ),
      ),
    ),
  ),
  'type' => 'subpanel-list',
);