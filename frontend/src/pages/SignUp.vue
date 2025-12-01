<template>
  <GuestLayout>
    <h2 class="mt-10 text-center text-2xl font-bold tracking-tight text-black">
      Create new Account
    </h2>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <form class="space-y-6" @submit.prevent="submit">

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">
            Full name
          </label>
          <div class="mt-2">
            <input
              type="text"
              v-model="data.name"
              id="name"
              required
              class="block w-full rounded-md bg-white px-3 py-1.5 
                     text-base text-black border border-gray-300 
                     focus:border-indigo-500 focus:ring-indigo-500
                     sm:text-sm"
            />
          </div>
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">
            Email address
          </label>
          <div class="mt-2">
            <input
              type="email"
              v-model="data.email"
              id="email"
              autocomplete="email"
              required
              class="block w-full rounded-md bg-white px-3 py-1.5 
                     text-base text-black border border-gray-300
                     focus:border-indigo-500 focus:ring-indigo-500
                     sm:text-sm"
            />
          </div>
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">
            Password
          </label>
          <div class="mt-2">
            <input
              type="password"
              v-model="data.password"
              id="password"
              required
              class="block w-full rounded-md bg-white px-3 py-1.5 
                     text-base text-black border border-gray-300
                     focus:border-indigo-500 focus:ring-indigo-500
                     sm:text-sm"
            />
          </div>
        </div>

        <div>
          <label for="passwordConfirmation" class="block text-sm font-medium text-gray-700">
            Repeat Password
          </label>
          <div class="mt-2">
            <input
              type="password"
              v-model="data.password_confirmation"
              id="passwordConfirmation"
              required
              class="block w-full rounded-md bg-white px-3 py-1.5 
                     text-base text-black border border-gray-300
                     focus:border-indigo-500 focus:ring-indigo-500
                     sm:text-sm"
            />
          </div>
        </div>

        <div>
          <button
            type="submit"
            class="flex w-full justify-center rounded-md bg-indigo-500 
                   px-3 py-1.5 text-sm font-semibold text-white 
                   hover:bg-indigo-400 focus:outline-none 
                   focus:ring-2 focus:ring-indigo-500"
          >
            Create an account
          </button>
        </div>
      </form>

      <p class="mt-10 text-center text-sm text-gray-600">
        Already have an account?
        <RouterLink
          :to="{ name: 'Login' }"
          class="font-semibold text-indigo-600 hover:text-indigo-500"
        >
          login from here
        </RouterLink>
      </p>
    </div>
  </GuestLayout>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import GuestLayout from '../components/GuestLayout.vue';
import { ref } from 'vue';
import axiosClient from '../axios';

const data = ref({
  name: "",
  email: "",
  password: "",
  password_confirmation: ""
});

function submit() {
  axiosClient.get('/sanctum/csrf-cookie').then(() => {
      axiosClient.post("/register", data.value, { withCredentials: true });
  });
}
</script>
