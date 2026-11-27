<script lang="ts">
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'Btn',
    props: {
        button_color: {
            type: String
        },
        button_text_color: {
            type: String
        },
        fontSize: {
            type: String,
            default: '20pt'
        },
        isDisabled: false
    }
});
</script>

<template>
    <button class="button disabled" v-if="isDisabled" disabled>
        <slot></slot>
    </button>
    <button class="button" v-else>
        <slot></slot>
    </button>
</template>

<style scoped>
.button{
    font-size: v-bind(fontSize);
    width: 100%;
    padding: 7px;
    border-radius: 15px;
    color: v-bind(button_text_color);
    background-color: v-bind(button_color);
    transition: 0.5s;
}
button:active {
    filter: brightness(130%);
}
.disabled {
    filter: brightness(80%);
}
</style>
