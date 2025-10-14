<?php
 // created: 2018-05-25 23:24:50
$dictionary['Lead']['fields']['debit_bank_account_name_c']['labelValue']='Debit Bank Account Name';
$dictionary['Lead']['fields']['debit_bank_account_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_account_name_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_account_name_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 ?>