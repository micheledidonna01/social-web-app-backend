<script setup>
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import { onMounted, ref } from 'vue';
import { useUserStore } from '../stores/userStore';
import router from '../routes';


const userStore = useUserStore();
// Stato per i messaggi di feedback
const feedbackMessage = ref(null);
const isError = ref(false);

// 1. INIZIALIZZAZIONE CORRETTA DEL FORM
// Inizializza il form con i dati attuali dell'utente
const form = ref({
    name: userStore.user?.name || '',
    email: userStore.user?.email || '',
    biography: '',
    password: '',
    password_confirmation: '',
});

const getAuthHeaders = () => {
    const token = localStorage.getItem('access_token');
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
    };
};

// Carica i dati dell'utente e inizializza il form
onMounted(async () => {
    // 2. Assicurati che l'utente esista prima di inizializzare il form
    if (!userStore.user) {
        await userStore.getUser(getAuthHeaders);
    }


    // Inizializza il form dopo aver caricato i dati
    form.value.name = userStore.user?.name || '';
    form.value.email = userStore.user?.email || '';

    // Se l'utente non è loggato, reindirizza
    if (!userStore.user) {
        router.push({ name: 'login' });
    }
});


const handleUpdateUser = async () => {
    // 3. LOGICA DI PREPARAZIONE DATI

    // Filtra i campi che non devono essere inviati se vuoti,
    // MA solo se non sono campi obbligatori
    // const payload = {
    //     name: form.value.name,
    //     email: form.value.email,
    //     biography: form.value.biography,
    // };

    if(form.value.password.trim() === ''){
        form.value.password = userStore.user?.password;
        form.value.password_confirmation = userStore.user?.password;
    }

    if(form.value.biography.trim() === ''){
        form.value.biography = userStore.user?.biography;
    }

    if(form.value.name.trim() === ''){
        form.value.name = userStore.user?.name;
    }

    if(form.value.email.trim() === ''){
        form.value.email = userStore.user?.email;
    }

    // Se la password è stata inserita (anche se solo una delle due), includi i campi password
    if (form.value.password || form.value.password_confirmation) {
        if (form.value.password !== form.value.password_confirmation) {
            isError.value = true;
            feedbackMessage.value = 'Le password non corrispondono.';
            return;
        }
    }


    try {
        const promise = await fetch(`http://127.0.0.1:8000/api/user/`, {
            method: 'PATCH',
            headers: getAuthHeaders(), // 4. USA GLI HEADERS CON IL TOKEN
            body: JSON.stringify(form.value)
        });

        if (!promise.ok) {
            const errorData = await promise.json();
            isError.value = true;

            // Tenta di mostrare l'errore specifico dal backend (es. errore di validazione)
            if (errorData.errors) {
                // Se il backend restituisce errori di validazione, li formattiamo
                const validationErrors = Object.values(errorData.errors).flat().join(' ');
                feedbackMessage.value = `Errore di validazione: ${validationErrors}`;
            } else {
                feedbackMessage.value = errorData.message || 'Errore durante l\'aggiornamento del profilo.';
            }
            return;
        }

        const data = await promise.json();

        // Aggiorna lo store Pinia con i nuovi dati per mantenere sincronizzata l'UI
        await userStore.getUser(getAuthHeaders);

        isError.value = false;
        feedbackMessage.value = 'Profilo aggiornato con successo!';

        // Pulisci i campi password dopo il successo
        form.value.password = '';
        form.value.password_confirmation = '';

        router.push({ name: 'profilo' });
    } catch (error) {
        console.error("Errore di rete/fetch:", error);
        isError.value = true;
        feedbackMessage.value = 'Impossibile connettersi al server.';
    }
}



</script>


<template>
    <div class="access-page-wrapper d-flex justify-content-center">


        <div class="col-md-5">
            <div class="card shadow-lg p-4 custom-card">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4 text-success fw-bold">Modifica profilo</h2>

                    <!-- Messaggi di Feedback (Successo o Errore) -->
                    <div v-if="feedbackMessage" :class="['alert', isError ? 'alert-danger' : 'alert-success']"
                        role="alert">
                        {{ feedbackMessage }}
                    </div>

                    <!-- 6. Usa @submit.prevent per chiamare la funzione corretta -->
                    <form @submit.prevent="handleUpdateUser">

                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <!-- Inizializzazione corretta tramite v-model e ref -->
                            <input v-model="form.name" type="text" class="form-control" autocomplete="name" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <!-- Inizializzazione corretta tramite v-model e ref -->
                            <input v-model="form.email" type="email" class="form-control" autocomplete="email" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Biography</label>
                            <!-- Inizializzazione corretta tramite v-model e ref -->
                            <textarea v-model="form.biography" type="text" class="form-control" ></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nuova Password (Lascia vuoto per non cambiare)</label>
                            <input v-model="form.password" type="password" class="form-control"
                                autocomplete="new-password" />
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Conferma Nuova Password</label>
                            <!-- Ho aggiunto il binding al modello form.password_confirmation -->
                            <input v-model="form.password_confirmation" type="password" class="form-control"
                                autocomplete="new-password" />
                        </div>

                        <div class="mb-4 d-flex justify-content-between">
                            <!-- 7. Il pulsante Save deve essere di tipo 'submit' -->
                            <button type="submit" class="btn btn-success btn-lg"> Salva Modifiche </button>
                            <!-- 8. Router link è corretto -->
                            <router-link :to="{ name: 'profilo' }" class="btn btn-outline-secondary btn-lg"> Annulla
                            </router-link>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
/* Il wrapper è stato corretto per centrare correttamente il contenuto */
.access-page-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f0f4f8, #e0e7ed);
    /* Sfondo leggero e sfumato */
    display: flex;
    align-items: center;
    justify-content: center;
}

.custom-card {
    border-radius: 15px;
    border: none;
    transition: transform 0.3s ease-in-out;
}

.custom-card:hover {
    transform: translateY(-5px);
}

.form-control {
    border-radius: 8px;
    padding: 10px 15px;
}

.alert-danger {
    border-radius: 10px;
    border: 1px solid #dc3545;
}
</style>
