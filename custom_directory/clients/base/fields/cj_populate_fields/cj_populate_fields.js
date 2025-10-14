({
    singleFieldContainerHtml: null,
    items: null,
    moduleFields: null,
    selectedModuleFields: [],
    prevRelatedModuleFieldValue: null,
    blackListedFieldTypes: ["id", "link", "currency_id", "image", "relate", "datetimecombo", "currency", "html"],
    events: {
        "click .btn[name=add]": "addItem",
        "click .btn[name=remove]": "removeItem"
    },
    initialize: function (options) {
        this._super("initialize", [options]);
    },
    _render: function () {
        this._super("_render");
    },
    resetField: function () {
        _.each(
            this.selectedModuleFields,
            function (value, key) {
                this.model.unset(key);
            },
            this
        );
        this.selectedModuleFields = [];
        this.singleFieldContainerHtml = null;
    },
    format: function (value) {
        if (_.isEmpty(this.model.get("populate_fields"))) {
            this.model.set("populate_fields", "{}");
        }

        if (!_.isUndefined(this.model.get("populate_fields")) && !_.isEmpty(JSON.parse(this.model.get("populate_fields")))) {
            this.model.set("cj_populate_fields", "-"); //display selected values on detail view
            return JSON.parse(this.model.get("populate_fields"));
        }

        if (!_.isUndefined(this.model.get("populate_fields")) && _.isEmpty(JSON.parse(this.model.get("populate_fields")))) {
            this.model.set("cj_populate_fields", null); //revert back to initial blank state in detail view.
        }
    },
    updateDropdownOptionsField: function () {
        //if activity type changes then start the field as a fresh field from scratch
        this.singleFieldContainerHtml = null;
        this.model.set("populate_fields", "{}");
        this._render();
    },
    initSingleFieldContainer: function () {
        //initialize the dropdown field with the names of the fields to select from
        this.loadModuleFields();

        if (_.isEmpty(this.items)) {
            this.$("#cj-custom-fieldset-container").hide();
            this.$("#cj-empty-module-fields").addClass("ellipsis_inline");
            return;
        }

        this.$("#cj-custom-fieldset-container").show();
        this.$("#cj-empty-module-fields").removeClass("ellipsis_inline");
        _.each(
            this.items,
            function (value, key) {
                this.$(".cj-single-field-dropdown").append('<option value="' + key + '">' + value + "</option>");
            },
            this
        );
        this.singleFieldContainerHtml = $(".cj-single-field-parent-container").html(); //save the html container for future use.
    },
    renderDropdownField: function (value, trigger) {
        var self = this;
        var $el = this.$("select.cj-single-field-dropdown").last();
        $el.select2();
        if (!_.isNull(value)) {
            //in case we are re-rendering the fields and want to pre-select the dropdown value
            $el.select2("val", value);
        }
        $el.on("change", _.bind(this.renderNewField, this));
        if (_.isEqual(trigger, true)) {
            $el.trigger("change");
        }
        $el.on("change", function () {
            /*remove the option selected in the dropdown
             *from other dropdowns to avoid duplication of
             *selection of same fields in multiple dropdowns.
             */
            self.readjustDropdownSelectionValues("change", this);
        });
        if ($el.children().length === 1) {
            $el.parent().find("button[name='add']").hide();
        }
        return $el;
    },
    getAllModuleFields: function (moduleName) {
        var fields = {};
        if (!app.acl.hasAccess("access", moduleName)) {
            return fields;
        }
        var moduleDef = app.metadata.getModule(moduleName);
        _.each(
            moduleDef.fields,
            function (field, fieldName) {
                if (
                    field.extensive_filters !== false &&
                    field.dbType !== "id" &&
                    field.source !== "non-db" &&
                    field.studio !== false &&
                    field.studio !== "false" &&
                    field.readonly !== true &&
                    this.isEmpty(field.formula) &&
                    this.isEmpty(field.function) &&
                    this.isEmpty(field.function_bean) &&
                    !_.isObject(field.studio) &&
                    !_.contains(this.blackListedFieldTypes, field.type) &&
                    !_.contains(this.blackListedFieldNames, fieldName) &&
                    !this.includeSubString(fieldName)
                ) {
                    fields[fieldName] = app.lang.get(field.vname, moduleName);
                }
            },
            this
        );
        this.moduleFields = moduleDef.fields; //save the field definitions for future use.
        return fields;
    },
    addItem: _.debounce(function (evt) {
        if (!_.isNull(this.singleFieldContainerHtml)) {
            var flag = this.addNewRow(true, null); //Add a new row.
            if (!flag) {
                //If all the fields have already been added, don't add more rows.
                return;
            }
            this.renderDropdownField(null, true); //Render the selected field.
            this.updateFieldValues();
        }
    }, 0),
    addNewRow: function (checkLast, value) {
        $appendEl = $(this.singleFieldContainerHtml); //get the container
        $appendEl.css({ "margin-top": "5px" }); //add spacing between rows
        $appendEl.find("button[name='remove']").css({ display: "inline-block" });
        if (!_.isNull(value)) {
            $appendEl.find("select.cj-single-field-dropdown").val(value); //pre-select value in dropdown
        }
        this.readjustDropdownSelectionValues("add", $appendEl); //remove selected dropdown option from other dropdowns
        if (checkLast && $appendEl.find("option").length < 1) {
            //if all the values are already select, don't add another row.
            return false;
        }
        this.$(".cj-single-field-parent-container").append($appendEl); //add new row in the DOM
        if ($appendEl.find("select.cj-single-field-dropdown").children().length === 1) {
            $appendEl.find("button[name='add']").hide();
        }
        $appendEl.prev().find("button[name='add']").hide(); //hide the "+" button
        $appendEl.prev().find("button[name='remove']").show(); //show the "-" button

        return true;
    },
    hasChanged: function () {
        //check if the value of the field has changed from the initial value when the model was Synced
        if (this.model.get("populate_fields") === this.prevRelatedModuleFieldValue) {
            return false;
        } else {
            return true;
        }
    },
    readjustDropdownSelectionValues: function (isCase, ele) {
        var $singleFieldContainer = this.$(".cj-single-field-container");
        var singleFieldDropDown = "select.cj-single-field-dropdown";

        if (isCase === "add") {
            //Remove the option added in the new row from all the othe dropdowns
            $singleFieldContainer.each(function () {
                ele.find("option[value='" + $(this).find(singleFieldDropDown).val() + "']").remove();
            });
            $singleFieldContainer.find("option[value='" + ele.find("select").val() + "']").remove();
        } else if (isCase === "remove") {
            //Re-add the option removed option in all the othe dropdowns
            $singleFieldContainer.find(singleFieldDropDown).append(ele);
        } else if (isCase === "change" && $singleFieldContainer.length > 1) {
            //if a dropdown value has changed in an existing dropdown,
            //we need to re-adjust the selectable values in all the other dropdowns.
            var $selectContainer = $(this.singleFieldContainerHtml);
            this.$(singleFieldDropDown).each(function () {
                $selectContainer.find("option[value='" + $(this).val() + "']").remove();
                $(this)
                    .find("option")
                    .not("option[value='" + $(this).val() + "']")
                    .remove();
            });
            $options = $selectContainer.find(singleFieldDropDown).html();
            this.$(singleFieldDropDown).each(function () {
                $(this).append($options);
            });
        }
    },
    loadMissingFieldValue: function (model, data, options) {
        var self = this;
        var newModel = app.data.createBean(data._module, { id: data.id });

        //sync the value of the field with the database
        newModel.fetch({
            fields: ["populate_fields"],
            success: function () {
                if (_.isEmpty(newModel.get("populate_fields"))) {
                    //if value is empty in DB, then initialize and empty object
                    self.model.set("populate_fields", "{}");
                    self.prevRelatedModuleFieldValue = "{}";
                } else {
                    self.model.set("populate_fields", newModel.get("populate_fields"));
                    self.prevRelatedModuleFieldValue = newModel.get("populate_fields"); //save the value to revert if user hits cancel.
                }
                self.render();
            }
        });
    },
    handleCancel: function () {
        if (this.model) {
            this.model.set("populate_fields", this.prevRelatedModuleFieldValue); //revert the value to previously synced value with DB.
            this.format();
        }
    },
    isEmpty: function (obj) {
        if (_.isEmpty(obj) || _.isUndefined(obj) || _.isNull(obj)) {
            return true;
        }
        return false;
    },
    includeSubString: function (fieldName) {
        if (
            fieldName.includes("cj_") ||
            fieldName.includes("repeat_") ||
            fieldName.includes("customer_journey") ||
            fieldName.includes("dri_")
        ) {
            return true;
        }
        return false;
    },
    /**
     * @inheritdoc
     */
    _dispose: function () {
        this.context.off("button:cancel_button:click");
        this._super("_dispose");
    }
});
