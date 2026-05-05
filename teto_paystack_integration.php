<?php
// ============================================
// TETO SCHOOLS - PAYSTACK INTEGRATION (FIXED)
// ============================================

// Start session
session_start();

// Include database config (constants are defined here)
require_once 'includes/db_config.php';

// Check if constants are already defined before defining them
if (!defined('PAYSTACK_SECRET_KEY')) {
    define('PAYSTACK_SECRET_KEY', 'sk_test_demo_123456789');
}
if (!defined('PAYSTACK_PUBLIC_KEY')) {
    define('PAYSTACK_PUBLIC_KEY', 'pk_test_demo_123456789');
}

// Handle payment initialization
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_fees'])) {
    $student_id = $_POST['student_id'] ?? 1;
    $amount = $_POST['amount'] ?? 87500;
    $email = $_POST['email'] ?? 'parent@example.com';
    
    // Store payment details in session for callback
    $_SESSION['payment_amount'] = $amount;
    $_SESSION['payment_student_id'] = $student_id;
    
    // For demo, just show success
    $demo_payment = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fees Online - Teto Schools</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --teto-green: #0a4b33;
            --teto-gold: #c97e0a;
        }
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
        }
        .payment-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .school-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .school-header h2 {
            color: var(--teto-green);
            font-weight: 800;
        }
        .amount-display {
            background: linear-gradient(135deg, var(--teto-green), var(--teto-gold));
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
        }
        .amount-display .label {
            font-size: 14px;
            opacity: 0.9;
        }
        .amount-display .value {
            font-size: 32px;
            font-weight: 800;
        }
        .payment-method {
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            border-color: var(--teto-green);
            transform: translateX(5px);
        }
        .payment-method.selected {
            border-color: var(--teto-green);
            background: #f0fff4;
        }
        .btn-pay {
            background: var(--teto-green);
            color: white;
            border-radius: 50px;
            padding: 15px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }
        .btn-pay:hover {
            background: #063a27;
            transform: translateY(-2px);
        }
        .demo-badge {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #f0ad4e;
            color: #333;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
        }
        .loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }
        .test-card-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            border: 1px dashed #dee2e6;
        }
    </style>
</head>
<body>

<div class="payment-container">
    <div class="payment-card">
        <div class="school-header">
            <i class="fas fa-school fa-3x" style="color: var(--teto-green);"></i>
            <h2>TETO SCHOOLS</h2>
            <p class="text-muted">Yenagoa, Bayelsa State</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5>Payment Successful!</h5>
                <p>Your child's results have been unlocked.</p>
                <a href="teto_complete_system.php" class="btn btn-success mt-2">Return to Portal</a>
            </div>
        <?php elseif (isset($_GET['cancelled'])): ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-times-circle fa-2x mb-2"></i>
                <h5>Payment Cancelled</h5>
                <p>You can try again anytime.</p>
                <a href="teto_complete_system.php" class="btn btn-warning mt-2">Back to Portal</a>
            </div>
        <?php else: ?>
        
        <div class="amount-display">
            <div class="label">OUTSTANDING BALANCE</div>
            <div class="value">₦87,500.00</div>
            <div class="label">Student: Chidi Okonkwo (JSS 3A)</div>
            <div class="label small">Due Date: March 30, 2025</div>
        </div>

        <div class="alert alert-warning">
            <i class="fas fa-lock"></i> <strong>Note:</strong> Results are currently BLOCKED until payment is completed. Once paid, report card will be available immediately.
        </div>

        <h5 class="mb-3">Select Payment Method</h5>

        <div class="payment-method" onclick="selectMethod('card')" id="method-card">
            <div class="d-flex align-items-center">
                <i class="fas fa-credit-card fa-2x me-3" style="color: #0a4b33;"></i>
                <div>
                    <strong>Card Payment</strong><br>
                    <small class="text-muted">Visa, Mastercard, Verve</small>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-check-circle" style="color: #0a4b33; display: none;" id="card-check"></i>
                </div>
            </div>
        </div>

        <div class="payment-method" onclick="selectMethod('bank')" id="method-bank">
            <div class="d-flex align-items-center">
                <i class="fas fa-university fa-2x me-3" style="color: #0a4b33;"></i>
                <div>
                    <strong>Bank Transfer</strong><br>
                    <small class="text-muted">Instant bank transfer</small>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-check-circle" style="color: #0a4b33; display: none;" id="bank-check"></i>
                </div>
            </div>
        </div>

        <div class="payment-method" onclick="selectMethod('ussd')" id="method-ussd">
            <div class="d-flex align-items-center">
                <i class="fas fa-mobile-alt fa-2x me-3" style="color: #0a4b33;"></i>
                <div>
                    <strong>USSD Code</strong><br>
                    <small class="text-muted">Pay with any phone</small>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-check-circle" style="color: #0a4b33; display: none;" id="ussd-check"></i>
                </div>
            </div>
        </div>

        <div class="payment-method" onclick="selectMethod('qr')" id="method-qr">
            <div class="d-flex align-items-center">
                <i class="fas fa-qrcode fa-2x me-3" style="color: #0a4b33;"></i>
                <div>
                    <strong>QR Code</strong><br>
                    <small class="text-muted">Scan to pay</small>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-check-circle" style="color: #0a4b33; display: none;" id="qr-check"></i>
                </div>
            </div>
        </div>

        <button class="btn btn-pay" id="payButton" onclick="processPayment()">
            <i class="fas fa-credit-card"></i> Pay ₦87,500
        </button>

        <div class="loading" id="loading">
            <div class="spinner-border text-success" role="status"></div>
            <p class="mt-2">Processing payment...</p>
        </div>

        <div class="test-card-info">
            <i class="fas fa-info-circle"></i> <strong>Demo Mode - Test Card</strong><br>
            Card Number: <code>4084 0840 8408 4081</code><br>
            Expiry: Any future date | CVV: 408<br>
            OTP: 123456 (if requested)
        </div>

        <?php endif; ?>
    </div>
