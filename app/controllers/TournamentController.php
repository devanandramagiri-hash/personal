<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/Tournament.php';
require_once APP_ROOT . '/app/models/Registration.php';
require_once APP_ROOT . '/app/models/AdminLog.php';

class TournamentController extends Controller
{
    private Tournament $model;

    public function __construct()
    {
        $this->model = new Tournament();
    }

    public function adminIndex(): void
    {
        $this->requireAdmin();
        $tournaments = $this->model->getWithParticipantCount();
        $this->view('admin/tournaments/index', [
            'title'       => 'Tournament Management',
            'tournaments' => $tournaments,
            'currentUser' => $this->currentUser(),
            'successMsg'  => $this->getFlash('success'),
            'errorMsg'    => $this->getFlash('error'),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->view('admin/tournaments/create', [
            'title'      => 'Create Tournament',
            'csrf'       => $this->csrf(),
            'currentUser'=> $this->currentUser(),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $data = [
            'title'            => trim($_POST['title'] ?? ''),
            'description'      => trim($_POST['description'] ?? ''),
            'entry_fee'        => (float) ($_POST['entry_fee'] ?? 0),
            'start_date'       => $_POST['start_date'] ?? '',
            'end_date'         => $_POST['end_date'] ?? '',
            'max_participants' => (int) ($_POST['max_participants'] ?? 50),
            'tournament_type'  => $_POST['tournament_type'] ?? 'Online',
            'upi_id'           => trim($_POST['upi_id'] ?? UPI_MERCHANT_ID),
            'is_active'        => isset($_POST['is_active']) ? 1 : 0,
            'created_by'       => $_SESSION['user_id'],
        ];

        $errors = [];
        if (strlen($data['title']) < 3) $errors[] = 'Title is required (min 3 characters).';
        if (empty($data['description'])) $errors[] = 'Description is required.';
        if ($data['entry_fee'] < 0) $errors[] = 'Entry fee cannot be negative.';
        if (empty($data['start_date']) || empty($data['end_date'])) $errors[] = 'Start and end dates are required.';
        if ($data['start_date'] > $data['end_date']) $errors[] = 'End date must be after start date.';
        if (!in_array($data['tournament_type'], ['Online', 'Offline'])) $errors[] = 'Invalid tournament type.';

        if (!empty($errors)) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect('admin/tournaments/create');
        }

        $id = $this->model->createTournament($data);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Created tournament: ' . $data['title'], 'Tournament', $id);

        $this->flash('success', 'Tournament created successfully!');
        $this->redirect('admin/tournaments');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $tournament = $this->model->findById((int) $id);
        if (!$tournament) {
            $this->flash('error', 'Tournament not found.');
            $this->redirect('admin/tournaments');
        }

        $this->view('admin/tournaments/edit', [
            'title'      => 'Edit Tournament',
            'tournament' => $tournament,
            'csrf'       => $this->csrf(),
            'currentUser'=> $this->currentUser(),
            'errorMsg'   => $this->getFlash('error'),
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $tournament = $this->model->findById($id);
        if (!$tournament) {
            $this->flash('error', 'Tournament not found.');
            $this->redirect('admin/tournaments');
        }

        $data = [
            'title'            => trim($_POST['title'] ?? ''),
            'description'      => trim($_POST['description'] ?? ''),
            'entry_fee'        => (float) ($_POST['entry_fee'] ?? 0),
            'start_date'       => $_POST['start_date'] ?? '',
            'end_date'         => $_POST['end_date'] ?? '',
            'max_participants' => (int) ($_POST['max_participants'] ?? 50),
            'tournament_type'  => $_POST['tournament_type'] ?? 'Online',
            'upi_id'           => trim($_POST['upi_id'] ?? ''),
            'is_active'        => isset($_POST['is_active']) ? 1 : 0,
        ];

        $this->model->updateTournament($id, $data);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Updated tournament: ' . $data['title'], 'Tournament', $id);

        $this->flash('success', 'Tournament updated successfully!');
        $this->redirect('admin/tournaments');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $regModel = new Registration();

        $confirmed = $regModel->count("tournament_id = ? AND status = 'Confirmed'", [$id]);
        if ($confirmed > 0) {
            $this->flash('error', 'Cannot delete a tournament with confirmed registrations.');
            $this->redirect('admin/tournaments');
        }

        $tournament = $this->model->findById($id);
        $this->model->delete($id);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Deleted tournament: ' . ($tournament['title'] ?? $id), 'Tournament', $id);

        $this->flash('success', 'Tournament deleted.');
        $this->redirect('admin/tournaments');
    }

    public function toggle(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $this->model->toggleStatus($id);

        $log = new AdminLog();
        $log->log($_SESSION['user_id'], 'Toggled tournament status', 'Tournament', $id);

        $this->flash('success', 'Tournament status updated.');
        $this->redirect('admin/tournaments');
    }

    public function participants(string $id): void
    {
        $this->requireAdmin();
        $tournament   = $this->model->findById((int) $id);
        if (!$tournament) {
            $this->flash('error', 'Tournament not found.');
            $this->redirect('admin/tournaments');
        }
        $participants = $this->model->getParticipants((int) $id);

        $this->view('admin/tournaments/participants', [
            'title'        => 'Participants – ' . $tournament['title'],
            'tournament'   => $tournament,
            'participants' => $participants,
            'currentUser'  => $this->currentUser(),
        ]);
    }

    public function exportCsv(string $id): void
    {
        $this->requireAdmin();
        $tournament   = $this->model->findById((int) $id);
        $participants = $this->model->getParticipants((int) $id);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="participants_' . slugify($tournament['title'] ?? $id) . '_' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
        fputcsv($out, ['Name', 'Email', 'Phone', 'Skill Level', 'Entry Fee', 'Discount', 'Final Fee', 'Payment Status', 'Registered At']);
        foreach ($participants as $p) {
            fputcsv($out, [
                $p['name'], $p['email'], $p['phone'], $p['skill_level'],
                $p['original_fee'], $p['discount_amount'] ?? 0, $p['final_fee'],
                $p['payment_status'] ?? 'N/A', $p['registered_at'],
            ]);
        }
        fclose($out);
        exit;
    }
}
