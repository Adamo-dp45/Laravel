<script setup>
import { onMounted } from 'vue'
import { useFetch } from './composable/useFetch'
import Message from './Message.vue'

onMounted(() => {
    // loadMessage, route.params.id
    useFetch('/api/conversations/' + conversationId)
    // Pour le formulaire on envoi en post en lui passant le userId
    // On peut mettre un loader absolute sur le formulaire, style relative là dessus
})
</script>

<template>
    <div class="card">
        <div class="card-header">Adamo</div>
        <div class="card-body">
            Mes messages
            <Message :message="message" :user="user" v-for="message in messages" :key="message.id"></Message>
        </div>
    </div>
</template>