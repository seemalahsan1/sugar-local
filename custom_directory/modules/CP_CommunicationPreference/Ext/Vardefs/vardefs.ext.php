<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_communicationgroupid_c.php

 // created: 2017-11-22 16:21:16
$dictionary['CP_CommunicationPreference']['fields']['communicationgroupid_c']['labelValue']='CommunicationGroupId';
$dictionary['CP_CommunicationPreference']['fields']['communicationgroupid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CP_CommunicationPreference']['fields']['communicationgroupid_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['communicationgroupid_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_communicationmediumid_c.php

 // created: 2017-11-22 16:21:57
$dictionary['CP_CommunicationPreference']['fields']['communicationmediumid_c']['labelValue']='CommunicationMediumId';
$dictionary['CP_CommunicationPreference']['fields']['communicationmediumid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CP_CommunicationPreference']['fields']['communicationmediumid_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['communicationmediumid_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_groupid_description_c.php

 // created: 2017-11-23 13:00:27
$dictionary['CP_CommunicationPreference']['fields']['groupid_description_c']['labelValue']='GroupID Description';
$dictionary['CP_CommunicationPreference']['fields']['groupid_description_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CP_CommunicationPreference']['fields']['groupid_description_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['groupid_description_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/mem_membership_cp_communicationpreference_1_CP_CommunicationPreference.php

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

?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_mediumid_description_c.php

 // created: 2017-11-23 13:01:14
$dictionary['CP_CommunicationPreference']['fields']['mediumid_description_c']['labelValue']='MediumID Description';
$dictionary['CP_CommunicationPreference']['fields']['mediumid_description_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CP_CommunicationPreference']['fields']['mediumid_description_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['mediumid_description_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/contacts_cp_communicationpreference_1_CP_CommunicationPreference.php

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

?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_isparticipating_c.php

 // created: 2017-11-22 16:21:32
$dictionary['CP_CommunicationPreference']['fields']['isparticipating_c']['labelValue']='IsParticipating';
$dictionary['CP_CommunicationPreference']['fields']['isparticipating_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['isparticipating_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/sugarfield_concurrencytoken_c.php

 // created: 2017-11-22 16:22:10
$dictionary['CP_CommunicationPreference']['fields']['concurrencytoken_c']['labelValue']='ConcurrencyToken';
$dictionary['CP_CommunicationPreference']['fields']['concurrencytoken_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CP_CommunicationPreference']['fields']['concurrencytoken_c']['enforced']='';
$dictionary['CP_CommunicationPreference']['fields']['concurrencytoken_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CP_CommunicationPreference/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['CP_CommunicationPreference']['full_text_search']=false;

?>
