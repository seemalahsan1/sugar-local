<?php
$viewdefs['Contacts'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'list' => 
      array (
        'panels' => 
        array (
          0 => 
          array (
            'label' => 'LBL_PANEL_1',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'name',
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
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
                'enabled' => true,
                'readonly' => true,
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
                'name' => 'mem_membership_contacts_name',
                'label' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_MEM_MEMBERSHIP_TITLE',
                'enabled' => true,
                'id' => 'MEM_MEMBERSHIP_CONTACTSMEM_MEMBERSHIP_IDA',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'leads_contacts_1_name',
                'label' => 'LBL_LEADS_CONTACTS_1_FROM_LEADS_TITLE',
                'enabled' => true,
                'id' => 'LEADS_CONTACTS_1LEADS_IDA',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'email',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'birthdate',
                'label' => 'LBL_BIRTHDATE',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'phone_mobile',
                'label' => 'LBL_MOBILE_PHONE',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
                'enabled' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'phone_other',
                'enabled' => true,
                'default' => true,
                'selected' => false,
              ),
              10 => 
              array (
                'name' => 'assistant_phone',
                'enabled' => true,
                'default' => true,
                'selected' => false,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
