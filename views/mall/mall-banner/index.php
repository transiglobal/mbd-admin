<?php defined('YII_ENV') or exit('Access Denied');
/**
 * @copyright ©2018 云南蘑菇云科技
 * @author xay
 * @link http://www.mgy.cn/
 */
?>
<div id="app" v-cloak>
    <app-banner url="mall/mall-banner/index" submit_url="mall/mall-banner/edit"></app-banner>
</div>
<script>
const app = new Vue({
    el: '#app'
})
</script>