<script lang="ts">
import { defineComponent, onMounted, ref } from 'vue';
import MainTemplate from '@/templates/MainTemplate.vue';
import Btn from '@/components/Btn.vue';
import ShowContent from '@/components/ShowContent.vue';
import ContentContainerTemplate from '@/templates/ContentContainerTemplate.vue';

export default defineComponent({
    name: 'MainPage',
    components: { ContentContainerTemplate, ShowContent, Btn, MainTemplate },
    data() {
        return {
            themeParams: '',
            initDataUnsafe: '',
            initData: '',
            inTG: false,
            userInfo: null,
            tgHeight: '40rem',
        };
    },
    props: {
        env: '',
        url: '',
        mainUrl: '',
    },
    methods: {
        verify() {
            this.$axios.post(this.mainUrl+'/bot/verify', {
                data: this.initData,
            })
        },
    },
    mounted(): any {
        this.verify()
    },
});
</script>

<template>
    <main-template
        :url="url"
        :env="env"
        :apiUrl="mainUrl"
        @getThemeParams="(event) => (themeParams = event)"
        @getInitDataUnsafe="(event) => (initDataUnsafe = event)"
        @initData="(event) => (initData = event)"
        @inTG="(event) => (inTG = event)"
        @userInfo="(event) => (userInfo = event)"
        @viewportStableHeight="(event) => (tgHeight = event)"
    >
        <content-container-template
            :user="initDataUnsafe"
            :styleTG="themeParams"
            :inTG="inTG"
            :tgHeight="tgHeight.mainContainer"
        >
            <show-content
                :inner-user-data="userInfo"
                :user="initDataUnsafe"
                :styleTG="themeParams"
                :api="mainUrl"
                :url="url"
                :container-height="tgHeight.picContainer"
            />
        </content-container-template>
    </main-template>
</template>

<style scoped></style>
