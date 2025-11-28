<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Book> $books
 */
?>

<style>
    th, td {
        padding: 8px 12px;
        text-align: center;
    }
    #book-details-area {
        margin-top: 20px; 
        padding: 15px; 
        border: 1px dashed #ccc;
    }
</style>

<div class="bookContainer">
    <h1>Books List</h1>

    <p><?= $this->Html->link('Add New Book', ['action' => 'add']) ?></p>

    <?php if (empty($books)): ?>
        <p>No books found.</p>
    <?php else: ?>
        <div class="table-container">
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= $book->id ?></td>
                            <td><?= h($book->title) ?></td>
                            <td><?= h($book->price) ?></td>
                            <td>
                                <a href="#" class="details-link" data-id="<?= $book->id ?>">View</a> |
                                <?= $this->Html->link('Edit', ['action' => 'edit', $book->id]) ?> |
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $book->id], ['confirm' => 'Are you sure?']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div id="book-details-area">
        <p>Vui lòng click "View Details" để xem thông tin sách.</p>
    </div>
</div>

<?= $this->Html->script('books'); ?>