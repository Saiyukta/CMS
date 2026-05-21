<?php

declare(strict_types=1);

namespace App\Controller;

use Authorization\Exception\ForbiddenException;

class UsersController extends AppController
{
    public function index()
    {
        try {
            $this->Authorization->authorize($this->Users);
        } catch (ForbiddenException $e) {
            $this->Flash->error(
                'Access denied. Only administrators can view all users.'
            );

            return $this->redirect([
                'controller' => 'Users',
                'action' => 'profile',
            ]);
        }

        $query = $this->Users->find();

        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: ['Articles']);

        try {
            $this->Authorization->authorize($user);
        } catch (ForbiddenException $e) {
            $this->Flash->error(
                'You are not allowed to view this user.'
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        $this->set(compact('user'));
    }

    public function add()
    {
        $user = $this->Users->newEmptyEntity();

        $this->Authorization->skipAuthorization();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);

        try {
            $this->Authorization->authorize($user);
        } catch (ForbiddenException $e) {
            $this->Flash->error(
                'You are not allowed to edit this user.'
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);

        try {
            $this->Authorization->authorize($user);
        } catch (ForbiddenException $e) {
            $this->Flash->error(
                'You are not allowed to delete this user.'
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['login', 'add']);
    }

    public function login()
    {
        $this->Authorization->skipAuthorization();
        $result = $this->Authentication->getResult();

        if ($result && $result->isValid()) {
            $target = $this->Authentication->getLoginRedirect() ?? [
                'controller' => 'Articles',
                'action' => 'index',
            ];

            return $this->redirect($target);
        }
        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }

    public function logout()
    {
        $this->Authorization->skipAuthorization();
        $this->Authentication->logout();

        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function profile()
    {
        $identity = $this->request
            ->getAttribute('identity')
            ->getOriginalData();

        $user = $this->Users->get(
            $identity->id,
            contain: ['Articles']
        );

        $this->Authorization->authorize($user, 'view');

        $this->set(compact('user'));

        $this->render('view');
    }
}
