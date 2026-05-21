<script setup>
    import { Link } from '@inertiajs/vue3'
    import Layout from '@/components/Layout.vue'
    import { onMounted, onUnmounted, ref } from 'vue'
    import moment from 'moment'

    const props = defineProps({
        csrfToken: String,
        flash: Array|Object,
    articles: Array|Object,
        sort: String,
        direction: String,
        links: Array|Object,
    })

    const direction = ref(0)

    const defaultClass = Object ({
        id: '',
        name: '',
    })

    function confirm(){
        return window.confirm("Are you sure?");
    }

    function formatDate(date) {
        return moment(date).format("YYYY-MM-DD")
    }

    function sortDirection(p) {
        let direction = 'asc';
        if (p === props.sort) {
            if (props.direction === 'desc') {
                direction = 'asc';
            } else {
                direction = 'desc';
            }
        }

        return direction;
    }

    onMounted(() => {
        console.log('Component articles/index onMounted hook called')
        feather.replace({ 'aria-hidden': 'true' })
    })

</script>

<template>
    <Layout>            

        <div onclick="this.classList.add('d-none')" :class="[(props.flash['element'] === undefined) ? 'd-none' : 'mt-4','alert', props.flash['element']]">
            {{ props.flash['message'] }}
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mt-3 mb-3">Articles</h2>
            <div>                    <Link as="button" href="/articles/add" class="btn btn-outline-primary">Add Article</Link>            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.id" :data="{ sort: 'id', direction: sortDirection('id') }">
                            Id
                            <span v-if="props.sort === 'id'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.user_id" :data="{ sort: 'user_id', direction: sortDirection('user_id') }">
                            User_id
                            <span v-if="props.sort === 'user_id'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.title" :data="{ sort: 'title', direction: sortDirection('title') }">
                            Title
                            <span v-if="props.sort === 'title'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.slug" :data="{ sort: 'slug', direction: sortDirection('slug') }">
                            Slug
                            <span v-if="props.sort === 'slug'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.body" :data="{ sort: 'body', direction: sortDirection('body') }">
                            Body
                            <span v-if="props.sort === 'body'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.published" :data="{ sort: 'published', direction: sortDirection('published') }">
                            Published
                            <span v-if="props.sort === 'published'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.created" :data="{ sort: 'created', direction: sortDirection('created') }">
                            Created
                            <span v-if="props.sort === 'created'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/articles/index" :class="defaultClass.modified" :data="{ sort: 'modified', direction: sortDirection('modified') }">
                            Modified
                            <span v-if="props.sort === 'modified'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>
<th class="actions"><div class="d-flex justify-content-end">Actions</div></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="article in articles">
                                <td class="align-middle">{{article.id}}</td>
                                <td class="align-middle">{{article.user_id}}</td>
                                <td class="align-middle">
                                    {{article.title}}
                                </td>
                                <td class="align-middle">
                                    {{article.slug}}
                                </td>
                                <td class="align-middle">
                                    {{article.body}}
                                </td>
                                <td class="align-middle">
                                    {{article.published}}
                                </td>
                                <td class="align-middle">
                                    {{article.created}}
                                </td>
                                <td class="align-middle">
                                    {{article.modified}}
                                </td>

                    <td class="actions align-middle">
                        <div class="d-flex justify-content-end">
                            <Link class="btn btn-sm btn-outline-info ms-1" as="button" method="get" :href="'/articles/view/' + article.id">View</Link>
                            <Link class="btn btn-sm btn-outline-warning ms-1" as="button" method="get" :href="'/articles/edit/' + article.id">Edit</Link>
                            <Link class="btn btn-sm btn-outline-danger ms-1" as="button" method="delete" :headers="{'X-CSRF-Token': props.csrfToken}" :onBefore="() => confirm()" :href="'/articles/delete/' + article.id">Delete</Link>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <span v-if="links.length > 1">
           <nav>
               <ul class="pagination float-end">
                   <template v-for="(link, key) in links">
                       <li class="page-item">
                                                       <Link as="button" :key="key" class="page-link" :href="link.url">{{ link.label }}</Link>
                       </li>
                   </template>
               </ul>
           </nav>
        </span>

    </Layout>
</template>