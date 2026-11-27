<script lang="ts">
import { defineComponent, onMounted, ref } from 'vue';
import { useMiniApp, useTheme, useViewport } from 'vue-tg';
import Menu from '@/components/Menu.vue';
import { useApi } from '@/composables/api';
import Btn from '@/components/Btn.vue';
import { frontend } from '@/composables/frontend';

export default defineComponent({
    name: 'MainTemplate',
    components: { Btn, Menu },
    setup() {
        const initDataUnsafe = ref<any>(null);
        const initData = ref<any>(null);
        const themeParams = ref<any>(null);
        //const viewportParam = ref<any>(null);
        const { getUser } = useApi();
        const { redirect } = frontend();
        const { viewportHeight: viewportParam } = useViewport();


        onMounted(() => {
            if (typeof window !== 'undefined') {
                const { initDataUnsafe: tgData, initData: tgDataSafe } = useMiniApp();
                const { themeParams: tgTheme } = useTheme();

                initDataUnsafe.value = tgData;
                themeParams.value = tgTheme;
                initData.value = tgDataSafe;
            }
        });

        return {
            redirect,
            getUser,
            initData,
            initDataUnsafe,
            themeParams,
            viewportParam
        };
    },
    data(){
        return {
            theme_data: {},
            user_data: {},
            user_data_raw: {},
            inTG: false,
            userInfo: null,
            tgHeight: '37rem'
        }
    },
    props:{
        env: '',
        url: '',
        apiUrl: '',
        userInfoUpdated: null
    },
    watch: {
        userInfoUpdated() {
            this.userInfo = this.userInfoUpdated
        }
    },
    computed: {
        getThemeParams() {
            let readyTheme = {
                "env": "dev",
                "bg_color": "#212121",
                "text_color": "#ffffff",
                "hint_color": "#aaaaaa",
                "link_color": "#8774e1",
                "button_color": "#8774e1",
                "button_text_color": "#ffffff",
                "secondary_bg_color": "#0f0f0f",
                "header_bg_color": "#212121",
                "accent_text_color": "#8774e1",
                "section_bg_color": "#212121",
                "section_header_text_color": "#aaaaaa",
                "subtitle_text_color": "#aaaaaa",
                "destructive_text_color": "#e53935"
            }

            if (this.env === 'production' || this.env === 'local') {
                readyTheme = this.themeParams;
            }

            return readyTheme
        },
        getInitDataUnsafe() {
            const defaultUser = {
                env: 'dev',
                query_id: "AAHdF6IQAAAAAN0XohDhrOrc",
                user: {
                    id: 123456789,
                    first_name: "Riki",
                    username: "RikiSem"
                },
                auth_date: 1735689600,
                hash: "sdjfhoiu4jhtq34iojhf89sah9d9erh9834"
            }

            if (this.initDataUnsafe && 'user' in this.initDataUnsafe) {
                return this.initDataUnsafe;
            }

            return defaultUser
        },
        getInitData() {
            if (this.initDataUnsafe && 'user' in this.initDataUnsafe) {
                return this.initData;
            }
        },
        getViewportStableHeight() {
            return {
                mainContainer: /*'40rem'*/ (this.viewportParam - 175) + 'dvh',
                picContainer: /*'40rem'*/ (this.viewportParam - 175) + 'dvh'
            }
        }
    },
    async mounted(): any {
        try {
            this.userInfo = await this.getUser(
                this.apiUrl,
                this.initDataUnsafe.user.id,
                this.initDataUnsafe.user.username,
            );

            this.theme_data = this.getThemeParams
            this.user_data = this.getInitDataUnsafe
            this.user_data_raw = this.getInitData
            this.tgHeight = this.getViewportStableHeight
            this.$emit('getThemeParams', this.theme_data)
            this.$emit('getInitDataUnsafe', this.user_data)
            this.$emit('initData', this.user_data_raw)
            this.$emit('userInfo', this.userInfo)
            this.$emit('viewportStableHeight', this.tgHeight)

            if ('env' in this.user_data && this.user_data.env === 'dev') {
                this.inTG = this.user_data.env === 'dev';
            } else if (!('env' in this.user_data)) {
                this.inTG = true
            }
            this.$emit('inTG', this.inTG)
        } catch (e) {
            console.log(e);
        }
    },
});
</script>

<template>
    <div class="main">
        <div class="header">

        </div>
        <div class="content">
            <div class="menu_div">
                <Menu
                    :url="url"
                    :is-admin="userInfo.isAdmin.status"
                    :theme-params="theme_data"
                ></Menu>
                <div class="values_list">
                    <div>
                        <div class="roulette_count">
                            <span>
                                Крутки рулетки: {{ userInfo.params.roulett_attempts }}
                            </span>
                            </div>
                            <div class="sub_info">
                                <span v-if="userInfo.isSub.status" style="white-space: nowrap;">
                                    Подписка активна
                                </span>
                                <span v-else style="white-space: nowrap;">
                                    Подписка неактивна
                                </span>
                            </div>
                    </div>
                    <Btn
                        :button_color="theme_data.button_color"
                        :button_text_color="theme_data.button_text_color"
                        class="payment_btn"
                        @click="redirect('payment')"
                    >
                        <h1 class="payment_btn_text">+</h1>
                    </Btn>
                </div>
            </div>
            <div class="content_div">
                <slot></slot>
            </div>
        </div>
    </div>
</template>

<style scoped>
.payment_btn_text{
    margin: auto 0 auto 0;
    height: fit-content;
}
.payment_btn{
    color: #212121;
    margin-left: 5px;
    width: fit-content;
}
.values_list {
    display: grid;
    grid-template-columns: auto 15%;
    font-size: 1rem;
    margin-left: auto;
    padding: 1px 10px 1px 10px;
    background-color: v-bind(theme_data.bg_color);
    color: v-bind(theme_data.hint_color);
    border-radius: 15px;
    width: fit-content;
    height: fit-content;
    z-index: 1000;
}
.main {
    color: v-bind(theme_data.text_color);
    width: 100fr;
    height: 100vh;
    background-color: v-bind(theme_data.bg_color);
    overflow: hidden;
}
.content_div{
    padding: 15px 15px 0px 15px;
}
.menu_div{
    display: grid;
    width: 100%;
    height: 100%;
    grid-template-columns: 30% auto;
    padding: 15px 15px 15px 15px;
}
.content{
    margin: auto;
    height: 45rem;
    width: fit-content;
    min-width: 23rem;
    max-height: 45rem;
    display: grid;
    grid-template-rows: 5% auto;
}
</style>
