import { defineStore } from "pinia";
import { ref } from "vue";


export const usePostStore = defineStore('post', () =>{


    const posts = ref([]);
    const isLoading = ref(false);
    const error = ref(null);
    const images = ref([]);

    const fetchPosts = async () => {


        isLoading.value = true;
        error.value = null;

        try {
            const response = await fetch('http://localhost:8000/api/posts');

            if (!response.ok) {
                throw new Error('Failed to fetch posts');
            }

            const data = await response.json();
            posts.value = data;
            isLoading.value = false;
        } catch (e) {
            error.value = e;
            isLoading.value = false;
            console.error('Error fetching posts:', e);
        } finally {
            isLoading.value = false;
            error.value = null;
        }
    };

    const  createPost = async(postData, getAuthHeaders) =>{
        try {
            const headers = getAuthHeaders('aplication/json');

            const response = await fetch('http://localhost:8000/api/posts', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify(postData)
            });

            if (!response.ok) {
                const error = await response.json();
                throw new Error(error.message || 'Failed to create post');
            }

            const data = await response.json();

            return data;

        } catch (error) {
            console.error('Error creating post:', error);
            throw error;
        }
    }

    const uploadImage = async (file, postId) => {
        try {

            const headers = getAuthHeaders();
            delete headers['Content-Type'];

            const formData = new FormData();
            formData.append('image_path', file);
            formData.append('post_id', postId);

            const response = await fetch(`http://localhost:8000/api/images`, {
                method: 'POST',
                headers: headers,
                body: formData
            });

            if (!response.ok) {
                const error = await response.json();
                throw new Error(error.message || 'Failed to upload image');
            }

            const data = await response.json();

            return data;

        } catch (error) {
            console.error('Error uploading image:', error);
            return null;
        } finally {
            isLoading.value = false;
            error.value = null;
        }
    };

    const getImagesOfPost = async (id) => {

        try {
            const response = await fetch(`http://127.0.0.1:8000/api/posts/${id}/images`);

            if (!response.ok) throw new Error('Failed to fetch images');

            const data = await response.json();
            images.value = data;
            console.log(data);
            return data;
        } catch (error) {
            console.error('Error fetching images:', error);
            return null;
        }
    };

    return { posts, createPost, uploadImage, fetchPosts, getImagesOfPost };
});