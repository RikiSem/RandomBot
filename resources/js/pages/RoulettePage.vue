<script lang="ts">
import { defineComponent } from 'vue';
import MainTemplate from '@/templates/MainTemplate.vue';
import ContentContainerTemplate from '@/templates/ContentContainerTemplate.vue';
import VideoPlayer from '@/components/VideoPlayer.vue';
import Btn from '@/components/Btn.vue';
import VideoNotePlayer from '@/components/VideoNotePlayer.vue';
import AudioPlayer from '@/components/AudioPlayer.vue';
import Toast from '@/components/Toast.vue';

export default defineComponent({
    name: 'RoulettePage',
    components: {
        Toast,
        AudioPlayer,
        VideoNotePlayer,
        Btn,
        VideoPlayer,
        ContentContainerTemplate,
        MainTemplate,
    },
    data() {
        return {
            themeParams: '',
            initDataUnsafe: '',
            initData: '',
            inTG: false,
            selectedType: 'photo',
            responseData: null,
            errorData: null,
            userInfo: null,
            tgHeight: '40rem',
            isOpenToast: false
        };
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
    props: {
        env: '',
        url: '',
        mainUrl: '',
    },
    methods: {
        getContent() {
            this.errorData = null;
            this.$axios
                .post(this.mainUrl + '/bot/content/random', {
                    userTelegramId: this.userInfo.telegram_id,
                })
                .then((res) => {
                    this.responseData = res.data.result.file.link;
                    this.selectedType = res.data.result.file.type;
                    this.userInfo = res.data.result.user;
                })
                .catch((err) => {
                    this.errorData = err.response.data;
                    this.isLoading = false;
                });
        },
        openToast(){
            if (!this.userInfo.isAdmin.status || !this.userInfo.isSub.status) {
                this.isOpenToast = true
            }
        },
        clickHandle() {
            this.getContent()
            this.openToast()
        }
    },
});
</script>

<template>
    <main-template
        :url="url"
        :env="env"
        :apiUrl="mainUrl"
        :user-info-updated="userInfo"
        @getThemeParams="(event) => (themeParams = event)"
        @getInitDataUnsafe="(event) => (initDataUnsafe = event)"
        @initData="(event) => (initData = event)"
        @inTG="(event) => (inTG = event)"
        @userInfo="(event) => (userInfo = event)"
        @viewportStableHeight="(event) => (tgHeight = event)"
    >
        <content-container-template
            :user="initDataUnsafe"
            :styleTG="themeParams"
            :inTG="inTG"
            :tgHeight="tgHeight.mainContainer"
        >
            <div class="show_content_body">
                <div class="content_body" ref="content_container">
                    <div v-if="errorData !== null" class="error_div">
                        {{ errorData }}
                    </div>
                    <template v-else>
                        <template v-if="responseData !== null">
                            <div
                                v-if="selectedType === 'photo'"
                                class="pic_view"
                            >
                                <img
                                    class="img"
                                    :src="responseData.url"
                                    alt="LOL"
                                />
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
                                        :file_url="responseData.url"
                                        :h="imgContainerHeight"
                                        :w="imgContainerWidth"
                                    ></video-player>
                                </template>
                                <template v-else>
                                    <video-note-player
                                        class="video_note_player"
                                        :file_url="responseData.url"
                                        :h="imgContainerHeight"
                                        :w="imgContainerWidth"
                                    ></video-note-player>
                                </template>
                            </div>
                            <div v-else-if="selectedType === 'audio'">
                                <audio-player
                                    :file_url="responseData.url"
                                    :h="imgContainerHeight"
                                    :w="imgContainerWidth"
                                ></audio-player>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
            <div class="btn_div">
                <Toast
                    :user-info="userInfo"
                    :theme-params="themeParams"
                    :open-toast="isOpenToast"
                    :url="url"
                    @close="isOpenToast = false"
                ></Toast>
                <Btn
                    @click="clickHandle"
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                >
                    Вперед
                </Btn>
            </div>
        </content-container-template>
    </main-template>
</template>

<style scoped>
.error_div {
    text-align: center;
    margin: auto;
    width: fit-content;
}
.video {
    height: v-bind('imgContainerHeight');
    width: v-bind('imgContainerWidth');
    margin: auto;
}
.img {
    height: v-bind('imgContainerHeight');
    margin: auto;
}
.btn_div {
    padding: 10px;
    display: flex;
    margin: auto;
    justify-content: center;
    width: 100%;
}
.content_body {
    height: 95%;
    margin-top: 5%;
}
.show_content_body {
    border-radius: 30px 30px 0 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border: 1px solid v-bind('themeParams.accent_text_color');
}
</style>
