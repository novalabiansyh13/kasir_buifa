<?php

namespace App\Services\Kasir;

use App\Models\BarangModel;
use App\Models\DetailTransaksiModel;
use App\Models\KasbonModel;
use App\Models\TransaksiModel;
use DomainException;
use Exception;

class KasirService
{
    protected ?BarangModel $barang = null;
    protected ?TransaksiModel $transaksi = null;
    protected ?DetailTransaksiModel $detail = null;
    protected ?KasbonModel $kasbon = null;
    protected $db = null;

    public function __construct(
        ?BarangModel $barang = null,
        ?TransaksiModel $transaksi = null,
        ?DetailTransaksiModel $detail = null,
        $db = null,
        ?KasbonModel $kasbon = null
    ) {
        $this->barang = $barang;
        $this->transaksi = $transaksi;
        $this->detail = $detail;
        $this->db = $db;
        $this->kasbon = $kasbon;
    }

    protected function getKasbonModel(): KasbonModel
    {
        if ($this->kasbon === null) {
            $this->kasbon = new KasbonModel();
        }
        return $this->kasbon;
    }

    protected function getBarangModel(): BarangModel
    {
        if ($this->barang === null) {
            $this->barang = new BarangModel();
        }
        return $this->barang;
    }

    protected function getTransaksiModel(): TransaksiModel
    {
        if ($this->transaksi === null) {
            $this->transaksi = new TransaksiModel();
        }
        return $this->transaksi;
    }

    protected function getDetailModel(): DetailTransaksiModel
    {
        if ($this->detail === null) {
            $this->detail = new DetailTransaksiModel();
        }
        return $this->detail;
    }

    protected function getDb()
    {
        if ($this->db === null) {
            $this->db = db_connect();
        }
        return $this->db;
    }

