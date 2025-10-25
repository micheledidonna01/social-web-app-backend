<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { usePostStore } from '../stores/postStore';

const router = useRouter();
const route = useRoute();
const postStore = usePostStore();

const post = ref(null);
const images = ref([]);
const index = ref(0);
const loading = ref(true);
const error = ref(null);

const id = route.params.id;

// ✅ Carica il post
const getPost = async (id) => {
    try {
        const res = await fetch(`http://127.0.0.1:8000/api/posts/${id}`);
        if (!res.ok) throw new Error(`Errore nel recupero del post (status ${res.status})`);
        post.value = await res.json();
    } catch (err) {
        console.error('❌ Errore getPost:', err);
        error.value = 'Impossibile caricare il post.';
    }
};

// ✅ Carica le immagini del post
const getImages = async (id) => {
    try {
        const res = await fetch(`http://127.0.0.1:8000/api/posts/${id}/images`);
        if (!res.ok) throw new Error(`Errore nel recupero delle immagini (status ${res.status})`);
        images.value = await res.json();
    } catch (err) {
        console.error('❌ Errore getImages:', err);
        images.value = [];
    }
};

onMounted(async () => {
    loading.value = true;
    await getPost(id);
    images.value =await postStore.getImagesOfPost(id);
    loading.value = false;
});
</script>

<template>
    <!-- Loader -->
    <div v-if="loading"
        class="bg-dark position-fixed top-0 bottom-0 start-0 end-0 d-flex justify-content-center align-items-center">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Errore -->
    <div v-else-if="error"
        class="bg-dark text-light position-fixed top-0 bottom-0 start-0 end-0 d-flex flex-column justify-content-center align-items-center">
        <p class="mb-3">{{ error }}</p>
        <button class="btn btn-light" @click="router.back()">Torna indietro</button>
    </div>

    <!-- Contenuto -->
    <div v-else-if="post"
        class="bg-dark position-fixed top-0 bottom-0 start-0 end-0 d-flex justify-content-center align-items-center">
        <button @click="router.back()"
            class="btn btn-light rounded-circle position-absolute top-0 end-0 m-3 z-3 d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px;">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="card shadow-lg" style="max-width: 80vw; max-height: 80vh; width: 600px;">
            <div v-if="images.length > 0" class="d-flex flex-column align-items-center">
                <div class="position-relative w-100">
                    <img :src="`http://127.0.0.1:8000/storage/${images[index].image_path}`"
                        :alt="post.description || 'Immagine del post'" class="d-block w-100 object-fit-contain"
                        style="max-height: 70vh;" />

                    <!-- Previous -->
                    <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y"
                        :disabled="index === 0" @click="index--">‹</button>

                    <!-- Next -->
                    <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y"
                        :disabled="index === images.length - 1" @click="index++">›</button>
                </div>

                <div class="mt-2">
                    <small class="text-light">{{ index + 1 }} / {{ images?.length }}</small>
                </div>
            </div>

            <div v-else class="text-center p-5">
                <p class="text-secondary mb-0">Nessuna immagine trovata per questo post.</p>
            </div>

            <div class="card-footer bg-white">
                <p class="text-dark mb-0 fw-bold">{{ post?.description }}</p>
                <small class="text-muted">Post ID: {{ post?.id }}</small>
            </div>
        </div>
    </div>

    <!-- Nessun post -->
    <div v-else
        class="bg-dark text-white position-fixed top-0 bottom-0 start-0 end-0 d-flex justify-content-center align-items-center">
        <p>❌ Nessun post trovato.</p>
    </div>
</template>
