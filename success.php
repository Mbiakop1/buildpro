<?php
require "includes/common.php";
require "includes/mail_config.php";
require "includes/mail_sender.php";
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$items = [];
$sum = 0;
$orderNumber = 'BPS' . time();
$orderDate = date('Y-m-d H:i:s');
$userEmail = isset($_SESSION['email']) ? $_SESSION['email'] : 'Guest';
$userPhone = 'N/A';

function sendConfirmationEmail($to, $orderNumber, $orderDate, $items, $sum, $userPhone) {
    $subject = "BuildPro Supplies Order Confirmation #$orderNumber";
    $companyPhone = "+237 680 703 714";
    $companyEmail = "mbiakopclinton@gmail.com";
    $message = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Order Confirmation</title></head><body style="font-family: Arial, sans-serif; background:#f4f7fb; padding:20px; color:#333;">';
    $message .= '<div style="max-width:700px; margin:0 auto; background:#ffffff; border-radius:8px; box-shadow:0 8px 20px rgba(0,0,0,.08); overflow:hidden;">';
    $message .= '<div style="background:#0d6efd; color:#fff; padding:24px 30px; text-align:center;"><h1 style="margin:0;font-size:28px;">BuildPro Supplies</h1><p style="margin:8px 0 0;font-size:16px;">Order Confirmation</p></div>';
    $message .= '<div style="padding:30px 35px;">';
    $message .= '<p style="font-size:16px; line-height:1.6;">Hello,<br>We have received your order and will call you shortly to arrange delivery.</p>';
    $message .= '<p style="font-size:16px; line-height:1.6; font-weight:600;">Order #: ' . htmlspecialchars($orderNumber) . '<br>Date: ' . htmlspecialchars($orderDate) . '</p>';
    $message .= '<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-top:20px;">';
    $message .= '<thead><tr style="background:#0d6efd; color:#fff;"><th style="padding:12px 10px;text-align:left;">#</th><th style="padding:12px 10px;text-align:left;">Item Name</th><th style="padding:12px 10px;text-align:right;">Price (CFA)</th></tr></thead>';
    $message .= '<tbody>';
    foreach ($items as $index => $item) {
        $message .= '<tr><td style="padding:12px 10px;border-bottom:1px solid #e9ecef;">' . ($index + 1) . '</td>';
        $message .= '<td style="padding:12px 10px;border-bottom:1px solid #e9ecef;">' . htmlspecialchars($item['Name']) . '</td>';
        $message .= '<td style="padding:12px 10px;text-align:right;border-bottom:1px solid #e9ecef;">' . number_format($item['Price'], 0) . '</td></tr>';
    }
    $message .= '<tr><td colspan="2" style="padding:12px 10px;font-weight:700;">Total Due</td><td style="padding:12px 10px;text-align:right;font-weight:700;">' . number_format($sum, 0) . '</td></tr>';
    $message .= '</tbody></table>';
    $message .= '<div style="display:flex; flex-wrap:wrap; gap:16px; margin-top:24px;">';
    $message .= '<div style="flex:1 1 45%; padding:18px; border:1px solid #e9ecef; border-radius:8px; background:#f8f9fa;"><h4 style="margin-top:0;">BuildPro Supplies</h4><p style="margin:0 0 8px;">Phone: ' . htmlspecialchars($companyPhone) . '</p><p style="margin:0;">Email: <a href="mailto:' . htmlspecialchars($companyEmail) . '" style="color:#0d6efd;text-decoration:none;">' . htmlspecialchars($companyEmail) . '</a></p></div>';
    $message .= '<div style="flex:1 1 45%; padding:18px; border:1px solid #e9ecef; border-radius:8px; background:#f8f9fa;"><h4 style="margin-top:0;">Your Contact</h4><p style="margin:0 0 8px;">Phone: ' . htmlspecialchars($userPhone) . '</p><p style="margin:0;">Email: ' . htmlspecialchars($to) . '</p></div>';
    $message .= '</div>';
    $message .= '<p style="margin-top:24px;font-size:14px;color:#6c757d;">Thank you for shopping with BuildPro Supplies. Our team will call you shortly to confirm delivery details.</p>';
    $message .= '</div></div></body></html>';

    $sent = send_html_mail($to, $subject, $message);
    if (!$sent) {
        error_log('Failed to send order confirmation email to ' . $to);
    }
}

