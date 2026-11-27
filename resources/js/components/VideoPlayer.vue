<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import PlayerBtn from '@/components/PlayerBtn.vue';

export default defineComponent({
    name: 'VideoPlayer',
    components: { PlayerBtn, Btn },
    data() {
        return {
            isPlaying: false,
        }
    },
    props: {
        file_url: '',
        h: {
            type: String,
            default: '100%'
        },
        w: {
            type: String
        }
    },
    watch:{
        file_url() {
            this.$nextTick(() => {
                this.$refs.video.load()
            })
        }
    },
    methods: {
        togglePlay() {
            this.isPlaying = false
            const video = this.$refs.video

            if (video.paused) {
                video.play()
                this.isPlaying = true
            } else {
                video.pause()
                this.isPlaying = false
            }
        },
    }
});
</script>

<template>
    <div class="video_player_container">
        <player-btn
            @click="togglePlay"
            :is-playing="isPlaying"
        ></player-btn>
    </div>
    <video ref="video">
        <source :src="file_url">
    </video>

</template>

<style scoped>
video {
    width: v-bind('w');
    height: v-bind('h');
}
.video_player_container{
    position: absolute;
    height: v-bind('h');
    width: v-bind('w');
    display: flex;
}
</style>
