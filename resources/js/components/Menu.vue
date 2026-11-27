<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import { frontend } from '@/composables/frontend'

export default defineComponent({
    name: 'Menu',
    components: { Btn },
    props: {
        url: '',
        themeParams: {
            type: Object
        },
        isAdmin: {
            type: Boolean,
            default: false
        }
    },
    setup(){
        const { redirect } = frontend();
        return {
            redirect,
        }
    },
});
</script>

<template>
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="menu" data-bs-toggle="dropdown" aria-expanded="false">
            Меню
        </button>
        <ul class="dropdown-menu" aria-labelledby="menu">
            <!--<li>
                <Btn
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                    @click="redirect('')"
                >
                    Главная
                </Btn>
            </li>
            <li>
                <Btn
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                    @click="redirect('roulette')"
                >
                    Рулетка
                </Btn>
            </li>
            <li>
                <Btn
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                    @click="redirect('upload')"
                >
                    Загрузить
                </Btn>
            </li>-->
            <li>
                <Btn
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                    @click="redirect('profile')"
                >
                    Профиль
                </Btn>
            </li>
            <li v-if="isAdmin">
                <Btn
                    :button_color="themeParams.button_color"
                    :button_text_color="themeParams.button_text_color"
                    @click="redirect('admin')"
                >
                    Админка
                </Btn>
            </li>
        </ul>
    </div>
</template>

<style scoped>
.btn{
    border-radius: 15px;
    font-size: 20pt;
    background-color: v-bind(themeParams.button_color);
    color: v-bind(themeParams.button_text_color);
}
.btn:focus{

}
.dropdown-menu{
    z-index: 10000;
    background-color: v-bind(themeParams.bg_color);
}
li{
    margin: 10px;
}
.menu_list div{
    margin: 10px 0 10px 0;
}
</style>
