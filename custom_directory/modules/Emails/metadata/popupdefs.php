<?php
$popupMeta = array (
    'moduleMain' => 'Email',
    'varName' => 'EMAIL',
    'orderBy' => 'name',
    'whereClauses' => array (
  'have_read_c' => 'emails_cstm.have_read_c',
),
    'searchInputs' => array (
  3 => 'have_read_c',
),
    'searchdefs' => array (
  'have_read_c' => 
  array (
    'type' => 'bool',
    'label' => 'LBL_HAVE_READ',
    'width' => 10,
    'name' => 'have_read_c',
  ),
),
    'listviewdefs' => array (
  'NAME' => 
  array (
    'type' => 'name',
    'label' => 'LBL_SUBJECT',
    'width' => 10,
    'default' => true,
  ),
  'STATE' => 
  array (
    'type' => 'enum',
    'default' => true,
    'label' => 'LBL_EMAIL_STATE',
    'width' => 10,
  ),
  'HAVE_READ_C' => 
  array (
    'type' => 'bool',
    'default' => true,
    'label' => 'LBL_HAVE_READ',
    'width' => 10,
  ),
  'DATE_SENT' => 
  array (
    'type' => 'datetime',
    'label' => 'LBL_DATE_SENT',
    'width' => 10,
    'default' => true,
  ),
  'ASSIGNED_USER_NAME' => 
  array (
    'link' => true,
    'type' => 'relate',
    'label' => 'LBL_ASSIGNED_TO',
    'id' => 'ASSIGNED_USER_ID',
    'width' => 10,
    'default' => true,
  ),
),
);
