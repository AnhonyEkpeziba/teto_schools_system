<?php
// =============================================
// WHATSAPP BUSINESS API INTEGRATION
// Sign up: https://business.facebook.com/wa
// =============================================

require_once 'includes/db_config.php';

class TetoWhatsAppBot {
    private $access_token;
    private $phone_number_id;
    private $api_version = 'v17.0';
    
    public function __construct() {
        // Replace with your actual credentials
        $this->access_token = 'YOUR_WHATSAPP_ACCESS_TOKEN';
        $this->phone_number_id = 'YOUR_PHONE_NUMBER_ID';
    }
    
    // Send boarding check-in notification
    public function sendBoardingAlert($to_number, $student_name, $house, $check_in_time) {
        $message = "🏫 *TETO SCHOOLS BOARDING ALERT*\n\n";
        $message .= "Dear Parent/Guardian,\n\n";
        $message .= "✅ *{$student_name}* has safely checked into *{$house}* boarding house.\n";
        $message .= "🕐 Time: {$check_in_time}\n";
        $message .= "🏠 Room: Assigned\n";
        $message .= "🩺 Health Status: Good\n\n";
        $message .= "Your child is in safe hands. We'll keep you updated.\n\n";
        $message .= "Reply *STATUS* to check wellness report.\n";
        $message .= "Reply *PERMIT* to request weekend exit.\n\n";
        $message .= "_- Teto Schools Administration_";
        
        return $this->sendWhatsAppMessage($to_number, $message);
    }
    
    // Send medical alert
    public function sendMedicalAlert($to_number, $student_name, $condition, $treatment) {
        $message = "🏥 *TETO SCHOOLS MEDICAL UPDATE*\n\n";
        $message .= "Dear Parent,\n\n";
        $message .= "Your child *{$student_name}* visited the school clinic:\n";
        $message .= "🤒 Condition: {$condition}\n";
        $message .= "💊 Treatment given: {$treatment}\n";
        $message .= "👨‍⚕️ Attended by: School Nurse\n\n";
        $message .= "Your child is resting and being monitored.\n";
        $message .= "Call sickbay on 080-XXX-XXXX for details.\n\n";
        $message .= "_- Health Unit, Teto Schools_";
        
        return $this->sendWhatsAppMessage($to_number, $message);
    }
    
    // Send fee reminder with payment link
    public function sendFeeReminder($to_number, $student_name, $balance, $due_date) {
        $payment_link = "https://your-domain.com/teto_paystack_integration.php";
        $message = "💰 *FEE REMINDER - TETO SCHOOLS*\n\n";
        $message .= "Dear Parent,\n\n";
        $message .= "Outstanding balance for *{$student_name}*: ₦" . number_format($balance, 2) . "\n";
        $message .= "📅 Due Date: {$due_date}\n\n";
        $message .= "⚠️ *IMPORTANT:* Report cards will be BLOCKED until payment is complete.\n\n";
        $message .= "🔗 Pay Online: {$payment_link}\n\n";
        $message .= "Or visit school bursary.\n\n";
        $message .= "_- Bursary Department, Teto Schools_";
        
        return $this->sendWhatsAppMessage($to_number, $message);
    }
    
    // Send result notification
    public function sendResultNotification($to_number, $student_name, $term, $grade_summary) {
        $result_link = "https://your-domain.com/teto_download_report.php";
        $message = "📊 *RESULTS RELEASED - TETO SCHOOLS*\n\n";
        $message .= "Dear Parent,\n\n";
        $message .= "The report card for *{$student_name}* ({$term} Term) is now available.\n";
        $message .= "📈 Summary: {$grade_summary}\n\n";
        $message .= "🔗 Download: {$result_link}\n\n";
        $message .= "PTA Meeting: " . date('F j, Y', strtotime('+2 weeks')) . "\n\n";
        $message .= "_- Academic Office, Teto Schools_";
        
        return $this->sendWhatsAppMessage($to_number, $message);
    }
    
    // Handle incoming messages (webhook)
    public function handleIncoming($payload) {
        if (!isset($payload['entry'][0]['changes'][0]['value']['messages'][0])) {
            return;
        }
        
        $message = $payload['entry'][0]['changes'][0]['value']['messages'][0];
        $from = $message['from'];
        $text = strtolower($message['text']['body'] ?? '');
        
        // Find student by parent phone
        $stmt = $GLOBALS['pdo']->prepare("SELECT id, name, class FROM students WHERE REPLACE(parent_phone, '+', '') LIKE ?");
        $stmt->execute(["%{$from}"]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            return $this->sendHelpMenu($from);
        }
        
        switch($text) {
            case 'status':
                return $this->getWellnessStatus($from, $student['id'], $student['name']);
            case 'permit':
                return $this->requestExitPermit($from, $student['id'], $student['name']);
            case 'fees':
                return $this->getFeeBalance($from, $student['id'], $student['name']);
            case 'calendar':
                return $this->sendCalendar($from);
            default:
                return $this->sendHelpMenu($from);
        }
    }
    
