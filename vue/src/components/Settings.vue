<script setup>
    import { defineProps, defineEmits } from 'vue';
    import 'bootstrap/dist/css/bootstrap.min.css';
    //definisco le props
    const props = defineProps({
        isOpen: {
            type: Boolean,
            required: true,
        },
        title: {
            type: String,
            default: 'Impostazioni',
        }
    });

    //definisco l'emit
    const emit = defineEmits(['close']);

    const closeCanvas = () => {
        emit('close');
    }
</script>


<template>
    <div name="slide">
        <!-- v-if usa la prop 'isOpen' per mostrare/nascondere il componente -->
        <div v-if="props.isOpen" class="offcanvas-backdrop" @click.self="closeCanvas">

            <div class="offcanvas-panel">

                <div class="offcanvas-header-custom">
                    <!-- Usiamo la prop 'title' per il titolo -->
                    <h5 class="offcanvas-title">{{ props.title }}</h5>
                    <button type="button" class="btn-close" @click="closeCanvas" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body p-3">
                    <!-- <slot> è dove va il contenuto personalizzato passato dal genitore -->
                    <slot class="offcanvas-content p-3"></slot>
      
                </div>
            </div>
        </div>
    </div>
</template>
