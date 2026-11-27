<script lang="ts">
import { defineComponent } from 'vue';
import MainTemplate from '@/templates/MainTemplate.vue';
import ContentContainerTemplate from '@/templates/ContentContainerTemplate.vue';
import UserAvatar from '@/components/UserAvatar.vue';
import Btn from '@/components/Btn.vue';
import Toast from '@/components/Toast.vue';
import Border from '@/components/Border.vue';

export default defineComponent({
    name: 'ProfilePage',
    components: {
        Border,
        Toast,
        Btn,
        UserAvatar,
        ContentContainerTemplate,
        MainTemplate,
    },
    data() {
        return {
            themeParams: '',
            initDataUnsafe: '',
            initData: '',
            inTG: false,
            userInfo: null,
            tgHeight: '40rem',
        };
    },
    props: {
        env: '',
        url: '',
        mainUrl: '',
    },
});
</script>

<template>
    <main-template
        :url="url"
        :env="env"
        :apiUrl="mainUrl"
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
            <div class="profile_container">
                <div class="profile_img_name_id">
                    <user-avatar
                        :border-color="themeParams.button_color"
                        :use-default-pic="true"
                        :url="initDataUnsafe.user.photo_url"
                    />
                    <div class="username_id">
                        <h6 class="id user_data">
                            {{ initDataUnsafe.user.id }}
                        </h6>
                        <h4 class="username user_data">
                            {{ initDataUnsafe.user.username }}
                        </h4>
                    </div>
                </div>
                <div class="other_info">
                    <table>
                        <tr>
                            <td>Внутренний ID:</td>
                            <td>{{ userInfo?.id }}</td>
                        </tr>
                        <tr>
                            <td>ЧА:</td>
                            <td>{{ userInfo?.isAdmin.value }}</td>
                        </tr>
                        <tr>
                            <td>Забанен:</td>
                            <td>{{ userInfo?.isBanned.value }}</td>
                        </tr>
                        <tr>
                            <td colspan="2"><h4>Рулетка</h4></td>
                        </tr>
                        <tr>
                            <td
                                colspan="2"
                                v-if="userInfo?.params.roulett_attempts === 0"
                            >
                                Нет круток
                            </td>
                            <td colspan="2" v-else>
                                Количество круток:
                                {{ userInfo?.params.roulett_attempts }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><h4>Премиум</h4></td>
                        </tr>
                        <tr>
                            <td colspan="2" v-if="!userInfo?.isSub.status">
                                Нет подписки
                            </td>
                            <td colspan="2" v-else>
                                До: {{ userInfo?.sub.end_sub }}
                            </td>
                        </tr>
                    </table>
                    <div v-if="userInfo.isAdmin.status">
                        <Border
                            :border-color="themeParams.button_color">
                        </Border>
                        <Btn
                            :button_color="themeParams.button_color"
                            :button_text_color="themeParams.button_text_color"
                            font-size="10pt"
                        > Получить реферальный код </Btn>
                        <div style="display: grid; grid-template-rows: auto auto">
                            <input type="text" placeholder="введи сюда код"/>
                            <Btn
                                :button_color="themeParams.button_color"
                                :button_text_color="themeParams.button_text_color"
                                font-size="10pt"
                            > -> </Btn>
                        </div>

                    </div>
                </div>
            </div>
        </content-container-template>
    </main-template>
</template>

<style scoped>
table {
    height: 100%;
    width: 100%;
}
td {
    text-align: center;
    width: 50%;
    padding: 1rem 0 1rem 0;
    font-weight: bold;
}
.profile_container {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.other_info {
    overflow-y: scroll;
    margin-top: 1.5rem;
    border: 1px solid v-bind('themeParams.accent_text_color');
    border-radius: 0 0 15px 15px;
}
.profile_img_name_id {
    justify-content: center;
    height: fit-content;
    display: grid;
    grid-template-columns: auto auto;
}
.user_data {
    height: fit-content;
}
.username_id {
    display: flex;
    justify-content: center;
    flex-direction: column;
    height: fit-content;
    margin: auto 0 auto 10px;
}
</style>
