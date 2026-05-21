<script setup>
    import { Link } from '@inertiajs/vue3'
    import Layout from '@/components/Layout.vue'
    import { onMounted, onUnmounted, ref } from 'vue'
    import moment from 'moment'

    const props = defineProps({
        csrfToken: String,
        flash: Array|Object,
    users: Array|Object,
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
        console.log('Component users/index onMounted hook called')
        feather.replace({ 'aria-hidden': 'true' })
    })

</script>

<template>
    <Layout>            

        <div onclick="this.classList.add('d-none')" :class="[(props.flash['element'] === undefined) ? 'd-none' : 'mt-4','alert', props.flash['element']]">
            {{ props.flash['message'] }}
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mt-3 mb-3">Users</h2>
            <div>                    <Link as="button" href="/users/add" class="btn btn-outline-primary">Add User</Link>            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>

                        <th scope="col">
                            <Link href="/users/index" :class="defaultClass.id" :data="{ sort: 'id', direction: sortDirection('id') }">
                            Id
                            <span v-if="props.sort === 'id'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/users/index" :class="defaultClass.email" :data="{ sort: 'email', direction: sortDirection('email') }">
                            Email
                            <span v-if="props.sort === 'email'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/users/index" :class="defaultClass.created" :data="{ sort: 'created', direction: sortDirection('created') }">
                            Created
                            <span v-if="props.sort === 'created'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>

                        <th scope="col">
                            <Link href="/users/index" :class="defaultClass.modified" :data="{ sort: 'modified', direction: sortDirection('modified') }">
                            Modified
                            <span v-if="props.sort === 'modified'" :data-feather="props.direction === 'asc' ? 'chevrons-up' : 'chevrons-down'"></span>
                            </Link>
                        </th>
<th class="actions"><div class="d-flex justify-content-end">Actions</div></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="user in users">
                                <td class="align-middle">{{user.id}}</td>
                                <td class="align-middle">
                                    {{user.email}}
                                </td>
                                <td class="align-middle">
                                    {{user.created}}
                                </td>
                                <td class="align-middle">
                                    {{user.modified}}
                                </td>

                    <td class="actions align-middle">
                        <div class="d-flex justify-content-end">
                            <Link class="btn btn-sm btn-outline-info ms-1" as="button" method="get" :href="'/users/view/' + user.id">View</Link>
                            <Link class="btn btn-sm btn-outline-warning ms-1" as="button" method="get" :href="'/users/edit/' + user.id">Edit</Link>
                            <Link class="btn btn-sm btn-outline-danger ms-1" as="button" method="delete" :headers="{'X-CSRF-Token': props.csrfToken}" :onBefore="() => confirm()" :href="'/users/delete/' + user.id">Delete</Link>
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