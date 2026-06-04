<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webhook extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_pembayaran');
    }

    public function midtrans() {
        // Load Midtrans
        require_once APPPATH . '../vendor/midtrans/midtrans-php/Midtrans.php';

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
        \Midtrans\Config::$isSanitized = $this->config->item('midtrans_sanitization');
        \Midtrans\Config::$is3ds = true;

        // Get raw POST data
        $json = file_get_contents('php://input');
        $notification = json_decode($json);

        if (!$notification) {
            http_response_code(400);
            echo 'Invalid notification';
            return;
        }

        // Verify signature
        $signature = hash('sha512', $notification->order_id . $notification->status_code . $notification->gross_amount . $this->config->item('midtrans_server_key'));

        if ($signature !== $notification->signature_key) {
            http_response_code(403);
            echo 'Invalid signature';
            return;
        }

        // Get order ID
        $order_id = $notification->order_id;

        // Get pembayaran data
        $pembayaran = $this->Model_pembayaran->get_by_order_id($order_id);

        if (!$pembayaran) {
            http_response_code(404);
            echo 'Order not found';
            return;
        }

        // Update status based on transaction status
        $transaction_status = $notification->transaction_status;
        $payment_type = $notification->payment_type;

        $update_data = [
            'transaction_status' => $transaction_status,
            'metode_pembayaran' => $payment_type,
        ];

        if (in_array($transaction_status, ['settlement', 'capture', 'pending'], true)) {
            $update_data['status'] = 'Pending';
        } elseif (in_array($transaction_status, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $update_data['status'] = 'Gagal';
        }

        // Update database
        $key = $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
        $this->Model_pembayaran->update($pembayaran->{$key}, $update_data);

        http_response_code(200);
        echo 'OK';
    }
}