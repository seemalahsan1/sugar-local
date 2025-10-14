<?php
$module_name = 'sec_SecuredSigning';
$viewdefs[$module_name] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'selection-list' => 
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
                'name' => 'mem_membership_sec_securedsigning_1_name',
                'label' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_MEM_MEMBERSHIP_TITLE',
                'enabled' => true,
                'id' => 'MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1MEM_MEMBERSHIP_IDA',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'expiry_date_c',
                'label' => 'LBL_EXPIRY_DATE',
                'enabled' => true,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'status_c',
                'label' => 'LBL_STATUS',
                'enabled' => true,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'failure_reason_c',
                'label' => 'LBL_FAILURE_REASON',
                'enabled' => true,
                'sortable' => false,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'signing_summary_c',
                'label' => 'LBL_SIGNING_SUMMARY',
                'enabled' => true,
                'sortable' => false,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'team_name',
                'label' => 'LBL_TEAM',
                'default' => true,
                'enabled' => true,
              ),
              7 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              8 => 
              array (
                'label' => 'LBL_DATE_MODIFIED',
                'enabled' => true,
                'default' => true,
                'name' => 'date_modified',
                'readonly' => true,
              ),
              9 => 
              array (
                'name' => 'no_of_documents_signed_c',
                'label' => 'LBL_NO_OF_DOCUMENTS_SIGNED',
                'enabled' => true,
                'default' => false,
              ),
              10 => 
              array (
                'name' => 'document_references_c',
                'label' => 'LBL_DOCUMENT_REFERENCES',
                'enabled' => true,
                'sortable' => false,
                'default' => false,
              ),
              11 => 
              array (
                'name' => 'no_of_documents_sent_c',
                'label' => 'LBL_NO_OF_DOCUMENTS_SENT',
                'enabled' => true,
                'default' => false,
              ),
              12 => 
              array (
                'name' => 'date_entered',
                'label' => 'LBL_DATE_ENTERED',
                'enabled' => true,
                'readonly' => true,
                'default' => false,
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
