<?php

namespace Tests\Unit;

use App\Models\TransaksiModel;
use App\Services\Kasir\RiwayatTransaksiService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class RiwayatTransaksiServiceTest extends CIUnitTestCase
{
    public function testSanitizeDateRangeNormal(): void
    {
        $mock = $this->createMock(TransaksiModel::class);
        $service = new RiwayatTransaksiService($mock);
        [$start, $end] = $service->sanitizeDateRange('2026-09-01', '2026-09-05');

        $this->assertSame('2026-09-01', $start);
        $this->assertSame('2026-09-05', $end);
    }

    public function testSanitizeDateRangeReversed(): void
    {
        $mock = $this->createMock(TransaksiModel::class);
        $service = new RiwayatTransaksiService($mock);
        [$start, $end] = $service->sanitizeDateRange('2026-09-10', '2026-09-01');

        $this->assertSame('2026-09-01', $start);
        $this->assertSame('2026-09-10', $end);
    }

    public function testSanitizeDateRangeNullDefaultsToToday(): void
    {
        $mock = $this->createMock(TransaksiModel::class);
        $service = new RiwayatTransaksiService($mock);
        [$start, $end] = $service->sanitizeDateRange(null, null);

        $today = date('Y-m-d');
        $this->assertSame($today, $start);
        $this->assertSame($today, $end);
    }

    public function testGetRingkasanReturnsProperStructure(): void
    {
        $mockModel = $this->createMock(TransaksiModel::class);
        $mockModel->method('getRingkasan')
            ->willReturn([
                'total_penjualan' => '150000.00',
                'total_margin'    => '35000.00',
                'total_transaksi' => '5',
            ]);
        $mockModel->method('getTopProducts')
            ->willReturn([
                ['nama_barang' => 'Minyak Goreng 1L', 'total_qty' => '10'],
                ['nama_barang' => 'Beras 5kg', 'total_qty' => '7'],
                ['nama_barang' => 'Gula Pasir 1kg', 'total_qty' => '4'],
            ]);

        $service = new RiwayatTransaksiService($mockModel);
        $result = $service->getRingkasan('2026-09-01', '2026-09-05');

        $this->assertIsArray($result);
        $this->assertSame(150000.0, $result['total_penjualan']);
        $this->assertSame(35000.0, $result['total_margin']);
        $this->assertSame(5, $result['total_transaksi']);
        $this->assertCount(3, $result['top_products']);
        $this->assertSame('Minyak Goreng 1L', $result['top_products'][0]['nama_barang']);
    }

    public function testGetDetailTransaksiReturnsNullWhenNotFound(): void
    {
        $mockModel = $this->createMock(TransaksiModel::class);
        $mockModel->method('getOne')->with(999)->willReturn(null);

        $service = new RiwayatTransaksiService($mockModel);
        $result = $service->getDetailTransaksi(999);

        $this->assertNull($result);
    }

    public function testGetDetailTransaksiReturnsHeaderWithFormattedDateAndItems(): void
    {
        $mockModel = $this->createMock(TransaksiModel::class);
        $mockModel->method('getOne')->with(12)->willReturn([
            'id_transaksi'      => 12,
            'tanggal_transaksi' => '2026-12-26 14:30:00',
            'total_bayar'       => '25000.00',
            'total_margin'      => '5000.00',
            'metode_bayar'      => 'tunai',
        ]);

        $expectedItems = [
            [
                'id_detail'         => 1,
                'id_transaksi'      => 12,
                'id_barang'         => 3,
                'nama_barang'       => 'Minyak Goreng 1L',
                'jumlah'            => 1,
                'harga_jual_satuan' => '25000.00',
                'margin_satuan'     => '5000.00',
                'subtotal_harga'    => '25000.00',
                'subtotal_margin'   => '5000.00',
            ],
        ];

        $mockResult = $this->createMock(\CodeIgniter\Database\ResultInterface::class);
        $mockResult->method('getResultArray')->willReturn($expectedItems);

        $mockBuilder = $this->createMock(\CodeIgniter\Database\BaseBuilder::class);
        $mockBuilder->method('select')->willReturnSelf();
        $mockBuilder->method('join')->willReturnSelf();
        $mockBuilder->method('where')->willReturnSelf();
        $mockBuilder->method('get')->willReturn($mockResult);

        $mockDb = $this->createMock(\CodeIgniter\Database\BaseConnection::class);
        $mockDb->method('table')->with('detail_transaksi dt')->willReturn($mockBuilder);

        $service = new RiwayatTransaksiService($mockModel, $mockDb);
        $result = $service->getDetailTransaksi(12);

        $this->assertIsArray($result);
        $this->assertSame('26/12/2026 14:30', $result['transaksi']['tanggal_formatted']);
        $this->assertCount(1, $result['items']);
        $this->assertSame('Minyak Goreng 1L', $result['items'][0]['nama_barang']);
        $this->assertSame('5000.00', $result['items'][0]['subtotal_margin']);
    }
}
