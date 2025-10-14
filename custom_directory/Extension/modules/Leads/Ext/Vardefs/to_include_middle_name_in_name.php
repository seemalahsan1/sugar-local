<?php

$dictionary['Lead']['fields']['name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
// $dictionary['Lead']['fields']['name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');
$dictionary['Lead']['fields']['middle_name_c']['unified_search']=true;

$dictionary['Lead']['fields']['full_name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
// $dictionary['Lead']['fields']['full_name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');

$dictionary['Lead']['name_format_map']= array(
        'f' => 'first_name',
		'm' => 'middle_name_c',
        'l' => 'last_name',
        's' => 'salutation',
        't' => 'title',
    );




?>