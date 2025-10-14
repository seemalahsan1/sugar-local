<?php
// created: 2017-08-17 09:28:55
$dictionary["Contact"]["fields"]["mem_membership_contacts"] = array (
  'name' => 'mem_membership_contacts',
  'type' => 'link',
  'relationship' => 'mem_membership_contacts',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_CONTACTS_TITLE',
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link-type' => 'one',
);
$dictionary["Contact"]["fields"]["mem_membership_contacts_name"] = array (
  'name' => 'mem_membership_contacts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link' => 'mem_membership_contacts',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["Contact"]["fields"]["mem_membership_contactsmem_membership_ida"] = array (
  'name' => 'mem_membership_contactsmem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_CONTACTS_TITLE_ID',
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link' => 'mem_membership_contacts',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
