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
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');


class GoogleNews2Api extends SugarApi
{
    public function registerApiRest()
    {
        return array(
            'GetMyAccountsMap1Endpoint' => array(
                //request type
                'reqType' => 'GET',
                //endpoint path
                //'path' => array('contactGoogle', 'search1'),
                'path' => array('googlenews2', '?'),
                //endpoint variables
                'pathVars' => array('', '', 'data'),
                //method to call
                'method' => 'search_module',
                //short help string to be displayed in the help documentation
                'shortHelp' => 'Google search: current module',
                //long help to be displayed in the help documentation
                'longHelp' => ''
            ));
    }

    //   #######################################
    //  ######## search_module ################
    // #######################################
    // accounts / contacts
    public function search_module($api, $args)
    {
        if (!isset($args['query'])) {
            return '[]';
            exit;
        }
        $query = filter_var(urldecode($args['query']), FILTER_UNSAFE_RAW);

        $raw = false;
        if (isset($args['raw'])) {
            $raw = ($args['raw'] == '1');
        }

        $my_admin = new Administration();
        $focus = $my_admin->getSettings();
        $key = $focus->settings['social_google_key'];
        $cx = $focus->settings['social_google_cx'];
        if (($key == '') || ($cx == '')) {
            $google_data = array('q' =>  rawurlencode($query));
            $rez = $this->call_service('https://gnews.sugarcrmdemo.com/api/newsfetch', $google_data, 'cache');
            $data = json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $rez), true );
        } else {
            $url = 'https://www.googleapis.com/customsearch/v1element?q=%s%s%s&cx=%s&key=%s';
            $url_encoded = sprintf($url, '%22', rawurlencode($query), '%22', $cx, $key);
            $resp = $this->call_service( $url_encoded, '', 'direct');
            $rez = json_decode($resp);
            $r = json_encode($rez->results);
            $data = json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $r), true );
        }

        if ($raw) {
            return $data;
            exit;
        }

        if (!empty($data)) {
            $resp = array();
            foreach ($data as $k) {
                $m = array(
                    'title' => $k['titleNoFormatting'],
                    'content' => $k['contentNoFormatting'],
                    'link' => rawurldecode($k['url']),
                    'displayLink' => $k['formattedUrl'],
                    'thumbnail_width' => (empty($k['richSnippet']['cseThumbnail']) ? '' : $k['richSnippet']['cseThumbnail']['width']),
                    'thumbnail_height' => (empty($k['richSnippet']['cseThumbnail']) ? '' :$k['richSnippet']['cseThumbnail']['height']),
                    'thumbnail_src' => (empty($k['richSnippet']['cseThumbnail']) ? '' : $k['richSnippet']['cseThumbnail']['src']),
                );
                array_push($resp, $m);
            }
            return ($resp);
        }

        return $resp = array(array('title' => null));

    }

    // ############# call_service #############
    private function call_service(
        $url,
        $google_data = array(),
        $req_call
    )
    {
        $curl_request = curl_init();

        if ($req_call == 'cache'){
            curl_setopt_array($curl_request, array(
                CURLOPT_URL => $url,
                CURLOPT_POST => sizeof($google_data),
                CURLOPT_POSTFIELDS => $google_data,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_RETURNTRANSFER => true,
            ));
        } else {
            curl_setopt_array($curl_request, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true
            ));
        }

        $response = curl_exec($curl_request);
        if (!curl_errno($curl_request)) {
            $info = curl_getinfo($curl_request);
            //   $GLOBALS['log']->fatal("Gnews Info: " . 'Took ' . $info['total_time'] . ' seconds to send a request to ' . $info['url'], "\n");
        } else {
            $GLOBALS['log']->fatal("Gnews Curl error: " . curl_errno($curl_request));
        }
        curl_close($curl_request);

        return $response;
    }

}

?>