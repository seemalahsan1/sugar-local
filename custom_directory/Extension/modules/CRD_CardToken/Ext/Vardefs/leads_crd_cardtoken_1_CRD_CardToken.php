<?php
// created: 2017-12-04 17:07:43
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1"] = array (
  'name' => 'leads_crd_cardtoken_1',
  'type' => 'link',
  'relationship' => 'leads_crd_cardtoken_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'side' => 'right',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE',
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link-type' => 'one',
);
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1_name"] = array (
  'name' => 'leads_crd_cardtoken_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link' => 'leads_crd_cardtoken_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["CRD_CardToken"]["fields"]["leads_crd_cardtoken_1leads_ida"] = array (
  'name' => 'leads_crd_cardtoken_1leads_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE_ID',
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link' => 'leads_crd_cardtoken_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
