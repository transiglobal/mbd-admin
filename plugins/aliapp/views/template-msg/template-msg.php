<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */
?>
<div id="app">
    <app-template url="plugin/aliapp/template-msg/setting" submit-url='plugin/aliapp/template-msg/setting'
        sign="aliapp"
        add-url="plugin/aliapp/template-msg/add-template" :one-key="isShow"></app-template>
</div>
<script>
    const app = new Vue({
        el: '#app',
        data() {
            return {
                isShow: false,
            };
        },
    });
</script>