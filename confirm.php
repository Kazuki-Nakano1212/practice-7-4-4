<?php
$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];
?>
<input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
<button type="button" onclick="history.back()">戻る</button>

<table border="1">
    <tr>
        <th>お名前</th>
        <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
    </tr>
    <tr>
        <th>メールアドレス</th>
        <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
    </tr>
    <tr>
        <th>年齢</th>
        <td><?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></td>
    </tr>
</table>

<form action="complete.php" method="post">
    <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">

    <p>
        <button type="button" onclick="history.back()">戻る</button>
        <button type="submit">登録する</button>