    private function sendWhatsAppMessage($to, $message) {
        $url = "https://graph.facebook.com/{$this->api_version}/{$this->phone_number_id}/messages";
        
        $data = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'text',
            'text' => ['preview_url' => false, 'body' => $message]
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->access_token,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        // Log response
        $this->logMessage($to, $message, $response, $httpCode);
        
        return json_decode($response, true);
    }
    
    private function getWellnessStatus($to, $student_id, $student_name) {
        $stmt = $GLOBALS['pdo']->prepare("SELECT condition, treatment, timestamp FROM medical_logs WHERE student_id = ? ORDER BY timestamp DESC LIMIT 1");
        $stmt->execute([$student_id]);
        $medical = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($medical) {
            $message = "🏥 *WELLNESS REPORT*\n\n";
            $message .= "Student: {$student_name}\n";
            $message .= "Last Report: {$medical['condition']}\n";
            $message .= "Treatment: {$medical['treatment']}\n";
            $message .= "Time: " . date('d/m/Y h:i A', strtotime($medical['timestamp'])) . "\n\n";
            $message .= "Your child is recovering well.";
        } else {
            $message = "✅ *WELLNESS UPDATE*\n\n";
            $message .= "Student: {$student_name}\n";
            $message .= "Status: Healthy\n\n";
            $message .= "No recent medical issues reported.";
        }
        
        return $this->sendWhatsAppMessage($to, $message);
    }
    
    private function requestExitPermit($to, $student_id, $student_name) {
        // Insert permit request
        $stmt = $GLOBALS['pdo']->prepare("INSERT INTO exit_permits (student_id, student_name, exit_date, return_date, status) VALUES (?, ?, DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'pending')");
        $stmt->execute([$student_id, $student_name]);
        
        $message = "📝 *EXIT PERMIT REQUEST RECEIVED*\n\n";
        $message .= "Student: {$student_name}\n";
        $message .= "Request submitted: " . date('d/m/Y h:i A') . "\n\n";
        $message .= "You will receive approval status within 30 minutes.\n\n";
        $message .= "For urgent requests, call: 080-XXX-XXXX";
        
        return $this->sendWhatsAppMessage($to, $message);
    }
    
    private function getFeeBalance($to, $student_id, $student_name) {
        $stmt = $GLOBALS['pdo']->prepare("SELECT balance FROM fee_records WHERE student_id = ? AND term = 'Second Term' AND year = 2025");
        $stmt->execute([$student_id]);
        $balance = $stmt->fetchColumn();
        
        if ($balance > 0) {
            $pay_link = "https://your-domain.com/teto_paystack_integration.php?student_id={$student_id}";
            $message = "💰 *FEE BALANCE*\n\n";
            $message .= "Student: {$student_name}\n";
            $message .= "Outstanding: ₦" . number_format($balance, 2) . "\n\n";
            $message .= "🔗 Pay now: {$pay_link}\n\n";
            $message .= "Results are BLOCKED until payment.";
        } else {
            $message = "✅ *FEE STATUS*\n\n";
            $message .= "Student: {$student_name}\n";
            $message .= "All fees are PAID UP.\n\n";
            $message .= "Results are available for download.";
        }
        
        return $this->sendWhatsAppMessage($to, $message);
    }
    
    private function sendCalendar($to) {
        $message = "📅 *TETO SCHOOLS CALENDAR*\n\n";
        $message .= "Term 2, 2025:\n";
        $message .= "• Feb 22: Inter-house Sports\n";
        $message .= "• Mar 3-7: Mid-term Break\n";
        $message .= "• Mar 20: Exams Begin\n";
        $message .= "• Apr 12: End of Term\n\n";
        $message .= "Reply *JOIN* to receive updates.";
        
        return $this->sendWhatsAppMessage($to, $message);
    }
    
    private function sendHelpMenu($to) {
        $menu = "*TETO SCHOOLS HELP MENU*\n\n";
        $menu .= "Send any of these commands:\n";
        $menu .= "• STATUS - Check child's wellness\n";
        $menu .= "• PERMIT - Request weekend exit\n";
        $menu .= "• FEES - Check balance\n";
        $menu .= "• CALENDAR - View school calendar\n\n";
        $menu .= "For emergencies, call: 080-XXX-XXXX";
        
        return $this->sendWhatsAppMessage($to, $menu);
    }
    
    private function logMessage($to, $message, $response, $httpCode) {
        $log = fopen('whatsapp_log.txt', 'a');
        fwrite($log, date('Y-m-d H:i:s') . " - To: $to - HTTP: $httpCode\n");
        fwrite($log, "Message: " . substr($message, 0, 200) . "...\n");
        fwrite($log, "Response: $response\n\n");
        fclose($log);
    }
}

// Webhook endpoint handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $bot = new TetoWhatsAppBot();
    $bot->handleIncoming($input);
    
    http_response_code(200);
    echo "OK";
} else {
    echo "WhatsApp Bot Active. Send a message to test.";
}
?>