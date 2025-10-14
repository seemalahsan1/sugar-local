<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/notes_sign_signatories_1_sign_Signatories.php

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

?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_document_url_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sign_Signatories']['fields']['document_url_c']['labelValue']='Document URL';
$dictionary['sign_Signatories']['fields']['document_url_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['document_url_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_signing_key_c.php

 // created: 2019-03-07 19:27:52
$dictionary['sign_Signatories']['fields']['signing_key_c']['labelValue']='Signing Key';
$dictionary['sign_Signatories']['fields']['signing_key_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['signing_key_c']['enforced']='';
$dictionary['sign_Signatories']['fields']['signing_key_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_signature_order_c.php

 // created: 2019-03-07 19:27:52
$dictionary['sign_Signatories']['fields']['signature_order_c']['labelValue']='Signature Order';
$dictionary['sign_Signatories']['fields']['signature_order_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['signature_order_c']['enforced']='';
$dictionary['sign_Signatories']['fields']['signature_order_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_first_name_c.php

 // created: 2019-03-07 19:27:52
$dictionary['sign_Signatories']['fields']['first_name_c']['labelValue']='First Name';
$dictionary['sign_Signatories']['fields']['first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['first_name_c']['enforced']='';
$dictionary['sign_Signatories']['fields']['first_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_last_name_c.php

 // created: 2019-03-07 19:27:52
$dictionary['sign_Signatories']['fields']['last_name_c']['labelValue']='Last Name';
$dictionary['sign_Signatories']['fields']['last_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['last_name_c']['enforced']='';
$dictionary['sign_Signatories']['fields']['last_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/sugarfield_email_c.php

 // created: 2019-03-07 19:27:52
$dictionary['sign_Signatories']['fields']['email_c']['labelValue']='Email';
$dictionary['sign_Signatories']['fields']['email_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sign_Signatories']['fields']['email_c']['enforced']='';
$dictionary['sign_Signatories']['fields']['email_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sign_Signatories/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['sign_Signatories']['full_text_search']=false;

?>
