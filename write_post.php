<?php
	session_start();

	if (!isset($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}

	$conn = new mysqli("localhost", "root", "", "userdb");
	if ($conn->connect_error) {
		die("DB 연결 실패: " . $conn->connect_error);
	}

	$title = $_POST['title'] ?? '';
	$content = $_POST['content'] ?? '';
	$category = $_POST['category'] ?? '';
	$username = $_SESSION['username'];

	if ($title === '' || $content === '' || $category === '') {
		die("필수 값이 누락되었습니다.");
	}

	$sql = "INSERT INTO posts (title, content, category, writer, created_at)
			VALUES (?, ?, ?, ?, NOW())";

	$stmt = $conn->prepare($sql);
	$stmt->bind_param("ssss", $title, $content, $category, $username);

	if ($stmt->execute()) {
		header("Location: board.php");
		exit;
	} else {
		echo "글 작성 실패";
	}

	$stmt->close();
	$conn->close();
