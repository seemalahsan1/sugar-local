<?php
 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['call_band_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['call_band_c']['labelValue']='Call Band';
$dictionary['Call']['fields']['call_band_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['call_band_c']['calculated']='true';
$dictionary['Call']['fields']['call_band_c']['formula']='ifElse(
isWithinRange($hours_of_call_c,9,11),
"Morning",
ifElse(
isWithinRange($hours_of_call_c,12,17),
"Evening",
"Out of Working Hours"
)
)';
$dictionary['Call']['fields']['call_band_c']['enforced']='true';
$dictionary['Call']['fields']['call_band_c']['dependency']='';

 ?>