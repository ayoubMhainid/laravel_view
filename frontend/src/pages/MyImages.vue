<template>
    <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold tracking-tight text-white">My images</h1>
      </div>
    </header>
    <main>
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
            <div v-for="image in images" :key="image.id" class="group relative">
          <img :src="image.url" :alt="image.name" class="aspect-square w-full rounded-md bg-gray-400 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
        </div></div>
                   
      </div>
    </main>
</template>

<script setup>
const images = [
    {id: 1 ,name: 'test', url : 'http://localhost'},
    {id: 2 ,name: 'test', url : 'http://localhost'},
    {id: 3 ,name: 'test', url : 'http://localhost'}
]
</script>