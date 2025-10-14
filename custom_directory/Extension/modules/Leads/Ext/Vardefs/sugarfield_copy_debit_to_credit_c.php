<?php
 // created: 2018-05-25 23:30:11
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['labelValue']='Copy Debit Bank detail to Credit Bank';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['formula']='equal($debit_account_type_c,"Bank")';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['enforced']='false';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 ?>