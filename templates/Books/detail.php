<style>
    .bookDetail {
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.2);
        position: fixed;
        top: 0;
        left: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .bookDetailMain {
        background-color: white;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 400px;
    }
</style>

<div class='bookDetail'>
    <div class='bookDetailMain'>
        <h1>Details</h1>

        <ul>
            <li><strong>ID:</strong> <?= h($book->id) ?></li>
            <li><strong>Title:</strong> <?= h($book->title) ?></li>
            <li><strong>Price:</strong> <?= h($book->price) ?></li>
            <li><strong>Genre:</strong> <?= h($book->genre) ?> </li>
            <li><strong>Description:</strong> <?= h($book->description) ?></li>
        </ul>
    </div>
</div>