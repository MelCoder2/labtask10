<?php
// 1. Process Logic First (Deletes, Updates, Inserts)
require 'config.php';
require 'insert.php';
require 'update.php';
require 'delete.php';

// 2. Fetch the data via the JOIN inside select.php
require 'select.php'; 

// CHECK IF EDIT MODE
$editUser = null;
if (isset($_GET['edit'])) {
    $target_id = $_GET['edit'];
    foreach ($users as $u) {
        if ($u['users_id'] == $target_id) {
            $editUser = $u;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Simple PDO CRUD</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 800px;
      margin: 40px auto;
      padding: 0 20px;
      background: #f5f5f5;
      color: #333;
    }

    h2 { color: #222; }
    h3 { color: #444; margin-top: 30px; }

    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      font-size: 13px;
    }

    input[type="text"],
    input[type="email"],
    input[type="number"] {
      width: 100%;
      padding: 8px 10px;
      margin-top: 4px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      box-sizing: border-box;
    }

    input:focus {
      outline: none;
      border-color: #4a90e2;
    }

    button {
      margin-top: 15px;
      padding: 9px 20px;
      background: #4a90e2;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      cursor: pointer;
    }

    button:hover { background: #357abd; }

    a { color: #4a90e2; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid #ddd;
    }

    th {
      background: #4a90e2;
      color: white;
      padding: 10px 14px;
      text-align: left;
      font-size: 13px;
    }

    td { padding: 10px 14px; border-bottom: 1px solid #eee; font-size: 14px; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #f9f9f9; }

    .del { color: #e74c3c; }
  </style>
</head>
<body>

<h2>Simple PDO CRUD</h2>

<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>

<form method="POST">
  <?php if (!empty($editUser)): ?>
    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
  <?php endif; ?>

  <label>Name:</label>
  <input type="text" name="name" value="<?= $editUser ? $editUser['name'] : '' ?>" required>

  <label>Email:</label>
  <input type="email" name="email" value="<?= $editUser ? $editUser['email'] : '' ?>" required>

  <label>Product:</label>
  <input type="text" name="product" value="<?= $editUser ? $editUser['product'] : '' ?>" placeholder="Product" required>

  <label>Amount:</label>
  <input type="number" step="0.01" name="amount" value="<?= $editUser ? $editUser['amount'] : '' ?>" placeholder="Amount" required>

  <br>
  <?php if (!empty($editUser)): ?>
    <button type="submit" name="update">Update</button>
    <a href="landing.php" style="margin-left:10px;">Cancel</a>
  <?php else: ?>
    <button type="submit" name="add">Add</button>
  <?php endif; ?>
</form>

<h3>User List (Joined Data)</h3>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Product</th>
    <th>Amount</th>
    <th>Action</th>
  </tr>

  <?php foreach ($users as $user): ?>
  <tr>
    <td><?= $user['users_id'] ?></td>
    <td><?= $user['name'] ?></td>
    <td><?= $user['email'] ?></td>
    <td><?= $user['product'] ?></td>
    <td><?= $user['amount'] ?></td>
    <td>
      <a href="?edit=<?= $user['users_id'] ?>">Edit</a> | 
      <a href="?delete=<?= $user['users_id'] ?>" class="del" onclick="return confirm('Delete this user?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>