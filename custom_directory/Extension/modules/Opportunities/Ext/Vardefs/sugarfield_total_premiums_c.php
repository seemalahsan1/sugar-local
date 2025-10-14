<?php
 // created: 2024-07-03 21:52:21
$dictionary['Opportunity']['fields']['total_premiums_c']['options']='numeric_range_search_dom';
$dictionary['Opportunity']['fields']['total_premiums_c']['duplicate_merge_dom_value']=0;
$dictionary['Opportunity']['fields']['total_premiums_c']['labelValue']='Total Premiums';
$dictionary['Opportunity']['fields']['total_premiums_c']['calculated']='1';
$dictionary['Opportunity']['fields']['total_premiums_c']['formula']='add($income_protection_premium_c,$life_cover_premium_c,$trauma_premium_c,$tpd_premium_c,$life_annual_premium_c)';
$dictionary['Opportunity']['fields']['total_premiums_c']['enforced']='1';
$dictionary['Opportunity']['fields']['total_premiums_c']['dependency']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);
$dictionary['Opportunity']['fields']['total_premiums_c']['required_formula']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['readonly_formula']='';
$dictionary['Opportunity']['fields']['total_premiums_c']['enable_range_search']='1';

 ?>