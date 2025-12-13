<?php
	session_start();
	header('Content-Type: text/html; charset=UTF-8');

	if (!isset($_SESSION['username'])) {
		echo "<script>
				alert('로그인이 필요합니다.');
				location.href='login.html';
			  </script>";
		exit;
	}

	$postId  = $_POST['post_id'] ?? null;
	$content = $_POST['content'] ?? null;

	if ($postId === null || $content === null || trim($content) === '') {
		header("Location: index.php");
		exit;
	}

	$writer = $_SESSION['username'];

	$conn = new mysqli("localhost", "root", "", "userdb");
	if ($conn->connect_error) {
		die("DB 연결 실패");
	}

	$sql = "INSERT INTO comments (post_id, writer, content) VALUES (?, ?, ?)";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("iss", $postId, $writer, $content);
	$stmt->execute();

	$stmt->close();
	$conn->close();

	header("Location: view.php?id=" . $postId);
	exit;
?>
