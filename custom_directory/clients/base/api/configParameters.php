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
if (!defined('sugarEntry') || !sugarEntry)
    die('Not A Valid Entry Point');

class configParameters extends SugarApi {

    public function registerApiRest() {
        return array(
            'configParameters' => array(
                //request type
                'reqType' => 'GET',
                //endpoint path
                //'path' => array('contactGoogle', 'search1'),
                'path' => array('configParameters', '?'),
                //endpoint variables
                'pathVars' => array('', 'name'),
                //method to call
                'method' => 'getConfig',
                //short help string to be displayed in the help documentation
                'shortHelp' => 'Google search: current module',
                //long help to be displayed in the help documentation
                'longHelp' => ''
        ));
    }

    public function getConfig($api, $args) {
        $name = $args['name'];
        if (isset($name)) {
            global $db;
            $query = "select description from cp_configuration_parameters where name= '$name'";
            $result = $db->query($query, true);
            $row = $db->fetchByAssoc($result);
            return $row['description'];
        } else {
            return null;
        }
    }

}

?>