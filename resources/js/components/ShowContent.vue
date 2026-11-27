<script lang="ts">
import { defineComponent } from 'vue';
import { useMiniApp } from 'vue-tg';
import ContentTypeSelector from '@/components/ContentTypeSelector.vue';
import Btn from '@/components/Btn.vue';
import axios from 'axios';
import VideoPlayer from '@/components/VideoPlayer.vue';
import AudioPlayer from '@/components/AudioPlayer.vue';
import VideoNotePlayer from '@/components/VideoNotePlayer.vue';
import PlayerBtn from '@/components/PlayerBtn.vue';
import Toast from '@/components/Toast.vue';
import ToastNotification from '@/components/ToastNotification.vue';

export default defineComponent({
    name: 'ShowContent',
    components: {
        ToastNotification,
        Toast,
        PlayerBtn,
        VideoNotePlayer,
        AudioPlayer,
        VideoPlayer,
        Btn,
        ContentTypeSelector,
    },
    data() {
        return {
            selectedType: '',
            responseData: null,
            imgContainerHeight: '525px',
            imgContainerWidth: '23rem',
            errorData: null,
            isLoading: false,
            isOpenToast: false,
            isOpenFileInfoToast: false
        };
    },
    props: {
        url: {
            type: String,
            default: ''
        },
        innerUserData: {
            type: Object,
            default: null,
        },
        styleTG: {
            type: Object,
        },
        user: {
            type: Object,
        },
        api: {
            type: String,
        },
        containerHeight: {
            type: String,
        },
    },
    mounted(): any {
        if (this.$refs.content_container && this.$refs.content_container) {
            this.imgContainerHeight =
                this.$refs.content_container.offsetHeight + 'px' ?? '523px';
            this.imgContainerWidth =
                this.$refs.content_container.offsetWidth + 'px' ?? '356px';
        } else {
            this.imgContainerHeight = '523px';
            this.imgContainerWidth = '356px';
        }
    },
    methods: {
        openFileInfo(){
            this.isOpenFileInfoToast = true
        },
        download(link) {
            const miniApp = useMiniApp();
            /*let fileName = ''
            if (selectedType === 'photo') {
                fileName = 'photo.png'
            } else if (selectedType === 'video' || selectedType === 'video_note') {
                fileName = 'photo.mp4'
            } else if (selectedType === 'audio') {
                fileName = 'photo.mp3'
            }*/
            miniApp.openLink(link);
        },
        getContent() {
            this.isLoading = true;
            this.errorData = null;
            this.$axios
                .post(this.api + '/bot/content/get', {
                    userTelegramId: this.innerUserData.telegram_id,
                    contentType: this.selectedType,
                })
                .then((res) => {
                    this.responseData = res.data;
                    this.isLoading = false;
                })
                .catch((err) => {
                    this.errorData = err.response.data;
                    this.isLoading = false;
                });
        },
        getType(data) {
            this.errorData = null;
            this.selectedType = data;
            this.responseData = null;
        },
        openToast(){
            if (!this.innerUserData.isAdmin.status || !this.innerUserData.isSub.status) {
                this.isOpenToast = true
            }
        },
        closeToast(){
            this.isOpenToast = false
        },
        clickHandle() {
            this.getContent()
            this.openToast()
        }
    },
});
</script>

<template>
    <content-type-selector
        class="content-type-selector"
        @getType="(data) => getType(data)"
        :user-is-sub="
            innerUserData.isSub.status || innerUserData.isAdmin.status
        "
        :font_color="styleTG.text_color"
        :bg_color="styleTG.section_bg_color"
    ></content-type-selector>
    <div class="show_content_body" ref="content_container">
        <div v-if="errorData !== null" class="error_div">
            {{ errorData }}
        </div>
        <template v-else>
            <template v-if="responseData !== null">
                <Btn
                    :button_color="styleTG.button_color"
                    :button_text_color="styleTG.button_text_color"
                    @click="openFileInfo"
                    class="file_info_btn"
                >
                    <h1>i</h1>
                </Btn>
                <div v-if="selectedType === 'photo'" class="pic_view">
                    <img class="img" :src="responseData.result.file.url" alt="LOL" />
                </div>
                <div
                    v-else-if="
                        selectedType === 'video' ||
                        selectedType === 'video_note'
                    "
                >
                    <template v-if="selectedType === 'video'">
                        <video-player
                            class="video"
                            :file_url="responseData.result.file.url"
                            :h="imgContainerHeight"
                            :w="imgContainerWidth"
                        ></video-player>
                    </template>
                    <template v-else>
                        <video-note-player
                            class="video_note_player"
                            :file_url="responseData.result.file.url"
                            :h="imgContainerHeight"
                            :w="imgContainerWidth"
                        ></video-note-player>
                    </template>
                </div>
                <div v-else-if="selectedType === 'audio'">
                    <audio-player
                        :file_url="responseData.result.file.url"
                        :h="imgContainerHeight"
                        :w="imgContainerWidth"
                    ></audio-player>
                </div>
            </template>
        </template>
    </div>
    <div class="btn_div">
        <ToastNotification
            :open-toast="isOpenFileInfoToast"
            :theme-params="styleTG"
            @close="isOpenFileInfoToast = false"
        >
            <table class="file_info_table">
                <tr>
                    <td>
                        ID файла
                    </td>
                    <td>
                        {{ responseData.result.file.id }}
                    </td>
                </tr>
            </table>
            <table v-if="innerUserData.isAdmin.status" class="file_info_table">
                <tr>
                    <td>
                        ID автора
                    </td>
                    <td>
                        {{ responseData.result.author.id }}
                    </td>
                </tr>
                <tr>
                    <td>
                        Telegram ID автора
                    </td>
                    <td>
                        {{ responseData.result.author.telegram_id }}
                    </td>
                </tr>
            </table>
        </ToastNotification>
        <Toast
            :user-info="innerUserData"
            :theme-params="styleTG"
            :open-toast="isOpenToast"
            :url="url"
            @close="closeToast"
        ></Toast>
        <Btn
            @click="clickHandle"
            :button_color="styleTG.button_color"
            :button_text_color="styleTG.button_text_color"
            v-if="!isLoading && !isOpenToast"
        >
            Вперед
        </Btn>
        <Btn
            :button_color="styleTG.button_color"
            :button_text_color="styleTG.button_text_color"
            :is-disabled="true"
            v-else
        >
            Вперед
        </Btn>
    </div>
</template>

<style scoped>
.content-type-selector {
    z-index: 1000;
}
.video_note_player {
    transform: scale(0.98);
}
.file_info_table{
    width: 100%;
    text-align: center;
}
.file_info_btn {
    border-radius: 0 0 15px 0;
    width: fit-content;
    position: absolute;
    z-index: 1000;
}
.error_div {
    text-align: center;
    margin: auto;
    width: fit-content;
}
.video {
    height: v-bind(imgContainerHeight);
    width: v-bind(imgContainerWidth);
    margin: auto;
}
.img {
    height: v-bind(imgContainerHeight);
    margin: auto;
}
.btn_div {
    padding: 10px;
    display: flex;
    margin: auto;
    justify-content: center;
    width: 100%;
}
.show_content_body {
    width: 100%;
    height: v-bind(imgContainerHeight);
    overflow: hidden;
    border: 1px solid v-bind(styleTG.accent_text_color);
}
</style>
