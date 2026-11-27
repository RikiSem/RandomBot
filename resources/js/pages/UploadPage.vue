<script lang="ts">
import { defineComponent } from 'vue';
import MainTemplate from '@/templates/MainTemplate.vue';
import ContentContainerTemplate from '@/templates/ContentContainerTemplate.vue';

export default defineComponent({
    name: 'UploadPage',
    components: { ContentContainerTemplate, MainTemplate },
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
            <h3 class="title">
                Загрузка контенте пока что происходит через чат этого бота
            </h3>
        </content-container-template>
    </main-template>
</template>

<style scoped>
.title{
    width: 100%;
    text-align: center;
    margin-top: auto;
    margin-bottom: auto;
}
</style>
