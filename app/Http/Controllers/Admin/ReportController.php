<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Services\AdminReportService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly AdminReportService $reportService) {}

    /**
     * Display filtered operational shipment reports.
     */
    public function index(ReportFilterRequest $request): View
    {
        $range = $request->resolveDateRange();
        $report = $this->reportService->buildReport($range['startDate'], $range['endDate']);

        return view('admin.reports.index', [
            'period' => $range['period'],
            'startDate' => $range['startDate'],
            'endDate' => $range['endDate'],
            'totalShipments' => $report['totalShipments'],
            'totalRevenue' => $report['totalRevenue'],
            'statusCounts' => $report['statusCounts'],
            'dailyRecap' => $report['dailyRecap'],
            'courierBreakdown' => $report['courierBreakdown'],
        ]);
    }

    /**
     * Stream a CSV download of shipments matching the validated report filter.
     */
    public function export(ReportFilterRequest $request): StreamedResponse
    {
        $range = $request->resolveDateRange();
        $startDate = $range['startDate'];
        $endDate = $range['endDate'];

        $fileName = sprintf(
            'laporan-pengiriman-kirimcepat-%s-sd-%s.csv',
            $startDate->format('Ymd'),
            $endDate->format('Ymd')
        );

        $query = $this->reportService->exportQuery($startDate, $endDate);

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nomor Resi',
                'Tanggal Dibuat',
                'Pengirim',
                'Kota Asal',
                'Penerima',
                'Kota Tujuan',
                'Layanan',
                'Berat Ditagihkan (kg)',
                'Biaya Pengiriman (Rp)',
                'Status',
                'Kurir',
            ]);

            $query->chunk(200, function ($shipments) use ($handle): void {
                foreach ($shipments as $shipment) {
                    fputcsv($handle, [
                        $this->sanitizeCsvCell($shipment->tracking_number),
                        $shipment->created_at?->format('Y-m-d H:i:s') ?? '',
                        $this->sanitizeCsvCell($shipment->sender_name),
                        $this->sanitizeCsvCell($shipment->sender_city),
                        $this->sanitizeCsvCell($shipment->recipient_name),
                        $this->sanitizeCsvCell($shipment->recipient_city),
                        $this->sanitizeCsvCell($shipment->service_type),
                        $shipment->chargeable_weight,
                        $shipment->shipping_cost,
                        $shipment->status,
                        $this->sanitizeCsvCell($shipment->courier?->name ?? 'Belum ditugaskan'),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Neutralize spreadsheet formula prefixes in exported CSV text cells.
     */
    private function sanitizeCsvCell(?string $value): string
    {
        $text = (string) $value;

        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
