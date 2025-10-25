import { defineStore } from "pinia";
import { ref, computed } from "vue"; // Importiamo 'ref' e 'computed' da Vue
import router from "../routes"; // Assumiamo che il percorso sia corretto

export const useAuthStore = defineStore('auth', () => {
    // --- STATO REATTIVO (Sostituisce 'state') ---

    // Stato dell'utente letto da localStorage
    const user = ref(JSON.parse(localStorage.getItem('userData')) || null);
    // Token di accesso letto da localStorage
    const token = ref(localStorage.getItem('access_token') || null);

    // Variabili di controllo dell'UI
    const error = ref(null);
    const isLoading = ref(false);

    // --- GETTERS (Sostituisce 'getters') ---

    const isAuthenticated = computed(() => !!token.value);
    const userName = computed(() => (user.value ? user.value.name : 'Ospite'));

    // --- AZIONI (Sostituisce 'actions') ---

    const saveAuthData = (newToken, newUser) => {
        token.value = newToken;
        user.value = newUser;
        localStorage.setItem('access_token', newToken);
        localStorage.setItem('userData', JSON.stringify(newUser));
        // Nota: Le API headers non sono gestite qui, dovrai includere il token manualmente
        // in ogni fetch o usando un wrapper di fetch/axios configurato globalmente.
    };

    const logout = () => {
        localStorage.removeItem('access_token');
        localStorage.removeItem('userData');
        user.value = null;
        token.value = null; // Azzera lo stato locale
        router.push('/');
    };

    // Funzione helper per gestire la logica comune di fetch e gestione errori
    const handleAuthRequest = async (url, form) => {
        error.value = null;
        isLoading.value = true;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(form)
            });

            if (!response.ok) {
                // Gestione degli errori di validazione o di server
                error.value = await response.json();
                console.error("Errore server/validazione:", error.value);
                return null; // Ritorna null per indicare il fallimento
            }

            const data = await response.json();
            return data; // Ritorna i dati in caso di successo

        } catch (e) {
            console.error("Errore di rete o inatteso:", e);
            error.value = 'Si è verificato un errore di rete inatteso.';
            return null; // Ritorna null in caso di eccezione
        } finally {
            isLoading.value = false;
        }
    };

    const handleLogin = async (formLogin) => {
        const data = await handleAuthRequest('http://127.0.0.1:8000/api/login', formLogin);

        if (data) {
            // Successo: salva i dati e naviga
            saveAuthData(data.access_token, data.user);
            router.push({ name: 'homepage' });
        }
    };

    const handleRegister = async (form) => {
        const data = await handleAuthRequest('http://127.0.0.1:8000/api/register', form);

        if (data) {
            // Successo: salva i dati e naviga
            console.log('Registrazione completata:', data);
            saveAuthData(data.access_token, data.user);
            router.push({ name: 'homepage' });
        }
    };


    // --- RETURN FINALE ---
    // Tutto ciò che deve essere accessibile da altri componenti/store
    return {
        user,
        token,
        error,
        isLoading,
        isAuthenticated, // getter
        userName,        // getter
        saveAuthData,    // action
        logout,          // action
        handleLogin,     // action
        handleRegister   // action
    };
});