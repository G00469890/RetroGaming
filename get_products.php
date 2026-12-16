
$stmt = $conn->prepare(query: "INSERT INTO Order_Items (order_id, merchdanise_id, quantity, subtotal) VALUES (?,?,?,?)");
