<script lang="ts">
import { defineComponent } from 'vue';
import MainTemplate from '@/templates/MainTemplate.vue';
import ContentContainerTemplate from '@/templates/ContentContainerTemplate.vue';
import Btn from '@/components/Btn.vue';
import PaymentContainer from '@/components/PaymentContainer.vue';

export default defineComponent({
    name: 'PaymentPage',
    components: { PaymentContainer, Btn, ContentContainerTemplate, MainTemplate },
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
        roulettePrice: 0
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
            <payment-container
                :user="initDataUnsafe"
                :styleTG="themeParams"
                :roulette-price="roulettePrice"
                :apiUrl="mainUrl"
            />
        </content-container-template>
    </main-template>
</template>

<style scoped>

</style>
