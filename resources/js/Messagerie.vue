<script setup>
import { useFetch } from './composable/useFetch'
/*
    - Vue router en mode 'history' pour les liens 'app.js'
*/
const {data, state} = useFetch('http://localhost:8000/api/conversations', {
    headers: {
        '': '',
        '': ''
    }
})
</script>

<template>
    <div class="container my-4">
        <div class="row">
            <div class="col-md-3">
                <template v-for="conversation in data">
                    router-link :to={name: 'conversations', params: conversation.id}
                </template>
            </div>
            <div class="col-md-8">
                router-view : Permet de charger le composant Message  
            </div>
        </div>
    </div>
</template>