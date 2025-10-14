<?php
$popupMeta = array (
    'moduleMain' => 'LL_Life_Lead',
    'varName' => 'LL_Life_Lead',
    'orderBy' => 'll_life_lead.first_name, ll_life_lead.last_name',
    'whereClauses' => array (
  'first_name' => 'll_life_lead.first_name',
  'last_name' => 'll_life_lead.last_name',
  'address_city' => 'll_life_lead.address_city',
  'created_by_name' => 'll_life_lead.created_by_name',
  'do_not_call' => 'll_life_lead.do_not_call',
  'email' => 'll_life_lead.email',
  'life_date_of_birth_c' => 'll_life_lead_cstm.life_date_of_birth_c',
  'favorites_only' => 'll_life_lead.favorites_only',
),
    'searchInputs' => array (
  0 => 'first_name',
  1 => 'last_name',
  2 => 'address_city',
  3 => 'created_by_name',
  4 => 'do_not_call',
  5 => 'email',
  6 => 'life_date_of_birth_c',
  7 => 'favorites_only',
),
    'searchdefs' => array (
  'first_name' => 
  array (
    'name' => 'first_name',
    'width' => 10,
  ),
  'last_name' => 
  array (
    'name' => 'last_name',
    'width' => 10,
  ),
  'address_city' => 
  array (
    'name' => 'address_city',
    'width' => 10,
  ),
  'created_by_name' => 
  array (
    'name' => 'created_by_name',
    'width' => 10,
  ),
  'do_not_call' => 
  array (
    'name' => 'do_not_call',
    'width' => 10,
  ),
  'email' => 
  array (
    'name' => 'email',
    'width' => 10,
  ),
  'life_date_of_birth_c' => 
  array (
    'readonly_formula' => '',
    'readonly' => false,
    'type' => 'date',
    'label' => 'LBL_LIFE_DATE_OF_BIRTH',
    'width' => 10,
    'name' => 'life_date_of_birth_c',
  ),
  'favorites_only' => 
  array (
    'name' => 'favorites_only',
    'label' => 'LBL_FAVORITES_FILTER',
    'type' => 'bool',
    'width' => 10,
  ),
),
);
