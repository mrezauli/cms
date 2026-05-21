<script setup>
import Layout from '@/components/Layout.vue'
import { Link } from '@inertiajs/vue3'
import { onMounted, onUnmounted, ref } from 'vue'
import moment from 'moment'

const props = defineProps({
    csrfToken: String,
    user: Array|Object,
})

function formatDate(date) {
    return moment(date).format("YYYY-MM-DD")
}

function confirm(){
    return window.confirm("Are you sure?");
}

onMounted(() => {
    console.log('Component categories/add onMounted hook called')
})
</script>

<template>
    <Layout>        <h2 class="mt-3 mb-3">{{user.email}}</h2>

        <div class="table-responsive">
            <table class="table">
                <tbody>                        <tr>
                            <th class="align-middle">Email</th>                            <td class="align-middle">{{user.email}}</td>
                        </tr>                    <tr>
                        <th class="align-middle">Id</th>
                        <td class="align-middle">                            {{user.id}}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Created</th>
                        <td class="align-middle">                            {{ formatDate(user.created) }}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Modified</th>
                        <td class="align-middle">                            {{ formatDate(user.modified) }}
                        </td>
                    </tr>                </tbody>
        </table>        </div>

    </Layout>
</template>

