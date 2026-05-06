<template>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Hello from Vue 3!</h5>
            <p class="card-text">Count is: {{ count }}</p>
            <button @click="count++" class="btn btn-primary">Click Me</button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
const count = ref(0);
</script>
