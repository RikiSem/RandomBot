<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import PlayerBtn from '@/components/PlayerBtn.vue';

export default defineComponent({
    name: 'VideoNotePlayer',
    components: { PlayerBtn, Btn },
    data() {
        return {
            isPlaying: false,
        };
    },
    props: {
        file_url: '',
        h: {
            type: String,
            default: '100%'
        },
        w: {
            type: String,
        },
    },
    watch: {
        file_url() {
            this.$nextTick(() => {
                this.isPlaying = false;
                this.$refs.video.load();
            });
        },
    },
    methods: {
        togglePlay() {
            const video = this.$refs.video;

            if (video.paused) {
                video.play();
                this.isPlaying = true;
            } else {
                video.pause();
                this.isPlaying = false;
            }
        },
    },
});
</script>

<template>
    <div class="container_div">
        <div class="video_player_container">
            <player-btn
                @click="togglePlay"
                :is-playing="isPlaying"
            ></player-btn>
        </div>
        <video ref="video">
            <source :src="file_url" />
        </video>
    </div>
</template>

<style scoped>
.container_div {
    position: absolute;
    justify-content: center;
    height: v-bind('h');
    width: v-bind('w');
    display: flex;
}
video {
    margin: auto 0 auto 0;
    overflow: hidden;
    border-radius: 50%;
    width: v-bind('w');
    height: v-bind('w');
}
.video_player_container {
    position: absolute;
    height: v-bind('h');
    width: v-bind('w');
    display: flex;
}
</style>
