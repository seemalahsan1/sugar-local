({
    availableActions: [
        { value: '', label: '' },
        { value: 'field_name_placement|field_on_top', label: 'Field Label Placement on Top' },
        { value: 'field_name_placement|field_on_side', label: 'Field Label Placement on Side' },
    ],

    users: [],

    isLicenceValid: true,

    isFormValid: true,
    
    events: {
        'click [id=crms-user-pref-save]': 'saveConfig',
        'click [id=crms-user-pref-cancel]': 'cancelConfig',
        'click [id=select-all-users]': 'selectAllUsers',
    },

    initialize: function (options) {
        var self = this;

        app.api.call('get', app.api.buildURL('Users?max_num=1000'), {}, {
            success: _.bind(this.populateUsers, this),
            error: _.bind(this.populateUsers, this)
        });

        this._super('initialize', [options]);
    },

    _renderHtml: function() {
        var self = this;
        this._super('_renderHtml');
    },

    /**
     * validate the form
     */
    validateForm: function () {
        
        var self = this;
        
        if ($('#frm_crms_user_pref').find('.user-checkbox:checked').length <= 0){
            app.alert.show('cup-user-not-selected', {
                level: 'error',
                messages: 'Please select atleast one user',
                autoClose: true
            });
            self.isFormValid = false;
        }
        else if ($('#cup_action').val() == ''){
            app.alert.show('cup-action-not-selected', {
                level: 'error',
                messages: 'Please select an action',
                autoClose: true
            });
            self.isFormValid = false;
        }
    },

    /**
     * Save changes to config parameters
     */
    saveConfig: function (ev) {

        var self = this;

        ev.preventDefault();

        this.isFormValid = true;

        this.validateForm();

        if(this.isFormValid){

            var data = {
                    action: $('#cup_action').val(),
                    user_list: []
                };

            $('#frm_crms_user_pref').find('.user-checkbox:checked').each(function(){
                data.user_list.push($(this).val());
            });

            app.api.call('create', app.api.buildURL('CRMS_Utilities/user-pref'), data, {
                success: _.bind(self.handleSaveConfig, self),
                error: _.bind(self.handleSaveConfig, self)
            });
        }
    },

    /**
     * Select all the users
     */
    selectAllUsers: function(ev){
        console.log('selectAllUsers');
        console.log(ev);
        console.log($(ev.target).prop('checked'));

        if($(ev.target).prop('checked') == true){
            $('.user-checkbox').prop('checked', true);
        } else {
            $('.user-checkbox').prop('checked', false);
        }
    },

    /**
     * Cancel changes to config parameters
     */
    cancelConfig: function(ev){
        ev.preventDefault();
        app.router.navigate('Administration', {trigger: true});
    },

    /**
     * Handle the config save changes
     */
    handleSaveConfig: function (response) {
        // console.log('handleSaveConfig');
        // console.log(response);
        if(response.errorThrown){
            app.alert.show('cup-error-saving', {
                level: 'error',
                messages: response.error,
                autoClose: true
            });
        }
        else{
            app.alert.show('cup-success', {
                level: 'success',
                messages: 'Saved Successfully',
                autoClose: true
            });
        }
    },

    /**
     * Populate the user list
     */
    populateUsers: function (response) {
        // console.log('populateUsers');
        // console.log(response);
        this.users = response.records;
        // console.log(this.users);

        var user_list = `
        ${response.records.map(user => 
            `
            <tr>
                <td style="text-align: center;"><input type="checkbox" value="${user.id}" class="user-checkbox" /></td>
                <td>${user.first_name}</td>
                <td>${user.last_name}</td>
                <td>${user.phone_mobile}</td>
                <td>${user.email.length > 0 ? user.email[0].email_address : ''}</td>
                <td>${user.title}</td>
                <td>${user.department}</td>
                <td>${user.status}</td>
                <td>${user.is_admin ? 'Yes' : 'No'}</td>
            </tr>`
        ).join('')}
        `;

        $('#cup_user_list tbody').html(user_list);
    },
    
    /**
     * Delete the header link row
     */
    showErrorOnField: function(el, msg){
        $(el).after(`<div class="validation-message">${(typeof msg != 'undefined' && msg != '') ? msg : app.lang.getAppString('LBL_CHAT_CONFIG_VAL_REQD')}</div>`)
            .animate({
                backgroundColor: 'red'
            }, 1000, function() {
                $(this).attr('style','');
            });
    }
})
