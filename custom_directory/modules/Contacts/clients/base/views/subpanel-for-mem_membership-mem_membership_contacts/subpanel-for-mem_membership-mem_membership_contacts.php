<?php
// created: 2017-08-31 13:20:10
$viewdefs['Contacts']['base']['view']['subpanel-for-mem_membership-mem_membership_contacts'] = array (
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
          'name' => 'relationship_code_c',
          'label' => 'LBL_RELATIONSHIP_CODE',
          'enabled' => true,
          'default' => true,
        ),
        2 => 
        array (
          'name' => 'gender_c',
          'label' => 'LBL_GENDER',
          'enabled' => true,
          'default' => true,
        ),
        3 => 
        array (
          'name' => 'membership_person_status_c',
          'label' => 'LBL_MEMBERSHIP_PERSON_STATUS',
          'enabled' => true,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'membership_joining_date_c',
          'label' => 'LBL_MEMBERSHIP_JOINING_DATE',
          'enabled' => true,
          'default' => true,
        ),
        5 => 
        array (
          'name' => 'membership_effective_date_c',
          'label' => 'LBL_MEMBERSHIP_EFFECTIVE_DATE',
          'enabled' => true,
          'default' => true,
        ),
        6 => 
        array (
          'name' => 'phone_work',
          'label' => 'LBL_LIST_PHONE',
          'enabled' => true,
          'default' => true,
        ),
      ),
    ),
  ),
  'type' => 'subpanel-list',
);