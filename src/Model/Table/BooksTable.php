<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;

class BooksTable extends Table {
    public function initialize(array $config): void {
        parent::initialize($config);
        $this->setTable('books');
        $this->setPrimaryKey('id');
    }
}
?>