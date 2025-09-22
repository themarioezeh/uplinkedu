<?php
// This file requires significant setup for PDF generation libraries (TCPDF/FPDF)
// and robust data fetching based on entity and filters.

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/rbac.php';
require_once __DIR__ . '/../includes/functions.php'; // For _t, sanitize_output

check_permission('user'); // Minimum 'user' role for export

$type = $_GET['type'] ?? ''; // 'csv' or 'pdf'
$entity = $_GET['entity'] ?? ''; // 'scholars', 'parents', 'users' (if needed)

// Basic security check
if (!in_array($type, ['csv', 'pdf']) || !in_array($entity, ['scholars', 'parents'])) {
    $_SESSION['error_message'] = _t('invalid_export_request');
    redirect('dashboard.php');
}

// --- Reconstruct filters ---
$params = [];
$filter_conditions = " WHERE 1=1";

// Scholars specific filters
if ($entity === 'scholars') {
    $school_filter = $_GET['school_name'] ?? '';
    $grade_filter = $_GET['grade_level'] ?? '';
    $classof_filter = $_GET['classof'] ?? '';

    if (!empty($school_filter)) {
        $filter_conditions .= " AND s.school_name LIKE ?";
        $params[] = "%" . $school_filter . "%";
    }
    if (!empty($grade_filter)) {
        $filter_conditions .= " AND s.grade_level = ?";
        $params[] = $grade_filter;
    }
     if (!empty($classof_filter)) {
        $filter_conditions .= " AND s.classof = ?";
        $params[] = $classof_filter;
    }
} elseif ($entity === 'parents') {
    $email_filter = $_GET['email_filter'] ?? '';
    $name_filter = $_GET['name_filter'] ?? '';
    if (!empty($email_filter)) {
        $filter_conditions .= " AND p.primary_email LIKE ?";
        $params[] = "%" . $email_filter . "%";
    }
    if (!empty($name_filter)) {
        $filter_conditions .= " AND (p.primary_contact_fn LIKE ? OR p.primary_contact_ln LIKE ?)";
        $params[] = "%" . $name_filter . "%";
        $params[] = "%" . $name_filter . "%";
    }
}


// --- Fetch Data ---
$data = [];
$filename_base = $entity;

if ($entity === 'scholars') {
    $sql = "SELECT s.scholar_fn, s.scholar_ln, s.student_number, s.school_name, s.grade_level, s.classof, s.total_earned_amount,
                   p.primary_contact_fn as parent_fn, p.primary_contact_ln as parent_ln, p.primary_email as parent_email
            FROM scholars s
            LEFT JOIN parents p ON s.parent_id = p.id" . $filter_conditions . " ORDER BY s.scholar_ln, s.scholar_fn";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $headers = [_t('scholar_fn'), _t('scholar_ln'), _t('student_number'), _t('school'), _t('grade'), _t('class_of_short'), _t('total_earned'), _t('parent_fn'), _t('parent_ln'), _t('parent_email')];

} elseif ($entity === 'parents') {
    $sql = "SELECT p.primary_contact_fn, p.primary_contact_ln, p.primary_email, p.mailing_street, p.mailing_city, p.mailing_state, p.mailing_zip,
                   COUNT(s.id) as scholar_count, SUM(s.total_earned_amount) as total_scholarship_amount
            FROM parents p
            LEFT JOIN scholars s ON p.id = s.parent_id" . $filter_conditions . " GROUP BY p.id ORDER BY p.primary_contact_ln, p.primary_contact_fn";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $headers = [_t('parent_fn'), _t('parent_ln'), _t('primary_email'), _t('street'), _t('city'), _t('state'), _t('zip'), _t('scholar_count'), _t('total_family_scholarship')];
}


// --- Generate Export ---
if ($type === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename_base . '_export_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, $headers); // Write headers
    foreach ($data as $row) {
        // Ensure row values are in the same order as headers for generic output
        $ordered_row = [];
        if ($entity === 'scholars') {
            $ordered_row = [$row['scholar_fn'], $row['scholar_ln'], $row['student_number'], $row['school_name'], $row['grade_level'], $row['classof'], $row['total_earned_amount'], $row['parent_fn'], $row['parent_ln'], $row['parent_email']];
        } elseif ($entity === 'parents') {
            $ordered_row = [$row['primary_contact_fn'], $row['primary_contact_ln'], $row['primary_email'], $row['mailing_street'], $row['mailing_city'], $row['mailing_state'], $row['mailing_zip'], $row['scholar_count'], $row['total_scholarship_amount']];
        }
        fputcsv($output, $ordered_row);
    }
    fclose($output);
    exit;

} elseif ($type === 'pdf') {
    require_once __DIR__ . '/../lib/tcpdf/tcpdf.php'; // Ensure TCPDF is in lib/tcpdf
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor(APP_NAME);
    $pdf->SetTitle(ucfirst($filename_base) . ' ' . _t('export_title'));
    $pdf->SetSubject(ucfirst($filename_base) . ' ' . _t('data_export'));

    $pdf->setPrintHeader(true); // Default header
    $pdf->setPrintFooter(true); // Default footer

    $pdf->AddPage('L'); // Landscape for wider tables often better

    $pdf->SetFont('helvetica', '', 10);

    // Build HTML table for PDF
    $html = '<h1>' . ucfirst($filename_base) . ' ' . _t('data_export') . '</h1>';
    $html .= '<table border="1" cellpadding="4" cellspacing="0">';
    $html .= '<thead><tr bgcolor="#cccccc">';
    foreach ($headers as $header) {
        $html .= '<th>' . sanitize_output($header) . '</th>';
    }
    $html .= '</tr></thead><tbody>';

    foreach ($data as $row) {
        $html .= '<tr>';
        // Match values to headers order
         if ($entity === 'scholars') {
            $ordered_row_values = [$row['scholar_fn'], $row['scholar_ln'], $row['student_number'], $row['school_name'], $row['grade_level'], $row['classof'], $row['total_earned_amount'], $row['parent_fn'], $row['parent_ln'], $row['parent_email']];
        } elseif ($entity === 'parents') {
            $ordered_row_values = [$row['primary_contact_fn'], $row['primary_contact_ln'], $row['primary_email'], $row['mailing_street'], $row['mailing_city'], $row['mailing_state'], $row['mailing_zip'], $row['scholar_count'], $row['total_scholarship_amount']];
        }

        foreach ($ordered_row_values as $value) {
            $html .= '<td>' . sanitize_output($value) . '</td>';
        }
        $html .= '</tr>';
    }
    $html .= '</tbody></table>';

    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output($filename_base . '_export_' . date('Y-m-d') . '.pdf', 'D'); // D for download
    exit;
}

// Fallback
$_SESSION['error_message'] = _t('unknown_export_error');
redirect('dashboard.php');
?>