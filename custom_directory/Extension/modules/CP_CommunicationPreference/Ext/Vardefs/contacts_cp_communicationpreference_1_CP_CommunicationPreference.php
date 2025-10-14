<?php
// created: 2017-11-22 16:31:02
$dictionary["CP_CommunicationPreference"]["fields"]["contacts_cp_communicationpreference_1"] = array (
  'name' => 'contacts_cp_communicationpreference_1',
  'type' => 'link',
  'relationship' => 'contacts_cp_communicationpreference_1',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'side' => 'right',
  'vname' => 'LBL_CONTACTS_CP_COMMUNICATIONPREFERENCE_1_FROM_CP_COMMUNICATIONPREFERENCE_TITLE',
  'id_name' => 'contacts_cp_communicationpreference_1contacts_ida',
  'link-type' => 'one',
);
$dictionary["CP_CommunicationPreference"]["fields"]["contacts_cp_communicationpreference_1_name"] = array (
  'name' => 'contacts_cp_communicationpreference_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_CONTACTS_CP_COMMUNICATIONPREFERENCE_1_FROM_CONTACTS_TITLE',
  'save' => true,
  'id_name' => 'contacts_cp_communicationpreference_1contacts_ida',
  'link' => 'contacts_cp_communicationpreference_1',
  'table' => 'contacts',
  'module' => 'Contacts',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["CP_CommunicationPreference"]["fields"]["contacts_cp_communicationpreference_1contacts_ida"] = array (
  'name' => 'contacts_cp_communicationpreference_1contacts_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_CONTACTS_CP_COMMUNICATIONPREFERENCE_1_FROM_CP_COMMUNICATIONPREFERENCE_TITLE_ID',
  'id_name' => 'contacts_cp_communicationpreference_1contacts_ida',
  'link' => 'contacts_cp_communicationpreference_1',
  'table' => 'contacts',
  'module' => 'Contacts',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
