<script lang="ts">
import { defineComponent } from 'vue';
import ContentTypeSelector from '@/components/ContentTypeSelector.vue';
import AudioPlayer from '@/components/AudioPlayer.vue';
import VideoNotePlayer from '@/components/VideoNotePlayer.vue';
import VideoPlayer from '@/components/VideoPlayer.vue';
import Btn from '@/components/Btn.vue';
import ShowContent from '@/components/ShowContent.vue';

export default defineComponent({
    name: 'ContentContainerTemplate',
    components: {
        ShowContent,
        Btn,
        VideoPlayer,
        VideoNotePlayer,
        AudioPlayer,
        ContentTypeSelector,
    },
    data() {
        return {
            selectedType: '',
            responseData: null,
            imgContainerHeight: '525px',
            imgContainerWidth: '23rem',
            errorData: null,
        };
    },
    props: {
        inTG: {
            type: Boolean,
            default: false,
        },
        styleTG: {
            type: Object,
        },
        user: {
            type: Object,
        },
        tgHeight: {
            type: String,
            default: '40rem'
        }
    },
});
</script>

<template>
    <div class="show_content_area">
        <div v-if="inTG" class="show_content_inner">
            <slot></slot>
        </div>
        <div v-else class="show_content_inner">
            <div class="not_in_tg_div">
                <h4>Приложение должно быть запущено из Телеграмм</h4>
            </div>
        </div>
    </div>
</template>

<style scoped>
.not_in_tg_div {
    text-align: center;
    display: flex;
    margin: auto;
    width: fit-content;
}
.show_content_area {
    width: 100%;
    height: 99vh;
    display: flex;
    flex-direction: column;
}
.show_content_inner {
    background-color: v-bind('styleTG.secondary_bg_color');
    overflow: hidden;
    padding: 5px;
    margin: 5vh auto auto auto;
    display: flex;
    flex-direction: column;
    width: v-bind('imgContainerWidth');
    height: 85dvh;
    min-width: 23rem;
    max-height: 100dvh;
    border-radius: 30px;
}
</style>
