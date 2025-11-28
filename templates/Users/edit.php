<h1>Edit User</h1>

<?= $this->Form->create($user) ?>
<?= $this->Form->control('email', ['label' => 'Email', 'disabled' => true]) ?>
<?= $this->Form->control('username', ['label' => 'Username']) ?>
<?= $this->Form->control('age', ['label' => 'Age', 'type' => 'number']) ?>
<?= $this->Form->button('Update', ['type' => 'submit']) ?>
<?= $this->Form->end() ?>

<?= $this->Html->link('Back to List', ['action' => 'list']) ?>
