<?php

/*
 * This file is part of the 'Google News 2 Dashlet'.
 * Copyright [2016/08/22] [Olivier Nepomiachty - SugarCRM]
 * 
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 * 
 *     http://www.apache.org/licenses/LICENSE-2.0
 * 
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 * 
 * Author: Olivier Nepomiachty SugarCRM
 */

$viewdefs['base']['view']['googlesearch-contact'] = array(
    'dashlets' => array(
        array(
            'label' => 'Google News search for contact',
            'description' => 'Google News search for the current contact or lead',
            'config' => array(
            ),
            'preview' => array(
            ),
            'filter' => array(
                'module' => array(
                    'Contacts',
                    'Leads',
                ),
                'view' => 'record'
            ),
        ),
    ),
    'config' => array(
        'fields' => array(
        ),

    ),
);

