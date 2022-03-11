<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

?>
<div id="app" v-cloak>
    <el-button @click="getUser">AAA</el-button>
</div>
<script>
const app = new Vue({
    el: '#app',
    data() {
        return {
            user: {}
        };
    },
    methods: {
        getUser() {
            this.$alert('aaa');
        },
    },
});
</script>
