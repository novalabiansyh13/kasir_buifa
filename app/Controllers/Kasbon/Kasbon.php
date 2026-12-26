<?php

namespace App\Controllers\Kasbon;

use App\Controllers\BaseController;
use App\Helpers\Datatables\Datatables;
use App\Models\KasbonModel;
use App\Services\Kasbon\KasbonService;
use DomainException;
use Exception;

class Kasbon extends BaseController
{
    protected KasbonService $kasbonService;
    protected KasbonModel $kasbonModel;
    protected array $arrbc;

    public function __construct(?KasbonService $kasbonService = null, ?KasbonModel $kasbonModel = null)
    {
        $dataakses = sessionMenu('kasbon');
        $this->setArrayAccess($dataakses);
        $this->kasbonService = $kasbonService ?? new KasbonService();
        $this->kasbonModel = $kasbonModel ?? new KasbonModel();
        $this->arrbc = [
            [
                'Transaction',
                'Buku Kasbon',
            ]
        ];
    }

    public function index()
    {
        [$startDate, $endDate] = $this->kasbonService->sanitizeDateRange(null, null);
        $summary = $this->kasbonService->getSummary($startDate, $endDate);

        return view('kasbon/v_kasbon', [
            'title'      => 'Buku Kasbon &bull; Kasir Pintar Bu Ifa',
            'breadcrumb' => $this->arrbc,
            'akses'      => $this->getArrayAccess(),
            'section'    => 'Transaction',
            'summary'    => $summary,
            'startDate'  => $startDate,
            'endDate'    => $endDate,
        ]);
    }

