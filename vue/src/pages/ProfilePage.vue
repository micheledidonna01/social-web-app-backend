<script setup>
import { computed, onMounted, ref } from 'vue';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap/dist/css/bootstrap.min.css';
import { useUserStore } from '../stores/userStore';
import { useAuthStore } from '../stores/authStore';
import { usePostStore } from '../stores/postStore';
import { useImageStore } from '../stores/imageStore';
import Modal from '../components/Modal.vue'; // Assicurati che Modal usi classi Bootstrap

const userStore = useUserStore();
const authStore = useAuthStore();
const postStore = usePostStore();
const imageStore = useImageStore();



// Rimuovo "const posts = postStore.posts;" in quanto non è usata

const userPosts = computed(() => {
    const userId = userStore.user?.id;

    // Controlla che l'utente sia carico e che ci siano post da filtrare
    if (!userId || postStore.posts.length === 0) {
        return [];
    }

    // Filtra: solo i post il cui user_id corrisponde all'ID dell'utente loggato
    return postStore.posts.filter(post => post.user_id === userId);
});
// console.log(userPosts?.value); // Rimosso per pulizia

const getAuthHeaders = () => {
    const token = localStorage.getItem('access_token');
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
};


onMounted(() => {
    userStore.getUser(getAuthHeaders);
    postStore.fetchPosts();
    imageStore.fetchImages();
    getFollowers();
    
});

const imagePostUser = (post) => {
    if(!post || !imageStore.images) return [];
    const images = imageStore.images.filter(image => image.post_id === post?.id);
    return images;
}

console.log(imagePostUser);



const isOpenCanvas = ref(false);

const toggleCanvas = () => {
    isOpenCanvas.value = !isOpenCanvas.value;
};

const viewModal = ref(false);

const changeViewModal = () => {
    viewModal.value = !viewModal.value;
}

const closeModal = () => {
    viewModal.value = false;
}

const images = ref([]);


const followers = ref([]);
const getFollowers = async () => {

    try{
        const promise = await fetch('http://127.0.0.1:8000/api/follows');

        if(!promise.ok) throw new Error('Errore nel recupero degli utenti');

        const data = await promise.json();
        followers.value =data;

        return data;

    }catch(error){
        console.error(error);
        return null;
    }
}

const seguitiOfUser = computed(() => {
    return followers.value.filter(follower => follower.user_id === userStore.user?.id);
});

const followeOfUser = computed(() => {
    return followers.value.filter(follower => follower.follower_id === userStore.user?.id);
})


// Stile inline per l'avatar (Bootstrap non ha classi predefinite per le dimensioni fisse 100x100)
const avatarStyle = { width: '100px', height: '100px' };

</script>

