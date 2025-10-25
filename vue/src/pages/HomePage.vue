<script setup>
import { computed, onMounted, ref } from 'vue';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import dayjs from 'dayjs';
import { usePostStore } from '../stores/postStore';
import { useAuthStore } from '../stores/authStore';
import { useUserStore } from '../stores/userStore';
import router from '../routes';

const postStore = usePostStore();
const authStore = useAuthStore();
const userStore = useUserStore();
const dataUser = ref([]);
let images = ref([]);

const getAuthHeaders = () => {
    const token = localStorage.getItem('access_token');
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
};

// Effettua il fetch dei post e utente all'avvio del componente
onMounted(() => {
    postStore.fetchPosts();
    userStore.getUser(getAuthHeaders);
    getUserOfPost();
    getImages();
});

const getImages = async() =>{
    try{
        const response = await fetch('http://127.0.0.1:8000/api/images');
        if(!response.ok) throw new Error('Failed to fetch images');
        const data = await response.json();
        images.value = data;
    }catch(error){
        console.error('Error fetching images:', error);
        return null;
    }
}

const isOpenCanvas = ref(false);

const toggleCanvas = () => {
    isOpenCanvas.value = !isOpenCanvas.value;
}

const getUserOfPost = async () => {
    try {
        const response = await fetch(`http://127.0.0.1:8000/api/users`);
        if (!response.ok) throw new Error('Errore nel recupero dell\'utente');
        dataUser.value = await response.json();
        return dataUser.value;
    } catch (error) {
        console.error(error);
        return null;
    }

}

const findUser = (post) => {
    if (!dataUser.value || !post) {
        return { name: 'Utente Sconosciuto' };
    }
    // Cerca l'utente. Se non lo trova, restituisce un placeholder.
    const user = dataUser.value.find(user => user.id === post.user_id);
    return user || { name: 'Utente Sconosciuto' };
};

// Stili inline necessari per dimensioni fisse
const feedMaxWidthStyle = { maxWidth: '540px' };
const avatarSizeStyle = { width: '32px', height: '32px' };

const filterImages = (post) => {
    return images.value.filter(image => image.post_id === post.id);
}
</script>

