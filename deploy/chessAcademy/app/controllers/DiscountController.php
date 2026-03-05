<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/DiscountCode.php';
require_once APP_ROOT . '/app/models/Tournament.php';
require_once APP_ROOT . '/app/models/AdminLog.php';

class DiscountController extends Controller
{
    private DiscountCode $model;

    public function __construct()
    {
        $this->model = new DiscountCode();
    }

    public function adminIndex(): void
    {
        $this->requireAdmin();
        $codes = $this->model->getActiveWithTournament();
        $stats = $this->model->getStats();

        $this->view('admin/discounts/index', [
            'title'      => 'Discount Codes',
            'codes'      => $codes,
            'stats'      => $stats,
            'currentUser'=> $this->currentUser(),
            'successMsg' => $this->getFlash('success'),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $tournaments = (new Tournament())->findAll('is_active = 1', [], 'title ASC');

        $this->view('admin/discounts/create', [
            'title'      => 'Create Discount Code',
            'csrf'       => $this->csrf(),
            'tournaments'=> $tournaments,
            'currentUser'=> $this->currentUser(),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $data = [
            'code'          => strtoupper(trim($_POST['code'] ?? '')),
            'discount_type' => $_POST['discount_type'] ?? 'Flat',
            'value'         => (float) ($_POST['value'] ?? 0),
            'expiry_date'   => $_POST['expiry_date'] ?? '',
            'max_usage'     => max(1, (int) ($_POST['max_usage'] ?? 100)),
            'tournament_id' => !empty($_POST['tournament_id']) ? (int) $_POST['tournament_id'] : null,
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
            'created_by'    => $_SESSION['user_id'],
        ];

        $errors = [];
        if (!preg_match('/^[A-Z0-9_\-]{3,20}$/', $data['code'])) $errors[] = 'Code must be 3-20 uppercase alphanumeric characters.';
        if ($data['value'] <= 0) $errors[] = 'Discount value must be positive.';
        if ($data['discount_type'] === 'Percentage' && $data['value'] > 100) $errors[] = 'Percentage cannot exceed 100.';
        if (empty($data['expiry_date']) || $data['expiry_date'] < date('Y-m-d')) $errors[] = 'Expiry date must be today or in the future.';
        if (!in_array($data['discount_type'], ['Flat', 'Percentage'])) $errors[] = 'Invalid discount type.';

        if (empty($errors) && $this->model->findByCode($data['code'])) {
            $errors[] = 'This discount code already exists.';
        }

        if (!empty($errors)) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect('admin/discounts/create');
        }

        $id = $this->model->createCode($data);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Created discount code: ' . $data['code'], 'DiscountCode', $id);

        $this->flash('success', 'Discount code created successfully!');
        $this->redirect('admin/discounts');
    }

    public function toggle(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $this->model->toggleStatus((int) $id);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Toggled discount code status', 'DiscountCode', (int) $id);

        $this->flash('success', 'Discount code status updated.');
        $this->redirect('admin/discounts');
    }

    public function validateDiscount(): void
    {
        // AJAX endpoint - no CSRF needed (GET-like data fetch)
        header('Content-Type: application/json');

        $code         = trim($_POST['code'] ?? '');
        $tournamentId = (int) ($_POST['tournament_id'] ?? 0);
        $userId       = currentUserId();

        if (empty($code) || !$tournamentId || !$userId) {
            echo json_encode(['valid' => false, 'message' => 'Missing parameters.']);
            exit;
        }

        $result = $this->model->validate($code, $tournamentId, $userId);

        if (!$result['valid']) {
            echo json_encode(['valid' => false, 'message' => $result['message']]);
            exit;
        }

        // Get the tournament's entry fee
        $tournament = (new Tournament())->findById($tournamentId);
        if (!$tournament) {
            echo json_encode(['valid' => false, 'message' => 'Tournament not found.']);
            exit;
        }

        $calc = $this->model->calculateDiscount($result['discount'], (float) $tournament['entry_fee']);

        echo json_encode([
            'valid'           => true,
            'message'         => $result['message'],
            'discount_amount' => $calc['discount_amount'],
            'final_fee'       => $calc['final_fee'],
            'discount_type'   => $result['discount']['discount_type'],
            'value'           => $result['discount']['value'],
        ]);
        exit;
    }
}
