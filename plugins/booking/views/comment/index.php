<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

Yii::$app->loadViewComponent('app-comment');
?>
<div id="app" v-cloak>
    <app-comment sign="booking" reply_url='plugin/booking/mall/comment/reply' edit_url="plugin/booking/mall/comment/edit"></app-comment>
</div>
<script>
    const app = new Vue({
        el: '#app',
        mounted() {
            if (getQuery('id')) {}
        }
    });
</script>