<?php
$popupMeta = array (
    'moduleMain' => 'QL_QuickLinks',
    'varName' => 'QL_QuickLinks',
    'orderBy' => 'ql_quicklinks.name',
    'whereClauses' => array (
  'name' => 'ql_quicklinks.name',
  'linkurl_c' => 'ql_quicklinks_cstm.linkurl_c',
  'date_modified' => 'ql_quicklinks.date_modified',
  'favorites_only' => 'ql_quicklinks.favorites_only',
),
    'searchInputs' => array (
  1 => 'name',
  4 => 'linkurl_c',
  5 => 'date_modified',
  6 => 'favorites_only',
),
    'searchdefs' => array (
  'name' => 
  array (
    'name' => 'name',
    'width' => 10,
  ),
  'linkurl_c' => 
  array (
    'type' => 'url',
    'label' => 'LBL_LINKURL',
    'width' => 10,
    'name' => 'linkurl_c',
  ),
  'date_modified' => 
  array (
    'type' => 'datetime',
    'studio' => 
    array (
      'portaleditview' => false,
    ),
    'readonly' => true,
    'label' => 'LBL_DATE_MODIFIED',
    'width' => 10,
    'name' => 'date_modified',
  ),
  'favorites_only' => 
  array (
    'name' => 'favorites_only',
    'label' => 'LBL_FAVORITES_FILTER',
    'type' => 'bool',
    'width' => 10,
  ),
),
    'listviewdefs' => array (
  'NAME' => 
  array (
    'width' => 10,
    'label' => 'LBL_NAME',
    'default' => true,
    'link' => true,
    'name' => 'name',
  ),
  'LINKURL_C' => 
  array (
    'type' => 'url',
    'default' => true,
    'label' => 'LBL_LINKURL',
    'width' => 10,
  ),
  'DATE_MODIFIED' => 
  array (
    'type' => 'datetime',
    'studio' => 
    array (
      'portaleditview' => false,
    ),
    'readonly' => true,
    'label' => 'LBL_DATE_MODIFIED',
    'width' => 10,
    'default' => true,
  ),
),
);
