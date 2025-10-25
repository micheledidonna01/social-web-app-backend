<script setup>
import { computed, onMounted, ref } from 'vue';
import { useUserStore } from '../stores/userStore';
import router from '../routes';

const userStore = useUserStore();
const inputRef = ref('');
const users = ref([]);

const getUsers = async() => {
    try{
        const promise = await fetch(`http://127.0.0.1:8000/api/users`);

        if(!promise.ok) throw new Error('Errore nel recupero degli utenti');

        users.value = await promise.json();

        return users.value;

    }catch(error){
        console.error(error);
        return null;
    }
}

const searchUsers = computed(() => {
    if(inputRef.value.trim() !== ''){
        const filteredUsers = users.value.filter(user => user.name.toLowerCase().includes(inputRef.value.toLowerCase()));
        return filteredUsers;
    }
});

onMounted(() => {
    getUsers();
})

</script>


<template>
    <router-link to="/homepage">
        <i class="bi bi-box-arrow-left text-dark fs-3 p-3"></i>
    </router-link>
    <div class="fullscreen ">
        <input type="text" class="w-100 vh-25 form-control" v-model="inputRef">
    </div>

    <div v-if="inputRef.trim() === '' " class="list-group h-100 d-flex justify-content-center align-items-center">

    </div>

    <div v-else-if="searchUsers.length === 0" class="list-group h-100 d-flex justify-content-center align-items-center">
        <div class="my-5">Nessun profilo trovato</div>
    </div>

    <div v-else class="list-group h-100">
        <router-link :to="`/users/${user.id}`" v-for="user in searchUsers" class="list-group-item" :key="user.id">
            <div class=" d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-person-circle fs-4"></i>
                </div>
                <div class="d-flex justify-content- flex-wrap">
                    <span>{{ user.name }}</span>
                </div>
            </div>
        </router-link>
    </div>


</template>