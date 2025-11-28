<?php

/**
 * Created by PhpStorm
 * User: 风哀伤
 * Date: 2020/12/18
 * Time: 3:19 下午
 * @copyright: ©2020 云南传米科技
 * @link: http://www.transiglobal.com
 */
?>
<style>
    .form-body {
        padding: 20px 0;
        background-color: #fff;
        margin-bottom: 20px;
    }

    .button-item {
        padding: 9px 25px;
    }
</style>
<div id="app" v-cloak>
    <el-card shadow="never" style="border:0" body-style="background-color: #f3f3f3;padding: 10px 0 0;"
        v-loading="loading">
        <div slot="header">
            <span>基础设置</span>
        </div>
        <el-form :model="ruleForm" :rules="rules" ref="ruleForm" label-width="172px" size="small">
            <div class="form-body">
                <div style="width: 50%;">
                    <el-form-item prop="status" label="UU跑腿">
                        <el-switch v-model="ruleForm.status" :active-value="1" :inactive-value="0"></el-switch>
                        <div style="color: #b4bccc;">开启后,同城配送订单的配送方式可选择“UU跑腿”</div>
                    </el-form-item>
                    <template v-if="ruleForm.status == 1">
                        <el-form-item prop="status" label="模拟测试">
                            <el-switch v-model="ruleForm.data.is_debug" :active-value="1" :inactive-value="0"></el-switch>
                            <div style="color: #ff4544;">注意！正式环境下请关闭此开关，开启后可进行模拟下单</div>
                        </el-form-item>
                        <el-form-item prop="pay_type" label="支付方式">
                            <el-radio v-model="ruleForm.data.pay_type" :label="1">企业支付</el-radio>
                            <el-radio v-model="ruleForm.data.pay_type" :label="0">账户余额支付</el-radio>
                            <div style="color: #b4bccc;">企业余额不足自动转账户余额支付</div>
                        </el-form-item>
                        <el-form-item prop="data.appid" label="appId">
                            <el-input v-model="ruleForm.data.appid" placeholder="请输入 appid"></el-input>
                        </el-form-item>
                        <el-form-item prop="data.appkey" label="appKey">
                            <el-input v-model="ruleForm.data.appkey" placeholder="请输入 appkey"></el-input>
                        </el-form-item>
                        <el-form-item prop="data.openid" label="openId">
                            <el-input v-model="ruleForm.data.openid" placeholder="请输入 openid"></el-input>
                        </el-form-item>
                    </template>
                </div>
            </div>
            <el-button :loading="submitLoading" class="button-item" size="small" type="primary"
                @click="store('ruleForm')">保存
            </el-button>
        </el-form>
    </el-card>
</div>
<script>
    const app = new Vue({
        el: '#app',
        data() {
            return {
                ruleForm: {},
                rules: {
                    'data.appid': [{
                        required: true,
                        message: '请填写 appid',
                        trigger: 'change'
                    }, ],
                    'data.appkey': [{
                        required: true,
                        message: '请填写 appkey',
                        trigger: 'change'
                    }, ],
                    'data.openid': [{
                        required: true,
                        message: '请填写 openid',
                        trigger: 'change'
                    }, ]
                },
                loading: false,
                submitLoading: false
            };
        },
        created() {
            this.loadData();
        },
        methods: {
            loadData() {
                this.loading = true;
                request({
                    params: {
                        r: 'plugin/uu/mall/setting/index',
                    },
                }).then(e => {
                    this.loading = false;
                    if (e.data.code === 0) {
                        this.ruleForm = e.data.data.setting;
                    } else {
                        this.$message.error(e.data.msg);
                    }
                }).catch(e => {});
            },
            store(formName) {
                let self = this;
                this.$refs[formName].validate((valid) => {
                    let self = this;
                    if (valid) {
                        self.submitLoading = true;
                        request({
                            params: {
                                r: 'mall/city-service/edit'
                            },
                            method: 'post',
                            data: {
                                form: this.ruleForm,
                            }
                        }).then(e => {
                            self.submitLoading = false;
                            if (e.data.code == 0) {
                                self.$message.success(e.data.msg);
                            } else {
                                self.$message.error(e.data.msg);
                            }
                        }).catch(e => {
                            self.$message.error(e.data.msg);
                            self.submitLoading = false;
                        });
                    } else {
                        console.log('error submit!!');
                        return false;
                    }
                });
            },
        }
    });
</script>