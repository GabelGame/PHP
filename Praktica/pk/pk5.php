<?php
// задание 1
/*
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `salary` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `users` (`id`, `name`, `age`, `salary`) VALUES
(1, 'user1', 23, 400),
(2, 'user2', 24, 500),
(3, 'user3', 25, 600);
*/

// задание 3
$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

foreach ($data as $elem) {
	echo '<div>';
		echo '<h2>' . $elem['name'] . '</h2>';
		echo '<p>';
			echo $elem['age'] . ' years, <b>' . $elem['salary'] . '$</b>';
		echo '</p>';
	echo '</div>';
}

// задание 4
$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

echo '<table>';
	echo '<tr>';
		echo '<th>id</th>';
		echo '<th>name</th>';
		echo '<th>age</th>';
		echo '<th>salary</th>';
	echo '</tr>';
	foreach ($data as $elem) {
		echo '<tr>';
			echo '<td>' . $elem['id'] . '</td>';
			echo '<td>' . $elem['name'] . '</td>';
			echo '<td>' . $elem['age'] . '</td>';
			echo '<td>' . $elem['salary'] . '</td>';
		echo '</tr>';
	}
echo '</table>';

// задание 5
if (isset($_GET['del'])) {
	$del = (int)$_GET['del'];
	$query = "DELETE FROM users WHERE id=$del";
	mysqli_query($link, $query) or die(mysqli_error($link));
}

// задание 6
if (isset($_GET['del'])) {
	$del = (int)$_GET['del'];
	$query = "DELETE FROM users WHERE id=$del";
	mysqli_query($link, $query) or die(mysqli_error($link));
}

$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

foreach ($data as $elem) {
	echo '<a href="?del=' . $elem['id'] . '">' . $elem['name'] . '</a><br>';
}

// задание 7
if (isset($_GET['del'])) {
	$del = (int)$_GET['del'];
	$query = "DELETE FROM users WHERE id=$del";
	mysqli_query($link, $query) or die(mysqli_error($link));
}

$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

echo '<ul>';
	foreach ($data as $elem) {
		echo '<li>' . $elem['name'] . ' <a href="?del=' . $elem['id'] . '">удалить</a></li>';
	}
echo '</ul>';

// задание 8
if (isset($_GET['del'])) {
	$del = (int)$_GET['del'];
	$query = "DELETE FROM users WHERE id=$del";
	mysqli_query($link, $query) or die(mysqli_error($link));
}

$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

echo '<table>';
	echo '<tr>';
		echo '<th>id</th>';
		echo '<th>name</th>';
		echo '<th>age</th>';
		echo '<th>salary</th>';
		echo '<th>delete</th>';
	echo '</tr>';
	foreach ($data as $elem) {
		echo '<tr>';
			echo '<td>' . $elem['id'] . '</td>';
			echo '<td>' . $elem['name'] . '</td>';
			echo '<td>' . $elem['age'] . '</td>';
			echo '<td>' . $elem['salary'] . '</td>';
			echo '<td><a href="?del=' . $elem['id'] . '">удалить</a></td>';
		echo '</tr>';
	}
echo '</table>';

// задание 9
$id = (int)$_GET['id'];
$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
$user = mysqli_fetch_assoc($result);
?>
<div>
	<p>
		имя: <span class="name"><?= $user['name'] ?></span>
	</p>
	<p>
		возраст: <span class="age"><?= $user['age'] ?></span>,
		зарплата: <span class="salary"><?= $user['salary'] ?>$</span>,
	</p>
</div>
<?php

// задание 10
$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

foreach ($data as $elem) {
	echo '<a href="show.php?id=' . $elem['id'] . '">' . $elem['name'] . '</a><br>';
}

// задание 11
if (!empty($_POST)) {
	$name = $_POST['name'];
	$age = $_POST['age'];
	$salary = $_POST['salary'];

	$query = "INSERT INTO users SET name='$name', age='$age', salary='$salary'";
	mysqli_query($link, $query) or die(mysqli_error($link));
}
?>
<form action="" method="POST">
	<input name="name">
	<input name="age">
	<input name="salary">
	<input type="submit">
</form>
<?php

// задание 12
if (!empty($_POST)) {
	$name = $_POST['name'];
	$age = $_POST['age'];
	$salary = $_POST['salary'];

	$query = "INSERT INTO users SET name='$name', age='$age', salary='$salary'";
	mysqli_query($link, $query) or die(mysqli_error($link));
}
?>
<form action="" method="POST">
	<input name="name" value="<?= $_POST['name'] ?? '' ?>">
	<input name="age" value="<?= $_POST['age'] ?? '' ?>">
	<input name="salary" value="<?= $_POST['salary'] ?? '' ?>">
	<input type="submit">
</form>
<?php

// задание 13
$id = (int)$_GET['id'];
$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
$user = mysqli_fetch_assoc($result);
?>
<form action="save.php?id=<?= $_GET['id'] ?>" method="POST">
	<input name="name" value="<?= $user['name'] ?>">
	<input name="age" value="<?= $user['age'] ?>">
	<input name="salary" value="<?= $user['salary'] ?>">
	<input type="submit">
</form>
<?php

// задание 14
$id = (int)$_GET['id'];
$name = $_POST['name'];
$age = $_POST['age'];
$salary = $_POST['salary'];

$query = "UPDATE users SET name='$name', age='$age', salary='$salary' WHERE id=$id";
mysqli_query($link, $query) or die(mysqli_error($link));

echo 'юзер успешно изменен!';

// задание 15
$query = "SELECT * FROM users";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);

echo '<ul>';
	foreach ($data as $elem) {
		echo '<li>' . $elem['name'] . ' <a href="edit.php?id=' . $elem['id'] . '">edit</a></li>';
	}
echo '</ul>';

// задание 16
$id = (int)$_GET['id'];

if (!empty($_POST)) {
	$name = $_POST['name'];
	$age = $_POST['age'];
	$salary = $_POST['salary'];

	$query = "UPDATE users SET name='$name', age='$age', salary='$salary' WHERE id=$id";
	mysqli_query($link, $query) or die(mysqli_error($link));
}

$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($link, $query) or die(mysqli_error($link));
$user = mysqli_fetch_assoc($result);
?>
<form action="" method="POST">
	<input name="name" value="<?= $user['name'] ?>">
	<input name="age" value="<?= $user['age'] ?>">
	<input name="salary" value="<?= $user['salary'] ?>">
	<input type="submit">
</form>
