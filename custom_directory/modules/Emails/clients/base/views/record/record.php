<?php
$viewdefs['Emails'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'record' => 
      array (
        'buttons' => 
        array (
          0 => 
          array (
            'type' => 'button',
            'name' => 'cancel_button',
            'label' => 'LBL_CANCEL_BUTTON_LABEL',
            'css_class' => 'btn-invisible btn-link',
            'showOn' => 'edit',
            'events' => 
            array (
              'click' => 'button:cancel_button:click',
            ),
          ),
          1 => 
          array (
            'type' => 'rowaction',
            'event' => 'button:save_button:click',
            'name' => 'save_button',
            'label' => 'LBL_SAVE_BUTTON_LABEL',
            'css_class' => 'btn btn-primary',
            'showOn' => 'edit',
            'acl_action' => 'edit',
          ),
          2 => 
          array (
            'type' => 'actiondropdown',
            'name' => 'main_dropdown',
            'primary' => true,
            'showOn' => 'view',
            'buttons' => 
            array (
              0 => 
              array (
                'name' => 'reply_button',
                'type' => 'reply-action',
                'event' => 'button:reply_button:click',
                'label' => 'LBL_BUTTON_REPLY',
                'acl_module' => 'Emails',
                'acl_action' => 'create',
              ),
              1 => 
              array (
                'name' => 'reply_all_button',
                'type' => 'reply-all-action',
                'event' => 'button:reply_all_button:click',
                'label' => 'LBL_BUTTON_REPLY_ALL',
                'acl_module' => 'Emails',
                'acl_action' => 'create',
              ),
              2 => 
              array (
                'name' => 'forward_button',
                'type' => 'forward-action',
                'event' => 'button:forward_button:click',
                'label' => 'LBL_BUTTON_FORWARD',
                'acl_module' => 'Emails',
                'acl_action' => 'create',
              ),
              3 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:edit_button:click',
                'name' => 'edit_button',
                'label' => 'LBL_EDIT_BUTTON_LABEL',
                'acl_action' => 'edit',
              ),
              4 => 
              array (
                'name' => 'delete_button',
                'type' => 'rowaction',
                'event' => 'button:delete_button:click',
                'label' => 'LBL_DELETE_BUTTON',
                'acl_action' => 'delete',
              ),
            ),
          ),
          3 => 
          array (
            'name' => 'sidebar_toggle',
            'type' => 'sidebartoggle',
          ),
        ),
        'panels' => 
        array (
          0 => 
          array (
            'name' => 'panel_header',
            'header' => true,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'picture',
                'type' => 'avatar',
                'size' => 'large',
                'dismiss_label' => true,
                'readonly' => true,
              ),
              1 => 
              array (
                'name' => 'name',
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'state',
                ),
              ),
              2 => 
              array (
                'name' => 'favorite',
                'label' => 'LBL_FAVORITE',
                'type' => 'favorite',
                'dismiss_label' => true,
              ),
            ),
          ),
          1 => 
          array (
            'name' => 'panel_body',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'from_collection',
                'type' => 'from',
                'label' => 'LBL_FROM',
                'readonly' => true,
                'fields' => 
                array (
                  0 => 'email_address_id',
                  1 => 'email_address',
                  2 => 'parent_type',
                  3 => 'parent_id',
                  4 => 'parent_name',
                  5 => 'invalid_email',
                  6 => 'opt_out',
                ),
              ),
              1 => 
              array (
                'name' => 'date_sent',
                'label' => 'LBL_DATE',
                'readonly' => true,
              ),
              2 => 
              array (
                'name' => 'to_collection',
                'type' => 'email-recipients',
                'label' => 'LBL_TO_ADDRS',
                'readonly' => true,
                'max_num' => -1,
                'fields' => 
                array (
                  0 => 'email_address_id',
                  1 => 'email_address',
                  2 => 'parent_type',
                  3 => 'parent_id',
                  4 => 'parent_name',
                  5 => 'invalid_email',
                  6 => 'opt_out',
                ),
                'span' => 6,
              ),
              3 => 
              array (
                'name' => 'have_read_c',
                'label' => 'LBL_HAVE_READ',
                'span' => 6,
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'brand_c',
                'label' => 'LBL_BRAND_C',
              ),
              5 => 
              array (
                'name' => 'have_read_needs_reply_c',
                'label' => 'LBL_HAVE_READ_NEEDS_REPLY_C',
              ),
              6 => 
              array (
              ),
              7 => 
              array (
                'name' => 'have_read_no_response_needed_c',
                'label' => 'LBL_HAVE_READ_NO_RESPONSE_NEEDED',
              ),
              8 => 
              array (
                'name' => 'description_html',
                'label' => 'LBL_MESSAGE_BODY',
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'description',
                ),
                'span' => 12,
              ),
              9 => 
              array (
                'name' => 'attachments_collection',
                'type' => 'email-attachments',
                'label' => 'LBL_ATTACHMENTS',
                'readonly' => true,
                'max_num' => -1,
                'fields' => 
                array (
                  0 => 'name',
                  1 => 'filename',
                  2 => 'file_size',
                  3 => 'file_source',
                  4 => 'file_mime_type',
                  5 => 'file_ext',
                  6 => 'upload_id',
                ),
                'span' => 12,
              ),
            ),
          ),
          2 => 
          array (
            'name' => 'panel_hidden',
            'label' => 'LBL_RECORD_SHOWMORE',
            'hide' => true,
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'cc_collection',
                'type' => 'email-recipients',
                'label' => 'LBL_CC',
                'readonly' => true,
                'max_num' => -1,
                'fields' => 
                array (
                  0 => 'email_address_id',
                  1 => 'email_address',
                  2 => 'parent_type',
                  3 => 'parent_id',
                  4 => 'parent_name',
                  5 => 'invalid_email',
                  6 => 'opt_out',
                ),
              ),
              1 => 
              array (
                'name' => 'bcc_collection',
                'type' => 'email-recipients',
                'label' => 'LBL_BCC',
                'readonly' => true,
                'max_num' => -1,
                'fields' => 
                array (
                  0 => 'email_address_id',
                  1 => 'email_address',
                  2 => 'parent_type',
                  3 => 'parent_id',
                  4 => 'parent_name',
                  5 => 'invalid_email',
                  6 => 'opt_out',
                ),
              ),
              2 => 'assigned_user_name',
              3 => 'parent_name',
              4 => 
              array (
                'name' => 'team_name',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'tag',
                'span' => 12,
              ),
              array (
                'name' => 'error',
              ),
              array (
                'name' => 'error_description',
              ),
              
            ),
          ),
        ),
        'templateMeta' => 
        array (
          'useTabs' => false,
        ),
      ),
    ),
  ),
);
