<?php
 // created: 2022-08-09 16:49:54
$dictionary['Lead']['fields']['membership_upgrade_document_c']['labelValue']='Membership Upgrade Document Text';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['membership_upgrade_document_c']['enforced']='false';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['dependency']='equal($lead_type_c,"Upgrade")';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['required_formula']='';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['readonly_formula']='';

 ?>