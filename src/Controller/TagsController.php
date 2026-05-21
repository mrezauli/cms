<?php
declare(strict_types=1);

namespace App\Controller;

use CakeDC\Inertia\Traits\InertiaResponseTrait;
use Cake\Datasource\Paging\NumericPaginator;

/**
 * Tags Controller
 *
 * @property \App\Model\Table\TagsTable $Tags
 * @method \App\Model\Entity\Tag[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TagsController extends AppController
{
    use InertiaResponseTrait;

    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTheme('CakeDC/Inertia');
        $this->setConfig('FlashPrefixElement', 'alert');
    }


    /**
     * Index method VUE
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $sort = $this->getRequest()->getQuery('sort') ?? 'id';
        $direction = $this->getRequest()->getQuery('direction') ?? 'asc';
        $page = $this->getRequest()->getQuery('page') ?? 1;

        $paginator = new NumericPaginator();
        $tags = $paginator->paginate(
            $this->fetchTable('Tags'),
            ['sort' => $sort, 'direction' => $direction, 'page' => $page],
            [
                'limit' => 1,
                'finder' => 'withRelated',
            ]
        );

        $links = $this->buildPaginationLinks(
            $tags,
            $this->getRequest()->getParam('controller'),
            $this->getRequest()->getParam('action')
        );

        $this->set(compact('tags', 'links', 'sort', 'direction'));
    }

    /**
     * View method
     *
     * @param string|null $id Tag id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tag = $this->Tags->get($id, contain: ['Articles']);
        $this->set(compact('tag'));
    }

    /**
     * Add method VUE
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $errors = [];
        $tag = $this->Tags->newEmptyEntity();
        if ($this->getRequest()->is('post')) {
            $tag = $this->Tags->patchEntity($tag, $this->getRequest()->getData());
            if ($this->Tags->save($tag)) {
                $this->Flash->set(
                    __('The tag has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $tag->getErrors();
            $this->Flash->set(
                __('The tag could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $options_articles = $this->Tags->Articles->find()->disableHydration()->toArray();
        $this->set(compact('tag', 'options_articles', 'errors'));
    }

    /**
    * Edit method VUE
    *
    * @param string|null $id Tag id.
    * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
    * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
    */
    public function edit($id = null)
    {
        $errors = [];
        $tag = $this->Tags->get($id, contain: ['Articles']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tag = $this->Tags->patchEntity($tag, $this->getRequest()->getData());
            if ($this->Tags->save($tag)) {
                $this->Flash->set(
                    __('The tag has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $tag->getErrors();
            $this->Flash->set(
                __('The tag could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $options_articles = $this->Tags->Articles->find()->disableHydration()->toArray();
        $this->set(compact('tag', 'options_articles', 'errors'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Tag id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'get']);
        $tag = $this->Tags->get($id);
        if ($this->Tags->delete($tag)) {
            $this->Flash->set(
                __('The tag has been deleted.'),
                ['element' => 'success', 'key' => 'alert']
            );
        } else {
            $this->Flash->set(
                __('The tag could not be deleted. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }

        return $this->redirect(['action' => 'index']);
    }
}
