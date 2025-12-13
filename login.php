<?php
	session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>로그인</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .login-container {
            text-align: center;
            padding: 30px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input[type="text"], input[type="password"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
        }
        input[type="submit"], .register-button {
            width: 85%;
            padding: 10px;
            margin-top: 10px;
            font-size: 16px;
        }
        .register-button {
            display: inline-block;
            text-decoration: none;
            color: white;
            background-color: #28a745;
            border: none;
            border-radius: 5px;
            line-height: 38px;
        }
    </style>
</head>
<body>

	<div class="login-container">
		<h1>로그인</h1>

		<form method="post" action="login_process.php">
			<input type="text" name="username" placeholder="아이디" required><br>
			<input type="password" name="password" placeholder="비밀번호" required><br>
			<input type="submit" value="로그인"><br>
		</form>

		<a href="register.php" class="register-button">회원가입</a>
	</div>

</body>
</html>
