<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import { frontend } from '@/composables/frontend'

export default defineComponent({
    name: 'Toast',
    components: { Btn },
    data() {
        return {
            isVisible: false,
            currentNotify: null,
            notificationTexts: [
                {
                    text: "Оформи подписку и получишь доступ к сотням <u>видео</u>(в том числе 18+), <u>аудио</u>, <u>кружкам</u>. А еще это избавит от рекламы.",
                    btn_type: 'payment'
                },
                {
                    text: "В боте есть рулетка, где за 50 ⭐ можно выбить контент, который недоступен без подписки.",
                    btn_type: 'roulette'
                },
                {
                    text: "Псс, хочешь зарабатывать пассивно? Ты можешь стать участником партнерской программы и получать 50% от трат тех, кто пройдет по твоей ссылке и купит подписку\nДля этого нажми на название бота и выбери `Партнерская программа`",
                    btn_type: null
                }
            ],
        };
    },
    setup(){
        const { redirect } = frontend();
        return {
            redirect,
        }
    },
    methods: {
        open() {
            this.currentNotify = null
            this.isVisible = true
            this.currentNotify = this.notificationTexts[Math.floor(Math.random() * this.notificationTexts.length)]
        },
        close() {
            this.isVisible = false
            this.$emit('close')
        }
    },
    props:{
        url: '',
        userInfo: null,
        themeParams: null,
        openToast: {
            type: Boolean,
            default: false
        },
        widthParam: {
            default: '20rem',
            type: String
        }
    },
    watch: {
        openToast() {
            if (this.openToast) {
                this.open()
            }
        },
    }
});
</script>

<template>
    <div class="toast_container" v-if="isVisible">
        <div class="close_btn_div">
            <Btn
                class="close_btn"
                :button_color="themeParams.button_color"
                :button_text_color="themeParams.button_text_color"
                @click="close"
            >
                <div class="close_btn_content">
                    <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 6L6 18M6 6L18 18" :stroke="themeParams.text_color" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </Btn>
        </div>

        <div v-html="currentNotify.text"></div>
        <template v-if="currentNotify.btn_type !== null">
            <Btn
                v-if="currentNotify.btn_type === 'roulette'"
                :button_color="themeParams.button_color"
                :button_text_color="themeParams.button_text_color"
                @click="redirect('roulette')"
            >
                Крутить
            </Btn>
            <Btn
                v-if="currentNotify.btn_type === 'payment'"
                :button_color="themeParams.button_color"
                :button_text_color="themeParams.button_text_color"
                @click="redirect('payment')"
            >
                Купить
            </Btn>
        </template>
    </div>
</template>

<style scoped>
.toast_container {
    border: 2px solid v-bind(themeParams.header_bg_color);
    text-align: center;
    padding: 15px;
    border-radius: 30px;
    width: v-bind(widthParam);
    position: absolute;
    margin: -17.5rem 0 0 0;
    background-color: v-bind(themeParams.secondary_bg_color);
    color: v-bind(themeParams.text_color);
}
.close_btn_div{
    width: 100%;
    text-align: right;
    color: white;
}
.close_btn {
    width: fit-content;
}
.close_btn_content{
    margin: auto 0 auto 0;
    height: fit-content;
    width: fit-content;
}

</style>
