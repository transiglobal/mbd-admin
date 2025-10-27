<?php

/**
 * Created by IntelliJ IDEA.
 * User: luwei
 * Date: 2019/4/25
 * Time: 13:48
 */
?>
<style>
.diy-user-info .avatar-icon {
    background: #E3E3E3;
    border: 2px solid #fff;
    width: 80px;
    height: 80px;
    border-radius: 9999px;
    display: inline-block;
}
</style>
<template id="diy-user-info">
    <div class="diy-user-info">
        <div class="diy-component-preview" :style="styleA">
            <div class="user-info-container" flex="cross:center"
                style="background-size: cover;background-position: center;">
                <div style="width: 100%;" :style="cOutBoxStyle">
                    <div style="width: 100%;" :flex="cFlexDir">
                        <div :style="cAvatarBoxStyle">
                            <div class="avatar-icon"></div>
                        </div>
                        <div :style="cNameBoxStyle">
                            <div>用户昵称</div>

                        </div>
                        <div :style="cNameBoxStyle" style="display: flex; align-items: center;">
                            <img src="statics/img/mall/user-center/icon-member.png" />
                            <span style="margin-left: 10px;">会员等级</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="diy-component-edit">
            <div class="app-form-title">
                <div>用户信息</div>
            </div>
            <el-form label-width="100px" @submit.native.prevent style="padding: 20px 0">
                <!-- <el-form-item label="样式">
                    <app-radio turn v-model="data.style" :label="1">样式1</app-radio>
                    <app-radio turn v-model="data.style" :label="2">样式2</app-radio>
                    <app-radio turn v-model="data.style" :label="3">样式3</app-radio>
                </el-form-item> -->
                <el-form-item label="背景图片">
                    <app-image-upload v-model="data.backgroundPicUrl" width="750" height="300"></app-image-upload>
                </el-form-item>
                <el-form-item label="背景颜色">
                    <el-color-picker v-model="data.backgroundColor"></el-color-picker>
                </el-form-item>
                <el-form-item label="文字颜色">
                    <el-color-picker v-model="data.textColor"></el-color-picker>
                </el-form-item>
                <el-form-item label="上外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.top_margin_top"
                            :max="100" :min="-100" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.top_margin_top" :min="-100" :max="100" label="上外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
                <el-form-item label="下外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.margin_bottom"
                            :max="100" :min="-100" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.margin_bottom" :min="-100" :max="100" label="下外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
                <app-padding @ss="setStyle" v-model="data">
                    <template slot="c-bg">
                        <span></span>
                    </template>
                </app-padding>
            </el-form>
        </div>
    </div>
</template>
<script>
Vue.component('diy-user-info', {
    template: '#diy-user-info',
    props: {
        value: Object,
    },
    data() {
        return {
            data: {
                style: 3,
                backgroundPicUrl: '',
                backgroundColor: '#ffffff',
                textColor: '#000',
                top_margin_top: 0,
                margin_bottom: 0,
                c_padding_top: 0,
                c_padding_lr: 0,
                c_padding_bottom: 0,
                c_border_top: 0,
                c_border_bottom: 0,
                bg_padding: '#FFFFFF',
                bg_pic_url: '',

            },
            styleA: {},
            styleB: {},
        };
    },
    created() {
        if (!this.value) {
            this.$emit('input', JSON.parse(JSON.stringify(this.data)))
        } else {
            this.data = JSON.parse(JSON.stringify(this.value));
        }
    },
    computed: {
        cFlexDir() {
            let style = '';
            if (this.data.style === 1) {
                style += 'dir:left box:first cross:center';
            }
            if (this.data.style === 2) {
                style += 'dir:top main:center';
            }
            if (this.data.style === 3) {
                style += 'dir:left box:first cross:center';
            }
            return style;
        },
        cOutBoxStyle() {
            let style = '';
            style = this.styleB;
            style.padding = '30px 20px';
            //style.zIndex = "1100";
            //style.borderRadius = '10px';
            style.backgroundColor = this.data.backgroundColor;
            style.backgroundImage = `url(${this.data.backgroundPicUrl}`;
            style.backgroundSize = '100% 100%';
            style.marginTop = `${this.data.top_margin_top}px`
            style.marginBottom = `${this.data.margin_bottom}px`
            //style += `padding: 30px 20px;border-radius: 10px; background-color: ${this.data.backgroundColor};`;
            return style;
        },
        cAvatarBoxStyle() {
            let style = '';
            if (this.data.style === 1 || this.data.style === 3) {
                style += 'padding: 0 20px;';
            }
            if (this.data.style === 2) {
                style += 'text-align: center;';
            }
            return style;
        },
        cNameBoxStyle() {
            let style = '';
            if (this.data.style === 2) {
                style += 'text-align: center;';
            }
            /* if (this.data.style === 3) {
                style += 'color: #333333;';
            } */
            style += `color: ${this.data.textColor};`;
            return style;
        },
    },
    watch: {
        data: {
            deep: true,
            handler(newVal, oldVal) {
                this.$emit('input', newVal, oldVal)
            },
        }
    },
    methods: {
        setStyle(styleA, styleB) {
            this.styleA = styleA;
            this.styleB = styleB;
        },
    }
});
</script>