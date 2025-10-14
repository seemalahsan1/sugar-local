<?php
// Do not store anything in this file that is not part of the array or the hook version.  This file will	
// be automatically rebuilt in the future. 
 $hook_version = 1; 
$hook_array = Array(); 
// position, file, function 
$hook_array['before_save'] = Array(); 
$hook_array['before_save'][] = Array('1','workflow','include/workflow/WorkFlowHandler.php','WorkFlowHandler','WorkFlowHandler',);
$hook_array['before_save'][] = Array('2','create_update membership record','custom/modules/Leads/Create_Update_Membership_Record.php','Create_Update_Membership_Record','func_do_create_update',);
$hook_array['before_save'][] = Array('3','Attach branding','custom/modules/Leads/LeadBranding.php','LeadBranding','applyBranding',);
$hook_array['after_save'][] = Array('4','Update_lead_marketo','custom/modules/Leads/Update_lead_marketo.php','Update_lead_marketo','do_Update_lead_marketo',);


?>
