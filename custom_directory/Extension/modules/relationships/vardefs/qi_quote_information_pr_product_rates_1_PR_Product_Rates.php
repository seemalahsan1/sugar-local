<?php
// created: 2019-03-07 18:07:23
$dictionary["PR_Product_Rates"]["fields"]["qi_quote_information_pr_product_rates_1"] = array (
  'name' => 'qi_quote_information_pr_product_rates_1',
  'type' => 'link',
  'relationship' => 'qi_quote_information_pr_product_rates_1',
  'source' => 'non-db',
  'module' => 'QI_Quote_Information',
  'bean_name' => 'QI_Quote_Information',
  'side' => 'right',
  'vname' => 'LBL_QI_QUOTE_INFORMATION_PR_PRODUCT_RATES_1_FROM_PR_PRODUCT_RATES_TITLE',
  'id_name' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
  'link-type' => 'one',
);
$dictionary["PR_Product_Rates"]["fields"]["qi_quote_information_pr_product_rates_1_name"] = array (
  'name' => 'qi_quote_information_pr_product_rates_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_QI_QUOTE_INFORMATION_PR_PRODUCT_RATES_1_FROM_QI_QUOTE_INFORMATION_TITLE',
  'save' => true,
  'id_name' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
  'link' => 'qi_quote_information_pr_product_rates_1',
  'table' => 'qi_quote_information',
  'module' => 'QI_Quote_Information',
  'rname' => 'name',
);
$dictionary["PR_Product_Rates"]["fields"]["qi_quote_information_pr_product_rates_1qi_quote_information_ida"] = array (
  'name' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_QI_QUOTE_INFORMATION_PR_PRODUCT_RATES_1_FROM_PR_PRODUCT_RATES_TITLE_ID',
  'id_name' => 'qi_quote_information_pr_product_rates_1qi_quote_information_ida',
  'link' => 'qi_quote_information_pr_product_rates_1',
  'table' => 'qi_quote_information',
  'module' => 'QI_Quote_Information',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