<template>
    <!-- CONTENITORE PRINCIPALE (Dark/Light Theme) -->
    <div :class="[
        'container-fluid',
        'p-0',
        'min-vh-100',
        userStore.user?.is_dark ? 'bg-black text-light' : 'bg-light text-dark'
    ]">
        <!-- Header Fisso Semplice -->
        <header :class="[
            'd-flex',
            'justify-content-between',
            'align-items-center',
            'p-3',
            'shadow-sm',
            'sticky-top',
            'top-0',
            userStore.user?.is_dark ? 'bg-dark border-bottom border-secondary' : 'bg-white border-bottom'
        ]">
            <!-- Ho simulato Billabong con un font size e bold elevato -->
            <h1 class="fs-4 fw-bold mb-0">VueGram</h1>
            <div class="d-flex gap-2 align-items-center">
                <router-link :to="{ name: 'profilo' }" class="text-decoration-none"
                    :class="userStore.user?.is_dark ? 'text-white' : 'text-dark'">
                    <i class="bi bi-person-circle fs-4"></i>
                </router-link>
                <button @click="authStore.logout" class="btn p-0 fs-4"
                    :class="userStore.user?.is_dark ? 'text-white' : 'text-dark'">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </header>

        <main class="d-flex flex-column align-items-center pt-3">
            <!-- Messaggi di Stato (Caricamento/Errore) -->
            <div v-if="postStore.isLoading" class="alert d-flex align-items-center mx-auto w-75 my-4"
                :class="userStore.user?.is_dark ? 'alert-info' : 'alert-primary'">
                Caricamento post in corso...
            </div>

            <div v-else-if="postStore.error" class="alert d-flex align-items-center flex-column mx-auto w-75 my-4"
                :class="userStore.user?.is_dark ? 'alert-danger' : 'alert-warning'">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ postStore.error }}
                <button @click="postStore.fetchPosts" class="btn mt-2"
                    :class="userStore.user?.is_dark ? 'btn-outline-light' : 'btn-outline-dark'">Riprova</button>
            </div>

            <!-- Grid dei Post in Stile Instagram -->
            <div v-else class="container-fluid px-0" :style="feedMaxWidthStyle">
                <div v-for="post in postStore.posts" :key="post?.id" class="card mb-4 border rounded-1 shadow-sm"
                    :class="userStore.user?.is_dark ? 'bg-dark border-secondary' : 'bg-white border-light-subtle'">

                    <!-- 1. HEADER (Profilo/Data) -->
                    <div class="d-flex justify-content-between align-items-center p-3">
                        <div class="d-flex align-items-center fw-bold">
                            <!-- Avatar Placeholder -->
                            <div class="rounded-circle me-2 bg-gradient bg-info border border-2 border-white"
                                :style="avatarSizeStyle">
                                <!-- Qui andrebbe l'immagine del profilo -->
                            </div>
                            <!-- Username -->
                            <router-link :to="`/users/${findUser(post)?.id}`" class="text-decoration-none fw-bold"
                                :class="userStore.user?.is_dark ? 'text-light' : 'text-dark'">
                                <span class="fs-6">{{ findUser(post)?.name }}</span>
                            </router-link>
                        </div>
                        <i class="bi bi-three-dots fs-5"
                            :class="userStore.user?.is_dark ? 'text-white' : 'text-dark'"></i>
                    </div>

                    <!-- 2. IMAGE -->
                    <div class="ratio ratio-1x1 overflow-hidden border-top border-bottom"
                        :class="userStore.user?.is_dark ? 'border-secondary' : 'border-light-subtle'">
                        <!-- Assicurati che post?.image sia un URL valido -->
                        <img :src="'http://127.0.0.1:8000/storage/' + filterImages(post)[0]?.image_path" :alt="post?.description"
                            class="object-fit-cover w-100 h-100">
                    </div>

                    <!-- 3. ACTIONS (Icone) -->
                    <div class="d-flex p-2">
                        <!-- Icone di azione -->
                        <button class="btn p-2 fs-4 text-dark border-0 bg-transparent"
                            :class="userStore.user?.is_dark ? 'text-light' : 'text-dark'">
                            <i class="bi bi-heart"></i>
                        </button>
                        <button class="btn p-2 fs-4 text-dark border-0 bg-transparent"
                            :class="userStore.user?.is_dark ? 'text-light' : 'text-dark'">
                            <i class="bi bi-chat-fill"></i>
                        </button>
                        <button class="btn p-2 fs-4 text-dark border-0 bg-transparent"
                            :class="userStore.user?.is_dark ? 'text-light' : 'text-dark'">
                            <i class="bi bi-send"></i>
                        </button>
                        <!-- Bookmark a destra -->
                        <button class="btn p-2 fs-4 ms-auto text-dark border-0 bg-transparent"
                            :class="userStore.user?.is_dark ? 'text-light' : 'text-dark'">
                            <i class="bi bi-bookmark"></i>
                        </button>
                    </div>

                    <!-- 4. METADATA (Likes, Description, Date) -->
                    <div class="p-3 pt-0">
                        <!-- Likes -->
                        <p class="fs-6 fw-bold mb-1" :class="userStore.user?.is_dark ? 'text-white' : 'text-dark'">
                            0 Mi Piace
                        </p>

                        <!-- Descrizione e Username -->
                        <p class="mb-1 fs-6" :class="userStore.user?.is_dark ? 'text-white' : 'text-dark'">
                            <span class="fw-bold me-1">{{ findUser(post)?.name }}</span>
                            {{ post?.description }}
                        </p>

                        <!-- Data -->
                        <span class="text-uppercase text-muted" style="font-size: 10px;">
                            {{ dayjs(post?.created_at).format('MMMM DD, YYYY') }}
                        </span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
/* Rimuovere completamente il blocco style scoped */
/* Ho spostato gli stili critici e non standard in linee inline o in classi personalizzate */
/* Ho lasciato questo blocco vuoto per conformità alla richiesta */
</style>