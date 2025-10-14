<?php

if(!defined('sugarEntry')) define('sugarEntry', true);
$viewdefs['base']['view']['conversion'] = array(
     //Dashlet metadata
    'dashlets' => array(
        array(
            'label' => 'Missing Information to Convert',
            'description' => 'Missing Information to Convert a lead to a member',
            'config' => array(
                // Default config values
                'frameHeight' => '100%',
            ),
            'preview' => array(),
            'filter' => array('module' => array (
                    'Leads',
                    ),
                'view' => 'record'),
			
        ),
    ),
    //View metadata for Dashlet Config page
    'config' => array(
        'fields' => array(
            array(
                'name' => 'frameHeight',
                'label' => 'Dashlet Height',
                'type' => 'text',
            ),
        ),
    ),
);