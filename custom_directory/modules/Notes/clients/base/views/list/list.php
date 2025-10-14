<?php
// created: 2021-06-15 18:31:25
$viewdefs['Notes']['base']['view']['list'] = array (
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
          'name' => 'documenttype_c',
          'label' => 'LBL_DOCUMENTTYPE_C',
          'enabled' => true,
          'default' => true,
        ),
        1 => 
        array (
          'name' => 'name',
          'label' => 'LBL_LIST_SUBJECT',
          'link' => true,
          'enabled' => true,
          'default' => true,
        ),
        2 => 
        array (
          'name' => 'mem_membership_notes_1_name',
          'label' => 'LBL_MEM_MEMBERSHIP_NOTES_1_FROM_MEM_MEMBERSHIP_TITLE',
          'enabled' => true,
          'id' => 'MEM_MEMBERSHIP_NOTES_1MEM_MEMBERSHIP_IDA',
          'link' => true,
          'sortable' => false,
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
          'name' => 'parent_name',
          'label' => 'LBL_LIST_RELATED_TO',
          'dynamic_module' => 'PARENT_TYPE',
          'id' => 'PARENT_ID',
          'link' => true,
          'enabled' => true,
          'default' => true,
          'sortable' => false,
          'ACLTag' => 'PARENT',
          'related_fields' => 
          array (
            0 => 'parent_id',
            1 => 'parent_type',
          ),
        ),
        6 => 
        array (
          'name' => 'date_entered',
          'enabled' => true,
          'default' => true,
        ),
        7 => 
        array (
          'name' => 'date_entered',
          'enabled' => true,
          'default' => true,
        ),
        8 => 
        array (
          'name' => 'date_modified',
          'enabled' => true,
          'default' => true,
        ),
        9 => 
        array (
          'name' => 'contact_name',
          'label' => 'LBL_LIST_CONTACT',
          'link' => true,
          'id' => 'CONTACT_ID',
          'module' => 'Contacts',
          'enabled' => true,
          'default' => false,
          'ACLTag' => 'CONTACT',
          'related_fields' => 
          array (
            0 => 'contact_id',
          ),
        ),
      ),
    ),
  ),
);