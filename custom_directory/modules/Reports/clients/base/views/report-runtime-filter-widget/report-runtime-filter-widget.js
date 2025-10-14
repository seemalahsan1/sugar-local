({
    extendsFrom: 'ReportsReportRuntimeFilterWidgetView',

    _getTargetField: function() {
        if (!this._targetModule) {
            return false;
        }

        if (this._targetField && (this._targetField.type === 'enum' || this._targetField.type === 'HighLightfield' ||this._targetField.type === 'Highlightfield') && this._targetField.function) {
            return this._targetField;
        }

        const targetField = app.utils.deepCopy(
            app.metadata.getField({
                module: this._targetModule,
                name: this._filterData.name,
            })
        );

        if (!targetField) {
            return false;
        }

        if ((targetField.type === 'enum' || targetField.type === 'HighLightfield' ||targetField.type === 'Highlightfield') && targetField.function) {
            const reportId = this.model.get('id');
            const url = app.api.buildURL('Reports/' + reportId + '/retrieveEnumFieldOptions');

            app.api.call('create', url, {
                targetField: targetField.name,
                targetModule: this._targetModule,
            }, {
                success: _.bind(this._updateTargetField, this),
            });
        }

        return targetField;
    },

    _getOperators: function() {
        let allOperators = this._reportData ? this._reportData.get('operators') : false;

        if (!allOperators) {
            allOperators = this.options.operators ? this.options.operators : false;
        }
        allOperators['Highlightfield'] = allOperators['enum'];
        allOperators['HighLightfield'] = allOperators['enum'];
        return allOperators ? allOperators[this._targetField.type] : false;
    },

    _updateFilterInput: function() {
        const qualifierName = this._filterData ? this._filterData.qualifier_name : '';
        const fieldType = this._targetField ? this._targetField.type : '';

        this._inputValue = false;
        this._inputValue1 = false;
        this._inputValue2 = false;
        this._inputValue3 = false;

        // it is ugly, unfortunately we had to keep the logic of the bwc reports when deciding what input type to render
        if (qualifierName === 'between') {
            this._inputType = 'text-between';
            this._inputValue = this._filterData.input_name0;
            this._inputValue1 = this._filterData.input_name1;
        } else if (qualifierName === 'between_dates') {
            this._updateBetweenDatesFilterData();
        } else if (qualifierName === 'between_datetimes') {
            this._updateBetweenDatetimesFilterData();
        } else if (qualifierName.indexOf('_n_days') != -1) {
            this._inputType = 'text';
            this._inputValue = this._filterData.input_name0;
        } else if (_.contains(['empty', 'not_empty'], qualifierName)) {
            this._inputType = false;
        } else if (_.contains(['date', 'datetime'], fieldType)) {
            this._updateDatetimeFilterData(qualifierName);
        } else if (fieldType === 'datetimecombo') {
            this._updateDatetimecomboFilterData(qualifierName);
        } else if (_.contains(['id', 'name', 'fullname', 'relate'], fieldType)) {
            this._updateNameFilterData(qualifierName);
        } else if (_.contains(['username', 'assigned_user_name'], fieldType)) {
            this._updateUsernameFilterData(qualifierName);
        } else if (_.contains(['enum', 'multienum', 'parent_type', 'timeperiod', 'currency_id', 'HighLightfield','Highlightfield'], fieldType)) {
            this._updateEnumFilterData(qualifierName);
        } else if (fieldType === 'bool') {
            this._inputType = 'enum-single';
            this._inputData = {
                yes: 'yes',
                no: 'no'
            };

            let _inputValue = _.first(this._filterData.input_name0);

            if (!_inputValue) {
                _inputValue = 'yes';

                this._filterData.input_name0 = [_inputValue];
            }

            this._inputValue = _inputValue;
        } else {
            this._inputType = 'text';
            this._inputValue = this._filterData ? this._filterData.input_name0 : '';
        }
    },
});
