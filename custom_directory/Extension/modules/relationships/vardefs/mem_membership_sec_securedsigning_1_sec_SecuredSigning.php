<?php
// created: 2019-03-07 19:41:54
$dictionary["sec_SecuredSigning"]["fields"]["mem_membership_sec_securedsigning_1"] = array (
  'name' => 'mem_membership_sec_securedsigning_1',
  'type' => 'link',
  'relationship' => 'mem_membership_sec_securedsigning_1',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => 'mem_Membership',
  'side' => 'right',
  'vname' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_SEC_SECUREDSIGNING_TITLE',
  'id_name' => 'mem_membership_sec_securedsigning_1mem_membership_ida',
  'link-type' => 'one',
);
$dictionary["sec_SecuredSigning"]["fields"]["mem_membership_sec_securedsigning_1_name"] = array (
  'name' => 'mem_membership_sec_securedsigning_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_sec_securedsigning_1mem_membership_ida',
  'link' => 'mem_membership_sec_securedsigning_1',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["sec_SecuredSigning"]["fields"]["mem_membership_sec_securedsigning_1mem_membership_ida"] = array (
  'name' => 'mem_membership_sec_securedsigning_1mem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_SEC_SECUREDSIGNING_TITLE_ID',
  'id_name' => 'mem_membership_sec_securedsigning_1mem_membership_ida',
  'link' => 'mem_membership_sec_securedsigning_1',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
