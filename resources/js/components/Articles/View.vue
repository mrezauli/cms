<script setup>
import Layout from '@/components/Layout.vue'
import { Link } from '@inertiajs/vue3'
import { onMounted, onUnmounted, ref } from 'vue'
import moment from 'moment'

const props = defineProps({
    csrfToken: String,
    article: Array|Object,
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
    <Layout>        <h2 class="mt-3 mb-3">{{article.title}}</h2>

        <div class="table-responsive">
            <table class="table">
                <tbody>                        <tr>
                            <th class="align-middle">Title</th>                            <td class="align-middle">{{article.title}}</td>
                        </tr>                        <tr>
                            <th class="align-middle">Slug</th>                            <td class="align-middle">{{article.slug}}</td>
                        </tr>                    <tr>
                        <th class="align-middle">Id</th>
                        <td class="align-middle">                            {{article.id}}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">User Id</th>
                        <td class="align-middle">                            {{article.user_id}}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Created</th>
                        <td class="align-middle">                            {{ formatDate(article.created) }}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Modified</th>
                        <td class="align-middle">                            {{ formatDate(article.modified) }}
                        </td>
                    </tr>                </tbody>
        </table>                <div class="text">
                    <strong>Body</strong>
                    <blockquote>                        <span v-html="article.body"></span>
                    </blockquote>
                </div>        </div>

    </Layout>
</template>

