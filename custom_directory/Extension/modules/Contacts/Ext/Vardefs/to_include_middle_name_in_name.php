<?php

$dictionary['Contact']['fields']['name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
$dictionary['Contact']['fields']['name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');
$dictionary['Contact']['fields']['middle_name_c']['unified_search']=true;

$dictionary['Contact']['fields']['full_name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
$dictionary['Contact']['fields']['full_name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');

$dictionary['Contact']['name_format_map']= array(
        'f' => 'first_name',
		'm' => 'middle_name_c',
        'l' => 'last_name',
        's' => 'salutation',
        't' => 'title',
    );



?>