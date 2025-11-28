<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;

class UsersTable extends Table {
    public function initialize(array $config): void {
        parent::initialize($config);
        $this->setTable('users');
        $this->setPrimaryKey('id');
    }
    
    public function validationDefault(Validator $validator): Validator {
        $validator
            ->email('email', 'Email must be a valid email address')
            ->notEmptyString('email', 'Email is required')
            ->add('email', 'unique', [
                'rule' => 'validateUnique',
                'provider' => 'table',
                'message' => 'This email is already registered'
            ])
            ->notEmptyString('password', 'Password is required')
            ->minLength('password', 6, 'Password must be at least 6 characters');

        return $validator;
    }

    public function beforeSave(EventInterface $event, $entity, $options)
    {
        if ($entity->isNew() && empty($entity->username) && !empty($entity->email)) {
            $entity->username = explode('@', $entity->email)[0];
        }
    }
}
?>