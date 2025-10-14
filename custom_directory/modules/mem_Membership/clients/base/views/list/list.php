<?php
$module_name = 'mem_Membership';
$viewdefs[$module_name] = 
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
                'label' => 'LBL_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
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
                'name' => 'membership_id',
                'label' => 'LBL_MEMBERSHIP_ID',
                'enabled' => true,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
                'enabled' => true,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'membership_id_range_code',
                'label' => 'LBL_MEMBERSHIP_ID_RANGE_CODE',
                'enabled' => true,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'membership_frequency',
                'label' => 'LBL_MEMBERSHIP_FREQUENCY',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'mem_membership_leads_name',
                'label' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE',
                'enabled' => true,
                'id' => 'MEM_MEMBERSHIP_LEADSLEADS_IDB',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'join_date',
                'label' => 'LBL_JOIN_DATE',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'paid_to_date',
                'label' => 'LBL_PAID_TO_DATE',
                'enabled' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'due_date',
                'label' => 'LBL_DUE_DATE',
                'enabled' => true,
                'default' => true,
              ),
              10 => 
              array (
                'name' => 'cover_status',
                'label' => 'LBL_COVER_STATUS',
                'enabled' => true,
                'default' => true,
              ),
              11 => 
              array (
                'name' => 'rc_rate_code_mem_membership_1_name',
                'label' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_RC_RATE_CODE_TITLE',
                'enabled' => true,
                'id' => 'RC_RATE_CODE_MEM_MEMBERSHIP_1RC_RATE_CODE_IDA',
                'link' => true,
                'sortable' => false,
                'default' => false,
              ),
              12 => 
              array (
                'name' => 'team_name',
                'label' => 'LBL_TEAM',
                'default' => false,
                'enabled' => true,
              ),
            ),
          ),
        ),
        'orderBy' => 
        array (
          'field' => 'date_modified',
          'direction' => 'desc',
        ),
      ),
    ),
  ),
);
