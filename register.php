<?php
	session_start();

	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		$username = trim($_POST["username"] ?? "");
		$password = trim($_POST["password"] ?? "");

		if ($username === "" || $password === "") {
			echo "<script>alert('아이디와 비밀번호를 입력하세요.'); history.back();</script>";
			exit;
		}

		$conn = new mysqli("localhost", "root", "", "userdb");
		$conn->set_charset("utf8");

		if ($conn->connect_error) {
			die("DB 연결 실패");
		}

		$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
		$check->bind_param("s", $username);
		$check->execute();
		$check->store_result();

		if ($check->num_rows > 0) {
			echo "<script>alert('이미 존재하는 아이디입니다.'); history.back();</script>";
			exit;
		}

		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

		$stmt = $conn->prepare(
			"INSERT INTO users (username, password) VALUES (?, ?)"
		);
		$stmt->bind_param("ss", $username, $hashedPassword);

		if ($stmt->execute()) {
			echo "<script>alert('회원가입 완료! 로그인 해주세요.'); location.href='login.php';</script>";
		} else {
			echo "<script>alert('회원가입 실패'); history.back();</script>";
		}

		$stmt->close();
		$check->close();
		$conn->close();
		exit;
	}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원가입</title>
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
        .register-container {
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
        input[type="submit"] {
            width: 85%;
            padding: 10px;
            margin-top: 10px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>

    <script>
        function validateForm() {
            const f = document.forms["registerForm"];
            if (f.username.value.trim() === "") {
                alert("아이디를 입력하세요.");
                return false;
            }
            if (f.password.value.trim() === "") {
                alert("비밀번호를 입력하세요.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
	<div class="register-container">
		<h1>회원가입</h1>
		<form name="registerForm" method="post" action="register.php" onsubmit="return validateForm();">
			<input type="text" name="username" placeholder="아이디"><br>
			<input type="password" name="password" placeholder="비밀번호"><br>
			<input type="submit" value="가입하기">
		</form>
	</div>
</body>
</html>
