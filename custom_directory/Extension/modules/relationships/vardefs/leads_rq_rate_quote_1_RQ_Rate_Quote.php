<?php
// created: 2018-04-17 10:12:03
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1"] = array (
  'name' => 'leads_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'leads_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'side' => 'right',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE',
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link-type' => 'one',
);
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1_name"] = array (
  'name' => 'leads_rq_rate_quote_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link' => 'leads_rq_rate_quote_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1leads_ida"] = array (
  'name' => 'leads_rq_rate_quote_1leads_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE_ID',
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link' => 'leads_rq_rate_quote_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
