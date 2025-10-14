<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
/*
 * Your installation or use of this SugarCRM file is subject to the applicable
 * terms available at
 * http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/.
 * If you do not agree to all of the applicable terms or do not have the
 * authority to bind the entity as an authorized representative, then do not
 * install or use this SugarCRM file.
 *
 * Copyright (C) SugarCRM Inc. All rights reserved.
 */
/*********************************************************************************/

global $timedate;
global $mod_strings;
global $app_list_strings;
global $app_strings;
global $current_user;

if (!is_admin($current_user)) sugar_die("Unauthorized access to administration.");

$my_admin = new Administration();
$focus = $my_admin->getSettings();

if (!empty($_REQUEST['icc_action']) && $_REQUEST['icc_action'] == 'save') {
	$my_admin->saveSetting('social', 'twitter_consumer_key', $_REQUEST['twitter_consumer_key'], '');
	$my_admin->saveSetting('social', 'twitter_consumer_secret', $_REQUEST['twitter_consumer_secret'], '');
	$my_admin->saveSetting('social', 'twitter_oauth_token', $_REQUEST['twitter_oauth_token'], '');
	$my_admin->saveSetting('social', 'twitter_oauth_token_secret', $_REQUEST['twitter_oauth_token_secret'], '');
    $my_admin->saveSetting('social', 'google_key', $_REQUEST['google_key'], '');
	$my_admin->saveSetting('social', 'googlemaps_key', $_REQUEST['googlemaps_key'], '');
	$my_admin->saveSetting('social', 'google_cx', $_REQUEST['google_cx'], '');
	$my_admin->saveSetting('social', 'bing_client_id', $_REQUEST['bing_client_id'], '');
	$my_admin->saveSetting('social', 'bing_client_secret_key', $_REQUEST['bing_client_secret_key'], '');

	header('Location: index.php?module=Administration&action=index');
	exit;
	
}

echo getClassicModuleTitle(
        "Administration",
        array(
            "<a href='index.php?module=Administration&action=index'>".translate('LBL_MODULE_NAME','Administration')."</a>",
           $mod_strings['SM_LBL_SECTION_DESCRIPTION'],
           ),
        false
        );
global $currentModule;


$GLOBALS['log']->info("Administration Social Media dashlet configuration");

$xtpl=new XTemplate ('custom/modules/Administration/smconfig.html');
$xtpl->assign("MOD", $mod_strings);
$xtpl->assign("APP", $app_strings);

$xtpl->assign("RETURN_MODULE", "Administration");
$xtpl->assign("RETURN_ACTION", "index");

$xtpl->assign("MODULE", $currentModule);

// Twitter
$xtpl->assign("twitter_consumer_key", $focus->settings['social_twitter_consumer_key']);
$xtpl->assign("twitter_consumer_secret", $focus->settings['social_twitter_consumer_secret']);
$xtpl->assign("twitter_oauth_token", $focus->settings['social_twitter_oauth_token']);
$xtpl->assign("twitter_oauth_token_secret", $focus->settings['social_twitter_oauth_token_secret']);
// Google
$xtpl->assign("google_key", $focus->settings['social_google_key']);
$xtpl->assign("google_cx", $focus->settings['social_google_cx']);
$xtpl->assign("googlemaps_key", $focus->settings['social_googlemaps_key']);
// Bing
$xtpl->assign("bing_client_id", $focus->settings['social_bing_client_id']);
$xtpl->assign("bing_client_secret_key", $focus->settings['social_bing_client_secret_key']);

$xtpl->parse("main");

$xtpl->out("main");

$javascript = new javascript();
$javascript->setFormName("EditView");
echo $javascript->getScript();

?>
