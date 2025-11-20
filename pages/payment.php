<?php
/**
 * Payment Processing Page - Handles Paystack and Stripe payments
 */

session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['order']) || !isset($_SESSION['customer'])) {
    header('Location: cart.php');
    exit;
}

$order = $_SESSION['order'];
$customer = $_SESSION['customer'];
$total = $order['total'] * 1.075; // Including tax
$payment_method = $customer['payment_method'];

// Handle payment status
$payment_verified = false;
$payment_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_payment'])) {
    $reference = $_POST['reference'] ?? '';
    
    // Verify Paystack payment
    if ($payment_method === 'paystack') {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/$reference",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
                "Cache-Control: no-cache",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if (!$err) {
            $data = json_decode($response, true);
            if ($data['status'] && $data['data']['status'] === 'success') {
                $payment_verified = true;
                $payment_message = 'Payment verified successfully!';
                
                // Update order in database
                $db = Database::getInstance();
                $order_id = $order['order_id'];
                $db->query("UPDATE orders SET payment_status = 'completed' WHERE id = $order_id");
            }
        }
    }
}

// Set current page
$page = 'payment';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Payment - Nosyfrag">
    <title>Payment - Nosyfrag</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Complete Payment</h1>
        </div>
    </section>

    <section class="payment-section" style="padding: 60px 0;">
        <div class="container">
            <?php if ($payment_verified): ?>
                <div class="payment-success" style="text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="font-size: 60px; color: #27ae60; margin-bottom: 20px;">✓</div>
                    <h2 style="color: #27ae60; margin-bottom: 15px;">Payment Successful!</h2>
                    <p style="font-size: 16px; color: #666; margin-bottom: 20px;">
                        Thank you for your purchase. Your order has been confirmed.
                    </p>
                    
                    <div style="background: #f5f1ed; padding: 30px; border-radius: 10px; margin-bottom: 30px; text-align: left;">
                        <h3 style="margin-bottom: 15px;">Order Details</h3>
                        <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                        <p><strong>Total Amount:</strong> ₦<?php echo number_format($total, 2); ?></p>
                        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($customer['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></p>
                        <p style="margin-top: 15px; font-size: 14px; color: #666;">
                            A confirmation email has been sent to <?php echo htmlspecialchars($customer['email']); ?>
                        </p>
                    </div>

                    <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 30px; font-size: 14px;">
                        <p><strong>📦 Next Steps:</strong></p>
                        <p>Your order will be prepared and shipped within 2-3 business days. You'll receive a tracking number via email.</p>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <a href="../index.php" class="btn btn-primary">Return to Home</a>
                        <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                    </div>
                </div>
            <?php else: ?>
                <div style="max-width: 600px; margin: 0 auto;">
                    <h2 style="margin-bottom: 30px; text-align: center;">Choose Payment Method</h2>

                    <div style="background: #f5f1ed; padding: 30px; border-radius: 10px; margin-bottom: 30px;">
                        <h3 style="margin-bottom: 15px;">Order Summary</h3>
                        <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                        <p><strong>Total Amount:</strong> <strong style="color: #d4af37; font-size: 20px;">₦<?php echo number_format($total, 2); ?></strong></p>
                    </div>

                    <?php if ($payment_method === 'paystack'): ?>
                        <div style="background: white; padding: 30px; border-radius: 10px; border: 2px solid #d4af37;">
                            <h3 style="margin-bottom: 20px; color: #d4af37;">Paystack Payment</h3>
                            <p style="margin-bottom: 20px; color: #666;">Click the button below to complete your payment securely through Paystack.</p>
                            
                            <form method="POST" style="display: none;" id="paystackForm">
                                <input type="hidden" name="verify_payment" value="1">
                                <input type="hidden" name="reference" id="reference">
                            </form>

                            <button class="btn btn-primary btn-large btn-block" id="payBtn" style="margin-bottom: 15px;">
                                Pay ₦<?php echo number_format($total, 2); ?> with Paystack
                            </button>
                        </div>
                    <?php elseif ($payment_method === 'stripe'): ?>
                        <div style="background: white; padding: 30px; border-radius: 10px; border: 2px solid #635bff;">
                            <h3 style="margin-bottom: 20px; color: #635bff;">Stripe Payment</h3>
                            <p style="margin-bottom: 20px; color: #666;">
                                Stripe integration coming soon. Please use Paystack for now.
                            </p>
                            <a href="checkout.php" class="btn btn-secondary btn-large btn-block">Change Payment Method</a>
                        </div>
                    <?php else: ?>
                        <div style="background: white; padding: 30px; border-radius: 10px; border: 2px solid #8b7355;">
                            <h3 style="margin-bottom: 20px; color: #8b7355;">Bank Transfer</h3>
                            <p style="margin-bottom: 20px; color: #666;">
                                Bank details will be sent to your email. Please complete the transfer and reply with proof of payment.
                            </p>
                            <div style="background: #f5f1ed; padding: 15px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                                <p><strong>Bank Name:</strong> First Bank Nigeria</p>
                                <p><strong>Account Name:</strong> Nosyfrag Ltd</p>
                                <p><strong>Account Number:</strong> 3123456789</p>
                                <p><strong>Amount:</strong> ₦<?php echo number_format($total, 2); ?></p>
                            </div>
                            <p style="color: #666; font-size: 14px;">Confirmation email has been sent with complete details.</p>
                        </div>
                    <?php endif; ?>

                    <div style="margin-top: 30px; text-align: center;">
                        <a href="checkout.php" class="btn btn-secondary">Back to Checkout</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <?php if ($payment_method === 'paystack' && !$payment_verified): ?>
        <script src="https://js.paystack.co/v1/inline.js"></script>
        <script>
            const payBtn = document.getElementById('payBtn');
            const email = "<?php echo htmlspecialchars($customer['email']); ?>";
            const amount = <?php echo (int)($total * 100); ?>; // Amount in kobo
            const reference = "<?php echo htmlspecialchars($order['order_number']); ?>";

            payBtn.addEventListener('click', function() {
                const handler = PaystackPop.setup({
                    key: '<?php echo PAYSTACK_PUBLIC_KEY; ?>',
                    email: email,
                    amount: amount,
                    ref: reference,
                    onClose: function() {
                        alert('Payment window closed.');
                    },
                    onSuccess: function(response) {
                        // Payment successful, verify the transaction
                        const form = document.getElementById('paystackForm');
                        document.getElementById('reference').value = response.reference;
                        form.submit();
                    }
                });
                handler.openIframe();
            });
        </script>
    <?php endif; ?>
</body>
</html>
