<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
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