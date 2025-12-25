<?php include "db.php"; ?>

<h2>Simple CRUD Docker</h2>

<form method="POST" action="create.php">
    <input type="text" name="name" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Tambah</button>
</form>

<hr>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Hapus</a>
        </td>
    </tr>";
}
?>
</table>
