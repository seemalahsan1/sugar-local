<?php
// created: 2017-09-01 13:18:06
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1"] = array (
  'name' => 'rc_rate_code_leads_1',
  'type' => 'link',
  'relationship' => 'rc_rate_code_leads_1',
  'source' => 'non-db',
  'module' => 'RC_Rate_Code',
  'bean_name' => 'RC_Rate_Code',
  'side' => 'right',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link-type' => 'one',
);
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1_name"] = array (
  'name' => 'rc_rate_code_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_RC_RATE_CODE_TITLE',
  'save' => true,
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link' => 'rc_rate_code_leads_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1rc_rate_code_ida"] = array (
  'name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_LEADS_TITLE_ID',
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link' => 'rc_rate_code_leads_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
