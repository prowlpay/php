<?php
declare(strict_types=1);
namespace ProwlPay;

class ProwlPayError extends \Exception {
    public function __construct(string $message, public ?int $status = null,
        public ?string $errorCode = null, public mixed $body = null) { parent::__construct($message); }
}

function verifyWebhookSignature(string $payload, ?string $signature, ?string $secret): bool {
    if (!$signature || !$secret) return false;
    $supplied = strtolower(preg_replace('/^sha256=/i', '', trim($signature)));
    return hash_equals(hash_hmac('sha256', $payload, $secret), $supplied);
}

class Payments {
    public function __construct(private ProwlPay $c) {}
    public function stkPush(array $data = []): array { return $this->c->request("POST", "/stk-push", $data); }
    public function status(string $id): array { return $this->c->request("GET", "/stk-push/".rawurlencode($id)."/status", null); }
}

class Channels {
    public function __construct(private ProwlPay $c) {}
    public function banks(): array { return $this->c->request("GET", "/payment-channels/banks", null); }
    public function list(): array { return $this->c->request("GET", "/payment-channels", null); }
    public function get(string $id): array { return $this->c->request("GET", "/payment-channels/".rawurlencode($id)."", null); }
    public function create(array $data = []): array { return $this->c->request("POST", "/payment-channels", $data); }
    public function update(string $id, array $data = []): array { return $this->c->request("PATCH", "/payment-channels/".rawurlencode($id)."", $data); }
    public function favorite(string $id): array { return $this->c->request("PUT", "/payment-channels/".rawurlencode($id)."/favorite", []); }
    public function remove(string $id): array { return $this->c->request("DELETE", "/payment-channels/".rawurlencode($id)."", null); }
}

class Links {
    public function __construct(private ProwlPay $c) {}
    public function list(array $params = []): array { return $this->c->request("GET", "/payment-links", null, $params); }
    public function create(array $data = []): array { return $this->c->request("POST", "/payment-links", $data); }
    public function get(string $id): array { return $this->c->request("GET", "/payment-links/".rawurlencode($id)."", null); }
    public function update(string $id, array $data = []): array { return $this->c->request("PUT", "/payment-links/".rawurlencode($id)."", $data); }
    public function remove(string $id): array { return $this->c->request("DELETE", "/payment-links/".rawurlencode($id)."", null); }
    public function analytics(string $id): array { return $this->c->request("GET", "/payment-links/".rawurlencode($id)."/analytics", null); }
    public function transactions(string $id, array $params = []): array { return $this->c->request("GET", "/payment-links/".rawurlencode($id)."/transactions", null, $params); }
    public function qr(string $id): array { return $this->c->request("GET", "/payment-links/".rawurlencode($id)."/qr", null); }
}

class Invoices {
    public function __construct(private ProwlPay $c) {}
    public function list(array $params = []): array { return $this->c->request("GET", "/invoices", null, $params); }
    public function create(array $data = []): array { return $this->c->request("POST", "/invoices", $data); }
    public function get(string $id): array { return $this->c->request("GET", "/invoices/".rawurlencode($id)."", null); }
    public function update(string $id, array $data = []): array { return $this->c->request("PUT", "/invoices/".rawurlencode($id)."", $data); }
    public function remove(string $id): array { return $this->c->request("DELETE", "/invoices/".rawurlencode($id)."", null); }
    public function send(string $id, array $data = []): array { return $this->c->request("POST", "/invoices/".rawurlencode($id)."/send", $data); }
    public function cancel(string $id): array { return $this->c->request("POST", "/invoices/".rawurlencode($id)."/cancel", []); }
    public function markPaid(string $id): array { return $this->c->request("POST", "/invoices/".rawurlencode($id)."/mark-paid", []); }
}

class Payouts {
    public function __construct(private ProwlPay $c) {}
    public function send(array $data = [], ?string $idempotencyKey = null): array { return $this->c->request("POST", "/transfers", $data, [], $idempotencyKey); }
    public function bulk(array $data = [], ?string $idempotencyKey = null): array { return $this->c->request("POST", "/transfers/bulk", $data, [], $idempotencyKey); }
    public function list(array $params = []): array { return $this->c->request("GET", "/transfers", null, $params); }
    public function status(string $id): array { return $this->c->request("GET", "/transfers/".rawurlencode($id)."/status", null); }
    public function fees(array $params = []): array { return $this->c->request("GET", "/transfers/fees", null, $params); }
}

