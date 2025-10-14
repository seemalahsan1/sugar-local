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
({
    plugins: ['Dashlet'],

    initialize: function(options) {
        this._super('initialize', [options]);
        this.refresh = _.bind(this.loadData, this);
        this.listenTo(app.controller.context.get('model'), 'sync', this.refresh);
    },

    initDashlet: function () {
        this.dataloaded = false;
    },

    _render: function() {
        if (this.dataloaded) {
            this._super('_render');
        }
    },

    loadData: function (options) {
        if (_.isUndefined(this.model) || _.isUndefined(this.model.get("first_name")) || _.isUndefined(this.model.get("last_name")) || _.isUndefined(this.model.get("account_name"))) {
            return;
        }
        var first_name = this.model.get("first_name");
        var last_name = this.model.get("last_name");
        var account_name = this.model.get("account_name");
        if (account_name == 'B2C') account_name = '';
        var query = first_name + ' ' + last_name + ' ' + account_name;
        var self = this;
        app.api.call('GET', app.api.buildURL('googlenews2/contact?query='+query+'&raw=0'), null,
            {
                success: function (data) {
                    if (this.disposed) {
                        return;
                    }
                    self.dataloaded = true;
                    self.gnews = {};
                    _.extend(self.gnews, data);
                    self.render();
                },
            });
    }

})

