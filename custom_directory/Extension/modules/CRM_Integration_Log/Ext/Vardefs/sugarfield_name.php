<?php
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