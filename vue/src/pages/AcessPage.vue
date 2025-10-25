<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/authStore';
import 'bootstrap/dist/css/bootstrap.min.css';

const authStore = useAuthStore();
const router = useRouter(); // Non usato, ma lo lascio

// Modello dati per la REGISTRAZIONE
const form = ref({
    email: '',
    password: '',
    password_confirmation: '', // Aggiunto per soddisfare Laravel
    name: '',
});

// Modello dati per il LOGIN
const formLogin = ref({
    email: '',
    password: '',
});

const handleLoginSubmit = () => {
    authStore.error = null;
    authStore.handleLogin(formLogin.value);
};

const handleRegisterSubmit = () => {
    // Pulisci l'errore prima di un nuovo tentativo
    authStore.error = null;
    // La password confirmation è ora inclusa nel ref 'form'
    authStore.handleRegister(form.value);
};
</script>


<template>
    <div class="access-page-wrapper">
        <div class="container-fluid py-5">
            <h1 class="text-center mb-4 app-title">Benvenuto su VueGram</h1>
            <div class="row justify-content-center">

                <!-- LOGIN CARD (Colonna Sinistra) -->
                <div class="col-md-5 mb-5 mb-md-0">
                    <div v-if="error">
                        <p>{{ error.value }}</p>
                    </div>
                    <div class="card shadow-lg p-4 custom-card">
                        <div class="card-body">
                            <h2 class="card-title text-center mb-4 text-primary fw-bold">Accedi</h2>

                            <form @submit.prevent="handleLoginSubmit">

                                <div class="mb-3">
                                    <label for="email-login" class="form-label">Email</label>
                                    <input v-model="formLogin.email" type="email" class="form-control" id="email-login"
                                        required autocomplete="email" />
                                </div>

                                <div class="mb-4">
                                    <label for="password-login" class="form-label">Password</label>
                                    <input v-model="formLogin.password" type="password" class="form-control"
                                        id="password-login" required autocomplete="current-password" />
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg"
                                        :disabled="authStore.isLoading">
                                        <span v-if="authStore.isLoading" class="spinner-border spinner-border-sm"
                                            role="status" aria-hidden="true"></span>
                                        {{ authStore.isLoading ? 'Accesso...' : 'Login' }}
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <p class="text-center mb-5">Oppure</p>

                <!-- REGISTRAZIONE CARD (Colonna Destra) -->
                <div class="col-md-5">
                    <div class="card shadow-lg p-4 custom-card">
                        <div class="card-body">
                            <h2 class="card-title text-center mb-4 text-success fw-bold">Registrati</h2>

                            <form @submit.prevent="handleRegisterSubmit">

                                <div class="mb-3">
                                    <label class="form-label">Nome</label>
                                    <input v-model="form.name" type="text" class="form-control" required
                                        autocomplete="name" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input v-model="form.email" type="email" class="form-control" required
                                        autocomplete="email" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input v-model="form.password" type="password" class="form-control" required
                                        autocomplete="new-password" />
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Conferma Password</label>
                                    <!-- Ho aggiunto il binding al modello form.password_confirmation -->
                                    <input v-model="form.password_confirmation" type="password" class="form-control"
                                        required autocomplete="new-password" />
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg"
                                        :disabled="authStore.isLoading">
                                        <span v-if="authStore.isLoading" class="spinner-border spinner-border-sm"
                                            role="status" aria-hidden="true"></span>
                                        {{ authStore.isLoading ? 'Registrazione...' : 'Registrati' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ALERT ERRORE (Centrato in fondo, visibile per entrambi i moduli) -->
            <div class="row justify-content-center mt-4">
                <div class="col-md-10">
                    <div v-if="authStore.error" class="alert alert-danger text-center mt-3 shadow" role="alert">
                        <strong>Errore:</strong> {{ authStore.error }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<style scoped>
.access-page-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f0f4f8, #e0e7ed);
    /* Sfondo leggero e sfumato */
    display: flex;
    align-items: center;
    justify-content: center;
}

.app-title {
    font-weight: 700;
    color: #34495e;
    letter-spacing: 1px;
    font-size: 2.5rem;
}

.custom-card {
    border-radius: 15px;
    border: none;
    transition: transform 0.3s ease-in-out;
}

.custom-card:hover {
    transform: translateY(-5px);
}

/* Colori personalizzati per un look più moderno di Bootstrap standard */
.text-primary {
    color: #007bff !important;
}

.text-success {
    color: #28a745 !important;
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

/* Migliora l'aspetto dei campi di input */
.form-control {
    border-radius: 8px;
    padding: 10px 15px;
}

.alert-danger {
    border-radius: 10px;
    border: 1px solid #dc3545;
}
</style>
