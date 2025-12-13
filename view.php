<?php
	session_start();

	$loggedInUser = $_SESSION['username'] ?? null;

	$id = $_GET['id'] ?? null;
	if (!$id) {
		echo "게시글 ID가 없습니다.";
		exit;
	}

	$conn = new mysqli("localhost", "root", "", "userdb");
	$conn->set_charset("utf8");

	if ($conn->connect_error) {
		die("DB 연결 실패");
	}

	$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
	$stmt->bind_param("i", $id);
	$stmt->execute();
	$post = $stmt->get_result()->fetch_assoc();

	if (!$post) {
		echo "해당 게시글이 존재하지 않습니다.";
		exit;
	}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>게시글 보기</title>
	<style>
		body {
			font-family: 'Noto Sans KR', Arial, sans-serif;
			background-color: #f5f6f7;
			color: #333;
			line-height: 1.7;
			margin: 0;
			padding: 0;
		}
		.header-wrapper {
			width: 100%;
			background-color: #ffffff;
			box-shadow: 0 2px 8px rgba(0,0,0,0.06);
			border-bottom: 1px solid #e8e8e8;
			padding: 12px 0;
		}
		.header-row {
			max-width: 1100px;
			margin: 0 auto;
			padding: 0 20px;
			display: flex;
			justify-content: space-between;
			align-items: center;
		}
		h1 a {
			text-decoration: none;
			color: #2c2c2c;
			font-size: 28px;
			font-weight: 800;
		}
		.top-menu a {
			color: #4CAF50;
			text-decoration: none;
			margin-left: 10px;
			font-weight: 600;
		}
		.container {
			max-width: 1100px;
			margin: 40px auto;
			padding: 0 20px;
		}
		.layout {
			display: flex;
			gap: 30px;
			margin-top: 30px;
		}
		.sidebar {
			width: 260px;
			background-color: #ffffff;
			padding: 24px;
			border-radius: 14px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.05);
		}
		.sidebar img {
			display: block;
			margin: 0 auto 12px;
			width: 110px;
		}
		.sidebar button {
			width: 100%;
			padding: 12px;
			background-color: #4CAF50;
			color: #fff;
			border: none;
			border-radius: 8px;
			cursor: pointer;
			font-weight: 600;
			margin-bottom: 16px;
		}
		.sidebar ul {
			list-style: none;
			padding-left: 0;
		}
		.sidebar li {
			margin-bottom: 8px;
		}
		.sidebar li a {
			text-decoration: none;
			color: #333;
			font-weight: 500;
		}
		.sidebar li a:hover {
			color: #4CAF50;
		}
		.main-content {
			flex: 1;
		}
		.post-box {
			background: #ffffff;
			padding: 30px;
			border-radius: 14px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.06);
			margin-bottom: 30px;
		}
		.post-title {
			font-size: 24px;
			font-weight: 800;
			margin-bottom: 10px;
		}
		.post-content {
			margin-top: 20px;
			font-size: 16px;
			line-height: 1.8;
		}
		.comment-box {
			background: #ffffff;
			padding: 24px;
			border-radius: 14px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.05);
		}
		.comment-item {
			padding: 12px 0;
			border-bottom: 1px solid #eee;
		}
		.comment-item:last-child {
			border-bottom: none;
		}
		.edit-btn,
		.comment-btn {
			background-color: #4CAF50;
			color: white;
			border: none;
			padding: 10px 16px;
			border-radius: 8px;
			cursor: pointer;
			font-weight: 600;
		}
	</style>
</head>
<body>

	<div class="header-wrapper">
		<div class="header-row">
			<h1><a href="index.php">☕ 카페 게시판</a></h1>
			<div class="top-menu">
				<?php if ($loggedInUser): ?>
					<strong><?= htmlspecialchars($loggedInUser) ?></strong>님
					<a href="logout.php">로그아웃</a>
				<?php else: ?>
					<a href="login.php">로그인</a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="layout">

			<div class="sidebar">
				<h3>카페정보</h3>
				<img src="images/1.png">

				<a href="write.php"><button>카페 글쓰기</button></a>

				<form method="get" action="search.php">
					<input type="text" name="keyword" placeholder="검색">
					<button type="submit">검색</button>
				</form>

				<h4>즐겨찾는 게시판</h4>
				<ul>
					<li><a href="board.php">전체게시판</a></li>
					<li><a href="board.php?category=공지">공지</a></li>
					<li><a href="board.php?category=자유">자유</a></li>
					<li><a href="board.php?category=질문">질문</a></li>
					<li><a href="board.php?category=후기">후기</a></li>
				</ul>
			</div>

			<div class="main-content">

				<div class="post-box">
					<div class="post-title"><?= htmlspecialchars($post['title']) ?></div>
					<div>
						👤 <?= htmlspecialchars($post['writer']) ?> |
						🕒 <?= $post['created_at'] ?>
					</div>

					<div class="post-content">
						<?= nl2br(htmlspecialchars($post['content'])) ?>
					</div>

					<?php if ($loggedInUser === $post['writer']): ?>
						<form action="edit.php" method="get">
							<input type="hidden" name="id" value="<?= $id ?>">
							<button class="edit-btn">✏ 게시글 수정</button>
						</form>
					<?php endif; ?>
				</div>

				<div class="comment-box">
					<h3>💬 댓글</h3>

					<?php
						$cmt = $conn->prepare(
							"SELECT * FROM comments WHERE post_id = ? ORDER BY created_at ASC"
						);
						$cmt->bind_param("i", $id);
						$cmt->execute();
						$comments = $cmt->get_result();

						while ($row = $comments->fetch_assoc()):
					?>
					<div class="comment-item">
						<strong><?= htmlspecialchars($row['writer']) ?></strong>
						<small>(<?= $row['created_at'] ?>)</small>
						<p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
					</div>
					<?php endwhile; ?>

					<?php if ($loggedInUser): ?>
					<form action="comment_add.php" method="post">
						<input type="hidden" name="post_id" value="<?= $id ?>">
						<textarea name="content" rows="3"></textarea>
						<button class="comment-btn">댓글 작성</button>
					</form>
					<?php else: ?>
					<p>댓글을 작성하려면 <a href="login.php">로그인</a> 해주세요.</p>
					<?php endif; ?>

				</div>

				<a href="index.php">← 목록으로</a>

			</div>
		</div>
	</div>

</body>
</html>

<?php
	$stmt->close();
	$conn->close();
?>
