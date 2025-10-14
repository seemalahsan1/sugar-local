<?php
define('HAMBS_API_INCLUDED', TRUE);
require_once('include/SugarQuery/SugarQuery.php');

use Sugarcrm\Sugarcrm\Security\HttpClient\ExternalResourceClient;
use Sugarcrm\Sugarcrm\Security\HttpClient\RequestException;

class CRMS_Hambs
{
    private $_brand = '';
    private $_config;

    public function __construct($brand = '')
    {
        $this->_brand = $brand;
        $this->_config = $this->_getConfiguration();
    }

    /**
     * Retrieve the configuraiton for the API
     */
    private function _getConfiguration()
    {
        $process = $this->_fetchRecordsByField('BR_Brand', 'brand_c', $this->_brand);
        return $process[0];
    }

    private function _fetchRecordsByField($module, $field, $value, $select = '*')
    {
        $bean = BeanFactory::getBean($module);
        //create first query
        $query = new SugarQuery();
        $query->select($select);
        $query->from($bean,['add_deleted' => 1, 'team_security' => false]);
        $query->where()->equals($field, $value);
        return $query->execute();
    }

    public function getTokenCC()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->_config['loginurl_c'] . '/token');

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'Grant_Type=client_credentials&client_id=' . $this->_config['client_id_c'] . '&client_secret=' . $this->_config['client_secret_c']);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $final_response = json_decode($response, 1);
        curl_close($ch);
        //$GLOBALS['log']->fatal("Token Request is:" . $this->_config['loginurl_c']."/token?Grant_Type=client_credentials&client_id=" . $this->_config['client_id_c'] . "&client_secret=" . $this->_config['client_secret_c']);
        //$GLOBALS['log']->fatal("Token Response is:" . print_r($final_response, true));
        //$GLOBALS['log']->fatal("Token is:" . $final_response["access_token"]);
        if (empty($response)) {
            return "No response - server down or client id wrong";
        }
        if (!isset($final_response['error'])) {
            return $final_response["access_token"];
        } else {
            if (isset($final_response['error'])) {
                return $final_response['error'];
            } else {
                return "No response - server down or client id wrong";
            }
        }
    }

    public function getTokenPass()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->_config['loginurl_c'] . '/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'Grant_Type=password&username=' . $this->_config['username_c'] . '&password=' . $this->_config['password_c'] . '&client_id=' . $this->_config['client_id_c'] . '&client_secret=' . $this->_config['client_secret_c']);

        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $response = curl_exec($ch);
        $final_response = json_decode($response, 1);
        curl_close($ch);
        //$GLOBALS['log']->fatal("getTokenPass Response is:" . print_r($final_response));
        
        if (empty($response)) {
            return "No response - server down or client id wrong";
        }
        if (!isset($final_response['error'])) {
            return $final_response["access_token"];
        } else {
            if (isset($final_response['error'])) {
                return $final_response['error'];
            } else {
                return "No response - server down or client id wrong";
            }
        }
    }

    public function addMembership($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['postmembershipurl_c'];
        return $this->PostData($endpoint, $payload, true);
    }

    public function getMembership($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getmembershipurl_c'] . "/" . $payload;
        return $this->GetData($endpoint, true);
    }

    public function getMembershipCommGrp($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['GetMembershipCommGrpURL'] . "/" . $payload;
        return $this->GetData($endpoint);
    }

    public function PostData($endpoint, $payload, $addMember = false)
    {
        $CCtoken = $this->getTokenCC();

        /* $GLOBALS['log']->fatal('CRMS GF: Curl params '. print_r(array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HEADER => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,

            CURLOPT_HTTPHEADER => array(
                // 'ClientId: ' . $this->_config['client_id_c'],
                // 'PartyID: ' . $this->_config['partyid_c'],
                'Authorization: Bearer ' . $CCtoken,
                'Content-Type: application/json'
            ),
        ), true)); */
        
        // // ExternalResourceClient POST JSON
        // try {

        //     // $auth_basic = base64_encode("$this->username:$this->password");
        //     $headers = [
        //         'Content-Type' => 'application/json',
        //         'Authorization' => 'Basic ' . $CCtoken
        //     ];

        //     $response = (new ExternalResourceClient())->post($endpoint, json_encode($payload), $headers);
        //     $GLOBALS['log']->fatal('CRMS GF: Curl response '. print_r($response, true));

        // } catch (RequestException $e) {
        //     throw new \SugarApiExceptionError($e->getMessage());
        // }

        // $parsed = !empty($response) ? json_decode($response->getBody()->getContents(), true) : null;
        // // return $parsed;
        // $GLOBALS['log']->fatal('CRMS GF: Curl parsed '. print_r($parsed, true));

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HEADER => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,

            CURLOPT_HTTPHEADER => array(
                // 'ClientId: ' . $this->_config['client_id_c'],
                // 'PartyID: ' . $this->_config['partyid_c'],
                'Authorization: Bearer ' . $CCtoken,
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        //$GLOBALS['log']->fatal('CRMS GF: Curl response '. print_r($response, true));

        $headerSize = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $headerStr = substr($response, 0, $headerSize);
        $bodyStr = substr($response, $headerSize);

        $final_response = json_decode($bodyStr, 1);
        curl_close($curl);
        //$GLOBALS['log']->fatal('CRMS GF: Curl final_response '. print_r($final_response, true));

        if (empty($response)) {
            return "";
        }
        if (!isset($final_response['error'])) {
            if ($addMember) {
                $header_array = $this->headersToArray($headerStr);
                foreach ($header_array as $one_key => $one_header) {
                    $GLOBALS['log']->fatal("Posting membership response 1 " . json_encode($one_key, 1));
                    $GLOBALS['log']->fatal("Posting membership response 2 " . json_encode($one_header, 1));
                    if ($one_key == "Location") {
                        // if (strpos($one_key, "Location") === false) 
                        $full_location = explode("memberships/", $one_header);
                        $newMemberid = trim($full_location[1]);
                    }
                }
                if (!empty($newMemberid)) {
                    return $newMemberid;
                } else {
                    return $final_response;
                }
            } else {
                return $final_response;
            }
        } else {
            if (isset($final_response['error'])) {
                return $final_response['error'];
            } else {
                return "";
            }
        }
    }

    private function headersToArray($str)
    {
        $headers = array();
        $headersTmpArray = explode("\r\n", $str);
        for ($i = 0; $i < count($headersTmpArray); ++$i) {
            // we dont care about the two \r\n lines at the end of the headers
            if (strlen($headersTmpArray[$i]) > 0) {
                // the headers start with HTTP status codes, which do not contain a colon so we can filter them out too
                if (strpos($headersTmpArray[$i], ":")) {
                    $headerName = substr($headersTmpArray[$i], 0, strpos($headersTmpArray[$i], ":"));
                    $headerValue = substr($headersTmpArray[$i], strpos($headersTmpArray[$i], ":") + 1);
                    $headers[$headerName] = $headerValue;
                }
            }
        }
        return $headers;
    }
    //Sara - Updation Starts Here
    public function getBSBDetails($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getbsburl_c'] . "/" . $payload;

        return $this->GetData($endpoint);
    }
    public function getMembershipClassURL()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getmembershipclassurl_c'];

        return $this->GetData($endpoint);
    }
    public function getProductSets()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getproductseturl_c'];

        return $this->GetData($endpoint);
    }
    public function getRelationshipURL()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getrelationshipurl_c'];

        return $this->GetData($endpoint);
    }
    public function getHealthFunds()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['gethealthfunds_c'];

        return $this->GetData($endpoint);
    }
    public function getCoverStatusReasons()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getcoverstatusreasons_c'];

        return $this->GetData($endpoint);
    }
    public function getCreditAccountTypes()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getcreditaccounttypes_c'];

        return $this->GetData($endpoint);
    }
    public function getDebitAccountTypes()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getdebitaccounttypes_c'];

        return $this->GetData($endpoint);
    }
    public function getTitles()
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['gettitleurl_c'];

        return $this->GetData($endpoint);
    }
    public function getGroupsList($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getgrouplisturl_c'] . "?" . $payload;

        return $this->GetData($endpoint);
    }
    public function getEligibleProductRates($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['geteligibleproductrates_c'] . "?" . $payload;

        return $this->GetData($endpoint);
    }
    public function getRateQuotes($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getratequotes_c'];

        return $this->PostData($endpoint, $payload);
    }
    public function searchMemberships($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/api/v1/" . $this->_config['searchmembershipurl_c'];

        return $this->PostData($endpoint, $payload);
    }
    public function getRebatePercentage($payload)
    {
        // $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getratequotes_c'] . $payload;

        // return $this->GetData($endpoint);
    }
    public function getCalculatedLHC($payload)
    {
        $endpoint = $this->_config['loginurl_c'] . "/v1/" . $this->_config['getcalculatelhc_c'];

        return $this->PostData($endpoint, $payload);
    }

    public function GetData($endpoint, $password = false)
    {
        if ($password) {
            $CCtoken = $this->getTokenPass();
        } else {
            $CCtoken = $this->getTokenCC();
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $CCtoken
            ),
        ));


        $response = curl_exec($curl);
        $final_response = json_decode($response, 1);
        curl_close($curl);

        if (empty($response)) {
            return "No response - server down or client id wrong";
        }
        if (!isset($final_response['error'])) {
            return  $final_response;
        } else {
            if (isset($final_response['error'])) {
                return $final_response['error'];
            } else {
                return "No response - server down or client id wrong 1";
            }
        }
    }

    //Sara - Updation Ends Here
}
