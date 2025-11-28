<h1>Add new book</h1>

<?= $this->Form->create($book) ?>
<?= $this->Form->control('title') ?>
<?= $this->Form->control('price') ?>
<?= $this->Form->control('genre') ?>
<?= $this->Form->control('description') ?>
<?= $this->Form->button('Add new book') ?>
<?= $this->Form->end() ?>