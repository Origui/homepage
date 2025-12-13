<?php
	session_start();

	$conn = new mysqli("localhost", "root", "", "userdb");
	$conn->set_charset("utf8");

	if ($conn->connect_error) {
		die("DB 연결 실패: " . $conn->connect_error);
	}

	$username = $_POST['username'] ?? '';
	$password = $_POST['password'] ?? '';

	if ($username === '' || $password === '') {
		die("아이디 또는 비밀번호가 비어 있습니다.");
	}

	$sql = "SELECT password FROM users WHERE username = ?";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("s", $username);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($row = $result->fetch_assoc()) {

		if (password_verify($password, $row['password'])) {
			$_SESSION['username'] = $username;
			header("Location: index.php");
			exit;

		} elseif (hash('sha256', $password) === $row['password']) {
			$newHash = password_hash($password, PASSWORD_DEFAULT);

			$update = $conn->prepare(
				"UPDATE users SET password = ? WHERE username = ?"
			);
			$update->bind_param("ss", $newHash, $username);
			$update->execute();

			$_SESSION['username'] = $username;
			header("Location: index.php");
			exit;

		} else {
			echo "비밀번호가 틀렸습니다.";
		}

	} else {
		echo "존재하지 않는 아이디입니다.";
	}

	$stmt->close();
	$conn->close();
