<script setup>
import Layout from '@/components/Layout.vue'
import { Link } from '@inertiajs/vue3'
import { onMounted, onUnmounted, ref } from 'vue'
import moment from 'moment'

const props = defineProps({
    csrfToken: String,
    tag: Array|Object,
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
    <Layout>        <h2 class="mt-3 mb-3">{{tag.title}}</h2>

        <div class="table-responsive">
            <table class="table">
                <tbody>                        <tr>
                            <th class="align-middle">Title</th>                            <td class="align-middle">{{tag.title}}</td>
                        </tr>                    <tr>
                        <th class="align-middle">Id</th>
                        <td class="align-middle">                            {{tag.id}}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Created</th>
                        <td class="align-middle">                            {{ formatDate(tag.created) }}
                        </td>
                    </tr>                    <tr>
                        <th class="align-middle">Modified</th>
                        <td class="align-middle">                            {{ formatDate(tag.modified) }}
                        </td>
                    </tr>                </tbody>
        </table>            <div class="related mt-5 mb-5">
                <h4>Articles</h4>
                <span v-if="tag.articles && tag.articles.length != 0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>                                    <th class="align-middle">Id</th>                                    <th class="align-middle">User Id</th>                                    <th class="align-middle">Title</th>                                    <th class="align-middle">Slug</th>                                    <th class="align-middle">Body</th>                                    <th class="align-middle">Published</th>                                    <th class="align-middle">Created</th>                                    <th class="align-middle">Modified</th>                                <th class="actions align-middle"><div class="d-flex justify-content-end">Actions</div></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="articles in tag.articles">                                    <td class="align-middle">{{articles.id}}</td>                                    <td class="align-middle">{{articles.user_id}}</td>                                    <td class="align-middle">{{articles.title}}</td>                                    <td class="align-middle">{{articles.slug}}</td>                                    <td class="align-middle">{{articles.body}}</td>                                    <td class="align-middle">{{articles.published}}</td>                                    <td class="align-middle">{{articles.created}}</td>                                    <td class="align-middle">{{articles.modified}}</td>                                <td class="actions align-middle">
                                    <div class="d-flex justify-content-end">
                                        <Link class="btn btn-sm btn-outline-info ms-1" as="button" :href="'/articles/view/' + articles.id">View</Link>
                                        <Link class="btn btn-sm btn-outline-warning ms-1" as="button" :href="'/articles/edit/' + articles.id">Edit</Link>
                                        <Link class="btn btn-sm btn-outline-danger ms-1" as="button" method="delete" :headers="{'X-CSRF-Token': props.csrfToken}" :onBefore="() => confirm()"  :href="'/articles/delete/' + articles.id">Delete</Link>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </span>
                <span v-else>No results found</span>
            </div>        </div>

    </Layout>
</template>

