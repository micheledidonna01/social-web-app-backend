<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import Settings from '../components/Settings.vue';
import router from '../routes';
import { useAuthStore } from '../stores/authStore';
import { useUserStore } from '../stores/userStore';


const userStore = useUserStore();
const authStore = useAuthStore();



const darkModeActive = computed({
    get: () => !!userStore.user?.is_dark,
    set: (value) => {
        // aggiorna il backend e poi lo store (opzionale)
        toggleDarkMode(value);
    }
});

console.log(darkModeActive.value);
// 2. STATO LOCALE: Creiamo una variabile reattiva per controllare l'Offcanvas
const isSidebarOpen = ref(false);

// Funzione che verrà chiamata dal pulsante
const openSidebar = () => {
    isSidebarOpen.value = true;
};

// Funzione che verrà chiamata dall'evento @close
const closeSidebar = () => {
    isSidebarOpen.value = false;
};

const getAuthHeaders = () => {
    const token = localStorage.getItem('access_token');
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
};

const toggleDarkMode = async (newValue) => {
    try {
        const response = await fetch('http://127.0.0.1:8000/api/user', {
            method: 'PATCH',
            headers: getAuthHeaders(),
            body: JSON.stringify({
                is_dark: newValue
            })
        });

        if (!response.ok) throw new Error('Errore nel salvataggio');

        const data = await response.json();

        // aggiorna lo store (opzionale)
        userStore.user = data;

    } catch (error) {
        console.error('toggleDarkMode error:', error);
    }
};


onMounted(() => {
    userStore.getUser(getAuthHeaders);
})

watch(() => darkModeActive.value, (newValue) => {
    toggleDarkMode(newValue);
});

</script>


<template>


    <Settings :isOpen="isSidebarOpen" :title="'Impostazioni'" @close="closeSidebar">
        <!-- Questo è il contenuto che va nello <slot> -->
        <div class="list-group list-group-flush">

            <!-- SEZIONE GENERALE -->
            <div class="setting-group-title list-group-item">Generale</div>

            <!-- Toggle 1: Notifiche -->
            <!-- <div class="list-group-item list-group-item-action setting-toggle-row">
                <div
                    class="form-check form-switch w-100 d-flex justify-content-between align-items-center custom-toggle-fix">
                    <label class="form-check-label" for="notifiche">Attiva Notifiche</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="notifiche"
                        v-model="notificationsActive">
                </div>
            </div> -->

            <!-- Toggle 2: Dark Mode -->
            <div class="list-group-item list-group-item-action setting-toggle-row">
                <div
                    class="form-check form-switch w-100 d-flex justify-content-between align-items-center custom-toggle-fix">
                    <label class="form-check-label" for="darkmode">Modalità Scura</label>
                    <!-- ✅ Usa solo v-model con computed -->
                    <input class="form-check-input" type="checkbox" id="darkmode" v-model="darkModeActive" />

                </div>
            </div>

            <!-- Toggle 3: Risparmio Dati -->
            <!-- <div class="list-group-item list-group-item-action setting-toggle-row">
                <div
                    class="form-check form-switch w-100 d-flex justify-content-between align-items-center custom-toggle-fix">
                    <label class="form-check-label" for="datisaving">Risparmio Dati</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="datisaving"
                        v-model="saveDataActive">
                </div>
            </div> -->

            <!-- SEZIONE ACCOUNT -->
            <div class="setting-group-title mt-4 list-group-item">Account</div>

            <!-- Toggle 4: Account Privato -->
            <!-- <div class="list-group-item list-group-item-action setting-toggle-row">
                <div
                    class="form-check form-switch w-100 d-flex justify-content-between align-items-center custom-toggle-fix">
                    <label class="form-check-label" for="privateprofile">Account Privato</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="privateprofile"
                        v-model="privateProfileActive">
                </div>
            </div> -->

            <!-- Link: Modifica Profilo -->
            <router-link to="/settings-profile" class=" ps-5 list-group-item list-group-item-action">
                <label for="" class="ps-2">Modifica Profilo</label>
                <i class="bi bi-chevron-right float-end mt-1"></i>
            </router-link>

            <!-- Link: Logout -->
            <button class="list-group-item list-group-item-action text-danger ps-5" @click="authStore.logout">
                <label for="" class="ps-2">Esci (Logout)</label>
                <i class="bi bi-box-arrow-right float-end mt-1"></i>
            </button>
        </div>

    </Settings>

    <div v-if="userStore.user?.is_dark">
        <div class="header position-fixed bottom-0 start-0 end-0 bg-dark border-top border-secondary p-2 d-flex justify-content-center text-light"
            style="z-index: 100">

            <div class="d-flex align-items-center justify-content-evenly col-12 col-md-8 col-lg-6">
                <button type="button" class="btn text-light" @click="openSidebar">
                    <i class="bi bi-gear fs-3"></i>
                </button>
                <router-link to="/homepage" class="btn text-light">
                    <i class="bi bi-house fs-3"></i>
                </router-link>
                <router-link to="/create-post" class="btn text-light">
                    <i class="bi bi-plus fs-3 border p-1 rounded"></i>
                </router-link>
                <router-link to="/profile" class="btn text-light">

                    <img v-if="userStore.user?.avatar" class="avatar-icon rounded-circle"
                        :src="`http://localhost:8000/storage/${userStore.user.avatar}`" alt="Avatar" />
                    <i v-else class="bi bi-person fs-3"></i>
                </router-link>
                <router-link to="/search" class="btn text-light">
                    <i class="bi bi-search fs-4"></i>
                </router-link>
            </div>
        </div>

    </div>

    <div v-else>

        <div class="header position-fixed bottom-0 start-0 end-0  bg-white border p-2 d-flex justify-content-center "
            style="z-index: 100">

            <div class="d-flex align-items-center justify-content-evenly col-12 col-md-8 col-lg-6">
                <button type="button" class="btn" @click="openSidebar">
                    <i class="bi bi-gear fs-3"></i>
                </button>
                <router-link to="/homepage" class="btn">
                    <i class="bi bi-house fs-3"></i>
                </router-link>
                <router-link to="/create-post" class="btn">
                    <i class="bi bi-plus fs-3 border p-1 rounded"></i>
                </router-link>
                <router-link to="/profile" class="btn text-light">

                    <img v-if="userStore.user?.avatar" class="avatar-icon rounded-circle"
                        :src="`http://localhost:8000/storage/${userStore.user.avatar}`" alt="Avatar" />
                    <i v-else class="bi bi-person fs-3"></i>
                </router-link>
                <router-link to="/search" class="btn">
                    <i class="bi bi-search fs-4"></i>
                </router-link>
            </div>
        </div>
    </div>


</template>

<style scoped>
.bg-dark {
    background-color: #121212 !important;
}

.border-secondary {
    border-color: #2c2c2c !important;
}

.avatar-icon {
    width: 32px;
    height: 32px;
    object-fit: cover;
    border-radius: 50%;
}

</style>