<?php
// created: 2017-08-17 09:28:54
$dictionary["mem_membership_leads"] = array (
  'true_relationship_type' => 'one-to-one',
  'relationships' => 
  array (
    'mem_membership_leads' => 
    array (
      'lhs_module' => 'mem_Membership',
      'lhs_table' => 'mem_membership',
      'lhs_key' => 'id',
      'rhs_module' => 'Leads',
      'rhs_table' => 'leads',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'mem_membership_leads_c',
      'join_key_lhs' => 'mem_membership_leadsmem_membership_ida',
      'join_key_rhs' => 'mem_membership_leadsleads_idb',
    ),
  ),
  'table' => 'mem_membership_leads_c',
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
    'mem_membership_leadsmem_membership_ida' => 
    array (
      'name' => 'mem_membership_leadsmem_membership_ida',
      'type' => 'id',
    ),
    'mem_membership_leadsleads_idb' => 
    array (
      'name' => 'mem_membership_leadsleads_idb',
      'type' => 'id',
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'idx_mem_membership_leads_pk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_mem_membership_leads_ida1_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'mem_membership_leadsmem_membership_ida',
        1 => 'deleted',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_mem_membership_leads_idb2_deleted',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'mem_membership_leadsleads_idb',
        1 => 'deleted',
      ),
    ),
  ),
);