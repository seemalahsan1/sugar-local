<?php
 // created: 2018-05-25 23:26:40
$dictionary['Lead']['fields']['debit_bank_account_no_c']['labelValue']='Debit Bank Account No';
$dictionary['Lead']['fields']['debit_bank_account_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_account_no_c']['enforced']='false';
$dictionary['Lead']['fields']['debit_bank_account_no_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 ?>