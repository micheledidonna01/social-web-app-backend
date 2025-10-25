import { defineStore } from "pinia";
import { ref } from "vue";
import { useAuthStore } from "./authStore";

export const useUserStore = defineStore('user', () => {

    const user = ref([]);
    const userProfile = ref([]);
    const userPosts = ref([]);
    const isLoading = ref(false);
    const error = ref(null);

    const getUser = async () => {
        const authStore = useAuthStore();
        isLoading.value = true;
        error.value = null;

        try {
            const response = await fetch('http://127.0.0.1:8000/api/user', {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${authStore.token}`
                }
            });
            // Oppure
            // const response = await fetch('http://127.0.0.1:8000/api/user', {
            //     method: 'GET',
            //     headers: authStore.getAuthHeaders()
            // });

            if (response.status === 401) {
                // Token non valido, pulisci e reindirizza al login
                localStorage.removeItem('access_token');
                localStorage.removeItem('user');
                router.push({ name: 'acess' });
                return null;
            }
            if (!response.ok) throw new Error('Errore nel recupero degli utenti');

            user.value = await response.json();
            isLoading.value = false;
            return user.value;

        } catch (error) {
            console.error('Errore durante il fetch degli utenti:', error);
            // Opzionale: gestire lo stato di errore
        }
    }

    const getUserProfile = async (id) => {
        isLoading.value = true;
        error.value = null;
        try {
            const response = await fetch(`http://127.0.0.1:8000/api/users/${id}`);
            if (!response.ok) throw new Error('Errore nel recupero dell\'utente');
            const data = await response.json();
            userProfile.value = data;
            isLoading.value = false;
            return data;
        } catch (error) {
            console.error('Errore durante il fetch dell\'utente:', error);
            // Opzionale: gestire lo stato di errore
            return null;
        }
    }

    const getUserPosts = async(id) => {
        try{
            const response = await fetch(`http://127.0.0.1:8000/api/users/${id}/posts`);
            if(!response.ok) throw new Error('Errore nel recupero dei post');
            const data = await response.json();
            userPosts.value = data;
            return data;
        }catch(error){
            console.error('Errore durante il fetch dei post:', error);
            return null;
        }
    }

    return {
        user,
        isLoading,
        error,
        getUser,
        userProfile,
        getUserProfile,
        userPosts,
        getUserPosts
    }
})

// export const useUserStore = defineStore('user', {



//     actions: {

//         async getUser(getAuthHeaders) {
//             if (this.hasLoaded) return;

//             this.isLoading = true;
//             this.error = null;
//             try {
//                 const response = await fetch('http://127.0.0.1:8000/api/user', {
//                     method: 'GET',
//                     headers: getAuthHeaders()
//                 });

//                 if (response.status === 401) {
//                     // Token non valido, pulisci e reindirizza al login
//                     localStorage.removeItem('access_token');
//                     localStorage.removeItem('user');
//                     router.push({ name: 'acess' });
//                     return null;
//                 }

//                 if (!response.ok) throw new Error('Errore nel recupero dell\'utente');

//                 const data = await response.json();
//                 this.user = data;
//                 this.isLoading = false;
//                 this.hasLoaded = true;
//                 return data;
//             } catch (error) {
//                 this.error = error;
//                 this.isLoading = false;
//                 console.error('Error fetching user:', error);
//             } finally {
//                 this.isLoading = false;
//             }
//         },


//     }
// })

