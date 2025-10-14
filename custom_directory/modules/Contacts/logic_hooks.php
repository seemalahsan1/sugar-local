<?php
// Do not store anything in this file that is not part of the array or the hook version.  This file will	
// be automatically rebuilt in the future. 
	$hook_version = 1; 
	$hook_array = Array(); 
// position, file, function 
	$hook_array['before_save'] = Array(); 
	$hook_array['before_save'][] = Array(1, 'create_update membership record', 'custom/modules/Contacts/Update_Membership_Addresses.php','Update_Membership_Addresses', 'func_do_update_addresses');
	$hook_array['after_save'] = Array(); 
	$hook_array['after_save'][] = Array(1, 'update missing information', 'custom/modules/Contacts/Update_Missing_Information.php','Update_Missing_Information', 'func_do_update_missing_information');

?>
