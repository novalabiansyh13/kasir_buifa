<?php

namespace Tests\Unit;

use App\Models\BarangModel;
use App\Models\DetailTransaksiModel;
use App\Models\KasbonModel;
use App\Models\TransaksiModel;
use App\Services\Kasir\KasirService;
use CodeIgniter\Test\CIUnitTestCase;
use DomainException;

/**
 * @internal
 */
final class KasirServiceTest extends CIUnitTestCase
{
    public function testSimpanTransaksiThrowsExceptionWhenItemsEmpty(): void
    {
        $service = new KasirService();
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Keranjang belanja masih kosong.');
        $service->simpanTransaksi([]);
    }

    public function testSimpanTransaksiThrowsExceptionWhenNoValidProducts(): void
    {
        $mockBarang = $this->createMock(BarangModel::class);
        $mockBarang->method('getOne')->willReturn(null);

        $service = new KasirService($mockBarang);
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Tidak ada produk valid yang ditemukan di keranjang.');
        $service->simpanTransaksi([['id_barang' => 9999, 'jumlah' => 1]]);
    }

    public function testSimpanTransaksiSuccessWithMocks(): void
    {
        $mockBarang = $this->createMock(BarangModel::class);
        $mockBarang->method('getOne')->with(1)->willReturn([
            'id_barang'  => 1,
            'nama_barang'=> 'Indomie Goreng',
            'harga_jual' => 3500.0,
            'margin'     => 500.0,
        ]);

        $mockTransaksi = $this->createMock(TransaksiModel::class);
        $mockTransaksi->expects($this->once())
            ->method('store')
            ->with([
                'total_bayar'  => 7000.0,
                'total_margin' => 1000.0,
                'metode_bayar' => 'tunai',
            ]);

        $mockDetail = $this->createMock(DetailTransaksiModel::class);
        $mockDetail->expects($this->once())
            ->method('storeBatch')
            ->with([
                [
                    'id_barang'         => 1,
                    'jumlah'            => 2,
                    'harga_jual_satuan' => 3500.0,
                    'margin_satuan'     => 500.0,
                    'subtotal_harga'    => 7000.0,
                    'subtotal_margin'   => 1000.0,
                    'id_transaksi'      => 42,
                ],
            ]);

        $mockDb = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['transBegin', 'transCommit', 'transRollback', 'insertID'])
            ->getMock();
        $mockDb->expects($this->once())->method('transBegin');
        $mockDb->expects($this->once())->method('transCommit');
        $mockDb->expects($this->once())->method('insertID')->willReturn(42);

        $service = new KasirService($mockBarang, $mockTransaksi, $mockDetail, $mockDb);
        $res = $service->simpanTransaksi([['id_barang' => 1, 'jumlah' => 2]]);

