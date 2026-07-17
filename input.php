<form action="confirm.php" method="post">
    <p>
        <label>お名前：</label>
        <input type="text" name="name" required>
    </p>
    <p>
        <label>メールアドレス：</label>
        <input type="text" name="email" required>
    </p>
    <p>
        <label>年齢：</label>
        <input type="number" name="age" min="0" max="120" required>
    </p>
    <button type="submit">確認画面へ</button>
</form>