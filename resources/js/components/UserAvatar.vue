<script lang="ts">
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'UserAvatar',
    data(){
        return {
            defaultPic: 'https://www.biosalon.ru/images/eublef%201.jpg',
        }
    },
    props: {
        useDefaultPic: false,
        url: '',
        borderColor: 'black'
    }
});
</script>

<template>
    <div class="img_container">
        <img v-if="!useDefaultPic" :src="url" :alt="defaultPic">
        <img v-else :src="defaultPic" alt="LOL">
    </div>
</template>

<style scoped>
.img_container{
    outline: 3px solid v-bind('borderColor');
    border-radius: 50%;
    overflow: hidden;
    width: 5rem;
    height: fit-content;
}
</style>
