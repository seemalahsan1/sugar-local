<?php

if(!defined('sugarEntry')) define('sugarEntry', true);
$viewdefs['base']['view']['quote_widget'] = array(
     //Dashlet metadata
    'dashlets' => array(
        array(
            'label' => 'Generate Quote',
            'description' => 'Quote Widget to generate Quote',
            'config' => array(
                // Default config values
                'frameHeight' => '100%',
            ),
            'preview' => array(),
           'filter' => array (
                'module' => array (
                    'Leads',
                    
                ),
                'view' => 'record'
            ),
			
        ),
    ),
    /* //View metadata for Dashlet Config page
    'config' => array(
        'fields' => array(
            array(
                'name' => 'frameHeight',
                'label' => 'Dashlet Height',
                'type' => 'text',
            ),
        ),
    ), */
);