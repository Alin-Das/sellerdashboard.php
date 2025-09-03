<?php include "db.php"; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Seller Dashboard</title>
  <style>
    body{font-family:Arial;
      background:#f5f5f5;
      padding:20px;
    }
    .card{background:#fff;
      padding:20px;
      margin:20px 0;
      border-radius:8px;
      box-shadow:0 2px 5px rgba(0,0,0,0.1);
    }
    table{width:100%;
      border-collapse:collapse;
    }
    th,td{padding:10px;
      border:1px solid #ddd;
      text-align:left;}
    .btn{padding:6px 10px;
      text-decoration:none;
      background:#007bff;
      color:#fff;
      border-radius:4px;
    }
    .btn-red{background:#dc3545;
    }
  </style>
</head>
<body>
  <h1>Seller Dashboard</h1>
  <a class="btn" href="addproduct.php">+ Add Product</a>

  <div class="card">
    <h2>Products</h2>
    <table>
      <tr><th>ID</th><th>Title</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
      <?php
      $result = $conn->query("SELECT * FROM products");
      while($row = $result->fetch_assoc()){
        echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['title']}</td>
          <td>{$row['price']}</td>
          <td>{$row['stock']}</td>
          <td>
            <a class='btn' href='edit_product.php?id={$row['id']}'>Edit</a>
            <a class='btn btn-red' href='delete_product.php?id={$row['id']}'>Delete</a>
          </td>
        </tr>";
      }
      ?>
    </table>
  </div>

  <div class="card">
    <h2>Orders</h2>
    <table>
      <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Quantity</th><th>Total</th><th>Status</th></tr>
      <?php
      $result = $conn->query("SELECT o.*, p.title FROM orders o JOIN products p ON o.product_id=p.id");
      while($row = $result->fetch_assoc()){
        echo "<tr>
          <td>{$row['order_id']}</td>
          <td>{$row['customer']}</td>
          <td>{$row['title']}</td>
          <td>{$row['quantity']}</td>
          <td>{$row['total']}</td>
          <td>{$row['status']}</td>
        </tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
