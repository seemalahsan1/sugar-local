<?php
 // created: 2024-03-01 15:28:48
$dictionary['Lead']['fields']['avant_employee_number_c']['name']='avant_employee_number_c';
$dictionary['Lead']['fields']['avant_employee_number_c']['vname']='LBL_AVANT_EMPLOYEE_NUMBER';
$dictionary['Lead']['fields']['avant_employee_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avant_employee_number_c']['dependency']='and(isInList($elidgability_c,createList("8. Avant Employee")),
equal($eligilibilty_detail_c,"Avant Employee"))';
$dictionary['Lead']['fields']['avant_employee_number_c']['required']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['readonly']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['source']='custom_fields';
$dictionary['Lead']['fields']['avant_employee_number_c']['type']='varchar';
$dictionary['Lead']['fields']['avant_employee_number_c']['massupdate']=true;
$dictionary['Lead']['fields']['avant_employee_number_c']['hidemassupdate']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['no_default']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['comments']='';
$dictionary['Lead']['fields']['avant_employee_number_c']['help']='';
$dictionary['Lead']['fields']['avant_employee_number_c']['importable']='true';
$dictionary['Lead']['fields']['avant_employee_number_c']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['avant_employee_number_c']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['avant_employee_number_c']['audited']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['reportable']=true;
$dictionary['Lead']['fields']['avant_employee_number_c']['unified_search']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['merge_filter']='disabled';
$dictionary['Lead']['fields']['avant_employee_number_c']['pii']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['calculated']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['len']='255';
$dictionary['Lead']['fields']['avant_employee_number_c']['size']='20';

 ?>