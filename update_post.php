<?php
	session_start();

	if (!isset($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}

	$id     = $_POST['id']     ?? null;
	$title  = trim($_POST['title'] ?? '');
	$content = trim($_POST['content'] ?? '');

	if (!$id || $title === '' || $content === '') {
		echo "입력값이 잘못되었습니다.";
		exit;
	}

	$conn = new mysqli("localhost", "root", "gongback123!", "userdb");
	$conn->set_charset("utf8");

	if ($conn->connect_error) {
		die("DB 연결 실패");
	}

	$check = $conn->prepare("SELECT writer FROM posts WHERE id = ?");
	$check->bind_param("i", $id);
	$check->execute();
	$result = $check->get_result();

	if ($result->num_rows === 0) {
		echo "존재하지 않는 게시글입니다.";
		exit;
	}

	$row = $result->fetch_assoc();
	$writer = $row['writer'];

	if ($_SESSION['username'] !== $writer && $_SESSION['username'] !== 'admin') {
		echo "수정 권한이 없습니다.";
		exit;
	}

	$check->close();

	$stmt = $conn->prepare(
		"UPDATE posts SET title = ?, content = ? WHERE id = ?"
	);
	$stmt->bind_param("ssi", $title, $content, $id);

	if ($stmt->execute()) {
		header("Location: view.php?id=" . $id);
		exit;
	} else {
		echo "수정에 실패했습니다.";
	}

	$stmt->close();
	$conn->close();
?>
