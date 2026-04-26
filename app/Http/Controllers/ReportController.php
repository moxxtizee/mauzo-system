<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index(Request $request)
    {
        // For simplicity, we'll use the export functionality based on type
        $type = $request->get('type', 'daily'); // daily, monthly, yearly
        
        $data = $this->getReportData($type);
        
        if ($request->has('export')) {
            return $this->exportWord($data['sales'], $data['totalSales'], $data['totalExpenses'], $data['profit'], $data['title']);
        }

        return redirect()->route('dashboard');
    }

    private function getReportData($type)
    {
        $sales = $this->firebase->getAllSales();
        $expenses = $this->firebase->getAllExpenses();
        
        $filteredSales = [];
        $filteredExpenses = [];
        $totalSales = 0;
        $totalExpenses = 0;
        $title = "";

        $now = Carbon::now();

        if ($type === 'daily') {
            $target = $now->format('Y-m-d');
            $title = "Daily Report - " . $target;
            foreach ($sales as $s) {
                if (isset($s['created_at']) && Carbon::parse($s['created_at'])->format('Y-m-d') === $target) {
                    $filteredSales[] = $s;
                    $totalSales += $s['total_price'] ?? 0;
                }
            }
            foreach ($expenses as $e) {
                if (isset($e['created_at']) && Carbon::parse($e['created_at'])->format('Y-m-d') === $target) {
                    $filteredExpenses[] = $e;
                    $totalExpenses += $e['amount'] ?? 0;
                }
            }
        } elseif ($type === 'monthly') {
            $target = $now->format('Y-m');
            $title = "Monthly Report - " . $now->format('F Y');
            foreach ($sales as $s) {
                if (isset($s['created_at']) && Carbon::parse($s['created_at'])->format('Y-m') === $target) {
                    $filteredSales[] = $s;
                    $totalSales += $s['total_price'] ?? 0;
                }
            }
            foreach ($expenses as $e) {
                if (isset($e['created_at']) && Carbon::parse($e['created_at'])->format('Y-m') === $target) {
                    $filteredExpenses[] = $e;
                    $totalExpenses += $e['amount'] ?? 0;
                }
            }
        } elseif ($type === 'yearly') {
            $target = $now->format('Y');
            $title = "Yearly Report - " . $target;
            foreach ($sales as $s) {
                if (isset($s['created_at']) && Carbon::parse($s['created_at'])->format('Y') === $target) {
                    $filteredSales[] = $s;
                    $totalSales += $s['total_price'] ?? 0;
                }
            }
            foreach ($expenses as $e) {
                if (isset($e['created_at']) && Carbon::parse($e['created_at'])->format('Y') === $target) {
                    $filteredExpenses[] = $e;
                    $totalExpenses += $e['amount'] ?? 0;
                }
            }
        }

        return [
            'sales' => $filteredSales,
            'totalSales' => $totalSales,
            'totalExpenses' => $totalExpenses,
            'profit' => $totalSales - $totalExpenses,
            'title' => $title
        ];
    }

    private function exportWord($sales, $totalSales, $totalExpenses, $profit, $title)
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addTitle($title, 1);
        $section->addText("Generated on: " . now()->format('d M, Y H:i'));
        $section->addTextBreak(1);

        $section->addText("FINANCIAL SUMMARY", ['bold' => true, 'size' => 14]);
        $section->addText("Total Sales: Tsh " . number_format($totalSales));
        $section->addText("Total Expenses: Tsh " . number_format($totalExpenses));
        $section->addText("Net Profit: Tsh " . number_format($profit), ['bold' => true, 'color' => ($profit >= 0 ? '008000' : 'FF0000')]);
        $section->addTextBreak(1);

        $section->addText("SALES TRANSACTIONS", ['bold' => true]);
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '999999', 'cellMargin' => 80]);
        $table->addRow();
        $table->addCell(4000)->addText('Date', ['bold' => true]);
        $table->addCell(5000)->addText('Amount (Tsh)', ['bold' => true]);

        foreach ($sales as $sale) {
            $table->addRow();
            $table->addCell(4000)->addText(Carbon::parse($sale['created_at'])->format('d M, Y H:i'));
            $table->addCell(5000)->addText(number_format($sale['total_price'] ?? 0));
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $fileName = str_replace(' ', '_', strtolower($title)) . '.docx';
        
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
