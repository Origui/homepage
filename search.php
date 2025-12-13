<?php
	session_start();

	$keyword = trim($_GET['keyword'] ?? '');

	$conn = new mysqli("localhost", "root", "", "userdb");
	$conn->set_charset("utf8");

	if ($conn->connect_error) {
		die("DB 연결 실패");
	}

	$postList = [];

	if ($keyword !== "") {
		$stmt = $conn->prepare(
			"SELECT id, title, writer FROM posts WHERE title LIKE ? ORDER BY id DESC"
		);
		$like = "%" . $keyword . "%";
		$stmt->bind_param("s", $like);
		$stmt->execute();
		$result = $stmt->get_result();

		while ($row = $result->fetch_assoc()) {
			$postList[] = $row;
		}

		$stmt->close();
	}

	$conn->close();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>카페 게시판</title>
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
		table {
			width: 100%;
			background: white;
			border-collapse: collapse;
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 1px 8px rgba(0,0,0,0.04);
		}
		th {
			background-color: #f4f4f4;
			padding: 14px;
		}
		td {
			padding: 14px;
			border-bottom: 1px solid #eee;
		}
		tr:hover td {
			background-color: #f7f8f9;
		}
    </style>
</head>
<body>

	<div class="header-wrapper">
		<div class="header-row">
			<h1><a href="index.php">☕ 카페 게시판</a></h1>
			<div class="top-menu">
				<?php if (isset($_SESSION['username'])): ?>
					<strong><?= $_SESSION['username'] ?></strong>님 환영합니다!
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
				<img src="images/1.png" width="100">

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
				<h2>검색 결과: '<?= htmlspecialchars($keyword) ?>'</h2>

				<table>
				<thead>
				<tr>
					<th>번호</th>
					<th>제목</th>
					<th>작성자</th>
				</tr>
				</thead>
				<tbody>
				<?php if (empty($postList)): ?>
				<tr>
					<td colspan="3" style="text-align:center;">검색 결과가 없습니다.</td>
				</tr>
				<?php else: ?>
				<?php $num = 1; foreach ($postList as $post): ?>
				<tr>
					<td><?= $num++ ?></td>
					<td>
						<a href="view.php?id=<?= $post['id'] ?>">
							<?= htmlspecialchars($post['title']) ?>
						</a>
					</td>
					<td><?= htmlspecialchars($post['writer']) ?></td>
				</tr>
				<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
				</table>

				<a href="board.php">전체 게시판으로 돌아가기</a>
			</div>

		</div>
	</div>

</body>
</html>
