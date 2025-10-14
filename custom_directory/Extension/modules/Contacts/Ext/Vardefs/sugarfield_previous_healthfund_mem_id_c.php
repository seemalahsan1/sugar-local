<?php
 // created: 2021-10-28 17:41:05
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['labelValue']='Previous Health Fund Membership ID';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['enforced']='';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['required_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['readonly_formula']='';

 ?>