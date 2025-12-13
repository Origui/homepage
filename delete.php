<?php
	session_start();
	header('Content-Type: text/html; charset=UTF-8');

	if (!isset($_SESSION['username'])) {
		header("Location: login.html");
		exit;
	}

	$id = $_GET['id'] ?? null;
	$loggedInUser = $_SESSION['username'];

	if ($id === null || !is_numeric($id)) {
		exit('잘못된 요청입니다.');
	}

	$conn = new mysqli("localhost", "root", "", "userdb");
	if ($conn->connect_error) {
		die("DB 연결 실패");
	}

	$checkSql = "SELECT writer FROM posts WHERE id = ?";
	$checkStmt = $conn->prepare($checkSql);
	$checkStmt->bind_param("i", $id);
	$checkStmt->execute();
	$result = $checkStmt->get_result();

	if ($result->num_rows === 0) {
		exit('존재하지 않는 게시글입니다.');
	}

	$post = $result->fetch_assoc();
	$postWriter = $post['writer'];

	if ($loggedInUser !== $postWriter && $loggedInUser !== 'admin') {
		exit('삭제 권한이 없습니다.');
	}

	$deleteSql = "DELETE FROM posts WHERE id = ?";
	$deleteStmt = $conn->prepare($deleteSql);
	$deleteStmt->bind_param("i", $id);

	if ($deleteStmt->execute()) {
		header("Location: board.php");
		exit;
	} else {
		echo "삭제 실패: 해당 글이 존재하지 않습니다.";
	}

	$checkStmt->close();
	$deleteStmt->close();
	$conn->close();
?>
