<script lang="ts">
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'IndexPage',
    props: {
        data: {
            type: Array
        }
    },
    methods: {
        redirect(link)
        {
            window.location.replace(link)
        }
    }
});
</script>

<template>
    <div class="content">
        <div class="row">
            <h1 class="title">
                Наши боты в Телеграм
            </h1>
        </div>

        <div class="bot_card_container container">
            <div @click="redirect(bot.url)" class="bot_card" v-for="bot in this.$props.data">
                <img class="bot_card_img" :src="bot.img" alt="УПС">
                <h1 class="bot_card_title">{{ bot.name }}</h1>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .content{
        height: 100vh;
        overflow-x: hidden;
        background-color: #3c3c3c;
    }
    .title{
        font-size: 3rem;
        text-align: center;
        margin-top: 10px;
        color: white;
    }
    .bot_card_img{
        border-radius: 50px 50px 0 0;
        padding-bottom: 25px;
    }
    .bot_card_title{
        text-align: center;
        color: white;
        text-decoration: none;
        padding-bottom: 15px;
        border-radius: 0 0 50px 50px;
    }
    .bot_card_container{
        margin-top: 10px;
        width: 100fr;
        justify-content: center;
        display: flex;
    }
    .bot_card{
        cursor: pointer;
        margin: 10px;
        width: fit-content;
        height: 75%;
        padding: 0;
        background-color: #16202c;
        border-radius: 50px;
        transform: scale(0.75);
    }
</style>
