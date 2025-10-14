<?php
// created: 2019-01-23 11:02:28
$dictionary["sign_Signatories"]["fields"]["notes_sign_signatories_1"] = array (
  'name' => 'notes_sign_signatories_1',
  'type' => 'link',
  'relationship' => 'notes_sign_signatories_1',
  'source' => 'non-db',
  'module' => 'Notes',
  'bean_name' => 'Note',
  'side' => 'right',
  'vname' => 'LBL_NOTES_SIGN_SIGNATORIES_1_FROM_SIGN_SIGNATORIES_TITLE',
  'id_name' => 'notes_sign_signatories_1notes_ida',
  'link-type' => 'one',
);
$dictionary["sign_Signatories"]["fields"]["notes_sign_signatories_1_name"] = array (
  'name' => 'notes_sign_signatories_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_NOTES_SIGN_SIGNATORIES_1_FROM_NOTES_TITLE',
  'save' => true,
  'id_name' => 'notes_sign_signatories_1notes_ida',
  'link' => 'notes_sign_signatories_1',
  'table' => 'notes',
  'module' => 'Notes',
  'rname' => 'name',
);
$dictionary["sign_Signatories"]["fields"]["notes_sign_signatories_1notes_ida"] = array (
  'name' => 'notes_sign_signatories_1notes_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_NOTES_SIGN_SIGNATORIES_1_FROM_SIGN_SIGNATORIES_TITLE_ID',
  'id_name' => 'notes_sign_signatories_1notes_ida',
  'link' => 'notes_sign_signatories_1',
  'table' => 'notes',
  'module' => 'Notes',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
