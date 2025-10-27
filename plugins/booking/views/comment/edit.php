<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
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