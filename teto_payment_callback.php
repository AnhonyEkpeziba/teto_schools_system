<?php
// =============================================
// PAYSTACK WEBHOOK HANDLER
// Set this URL in your Paystack dashboard
// =============================================

require_once 'includes/db_config.php';

// Log incoming webhook for debugging
$log = fopen('payment_webhook.log', 'a');
fwrite($log, date('Y-m-d H:i:s') . " - Webhook received\n");
fwrite($log, file_get_contents('php://input') . "\n\n");
fclose($log);

$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['event'])) {
    if ($input['event'] === 'charge.success') {
        $reference = $input['data']['reference'];
        $amount = $input['data']['amount'] / 100; // Convert from kobo
        $metadata = $input['data']['metadata'];
        $student_id = $metadata['student_id'];
        $student_name = $metadata['student_name'];
        
        // Update fee record
        $stmt = $pdo->prepare("UPDATE fee_records SET amount_paid = amount_paid + ?, last_payment_date = NOW() WHERE student_id = ? AND term = 'Second Term' AND year = 2025");
        $stmt->execute([$amount, $student_id]);
        
        // Check if now fully paid
        $stmt = $pdo->prepare("SELECT balance FROM fee_records WHERE student_id = ? AND term = 'Second Term'");
        $stmt->execute([$student_id]);
        $balance = $stmt->fetchColumn();
        
        if ($balance <= 0) {
            // Update status
            $stmt = $pdo->prepare("UPDATE fee_records SET status = 'paid' WHERE student_id = ?");
            $stmt->execute([$student_id]);
            
            // Unlock results
            $stmt = $pdo->prepare("UPDATE results SET is_blocked = FALSE WHERE student_id = ?");
            $stmt->execute([$student_id]);
            
            // Send WhatsApp notification
            $stmt = $pdo->prepare("SELECT parent_phone, parent_name, name FROM students WHERE id = ?");
            $stmt->execute([$student_id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Queue WhatsApp message (you'll implement actual sending)
            $whatsapp_message = "✅ RESULTS UNLOCKED - Teto Schools\n\n";
            $whatsapp_message .= "Dear {$student['parent_name']},\n\n";
            $whatsapp_message .= "Payment of ₦" . number_format($amount, 2) . " received successfully.\n";
            $whatsapp_message .= "Your child's results are now AVAILABLE.\n\n";
            $whatsapp_message .= "Download: https://your-domain.com/teto_download_report.php?student_id={$student_id}\n\n";
            $whatsapp_message .= "Thank you for your prompt payment.\n";
            $whatsapp_message .= "_- Teto Schools Bursary_";
            
            // Log WhatsApp message
            $stmt = $pdo->prepare("INSERT INTO communication_logs (student_id, parent_phone, student_name, message_type, message_content, channel) VALUES (?, ?, ?, 'result_unlock', ?, 'whatsapp')");
            $stmt->execute([$student_id, $student['parent_phone'], $student['name'], $whatsapp_message]);
        }
        
        // Log successful payment
        $log = fopen('payment_success.log', 'a');
        fwrite($log, date('Y-m-d H:i:s') . " - Payment: ₦$amount from Student ID $student_id ($student_name)\n");
        fclose($log);
        
        http_response_code(200);
        echo "Webhook processed successfully";
    } else {
        http_response_code(200);
        echo "Event not handled: " . $input['event'];
    }
} else {
    http_response_code(400);
    echo "Invalid webhook payload";
}
?>