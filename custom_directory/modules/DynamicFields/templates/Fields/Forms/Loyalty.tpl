{include file="modules/DynamicFields/templates/Fields/Forms/enum.tpl"}
<table>
    <tr>
        <td class='mbLBL' style="min-width: 100px;padding-top: 5px;">{sugar_translate module="DynamicFields" label="LBL_LOYALTYFIELD_ICON_WIDTH"}:</td>
        <td><input type='number' name="icon_width" id='icon_width' value='{$ICON_WIDTH}'></td>
    </tr>
    <tr>
        <td class='mbLBL' style="min-width: 100px;padding-top: 5px;">{sugar_translate module="DynamicFields" label="LBL_LOYALTYFIELD_ICON_HEIGHT"}:</td>
        <td><input type='number' name="icon_height" id='icon_height' value='{$ICON_HEIGHT}'></td>
    </tr>
    <tr>
        <td class='mbLBL' style="min-width: 100px;">{sugar_translate module="DynamicFields" label="LBL_LOYALTYFIELD_ICONS"}:</td>
        <td id="icons_value_container">
        </td>
    </tr>
</table>
{literal}
<script type="text/javascript">

    updateList();
    $("#options").change(function(){updateList()});

    ModuleBuilder.dropdownChanged = function(value) {
        var select = document.getElementById('default[]').options;
        while(select.length > 0) {
            select[0] = null;
        }
        ModuleBuilder.asyncRequest(
                'module=ModuleBuilder&action=get_app_list_string&key=' + value +
                '&view_package=' + ModuleBuilder.MBpackage + '&view_module=' + ModuleBuilder.module,
                ModuleBuilder.dropdownChangedCallback
        );

        ModuleBuilder.asyncRequest(
                'module=ModuleBuilder&action=get_app_list_string&key=' + value +
                '&view_package=' + ModuleBuilder.MBpackage + '&view_module=' + ModuleBuilder.module,
                updateList
        );
    }

    function updateList(response) {
        {/literal}
        {$ICONS}
        {$SELECTED_DROPDOWN}
        {literal}
        var list = app.lang.getAppListStrings($("#options").val());
        $("#icons_value_container").html('');
        var html = "";
        var color = "";

        if (typeof response != 'undefined') {
            list = YAHOO.lang.JSON.parse(response.responseText);
        }
        $.each(list, function(key, value){
            if (key == '' && typeof iconsDef[key] == 'undefined') {
                key = 0;
            }
            html += "<div>" +
                    "<span style='display: inline-block; margin: 0px 5px 15px 15px; width: 50px;'>" + value + ":</span>" +
                    "<input type='file' id='icon_" + key + "' value='" + iconsDef[key] + "'>" +
                    "<input type='hidden' name='icons[" + key + "]' value='" + iconsDef[key] + "'>";
            if (iconsDef[key]) {
                html += "<img src='custom/uploads/icons/" + iconsDef[key] + "' style='height: 50px; vertical-align: middle;'/>";
            }
            html += "</div>";
        });

        $("#icons_value_container").html(html);

        $.each($("input[id*=icon]"), function (i, el) {
            $(el).change(function () {
                var reader = new FileReader();
                reader.readAsDataURL(this.files[0]);
                reader.onload = uploadFile;

                window.newFileName = $(this).val();
                var nameParts = $(this).val().split('\\');
                $(this).next().val(nameParts[nameParts.length - 1] + ".png");
            });
        });
    }

    function uploadFile(event) {
        ajaxStatus.showStatus(SUGAR.language.get('app_strings', 'LBL_LOADING_PAGE'));
        ModuleBuilder.toggleButtons();
        var result = event.target.result;
        var fileName = window.newFileName; //Should be 'picture.jpg'
        $.post('index.php?module=ModuleBuilder&action=upload_file&view_package=' +
                ModuleBuilder.MBpackage + '&view_module=' +
                ModuleBuilder.module,
                { data: result, name: fileName, csrf_token: SUGAR.csrf.form_token }, function (a,b,c) {
                    ajaxStatus.hideStatus();
                    ModuleBuilder.toggleButtons();
                });
    }
</script>
{/literal}
