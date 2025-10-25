import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useImageStore = defineStore('image', () => {
    const images = ref([]);
    const isLoading = ref(false);
    

    const fetchImages = async () => {
        isLoading.value = true;
        try {
            const response = await fetch('http://127.0.0.1:8000/api/images');
            if (!response.ok) throw new Error('Errore nel recupero delle immagini');

            images.value = await response.json();

        } catch (error) {
            console.error('Errore durante il fetch delle immagini:', error);
            // Opzionale: gestire lo stato di errore
        } finally{
            isLoading.value = false;
        }
    };


    return { images, fetchImages, isLoading };
});