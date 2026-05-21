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
    tag: Array|Object,
        errors: Array|Object,

        options_articles: Array|Object,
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
    id : props.tag.id,
    title : props.tag.title,
    created : props.tag.created,
    modified : props.tag.modified,
    articles: props.tag.articles,
    })

    function submit() {
        let articlesValues = [];
        for (let key in form.articles){
            articlesValues.push(form.articles[key].id);
        }
        let postUrl = '/tags/edit';
        postUrl = postUrl + '/' + form.id;
        router.post(postUrl,
            {
        title : form.title,
        created : form.created,
        modified : form.modified,
        articles: {
            _ids : articlesValues
        }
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
        console.log('Component tags/edit onMounted hook called')

        quill = editor.value?.initialize(Quill)
    })
</script>

<template>
    <Layout>

        <div onclick="this.classList.add('d-none')" :class="[(props.flash['element'] === undefined) ? 'd-none' : 'mt-4','alert', props.flash['element']]">
            {{ props.flash['message'] }}
        </div>

        <h2 class="mt-3 mb-3">Edit Tag</h2>

        <form @submit.prevent="submit" class="needs-validation" novalidate>

                            <div class="col-12 mb-3">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control" required id="title" v-model="form.title" />
                                <div class="invalid-feedback" v-if="props.errors.title">{{ props.errors.title._empty }}</div>
                            </div>
                    <div class="col-12 mb-3">
                        <label class="form-label" for="articles">Articles</label>
                        <Multiselect placeholder="Select ..." :class="props.errors.articles ? 'select-invalid' : 'select-valid'" :searchable="true" v-model="form.articles" label="title" valueProp="id" :object="true" mode="tags" :options="props.options_articles" />
                    </div>            

            <button class="btn btn-primary btn-lg mt-2 mb-2" type="submit">Submit</button>
        </form>

    </Layout>
</template>