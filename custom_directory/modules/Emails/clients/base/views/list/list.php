<?php
$viewdefs['Emails'] = 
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
                'name' => 'from_collection',
                'type' => 'from',
                'label' => 'LBL_LIST_FROM_ADDR',
                'enabled' => true,
                'default' => true,
                'readonly' => true,
                'sortable' => false,
                'fields' => 
                array (
                  0 => 'email_address_id',
                  1 => 'email_address',
                  2 => 'parent_type',
                  3 => 'parent_id',
                  4 => 'parent_name',
                  5 => 'invalid_email',
                  6 => 'opt_out',
                ),
              ),
              1 => 
              array (
                'name' => 'brand_c',
                'label' => 'LBL_BRAND_C',
                'enabled' => true,
                'readonly' => false,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'agent_lead_score_c',
                'label' => 'LBL_AGENT_LEAD_SCORE_C',
                'enabled' => true,
                'readonly' => false,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'name',
                'enabled' => true,
                'default' => true,
                'link' => 'true',
                'readonly' => true,
                'width' => 'xlarge',
                'related_fields' => 
                array (
                  0 => 'total_attachments',
                  1 => 'state',
                ),
              ),
              4 => 
              array (
                'name' => 'state',
                'label' => 'LBL_LIST_STATUS',
                'enabled' => true,
                'default' => true,
                'readonly' => true,
              ),
              5 => 
              array (
                'name' => 'have_read_c',
                'label' => 'LBL_HAVE_READ',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'have_read_needs_reply_c',
                'label' => 'LBL_HAVE_READ_NEEDS_REPLY_C',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'have_read_no_response_needed_c',
                'label' => 'LBL_HAVE_READ_NO_RESPONSE_NEEDED',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'type',
                'label' => 'LBL_LIST_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'date_sent',
                'label' => 'LBL_LIST_DATE_COLUMN',
                'enabled' => true,
                'default' => true,
                'readonly' => true,
              ),
              10 => 
              array (
                'name' => 'assigned_user_name',
                'target_record_key' => 'assigned_user_id',
                'target_module' => 'Employees',
                'enabled' => true,
                'default' => true,
              ),
              11 => 
              array (
                'name' => 'parent_name',
                'link' => true,
                'enabled' => true,
                'default' => true,
                'sortable' => false,
              ),
              12 => 
              array (
                'name' => 'from_addr_name',
                'label' => 'LBL_FROM',
                'enabled' => true,
                'default' => false,
              ),
              13 => 
              array (
                'name' => 'mailbox_name',
                'enabled' => true,
                'default' => false,
                'link' => false,
                'sortable' => false,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
