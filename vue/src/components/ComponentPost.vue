<script setup>
import { defineProps, onMounted, ref } from 'vue';
import { usePostStore } from '../stores/postStore';

const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
});
const images = ref([]);
const postStore = usePostStore();

onMounted(async() => {
    images.value = await postStore.getImagesOfPost(props.post.id);
});

</script>


<template>
    <router-link :to="`/post/${post.id}`" class="text-decoration-none ">
        <div class="ratio ratio-1x1 bg-secondary d-flex justify-content-center align-items-center ">
            <img :src="`http://127.0.0.1:8000/storage/${images[0]?.image_path}`" alt="Immagine di post"
                class="w-100 h-100 object-fit-cover">
        </div>
    </router-link>

</template>