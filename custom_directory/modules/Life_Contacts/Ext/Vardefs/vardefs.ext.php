<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/opportunities_life_contacts_1_Life_Contacts.php

// created: 2023-12-07 10:44:48
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1"] = array (
  'name' => 'opportunities_life_contacts_1',
  'type' => 'link',
  'relationship' => 'opportunities_life_contacts_1',
  'source' => 'non-db',
  'module' => 'Opportunities',
  'bean_name' => 'Opportunity',
  'side' => 'right',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_LIFE_CONTACTS_TITLE',
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link-type' => 'one',
);
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1_name"] = array (
  'name' => 'opportunities_life_contacts_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_OPPORTUNITIES_TITLE',
  'save' => true,
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link' => 'opportunities_life_contacts_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'name',
);
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1opportunities_ida"] = array (
  'name' => 'opportunities_life_contacts_1opportunities_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_LIFE_CONTACTS_TITLE_ID',
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link' => 'opportunities_life_contacts_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_calls_Life_Contacts.php

// created: 2023-12-07 17:10:15
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_calls"] = array (
  'name' => 'life_contacts_activities_1_calls',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_calls',
  'source' => 'non-db',
  'module' => 'Calls',
  'bean_name' => 'Call',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_CALLS_FROM_CALLS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_meetings_Life_Contacts.php

// created: 2023-12-07 17:10:19
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_meetings"] = array (
  'name' => 'life_contacts_activities_1_meetings',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_meetings',
  'source' => 'non-db',
  'module' => 'Meetings',
  'bean_name' => 'Meeting',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_MEETINGS_FROM_MEETINGS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_notes_Life_Contacts.php

// created: 2023-12-07 17:10:24
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_notes"] = array (
  'name' => 'life_contacts_activities_1_notes',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_notes',
  'source' => 'non-db',
  'module' => 'Notes',
  'bean_name' => 'Note',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_NOTES_FROM_NOTES_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_tasks_Life_Contacts.php

// created: 2023-12-07 17:10:29
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_tasks"] = array (
  'name' => 'life_contacts_activities_1_tasks',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_tasks',
  'source' => 'non-db',
  'module' => 'Tasks',
  'bean_name' => 'Task',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_TASKS_FROM_TASKS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_emails_Life_Contacts.php

// created: 2023-12-07 17:10:34
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_emails"] = array (
  'name' => 'life_contacts_activities_1_emails',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_emails',
  'source' => 'non-db',
  'module' => 'Emails',
  'bean_name' => 'Email',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_EMAILS_FROM_EMAILS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/life_contacts_activities_1_messages_Life_Contacts.php

// created: 2023-12-07 17:10:38
$dictionary["Life_Contacts"]["fields"]["life_contacts_activities_1_messages"] = array (
  'name' => 'life_contacts_activities_1_messages',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_messages',
  'source' => 'non-db',
  'module' => 'Messages',
  'bean_name' => 'Message',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_MESSAGES_FROM_MESSAGES_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/module_names_and_icons_admin.php

 // created: 2024-04-23 20:15:25
$dictionary['Life_Contacts']['display_type']='icon';
$dictionary['Life_Contacts']['icon']='sicon-contact-lg';
$dictionary['Life_Contacts']['color']='ocean';

?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/sugarfield_life_date_of_birth_c.php

 // created: 2024-06-03 18:28:49
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['duplicate_merge_dom_value']=0;
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['labelValue']='Date of birth';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['calculated']='true';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['formula']='related($opportunities_life_contacts_1,"life_date_of_birth_c")';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['enforced']='true';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['dependency']='';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['pii']='1';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['required_formula']='';
$dictionary['Life_Contacts']['fields']['life_date_of_birth_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Life_Contacts/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Life_Contacts']['full_text_search']=true;

?>
