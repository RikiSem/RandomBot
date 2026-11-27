<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';

export default defineComponent({
    name: 'PlayerBtn',
    components: { Btn },
    props: {
        isPlaying: {
            type: Boolean,
            default: false
        },
        hide: {
            type: Boolean,
            default: true
        }
    },
    watch:{
        isPlaying(){
            const btn = this.$refs.btn
            if (this.hide) {
                if (this.isPlaying) {
                    btn.style.opacity = 0.2
                } else if (!this.isPlaying) {
                    btn.style.opacity = 1
                }
            }
        }
    }
});
</script>

<template>
    <div class="btn_container" ref="btn">
        <Btn class="play_btn" @click="togglePlay">
            <template v-if="!isPlaying">
                <svg width="54" height="54" viewBox="0 0 24 24">
                    <polygon points="8,5 19,12 8,19" fill="currentColor" />
                </svg>
            </template>
            <template v-else>
                <div class="pause_icon">
                    <div class="icon_part"></div>
                    <div class="icon_part"></div>
                </div>
            </template>
        </Btn>
    </div>

</template>

<style scoped>
.btn_container{
    margin: auto;
    width: fit-content;
}
.icon_part{
    margin: 0 5px 0 5px;
    width: 10vw;
    height: 100%;
    border: 2px solid white;
    border-radius: 10px;
    background-color: white;
}
.pause_icon{
    padding: 5px;
    display: flex;
    width: 54px;
    height: 54px;
}
.play_btn{
    margin: auto;
    width: fit-content;
    background-color: #4c427e;
}
</style>
