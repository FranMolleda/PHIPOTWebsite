
var chinaDivision = {
    createTopPageButton: function () {
        let str = `<style> #chinadivision { position:fixed; z-index:999999; top:40px; right:20%; float: right; padding-right: 15px; padding-top: 5px; margin: 0; font-size: 13px; } </style>
<p id='chinadivision'>
    <a href="javascript:;" class="button-primary" onclick="chinaDivision.getSettingPage(this)">Setting</a> 
    <a href="javascript:;" class="button-primary" onclick="chinaDivision.callCreateOrderAPI(this)">Sync Order</a> 
    <a href="javascript:;" class="button-primary" onclick="chinaDivision.callSyncShipping(this)">Get Tracking No.s from ChinaDivision</a> 
    <a href="https://www.chinadivision.com/login" target="_blank" class="button-primary">Go to ChinaDivision</a>
</p>`
        jQuery('body').append(str)
    },
    generateNonce: function () {
        jQuery.ajax({
            url: "/wp-json/chinadivision/order/generate-nonce",
            type: 'post',
            dataType: 'json',
            success: function (data) {
                jQuery('body').append(`<input type="hidden" id="chinadivision_create_order_nonce" value="${data.order_nonce}">`)
                .append(`<input type="hidden" id="chinadivision_shipping_order_nonce" value="${data.shipping_nonce}">`)
            }
        });
    },
    getSelectedOrderId: function () {
        let checkbox = jQuery('input[name="post[]"]:checkbox:checked');
        if (checkbox.length < 1) {
            checkbox = jQuery('input[name="id[]"]:checkbox:checked');
            if (checkbox.length < 1) {
                checkbox = jQuery('input[name="order[]"]:checkbox:checked');
                if (checkbox.length < 1) {
                    return "";
                }
            }
        }
        let order_ids = "";
        checkbox.each(function (i) {
            order_ids = order_ids + this.value + ",";
        });
        order_ids = order_ids.substr(0, order_ids.length - 1);
        return order_ids
    },
    callCreateOrderAPI: function (e) {
        jQuery(".cd-setting-form").remove();
        jQuery("#create_sku").remove();
        let order_ids = this.getSelectedOrderId()
        if (order_ids.length === 0) {
            alert("Please choose your order checkbox.");
            return false
        }

        jQuery.ajax({
            url: "/wp-json/chinadivision/order",
            type: 'post',
            data: {
                order_ids: order_ids,
                nonce: jQuery("#chinadivision_create_order_nonce").val()
            },
            dataType: 'json',
            beforeSend: function () {
                jQuery(e).removeAttr("onclick");
                jQuery(e).attr("disabled", "disabled")
                jQuery(e).text("Sync Order ...");
            },
            complete: function () {
                jQuery(e).attr("onclick", "javascript:chinaDivision.callCreateOrderAPI(this);");
                jQuery(e).removeAttr("disabled");
                jQuery(e).text("Sync Order");
            },
            success: function (data) {
                if (data.error) {
                    alert(data.error)
                    return false
                }
                alert(data.msg);
                window.location.reload();
            },
            error: function (res) {
                alert('sync order error: ' + res.responseText)
            }
        });
    },
    callSyncShipping: function (e) {
        jQuery(".cd-setting-form").remove();
        jQuery("#create_sku").remove();
        let order_ids = this.getSelectedOrderId()
        if (order_ids.length === 0) {
            alert("Please choose your order checkbox.");
            return false
        }
        jQuery.ajax({
            url: "/wp-json/chinadivision/shipping",
            type: 'post',
            data: {
                order_ids: order_ids,
                nonce: jQuery("#chinadivision_shipping_order_nonce").val()
            },
            dataType: 'json',
            beforeSend: function () {
                jQuery(e).removeAttr("onclick");
                jQuery(e).attr("disabled", "disabled")
                jQuery(e).text("Sync Shipping ...");
            },
            complete: function () {
                jQuery(e).attr("onclick", "javascript:chinaDivision.callSyncShipping(this);");
                jQuery(e).removeAttr("disabled");
                jQuery(e).text("Get Tracking No.s from ChinaDivision");
            },
            success: function (data) {
                if (data.error) {
                    alert(data.error)
                    return false
                }
                alert(data.msg);
                window.location.reload();
            },
            error: function (res) {
                alert('get tracking No.s error: ' + res.responseText)
            }
        });
    },
    getSettingPage: function (e) {
        jQuery(".cd-setting-form").remove();
        jQuery("body").prepend(this.getSettingHtml());
        jQuery.ajax({
            url: "/wp-json/chinadivision/setting",
            type: 'get',
            dataType: 'json',
            beforeSend: function () {
                jQuery(e).removeAttr("onclick");
            },
            complete: function (xhr) {
                jQuery(e).attr("onclick", "javascript:chinaDivision.getSettingPage(this);");
                if (xhr.status !== 200) {
                    alert(xhr.responseText)
                }
            },
            success: function (res) {
                let prefix = '';
                let apikey = ''
                let nonce = ''
                if (res.data) {
                    apikey = res.data.apikey
                    prefix = res.data.prefix
                    nonce = res.data.nonce
                }
                jQuery("#cd-setting-form input[name=apikey]").val(apikey)
                jQuery("#cd-setting-form input[name=prefix]").val(prefix)
                jQuery("#cd-setting-form input[name=nonce]").val(nonce)
            },
            error: function (res) {
                alert('get setting error: ' + res.responseText)
            }
        });
    },
    saveSetting: function (e) {
        const apikeyObj = jQuery("#cd-setting-form input[name=apikey]")
        const prefixObj = jQuery("#cd-setting-form input[name=prefix]")
        const consumer_keyObj = jQuery("#cd-setting-form input[name=consumer_key]")
        const consumer_secretObj = jQuery("#cd-setting-form input[name=consumer_secret]")
        const debug_logObj = jQuery("#cd-setting-form input[name=debug_log]")
        let apikey = jQuery.trim(apikeyObj.val());
        let prefix = jQuery.trim(prefixObj.val());
        let nonce = jQuery.trim(jQuery("#cd-setting-form input[name=nonce]").val());
        let consumer_key = jQuery.trim(consumer_keyObj.val());
        let consumer_secret = jQuery.trim(consumer_secretObj.val());
        if (apikey.length === 0) {
            chinaDivision.showError(apikeyObj);
            alert("apikey can not be empty");
            return false;
        }
        if (prefix.length === 0) {
            chinaDivision.showError(prefixObj);
            alert("prefix can not be empty");
            return false;
        }
        jQuery.ajax({
            url: "/wp-json/chinadivision/setting",
            type: 'post',
            data: {
                apikey: apikey,
                prefix: prefix,
                nonce: nonce,
                consumer_key: consumer_key,
                consumer_secret: consumer_secret,
                debug_log: debug_logObj.is(':checked') ? 1 : 0,
            },
            dataType: 'json',
            beforeSend: function () {
                jQuery(e).removeAttr("onclick");
            },
            complete: function (xhr) {
                jQuery(e).attr("onclick", "javascript:chinaDivision.saveSetting(this);");
            },
            success: function (data) {
                if (data.error) {
                    alert(data.error);
                    return false;
                }
                window.location.reload();
            },
            error: function (res) {
                alert('save setting error: ' + res.responseText)
            }
        });
    },
    closeSettingPage: function () {
        jQuery(".cd-setting-form").remove();
    },
    showError: function (e) {
        jQuery(e).css("border", "2px solid #ff3939");
    },
    hideError: function (e) {
        jQuery(e).css("border", "1px solid #8c8f94");
    },
    getSettingHtml: function () {
        return `
<style>
.cd-global-label {display: inline-block;width: 160px;text-align: right;margin-right: 30px;font-weight: bold;}
.cd-global-input {height: 35px;width: 320px;border-radius: 5px;}
.cd-can-not-empty {color: red;font-size: 16px;font-weight: bold;margin-right: 5px;}
.cd-setting-tips {color:#878484}
.cd-setting-title{float: left;font-weight:700;font-size: 21px; margin-left: 10px;margin-top: 10px;}
.cd-close-setting-btn{float: right;font-weight:700;font-size: 21px;color: #CCC; text-align: center; margin-right: 10px; margin-top: 10px;  border: solid  #DFDFDF 0;cursor: pointer}
.cd-setting-form{z-index: 9999;position: absolute;left: 380px;height:260px;top: 115px;width: 40%;background-color:#ffffff;border:solid #e1e1e1 1px;}
</style>
<div class="cd-setting-form">
    <div class="cd-setting-title">Setting</div>
    <div class="cd-close-setting-btn" onmouseover="this.style.color='black'" onmouseout="this.style.color='#CCC'" onclick="chinaDivision.closeSettingPage();">x</div>
    <div style=" margin-top: 60px;"> 
        <form method="post" action="#" id="cd-setting-form">
            <ul>
                <li style="display: block; margin-bottom: 5px;min-height: 30px;">
                    <label for="chinadivision-apikey" class="cd-global-label" title="This apikey is required when calling the ChinaDivision interface."><em class="cd-can-not-empty">*</em>apikey</label>
                    <input id="chinadivision-apikey" name="apikey" class="cd-global-input must_input" autocomplete="off" type="text" placeholder="your apikey" onblur="chinaDivision.hideError(this)" value=""/>
                </li>
                <li>
                    <label class="cd-global-label"></label>
                    <span class="cd-setting-tips">This apikey is required when calling the ChinaDivision api.</span>
                </li>
                <li>
                    <label for="chinadivision-prefix" class="cd-global-label" title="This apikey is required when calling the ChinaDivision interface Sync order."><em class="cd-can-not-empty">*</em>prefix</label>
                    <input id="chinadivision-prefix" name="prefix" class="cd-global-input must_input" autocomplete="off" type="text" placeholder="your prefix" onblur="chinaDivision.hideError(this)" value=""/>
                </li>
                <li>
                    <label class="cd-global-label"></label>
                    <span class="cd-setting-tips">This order prefix is required when calling the ChinaDivision api Sync order.</span>
                </li>
                <li>
                    <div style="margin: 10px 20px 0 20%;display: flex;justify-content: space-between">
                        <div>
                            <input type="button" class="button button-default" value="Close" onclick="chinaDivision.closeSettingPage();"/>
                            <input type="button" class="button button-primary" value="Save" onclick="chinaDivision.saveSetting(this);"/>
                            <input type="hidden" name="nonce" value="">
                        </div>
                    </div>
                </li>
            </ul>
        </form>
    </div>
</div>`
    }
};
chinaDivision.createTopPageButton()
chinaDivision.generateNonce()