        $this->assertSame(42, $res['id_transaksi']);
        $this->assertSame(7000.0, $res['total_bayar']);
        $this->assertSame(1000.0, $res['total_margin']);
        $this->assertSame('tunai', $res['metode_bayar']);
    }

    public function testSimpanTransaksiKasbonThrowsExceptionWhenCustomerEmpty(): void
    {
        $mockBarang = $this->createMock(BarangModel::class);
        $service = new KasirService($mockBarang);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Nama pelanggan kasbon wajib diisi.');

        $service->simpanTransaksi([['id_barang' => 1, 'jumlah' => 1]], [
            'metode'         => 'kasbon',
            'nama_pelanggan' => '',
        ]);
    }

    public function testSimpanTransaksiDenganKasbonSuccess(): void
    {
        $mockBarang = $this->createMock(BarangModel::class);
        $mockBarang->method('getOne')->with(1)->willReturn([
            'id_barang'   => 1,
            'nama_barang' => 'Minyak Goreng 1L',
            'harga_jual'  => 16000.0,
            'margin'      => 2000.0,
        ]);

        $mockTransaksi = $this->createMock(TransaksiModel::class);
        $mockTransaksi->expects($this->once())
            ->method('store')
            ->with([
                'total_bayar'  => 16000.0,
                'total_margin' => 2000.0,
                'metode_bayar' => 'kasbon',
            ]);

        $mockDetail = $this->createMock(DetailTransaksiModel::class);
        $mockDetail->expects($this->once())->method('storeBatch');

        $mockKasbon = $this->createMock(KasbonModel::class);
        $mockKasbon->expects($this->once())
            ->method('store')
            ->with($this->callback(function ($data) {
                return $data['nama_pelanggan'] === 'Pak RT'
                    && $data['total_kasbon'] === 16000.0
                    && $data['sisa_kasbon'] === 16000.0
                    && $data['status'] === 'belum_lunas'
                    && $data['id_transaksi'] === 99;
            }))
            ->willReturn(8);

        $mockDb = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['transBegin', 'transCommit', 'transRollback', 'insertID'])
            ->getMock();
        $mockDb->expects($this->once())->method('transBegin');
        $mockDb->expects($this->once())->method('transCommit');
        $mockDb->expects($this->once())->method('insertID')->willReturn(99);

        $service = new KasirService($mockBarang, $mockTransaksi, $mockDetail, $mockDb, $mockKasbon);
        $res = $service->simpanTransaksi(
            [['id_barang' => 1, 'jumlah' => 1]],
            [
                'metode'         => 'kasbon',
                'nama_pelanggan' => 'Pak RT',
                'no_telepon'     => '08571234567',
                'catatan'        => 'Titip ambil besok',
            ]
        );

        $this->assertSame(99, $res['id_transaksi']);
        $this->assertSame('kasbon', $res['metode_bayar']);
        $this->assertSame(8, $res['id_kasbon']);
        $this->assertSame('Pak RT', $res['nama_pelanggan']);
    }

    public function testGetProductsCatalogReturnsFormattedRowsAndPagination(): void
    {
        $testFoto = 'prod_test_pos.webp';
        $dummyPath = FCPATH . 'uploads/produk/' . $testFoto;
        if (!is_dir(dirname($dummyPath))) {
            mkdir(dirname($dummyPath), 0755, true);
        }
        file_put_contents($dummyPath, 'test');

        $mockBarang = $this->createMock(BarangModel::class);
        $mockBarang->expects($this->once())
            ->method('getPaginated')
            ->with('indomie', '2', 1, 12)
            ->willReturn([
                'total'   => 15,
                'page'    => 1,
                'perPage' => 12,
                'rows'    => [
                    [
                        'id_barang'    => 10,
                        'nama_barang'  => 'Indomie Goreng Spesial',
                        'harga_beli'   => 3000.0,
                        'harga_jual'   => 3500.0,
                        'margin'       => 500.0,
                        'categoryid'   => 2,
                        'foto'         => $testFoto,
                        'satuan'       => 'bungkus',
                        'categoryname' => 'Makanan Instan',
                    ]
                ],
            ]);

        $service = new KasirService($mockBarang);
        $result = $service->getProductsCatalog('indomie', 2, 1, 12);

        if (file_exists($dummyPath)) {
            unlink($dummyPath);
        }

        $this->assertSame(15, $result['total']);
        $this->assertSame(1, $result['page']);
        $this->assertSame(12, $result['per_page']);
        $this->assertSame(2, $result['total_pages']);
        $this->assertCount(1, $result['data']);

        $item = $result['data'][0];
        $this->assertSame(10, $item['id_barang']);
        $this->assertNotEmpty($item['id_barang_encrypted']);
        $this->assertSame('Indomie Goreng Spesial', $item['nama_barang']);
        $this->assertSame(3500.0, $item['harga_jual']);
        $this->assertSame('Rp 3.500', $item['harga_jual_formatted']);
        $this->assertSame('bungkus', $item['satuan']);
        $this->assertSame('Makanan Instan', $item['categoryname']);
        $this->assertStringContainsString($testFoto, $item['image_url']);
    }
}