    /**
     * Memproses keranjang belanja dan menyimpan data transaksi beserta detailnya.
     * Mendukung metode bayar tunai maupun kasbon.
     *
     * @param array $items
     * @param array $pembayaran
     * @return array
     * @throws DomainException|Exception
     */
    public function simpanTransaksi(array $items, array $pembayaran = []): array
    {
        if (empty($items)) {
            throw new DomainException('Keranjang belanja masih kosong.');
        }

        $metode = strtolower(trim($pembayaran['metode'] ?? 'tunai'));
        $namaPelanggan = '';
        if ($metode === 'kasbon') {
            $namaPelanggan = trim($pembayaran['nama_pelanggan'] ?? '');
            if (empty($namaPelanggan)) {
                throw new DomainException('Nama pelanggan kasbon wajib diisi.');
            }
        }

        $totalBayar = 0;
        $totalMargin = 0;
        $detailRows = [];
        $itemSummaries = [];
        $barangModel = $this->getBarangModel();

        foreach ($items as $item) {
            $idItem = !empty($item['id_barang']) ? $item['id_barang'] : ($item['id'] ?? null);
            if (empty($idItem)) {
                continue;
            }
            $rawId = is_numeric($idItem) ? (int) $idItem : decrypting($idItem);
            $barang = $barangModel->getOne($rawId);
            if (empty($barang)) {
                continue;
            }

            $jumlah = max(1, (int) ($item['jumlah'] ?? $item['qty'] ?? 1));
            $hargaJual = (float) $barang['harga_jual'];
            $marginSatuan = (float) $barang['margin'];

            $subtotalHarga = $hargaJual * $jumlah;
            $subtotalMargin = $marginSatuan * $jumlah;

            $totalBayar += $subtotalHarga;
            $totalMargin += $subtotalMargin;
            $itemSummaries[] = ($barang['nama_barang'] ?? 'Produk') . ' (x' . $jumlah . ')';

            $detailRows[] = [
                'id_barang'         => (int) $barang['id_barang'],
                'jumlah'            => $jumlah,
                'harga_jual_satuan' => $hargaJual,
                'margin_satuan'     => $marginSatuan,
                'subtotal_harga'    => $subtotalHarga,
                'subtotal_margin'   => $subtotalMargin,
            ];
        }

        if (empty($detailRows)) {
            throw new DomainException('Tidak ada produk valid yang ditemukan di keranjang.');
        }

        $db = $this->getDb();
        $db->transBegin();
        try {
            $this->getTransaksiModel()->store([
                'total_bayar'  => $totalBayar,
                'total_margin' => $totalMargin,
                'metode_bayar' => $metode === 'kasbon' ? 'kasbon' : 'tunai',
            ]);

            $idTransaksi = (int) $db->insertID();

            foreach ($detailRows as &$row) {
                $row['id_transaksi'] = $idTransaksi;
            }
            unset($row);

            $this->getDetailModel()->storeBatch($detailRows);

            $idKasbon = null;
            if ($metode === 'kasbon') {
                $username = !empty($pembayaran['username']) ? $pembayaran['username'] : (function_exists('getCurrentUsername') ? getCurrentUsername() : 'system');
                $catatanKasbon = !empty($pembayaran['catatan']) ? trim($pembayaran['catatan']) : ('Belanja POS: ' . implode(', ', $itemSummaries));
                $now = date('Y-m-d H:i:s');

                $idKasbon = (int) $this->getKasbonModel()->store([
                    'nama_pelanggan' => $namaPelanggan,
                    'no_telepon'     => !empty($pembayaran['no_telepon']) ? trim($pembayaran['no_telepon']) : null,
                    'tanggal_kasbon' => $now,
                    'total_kasbon'   => $totalBayar,
                    'total_terbayar' => 0.0,
                    'sisa_kasbon'    => $totalBayar,
                    'status'         => 'belum_lunas',
                    'catatan'        => $catatanKasbon,
                    'id_transaksi'   => $idTransaksi,
                    'createddate'    => $now,
                    'createdby'      => $username,
                    'updateddate'    => $now,
                    'updatedby'      => $username,
                ]);
            }

            $db->transCommit();

            $output = [
                'id_transaksi' => $idTransaksi,
                'total_bayar'  => $totalBayar,
                'total_margin' => $totalMargin,
                'metode_bayar' => $metode === 'kasbon' ? 'kasbon' : 'tunai',
            ];
            if ($metode === 'kasbon') {
                $output['id_kasbon'] = $idKasbon;
                $output['nama_pelanggan'] = $namaPelanggan;
            }

            return $output;
        } catch (Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Mengambil daftar produk untuk katalog POS dengan paginasi dan filter server-side.
     *
     * @param string|null $search
     * @param int|null $categoryId
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public function getProductsCatalog(?string $search = '', ?int $categoryId = null, int $page = 1, int $perPage = 12): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));

        $result = $this->getBarangModel()->getPaginated(
            $search ?? '',
            $categoryId ? (string) $categoryId : '',
            $page,
            $perPage
        );

        $formatted = [];
        foreach ($result['rows'] as $row) {
            $catId = !empty($row['categoryid']) ? (int) $row['categoryid'] : null;
            $formatted[] = [
                'id_barang'            => (int) $row['id_barang'],
                'id_barang_encrypted'  => encrypting($row['id_barang']),
                'nama_barang'          => $row['nama_barang'],
                'harga_jual'           => (float) $row['harga_jual'],
                'harga_jual_formatted' => formatRupiah((float) $row['harga_jual']),
                'satuan'               => $row['satuan'] ?? 'pcs',
                'categoryid'           => $catId,
                'categoryname'         => $row['categoryname'] ?? 'Umum',
                'foto'                 => $row['foto'] ?? null,
                'image_url'            => getProductImage($row['foto'] ?? null, $catId),
            ];
        }

        $totalPages = $result['total'] > 0 ? (int) ceil($result['total'] / $result['perPage']) : 1;

        return [
            'data'        => $formatted,
            'total'       => (int) $result['total'],
            'page'        => (int) $result['page'],
            'per_page'    => (int) $result['perPage'],
            'total_pages' => $totalPages,
        ];
    }
}
