<?php
// Do not store anything in this file that is not part of the array or the hook version.  This file will	
// be automatically rebuilt in the future. 
 $hook_version = 1; 
$hook_array = Array(); 
// position, file, function 
$hook_array['before_save'] = Array(); 
$hook_array['before_save'][] = Array(1,'email_bean_relation','custom/modules/Emails/email_bean_relation.php','Email_Bean_Relation','do_email_bean_relation',);
$hook_array['before_save'][] = Array(1,'email user assignment','custom/modules/Emails/email_user_assignment.php','Email_User_Asignment','do_email_user_assignment',);
$hook_array['before_save'][] = Array('1','workflow','include/workflow/WorkFlowHandler.php','WorkFlowHandler','WorkFlowHandler',);



?>