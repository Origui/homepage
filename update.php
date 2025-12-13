<?php
	session_start();
	header('Content-Type: text/html; charset=UTF-8');

	if (!isset($_SESSION['username'])) {
		exit('로그인이 필요합니다.');
	}

	$id      = $_POST['id'] ?? null;
	$title   = $_POST['title'] ?? null;
	$content = $_POST['content'] ?? null;

	if ($id === null || $title === null || $content === null) {
		exit('잘못된 요청입니다.');
	}

	$conn = new mysqli("localhost", "root", "", "userdb");

	$sql = "SELECT writer FROM posts WHERE id = ?";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("i", $id);
	$stmt->execute();
	$result = $stmt->get_result();
	$post = $result->fetch_assoc();

	if (!$post) {
		exit('게시글이 존재하지 않습니다.');
	}

	if ($_SESSION['username'] !== $post['writer'] && $_SESSION['username'] !== 'admin') {
		exit('수정 권한이 없습니다.');
	}

	$updateSql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";
	$updateStmt = $conn->prepare($updateSql);
	$updateStmt->bind_param("ssi", $title, $content, $id);
	$updateStmt->execute();

	header("Location: view.php?id=" . $id);
	exit;
?>
