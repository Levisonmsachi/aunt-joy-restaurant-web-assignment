<?php

if (!function_exists('generateCSVContent')) {
    function generateCSVContent($data, $headers = []) {
        $csv = '';

        if (!empty($headers)) {
            $csv = implode(',', array_map('escapeCsvField', $headers)) . "\n";
        }

        foreach ($data as $row) {
            if (is_array($row)) {
                $csv .= implode(',', array_map('escapeCsvField', $row)) . "\n";
            }
        }

        return $csv;
    }
}

if (!function_exists('escapeCsvField')) {
    function escapeCsvField($field) {
        if (is_null($field)) {
            return '';
        }

        $field = (string)$field;

        if (strpos($field, ',') !== false || strpos($field, '"') !== false || strpos($field, "\n") !== false) {
            return '"' . str_replace('"', '""', $field) . '"';
        }

        return $field;
    }
}

if (!function_exists('downloadCSV')) {
    function downloadCSV($filename, $content) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo $content;
        exit;
    }
}

if (!function_exists('downloadExcel')) {
    function downloadExcel($filename, $content) {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo $content;
        exit;
    }
}

if (!function_exists('formatDataForExport')) {
    function formatDataForExport($data) {
        $formatted = [];

        foreach ($data as $row) {
            $formatted_row = [];
            foreach ($row as $key => $value) {
                if (is_array($value)) {
                    $formatted_row[$key] = json_encode($value);
                } elseif ($value instanceof DateTime) {
                    $formatted_row[$key] = $value->format('Y-m-d H:i:s');
                } else {
                    $formatted_row[$key] = (string)$value;
                }
            }
            $formatted[] = $formatted_row;
        }

        return $formatted;
    }
}

if (!function_exists('getExportHeaders')) {
    function getExportHeaders($type = 'monthly_report') {
        $headers = [
            'monthly_report' => ['Date', 'Orders', 'Revenue'],
            'bestsellers' => ['Meal Name', 'Category', 'Price', 'Times Ordered', 'Total Quantity', 'Total Revenue'],
            'orders' => ['Order ID', 'Customer', 'Amount', 'Status', 'Delivery Address', 'Date'],
            'users' => ['Full Name', 'Email', 'Phone', 'Role', 'Active', 'Created Date'],
            'daily_revenue' => ['Date', 'Orders', 'Revenue']
        ];

        return $headers[$type] ?? [];
    }
}

if (!function_exists('generatePDFHeader')) {
    function generatePDFHeader() {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th { background-color: #333; color: white; padding: 10px; text-align: left; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; }
        table tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Aunt Joy\'s Restaurant</h1>
        <p>Report Generated on ' . date('F d, Y H:i:s') . '</p>
    </div>';
    }
}

if (!function_exists('generatePDFFooter')) {
    function generatePDFFooter() {
        return '<div class="footer">
        <p>This report was generated automatically. For more information, please contact the restaurant.</p>
        <p>&copy; ' . date('Y') . ' Aunt Joy\'s Restaurant. All rights reserved.</p>
    </div>
</body>
</html>';
    }
}

if (!function_exists('generateMonthlyReportPDF')) {
    function generateMonthlyReportPDF($data, $stats) {
        $html = generatePDFHeader();
        $html .= '<h2>Monthly Sales Report</h2>';
        $html .= '<div style="margin: 20px 0;">';
        $html .= '<p><strong>Total Orders:</strong> ' . ($stats['total_orders'] ?? 0) . '</p>';
        $html .= '<p><strong>Total Revenue:</strong> MK ' . number_format($stats['total_revenue'] ?? 0, 2) . '</p>';
        $html .= '<p><strong>Average Order Value:</strong> MK ' . number_format($stats['avg_order_value'] ?? 0, 2) . '</p>';
        $html .= '</div>';

        $html .= '<table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($data as $row) {
            $html .= '<tr>';
            $html .= '<td>' . ($row['date'] ?? '-') . '</td>';
            $html .= '<td>' . ($row['order_count'] ?? 0) . '</td>';
            $html .= '<td>MK ' . number_format($row['daily_revenue'] ?? 0, 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        $html .= generatePDFFooter();

        return $html;
    }
}

if (!function_exists('generateBestsellersReportPDF')) {
    function generateBestsellersReportPDF($data) {
        $html = generatePDFHeader();
        $html .= '<h2>Best Sellers Report</h2>';

        $html .= '<table>
            <thead>
                <tr>
                    <th>Meal Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Times Ordered</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($data as $row) {
            $html .= '<tr>';
            $html .= '<td>' . ($row['name'] ?? '-') . '</td>';
            $html .= '<td>' . ($row['category'] ?? '-') . '</td>';
            $html .= '<td>MK ' . number_format($row['price'] ?? 0, 2) . '</td>';
            $html .= '<td>' . ($row['times_ordered'] ?? 0) . '</td>';
            $html .= '<td>MK ' . number_format($row['total_revenue'] ?? 0, 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        $html .= generatePDFFooter();

        return $html;
    }
}

if (!function_exists('saveAsFile')) {
    function saveAsFile($content, $filename, $format = 'html') {
        $upload_dir = __DIR__ . '/../../public/uploads/exports/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_path = $upload_dir . $filename;

        if (file_put_contents($file_path, $content)) {
            return ['success' => true, 'file_path' => $file_path, 'url' => '/aunt-joy-restaurant/public/uploads/exports/' . $filename];
        }

        return ['success' => false, 'message' => 'Failed to save file'];
    }
}

?>
