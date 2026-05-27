<?php
// Función para llamar a la API
function call_api($endpoint, $method = 'GET', $data = null) {
    $url = "http://localhost/library-api/api/$endpoint";
    
    $options = [
        'http' => [
            'method' => $method,
            'header' => "Content-Type: application/json\r\n",
            'ignore_errors' => true
        ]
    ];
    
    if ($data !== null && in_array($method, ['POST', 'PUT', 'DELETE'])) {
        $options['http']['content'] = json_encode($data);
    }
    
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    
    return json_decode($response, true);
}

$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'add_book') {
        $result = call_api('books/create.php', 'POST', [
            'title' => $_POST['title'],
            'author' => $_POST['author'],
            'year' => (int)$_POST['year']
        ]);
    }
    elseif ($action === 'delete_book') {
        $result = call_api('books/delete.php', 'DELETE', ['id' => (int)$_POST['book_id']]);
    }
    elseif ($action === 'loan_book') {
        $result = call_api('loans/create.php', 'POST', [
            'user_id' => (int)$_POST['user_id'],
            'book_id' => (int)$_POST['book_id']
        ]);
    }
    elseif ($action === 'return_book') {
        $result = call_api('loans/return.php', 'PUT', ['loan_id' => (int)$_POST['loan_id']]);
    }
    elseif ($action === 'add_user') {
        $result = call_api('users/create.php', 'POST', [
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'full_name' => $_POST['full_name'],
            'role' => $_POST['role']
        ]);
    }
    
    if (isset($result)) {
        $msg = $result['message'] ?? 'Acción completada';
        $message = $msg;
        $message_type = (stripos($msg, 'success') !== false || stripos($msg, 'successfully') !== false) ? 'hecho' : 'error';
    }
}

