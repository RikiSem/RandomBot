<script lang="ts">
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'Border',
    props:{
        borderColor: null,
    },
});
</script>

<template>
    <div></div>
</template>

<style scoped>
div{
    width: 100%;
    border: 1px solid v-bind('borderColor');
    margin: 5px 0 5px 0;
}
</style>
