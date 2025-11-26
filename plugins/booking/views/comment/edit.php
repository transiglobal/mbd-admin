<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

Yii::$app->loadViewComponent('app-comment-edit');
?>
<div id="app" v-cloak>
    <app-comment-edit sign="booking" navigate_url='plugin/booking/mall/comment'></app-comment-edit>
</div>
<script>
    const app = new Vue({
        el: '#app',
        mounted() {
            if (getQuery('id')) {

            }
        }
    });
</script>