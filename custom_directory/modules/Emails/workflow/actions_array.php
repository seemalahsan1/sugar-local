<?php
//Workflow Action Meta Data Arrays 
$action_meta_array = array ( 

'Emails0_action0' => 

array ( 

		 'action_type' => 'new_rel', 
		 'action_module' => 'Tasks', 
		 'rel_module' => 'leads', 
		 'rel_module_type' => 'all', 
	 'basic' => array ( 

		 'description' => stripslashes('have read needs reply task'),
		 'date_due' => stripslashes('7200'),
		 'date_start' => stripslashes('7200'),
		 'priority' => stripslashes('High'),
		 'customer_journey_type' => stripslashes('internal_task'),
		 'task_types_c' => stripslashes('Place Holder'),
		 'error_description' => stripslashes('-'),
		 'name' => stripslashes('Have Read Needs Reply Task'),
		 'status' => stripslashes('Not Started'),
	 ), 

	 'basic_ext' => array ( 

		 'date_due' => 'Triggered Date', 
		 'date_start' => 'Triggered Date', 
	 ), 

	 'advanced' => array ( 

	 'assigned_user_id' => array ( 

			 'value' => stripslashes('assigned_user_id'),
			 'ext1' => 'Self', 
			 'ext2' => '', 
			 'ext3' => '', 
			 'adv_type' => 'exist_user', 
	 ), 

	 ), 

), 

); 

 

?>