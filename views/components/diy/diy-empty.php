<?php

/**
 * Created by IntelliJ IDEA.
 * User: luwei
 * Date: 2019/4/23
 * Time: 11:17
 */
?>
<template id="diy-empty">
    <div>
        <div class="diy-component-preview">
            <div style="padding: 20px 0">
                <div class="diy-empty" :style="cStyle"></div>
            </div>
        </div>
        <div v-show="!hidden" class="diy-component-edit">
            <div class="app-form-title">
                <div>空白块</div>
            </div>
            <el-form label-width="100px" @submit.native.prevent style="padding: 20px 0">
                <el-form-item label="背景颜色">
                    <div flex="dir:left cross:center">
                        <el-color-picker size="small" v-model="data.background"></el-color-picker>
                        <el-input size="small" style="width: 64px;margin-left: 8px;" v-model="data.background">
                        </el-input>
                    </div>
                </el-form-item>
                <el-form-item label="高度">
                    <el-input size="small" v-model.number="data.height" type="number" min="1">
                        <div slot="append">px</div>
                    </el-input>
                </el-form-item>
                <el-form-item label="上外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.marginTop"
                            :max="1000" :min="-1000" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.marginTop" :min="-1000" :max="1000" label="上外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
                <el-form-item label="下外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.marginBottom"
                            :max="1000" :min="-1000" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.marginBottom" :min="-1000" :max="1000" label="下外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
                <el-form-item label="左外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.marginLeft"
                            :max="750" :min="-750" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.marginLeft" :min="-750" :max="750" label="左外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
                <el-form-item label="右外边距">
                    <div flex="dir:left">
                        <el-slider style="width: 50%;margin-right: 20px" input-size="mini" v-model="data.marginRight"
                            :max="750" :min="-750" :show-tooltip="false"></el-slider>
                        <el-input-number size="small" v-model="data.marginRight" :min="-750" :max="750" label="右外边距">
                        </el-input-number>
                        <div style="margin-left: 10px">px</div>
                    </div>
                </el-form-item>
            </el-form>
        </div>
    </div>
</template>
<script>
Vue.component('diy-empty', {
    template: '#diy-empty',
    props: {
        value: Object,
        hidden: Boolean
    },
    data() {
        return {
            data: {
                background: '#ffffff',
                height: 10,
                marginTop: 0,
                marginBottom: 0,
                marginLeft: 0,
                marginRight: 0,
            }
        };
    },
    created() {
        if (!this.value) {
            this.$emit('input', this.data)
        } else {
            this.data = this.value;
        }
    },
    computed: {
        cStyle() {
            var style = {};
            style.background = this.data.background ? this.data.background : 'none';
            style.height = this.data.height + 'px';
            style.marginTop = this.data.marginTop + 'px';
            style.marginBottom = this.data.marginBottom + 'px';
            style.marginLeft = this.data.marginLeft + 'px';
            style.marginRight = this.data.marginRight + 'px';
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
    methods: {}
});
</script>