    public function datatable()
    {
        $this->response->setContentType('application/json');
        $status = trim((string) ($this->getPost('status') ?? 'belum_lunas'));
        if (!in_array($status, ['belum_lunas', 'lunas'], true)) {
            $status = null;
        }
        $rawStart = $this->getPost('start_date');
        $rawEnd   = $this->getPost('end_date');
        [$startDate, $endDate] = $this->kasbonService->sanitizeDateRange($rawStart, $rawEnd);

        $table = Datatables::method([KasbonModel::class, 'getKasbonList'], 'searchable')
            ->setParams([$status, $startDate, $endDate])
            ->make();

        $table->updateRow(function ($db, $no) {
            $encId = encrypting($db->id_kasbon);
            $escNama = esc($db->nama_pelanggan);
            $isLunas = $db->status === 'lunas';
            $sisa = (float) $db->sisa_kasbon;
            $total = (float) $db->total_kasbon;
            $terbayar = (float) $db->total_terbayar;

            // 1. Tanggal (Badge identik Riwayat Transaksi)
            $colTanggal = "<span class='px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 inline-flex items-center gap-1'><i class='bi bi-calendar3 text-[10px] text-sky-600 dark:text-cyan-400'></i>" . esc($db->tanggal) . "</span>";

            // 2. Jam (Badge identik Riwayat Transaksi)
            $colJam = "<span class='px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 inline-flex items-center gap-1'><i class='bi bi-clock text-[10px] text-amber-500'></i>" . esc($db->jam) . "</span>";

            // 3. Pelanggan & Catatan & Kontak WA
            $phone = esc($db->no_telepon);
            $waBadge = '';
            if (!empty($phone) && $phone !== '-') {
                $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                }
                $waLink = "https://wa.me/{$cleanPhone}";
                $waBadge = "<a href='{$waLink}' target='_blank' rel='noopener noreferrer' class='inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-100/70 dark:bg-emerald-950 border border-emerald-300/60 dark:border-emerald-800 no-underline hover:bg-emerald-200 transition-colors' title='Hubungi via WhatsApp'><i class='bi bi-whatsapp text-[10px] text-emerald-600 dark:text-emerald-400'></i> {$phone}</a>";
            }

            $catatanText = '';
            if (!empty($db->catatan) && $db->catatan !== '-') {
                $catatanText = "<span class='text-[11px] text-slate-500 dark:text-slate-400 block line-clamp-1 mt-0.5' title='" . esc($db->catatan) . "'><i class='bi bi-chat-left-text text-[10px] me-1 text-slate-400'></i>" . esc($db->catatan) . "</span>";
            }

            $colPelanggan = "
                <div class='min-w-[150px] space-y-0.5'>
                    <div class='flex items-center gap-1.5 flex-wrap'>
                        <span class='font-bold text-slate-800 dark:text-slate-100'>" . $escNama . "</span>
                        {$waBadge}
                    </div>
                    {$catatanText}
                </div>
            ";

            // 4. Total Kasbon (Identik Riwayat Transaksi)
            $colTotal = "<span class='font-bold font-mono text-sky-600 dark:text-cyan-400'>" . idr($total) . "</span>";

            // 5. Total Terbayar (Identik Riwayat Transaksi)
            $colTerbayar = "<span class='font-bold font-mono text-emerald-600 dark:text-emerald-400'>" . idr($terbayar) . "</span>";

            // 6. Sisa Kasbon
            $colSisa = "<span class='font-bold font-mono " . ($isLunas ? 'text-slate-400 dark:text-slate-500' : 'text-rose-600 dark:text-rose-400') . "'>" . idr($sisa) . "</span>";

            // 7. Status Badge
            if ($isLunas) {
                $colStatus = "<span class='inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60'><i class='bi bi-check-circle-fill text-[10px]'></i> Lunas</span>";
            } else {
                $colStatus = "<span class='inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60'><i class='bi bi-hourglass-split text-[10px]'></i> Belum Lunas</span>";
            }

            // 8. Aksi Cepat
            $actionButtons = "<div class='flex items-center justify-center gap-1.5'>";
            if (!$isLunas) {
                $actionButtons .= "
                    <button type='button' onclick=\"bukaModalBayarLunas('{$encId}', '{$escNama}', {$sisa})\" class='btn btn-soft-success py-1 px-2 text-xs rounded-lg font-bold flex items-center gap-1 cursor-pointer transition-transform hover:scale-105 shadow-2xs' title='Bayar Lunas Seketika'>
                        <i class='bi bi-check2-circle text-xs'></i> Lunas
                    </button>
                    <button type='button' onclick=\"bukaModalBayarCicil('{$encId}', '{$escNama}', {$sisa})\" class='btn btn-soft-primary py-1 px-2 text-xs rounded-lg font-bold flex items-center gap-1 cursor-pointer transition-transform hover:scale-105 shadow-2xs' title='Bayar Sebagian / Cicil'>
                        <i class='bi bi-cash text-xs'></i> Cicil
                    </button>
                ";
            }
            $actionButtons .= "
                <button type='button' onclick=\"bukaDetailKasbon('{$encId}')\" class='btn btn-soft-secondary py-1 px-2 text-xs rounded-lg cursor-pointer shadow-2xs' title='Lihat Riwayat & Detail'>
                    <i class='bi bi-journal-text text-xs'></i>
                </button>
                <button type='button' onclick=\"hapusKasbon('{$encId}', '{$escNama}')\" class='btn btn-soft-danger py-1 px-2 text-xs rounded-lg cursor-pointer shadow-2xs' title='Hapus Catatan Kasbon'>
                    <i class='bi bi-trash text-xs'></i>
                </button>
            </div>";

            return [
                $no,
                $colTanggal,
                $colJam,
                $colPelanggan,
                $colTotal,
                $colTerbayar,
                $colSisa,
                $colStatus,
                $actionButtons,
            ];
        });

