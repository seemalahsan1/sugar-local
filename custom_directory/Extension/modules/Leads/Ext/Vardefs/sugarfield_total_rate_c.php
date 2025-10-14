<?php
 // created: 2018-05-23 14:37:13
$dictionary['Lead']['fields']['total_rate_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['total_rate_c']['labelValue']='Total premium';
$dictionary['Lead']['fields']['total_rate_c']['calculated']='true';
$dictionary['Lead']['fields']['total_rate_c']['formula']='add($ancillary_set_rate_c,$hospital_set_rate_c)';
$dictionary['Lead']['fields']['total_rate_c']['enforced']='true';
$dictionary['Lead']['fields']['total_rate_c']['dependency']='';
$dictionary['Lead']['fields']['total_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 ?>