if ($user_id) {
    $query = "SELECT products.price AS Price, products.name AS Name, products.id FROM users_products JOIN products ON users_products.item_id = products.id WHERE users_products.user_id='$user_id' AND status='Added To Cart'";
    $result = mysqli_query($con, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
            $sum += $row['Price'];
        }
        $userQuery = "SELECT email_id, phone FROM users WHERE id='$user_id' LIMIT 1";
        $userResult = mysqli_query($con, $userQuery);
        if ($userResult && mysqli_num_rows($userResult) === 1) {
            $userRow = mysqli_fetch_assoc($userResult);
            $userEmail = $userRow['email_id'];
            $userPhone = $userRow['phone'];
        }
        $update = "UPDATE users_products SET status='Confirmed' WHERE user_id='$user_id' AND status='Added To Cart'";
        mysqli_query($con, $update);
        sendConfirmationEmail($userEmail, $orderNumber, $orderDate, $items, $sum, $userPhone);
        $_SESSION['last_receipt'] = [
            'order_number' => $orderNumber,
            'order_date' => $orderDate,
            'items' => $items,
            'total' => $sum,
            'email' => $userEmail,
            'phone' => $userPhone,
        ];
    }
}

if (empty($items) && isset($_SESSION['last_receipt'])) {
    $receipt = $_SESSION['last_receipt'];
    $orderNumber = $receipt['order_number'];
    $orderDate = $receipt['order_date'];
    $items = $receipt['items'];
    $sum = $receipt['total'];
    $userEmail = isset($receipt['email']) ? $receipt['email'] : $userEmail;
    $userPhone = isset($receipt['phone']) ? $receipt['phone'] : $userPhone;
}

$receiptFileName = "BuildPro_Receipt_" . $orderNumber . ".pdf";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BuildPro Supplies | Building Materials Store</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" >
    <link href='https://fonts.googleapis.com/css?family=Delius Swash Caps' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Andika' rel='stylesheet'>
    <link rel="stylesheet" href="style.css?v=2">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <?php
include 'includes/header_menu.php';
?>
    <div class="container-fluid mt-5 pt-5" id="content" style="margin-bottom:200px">
        <div class="col-md-10 mx-auto">
            <?php if (count($items) > 0) { ?>
                <div id="receiptCard" class="card p-4 shadow-sm">
                    <h3 class="text-center text-primary">Order Confirmed</h3>
                    <p class="text-center text-secondary">Receipt #: <?php echo $orderNumber; ?> | Date: <?php echo $orderDate; ?></p>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Item Name</th>
                                    <th>Price (CFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $index => $item) { ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($item['Name']); ?></td>
                                        <td><?php echo number_format($item['Price'], 0); ?></td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <td></td>
                                    <td class="font-weight-bold">Total Due</td>
                                    <td class="font-weight-bold"><?php echo number_format($sum, 0); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>BuildPro Supplies</h5>
                            <p class="mb-1">Phone: +237 680 703 714</p>
                            <p class="mb-0">Email: mbiakopclinton@gmail.com</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Your Contact</h5>
                            <p class="mb-1">Phone: <?php echo htmlspecialchars($userPhone); ?></p>
                            <p class="mb-0">Email: <?php echo htmlspecialchars($userEmail); ?></p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button id="downloadReceipt" class="btn btn-success mr-2">Download Receipt</button>
                        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
            <?php } else { ?>
                <div class="alert alert-info text-center">
                    No order items were found. Please add products to your cart and confirm again.
                </div>
            <?php } ?>
        </div>
    </div>
         <!-- footer-->
         <?php include 'includes/footer.php'?>
        <!--footer ends-->
</body>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
  $('[data-toggle="popover"]').popover();
});
$(document).ready(function() {

if(window.location.href.indexOf('#login') != -1) {
  $('#login').modal('show');
}

});
</script>
<?php if (isset($_GET['error'])) {$z = $_GET['error'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
$('#signup').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";}?>
<?php if (isset($_GET['errorl'])) {$z = $_GET['errorl'];
    echo "<script type='text/javascript'>
$(document).ready(function(){
$('#login').modal('show');
});
</script>";
    echo "<script type='text/javascript'>alert('" . $z . "')</script>";}?>
<script>
var receiptFileName = <?php echo json_encode($receiptFileName); ?>;
function downloadReceipt() {
    var element = document.getElementById('receiptCard');
    if (!element) {
        alert('Receipt area not found.');
        return;
    }
    var opt = {
        margin: 10,
        filename: receiptFileName,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('downloadReceipt');
    if (btn) {
        btn.addEventListener('click', downloadReceipt);
    }
});
</script>
</html>