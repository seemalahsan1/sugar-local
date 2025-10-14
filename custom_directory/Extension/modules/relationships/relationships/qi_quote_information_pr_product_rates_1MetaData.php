<?php
// created: 2019-03-07 18:07:23
$dictionary["qi_quote_information_pr_product_rates_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'qi_quote_information_pr_product_rates_1' => 
    array (
      'lhs_module' => 'QI_Quote_Information',
      'lhs_table' => 'qi_quote_information',
      'lhs_key' => 'id',
      'rhs_module' => 'PR_Product_Rates',
      'rhs_table' => 'pr_product_rates',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'qi_quote_information_pr_product_rates_1_c',
      'join_key_lhs' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
      'join_key_rhs' => 'qi_quote_information_pr_product_rates_1pr_product_rates_idb',
    ),
  ),
  'table' => 'qi_quote_information_pr_product_rates_1_c',
  'fields' => 
  array (
    'id' => 
    array (
      'name' => 'id',
      'type' => 'id',
    ),
    'date_modified' => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    'deleted' => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'default' => 0,
    ),
    'qi_quote_information_pr_product_rates_1qi_quote_information_ida' => 
    array (
      'name' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
      'type' => 'id',
    ),
    'qi_quote_information_pr_product_rates_1pr_product_rates_idb' => 
    array (
      'name' => 'qi_quote_information_pr_product_rates_1pr_product_rates_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_qi_quote_information_pr_product_rates_1_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_qi_quote_information_pr_product_rates_1_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_qi_quote_information_pr_product_rates_1_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'qi_quote_information_pr_product_rates_1pr_product_rates_idb',
        1 => 'deleted',
      ),
    ),
    3 => 
    array (
      'name' => 'qi_quote_information_pr_product_rates_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'qi_quote_information_pr_product_rates_1pr_product_rates_idb',
      ),
    ),
  ),
);