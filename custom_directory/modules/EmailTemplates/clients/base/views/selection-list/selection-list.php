<?php
$viewdefs['EmailTemplates'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'selection-list' => 
      array (
        'showPreview' => false,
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
                'link' => true,
                'default' => true,
                'related_fields' => 
                array (
                  0 => 'body_html',
                ),
                'enabled' => true,
              ),
              1 => 
              array (
                'name' => 'description',
                'default' => true,
                'sortable' => false,
                'label' => 'LBL_DESCRIPTION',
                'enabled' => true,
              ),
              2 => 
              array (
                'type' => 'relate',
                'link' => 'created_by_link',
                'readonly' => true,
                'label' => 'LBL_CREATED',
                'name' => 'created_by_name',
                'default' => true,
                'enabled' => true,
              ),
              3 => 
              array (
                'name' => 'date_modified',
                'label' => 'LBL_DATE_MODIFIED',
                'default' => true,
                'readonly' => true,
                'enabled' => true,
              ),
              4 => 
              array (
                'name' => 'has_variables',
                'default' => true,
                'sortable' => false,
                'label' => 'LBL_TEMPLATE_HAS_VARIABLES',
                'enabled' => true,
              ),
              5 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_LIST_ASSIGNED_USER',
                'default' => false,
                'enabled' => true,
              ),
              6 => 
              array (
                'name' => 'date_entered',
                'label' => 'LBL_DATE_ENTERED',
                'default' => false,
                'readonly' => true,
                'enabled' => true,
              ),
            ),
          ),
        ),
        'orderBy' => 
        array (
          'field' => 'name',
          'direction' => 'asc',
        ),
      ),
    ),
  ),
);
