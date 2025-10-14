<?php
// created: ' . date('Y-m-d H:i:s')
$viewdefs['Notes']['base']['view']['subpanel-for-mem_membership-mem_membership_notes_1']=array (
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
          'label' => 'LBL_LIST_SUBJECT',
          'enabled' => true,
          'default' => true,
          'name' => 'name',
          'link' => true,
        ),
        1 => 
        array (
          'name' => 'attachment_list',
          'label' => 'LBL_ATTACHMENTS',
          'enabled' => true,
          'default' => true,
        ),
        2 => 
        array (
          'name' => 'documenttype_c',
          'label' => 'LBL_DOCUMENTTYPE_C',
          'enabled' => true,
          'default' => true,
        ),
        3 => 
        array (
          'name' => 'note_status_c',
          'label' => 'LBL_NOTE_STATUS_C',
          'enabled' => true,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'signing_status_c',
          'label' => 'LBL_SIGNING_STATUS_C',
          'enabled' => true,
          'default' => true,
        ),
        5 => 
        array (
          'name' => 'e5_email_sent_c',
          'label' => 'LBL_E5_EMAIL_SENT_C',
          'enabled' => true,
          'default' => true,
        ),
        6 => 
        array (
          'name' => 'e5_expire_email_sent_c',
          'label' => 'LBL_E5_EXPIRE_EMAIL_SENT_C',
          'enabled' => true,
          'default' => true,
        ),
        7 => 
        array (
          'label' => 'LBL_LIST_DATE_ENTERED',
          'enabled' => true,
          'default' => true,
          'name' => 'date_entered',
        ),
        8 => 
        array (
          'label' => 'LBL_LIST_DATE_MODIFIED',
          'enabled' => true,
          'default' => true,
          'name' => 'date_modified',
        ),
      ),
    ),
  ),
  'type' => 'subpanel-list',
);