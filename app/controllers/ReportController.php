<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Report.php';

class ReportController {
    private $db;
    private $report;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->report = new Report($this->db);
    }

    public function getMonthlyReport() {
        $data = $this->report->getMonthlyReport();
        $stats = $this->report->getMonthlyStats();

        return [
            'success' => true,
            'data' => $data,
            'stats' => $stats,
            'code' => 200
        ];
    }

    public function getBestsellers($limit = 50) {
        $limit = (int)$limit;
        $bestsellers = $this->report->getBestsellers($limit);

        return [
            'success' => true,
            'bestsellers' => $bestsellers,
            'code' => 200
        ];
    }

    public function getReportByMonth($month, $year) {
        if (empty($month) || empty($year)) {
            return [
                'success' => false,
                'message' => 'Month and year are required',
                'code' => 400
            ];
        }

        $month = (int)$month;
        $year = (int)$year;

        if ($month < 1 || $month > 12) {
            return [
                'success' => false,
                'message' => 'Invalid month',
                'code' => 400
            ];
        }

        $data = $this->report->getReportByMonth($month, $year);
        $stats = $this->report->getStatsByMonth($month, $year);

        return [
            'success' => true,
            'data' => $data,
            'stats' => $stats,
            'code' => 200
        ];
    }

    public function getTotalRevenue() {
        $total = $this->report->getTotalRevenue();

        return [
            'success' => true,
            'total' => $total,
            'code' => 200
        ];
    }

    public function getTopCustomers($limit = 10) {
        $limit = (int)$limit;
        $customers = $this->report->getTopCustomers($limit);

        return [
            'success' => true,
            'customers' => $customers,
            'code' => 200
        ];
    }

    public function getDailyRevenue($days = 30) {
        $days = max(1, (int)$days);
        $data = $this->report->getDailyRevenue($days);

        return [
            'success' => true,
            'data' => $data,
            'code' => 200
        ];
    }

    public function getOrderStatusBreakdown() {
        $breakdown = $this->report->getOrderStatusBreakdown();

        return [
            'success' => true,
            'breakdown' => $breakdown,
            'code' => 200
        ];
    }
}
?>
