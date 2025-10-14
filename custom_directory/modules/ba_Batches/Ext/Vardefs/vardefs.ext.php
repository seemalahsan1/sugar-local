<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_name.php

 // created: 2019-05-07 10:53:21
$dictionary['ba_Batches']['fields']['name']['len']='255';
$dictionary['ba_Batches']['fields']['name']['audited']=false;
$dictionary['ba_Batches']['fields']['name']['massupdate']=false;
$dictionary['ba_Batches']['fields']['name']['importable']='false';
$dictionary['ba_Batches']['fields']['name']['duplicate_merge']='disabled';
$dictionary['ba_Batches']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['ba_Batches']['fields']['name']['merge_filter']='disabled';
$dictionary['ba_Batches']['fields']['name']['unified_search']=false;
$dictionary['ba_Batches']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['ba_Batches']['fields']['name']['calculated']='true';
$dictionary['ba_Batches']['fields']['name']['formula']='concat($record_type_c,"-",$filename_c)';
$dictionary['ba_Batches']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_filename_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['filename_c']['labelValue']='Filename';
$dictionary['ba_Batches']['fields']['filename_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['ba_Batches']['fields']['filename_c']['enforced']='';
$dictionary['ba_Batches']['fields']['filename_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_error_count_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['error_count_c']['duplicate_merge_dom_value']=0;
$dictionary['ba_Batches']['fields']['error_count_c']['labelValue']='Error Count';
$dictionary['ba_Batches']['fields']['error_count_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['ba_Batches']['fields']['error_count_c']['calculated']='true';
$dictionary['ba_Batches']['fields']['error_count_c']['formula']='subtract($count_total_c,$success_count_c)';
$dictionary['ba_Batches']['fields']['error_count_c']['enforced']='true';
$dictionary['ba_Batches']['fields']['error_count_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_record_type_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['record_type_c']['labelValue']='Record Type';
$dictionary['ba_Batches']['fields']['record_type_c']['dependency']='';
$dictionary['ba_Batches']['fields']['record_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_date_processed_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['date_processed_c']['labelValue']='Date Processed';
$dictionary['ba_Batches']['fields']['date_processed_c']['enforced']='';
$dictionary['ba_Batches']['fields']['date_processed_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_success_count_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['success_count_c']['labelValue']='Success Count';
$dictionary['ba_Batches']['fields']['success_count_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['ba_Batches']['fields']['success_count_c']['enforced']='';
$dictionary['ba_Batches']['fields']['success_count_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/sugarfield_count_total_c.php

 // created: 2020-03-07 09:41:10
$dictionary['ba_Batches']['fields']['count_total_c']['labelValue']='Count Total';
$dictionary['ba_Batches']['fields']['count_total_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['ba_Batches']['fields']['count_total_c']['enforced']='';
$dictionary['ba_Batches']['fields']['count_total_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/ba_batches_mem_membership_1_ba_Batches.php

// created: 2020-03-07 09:42:21
$dictionary["ba_Batches"]["fields"]["ba_batches_mem_membership_1"] = array (
  'name' => 'ba_batches_mem_membership_1',
  'type' => 'link',
  'relationship' => 'ba_batches_mem_membership_1',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => 'mem_Membership',
  'vname' => 'LBL_BA_BATCHES_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'ba_batches_mem_membership_1mem_membership_idb',
);

?>
<?php
// Merged from custom/Extension/modules/ba_Batches/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['ba_Batches']['full_text_search']=false;

?>
