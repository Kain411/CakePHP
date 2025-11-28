<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class User extends Entity
{
    // BẮT BUỘC KHAI BÁO KIỂU 'array'
    protected array $_accessible = [ 
        'email' => true,
        'password' => true,
        'age' => true,
        'username' => true,
        'created' => true,
        'modified' => true,
    ];

    // BẮT BUỘC KHAI BÁO KIỂU 'array'
    protected array $_hidden = [
        'password',
    ];

    // Mutator
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }
}
?>