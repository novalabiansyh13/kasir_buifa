<?php

namespace App\Services\Kasbon;

use App\Models\KasbonModel;
use App\Models\KasbonPembayaranModel;
use DomainException;
use Exception;

class KasbonService
{
    protected ?KasbonModel $kasbonModel = null;
    protected ?KasbonPembayaranModel $pembayaranModel = null;
    protected $db = null;

    public function __construct(
        ?KasbonModel $kasbonModel = null,
        ?KasbonPembayaranModel $pembayaranModel = null,
        $db = null
    ) {
        $this->kasbonModel = $kasbonModel;
        $this->pembayaranModel = $pembayaranModel;
        $this->db = $db;
    }

    protected function getKasbonModel(): KasbonModel
    {
        if ($this->kasbonModel === null) {
            $this->kasbonModel = new KasbonModel();
        }
        return $this->kasbonModel;
    }

    protected function getPembayaranModel(): KasbonPembayaranModel
    {
        if ($this->pembayaranModel === null) {
            $this->pembayaranModel = new KasbonPembayaranModel();
        }
        return $this->pembayaranModel;
    }

    protected function getDb()
    {
        if ($this->db === null) {
            $this->db = db_connect();
        }
        return $this->db;
    }

    /**
     * Menyimpan data kasbon baru (dari checkout kasir atau input manual).
     *
     * @param array $data
     * @param string $username
     * @return array
     * @throws DomainException
     */
    public function simpanKasbon(array $data, string $username = 'system'): array
    {
        $nama = trim($data['nama_pelanggan'] ?? '');
        $total = (float) ($data['total_kasbon'] ?? 0);

        if (empty($nama)) {
            throw new DomainException('Nama pelanggan wajib diisi.');
        }
        if ($total <= 0) {
            throw new DomainException('Nominal kasbon harus lebih dari 0.');
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'nama_pelanggan' => $nama,
            'no_telepon'     => !empty($data['no_telepon']) ? trim($data['no_telepon']) : null,
            'tanggal_kasbon' => $data['tanggal_kasbon'] ?? $now,
            'total_kasbon'   => $total,
            'total_terbayar' => 0.0,
            'sisa_kasbon'    => $total,
            'status'         => 'belum_lunas',
            'catatan'        => !empty($data['catatan']) ? trim($data['catatan']) : null,
            'id_transaksi'   => !empty($data['id_transaksi']) ? (int) $data['id_transaksi'] : null,
            'createddate'    => $now,
            'createdby'      => $username,
            'updateddate'    => $now,
            'updatedby'      => $username,
        ];

        $id = (int) $this->getKasbonModel()->store($payload);
        $payload['id_kasbon'] = $id;

        return $payload;
    }

    /**
     * Memproses pembayaran kasbon (lunas instan maupun cicilan parsial).
     *
     * @param int $idKasbon
     * @param float $nominal
     * @param string|null $catatan
     * @param string $username
     * @return array
     * @throws DomainException|Exception
     */
    public function bayarKasbon(int $idKasbon, float $nominal, ?string $catatan = null, string $username = 'system'): array
    {
        if ($nominal <= 0) {
            throw new DomainException('Nominal pembayaran harus lebih dari 0.');
        }

        $kasbon = $this->getKasbonModel()->getOne($idKasbon);
        if (!$kasbon) {
            throw new DomainException('Data kasbon tidak ditemukan.');
        }

        if (($kasbon['status'] ?? '') === 'lunas') {
            throw new DomainException('Kasbon ini sudah lunas.');
        }

        $sisaLama = (float) $kasbon['sisa_kasbon'];
        if ($nominal > $sisaLama) {
            throw new DomainException('Nominal pembayaran melebihi sisa hutang.');
        }

        $terbayarBaru = (float) $kasbon['total_terbayar'] + $nominal;
        $sisaBaru = max(0.0, $sisaLama - $nominal);
        $statusBaru = ($sisaBaru <= 0.001) ? 'lunas' : 'belum_lunas';
        $now = date('Y-m-d H:i:s');

        $db = $this->getDb();
        $db->transBegin();
        try {
            $this->getPembayaranModel()->store([
                'id_kasbon'     => $idKasbon,
                'tanggal_bayar' => $now,
                'nominal_bayar' => $nominal,
                'catatan'       => !empty($catatan) ? trim($catatan) : null,
                'createddate'   => $now,
                'createdby'     => $username,
            ]);

            $this->getKasbonModel()->edit([
                'total_terbayar' => $terbayarBaru,
                'sisa_kasbon'    => $sisaBaru,
                'status'         => $statusBaru,
                'updateddate'    => $now,
                'updatedby'      => $username,
            ], $idKasbon);

            $db->transCommit();

            return [
                'id_kasbon'      => $idKasbon,
                'nominal_bayar'  => $nominal,
                'total_terbayar' => $terbayarBaru,
                'sisa_kasbon'    => $sisaBaru,
                'status'         => $statusBaru,
            ];
        } catch (Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Membersihkan dan memvalidasi rentang tanggal filter kasbon.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array [startDate, endDate]
     */
    public function sanitizeDateRange(?string $startDate, ?string $endDate): array
    {
        $start = !empty($startDate) && strtotime($startDate) ? date('Y-m-d', strtotime($startDate)) : date('Y-m-01');
        $end   = !empty($endDate) && strtotime($endDate) ? date('Y-m-d', strtotime($endDate)) : date('Y-m-t');

        if ($start > $end) {
            $temp = $start;
            $start = $end;
            $end = $temp;
        }

        return [$start, $end];
    }

    /**
     * Mengambil detail kasbon beserta riwayat pembayaran dan rincian barang POS (jika ada).
     *
     * @param int $idKasbon
     * @return array
     * @throws DomainException
     */
    public function getDetail(int $idKasbon): array
    {
        $kasbon = $this->getKasbonModel()->getOne($idKasbon);
        if (!$kasbon) {
            throw new DomainException('Data kasbon tidak ditemukan.');
        }

        $pembayaran = $this->getPembayaranModel()->getByKasbon($idKasbon);

        $items = [];
        if (!empty($kasbon['id_transaksi'])) {
            $items = $this->getDb()->table('detail_transaksi dt')
                ->select('dt.*, b.nama_barang')
                ->join('barang b', 'b.id_barang = dt.id_barang', 'left')
                ->where('dt.id_transaksi', (int) $kasbon['id_transaksi'])
                ->get()
                ->getResultArray();
        }

        return [
            'kasbon'     => $kasbon,
            'pembayaran' => $pembayaran,
            'items'      => $items,
        ];
    }

    /**
     * Menghapus kasbon.
     *
     * @param int $idKasbon
     * @return bool
     * @throws DomainException
     */
    public function hapusKasbon(int $idKasbon): bool
    {
        $kasbon = $this->getKasbonModel()->getOne($idKasbon);
        if (!$kasbon) {
            throw new DomainException('Data kasbon tidak ditemukan.');
        }

        $this->getKasbonModel()->destroy($idKasbon);
        return true;
    }

    /**
     * Mengambil data rekap/ringkasan piutang pelanggan.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getSummary(?string $startDate = null, ?string $endDate = null): array
    {
        return $this->getKasbonModel()->getSummary($startDate, $endDate);
    }
}
