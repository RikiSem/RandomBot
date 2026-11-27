<script lang="ts">
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'ContentTypeSelector',
    data() {
        return {
            selectedType: 'photo',
            typeKeys: {
                photo: {
                    title: 'Фото',
                    selected: true
                },
                video: {
                    title: 'Видео',
                    selected: false
                },
                video_note: {
                    title: 'Кружок',
                    selected: false
                },
                audio: {
                    title: 'Голосовое',
                    selected: false
                },
            }
        }
    },
    props: {
        userIsSub: {
            type: Boolean,
            default: false
        },
        font_color: {
            type: String
        },
        bg_color: {
            type: String
        }
    },
    mounted(): any {
        this.emit()
    },
    methods: {
        select(event) {
            this.selectedType = event.target.value
            this.emit()
        },
        emit()
        {
            this.$emit('getType', this.selectedType)
        }
    }
});
</script>

<template>
    <div class="content_type_div">
        <select v-model="selectedType" @change="event => select(event)">
            <template v-if="typeKeys" v-for="(value, key) in typeKeys">
                <option :value="key" v-if="value.selected" selected>
                    {{ value.title }}
                </option>
                <option :value="key" v-else-if="userIsSub">{{ value.title }}</option>
            </template>
        </select>
    </div>
</template>

<style scoped>
h3 {
    width: 100%;
    text-align: center;
}
.content_type_div {
    margin: 0 auto 0 auto;
    width: 100%;
    height: fit-content;
}
option {
    text-align: center;
    color: v-bind('font_color');
    background-color: v-bind('bg_color');
    border-radius: 30px;
}
select {
    font-size: 20pt;
    width: 100%;
}
</style>
