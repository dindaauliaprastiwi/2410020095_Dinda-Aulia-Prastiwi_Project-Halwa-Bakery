<?php
namespace App\Http\Controllers;
use App\Models\Transaction; use Illuminate\Http\Request; use Barryvdh\DomPDF\Facade\Pdf;
class ReportController extends Controller {
 private function data(Request $r){ $d=$r->validate(['from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from']); $q=Transaction::with('user')->with('items')->when($d['from']??null,fn($x,$v)=>$x->whereDate('trans_date','>=',$v))->when($d['to']??null,fn($x,$v)=>$x->whereDate('trans_date','<=',$v))->latest('trans_date'); return [$q->get(),$d]; }
 public function index(Request $r){ [$transactions,$filters]=$this->data($r); $total=$transactions->sum('total'); return view('reports.index',compact('transactions','filters','total')); }
 public function pdf(Request $r){ [$transactions,$filters]=$this->data($r); $pdf=Pdf::loadView('reports.pdf',compact('transactions','filters'))->setPaper('a4','portrait'); return $pdf->download('laporan-penjualan-halwa-bakery.pdf'); }
}
