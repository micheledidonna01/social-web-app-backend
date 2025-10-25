<script setup>
import { defineProps, defineEmits, ref, onMounted } from 'vue';
import 'bootstrap/dist/css/bootstrap.min.css';
import { useUserStore } from '../stores/userStore';


const userStore = useUserStore();

//definisco le props
const props = defineProps({
    isOpen: {
        type: Boolean,
        required: true,
    },
    title: {
        type: String,
        default: 'Carica Immagine',
    }
});
//definisco l'emit
const emit = defineEmits(['close', 'getAuthHeaders']);



const closeModal = () => {
    emit('close');
}

const getAuthHeaders = () => {
    emit('getAuthHeaders');
}

const image = ref(null);

const handleImage = (event) => {
    image.value = event.target.files[0];

    changeImage(event);
}

const changeImage = async (event) => {
    // ✅ IMPEDE IL REFRESH DELLA PAGINA dovuto al submit del form
    event.preventDefault();

    if (image.value === null) {
        console.warn("Nessun file selezionato.");
        return;
    }

    // 1. ✅ Crea un oggetto FormData per l'upload di file
    const formData = new FormData();
    // 2. ✅ Aggiunge il file con la chiave 'avatar' (deve corrispondere alla validazione di Laravel)
    formData.append('avatar', image.value);

    try {
        const token = localStorage.getItem('access_token');

        const promise = await fetch(`http://127.0.0.1:8000/api/upload-image/`, {
            method: 'POST', // Il backend si aspetta POST
            headers: {
                // 3. ✅ Rimuovi 'Content-Type': 'application/json'. Il browser lo imposterà 
                //    automaticamente su 'multipart/form-data' quando invii FormData.
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: formData // 4. ✅ Invia l'oggetto FormData, non JSON
        });

        if (!promise.ok) {
            const errorData = await promise.json();
            console.error("Errore di caricamento (Backend):", errorData);
            return;
        }

        const data = await promise.json();
        console.log("Caricamento immagine completato:", data);

        // L'upload ha avuto successo. Chiudi il modale e notifica il componente padre
        closeModal();

        // Puoi emettere un evento per dire al componente genitore di aggiornare i dati utente.
        // Esempio: emit('imageUploaded');

        return data;

    } catch (error) {
        console.error("Errore di rete/fetch:", error);
        return null;
    }
}

const removeImage = async(event) => {
    // ✅ IMPEDE IL REFRESH DELLA PAGINA dovuto al submit del form
    event.preventDefault();


    try {
        const token = localStorage.getItem('access_token');

        const promise = await fetch(`http://127.0.0.1:8000/api/delete-image/`, {
            method: 'DELETE', // Il backend si aspetta POST
            headers: {
                'Authorization': `Bearer ${token}`
            },
        });

        if (!promise.ok) {
            const errorData = await promise.json();
            console.error("Errore di caricamento (Backend):", errorData);
            return;
        }

        const data = await promise.json();
        console.log("Eliminazione immagine completato:", data);

        // L'upload ha avuto successo. Chiudi il modale e notifica il componente padre
        closeModal();

        return data;

    } catch (error) {
        console.error("Errore di rete/fetch:", error);
        return null;
    }
}
</script>


<template>

    <div v-if="props.isOpen" class="bg-dark position-fixed top-0 bottom-0 start-0 end-0 d-flex align-items-center modal">
        <button @click="closeModal" class="btn btn-close position-absolute top-0 end-0 m-3"></button>
        <div class="container ">

            <ul class="list-group list-group-flush bg-white rounded">
                <div class="list-group-item list-group-item-action">
                        <label for="image">Modifica Immagine di profilo </label>
                        <input type="file" class="d-none" id="image" name="image" @change="handleImage"
                            accept="image/*">

                </div>
            
                <button v-if="userStore.user.avatar === null" class="list-group-item list-group-item-action" @click="removeImage" disabled>
                    Rimuovi Immagine di profilo
                </button>

                <button v-else class="list-group-item list-group-item-action" @click="removeImage">
                    Rimuovi Immagine di profilo
                </button>


            </ul>
        </div>
    </div>





</template>

<style scoped>
    .modal{
        z-index: 9999;
        
    }
</style>