class ScheduledPayouts {
    public function __construct(private ProwlPay $c) {}
    public function list(): array { return $this->c->request("GET", "/b2c/scheduled", null); }
    public function create(array $data = []): array { return $this->c->request("POST", "/b2c/scheduled", $data); }
    public function update(string $id, array $data = []): array { return $this->c->request("PUT", "/b2c/scheduled/".rawurlencode($id)."", $data); }
    public function runs(string $id): array { return $this->c->request("GET", "/b2c/scheduled/".rawurlencode($id)."/runs", null); }
    public function pause(string $id): array { return $this->c->request("POST", "/b2c/scheduled/".rawurlencode($id)."/pause", []); }
    public function cancel(string $id): array { return $this->c->request("POST", "/b2c/scheduled/".rawurlencode($id)."/cancel", []); }
    public function resume(string $id, array $data = []): array { return $this->c->request("POST", "/b2c/scheduled/".rawurlencode($id)."/resume", $data); }
}

class Contacts {
    public function __construct(private ProwlPay $c) {}
    public function list(array $params = []): array { return $this->c->request("GET", "/b2c/contacts", null, $params); }
    public function groups(): array { return $this->c->request("GET", "/b2c/contacts/groups", null); }
    public function create(array $data = []): array { return $this->c->request("POST", "/b2c/contacts", $data); }
    public function import(array $data = []): array { return $this->c->request("POST", "/b2c/contacts/import", $data); }
    public function update(string $id, array $data = []): array { return $this->c->request("PUT", "/b2c/contacts/".rawurlencode($id)."", $data); }
    public function remove(string $id): array { return $this->c->request("DELETE", "/b2c/contacts/".rawurlencode($id)."", null); }
}

class Wallet {
    public function __construct(private ProwlPay $c) {}
    public function get(array $params = []): array { return $this->c->request("GET", "/wallet", null, $params); }
    public function b2c(): array { return $this->c->request("GET", "/wallet/b2c", null); }
    public function topup(array $data = []): array { return $this->c->request("POST", "/wallet/topup", $data); }
    public function topupStatus(string $id): array { return $this->c->request("GET", "/wallet/topup/status/".rawurlencode($id)."", null); }
    public function withdraw(array $data = [], ?string $idempotencyKey = null): array { return $this->c->request("POST", "/wallet/b2c/withdraw", $data, [], $idempotencyKey); }
}

class Transactions {
    public function __construct(private ProwlPay $c) {}
    public function list(array $params = []): array { return $this->c->request("GET", "/transactions", null, $params); }
    public function get(string $id): array { return $this->c->request("GET", "/transactions/".rawurlencode($id)."", null); }
    public function stats(): array { return $this->c->request("GET", "/transactions/stats", null); }
    public function retry(string $id): array { return $this->c->request("POST", "/transactions/".rawurlencode($id)."/retry", []); }
}

class Credits {
    public function __construct(private ProwlPay $c) {}
    public function balance(): array { return $this->c->request("GET", "/credits", null); }
    public function usage(array $params = []): array { return $this->c->request("GET", "/credits/usage", null, $params); }
    public function topup(array $data = []): array { return $this->c->request("POST", "/credits/topup", $data); }
    public function topupStatus(string $id): array { return $this->c->request("GET", "/credits/topup/status/".rawurlencode($id)."", null); }
    public function claimPromo(array $data = []): array { return $this->c->request("POST", "/credits/promo-code/claim", $data); }
}

class Messaging {
    public function __construct(private ProwlPay $c) {}
    public function smsHealth(): array { return $this->c->request("GET", "/sms/health", null); }
    public function sendSms(array $data = [], ?string $idempotencyKey = null): array { return $this->c->request("POST", "/sms/send", $data, [], $idempotencyKey); }
    public function smsMessages(array $params = []): array { return $this->c->request("GET", "/sms/messages", null, $params); }
    public function whatsappHealth(): array { return $this->c->request("GET", "/whatsapp/health", null); }
    public function sendWhatsapp(array $data = [], ?string $idempotencyKey = null): array { return $this->c->request("POST", "/whatsapp/messages", $data, [], $idempotencyKey); }
}

