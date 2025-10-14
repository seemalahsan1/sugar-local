<?php
// created: 2019-01-30 13:52:08
$viewdefs['sec_SecuredSigning']['base']['view']['subpanel-for-mem_membership-mem_membership_sec_securedsigning_1'] = array (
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
          'label' => 'LBL_NAME',
          'enabled' => true,
          'default' => true,
          'name' => 'name',
          'link' => true,
        ),
        1 => 
        array (
          'name' => 'status_c',
          'label' => 'LBL_STATUS',
          'enabled' => true,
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
          'name' => 'mem_membership_sec_securedsigning_1_name',
          'label' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_MEM_MEMBERSHIP_TITLE',
          'enabled' => true,
          'id' => 'MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1MEM_MEMBERSHIP_IDA',
          'link' => true,
          'sortable' => false,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'signing_summary_c',
          'label' => 'LBL_SIGNING_SUMMARY',
          'enabled' => true,
          'sortable' => false,
          'default' => true,
        ),
        5 => 
        array (
          'name' => 'no_of_documents_sent_c',
          'label' => 'LBL_NO_OF_DOCUMENTS_SENT',
          'enabled' => true,
          'default' => true,
        ),
        6 => 
        array (
          'name' => 'no_of_documents_signed_c',
          'label' => 'LBL_NO_OF_DOCUMENTS_SIGNED',
          'enabled' => true,
          'default' => true,
        ),
        7 => 
        array (
          'name' => 'failure_reason_c',
          'label' => 'LBL_FAILURE_REASON',
          'enabled' => true,
          'sortable' => false,
          'default' => true,
        ),
        8 => 
        array (
          'label' => 'LBL_DATE_MODIFIED',
          'enabled' => true,
          'default' => true,
          'name' => 'date_modified',
        ),
      ),
    ),
  ),
  'orderBy' => 
  array (
    'field' => 'date_modified',
    'direction' => 'desc',
  ),
  'type' => 'subpanel-list',
);