$books = call_api('books/list.php') ?: [];
$users = call_api('users/list.php') ?: [];
$active_loans = call_api('loans/active.php') ?: [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; }
        
        .header { background: #1a237e; color: white; padding: 18px 30px; }
        .header h1 { font-size: 22px; font-weight: 600; }
        .header span { font-size: 14px; opacity: 0.8; }
        
        .container { max-width: 1100px; margin: 0 auto; padding: 25px 20px; }
        
        .message { padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .message.success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #2e7d32; }
        .message.error { background: #ffebee; color: #c62828; border-left: 4px solid #c62828; }
        
        .tabs { display: flex; gap: 3px; margin-bottom: 0; }
        .tab-btn { padding: 12px 24px; border: none; background: #d5d8e0; cursor: pointer; border-radius: 8px 8px 0 0; font-size: 14px; font-weight: 500; transition: background 0.2s; }
        .tab-btn:hover { background: #c0c4d0; }
        .tab-btn.active { background: white; font-weight: 600; color: #1a237e; }
        
        .tab-content { background: white; padding: 25px; border-radius: 0 8px 8px 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); display: none; }
        .tab-content.active { display: block; }
        
        h3 { margin-bottom: 15px; font-size: 16px; color: #1a237e; }
        
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #f5f6f8; padding: 10px 12px; text-align: left; border-bottom: 2px solid #dee2e6; font-weight: 600; color: #555; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #fafbfc; }
        
        .form-row { display: flex; gap: 12px; align-items: end; flex-wrap: wrap; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-size: 12px; margin-bottom: 4px; color: #666; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-group input, .form-group select { padding: 9px 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 13px; font-family: inherit; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #1a237e; box-shadow: 0 0 0 3px rgba(26,35,126,0.08); }
        
        .btn { padding: 9px 18px; border: none; border-radius: 5px; cursor: pointer; font-size: 13px; font-weight: 600; font-family: inherit; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .btn-primary { background: #1a237e; color: white; }
        .btn-danger { background: #c62828; color: white; padding: 4px 12px; font-size: 11px; }
        .btn-success { background: #2e7d32; color: white; }
        .btn-warning { background: #f57c00; color: white; }
        
        .badge { padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
        .badge-yes { background: #c8e6c9; color: #1b5e20; }
        .badge-no { background: #ffcdd2; color: #b71c1c; }
        .badge-librarian { background: #e8eaf6; color: #1a237e; }
        .badge-reader { background: #e0e0e0; color: #555; }
        
        .split { display: flex; gap: 30px; flex-wrap: wrap; }
        .split > div { flex: 1; min-width: 280px; }
        
        .empty-row td { text-align: center; color: #aaa; padding: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Panel Administrativo</h1>
        <span>Sólo para el personal</span>
    </div>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="message <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('books', this)">📖 Libros</button>
            <button class="tab-btn" onclick="showTab('loans', this)">🔄 Préstamos</button>
            <button class="tab-btn" onclick="showTab('users', this)">👥 Usuarios</button>
        </div>
        
        <!-- Panel Libros -->
        <div id="books" class="tab-content active">
            <h3>➕ Añadir libro</h3>
            <form method="POST" class="form-row">
                <input type="hidden" name="action" value="add_book">
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="title" required style="width:250px;">
                </div>
                <div class="form-group">
                    <label>Autor</label>
                    <input type="text" name="author" required style="width:200px;">
                </div>
                <div class="form-group">
                    <label>Año</label>
                    <input type="number" name="year" required style="width:90px;">
                </div>
                <button type="submit" class="btn btn-primary">Añadir libro</button>
            </form>
            
            <h3>📋 Catálogo</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Año</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= $book['id'] ?></td>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= $book['year'] ?></td>
                        <td><span class="badge badge-<?= $book['available'] ?>"><?= $book['available'] === 'yes' ? 'Disponible' : 'Prestado' ?></span></td>
                        <td>
                            <form method="POST" style="display:inline" onsubmit="return confirm('¿Borrar este libro?')">
                                <input type="hidden" name="action" value="delete_book">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" class="btn btn-danger">Borrar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($books)): ?>
                        <tr><td colspan="6" class="empty-row">No hay libros en el catálogo</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Panel Préstamos -->
        <div id="loans" class="tab-content">
            <div class="split">
                <div>
                    <h3>📤 Registrar préstamo</h3>
                    <form method="POST" class="form-row">
                        <input type="hidden" name="action" value="loan_book">
                        <div class="form-group">
                            <label>ID de usuario</label>
                            <input type="number" name="user_id" required style="width:90px;">
                        </div>
                        <div class="form-group">
                            <label>ID de libro</label>
                            <input type="number" name="book_id" required style="width:90px;">
                        </div>
                        <button type="submit" class="btn btn-success">Registrar</button>
                    </form>
                </div>
                <div>
                    <h3>📥 Devolver libro</h3>
                    <form method="POST" class="form-row">
                        <input type="hidden" name="action" value="return_book">
                        <div class="form-group">
                            <label>ID de préstamo</label>
                            <input type="number" name="loan_id" required style="width:90px;">
                        </div>
                        <button type="submit" class="btn btn-warning">Devolver</button>
                    </form>
                </div>
            </div>
            
            <h3 style="margin-top:10px;">📌 Préstamos activos</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($active_loans as $loan): ?>
                    <tr>
                        <td><?= $loan['loan_id'] ?></td>
                        <td><?= htmlspecialchars($loan['full_name']) ?></td>
                        <td><?= htmlspecialchars($loan['title']) ?></td>
                        <td><?= htmlspecialchars($loan['author']) ?></td>
                        <td><?= $loan['loan_date'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($active_loans)): ?>
                        <tr><td colspan="5" class="empty-row">No hay préstamos activos</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Panel Usuarios -->
        <div id="users" class="tab-content">
            <h3>➕ Añadir usuario</h3>
            <form method="POST" class="form-row">
                <input type="hidden" name="action" value="add_user">
                <div class="form-group">
                    <label>Nombre completo</label>
                    <input type="text" name="full_name" required style="width:180px;">
                </div>
                <div class="form-group">
                    <label>Nombre de usuario</label>
                    <input type="text" name="username" required style="width:140px;">
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required style="width:120px;">
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="role" style="width:120px;">
                        <option value="reader">Lector</option>
                        <option value="librarian">Bibliotecario</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Añadir usuario</button>
            </form>
            
            <h3>👤 Usuarios registrados</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de usuario</th>
                        <th>Nombre completo</th>
                        <th>Rol</th>
                        <th>Creado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['full_name']) ?></td>
                        <td><span class="badge badge-<?= $u['role'] === 'librarian' ? 'librarian' : 'reader' ?>"><?= $u['role'] ?></span></td>
                        <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="5" class="empty-row">No hay usuarios registrados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function showTab(tabId, btn) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            btn.classList.add('active');
        }
    </script>
</body>
</html>