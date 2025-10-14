<?php
// Do not store anything in this file that is not part of the array or the hook version.  This file will	
// be automatically rebuilt in the future. 
 $hook_version = 1; 
$hook_array = Array(); 
// position, file, function 
$hook_array['before_save'] = Array(); 
$hook_array['before_save'][] = Array(2,'check_task_user','custom/modules/Tasks/check_task_user.php','check_task_user','do_check_task_user',);
$hook_array['before_save'][] = Array(2,'check_task_due_date','custom/modules/Tasks/check_task_due_date.php','check_task_due_date','do_check_task_due_date',);
$hook_array['before_save'][] = Array('1','workflow','include/workflow/WorkFlowHandler.php','WorkFlowHandler','WorkFlowHandler',);



?>
