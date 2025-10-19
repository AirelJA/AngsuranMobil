<?php namespace App\Controllers;
use App\Models\kontrak_model;
use App\Models\angsuran_model;

class AngsuranMobilController extends BaseController
{
    protected $kontrakModel;
    protected $jadwalModel;
    // protected $db;

    public function __construct()
    {
        $this->kontrakModel = new kontrak_model();
        $this->jadwalModel = new angsuran_model();
        // $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data['kontrak'] = $this->kontrakModel->findAll();
        return view('kredit/index', $data);
    }

    public function show($kontrak_no = null)
    {
        if (!$kontrak_no) return redirect()->to('/');
        $kontrak = $this->kontrakModel->where('KONTRAK_NO', $kontrak_no)->first();
        if (!$kontrak) return redirect()->to('/');

        $jadwal = $this->jadwalModel->where('KONTRAK_NO', $kontrak_no)->orderBy('ANGSURAN_KE','ASC')->findAll();

        $refDate = '2024-08-14';
        $totalJatuhTempo = 0;
        foreach ($jadwal as $j) {
            if ($j['TANGGAL_JATUH_TEMPO'] <= $refDate) {
                $totalJatuhTempo += (float)$j['ANGSURAN_PER_BULAN'];
            }
        }

        $paid_through = 5;
        $denda_rows = [];
        $total_denda = 0;
        foreach ($jadwal as $j) {
            if ($j['ANGSURAN_KE'] > $paid_through && $j['TANGGAL_JATUH_TEMPO'] <= $refDate) {
                $days_late = (new \DateTime($refDate))->diff(new \DateTime($j['TANGGAL_JATUH_TEMPO']))->days;
                $days_late = max(0, (int)$days_late);
                $denda = $days_late * 0.001 * (float)$j['ANGSURAN_PER_BULAN'];
                $denda_rows[] = [
                    'INSTALLMENT_NO' => $j['ANGSURAN_KE'],
                    'HARI_KETERLAMBATAN' => $days_late,
                    'TOTAL_DENDA' => round($denda, 2),
                ];
                $total_denda += $denda;
            }
        }

        $data = [
            'kontrak' => $kontrak,
            'jadwal' => $jadwal,
            'refDate' => $refDate,
            'totalJatuhTempo' => $totalJatuhTempo,
            'dendaRows' => $denda_rows,
            'totalDenda' => round($total_denda,2),
        ];

        return view('kredit/show', $data);
    }

    // simple seed-runner
    // public function seed()
    // {
    //     $file = WRITEPATH . 'seed.sql';
    //     if (!file_exists($file)) {
    //         return "File seed.sql tidak ditemukan. Gunakan php spark db:seed untuk mengisi data.";
    //     }

    //     $sql = file_get_contents($file);
    //     $this->db->query($sql);
    //     return redirect()->to('/');
    // }
}