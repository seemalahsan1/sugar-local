<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_name.php

 // created: 2018-06-05 16:03:12
$dictionary['CRM_Integration_Log']['fields']['name']['len']='255';
$dictionary['CRM_Integration_Log']['fields']['name']['audited']=false;
$dictionary['CRM_Integration_Log']['fields']['name']['massupdate']=false;
$dictionary['CRM_Integration_Log']['fields']['name']['importable']='false';
$dictionary['CRM_Integration_Log']['fields']['name']['duplicate_merge']='disabled';
$dictionary['CRM_Integration_Log']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['CRM_Integration_Log']['fields']['name']['merge_filter']='disabled';
$dictionary['CRM_Integration_Log']['fields']['name']['unified_search']=false;
$dictionary['CRM_Integration_Log']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['CRM_Integration_Log']['fields']['name']['calculated']='true';
$dictionary['CRM_Integration_Log']['fields']['name']['formula']='concat($integration_name_c,"-",toString($date_entered))';
$dictionary['CRM_Integration_Log']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/make_category_c_enum.php

 // created: 2018-06-05 14:40:52
$dictionary['CRM_Integration_Log']['fields']['category_c']['type']='enum';
$dictionary['CRM_Integration_Log']['fields']['category_c']['default_value']='';
$dictionary['CRM_Integration_Log']['fields']['category_c']['options']='error_category_list';
$dictionary['CRM_Integration_Log']['fields']['category_c']['len']=255;


 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_error_c.php

 // created: 2020-03-07 09:36:28
$dictionary['CRM_Integration_Log']['fields']['error_c']['labelValue']='Error';
$dictionary['CRM_Integration_Log']['fields']['error_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['error_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['error_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_error_code_c.php

 // created: 2020-03-07 09:36:28
$dictionary['CRM_Integration_Log']['fields']['error_code_c']['labelValue']='Error Code';
$dictionary['CRM_Integration_Log']['fields']['error_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['error_code_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['error_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_category_c.php

 // created: 2020-03-07 09:36:28
$dictionary['CRM_Integration_Log']['fields']['category_c']['labelValue']='Category';
$dictionary['CRM_Integration_Log']['fields']['category_c']['dependency']='';
$dictionary['CRM_Integration_Log']['fields']['category_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_error_details_c.php

 // created: 2020-03-07 09:36:28
$dictionary['CRM_Integration_Log']['fields']['error_details_c']['labelValue']='Error Details';
$dictionary['CRM_Integration_Log']['fields']['error_details_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['error_details_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['error_details_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_error_type_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['error_type_c']['labelValue']='Error Type';
$dictionary['CRM_Integration_Log']['fields']['error_type_c']['dependency']='$resolved_c';
$dictionary['CRM_Integration_Log']['fields']['error_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_integration_key_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['integration_key_c']['labelValue']='Integration Key';
$dictionary['CRM_Integration_Log']['fields']['integration_key_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['integration_key_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['integration_key_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_related_record_id_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['related_record_id_c']['labelValue']='Related Record ID';
$dictionary['CRM_Integration_Log']['fields']['related_record_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['related_record_id_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['related_record_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_request_payload_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['request_payload_c']['labelValue']='Request Payload';
$dictionary['CRM_Integration_Log']['fields']['request_payload_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['request_payload_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['request_payload_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_related_module_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['related_module_c']['labelValue']='Related Module';
$dictionary['CRM_Integration_Log']['fields']['related_module_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['related_module_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['related_module_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_integration_name_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['integration_name_c']['labelValue']='Integration Name';
$dictionary['CRM_Integration_Log']['fields']['integration_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['integration_name_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['integration_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_log_type_c.php

 // created: 2020-03-07 09:36:31
$dictionary['CRM_Integration_Log']['fields']['log_type_c']['labelValue']='Log Type';
$dictionary['CRM_Integration_Log']['fields']['log_type_c']['dependency']='';
$dictionary['CRM_Integration_Log']['fields']['log_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_resolution_comments_c.php

 // created: 2020-03-07 09:36:34
$dictionary['CRM_Integration_Log']['fields']['resolution_comments_c']['labelValue']='Resolution Comments';
$dictionary['CRM_Integration_Log']['fields']['resolution_comments_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['resolution_comments_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['resolution_comments_c']['dependency']='$resolved_c';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_resolved_c.php

 // created: 2020-03-07 09:36:37
$dictionary['CRM_Integration_Log']['fields']['resolved_c']['labelValue']='Resolved';
$dictionary['CRM_Integration_Log']['fields']['resolved_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['resolved_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/sugarfield_response_payload_c.php

 // created: 2020-03-07 09:36:37
$dictionary['CRM_Integration_Log']['fields']['response_payload_c']['labelValue']='Response Payload';
$dictionary['CRM_Integration_Log']['fields']['response_payload_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRM_Integration_Log']['fields']['response_payload_c']['enforced']='';
$dictionary['CRM_Integration_Log']['fields']['response_payload_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/make_search_disable.php


$dictionary['CRM_Integration_Log']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['CRM_Integration_Log']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/CRM_Integration_Log/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['CRM_Integration_Log']['full_text_search']=false;

?>
