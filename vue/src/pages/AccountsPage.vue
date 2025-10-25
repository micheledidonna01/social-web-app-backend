<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { useUserStore } from '../stores/userStore';
import ComponentPost from '../components/ComponentPost.vue';

const user = ref({});
const route = useRoute();
const userId = computed(() => route.params.id);
const userStore = useUserStore();
const posts = ref([]);
const followers = ref([]);

const getFollowers = async () => {
    try {
        const res = await fetch(`http://127.0.0.1:8000/api/follows`);
        if (!res.ok) throw new Error("Errore nel recupero dei follower");
        followers.value = await res.json();
        return followers.value;
    } catch (error) {
        console.error(error);
        followers.value = [];
        return [];
    }
};

const seguitiOfUser = computed(() => {
    return followers.value.filter(follower => follower.user_id === user?.id);
});

const followeOfUser = computed(() => {
    return followers.value.filter(follower => follower.following_id === user?.id);
})

let isFollow = computed(() => {
    const findFollow = followers.value.find(follower => follower.user_id === userStore.user.id && follower.following_id === user.value.id);
    
    if(findFollow) return true;
    return false;
});
console.log(isFollow.value);

const startFollowing = async () => {
    try{
        const response = await fetch(`http://127.0.0.1:8000/api/follows`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                user_id: userStore.user.id,
                following_id: user.value.id,
            })
        });

        if (!response.ok) {
            throw new Error('Errore nel seguire l\'utente');
        }

        const data = await response.json();
        isFollow.value = true;
        return data;
    }catch(error){
        console.error(error);
        return null;
    }
}

const endFollowing = async () => {
    const findFollow = followers.value.find(follower => follower.user_id === userStore.user.id && follower.following_id === user.value.id);
    const followId = findFollow.id;
    try{
        const response = await fetch(`http://127.0.0.1:8000/api/follows/${followId}`, {
            method: 'DELETE'
        });

        if(!response.ok) {
            throw new Error('Errore nel seguire l\'utente');
        }

        const data = await response.json();

        isFollow.value = false;
        return data;
    }catch(error){
        console.error(error);
        return null;
    }
};

const getUser = async () => {
    try {
        const res = await fetch(`http://127.0.0.1:8000/api/users/${userId.value}`);
        if (!res.ok) throw new Error("Errore nel recupero dell'utente");
        user.value = await res.json();
        return user.value;
    } catch (error) {
        console.error(error);
        user.value = null;
        return null;
    }
};


onMounted(async() => {
    getUser();
    user.value = await userStore.getUserProfile(userId.value);
    posts.value = await userStore.getUserPosts(userId.value);
    getFollowers();
});



// Stile inline per l'avatar (Bootstrap non ha classi predefinite per le dimensioni fisse 100x100)
const avatarStyle = { width: '100px', height: '100px' };

</script>

<template>

    <!-- CONTENITORE PRINCIPALE (Dark Mode) -->
    <div v-if="userStore?.user?.is_dark" class="container-fluid p-0 bg-dark text-light min-vh-100">
        <div class="container-lg mx-auto px-3 px-md-0 pb-4 border-bottom border-secondary">
            <!-- HEADER e STATISTICHE UTENTE -->
            <header class="pt-4">
                <div class="d-flex align-items-start mb-4 justify-content-between">
                    <!-- Avatar -->
                    <div class="d-flex" :style="{ 'margin-right': '30px' }">
                        <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center cursor-pointer"
                            :style="avatarStyle">
                            <img v-if="user?.avatar" :src="'http://127.0.0.1:8000/storage/' + user.avatar"
                                alt="Immagine di profilo" class="w-100 h-100 object-fit-cover rounded-circle">
                            <i v-else class="bi bi-person-circle fs-1 text-light"></i>
                        </div>
                    </div>

                    <!-- Dettagli Bio -->
                    <div class="flex-grow-1 pt-2">
                        <h1 class="fs-3 fw-light mb-1">
                            {{ user?.name || 'Utente' }}
                        </h1>
                        <p class="mb-0 text-white-75">
                            {{ user?.biography || 'Nessuna biografia' }}
                        </p>
                    </div>

                    <div class="follow p-3">
                        <button v-if="!isFollow" @click="startFollowing" class="btn btn-primary">Segui</button>
                        <button v-else class="btn btn-secondary" @click="endFollowing"> Seguendo</button>
                    </div>
                </div>

                <!-- STATISTICHE -->
                <div class="d-flex justify-content-between py-3 mt-3 border-top border-bottom border-light-subtle ">
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-light">{{ posts?.length }}</span>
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
                    Email: <strong>{{ user?.email }}</strong>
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
                    <div v-if="posts.length > 0" class="row">

                        <div class="col-4 p-0 border" v-for="post in posts" :key="post.id">
                            <ComponentPost :post="post" />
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
                            :style="avatarStyle">
                            <img v-if="user?.avatar" :src="'http://127.0.0.1:8000/storage/' + user.avatar"
                                alt="Immagine di profilo" class="w-100 h-100 object-fit-cover rounded-circle">
                            <i v-else class="bi bi-person-circle fs-1 text-secondary"></i>
                        </div>
                    </div>

                    <!-- Dettagli Bio -->
                    <div class="flex-grow-1 pt-2">
                        <h1 class="fs-3 fw-light mb-1 text-dark">
                            {{ user?.name || 'Utente' }}
                        </h1>
                        <p class="mb-0 text-dark">
                            {{ user?.biography || 'Nessuna biografia' }}
                        </p>
                    </div>
                </div>

                <!-- STATISTICHE -->
                <div class="d-flex justify-content-between py-3 mt-3 border-top border-bottom border-light-subtle ">
                    <div class="text-center">
                        <span class="d-block fs-6 fw-bold text-light">{{ posts?.length }}</span>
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
                <div class="pt-3 border-top border-light-subtle text-secondary fs-6 mt-3">
                    Email: <strong>{{ user?.email }}</strong>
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
                    <div v-if="posts?.length > 0" class="row">

                        <div class="col-4 p-0 border" v-for="post in posts" :key="post.id">
                            {{ post?.description }}
                            <ComponentPost :post="post" />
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
