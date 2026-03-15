<?php
require 'connectdb.php'; // Ensure your database connection file is included

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate invoice ID
    if (isset($_POST['invoice_id']) && is_numeric($_POST['invoice_id'])) {
        $invoice_id = intval($_POST['invoice_id']);
    } else {
        die("Invalid invoice ID.");
    }

    // Validate order status
    if (isset($_POST['order_status']) && in_array($_POST['order_status'], ['Not Yet Started', 'In Progress', 'Finished'])) {
        $order_status = htmlspecialchars($_POST['order_status']);
    } else {
        die("Invalid order status.");
    }

    // Fetch current order status to ensure valid transition
    $stmt = $pdo->prepare("SELECT order_status FROM tbl_invoice WHERE invoice_id = :invoice_id");
    $stmt->execute([ ':invoice_id' => $invoice_id ]);
    $current_status = $stmt->fetchColumn();

    // Handle business rules for status transition
    if ($current_status === "In Progress" && $order_status !== "Finished") {
        die("Cannot revert from 'In Progress' to previous statuses.");
    }

    if ($current_status === "Finished" && $order_status !== "In Progress") {
        die("Cannot change 'Finished' unless it is back to 'In Progress' with a reason.");
    }

    // Update the status in the database
    $stmt = $pdo->prepare("UPDATE tbl_invoice SET order_status = :order_status WHERE invoice_id = :invoice_id");
    $stmt->execute([ ':order_status' => $order_status, ':invoice_id' => $invoice_id ]);

    // Redirect with success message
    header("Location: orderlist.php?status_updated=true");
    exit;
}
?>
