<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_failure_reason_c.php

 // created: 2019-03-07 19:27:50
$dictionary['sec_SecuredSigning']['fields']['failure_reason_c']['labelValue']='Failure Reason';
$dictionary['sec_SecuredSigning']['fields']['failure_reason_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['failure_reason_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['failure_reason_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_document_references_c.php

 // created: 2019-03-07 19:27:50
$dictionary['sec_SecuredSigning']['fields']['document_references_c']['labelValue']='Document References';
$dictionary['sec_SecuredSigning']['fields']['document_references_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['document_references_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['document_references_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_expiry_date_c.php

 // created: 2019-03-07 19:27:50
$dictionary['sec_SecuredSigning']['fields']['expiry_date_c']['labelValue']='Expiry Date';
$dictionary['sec_SecuredSigning']['fields']['expiry_date_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['expiry_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_no_of_documents_sent_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_sent_c']['labelValue']='No of Documents Sent';
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_sent_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_sent_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_sent_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_status_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sec_SecuredSigning']['fields']['status_c']['labelValue']='Status';
$dictionary['sec_SecuredSigning']['fields']['status_c']['dependency']='';
$dictionary['sec_SecuredSigning']['fields']['status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_payload_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sec_SecuredSigning']['fields']['payload_c']['labelValue']='Payload';
$dictionary['sec_SecuredSigning']['fields']['payload_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['payload_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['payload_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_signing_summary_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sec_SecuredSigning']['fields']['signing_summary_c']['labelValue']='Signing Summary';
$dictionary['sec_SecuredSigning']['fields']['signing_summary_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['signing_summary_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['signing_summary_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/sugarfield_no_of_documents_signed_c.php

 // created: 2019-03-07 19:27:51
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_signed_c']['labelValue']='No of Documents Signed';
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_signed_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_signed_c']['enforced']='';
$dictionary['sec_SecuredSigning']['fields']['no_of_documents_signed_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/mem_membership_sec_securedsigning_1_sec_SecuredSigning.php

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

?>
<?php
// Merged from custom/Extension/modules/sec_SecuredSigning/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['sec_SecuredSigning']['full_text_search']=false;

?>