<template>

    <Modal :isOpen="viewModal" :title="'Carica Immagine'" @close="closeModal" @getAuthHeaders="getAuthHeaders" />
    <!-- CONTENITORE PRINCIPALE (Dark Mode) -->
    <div v-if="userStore?.user?.is_dark" class="container-fluid p-0 bg-dark text-light min-vh-100">
        <div class="container-lg mx-auto px-3 px-md-0 pb-4 border-bottom border-secondary">
            <!-- HEADER e STATISTICHE UTENTE -->
            <header class="pt-4">
                <div class="d-flex align-items-start mb-4 justify-content-between">
                    <!-- Avatar -->
                    <div class="d-flex" :style="{ 'margin-right': '30px' }">
                        <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center cursor-pointer"
                            :style="avatarStyle" @click="changeViewModal">
                            <img v-if="userStore.user?.avatar"
                                :src="'http://127.0.0.1:8000/storage/' + userStore.user.avatar"
                                alt="Immagine di profilo" class="w-100 h-100 object-fit-cover rounded-circle">
                            <i v-else class="bi bi-person-circle fs-1 text-light"></i>
                        </div>
                    </div>

                    <!-- Dettagli Bio -->
                    <div class="flex-grow-1 pt-2">
                        <h1 class="fs-3 fw-light mb-1">
                            {{ userStore.user?.name || 'Utente' }}
                        </h1>
                        <p class="mb-0 text-white-75">
                            {{ userStore.user?.biography || 'Nessuna biografia' }}
                        </p>
                    </div>

                    <!-- Bottone modifica profilo -->
                    <router-link to="/settings-profile"
                        class="mt-3 text-decoration-none btn btn-outline-light border rounded p-2 fs-6 d-flex align-items-center ms-3"
                        @click="toggleCanvas">
                        <span class="d-none d-md-inline me-2">Modifica profilo</span>
                        <i class="bi bi-gear-fill"></i>
                    </router-link>
                </div>

                <!-- STATISTICHE -->
                <div class="d-flex justify-content-between py-3 mt-3 border-top border-bottom border-light-subtle ">
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-light">{{ userPosts?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Post</span>
                    </div>
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-light">{{ seguitiOfUser?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Seguiti</span>
                    </div>
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-light">{{ followeOfUser?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Followers</span>
                    </div>
                    <!-- ... (Altri stat item) ... -->
                </div>
                <!-- Email -->
                <div class="pt-3 border-top border-secondary text-secondary fs-6 mt-3">
                    Email: <strong>{{ userStore.user?.email }}</strong>
                </div>
            </header>

            <!-- SEZIONE POST -->
            <div class="container-lg mx-auto px-0 pt-3">
                <div class="d-flex justify-content-center border-top border-secondary">
                    <div
                        class="p-3 text-uppercase fw-bold text-light border-top border-light mt-n1 fs-6 cursor-pointer">
                        <i class="bi bi-grid-3x3 me-2"></i> POST
                    </div>
                    <div class="p-3 text-uppercase fw-bold text-secondary fs-6 cursor-pointer">
                        <i class="bi bi-person-badge me-2"></i> TAGGATI
                    </div>
                </div>

                <!-- GRIGLIA POSTS -->
                <div class="pt-3 pb-5">
                    <div v-if="userPosts.length > 0" class="row">
                        <div class="col-4 p-0 border" v-for="post in userPosts" :key="post.id">
                            <router-link :to="`/post/${post.id}`" class="text-decoration-none ">
                                <div
                                    class="ratio ratio-1x1 bg-secondary d-flex justify-content-center align-items-center ">
                                    <img :src="`http://127.0.0.1:8000/storage/${imagePostUser(post)[0]?.image_path}`"
                                        alt="Immagine di post" class="w-100 h-100 object-fit-cover">
                                </div>
                            </router-link>
                        </div>
                    </div>
                    <div v-else class="col-12 text-center text-secondary py-5">
                        Ancora nessun post da mostrare. Caricane uno!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENITORE PRINCIPALE (Light Mode) -->
    <div v-else class="container-fluid p-0 bg-light min-vh-100">
        <div class="container-lg mx-auto px-3 px-md-0 pb-4 border-bottom border-light-subtle">
            <!-- HEADER e STATISTICHE UTENTE -->
            <header class="pt-4">
                <div class="d-flex align-items-start mb-4 justify-content-between">
                    <!-- Avatar -->
                    <div class="d-flex" :style="{ 'margin-right': '30px' }">
                        <div class="rounded-circle bg-light-subtle d-flex justify-content-center align-items-center cursor-pointer"
                            :style="avatarStyle" @click="changeViewModal">
                            <img v-if="userStore.user?.avatar"
                                :src="'http://127.0.0.1:8000/storage/' + userStore.user.avatar"
                                alt="Immagine di profilo" class="w-100 h-100 object-fit-cover rounded-circle">
                            <i v-else class="bi bi-person-circle fs-1 text-secondary"></i>
                        </div>
                    </div>

                    <!-- Dettagli Bio -->
                    <div class="flex-grow-1 pt-2">
                        <h1 class="fs-3 fw-light mb-1 text-dark">
                            {{ userStore.user?.name || 'Utente' }}
                        </h1>
                        <p class="mb-0 text-dark">
                            {{ userStore.user?.biography || 'Nessuna biografia' }}
                        </p>
                    </div>

                    <!-- Bottone modifica profilo -->
                    <router-link to="/settings-profile"
                        class="mt-3 text-decoration-none btn btn-outline-secondary rounded p-2 fs-6 d-flex align-items-center ms-3"
                        @click="toggleCanvas">
                        <span class="d-none d-md-inline me-2">Modifica profilo</span>
                        <i class="bi bi-gear-fill"></i>
                    </router-link>
                </div>

                <!-- STATISTICHE (Solo mobile) -->
                <div class="d-flex justify-content-between py-3 mt-3 border-top border-bottom border-light-subtle ">
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-dark">{{ userPosts?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Post</span>
                    </div>
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-dark">{{ userPosts?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Followes</span>
                    </div>
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-dark">{{ userPosts?.length }}</span>
                        <span class="d-block fs-6 text-secondary">Seguiti</span>
                    </div>
                    <!-- ... (Altri stat item) ... -->
                </div>

                <!-- Email -->
                <div class="pt-3 border-top border-light-subtle text-secondary fs-6 mt-3">
                    Email: <strong>{{ userStore.user?.email }}</strong>
                </div>
            </header>

            <!-- SEZIONE POST -->
            <div class="container-lg mx-auto px-0 pt-3">
                <div class="d-flex justify-content-center border-top border-light-subtle">
                    <div class="p-3 text-uppercase fw-bold text-dark border-top border-dark mt-n1 fs-6 cursor-pointer">
                        <i class="bi bi-grid-3x3 me-2"></i> POST
                    </div>
                    <div class="p-3 text-uppercase fw-bold text-secondary fs-6 cursor-pointer">
                        <i class="bi bi-person-badge me-2"></i> TAGGATI
                    </div>
                </div>

                <!-- GRIGLIA POSTS -->
                <div class="pt-3 pb-5">
                    <div v-if="userPosts.length > 0" class="row">
                        <div class="col-4 p-0 border" v-for="post in userPosts" :key="post.id">
                            <router-link :to="`/post/${post.id}`" class="text-decoration-none ">
                                <div
                                    class="ratio ratio-1x1 bg-secondary d-flex justify-content-center align-items-center ">
                                    <img :src="`http://127.0.0.1:8000/storage/${imagePostUser(post)[0]?.image_path}`"
                                        alt="Immagine di post" class="w-100 h-100 object-fit-cover">
                                </div>
                            </router-link>
                        </div>
                    </div>
                    <div v-else class="col-12 text-center text-secondary py-5">
                        Ancora nessun post da mostrare. Caricane uno!
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
