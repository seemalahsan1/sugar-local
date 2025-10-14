<?php

class CustomInboundEmail extends InboundEmail {
    /**
     * returns the HTML for InboundEmail system settings
     * @return string HTML
     */
    function getSystemSettingsForm() {
        global $mod_strings;
        global $app_strings;

        ////	Case Macro
        $c = BeanFactory::newBean('Cases');

        $macro = $c->getEmailSubjectMacro();
        $oppMacro = $this->getCustomEmailSubjectMacro('inbound_email_opportunity_subject_macro');
        $leadMacro = $this->getCustomEmailSubjectMacro('inbound_email_lifelead_subject_macro');

        
        $ret =<<<eoq
                <form action="index.php" method="post" name="Macro" id="form">
                                        <input type="hidden" name="module" value="InboundEmail">
                                        <input type="hidden" name="action" value="ListView">
                                        <input type="hidden" name="save" value="true">

                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                                <td>
                                        <input 	title="{$app_strings['LBL_SAVE_BUTTON_TITLE']}"
                                                        accessKey="{$app_strings['LBL_SAVE_BUTTON_KEY']}"
                                                        class="button"
                                                        onclick="this.form.return_module.value='InboundEmail'; this.form.return_action.value='ListView';"
                                                        type="submit" name="Edit" value="  {$app_strings['LBL_SAVE_BUTTON_LABEL']}  ">
                                </td>
                        </tr>
                </table>

                <table width="100%" border="0" cellspacing="0" cellpadding="0" class="detail view">
                        <tr>
                                <td valign="top" width='10%' NOWRAP scope="row">
                                        <slot>
                                                <b>{$mod_strings['LBL_CASE_MACRO']}:</b>
                                        </slot>
                                </td>
                                <td valign="top" width='20%'>
                                        <slot>
                                                <input name="inbound_email_case_macro" type="text" value="{$macro}">
                                        </slot>
                                </td>
                                <td valign="top" width='70%'>
                                        <slot>
                                                {$mod_strings['LBL_CASE_MACRO_DESC']}
                                                <br />
                                                <i>{$mod_strings['LBL_CASE_MACRO_DESC2']}</i>
                                        </slot>
                                </td>
                        </tr>
                        <tr>
                                <td valign="top" width='10%' NOWRAP scope="row">
                                        <slot>
                                                <b>{$mod_strings['LBL_OPPORTUNITY_MACRO']}:</b>
                                        </slot>
                                </td>
                                <td valign="top" width='20%'>
                                        <slot>
                                                <input name="inbound_email_opportunity_macro" type="text" value="{$oppMacro}">
                                        </slot>
                                </td>
                                <td valign="top" width='70%'>
                                        <slot>
                                                {$mod_strings['LBL_OPPORTUNITY_MACRO_DESC']}
                                                <br />
                                                <i>{$mod_strings['LBL_OPPORTUNITY_MACRO_DESC2']}</i>
                                        </slot>
                                </td>
                        </tr>
                        <tr>
                                <td valign="top" width='10%' NOWRAP scope="row" style="background-color: var(--primary-content-active);border-color: var(--border-color);">
                                        <slot>
                                                <b>{$mod_strings['LBL_LEAD_MACRO']}:</b>
                                        </slot>
                                </td>
                                <td valign="top" width='20%'>
                                        <slot>
                                                <input name="inbound_email_lifelead_macro" type="text" value="{$leadMacro}">
                                        </slot>
                                </td>
                                <td valign="top" width='70%'>
                                        <slot>
                                                {$mod_strings['LBL_LEAD_MACRO_DESC']}
                                                <br />
                                                <i>{$mod_strings['LBL_LEAD_MACRO_DESC2']}</i>
                                        </slot>
                                </td>
                        </tr>
                </table>
                </form>
eoq;
        return $ret;
    }
    
    function getCustomEmailSubjectMacro($configVariable)
    {
        global $sugar_config;
        return (isset($sugar_config[$configVariable]) && !empty($sugar_config[$configVariable])) ?
            $sugar_config[$configVariable] : '';
    }
}

