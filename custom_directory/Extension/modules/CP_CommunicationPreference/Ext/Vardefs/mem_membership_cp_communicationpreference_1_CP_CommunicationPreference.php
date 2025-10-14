<?php
// created: 2017-11-22 16:31:30
$dictionary["CP_CommunicationPreference"]["fields"]["mem_membership_cp_communicationpreference_1"] = array (
  'name' => 'mem_membership_cp_communicationpreference_1',
  'type' => 'link',
  'relationship' => 'mem_membership_cp_communicationpreference_1',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => 'mem_Membership',
  'side' => 'right',
  'vname' => 'LBL_MEM_MEMBERSHIP_CP_COMMUNICATIONPREFERENCE_1_FROM_CP_COMMUNICATIONPREFERENCE_TITLE',
  'id_name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
  'link-type' => 'one',
);
$dictionary["CP_CommunicationPreference"]["fields"]["mem_membership_cp_communicationpreference_1_name"] = array (
  'name' => 'mem_membership_cp_communicationpreference_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CP_COMMUNICATIONPREFERENCE_1_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
  'link' => 'mem_membership_cp_communicationpreference_1',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["CP_CommunicationPreference"]["fields"]["mem_membership_cp_communicationpreference_1mem_membership_ida"] = array (
  'name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CP_COMMUNICATIONPREFERENCE_1_FROM_CP_COMMUNICATIONPREFERENCE_TITLE_ID',
  'id_name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
  'link' => 'mem_membership_cp_communicationpreference_1',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
