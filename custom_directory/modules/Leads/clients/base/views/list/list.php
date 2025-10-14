<?php
$viewdefs['Leads'] = 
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
            'name' => 'panel_header',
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
                'readonly' => false,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'status',
                'type' => 'status',
                'label' => 'LBL_LIST_STATUS',
                'enabled' => true,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'agent_lead_score_c',
                'label' => 'LBL_AGENT_LEAD_SCORE_C',
                'enabled' => true,
                'readonly' => false,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'mem_membership_leads_name',
                'label' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE',
                'enabled' => true,
                'id' => 'MEM_MEMBERSHIP_LEADSMEM_MEMBERSHIP_IDA',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'frequency_c',
                'label' => 'LBL_FREQUENCY',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'join_date_c',
                'label' => 'LBL_JOIN_DATE',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'email',
                'label' => 'LBL_LIST_EMAIL_ADDRESS',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'phone_mobile',
                'label' => 'LBL_MOBILE_PHONE',
                'enabled' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'reference_no_c',
                'label' => 'LBL_REFERENCE_NO_C',
                'enabled' => true,
                'readonly' => false,
                'default' => true,
              ),
              10 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_LIST_ASSIGNED_USER',
                'enabled' => true,
                'default' => true,
              ),
              11 => 
              array (
                'name' => 'date_entered',
                'label' => 'LBL_DATE_ENTERED',
                'enabled' => true,
                'default' => true,
                'readonly' => true,
              ),
              12 => 
              array (
                'name' => 'debit_account_type_c',
                'label' => 'LBL_DEBIT_ACCOUNT_TYPE',
                'enabled' => true,
                'readonly' => false,
                'default' => true,
              ),
              13 => 
              array (
                'name' => 'lead_source',
                'label' => 'LBL_LEAD_SOURCE',
                'enabled' => true,
                'default' => false,
              ),
              14 => 
              array (
                'name' => 'lead_type_c',
                'label' => 'LBL_LEAD_TYPE_C',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              15 => 
              array (
                'name' => 'lead_priority_c',
                'label' => 'LBL_LEAD_PRIORITY',
                'enabled' => true,
                'default' => false,
              ),
              16 => 
              array (
                'name' => 'first_name',
                'label' => 'LBL_FIRST_NAME',
                'enabled' => true,
                'default' => false,
              ),
              17 => 
              array (
                'name' => 'account_name',
                'label' => 'LBL_LIST_ACCOUNT_NAME',
                'enabled' => true,
                'default' => false,
                'related_fields' => 
                array (
                  0 => 'account_id',
                  1 => 'converted',
                ),
              ),
              18 => 
              array (
                'name' => 'date_modified',
                'enabled' => true,
                'default' => false,
              ),
              19 => 
              array (
                'name' => 'effective_date_c',
                'label' => 'LBL_EFFECTIVE_DATE',
                'enabled' => true,
                'default' => false,
              ),
              20 => 
              array (
                'name' => 'middle_name_c',
                'label' => 'LBL_MIDDLE_NAME',
                'enabled' => true,
                'default' => false,
              ),
              21 => 
              array (
                'name' => 'cover_status_c',
                'label' => 'LBL_COVER_STATUS',
                'enabled' => true,
                'default' => false,
              ),
              22 => 
              array (
                'name' => 'phone_work',
                'label' => 'LBL_LIST_PHONE',
                'enabled' => true,
                'default' => false,
              ),
              23 => 
              array (
                'name' => 'last_name',
                'label' => 'LBL_LAST_NAME',
                'enabled' => true,
                'default' => false,
              ),
              24 => 
              array (
                'name' => 'mkto_id',
                'label' => 'LBL_MKTO_ID',
                'enabled' => true,
                'readonly' => true,
                'default' => false,
              ),
              25 => 
              array (
                'name' => 'hdyh_c',
                'label' => 'LBL_HDYH',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              26 => 
              array (
                'name' => 'membernumber_c',
                'label' => 'LBL_MEMBERNUMBER',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              27 => 
              array (
                'name' => 'bdm_type_c',
                'label' => 'LBL_BDM_TYPE',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              28 => 
              array (
                'name' => 'bdm_name_c',
                'label' => 'LBL_BDM_NAME',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              29 => 
              array (
                'name' => 'cover_notes_c',
                'label' => 'LBL_COVER_NOTES',
                'enabled' => true,
                'readonly' => false,
                'sortable' => false,
                'default' => false,
              ),
              30 => 
              array (
                'name' => 'have_claimed_c',
                'label' => 'LBL_HAVE_CLAIMED',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              31 => 
              array (
                'name' => 'have_oms_c',
                'label' => 'LBL_HAVE_OMS',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              32 => 
              array (
                'name' => 'sold_by_c',
                'label' => 'LBL_SOLD_BY',
                'enabled' => true,
                'readonly' => false,
                'id' => 'USER_ID_C',
                'link' => true,
                'sortable' => false,
                'default' => false,
              ),
              33 => 
              array (
                'name' => 'elidgability_c',
                'label' => 'LBL_ELIDGABILITY',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              34 => 
              array (
                'name' => 'date_of_event_c',
                'label' => 'LBL_DATE_OF_EVENT',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
              35 => 
              array (
                'name' => 'event_name_c',
                'label' => 'LBL_EVENT_NAME',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
