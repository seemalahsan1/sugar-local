<?php
 // created: 2018-05-04 11:29:04
$dictionary['CRD_CardToken']['fields']['name']['len']='255';
$dictionary['CRD_CardToken']['fields']['name']['audited']=false;
$dictionary['CRD_CardToken']['fields']['name']['massupdate']=false;
$dictionary['CRD_CardToken']['fields']['name']['importable']='false';
$dictionary['CRD_CardToken']['fields']['name']['duplicate_merge']='disabled';
$dictionary['CRD_CardToken']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['CRD_CardToken']['fields']['name']['merge_filter']='disabled';
$dictionary['CRD_CardToken']['fields']['name']['unified_search']=false;
$dictionary['CRD_CardToken']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['CRD_CardToken']['fields']['name']['calculated']='true';
$dictionary['CRD_CardToken']['fields']['name']['formula']='concat(related($leads_crd_cardtoken_1,"name"),"-",toString($expiry_month_c),"-",toString($expiry_year_c))';
$dictionary['CRD_CardToken']['fields']['name']['enforced']=true;

 ?>