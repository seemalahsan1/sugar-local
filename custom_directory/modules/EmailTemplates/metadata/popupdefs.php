<?php
$popupMeta = array (
    'moduleMain' => 'EmailTemplates',
    'varName' => 'EmailTemplates',
    'orderBy' => 'emailtemplates.name',
    'whereClauses' => array (
  'name' => 'emailtemplates.name',
),
    'searchInputs' => array (
  0 => 'emailtemplates_number',
  1 => 'name',
  2 => 'priority',
  3 => 'status',
),
    'listviewdefs' => array (
  'NAME' => 
  array (
    'width' => 10,
    'label' => 'LBL_NAME',
    'link' => true,
    'default' => true,
    'name' => 'name',
  ),
  'DESCRIPTION' => 
  array (
    'width' => 10,
    'default' => true,
    'sortable' => false,
    'label' => 'LBL_DESCRIPTION',
    'name' => 'description',
  ),
  'CREATED_BY_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'readonly' => true,
    'label' => 'LBL_CREATED',
    'id' => 'CREATED_BY',
    'width' => 10,
    'default' => true,
  ),
  'DATE_MODIFIED' => 
  array (
    'width' => 10,
    'default' => true,
    'label' => 'LBL_DATE_MODIFIED',
    'name' => 'date_modified',
  ),
  'HAS_VARIABLES' => 
  array (
    'type' => 'bool',
    'default' => true,
    'readonly' => true,
    'label' => 'LBL_TEMPLATE_HAS_VARIABLES',
    'width' => 10,
  ),
),
);
