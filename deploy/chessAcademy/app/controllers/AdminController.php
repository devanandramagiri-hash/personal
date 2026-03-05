<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/User.php';
require_once APP_ROOT . '/app/models/Tournament.php';
require_once APP_ROOT . '/app/models/Payment.php';
require_once APP_ROOT . '/app/models/DiscountCode.php';

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireAdmin();

        $tournamentModel = new Tournament();
        $userModel       = new User();
        $paymentModel    = new Payment();
        $discountModel   = new DiscountCode();

        $tournamentStats   = $tournamentModel->getStats();
        $userStats         = $userModel->getStats();
        $revenueStats      = $paymentModel->getRevenueStats();
        $revenueByTournament = $tournamentModel->getRevenueByTournament();
        $monthlyRevenue    = $tournamentModel->getMonthlyRevenue();
        $registrationTrend = $tournamentModel->getRegistrationTrend();
        $successRate       = $paymentModel->getPaymentSuccessRate();
        $mostPopular       = $tournamentModel->getMostPopular();
        $discountStats     = $discountModel->getStats();

        $this->view('admin/dashboard', [
            'title'              => 'Admin Dashboard',
            'tournamentStats'    => $tournamentStats,
            'userStats'          => $userStats,
            'revenueStats'       => $revenueStats,
            'revenueByTournament'=> $revenueByTournament,
            'monthlyRevenue'     => $monthlyRevenue,
            'registrationTrend'  => $registrationTrend,
            'successRate'        => $successRate,
            'mostPopular'        => $mostPopular,
            'discountStats'      => $discountStats,
            'currentUser'        => $this->currentUser(),
        ]);
    }

    public function drilldown(): void
    {
        $this->requireAdmin();

        $card = trim($_GET['card'] ?? '');
        $db   = Database::getInstance();

        $data = ['card' => $card, 'title' => 'Dashboard Drilldown', 'currentUser' => $this->currentUser()];

        switch ($card) {

            case 'users':
                $data['title'] = 'Users – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT
                        COUNT(*) AS total,
                        SUM(is_active = 1) AS active,
                        SUM(is_active = 0) AS inactive,
                        SUM(skill_level = 'Beginner') AS beginners,
                        SUM(skill_level = 'Intermediate') AS intermediate,
                        SUM(skill_level = 'Advanced') AS advanced,
                        AVG(age) AS avg_age
                    FROM users WHERE role_id = 2
                ")->fetch(PDO::FETCH_ASSOC);
                $data['bySkill'] = $db->query("
                    SELECT skill_level,
                           COUNT(*) AS total,
                           SUM(is_active = 1) AS active,
                           ROUND(AVG(age), 1) AS avg_age
                    FROM users WHERE role_id = 2
                    GROUP BY skill_level ORDER BY total DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                $data['recentUsers'] = $db->query("
                    SELECT u.id, u.name, u.email, u.phone, u.age, u.skill_level,
                           u.is_active, u.created_at,
                           COUNT(r.id) AS reg_count
                    FROM users u
                    LEFT JOIN registrations r ON r.user_id = u.id
                    WHERE u.role_id = 2
                    GROUP BY u.id
                    ORDER BY u.created_at DESC LIMIT 20
                ")->fetchAll(PDO::FETCH_ASSOC);
                break;

            case 'tournaments':
                $data['title'] = 'Tournaments – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT
                        COUNT(*) AS total,
                        SUM(is_active = 1) AS active,
                        SUM(is_active = 0) AS inactive,
                        SUM(tournament_type = 'Online') AS online,
                        SUM(tournament_type = 'Offline') AS offline
                    FROM tournaments
                ")->fetch(PDO::FETCH_ASSOC);
                $data['tournaments'] = $db->query("
                    SELECT t.*,
                           COUNT(DISTINCT r.id) AS reg_count,
                           COUNT(DISTINCT CASE WHEN r.status = 'Confirmed' THEN r.id END) AS confirmed,
                           COUNT(DISTINCT CASE WHEN r.status = 'Pending'   THEN r.id END) AS pending,
                           COUNT(DISTINCT CASE WHEN r.status = 'Cancelled' THEN r.id END) AS cancelled,
                           COALESCE(SUM(CASE WHEN p.status = 'Approved' THEN p.amount END), 0) AS revenue
                    FROM tournaments t
                    LEFT JOIN registrations r ON r.tournament_id = t.id
                    LEFT JOIN payments p ON p.tournament_id = t.id
                    GROUP BY t.id
                    ORDER BY reg_count DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                break;

            case 'registrations':
                $data['title'] = 'Registrations – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT
                        COUNT(*) AS total,
                        SUM(status = 'Confirmed') AS confirmed,
                        SUM(status = 'Pending')   AS pending,
                        SUM(status = 'Cancelled') AS cancelled
                    FROM registrations
                ")->fetch(PDO::FETCH_ASSOC);
                $data['byTournament'] = $db->query("
                    SELECT t.id, t.title, t.entry_fee, t.max_participants,
                           COUNT(r.id) AS total_regs,
                           SUM(r.status = 'Confirmed') AS confirmed,
                           SUM(r.status = 'Pending')   AS pending,
                           SUM(r.status = 'Cancelled') AS cancelled,
                           ROUND(COUNT(r.id) / t.max_participants * 100, 0) AS fill_pct
                    FROM tournaments t
                    LEFT JOIN registrations r ON r.tournament_id = t.id
                    GROUP BY t.id
                    ORDER BY total_regs DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                $data['recent'] = $db->query("
                    SELECT r.id, r.status, r.final_fee, r.discount_amount,
                           r.registered_at, u.name AS user_name, u.email,
                           u.skill_level, t.title AS tournament_title, t.entry_fee
                    FROM registrations r
                    JOIN users u ON u.id = r.user_id
                    JOIN tournaments t ON t.id = r.tournament_id
                    ORDER BY r.registered_at DESC LIMIT 20
                ")->fetchAll(PDO::FETCH_ASSOC);
                break;

            case 'revenue':
                $data['title'] = 'Revenue – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT
                        COALESCE(SUM(CASE WHEN status = 'Approved' THEN amount END), 0) AS approved,
                        COALESCE(SUM(CASE WHEN status = 'Pending'  THEN amount END), 0) AS pending,
                        COALESCE(SUM(CASE WHEN status = 'Rejected' THEN amount END), 0) AS rejected,
                        COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS approved_count,
                        COUNT(CASE WHEN status = 'Pending'  THEN 1 END) AS pending_count,
                        COUNT(CASE WHEN status = 'Rejected' THEN 1 END) AS rejected_count
                    FROM payments
                ")->fetch(PDO::FETCH_ASSOC);
                $data['byTournament'] = $db->query("
                    SELECT t.title, t.entry_fee, t.tournament_type,
                           COUNT(p.id)  AS payment_count,
                           COALESCE(SUM(CASE WHEN p.status='Approved' THEN p.amount END),0) AS revenue,
                           COALESCE(SUM(CASE WHEN p.status='Pending'  THEN p.amount END),0) AS pending,
                           COALESCE(SUM(r.discount_amount),0) AS discount_given
                    FROM tournaments t
                    LEFT JOIN payments p ON p.tournament_id = t.id
                    LEFT JOIN registrations r ON r.tournament_id = t.id AND r.status != 'Cancelled'
                    GROUP BY t.id
                    ORDER BY revenue DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                $data['monthly'] = $db->query("
                    SELECT DATE_FORMAT(created_at, '%b %Y') AS month,
                           DATE_FORMAT(created_at, '%Y-%m') AS sort_key,
                           COUNT(*) AS payments,
                           COALESCE(SUM(CASE WHEN status='Approved' THEN amount END),0) AS revenue
                    FROM payments
                    GROUP BY sort_key, month
                    ORDER BY sort_key DESC LIMIT 12
                ")->fetchAll(PDO::FETCH_ASSOC);
                break;

            case 'pending':
                $data['title'] = 'Pending Payments – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT COUNT(*) AS count,
                           COALESCE(SUM(amount), 0) AS total_amount
                    FROM payments WHERE status = 'Pending'
                ")->fetch(PDO::FETCH_ASSOC);
                $data['payments'] = $db->query("
                    SELECT p.id, p.amount, p.upi_ref, p.created_at,
                           p.screenshot_path,
                           u.name AS user_name, u.email, u.phone, u.skill_level,
                           t.title AS tournament_title, t.tournament_type,
                           r.id AS reg_id, r.discount_amount, r.original_fee
                    FROM payments p
                    JOIN users u ON u.id = p.user_id
                    JOIN tournaments t ON t.id = p.tournament_id
                    JOIN registrations r ON r.id = p.registration_id
                    WHERE p.status = 'Pending'
                    ORDER BY p.created_at ASC
                ")->fetchAll(PDO::FETCH_ASSOC);
                $data['csrf'] = $this->csrf();
                break;

            case 'discounts':
                $data['title'] = 'Discount Codes – Drill-Down Report';
                $data['summary'] = $db->query("
                    SELECT COUNT(*) AS total,
                           SUM(is_active = 1) AS active,
                           SUM(is_active = 0) AS inactive
                    FROM discount_codes
                ")->fetch(PDO::FETCH_ASSOC);
                $data['codes'] = $db->query("
                    SELECT dc.*,
                           t.title AS tournament_title,
                           COUNT(r.id) AS times_used,
                           COALESCE(SUM(r.discount_amount), 0) AS total_discount_given,
                           COALESCE(SUM(r.final_fee), 0) AS total_fees_collected
                    FROM discount_codes dc
                    LEFT JOIN tournaments t ON t.id = dc.tournament_id
                    LEFT JOIN registrations r ON r.discount_code_id = dc.id AND r.status != 'Cancelled'
                    GROUP BY dc.id
                    ORDER BY times_used DESC
                ")->fetchAll(PDO::FETCH_ASSOC);
                break;

            default:
                $this->redirect('admin/dashboard');
                return;
        }

        $this->view('admin/drilldown', $data);
    }

    public function users(): void
    {
        $this->requireAdmin();

        $userModel = new User();
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');

        // CSV export
        if (isset($_GET['export']) && $_GET['export'] === '1') {
            $result = $userModel->getUsersWithPagination(1, $search);
            // Re-fetch all without pagination
            $allUsers = $userModel->query(
                "SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.created_at DESC"
            );
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="users_' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Age', 'Skill Level', 'Role', 'Active', 'Joined']);
            foreach ($allUsers as $u) {
                fputcsv($out, [
                    $u['id'], $u['name'], $u['email'], $u['phone'],
                    $u['age'], $u['skill_level'], $u['role'],
                    $u['is_active'] ? 'Yes' : 'No', $u['created_at']
                ]);
            }
            fclose($out);
            exit;
        }

        $result = $userModel->getUsersWithPagination($page, $search);

        $this->view('admin/users/index', [
            'title'       => 'User Management',
            'users'       => $result['data'],
            'total'       => $result['total'],
            'pages'       => $result['pages'],
            'currentPage' => $result['current_page'],
            'search'      => $search,
            'currentUser' => $this->currentUser(),
        ]);
    }
}
