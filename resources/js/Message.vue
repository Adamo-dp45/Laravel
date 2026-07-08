<script setup>
defineProps({
    message: Object,
    user: int
})
/*
    - Pour la cadre des messages on met du css hauteur maximal et le scroll doit rester en bas par défaut, quand on scroll vers le haut les anciens messages s'affichent
*/
</script>

<template>
    <div class="row">
        <div class="col-md-10">
            <p></p>
        </div>
    </div>
</template>