<script setup>
import { onMounted, ref } from 'vue';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import { usePostStore } from '../stores/postStore';
import { computed } from 'vue';
import { useAuthStore } from '../stores/authStore';
import { useRouter } from 'vue-router';

const addPhoto = ref(true);
const addBio = ref(false);
const postStore = usePostStore();
const authStore = useAuthStore();
const router = useRouter();
const bio = ref('');
const URL = window.URL || window.webkitURL;

// Funzione per costruire gli header di autenticazione
const getAuthHeaders = (contentType = 'application/json') => {
    const token = authStore.token || localStorage.getItem('access_token');
    let headers = {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
    // Se non è multipart/form-data, aggiungiamo Content-Type
    if (contentType !== 'multipart/form-data' && contentType !== null) {
        headers['Content-Type'] = contentType;
    }
    return headers;
};


onMounted(() => {
    postStore.fetchPosts();
});

// Proprietà calcolata per la validazione (è stato selezionato almeno un file?)
const isFormValid = computed(() => {
    // Controlla se l'array dei file ha almeno un elemento e che non siano tutti null
    return selectedFiles.value.length > 0 && selectedFiles.value.some(file => file !== null);
});

// Array per tracciare il numero di campi input
const numberFields = ref([0]);

// Array che conterrà gli oggetti File effettivi selezionati dall'utente
const selectedFiles = ref([]);

// Funzione per gestire la selezione di un file in un input specifico
const handleFileChange = (event, index) => {
    const file = event.target.files[0];
    if (file) {
        // Aggiorna l'array selectedFiles all'indice corretto
        selectedFiles.value[index] = file;
    } else {
        // Rimuovi l'elemento se l'utente deseleziona il file
        selectedFiles.value[index] = null;
    }
    // Rimuove gli input file che non hanno file selezionati
    // Potrebbe essere necessario un controllo più robusto per mantenere gli indici corretti
    // Per ora, lasciamo la logica originale, ma i `selectedFiles` non devono perdere l'ordine.

    // Filtro temporaneo per la validazione:
    const tempFiles = numberFields.value.map((_, i) => selectedFiles.value[i]).filter(f => f !== null);
    selectedFiles.value = tempFiles;
};

// Funzione per aggiungere un nuovo campo input
const addPhotoField = () => {
    // Aggiunge un placeholder nell'array dei campi
    const newIndex = numberFields.value.length;
    numberFields.value.push(newIndex);
    // Inizializza il nuovo slot nell'array dei file a null
    selectedFiles.value[newIndex] = null;
};

// Funzione per rimuovere un campo input
const removePhotoField = (index) => {
    // Rimuove l'indice dal tracciamento dei campi
    numberFields.value.splice(index, 1);
    // Rimuove il file corrispondente
    selectedFiles.value.splice(index, 1);
};


const moveToBio = () => {
    if (!isFormValid.value) {
        // Uso un'alert ma in un'app Vue vera andrebbe usato un componente Modal/Toast
        alert("Devi selezionare almeno un'immagine per continuare!");
        return;
    }
    addPhoto.value = false;
    addBio.value = true;
}

const moveToImages = () => {
    addPhoto.value = true;
    addBio.value = false;
}


const handleNewPost = async (event) => {

    event.preventDefault();

    if (!isFormValid.value) {
        alert("Seleziona almeno una foto per continuare.");
        return;
    }

    try {
        console.log("Creazione del post...");
        const postData = {
            user_id: authStore.user ? authStore.user.id : null,
            description: bio.value
        };

        // 1. Crea il Post nel DB
        const newPost = await postStore.createPost(postData, () => getAuthHeaders('application/json'));
        console.log("Post creato:", newPost);
        const postId = newPost.id;

        // 2. Carica le Immagini associate al Post ID
        const uploadPromises = selectedFiles.value.filter(file => file !== null).map(file => {
            // Passa la funzione getAuthHeaders con 'multipart/form-data'
            return postStore.uploadImage(file, postId, () => getAuthHeaders('multipart/form-data'));
        });

        await Promise.all(uploadPromises);

        console.log("Immagini caricate con successo!");

        // 3. Reset del Form e Navigazione
        selectedFiles.value = [];
        numberFields.value = [0];
        bio.value = "";

        // Uso router.push per navigare alla homepage dopo il successo
        router.push({ name: 'homepage' });

    } catch (error) {
        console.error("Errore durante la creazione o upload:", error);
        // Assumo che l'errore contenga un oggetto response.data.errors
        if (error.response && error.response.data && error.response.data.errors) {
            // Esempio: alert(error.response.data.errors.description[0]);
            alert("Errore nell'API: " + JSON.stringify(error.response.data.errors));
        } else {
            alert("Si è verificato un errore sconosciuto durante la creazione del post.");
        }
    }
}
</script>

<template>
    <div class="bg-light min-vh-100">
        <!-- Header con bottone di ritorno -->
        <header class="d-flex align-items-center bg-white shadow-sm sticky-top">
            <router-link to="/homepage" class="text-decoration-none">
                <button type="button" class="btn btn-link text-dark fs-3 p-3">
                    <i class="bi bi-x-lg"></i>
                </button>
            </router-link>
            <h1 class="fs-5 fw-bold mb-0 ms-3">Crea Nuovo Post</h1>
        </header>

        <!-- Contenuto principale al centro -->
        <div class="container my-5" style="max-width: 600px;">

            <form @submit.prevent="handleNewPost" class="bg-white p-4 rounded shadow-lg border">

                <!-- STEP 1: Aggiungi Foto -->
                <div v-if="addPhoto && !addBio">
                    <h2 class="fs-4 mb-4 text-primary">1. Seleziona le Immagini</h2>

                    <!-- Loop per i campi foto -->
                    <div v-for="(photoIndex, index) in numberFields" :key="`field-${photoIndex}`"
                        class="mb-3 p-3 border rounded bg-light">
                        <label :for="`image${photoIndex}`" class="d-block mb-2 fw-semibold">
                            Immagine #{{ index + 1 }}
                        </label>

                        <!-- Mostra anteprima o placeholder -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 ratio ratio-1x1 bg-secondary rounded-3 text-white d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <i v-if="!selectedFiles[index]" class="bi bi-image fs-3"></i>
                                <img v-else :src="selectedFiles[index] ? URL.createObjectURL(selectedFiles[index]) : ''"
                                    alt="Anteprima immagine" class="img-fluid rounded-3 object-fit-cover w-100 h-100">
                            </div>

                            <!-- Bottone/Area di selezione file -->
                            <label :for="`image${photoIndex}`" class="btn btn-outline-primary cursor-pointer me-2">
                                {{ selectedFiles[index] ? 'Cambia Immagine' : 'Scegli File' }}
                            </label>

                            <!-- Input file nascosto -->
                            <input type="file" :id="`image${photoIndex}`"
                                @change="event => handleFileChange(event, index)" accept="image/*" class="d-none">

                            <!-- Bottone Rimuovi -->
                            <button type="button" @click="removePhotoField(index)" class="btn btn-outline-danger"
                                :disabled="numberFields.length === 1">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4 border-top pt-3">
                        <button type="button" @click="addPhotoField" class="btn btn-success me-2">
                            <i class="bi bi-plus-circle me-1"></i> Aggiungi Foto
                        </button>

                        <button type="button" @click="moveToBio" :disabled="!isFormValid" class="btn btn-primary">
                            Prosegui alla Bio <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>


                <!-- STEP 2: Aggiungi Bio e Pubblica -->
                <div v-else-if="!addPhoto && addBio">
                    <h2 class="fs-4 mb-4 text-primary">2. Aggiungi Didascalia e Pubblica</h2>

                    <div class="mb-3">
                        <label for="bioPost" class="form-label fw-semibold">Didascalia del Post (Bio)</label>
                        <textarea name="bioPost" id="bioPost" class="form-control" rows="4"
                            placeholder="Cosa vuoi raccontare in questo post?" v-model="bio"></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4 border-top pt-3">
                        <button type="button" @click="moveToImages" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Torna alle Immagini
                        </button>

                        <button type="submit" class="btn btn-success">
                            Crea e Pubblica Post
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
/* Ho rimosso completamente il blocco <style scoped> e ho usato solo classi Bootstrap */
.cursor-pointer {
    cursor: pointer;
}
</style>