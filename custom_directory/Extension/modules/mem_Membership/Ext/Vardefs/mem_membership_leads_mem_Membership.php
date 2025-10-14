<?php
// created: 2017-08-17 09:28:55
$dictionary["mem_Membership"]["fields"]["mem_membership_leads"] = array (
  'name' => 'mem_membership_leads',
  'type' => 'link',
  'relationship' => 'mem_membership_leads',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE',
  'id_name' => 'mem_membership_leadsleads_idb',
);
$dictionary["mem_Membership"]["fields"]["mem_membership_leads_name"] = array (
  'name' => 'mem_membership_leads_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_leadsleads_idb',
  'link' => 'mem_membership_leads',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["mem_Membership"]["fields"]["mem_membership_leadsleads_idb"] = array (
  'name' => 'mem_membership_leadsleads_idb',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE_ID',
  'id_name' => 'mem_membership_leadsleads_idb',
  'link' => 'mem_membership_leads',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'left',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
