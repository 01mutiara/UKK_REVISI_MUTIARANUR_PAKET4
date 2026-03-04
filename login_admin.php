

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin | Perpustakaan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 body{
    background: linear-gradient(135deg,#0d6efd,#6ea8fe);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.login-card{
    width:100%;
    max-width:400px;
    border-radius:18px;
    border:none;
    overflow:hidden;
}

.login-header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:25px 10px;
}

.login-header h4{
    margin:0;
    font-weight:600;
}

.login-body{
    padding:30px;
    background:white;
}

.form-control{
    border-radius:10px;
    padding:10px;
}

.btn-login{
    background:#0d6efd;
    border:none;
    border-radius:10px;
    padding:10px;
    font-weight:600;
    color:white;
}

.btn-login:hover{
    background:#0b5ed7;
}

.logo{
    font-size:40px;
    margin-bottom:10px;
}

.footer-text{
    text-align:center;
    font-size:13px;
    color:#888;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="card shadow login-card">
    
    <div class="login-header">
        <div class="logo">📚</div>
        <h4>Login Admin</h4>
        <small>Perpustakaan Digital</small>
    </div>

    <div class="login-body">


        <form method="post" action="proses_login_admin.php">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-login w-100">Login</button>
        </form>


    </div>

</div>

</body>
</html>