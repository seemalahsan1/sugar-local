<?php
 // created: 2018-05-14 11:01:09
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['labelValue']='Agreement Detail';
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['enforced']='';
$dictionary['CRD_CardToken']['fields']['agreement_detail_c']['dependency']='isInList($card_type_c,createList("JCB","Diners","American Express"))';

 ?>