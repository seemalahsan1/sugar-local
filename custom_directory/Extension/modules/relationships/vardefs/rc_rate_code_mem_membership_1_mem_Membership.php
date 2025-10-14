<?php
// created: 2017-09-01 13:18:26
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1"] = array (
  'name' => 'rc_rate_code_mem_membership_1',
  'type' => 'link',
  'relationship' => 'rc_rate_code_mem_membership_1',
  'source' => 'non-db',
  'module' => 'RC_Rate_Code',
  'bean_name' => 'RC_Rate_Code',
  'side' => 'right',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link-type' => 'one',
);
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1_name"] = array (
  'name' => 'rc_rate_code_mem_membership_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_RC_RATE_CODE_TITLE',
  'save' => true,
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link' => 'rc_rate_code_mem_membership_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'name',
);
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1rc_rate_code_ida"] = array (
  'name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE_ID',
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link' => 'rc_rate_code_mem_membership_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
