<?php
declare(strict_types=1);

namespace App\Controller;

use CakeDC\Inertia\Traits\InertiaResponseTrait;
use Cake\Datasource\Paging\NumericPaginator;

/**
 * Articles Controller
 *
 * @method \App\Model\Entity\Article[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ArticlesController extends AppController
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
        $articles = $paginator->paginate(
            $this->fetchTable('Articles'),
            ['sort' => $sort, 'direction' => $direction, 'page' => $page],
            [
                'limit' => 1,
                'finder' => 'withRelated',
            ]
        );

        $links = $this->buildPaginationLinks(
            $articles,
            $this->getRequest()->getParam('controller'),
            $this->getRequest()->getParam('action')
        );

        $this->set(compact('articles', 'links', 'sort', 'direction'));
    }

    /**
     * View method
     *
     * @param string|null $id Article id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $article = $this->Articles->get($id, contain: []);
        $this->set(compact('article'));
    }

    /**
     * Add method VUE
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $errors = [];
        $article = $this->Articles->newEmptyEntity();
        if ($this->getRequest()->is('post')) {
            $article = $this->Articles->patchEntity($article, $this->getRequest()->getData());
            if ($this->Articles->save($article)) {
                $this->Flash->set(
                    __('The article has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $article->getErrors();
            $this->Flash->set(
                __('The article could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $this->set(compact('article', 'errors'));
    }

    /**
    * Edit method VUE
    *
    * @param string|null $id Article id.
    * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
    * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
    */
    public function edit($id = null)
    {
        $errors = [];
        $article = $this->Articles->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $article = $this->Articles->patchEntity($article, $this->getRequest()->getData());
            if ($this->Articles->save($article)) {
                $this->Flash->set(
                    __('The article has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $article->getErrors();
            $this->Flash->set(
                __('The article could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $this->set(compact('article', 'errors'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Article id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'get']);
        $article = $this->Articles->get($id);
        if ($this->Articles->delete($article)) {
            $this->Flash->set(
                __('The article has been deleted.'),
                ['element' => 'success', 'key' => 'alert']
            );
        } else {
            $this->Flash->set(
                __('The article could not be deleted. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }

        return $this->redirect(['action' => 'index']);
    }
}
