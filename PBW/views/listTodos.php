<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List - Modern UI</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f3f4f6; }
        .todo-item { transition: 0.3s; }
        .todo-item:hover { background: #eef2ff; }
        .completed { text-decoration: line-through; color: #6b7280; }
        .card-custom {
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<div class="container py-5" style="max-width: 700px;">
    <h2 class="text-center fw-bold mb-4">✨ Modern Todo List</h2>

    <div class="card card-custom p-4">
        
        <!-- FORM INPUT -->
        <form method="POST" action="?action=add" class="d-flex mb-3">
            <input type="text" name="task" class="form-control form-control-lg" placeholder="Tambah tugas baru..." required>
            <button class="btn btn-primary btn-lg ms-2">Tambah</button>
        </form>

        <hr>

        <!-- LIST TUGAS -->
        <ul class="list-group">
            <?php foreach ($todos as $todo): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center todo-item">
                    <span class="<?= $todo['is_completed'] ? 'completed' : '' ?>">
                        <?= htmlspecialchars($todo['task']) ?>
                    </span>

                    <div>
                        <?php if (!$todo['is_completed']): ?>
                            <a href="?action=complete&id=<?= $todo['id'] ?>" class="btn btn-success btn-sm">
                                ✔ Selesai
                            </a>
                        <?php endif; ?>

                        <a href="?action=delete&id=<?= $todo['id'] ?>"
                           onclick="return confirm('Yakin hapus tugas ini?')"
                           class="btn btn-danger btn-sm ms-1">
                            🗑 Hapus
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