class Webhooks {
    public function __construct(private ProwlPay $c) {}
    public function list(array $params = []): array { return $this->c->request("GET", "/webhooks", null, $params); }
    public function create(array $data = []): array { return $this->c->request("POST", "/webhooks", $data); }
    public function update(string $id, array $data = []): array { return $this->c->request("PUT", "/webhooks/".rawurlencode($id)."", $data); }
    public function remove(string $id): array { return $this->c->request("DELETE", "/webhooks/".rawurlencode($id)."", null); }
    public function events(): array { return $this->c->request("GET", "/webhooks/events", null); }
    public function deliveries(string $id, array $params = []): array { return $this->c->request("GET", "/webhooks/".rawurlencode($id)."/deliveries", null, $params); }
    public function retryDelivery(string $id, string $id2): array { return $this->c->request("POST", "/webhooks/".rawurlencode($id)."/deliveries/".rawurlencode($id2)."/retry", []); }
    public function rotateSecret(string $id): array { return $this->c->request("POST", "/webhooks/".rawurlencode($id)."/rotate-secret", []); }
}

class ApiKeys {
    public function __construct(private ProwlPay $c) {}
    public function list(): array { return $this->c->request("GET", "/keys", null); }
}

class ProwlPay {
    public const SANDBOX_BASE_URL = 'https://sandbox-api.prowlpay.co.ke/v1';
    public Payments $payments;
    public Channels $channels;
    public Links $links;
    public Invoices $invoices;
    public Payouts $payouts;
    public ScheduledPayouts $scheduledPayouts;
    public Contacts $contacts;
    public Wallet $wallet;
    public Transactions $transactions;
    public Credits $credits;
    public Messaging $messaging;
    public Webhooks $webhooks;
    public ApiKeys $apiKeys;
    public function __construct(private string $apiKey,
        private string $baseUrl = 'https://api.prowlpay.co.ke/v1',
        private int $timeout = 30) {
        if (trim($apiKey) === '') throw new \InvalidArgumentException('ProwlPay requires an apiKey');
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->payments = new Payments($this);
        $this->channels = new Channels($this);
        $this->links = new Links($this);
        $this->invoices = new Invoices($this);
        $this->payouts = new Payouts($this);
        $this->scheduledPayouts = new ScheduledPayouts($this);
        $this->contacts = new Contacts($this);
        $this->wallet = new Wallet($this);
        $this->transactions = new Transactions($this);
        $this->credits = new Credits($this);
        $this->messaging = new Messaging($this);
        $this->webhooks = new Webhooks($this);
        $this->apiKeys = new ApiKeys($this);
    }
    public function request(string $method, string $path, ?array $body = null,
        array $params = [], ?string $idempotencyKey = null): array {
        $url = $this->baseUrl . $path;
        $params = array_filter($params, fn($v) => $v !== null && $v !== '');
        if ($params) $url .= '?' . http_build_query($params);
        $headers = ['Accept: application/json', 'Authorization: Bearer ' . $this->apiKey];
        if ($body !== null) $headers[] = 'Content-Type: application/json';
        $idemPaths = ['/transfers','/transfers/bulk','/wallet/b2c/withdraw','/sms/send','/whatsapp/messages'];
        if ($idempotencyKey !== null || in_array($path, $idemPaths, true))
            $headers[] = 'Idempotency-Key: ' . ($idempotencyKey ?? bin2hex(random_bytes(16)));
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_POSTFIELDS => $body !== null ? json_encode($body) : null]);
        $text = curl_exec($ch);
        if ($text === false) { $e = curl_error($ch); curl_close($ch);
            throw new ProwlPayError('Could not reach the ProwlPay API: ' . $e); }
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
        $data = $text !== '' ? json_decode($text, true) : null;
        if (!is_array($data)) $data = ['message' => $text];
        if ($status >= 300 || ($data['success'] ?? true) === false)
            throw new ProwlPayError($data['message'] ?? "ProwlPay request failed ($status)",
                $status, $data['code'] ?? null, $data);
        return $data;
    }
}
