import { createRouter, createWebHistory } from "vue-router";
import AcessPage from "@/pages/AcessPage.vue";
import DefaultLayout from "@/layouts/DefaultLayout.vue";
import HomePage from "@/pages/HomePage.vue";
import ProfilePage from "../pages/ProfilePage.vue";
import SettingsPage from "../components/Settings.vue";
import UpdateProfilePage from "../pages/UpdateProfilePage.vue";
import SearchProfilePage from "../pages/SearchProfilePage.vue";
import AccountsPage from "../pages/AccountsPage.vue";
import UploadBioToPost from "../pages/UploadBioToPost.vue";
import CreatePostPage from "../pages/CreatePostPage.vue";
import PostDetail from "../pages/PostDetail.vue";
const routes = [
    {
        path: '/',
        name: 'acess',
        component: AcessPage
    },
    {
        path: '/homepage',
        component: DefaultLayout,
        children: [
            {   
                path: '',
                component: HomePage,
                name: 'homepage'
            },
            {
                path: '/profile',
                component: ProfilePage,
                name: 'profilo'
            },
            {
                path: '/settings',
                component: SettingsPage,
                name: 'impostazioni'
            },
            {
                path: '/users/:id',
                component: AccountsPage,
                name: 'profilo-utente'
            }
        ]
    },
    {
        path: '/settings-profile',
        component: UpdateProfilePage,
        name: 'impostazioni-profilo'
    },
    {
        path: '/search',
        component: SearchProfilePage,
        name: 'ricerca-profilo'
    },
    {
        path: '/create-post',
        component: CreatePostPage,
        name: 'crea-post'
    },
    {
        path: '/post/:id',
        component: PostDetail,
        name: 'post-view'
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    // 1. Controlla se l'utente sta cercando di accedere a una rotta protetta
    const isAuthenticated = !!localStorage.getItem('access_token');

    if (to.name !== 'acess' && !isAuthenticated) {
        // Se la rotta NON è 'acess' e NON è autenticato, reindirizza alla pagina di accesso.
        next({ name: 'acess' });
    } else if (to.name === 'acess' && isAuthenticated) {
        // Se è già autenticato e cerca di accedere alla pagina di accesso, reindirizza alla homepage.
        next({ name: 'homepage' });
    } else {
        // Altrimenti, permetti la navigazione.
        next();
    }
});

export default router;