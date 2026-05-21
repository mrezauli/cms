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
    article: Array|Object,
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
    id : props.article.id,
    user_id : props.article.user_id,
    title : props.article.title,
    slug : props.article.slug,
    body : props.article.body,
    published : props.article.published,
    created : props.article.created,
    modified : props.article.modified,

    })

    function submit() {

        let postUrl = '/articles/edit';
        postUrl = postUrl + '/' + form.id;
        router.post(postUrl,
            {
        user_id : form.user_id,
        title : form.title,
        slug : form.slug,
        body : form.body,
        published : form.published,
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
        console.log('Component articles/edit onMounted hook called')

        quill = editor.value?.initialize(Quill)
    })
</script>

<template>
    <Layout>

        <div onclick="this.classList.add('d-none')" :class="[(props.flash['element'] === undefined) ? 'd-none' : 'mt-4','alert', props.flash['element']]">
            {{ props.flash['message'] }}
        </div>

        <h2 class="mt-3 mb-3">Edit Article</h2>

        <form @submit.prevent="submit" class="needs-validation" novalidate>

                            <div class="col-12 mb-3">
                                <label class="form-label" for="user_id">User_id</label>
                                <input class="form-control" required id="user_id" v-model="form.user_id" />
                                <div class="invalid-feedback" v-if="props.errors.user_id">{{ props.errors.user_id._empty }}</div>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control" required id="title" v-model="form.title" />
                                <div class="invalid-feedback" v-if="props.errors.title">{{ props.errors.title._empty }}</div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="slug">Slug</label>
                                <input class="form-control" required id="slug" v-model="form.slug" />
                                <div class="invalid-feedback" v-if="props.errors.slug">{{ props.errors.slug._empty }}</div>
                            </div>
                            <div class="col-12 mb-3">
                            <label class="form-label" for="body">Body</label>
                            <quilly-editor ref="editor" id="body" v-model="form.body" :options="options" />
                            </div>


                            <div class="col-12 mb-3">
                                <input class="form-check-input" type="checkbox" id="published" v-model="form.published" />
                                <label class="form-label ms-2" for="published">Published</label>

                                <div class="invalid-feedback" v-if="props.errors.published">{{ props.errors.published._empty }}</div>
                            </div>


            <button class="btn btn-primary btn-lg mt-2 mb-2" type="submit">Submit</button>
        </form>

    </Layout>
</template>