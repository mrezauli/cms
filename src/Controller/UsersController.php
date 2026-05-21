<?php
declare(strict_types=1);

namespace App\Controller;

use CakeDC\Inertia\Traits\InertiaResponseTrait;
use Cake\Datasource\Paging\NumericPaginator;

/**
 * Users Controller
 *
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class UsersController extends AppController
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
        $users = $paginator->paginate(
            $this->fetchTable('Users'),
            ['sort' => $sort, 'direction' => $direction, 'page' => $page],
            [
                'limit' => 1,
                'finder' => 'withRelated',
            ]
        );

        $links = $this->buildPaginationLinks(
            $users,
            $this->getRequest()->getParam('controller'),
            $this->getRequest()->getParam('action')
        );

        $this->set(compact('users', 'links', 'sort', 'direction'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        $this->set(compact('user'));
    }

    /**
     * Add method VUE
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $errors = [];
        $user = $this->Users->newEmptyEntity();
        if ($this->getRequest()->is('post')) {
            $user = $this->Users->patchEntity($user, $this->getRequest()->getData());
            if ($this->Users->save($user)) {
                $this->Flash->set(
                    __('The user has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $user->getErrors();
            $this->Flash->set(
                __('The user could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $this->set(compact('user', 'errors'));
    }

    /**
    * Edit method VUE
    *
    * @param string|null $id User id.
    * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
    * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
    */
    public function edit($id = null)
    {
        $errors = [];
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->getRequest()->getData());
            if ($this->Users->save($user)) {
                $this->Flash->set(
                    __('The user has been saved.'),
                    ['element' => 'success', 'key' => 'alert']
                );

                return $this->redirect(['action' => 'index']);
            }
            $errors = $user->getErrors();
            $this->Flash->set(
                __('The user could not be saved. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }
        $this->set(compact('user', 'errors'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete', 'get']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->set(
                __('The user has been deleted.'),
                ['element' => 'success', 'key' => 'alert']
            );
        } else {
            $this->Flash->set(
                __('The user could not be deleted. Please, try again.'),
                ['element' => 'danger', 'key' => 'alert']
            );
        }

        return $this->redirect(['action' => 'index']);
    }
}
