<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/User.php';
require_once APP_ROOT . '/app/models/Tournament.php';
require_once APP_ROOT . '/app/models/Registration.php';
require_once APP_ROOT . '/app/models/Payment.php';
require_once APP_ROOT . '/app/models/DiscountCode.php';

class UserController extends Controller
{
    public function dashboard(): void
    {
        $this->requireUser();

        $userId      = $_SESSION['user_id'];
        $regModel    = new Registration();
        $registrations = $regModel->getUserRegistrations($userId);

        $confirmed = array_filter($registrations, fn($r) => $r['registration_status'] === 'Confirmed');
        $pending   = array_filter($registrations, fn($r) => $r['registration_status'] === 'Pending');

        $this->view('user/dashboard', [
            'title'         => 'My Dashboard',
            'registrations' => $registrations,
            'confirmedCount'=> count($confirmed),
            'pendingCount'  => count($pending),
            'currentUser'   => $this->currentUser(),
            'successMsg'    => $this->getFlash('success'),
            'errorMsg'      => $this->getFlash('error'),
        ]);
    }

    public function profile(): void
    {
        $this->requireAuth();

        $userModel = new User();
        $user      = $userModel->findById($_SESSION['user_id']);

        $this->view('user/profile', [
            'title'      => 'My Profile',
            'user'       => $user,
            'csrf'       => $this->csrf(),
            'currentUser'=> $this->currentUser(),
            'successMsg' => $this->getFlash('success'),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $userId    = $_SESSION['user_id'];
        $userModel = new User();

        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'phone'       => trim($_POST['phone'] ?? ''),
            'age'         => (int) ($_POST['age'] ?? 0),
            'skill_level' => $_POST['skill_level'] ?? '',
        ];

        $errors = [];
        if (strlen($data['name']) < 2) $errors[] = 'Name must be at least 2 characters.';
        if (!preg_match('/^[6-9]\d{9}$/', $data['phone'])) $errors[] = 'Invalid Indian phone number.';
        if ($data['age'] < 5 || $data['age'] > 100) $errors[] = 'Age must be between 5 and 100.';
        if (!in_array($data['skill_level'], ['Beginner', 'Intermediate', 'Advanced'])) $errors[] = 'Invalid skill level.';

        // Handle avatar upload
        if (!empty($_FILES['avatar']['name'])) {
            require_once APP_ROOT . '/app/helpers/Security.php';
            $filename = Security::uploadFile($_FILES['avatar'], UPLOAD_PATH, ['jpg', 'jpeg', 'png']);
            if ($filename) {
                $data['avatar'] = $filename;
            } else {
                $errors[] = 'Invalid avatar. Allowed: JPG, PNG (max 5MB).';
            }
        }

        if (!empty($errors)) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect('user/profile');
        }

        $userModel->updateProfile($userId, $data);
        $_SESSION['user_name'] = $data['name'];

        $this->flash('success', 'Profile updated successfully!');
        $this->redirect('user/profile');
    }

    public function tournaments(): void
    {
        $this->requireUser();

        $userId          = $_SESSION['user_id'];
        $tournamentModel = new Tournament();
        $regModel        = new Registration();

        $tournaments = $tournamentModel->getActiveTournaments();

        // Mark which ones the user is already registered for
        foreach ($tournaments as &$t) {
            $t['is_registered'] = $regModel->isRegistered($userId, $t['id']);
            // Count participants
            $t['participants'] = $regModel->count("tournament_id = ? AND status != 'Cancelled'", [$t['id']]);
        }
        unset($t);

        $this->view('user/tournaments/index', [
            'title'       => 'Available Tournaments',
            'tournaments' => $tournaments,
            'currentUser' => $this->currentUser(),
            'successMsg'  => $this->getFlash('success'),
            'errorMsg'    => $this->getFlash('error'),
        ]);
    }

    public function registerTournament(string $id): void
    {
        $this->requireUser();

        $userId          = $_SESSION['user_id'];
        $tournamentModel = new Tournament();
        $regModel        = new Registration();

        $tournament = $tournamentModel->findById((int) $id);

        if (!$tournament || !$tournament['is_active']) {
            $this->flash('error', 'Tournament not found or inactive.');
            $this->redirect('user/tournaments');
        }

        if ($regModel->isRegistered($userId, (int) $id)) {
            $this->flash('error', 'You are already registered for this tournament.');
            $this->redirect('user/tournaments');
        }

        // Check max participants
        $currentCount = $regModel->count("tournament_id = ? AND status != 'Cancelled'", [(int) $id]);
        if ($currentCount >= $tournament['max_participants']) {
            $this->flash('error', 'Tournament is full.');
            $this->redirect('user/tournaments');
        }

        if ($this->isPost()) {
            $this->verifyCsrf();

            $discountCode   = trim($_POST['discount_code'] ?? '');
            $originalFee    = (float) $tournament['entry_fee'];
            $discountAmount = 0.0;
            $finalFee       = $originalFee;
            $discountCodeId = null;

            // Apply discount
            if (!empty($discountCode)) {
                $discountModel = new DiscountCode();
                $validation    = $discountModel->validate($discountCode, (int) $id, $userId);

                if ($validation['valid']) {
                    $calc           = $discountModel->calculateDiscount($validation['discount'], $originalFee);
                    $discountAmount = $calc['discount_amount'];
                    $finalFee       = $calc['final_fee'];
                    $discountCodeId = $validation['discount']['id'];
                } else {
                    $this->flash('error', 'Discount error: ' . $validation['message']);
                    $this->redirect('user/tournaments/register/' . $id);
                }
            }

            // Create registration
            $regId = $regModel->registerUser([
                'user_id'          => $userId,
                'tournament_id'    => (int) $id,
                'discount_code_id' => $discountCodeId,
                'original_fee'     => $originalFee,
                'discount_amount'  => $discountAmount,
                'final_fee'        => $finalFee,
                'status'           => 'Pending',
            ]);

            // Record discount usage
            if ($discountCodeId) {
                $discountModel = new DiscountCode();
                $discountModel->incrementUsage($discountCodeId);
                // Insert usage record
                $db = Database::getInstance();
                $db->prepare("INSERT INTO discount_usage (discount_code_id, user_id, registration_id) VALUES (?, ?, ?)")
                   ->execute([$discountCodeId, $userId, $regId]);
            }

            $this->flash('success', 'Registration successful! Please complete payment to confirm your spot.');
            $this->redirect('user/tournaments/my');
        }

        $upiString = generateUpiQrString($tournament['entry_fee'], $tournament['title'], $tournament['upi_id']);

        $this->view('user/tournaments/register', [
            'title'      => 'Register: ' . $tournament['title'],
            'tournament' => $tournament,
            'upiString'  => $upiString,
            'csrf'       => $this->csrf(),
            'currentUser'=> $this->currentUser(),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function myTournaments(): void
    {
        $this->requireUser();

        $userId  = $_SESSION['user_id'];
        $regModel = new Registration();
        $registrations = $regModel->getUserRegistrations($userId);

        $this->view('user/tournaments/my_tournaments', [
            'title'         => 'My Tournaments',
            'registrations' => $registrations,
            'currentUser'   => $this->currentUser(),
            'successMsg'    => $this->getFlash('success'),
            'errorMsg'      => $this->getFlash('error'),
        ]);
    }
}
