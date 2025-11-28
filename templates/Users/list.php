<style>
    th, td {
        padding: 8px 12px;
        text-align: center;
    }
</style>

<h1>Users List</h1>

<?php if (empty($users)): ?>
    <p>No users found.</p>
<?php else: ?>
    <div class="table-container">
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user->id ?></td>
                        <td><?= h($user->email) ?></td>
                        <td><?= h($user->username) ?></td>
                        <td><?= h($user->age) ?? 'No update' ?></td>
                        <td>
                            <?= $this->Html->link('Edit', ['action' => 'edit', $user->id]) ?> |
                            <?= $this->Form->postLink('Delete', ['action' => 'delete', $user->id], ['confirm' => 'Are you sure?']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<p><?= $this->Html->link('Add New User', ['action' => 'register']) ?></p>
