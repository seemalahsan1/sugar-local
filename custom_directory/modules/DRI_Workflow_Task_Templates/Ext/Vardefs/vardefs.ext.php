<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from modules/DRI_Workflow_Task_Templates/Ext/Vardefs/dri-customer-journey.php


/**
 * Please note that this file has been generated based a file located on this path:
 * modules/DRI_Workflow_Task_Templates/vardefs.yml
 * and may be overwritten at a later point..
 */

$dictionary['DRI_Workflow_Task_Template']['fields']['task_due_date_type'] = array (
  'name' => 'task_due_date_type',
  'vname' => 'LBL_TASK_DUE_DATE_TYPE',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_task_due_date_type_list',
  'type' => 'enum',
  'help' => 'What rule should apply to add a Start/Due date to an activity. Left empty means no Start/Due date.',
  'visibility_grid' => 
  array (
    'trigger' => 'activity_type',
    'values' => 
    array (
      'Tasks' => 
      array (
        0 => '',
        1 => 'days_from_created',
        2 => 'days_from_stage_started',
        3 => 'days_from_previous_activity_completed',
        4 => 'days_from_parent_date_field',
        5 => 'days_from_specific_activity_completed',
      ),
      'Meetings' => 
      array (
        0 => 'days_from_created',
        1 => 'days_from_stage_started',
        2 => 'days_from_previous_activity_completed',
        3 => 'days_from_parent_date_field',
        4 => 'days_from_specific_activity_completed',
      ),
      'Calls' => 
      array (
        0 => 'days_from_created',
        1 => 'days_from_stage_started',
        2 => 'days_from_previous_activity_completed',
        3 => 'days_from_parent_date_field',
        4 => 'days_from_specific_activity_completed',
      ),
    ),
  ),
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_type'] = array (
  'name' => 'momentum_start_type',
  'vname' => 'LBL_MOMENTUM_START_TYPE',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_momentum_start_type_list',
  'type' => 'enum',
  'help' => 'What rule should apply to add a Due date to the activity. Left empty means no Due date.',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_module'] = array (
  'name' => 'due_date_module',
  'vname' => 'LBL_DUE_DATE_MODULE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_templates_available_modules_list',
  'type' => 'enum',
  'dependency' => 'equal($task_due_date_type, "days_from_parent_date_field")',
  'help' => 'Select the module where the specific date is',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_field'] = array (
  'name' => 'due_date_field',
  'vname' => 'LBL_DUE_DATE_FIELD',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_due_date_field_list',
  'type' => 'enum',
  'dependency' => 'equal($task_due_date_type, "days_from_parent_date_field")',
  'help' => 'Select the date field that should be the source for setting the due date on the activity',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_module'] = array (
  'name' => 'momentum_start_module',
  'vname' => 'LBL_MOMENTUM_START_MODULE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_templates_available_modules_list',
  'type' => 'enum',
  'help' => 'Select the module where the specific date is',
  'dependency' => 'equal($momentum_start_type, "parent_date_field")',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_field'] = array (
  'name' => 'momentum_start_field',
  'vname' => 'LBL_MOMENTUM_START_FIELD',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_momentum_start_field_list',
  'type' => 'enum',
  'help' => 'Select the date field that should be the source for setting the due date on the activity',
  'dependency' => 'equal($momentum_start_type, "parent_date_field")',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['priority'] = array (
  'name' => 'priority',
  'vname' => 'LBL_PRIORITY',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'task_priority_dom',
  'type' => 'enum',
  'default' => 'Medium',
  'len' => 100,
  'dependency' => 'equal($activity_type, "Tasks")',
  'help' => 'What priority should the Task have when created',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['type'] = array (
  'name' => 'type',
  'vname' => 'LBL_TYPE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_type_list',
  'type' => 'enum',
  'default' => 'customer_task',
  'dependency' => 'equal($activity_type, "Tasks")',
  'help' => 'Who is the main resource to solve the activity',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['activity_type'] = array (
  'name' => 'activity_type',
  'vname' => 'LBL_ACTIVITY_TYPE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_activity_type_list',
  'type' => 'enum',
  'default' => 'Tasks',
  'help' => 'Type of activity (Task, Call, Meeting)',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['duration_minutes'] = array (
  'name' => 'duration_minutes',
  'vname' => 'LBL_DURATION_MINUTES',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'duration_intervals',
  'type' => 'enum',
  'len' => 2,
  'default' => 0,
);

$dictionary['DRI_Workflow_Task_Template']['fields']['direction'] = array (
  'name' => 'direction',
  'vname' => 'LBL_DIRECTION',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'call_direction_dom',
  'type' => 'enum',
  'len' => 100,
  'default' => 'Outbound',
  'dependency' => 'equal($activity_type, "Calls")',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['points'] = array (
  'name' => 'points',
  'vname' => 'LBL_POINTS',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_points_list',
  'type' => 'enum',
  'default' => 10,
  'dependency' => 'not($is_parent)',
  'dbType' => 'int',
  'len' => 3,
  'help' => 'Points are used to move the progress bar. Some activities require more work than others, hence the possibility to have different points. More points give more progress.',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_points'] = array (
  'name' => 'momentum_points',
  'vname' => 'LBL_MOMENTUM_POINTS',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_momentum_points_list',
  'type' => 'enum',
  'default' => 100,
  'dependency' => 'and(not($is_parent), not(equal($momentum_start_type, "")))',
  'dbType' => 'int',
  'len' => 8,
  'help' => 'Points are used to move the momentum bar. Some activities require more work than others, hence the possibility to have different points. More points give more momentum when completed.',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['send_invites'] = array (
  'name' => 'send_invites',
  'vname' => 'LBL_SEND_INVITES',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_send_invites_list',
  'type' => 'enum',
  'default' => 'none',
  'dependency' => 'or(equal($activity_type, "Meetings"), equal($activity_type, "Calls"))',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee'] = array (
  'name' => 'target_assignee',
  'vname' => 'LBL_TARGET_ASSIGNEE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_target_assignee_list',
  'type' => 'enum',
  'default' => 'inherit',
  'help' => 'Possibility to override and decide who should be assigned to this particular activity',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['assignee_rule'] = array (
  'name' => 'assignee_rule',
  'vname' => 'LBL_ASSIGNEE_RULE',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'options' => 'dri_workflow_task_templates_assignee_rule_list',
  'type' => 'enum',
  'default' => 'inherit',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['populate_fields'] = array (
  'name' => 'populate_fields',
  'vname' => 'LBL_POPULATE_FIELDS',
  'required' => false,
  'reportable' => false,
  'audited' => false,
  'importable' => false,
  'massupdate' => false,
  'type' => 'text',
  'studio' => false,
);

$dictionary['DRI_Workflow_Task_Template']['fields']['time_of_day'] = array (
  'name' => 'time_of_day',
  'vname' => 'LBL_TIME_OF_DAY',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'varchar',
  'len' => 255,
  'dependency' => 'and(or(equal($activity_type, "Meetings"), equal($activity_type, "Calls")), not(equal($task_due_date_type, "")))',
  'default' => '12:00',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['sort_order'] = array (
  'name' => 'sort_order',
  'vname' => 'LBL_SORT_ORDER',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'varchar',
  'len' => 255,
  'help' => 'The Order in which the activity should be listed under the stage',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['task_due_days'] = array (
  'name' => 'task_due_days',
  'vname' => 'LBL_TASK_DUE_DAYS',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'int',
  'len' => 8,
  'options' => 'numeric_range_search_dom',
  'enable_range_search' => true,
  'dependency' => 'not(equal($task_due_date_type, ""))',
  'help' => 'From the Rule, how many days until the activity should be completed',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_due_days'] = array (
  'name' => 'momentum_due_days',
  'vname' => 'LBL_MOMENTUM_DUE_DAYS',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'int',
  'len' => 8,
  'options' => 'numeric_range_search_dom',
  'enable_range_search' => true,
  'help' => 'Max number of days for when the activity should be completed',
  'dependency' => 'not(equal($momentum_start_type, ""))',
  'validation' => 
  array (
    'type' => 'range',
    'min' => 0,
  ),
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_due_hours'] = array (
  'name' => 'momentum_due_hours',
  'vname' => 'LBL_MOMENTUM_DUE_HOURS',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'int',
  'len' => 8,
  'options' => 'numeric_range_search_dom',
  'enable_range_search' => true,
  'help' => 'Max number of hours for when the activity should be completed',
  'dependency' => 'not(equal($momentum_start_type, ""))',
  'validation' => 
  array (
    'type' => 'range',
    'min' => 0,
  ),
);

$dictionary['DRI_Workflow_Task_Template']['fields']['duration_hours'] = array (
  'name' => 'duration_hours',
  'vname' => 'LBL_DURATION_HOURS',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'int',
  'len' => 3,
  'options' => 'numeric_range_search_dom',
  'enable_range_search' => true,
  'default' => 1,
);

$dictionary['DRI_Workflow_Task_Template']['fields']['duration'] = array (
  'name' => 'duration',
  'vname' => 'LBL_DURATION',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'int',
  'len' => 8,
  'options' => 'numeric_range_search_dom',
  'enable_range_search' => true,
  'source' => 'non-db',
  'dependency' => 'and(or(equal($activity_type, "Meetings"), equal($activity_type, "Calls")), not(equal($task_due_date_type, "")))',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['is_parent'] = array (
  'name' => 'is_parent',
  'vname' => 'LBL_IS_PARENT',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'bool',
  'default' => false,
  'readonly' => true,
);

$dictionary['DRI_Workflow_Task_Template']['fields']['tasks'] = array (
  'name' => 'tasks',
  'vname' => 'LBL_TASKS',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'Task',
  'relationship' => 'task_dri_workflow_task_templates',
  'module' => 'Tasks',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['calls'] = array (
  'name' => 'calls',
  'vname' => 'LBL_CALLS',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'Call',
  'relationship' => 'call_dri_workflow_task_templates',
  'module' => 'Calls',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['meetings'] = array (
  'name' => 'meetings',
  'vname' => 'LBL_MEETINGS',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'Meeting',
  'relationship' => 'meeting_dri_workflow_task_templates',
  'module' => 'Meetings',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['children'] = array (
  'name' => 'children',
  'vname' => 'LBL_CHILDREN',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_parent_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['forms'] = array (
  'name' => 'forms',
  'vname' => 'LBL_FORMS',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'CJ_Form',
  'relationship' => 'cj_form_activity_template_dri_workflow_task_templates',
  'module' => 'CJ_Forms',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['assignee_rule_activities'] = array (
  'name' => 'assignee_rule_activities',
  'vname' => 'LBL_ASSIGNEE_RULE_ACTIVITIES',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_assignee_rule_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_activities'] = array (
  'name' => 'due_date_activities',
  'vname' => 'LBL_DUE_DATE_ACTIVITIES',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_due_date_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_activities'] = array (
  'name' => 'momentum_start_activities',
  'vname' => 'LBL_MOMENTUM_START_ACTIVITIES',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_momentum_start_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['blocked_by'] = array (
  'name' => 'blocked_by',
  'vname' => 'LBL_BLOCKED_BY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'json',
  'dbType' => 'text',
  'isMultiSelect' => true,
  'help' => 'Prevent activity from being Completed before other activities been completed first',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['url'] = array (
  'name' => 'url',
  'vname' => 'LBL_URL',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'url',
  'dbType' => 'varchar',
  'help' => 'Will show a link in the created activity, directly pointing to a URL that will open in new tab whem clicked',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['stage_template_label'] = array (
  'name' => 'stage_template_label',
  'vname' => 'LBL_STAGE_TEMPLATE_LABEL',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'label',
  'table' => 'dri_subworkflow_templates',
  'id_name' => 'dri_subworkflow_template_id',
  'sort_on' => 'stage_template_label',
  'module' => 'DRI_SubWorkflow_Templates',
  'link' => 'dri_subworkflow_template_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['stage_template_sort_order'] = array (
  'name' => 'stage_template_sort_order',
  'vname' => 'LBL_STAGE_TEMPLATE_SORT_ORDER',
  'required' => false,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'sort_order',
  'table' => 'dri_subworkflow_templates',
  'id_name' => 'dri_subworkflow_template_id',
  'sort_on' => 'stage_template_sort_order',
  'module' => 'DRI_SubWorkflow_Templates',
  'link' => 'dri_subworkflow_template_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['web_hooks'] = array (
  'name' => 'web_hooks',
  'vname' => 'LBL_WEB_HOOKS',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'left',
  'bean_name' => 'CJ_WebHook',
  'relationship' => 'dri_workflow_task_templates_flex_relate_cj_web_hooks',
  'module' => 'CJ_WebHooks',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_subworkflow_template_id'] = array (
  'name' => 'dri_subworkflow_template_id',
  'vname' => 'LBL_DRI_SUBWORKFLOW_TEMPLATE',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_subworkflow_template_name'] = array (
  'name' => 'dri_subworkflow_template_name',
  'vname' => 'LBL_DRI_SUBWORKFLOW_TEMPLATE',
  'required' => true,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_subworkflow_templates',
  'id_name' => 'dri_subworkflow_template_id',
  'sort_on' => 'name',
  'module' => 'DRI_SubWorkflow_Templates',
  'link' => 'dri_subworkflow_template_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_subworkflow_template_link'] = array (
  'name' => 'dri_subworkflow_template_link',
  'vname' => 'LBL_DRI_SUBWORKFLOW_TEMPLATE',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_SubWorkflow_Template',
  'relationship' => 'dri_workflow_task_template_dri_subworkflow_templates',
  'module' => 'DRI_SubWorkflow_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_workflow_template_id'] = array (
  'name' => 'dri_workflow_template_id',
  'vname' => 'LBL_DRI_WORKFLOW_TEMPLATE',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_workflow_template_name'] = array (
  'name' => 'dri_workflow_template_name',
  'vname' => 'LBL_DRI_WORKFLOW_TEMPLATE',
  'required' => true,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_templates',
  'id_name' => 'dri_workflow_template_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Templates',
  'readonly' => true,
  'link' => 'dri_workflow_template_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['dri_workflow_template_link'] = array (
  'name' => 'dri_workflow_template_link',
  'vname' => 'LBL_DRI_WORKFLOW_TEMPLATE',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Template',
  'relationship' => 'dri_workflow_task_template_dri_workflow_templates',
  'module' => 'DRI_Workflow_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['blocked_by_id'] = array (
  'name' => 'blocked_by_id',
  'vname' => 'LBL_BLOCKED_BY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['blocked_by_name'] = array (
  'name' => 'blocked_by_name',
  'vname' => 'LBL_BLOCKED_BY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_task_templates',
  'id_name' => 'blocked_by_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Task_Templates',
  'link' => 'blocked_by_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['blocked_by_link'] = array (
  'name' => 'blocked_by_link',
  'vname' => 'LBL_BLOCKED_BY',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_blocked_by_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['start_next_journey_id'] = array (
  'name' => 'start_next_journey_id',
  'vname' => 'LBL_START_NEXT_JOURNEY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['start_next_journey_name'] = array (
  'name' => 'start_next_journey_name',
  'vname' => 'LBL_START_NEXT_JOURNEY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_templates',
  'id_name' => 'start_next_journey_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Templates',
  'link' => 'start_next_journey_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['start_next_journey_link'] = array (
  'name' => 'start_next_journey_link',
  'vname' => 'LBL_START_NEXT_JOURNEY',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Template',
  'relationship' => 'dri_workflow_task_template_start_next_journey_dri_workflow_templates',
  'module' => 'DRI_Workflow_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_user_id'] = array (
  'name' => 'target_assignee_user_id',
  'vname' => 'LBL_TARGET_ASSIGNEE_USER',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_user_name'] = array (
  'name' => 'target_assignee_user_name',
  'vname' => 'LBL_TARGET_ASSIGNEE_USER',
  'required' => true,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'users',
  'id_name' => 'target_assignee_user_id',
  'sort_on' => 'name',
  'module' => 'Users',
  'dependency' => 'or(equal($target_assignee, "user"), equal($target_assignee, "user_team"))',
  'link' => 'target_assignee_user_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_user_link'] = array (
  'name' => 'target_assignee_user_link',
  'vname' => 'LBL_TARGET_ASSIGNEE_USER',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'User',
  'relationship' => 'dri_workflow_task_template_target_assignee_user_users',
  'module' => 'Users',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_team_id'] = array (
  'name' => 'target_assignee_team_id',
  'vname' => 'LBL_TARGET_ASSIGNEE_TEAM',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_team_name'] = array (
  'name' => 'target_assignee_team_name',
  'vname' => 'LBL_TARGET_ASSIGNEE_TEAM',
  'required' => true,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'teams',
  'id_name' => 'target_assignee_team_id',
  'sort_on' => 'name',
  'module' => 'Teams',
  'dependency' => 'or(equal($target_assignee, "team"), equal($target_assignee, "user_team"))',
  'link' => 'target_assignee_team_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['target_assignee_team_link'] = array (
  'name' => 'target_assignee_team_link',
  'vname' => 'LBL_TARGET_ASSIGNEE_TEAM',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'Team',
  'relationship' => 'dri_workflow_task_template_target_assignee_team_teams',
  'module' => 'Teams',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['parent_id'] = array (
  'name' => 'parent_id',
  'vname' => 'LBL_PARENT',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['parent_name'] = array (
  'name' => 'parent_name',
  'vname' => 'LBL_PARENT',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_task_templates',
  'id_name' => 'parent_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Task_Templates',
  'readonly' => true,
  'dependency' => 'not(equal($parent_id, ""))',
  'link' => 'parent_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['parent_link'] = array (
  'name' => 'parent_link',
  'vname' => 'LBL_PARENT',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_parent_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['assignee_rule_activity_id'] = array (
  'name' => 'assignee_rule_activity_id',
  'vname' => 'LBL_ASSIGNEE_RULE_ACTIVITY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['assignee_rule_activity_name'] = array (
  'name' => 'assignee_rule_activity_name',
  'vname' => 'LBL_ASSIGNEE_RULE_ACTIVITY',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_task_templates',
  'id_name' => 'assignee_rule_activity_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Task_Templates',
  'dependency' => 'equal($assignee_rule, "specific_activity_completed")',
  'link' => 'assignee_rule_activity_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['assignee_rule_activity_link'] = array (
  'name' => 'assignee_rule_activity_link',
  'vname' => 'LBL_ASSIGNEE_RULE_ACTIVITY',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_assignee_rule_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_activity_id'] = array (
  'name' => 'due_date_activity_id',
  'vname' => 'LBL_DUE_DATE_ACTIVITY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_activity_name'] = array (
  'name' => 'due_date_activity_name',
  'vname' => 'LBL_DUE_DATE_ACTIVITY',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_task_templates',
  'id_name' => 'due_date_activity_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Task_Templates',
  'dependency' => 'equal($task_due_date_type, "days_from_specific_activity_completed")',
  'link' => 'due_date_activity_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['due_date_activity_link'] = array (
  'name' => 'due_date_activity_link',
  'vname' => 'LBL_DUE_DATE_ACTIVITY',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_due_date_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_activity_id'] = array (
  'name' => 'momentum_start_activity_id',
  'vname' => 'LBL_MOMENTUM_START_ACTIVITY',
  'required' => false,
  'reportable' => false,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'type' => 'id',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_activity_name'] = array (
  'name' => 'momentum_start_activity_name',
  'vname' => 'LBL_MOMENTUM_START_ACTIVITY',
  'required' => true,
  'reportable' => true,
  'audited' => true,
  'importable' => 'true',
  'massupdate' => false,
  'source' => 'non-db',
  'type' => 'relate',
  'rname' => 'name',
  'table' => 'dri_workflow_task_templates',
  'id_name' => 'momentum_start_activity_id',
  'sort_on' => 'name',
  'module' => 'DRI_Workflow_Task_Templates',
  'dependency' => 'equal($momentum_start_type, "specific_activity_completed")',
  'link' => 'momentum_start_activity_link',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['momentum_start_activity_link'] = array (
  'name' => 'momentum_start_activity_link',
  'vname' => 'LBL_MOMENTUM_START_ACTIVITY',
  'source' => 'non-db',
  'type' => 'link',
  'side' => 'right',
  'bean_name' => 'DRI_Workflow_Task_Template',
  'relationship' => 'dri_workflow_task_template_momentum_start_activity_dri_workflow_task_templates',
  'module' => 'DRI_Workflow_Task_Templates',
);

$dictionary['DRI_Workflow_Task_Template']['fields']['name']['len'] = 50;

$dictionary['DRI_Workflow_Task_Template']['fields']['description']['full_text_search'] = array (
  'enabled' => false,
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_templates_flex_relate_cj_web_hooks'] = array (
  'lhs_key' => 'id',
  'relationship_type' => 'one-to-many',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'parent_id',
  'rhs_module' => 'CJ_WebHooks',
  'rhs_table' => 'cj_web_hooks',
  'relationship_role_column_value' => 'DRI_Workflow_Task_Templates',
  'relationship_role_column' => 'parent_type',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_dri_subworkflow_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_SubWorkflow_Templates',
  'lhs_table' => 'dri_subworkflow_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'dri_subworkflow_template_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_dri_workflow_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Templates',
  'lhs_table' => 'dri_workflow_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'dri_workflow_template_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_blocked_by_dri_workflow_task_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'blocked_by_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_start_next_journey_dri_workflow_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Templates',
  'lhs_table' => 'dri_workflow_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'start_next_journey_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_target_assignee_user_users'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'Users',
  'lhs_table' => 'users',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'target_assignee_user_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_target_assignee_team_teams'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'Teams',
  'lhs_table' => 'teams',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'target_assignee_team_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_parent_dri_workflow_task_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'parent_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_assignee_rule_activity_dri_workflow_task_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'assignee_rule_activity_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_due_date_activity_dri_workflow_task_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'due_date_activity_id',
);

$dictionary['DRI_Workflow_Task_Template']['relationships']['dri_workflow_task_template_momentum_start_activity_dri_workflow_task_templates'] = array (
  'relationship_type' => 'one-to-many',
  'lhs_key' => 'id',
  'lhs_module' => 'DRI_Workflow_Task_Templates',
  'lhs_table' => 'dri_workflow_task_templates',
  'rhs_module' => 'DRI_Workflow_Task_Templates',
  'rhs_table' => 'dri_workflow_task_templates',
  'rhs_key' => 'momentum_start_activity_id',
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_stage_tpl_id'] = array (
  'name' => 'idx_cj_act_tpl_stage_tpl_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'dri_subworkflow_template_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_jry_tpl_id'] = array (
  'name' => 'idx_cj_act_tpl_jry_tpl_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'dri_workflow_template_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_blocked_by_id'] = array (
  'name' => 'idx_cj_act_tpl_blocked_by_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'blocked_by_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_nxt_jry_tpl_id'] = array (
  'name' => 'idx_cj_act_tpl_nxt_jry_tpl_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'start_next_journey_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_trgt_asgn_us_id'] = array (
  'name' => 'idx_cj_act_tpl_trgt_asgn_us_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'target_assignee_user_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_trgt_asgn_te_id'] = array (
  'name' => 'idx_cj_act_tpl_trgt_asgn_te_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'target_assignee_team_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_parent_id'] = array (
  'name' => 'idx_cj_act_tpl_parent_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'parent_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_ass_rl_act_id'] = array (
  'name' => 'idx_cj_act_tpl_ass_rl_act_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'assignee_rule_activity_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_due_dt_act_id'] = array (
  'name' => 'idx_cj_act_tpl_due_dt_act_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'due_date_activity_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['indices']['idx_cj_act_tpl_mmt_strt_act_id'] = array (
  'name' => 'idx_cj_act_tpl_mmt_strt_act_id',
  'type' => 'index',
  'fields' => 
  array (
    0 => 'momentum_start_activity_id',
  ),
);

$dictionary['DRI_Workflow_Task_Template']['duplicate_check']['enabled'] = false;

$dictionary['DRI_Workflow_Task_Template']['acls']['SugarACLCustomerJourney'] = true;

?>
<?php
// Merged from custom/Extension/modules/DRI_Workflow_Task_Templates/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['DRI_Workflow_Task_Template']['full_text_search']=false;

?>
