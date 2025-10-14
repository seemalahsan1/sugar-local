<?php
 // created: 2018-07-20 16:25:12
$dictionary['Lead']['fields']['bdm_name_c']['labelValue']='BDM Name';
$dictionary['Lead']['fields']['bdm_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['bdm_name_c']['enforced']='';
$dictionary['Lead']['fields']['bdm_name_c']['dependency']='equal($lead_source,"Conference")';

 ?>