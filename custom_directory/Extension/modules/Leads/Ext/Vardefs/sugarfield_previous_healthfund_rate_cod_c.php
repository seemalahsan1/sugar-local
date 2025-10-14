<?php
 // created: 2021-10-28 17:40:02
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['labelValue']='Previous Health Fund Rate Code';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['enforced']='';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['readonly_formula']='';

 ?>