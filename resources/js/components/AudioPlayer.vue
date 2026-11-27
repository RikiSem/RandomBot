<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import PlayerBtn from '@/components/PlayerBtn.vue';

export default defineComponent({
    name: 'AudioPlayer',
    components: { PlayerBtn, Btn },
    data() {
        return {
            audioDuration: 0,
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
                this.$refs.audio.load();
            });
        },
    },
    methods: {
        onLoadedMetadata() {
            this.audioDuration = this.$refs.audio.duration;
        },
        togglePlay() {
            const audio = this.$refs.audio;

            if (audio.paused) {
                audio.play();
                this.isPlaying = true;
            } else {
                audio.pause();
                this.isPlaying = false;
            }
        },
    },
});
</script>

<template>
    <div class="audio_container">
        <player-btn
            @click="togglePlay"
            :is-playing="isPlaying"
            :hide="false"
        ></player-btn>
        <audio @loadedmetadata="onLoadedMetadata" ref="audio">
            <source :src="file_url" />
        </audio>
        <h2 class="audio_duration">
            {{ audioDuration }}
        </h2>
    </div>
</template>

<style scoped>
.audio_container {
    flex-direction: column;
    position: absolute;
    height: v-bind('h');
    width: v-bind('w');
    display: flex;
    justify-content: center;
}
.audio_duration {
    width: fit-content;
    margin: 0 auto 3rem auto;
}
audio {
}
</style>
