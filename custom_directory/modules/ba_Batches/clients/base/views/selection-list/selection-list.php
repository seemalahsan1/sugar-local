<?php
$module_name = 'ba_Batches';
$viewdefs[$module_name] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'selection-list' => 
      array (
        'panels' => 
        array (
          0 => 
          array (
            'label' => 'LBL_PANEL_1',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'name',
                'label' => 'LBL_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              1 => 
              array (
                'name' => 'filename_c',
                'label' => 'LBL_FILENAME',
                'enabled' => true,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'date_processed_c',
                'label' => 'LBL_DATE_PROCESSED',
                'enabled' => true,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'error_count_c',
                'label' => 'LBL_ERROR_COUNT',
                'enabled' => true,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'count_total_c',
                'label' => 'LBL_COUNT_TOTAL',
                'enabled' => true,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'record_type_c',
                'label' => 'LBL_RECORD_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'success_count_c',
                'label' => 'LBL_SUCCESS_COUNT',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'team_name',
                'label' => 'LBL_TEAM',
                'default' => true,
                'enabled' => true,
              ),
              8 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              9 => 
              array (
                'label' => 'LBL_DATE_MODIFIED',
                'enabled' => true,
                'default' => true,
                'name' => 'date_modified',
                'readonly' => true,
              ),
            ),
          ),
        ),
        'orderBy' => 
        array (
          'field' => 'date_modified',
          'direction' => 'desc',
        ),
      ),
    ),
  ),
);
