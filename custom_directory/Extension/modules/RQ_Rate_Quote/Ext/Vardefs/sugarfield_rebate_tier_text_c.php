<?php
 // created: 2025-06-30 22:58:53
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['labelValue']='Rebate tier';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['formula']='ifElse(equal($membership_type_c,"Sgl"),getDropdownValue("rebate_tier_list",$rebate_tier_c),getDropdownValue("rebate_family_custom_list",$rebate_tier_c))';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['required_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['readonly_formula']='';

 ?>