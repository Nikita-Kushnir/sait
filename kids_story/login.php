<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Если пользователь уже авторизован, перенаправляем на главную
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email)) {
        $errors[] = 'Email обязателен для заполнения';
    }
    
    if (empty($password)) {
        $errors[] = 'Пароль обязателен для заполнения';
    }
    
    if (empty($errors)) {
        if (loginUser($pdo, $email, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Неверный email или пароль';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <h2>Вход в систему</h2>

    <?php displayErrors($errors); ?>

    <form method="post" class="auth-form">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Войти</button>
    </form>

    <p>Нет аккаунта? <a href="register.php">Зарегистрируйтесь здесь</a></p>
</div>

<?php require_once 'includes/footer.php'; ?>