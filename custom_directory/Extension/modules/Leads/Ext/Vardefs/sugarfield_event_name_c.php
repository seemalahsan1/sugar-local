<?php
 // created: 2024-05-30 16:35:49
$dictionary['Lead']['fields']['event_name_c']['labelValue']='Event Name';
$dictionary['Lead']['fields']['event_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['event_name_c']['enforced']='';
$dictionary['Lead']['fields']['event_name_c']['dependency']='equal($lead_source,"Conference")';
$dictionary['Lead']['fields']['event_name_c']['required_formula']='';
$dictionary['Lead']['fields']['event_name_c']['readonly_formula']='';

 ?>