        $summary = $this->kasbonService->getSummary($startDate, $endDate);
        $table->toJson([
            'summary' => $summary,
        ]);
    }

    public function detail($id = null)
    {
        $this->response->setContentType('application/json');
        $rawId = $id ?? $this->getPost('id_kasbon');

        if (empty($rawId)) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'ID kasbon tidak valid.',
                'csrfToken' => csrf_hash(),
            ]);
        }

        $idKasbon = is_numeric($rawId) ? (int) $rawId : (int) decrypting($rawId);

        try {
            $data = $this->kasbonService->getDetail($idKasbon);

            return $this->response->setJSON([
                'success'    => true,
                'kasbon'     => $data['kasbon'],
                'pembayaran' => $data['pembayaran'],
                'items'      => $data['items'] ?? [],
                'csrfToken'  => csrf_hash(),
            ]);
        } catch (DomainException $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => $e->getMessage(),
                'csrfToken' => csrf_hash(),
            ]);
        } catch (Exception $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'Terjadi kesalahan sistem saat mengambil detail kasbon.',
                'csrfToken' => csrf_hash(),
            ]);
        }
    }

    public function bayar()
    {
        $this->response->setContentType('application/json');
        $rawId = $this->getPost('id_kasbon');
        $nominal = (float) ($this->getPost('nominal') ?? 0);
        $catatan = trim((string) ($this->getPost('catatan') ?? ''));

        if (empty($rawId)) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'ID kasbon tidak valid.',
                'csrfToken' => csrf_hash(),
            ]);
        }

        $idKasbon = is_numeric($rawId) ? (int) $rawId : (int) decrypting($rawId);
        $username = function_exists('getCurrentUsername') ? getCurrentUsername() : 'system';

        try {
            $result = $this->kasbonService->bayarKasbon($idKasbon, $nominal, $catatan, $username);

            $pesan = $result['status'] === 'lunas'
                ? 'Pembayaran berhasil disimpan. Kasbon telah LUNAS!'
                : 'Pembayaran cicilan berhasil disimpan. Sisa hutang: ' . formatRupiah($result['sisa_kasbon']);

            return $this->response->setJSON([
                'success'   => true,
                'msg'       => $pesan,
                'data'      => $result,
                'csrfToken' => csrf_hash(),
            ]);
        } catch (DomainException $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => $e->getMessage(),
                'csrfToken' => csrf_hash(),
            ]);
        } catch (Exception $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'Terjadi kesalahan sistem saat memproses pembayaran kasbon.',
                'csrfToken' => csrf_hash(),
            ]);
        }
    }

    public function simpanManual()
    {
        $this->response->setContentType('application/json');
        $nama = trim((string) ($this->getPost('nama_pelanggan') ?? ''));
        $telepon = trim((string) ($this->getPost('no_telepon') ?? ''));
        $nominal = (float) ($this->getPost('total_kasbon') ?? 0);
        $catatan = trim((string) ($this->getPost('catatan') ?? ''));

        $username = function_exists('getCurrentUsername') ? getCurrentUsername() : 'system';

        try {
            $result = $this->kasbonService->simpanKasbon([
                'nama_pelanggan' => $nama,
                'no_telepon'     => $telepon,
                'total_kasbon'   => $nominal,
                'catatan'        => $catatan,
            ], $username);

            return $this->response->setJSON([
                'success'   => true,
                'msg'       => 'Catatan kasbon baru berhasil disimpan!',
                'data'      => $result,
                'csrfToken' => csrf_hash(),
            ]);
        } catch (DomainException $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => $e->getMessage(),
                'csrfToken' => csrf_hash(),
            ]);
        } catch (Exception $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'Terjadi kesalahan sistem saat menyimpan catatan kasbon.',
                'csrfToken' => csrf_hash(),
            ]);
        }
    }

    public function hapus()
    {
        $this->response->setContentType('application/json');
        $rawId = $this->getPost('id_kasbon');

        if (empty($rawId)) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'ID kasbon tidak valid.',
                'csrfToken' => csrf_hash(),
            ]);
        }

        $idKasbon = is_numeric($rawId) ? (int) $rawId : (int) decrypting($rawId);

        try {
            $this->kasbonService->hapusKasbon($idKasbon);

            return $this->response->setJSON([
                'success'   => true,
                'msg'       => 'Catatan kasbon berhasil dihapus!',
                'csrfToken' => csrf_hash(),
            ]);
        } catch (DomainException $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => $e->getMessage(),
                'csrfToken' => csrf_hash(),
            ]);
        } catch (Exception $e) {
            return $this->response->setJSON([
                'success'   => false,
                'msg'       => 'Terjadi kesalahan sistem saat menghapus kasbon.',
                'csrfToken' => csrf_hash(),
            ]);
        }
    }
}
