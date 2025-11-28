<?php 
namespace App\Controller;
use App\Controller\AppController;

class UsersController extends AppController
{
    public function initialize(): void
    {
       
        parent::initialize();
        $this->Authentication->allowUnauthenticated(['login', 'register']);
    }

    public function list() {
        $users = $this->Users->find('all');
        $this->set(compact('users'));
    }

    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            $target = $this->Authentication->getLoginRedirect() ?? ['controller' => 'Books', 'action' => 'index'];
            return $this->redirect($target);
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error('Invalid email or password');
        }

        // if ($this->request->is('post')) {
        //     $email = $this->request->getData('email');
        //     $password = $this->request->getData('password');
        //     $user = $this->Users->findByEmail($email)->first();
            
        //     if ($user) {
        //         $hasher = new \Authentication\PasswordHasher\DefaultPasswordHasher();
        //         if ($hasher->check($password, $user->password)) {
        //             $this->Authentication->setIdentity($user);
        //             return $this->redirect(['action' => 'list']);
        //         }
        //     }
            
        //     $this->Flash->error('Invalid email or password');
        // }
    }

    public function register()
    {
        $this->request->allowMethod(['get', 'post']);

        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());

            if ($this->Users->save($user)) {
                $this->Flash->success('Account created successfully, You can now login');
                return $this->redirect(['action' => 'login']);
            }
            else {
                // Debug: Hiển thị lỗi validation
                $errors = $user->getErrors();
                if (!empty($errors)) {
                    $this->Flash->error('Validation errors: ' . json_encode($errors));
                } else {
                    $this->Flash->error('Unable to create account. Please try again');
                }
            }
        }

        $this->set(compact('user'));
    }

    public function edit($id = null) {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());

            if ($this->Users->save($user)) {
                $this->Flash->success('User updated successfully');
                return $this->redirect(['action' => 'list']);
            }
            else {
                $errors = $user->getErrors();
                if (!empty($errors)) {
                    $this->Flash->error('Validation errors: ' . json_encode($errors));
                } else {
                    $this->Flash->error('Unable to update user');
                }
            }
        }

        $this->set(compact('user'));
    }

    public function delete($id = null) {
        $this->request->allowMethod(['post', 'delete']);

        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success('User deleted successfully');
        } else {
            $this->Flash->error('Unable to delete user');
        }

        return $this->redirect(['action' => 'list']);
    }

    public function logout()
    {
        $this->Authentication->logout();
        return $this->redirect('/users/login');
    }
}

?>