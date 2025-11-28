<?php
namespace App\Controller;
use App\Controller\AppController;

class BooksController extends AppController {
    public function initialize(): void {
        parent::initialize();
    }

    public function index() {
        $books = $this->Books->find('all');
        $this->set(compact('books'));
    }

    public function add() {
        $this->request->allowMethod(['get', 'post']);

        $book = $this->Books->newEmptyEntity();

        if ($this->request->is('post')) {
            $book = $this->Books->patchEntity($book, $this->request->getData());

            if ($this->Books->save($book)) {
                $this->Flash->success('Book added successfully');
                return $this->redirect(['action' => 'index']);
            }
            else {
                $error = $user->getErrors();
                if (!empty($errors)) {
                    $this->Flash->error('Validation errors: ' . json_encode($errors));
                }
                else {
                    $this->Flash->error('Unable to add book. Please try again.');
                }
            }
        }

        $this->set(compact('book'));
    }

    public function detail($id = null) {
        $book = $this->Books->get($id);
        $this->set(compact('book'));
        $this->viewBuilder()->disableAutoLayout();
        $this->render('detail');
    }
}
?>