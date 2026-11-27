<script lang="ts">
import { defineComponent } from 'vue';
import Btn from '@/components/Btn.vue';
import Border from '@/components/Border.vue';
import { useApi } from '@/composables/api';

export default defineComponent({
    name: 'PaymentContainer',
    components: { Border, Btn },
    setup() {
        const { sendInvoice } = useApi()

        return {
            sendInvoice
        }
    },
    methods: {
        increment() {
            this.roulette_count++
        },
        decrement() {
            this.roulette_count--
            if(this.roulette_count < 1) {
                this.roulette_count = 1
            }
        }
    },
    props: {
        apiUrl: '',
        styleTG: null,
        user: null,
        roulettePrice: {
            type: Number,
        }
    },
    data() {
        return {
            roulette_count: 1,
            finish_price: this.roulettePrice
        }
    },
    watch: {
        roulette_count(){
            this.finish_price = this.roulette_count * this.roulettePrice
        }
    }
});
</script>

<template>
    <div class="grid_container">
        <div class="roulette_pay section">
            <h3 class="title">
                Купить круток рулетки: {{ roulette_count }}
            </h3>
            <h3 class="title">
                Цена одной крутки: {{ roulettePrice }}
            </h3>
            <div class="count_roulette_chooser">
                <Btn
                    :button_color="styleTG.button_color"
                    :button_text_color="styleTG.button_text_color"
                    @click="increment"
                    class="count_roulette_btn"
                ><h1>+</h1></Btn>
                <Btn
                    :button_color="styleTG.button_color"
                    :button_text_color="styleTG.button_text_color"
                    @click="decrement"
                    class="count_roulette_btn"
                ><h1>-</h1></Btn>
            </div>
            <h3 class="title">
                Итоговая цена: {{ finish_price }} ⭐
            </h3>
            <span class="tip">
                После нажатия кнопки "Купить" счет придет в чат бота
            </span>
            <Btn
                :button_color="styleTG.button_color"
                :button_text_color="styleTG.button_text_color"
                @click="sendInvoice(apiUrl, user.user.id, user.user.username, roulette_count, 'roulette')"
            >
                Купить
            </Btn>
            <Border
                :border-color="styleTG.button_color"
            ></Border>
        </div>
        <div class="sub_pay section">
            <h3 class="title">
                Подписка на месяц: 250 ⭐
            </h3>
            <span class="tip">
                После нажатия кнопки "Купить" счет придет в чат бота
            </span>
            <Btn
                :button_color="styleTG.button_color"
                :button_text_color="styleTG.button_text_color"
                @click="sendInvoice(apiUrl, user.user.id, user.user.username, 0, 'subscribe')"
            > Купить </Btn>
        </div>
    </div>

</template>

<style scoped>
.tip{
    text-align: center;
}
.grid_container{
    height: 100%;
    display: grid;
    grid-template-rows: 50% 50%;
}
.count_roulette_btn{
    margin-left: auto;
    margin-right: auto;
    width: 90%;
}
.section{
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    margin-top: 10px;
    margin-bottom: 10px;
}
.title{
    text-align: center;
}
.count_roulette_chooser{
    display: grid;
    grid-template-columns: 50% 50%;
}
input{
    width: 2rem;
}
</style>
