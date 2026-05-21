<script setup>
    import Layout from '@/components/Layout.vue'
    import { reactive, onMounted, onUnmounted, ref } from 'vue'
    import { router } from '@inertiajs/vue3'
    import Datepicker from 'vue3-datepicker';
    import Quill from 'quill'
    import { QuillyEditor } from 'vue-quilly'
    import Multiselect from '@vueform/multiselect'
    import moment from 'moment'


    const props = defineProps({
        csrfToken: String,
        flash: Array|Object,
    user: Array|Object,
        errors: Array|Object,

     })

    const options = {
        theme: 'snow',
        modules: {
            toolbar: true,
        },
        placeholder: 'Compose an epic...',
        readOnly: false
    }

    const components = {
        QuillyEditor, Datepicker, Multiselect
    }

    const form = reactive({
    id : props.user.id,
    email : props.user.email,
    password : props.user.password,
    created : props.user.created,
    modified : props.user.modified,

    })

    function submit() {

        let postUrl = '/users/edit';
        postUrl = postUrl + '/' + form.id;
        router.post(postUrl,
            {
        email : form.email,
        password : form.password,
        created : form.created,
        modified : form.modified,
    },
        {
            headers: {
                'X-CSRF-Token': props.csrfToken
            },
        }
    )
    }

    const editor = ref()
    let quill = null

    onMounted(() => {
        console.log('Component users/edit onMounted hook called')

        quill = editor.value?.initialize(Quill)
    })
</script>

<template>
    <Layout>

        <div onclick="this.classList.add('d-none')" :class="[(props.flash['element'] === undefined) ? 'd-none' : 'mt-4','alert', props.flash['element']]">
            {{ props.flash['message'] }}
        </div>

        <h2 class="mt-3 mb-3">Edit User</h2>

        <form @submit.prevent="submit" class="needs-validation" novalidate>

                            <div class="col-12 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" required id="email" v-model="form.email" />
                                <div class="invalid-feedback" v-if="props.errors.email">{{ props.errors.email._empty }}</div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input class="form-control" required id="password" v-model="form.password" />
                                <div class="invalid-feedback" v-if="props.errors.password">{{ props.errors.password._empty }}</div>
                            </div>


            <button class="btn btn-primary btn-lg mt-2 mb-2" type="submit">Submit</button>
        </form>

    </Layout>
</template>