</div>

<div class="demo-badge">
    <i class="fas fa-flask"></i> DEMO MODE - Test Payment Only
</div>

<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
let selectedMethod = 'card';

function selectMethod(method) {
    selectedMethod = method;
    
    // Reset all checkmarks
    document.querySelectorAll('.payment-method .fa-check-circle').forEach(icon => {
        icon.style.display = 'none';
    });
    
    // Show checkmark for selected
    document.getElementById(`${method}-check`).style.display = 'block';
    
    // Update button text
    const button = document.getElementById('payButton');
    const methodNames = {
        card: 'Pay with Card',
        bank: 'Pay with Bank Transfer',
        ussd: 'Pay with USSD',
        qr: 'Pay with QR Code'
    };
    button.innerHTML = `<i class="fas fa-credit-card"></i> ${methodNames[method]}`;
}

function processPayment() {
    // Show loading
    document.getElementById('loading').style.display = 'block';
    document.getElementById('payButton').disabled = true;
    
    // Simulate payment processing
    setTimeout(() => {
        document.getElementById('loading').style.display = 'none';
        
        // For demo, show success message
        if (selectedMethod === 'card') {
            alert('✅ DEMO: Payment successful!\n\nCard: ****4081\nAmount: ₦87,500\nReference: TETO_' + Date.now() + '\n\nYour child\'s results have been UNLOCKED.');
            window.location.href = 'teto_paystack_integration.php?success=1';
        } else if (selectedMethod === 'bank') {
            alert('🏦 DEMO: Bank Transfer initiated!\n\nBank: GTBank\nAccount: 0123456789\nAccount Name: Teto Schools\nAmount: ₦87,500\n\nUpload receipt to complete payment.');
        } else if (selectedMethod === 'ussd') {
            alert('📱 DEMO: Dial *402*087500*0123456789# on your phone to complete payment.');
        } else {
            alert('📱 DEMO: Scan QR code to complete payment. Payment ID: TETO_' + Date.now());
        }
        
        document.getElementById('payButton').disabled = false;
    }, 1500);
}

// Real Paystack Integration (if you have real keys)
function payWithPaystack() {
    let handler = PaystackPop.setup({
        key: 'pk_test_demo_123456789',
        email: 'parent@example.com',
        amount: 8750000, // 87,500 * 100 (in kobo)
        currency: 'NGN',
        ref: 'TETO_' + Math.floor((Math.random() * 1000000000) + 1),
        callback: function(response) {
            alert('Payment complete! Reference: ' + response.reference);
            window.location.href = 'teto_paystack_integration.php?success=1';
        },
        onClose: function() {
            alert('Payment window closed.');
        }
    });
    handler.openIframe();
}
</script>

</body>
</html>