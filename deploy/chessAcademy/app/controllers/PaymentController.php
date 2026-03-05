<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/Payment.php';
require_once APP_ROOT . '/app/models/Registration.php';
require_once APP_ROOT . '/app/models/Tournament.php';
require_once APP_ROOT . '/app/models/AdminLog.php';

class PaymentController extends Controller
{
    private Payment $model;

    public function __construct()
    {
        $this->model = new Payment();
    }

    public function adminIndex(): void
    {
        $this->requireAdmin();

        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $filters = [
            'status'        => $_GET['status'] ?? '',
            'tournament_id' => (int) ($_GET['tournament_id'] ?? 0),
        ];

        $result      = $this->model->adminList($filters, $page);
        $tournaments = (new Tournament())->findAll('', [], 'title ASC');

        $this->view('admin/payments/index', [
            'title'       => 'Payment Management',
            'payments'    => $result['data'],
            'total'       => $result['total'],
            'pages'       => $result['pages'],
            'currentPage' => $result['current_page'],
            'filters'     => $filters,
            'tournaments' => $tournaments,
            'currentUser' => $this->currentUser(),
            'successMsg'  => $this->getFlash('success'),
            'errorMsg'    => $this->getFlash('error'),
        ]);
    }

    public function approve(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $note    = trim($_POST['admin_note'] ?? '');
        $payment = $this->model->findById((int) $id);

        if (!$payment) {
            $this->flash('error', 'Payment not found.');
            $this->redirect('admin/payments');
        }

        $this->model->approve((int) $id, $_SESSION['user_id'], $note);

        // Confirm registration
        $regModel = new Registration();
        $regModel->confirmRegistration($payment['registration_id']);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Approved payment #' . $id, 'Payment', (int) $id, $note);

        $this->flash('success', 'Payment approved and registration confirmed.');
        $this->redirect('admin/payments');
    }

    public function reject(string $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $note = trim($_POST['admin_note'] ?? '');
        $this->model->reject((int) $id, $_SESSION['user_id'], $note);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Rejected payment #' . $id, 'Payment', (int) $id, $note);

        $this->flash('success', 'Payment rejected.');
        $this->redirect('admin/payments');
    }

    public function upload(): void
    {
        $this->requireUser();
        $this->verifyCsrf();

        $registrationId = (int) ($_POST['registration_id'] ?? 0);
        $upiRef         = trim($_POST['upi_ref'] ?? '');
        $userId         = $_SESSION['user_id'];

        // Find existing registration
        $regModel    = new Registration();
        $registration = $regModel->findById($registrationId);

        if (!$registration || $registration['user_id'] != $userId) {
            $this->flash('error', 'Invalid registration.');
            $this->redirect('user/tournaments/my');
        }

        // Handle file upload
        $screenshotPath = null;
        if (!empty($_FILES['screenshot']['name'])) {
            require_once APP_ROOT . '/app/helpers/Security.php';
            $filename = Security::uploadFile($_FILES['screenshot'], UPLOAD_PATH, ['jpg', 'jpeg', 'png', 'pdf']);
            if (!$filename) {
                $this->flash('error', 'Invalid file. Allowed: JPG, PNG, PDF (max 5MB).');
                $this->redirect('user/tournaments/my');
            }
            $screenshotPath = $filename;
        }

        // Check if payment already exists
        $existing = $this->model->getByRegistrationId($registrationId);

        if ($existing) {
            // Update existing
            if ($screenshotPath) {
                $this->model->uploadScreenshot($existing['id'], $screenshotPath);
            }
            if ($upiRef) {
                $this->model->update($existing['id'], ['upi_ref' => $upiRef, 'status' => 'Pending']);
            }
        } else {
            // Create new payment
            $this->model->createPayment([
                'registration_id' => $registrationId,
                'user_id'         => $userId,
                'tournament_id'   => $registration['tournament_id'],
                'amount'          => $registration['final_fee'],
                'upi_ref'         => $upiRef,
                'screenshot_path' => $screenshotPath,
                'status'          => 'Pending',
            ]);
        }

        $this->flash('success', 'Payment screenshot uploaded successfully! Awaiting admin verification.');
        $this->redirect('user/tournaments/my');
    }

    public function receipt(string $id): void
    {
        $this->requireAuth();

        $payment = $this->model->getWithDetails((int) $id);

        if (!$payment) {
            $this->flash('error', 'Payment record not found.');
            $this->redirect('user/tournaments/my');
        }

        // Allow only the owner or admin to view
        if ($_SESSION['role_id'] != 1 && $payment['user_id'] != $_SESSION['user_id']) {
            $this->flash('error', 'Access denied.');
            $this->redirect('user/tournaments/my');
        }

        $this->view('user/payment/receipt', [
            'title'      => 'Payment Receipt',
            'payment'    => $payment,
            'currentUser'=> $this->currentUser(),
        ]);
    }
}
