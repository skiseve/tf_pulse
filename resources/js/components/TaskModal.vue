<template>
  <div class="p-3">
    <button type="button" class="btn btn-success" @click="showModal = true">
      <i class="bi bi-plus-circle"></i> Add New Task
    </button>

    <div v-if="showModal" class="modal fade show d-block" style="background: rgba(0,0,0,0.5)">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">New Task</h5>
            <button type="button" class="btn-close" @click="showModal = false"></button>
          </div>
          <div class="modal-body">
            <input type="text" class="form-control" placeholder="What needs to be done?">
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" @click="showModal = false">Save Task</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
const showModal = ref(false);
</script>

<!-- <template>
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
</script> -->
