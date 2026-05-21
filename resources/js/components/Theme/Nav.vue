<script setup>
import { Link } from '@inertiajs/vue3'
import { onMounted } from 'vue'

const props = defineProps({
    csrfToken: String,
    flash: Array,
    page: Array | Object,
})

onMounted(() => {
    console.log('Component Nav onMounted hook called')
})
</script>
<template>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">

        <hr class="mt-0">

        <h6 style="color: white;"></h6>
        <!-- app menu -->
        <span>
            <Link href="/articles" class="nav-link ps-4 px-2"><i data-feather="columns"></i> Articles</Link>
            <Link href="/tags" class="nav-link ps-4 px-2"><i data-feather="tag"></i> Tags</Link>
            <Link href="/users" class="nav-link ps-4 px-2"><i data-feather="folder"></i> Users</Link>
        </span>

    </div>
</template>
